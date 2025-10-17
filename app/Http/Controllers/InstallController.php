<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\Tenant;
use Auth;
use AWS\CRT\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class InstallController extends Controller
{
    public function createAcademy()
    {
        return view('install.createAcademy');
    }
    public function checkUniqueness(Request $request)
    {
        $field = $request->input('field');
        $value = $request->input('value');
        $domain = env('APP_ENV') == 'local' ? 'lms.test': env('BASE_URL');

        if (empty($value)) {
            return response()->json(['available' => true]);
        }

        $available = true;
        $message = '';

        switch ($field) {
            case 'name':
                $exists = Tenant::where('tenant_name', $value)->exists();
                if ($exists) {
                    $available = false;
                    $message = 'This academy name is already taken';
                }
                break;

            case 'email':
                $exists = Tenant::where('tenant_email', $value)->exists();
                if ($exists) {
                    $available = false;
                    $message = 'This email is already registered';
                }
                break;

            case 'domain':
                $exists = DB::table('domains')
                    ->where('domain', $value . '.' . $domain)
                    ->exists();
                if ($exists) {
                    $available = false;
                    $message = 'This domain is already taken';
                }
                break;
        }

        return response()->json([
            'available' => $available,
            'message' => $message
        ]);
    }
    /**
     * Get progress status for a tenant creation
     */
    public function getProgress(Request $request)
    {
        $progressId = $request->input('progress_id');

        if (!$progressId) {
            return response()->json(['error' => 'Progress ID required'], 400);
        }

        $progress = Cache::get('tenant_progress_' . $progressId, [
            'percentage' => 0,
            'step' => 1,
            'message' => 'Starting...',
            'completed' => false
        ]);

        return response()->json($progress);
    }
    public function createTenant(Request $request)
    {
        $domain = env('APP_ENV') == 'local' ? 'lms.test' : env('BASE_URL');
        // Generate unique progress ID
        $progressId = Str::uuid()->toString();

        // Initialize progress tracking
        $this->updateProgress($progressId, 0, 1, 'Validating information...');

        $validator = Validator::make($request->all(), [
            'tenant_name' => 'required|string|min:3|max:255|unique:tenants,tenant_name',
            'tenant_email' => 'required|email|unique:tenants,tenant_email',
            'tenant_phone' => 'nullable|string|max:20',
            'tenant_address' => 'nullable|string|max:500',
            'tenant_domain' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-z0-9]+$/',
                function ($attribute, $value, $fail) use ($domain) {
                    $exists = DB::connection('mysql')
                        ->table('domains')
                        ->where('domain', $value . '.' . $domain)
                        ->exists();

                    if ($exists) {
                        $fail('This domain is already taken.');
                    }
                },
            ],
            'is_active' => 'boolean',
        ], [
            'tenant_name.required' => 'Academy name is required',
            'tenant_name.min' => 'Academy name must be at least 3 characters',
            'tenant_name.unique' => 'This academy name is already taken',
            'tenant_email.required' => 'Email address is required',
            'tenant_email.email' => 'Please provide a valid email address',
            'tenant_email.unique' => 'This email is already registered',
            'tenant_domain.required' => 'Domain name is required',
            'tenant_domain.min' => 'Domain must be at least 3 characters',
            'tenant_domain.regex' => 'Domain can only contain lowercase letters and numbers',
        ]);

        if ($validator->fails()) {
            $this->clearProgress($progressId);
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $tenant = null;
        $databaseName = null;
        $databaseCreated = false;

        try {
            // Step 1: Validation Complete (0-20%)
            $this->updateProgress($progressId, 20, 1, 'Validation complete');

            $databaseName = 'tenant_' . $request->tenant_domain;

            \Log::info("Starting tenant creation for domain: {$request->tenant_domain}");

            DB::connection('mysql')->beginTransaction();

            // Create tenant record
            $tenant = Tenant::on('mysql')->create([
                'tenant_id' => Tenant::generateTenantId(),
                'tenant_name' => $request->tenant_name,
                'tenant_email' => $request->tenant_email,
                'tenant_phone' => $request->tenant_phone,
                'tenant_address' => $request->tenant_address,
                'tenant_database' => $databaseName,
                'is_active' => $request->is_active ?? true,
            ]);

            \Log::info("Tenant record created with ID: {$tenant->id}");

            // Create domain record
            $tenant->domains()->create([
                'domain' => $request->tenant_domain . '.' . $domain,
            ]);

            DB::connection('mysql')->commit();

            // Step 2: Database Creation (20-40%)
            $this->updateProgress($progressId, 40, 2, 'Creating isolated database...');

            // Create the tenant's database
            $this->createTenantDatabase($databaseName);
            $databaseCreated = true;

            \Log::info("Database created: {$databaseName}");

            // Configure tenant database connection
            config([
                'database.connections.tenant.database' => $databaseName,
            ]);

            DB::purge('tenant');
            DB::reconnect('tenant');

            // Verify connection
            $currentDb = DB::connection('tenant')->select('SELECT DATABASE() as db')[0]->db;

            if ($currentDb !== $databaseName) {
                throw new \Exception("Failed to connect to tenant database");
            }

            // Step 3: Running Migrations (40-70%)
            $this->updateProgress($progressId, 50, 3, 'Running database migrations...');

            \Log::info("Running migrations on database: {$databaseName}");

            \Artisan::call('migrate', [
                '--database' => 'tenant',
                '--path' => 'database/migrations/tenant',
                '--force' => true
            ]);

            $this->updateProgress($progressId, 70, 3, 'Migrations completed');

            \Log::info("Migrations completed successfully");

            // Step 4: Seeding Data (70-90%)
            $this->updateProgress($progressId, 75, 4, 'Seeding initial data...');

            \Artisan::call('db:seed', [
                '--database' => 'tenant',
                '--class' => 'DatabaseSeeder',
                '--force' => true
            ]);

            $this->updateProgress($progressId, 90, 4, 'Data seeding completed');

            \Log::info("Tenant seeding completed successfully");

            // Step 5: Finalizing (90-100%)
            $this->updateProgress($progressId, 95, 5, 'Finalizing setup...');

            // Any post-creation tasks here
            sleep(1); // Brief pause for smooth UI transition

            $this->updateProgress($progressId, 100, 5, 'Setup complete!', true);

            // Clear progress after 30 seconds
            Cache::put('tenant_progress_' . $progressId . '_clear', true, now()->addSeconds(30));

            return response()->json([
                'success' => true,
                'message' => 'Academy created successfully',
                'progress_id' => $progressId,
                'data' => [
                    'tenant_id' => $tenant->tenant_id,
                    'uuid' => $tenant->id,
                    'tenant_name' => $tenant->tenant_name,
                    'domain' => $request->tenant_domain . '.' . $domain,
                    'database' => $databaseName
                ]
            ], 201);

        } catch (\Exception $e) {
            \Log::error("Tenant creation failed: " . $e->getMessage());
            \Log::error("Stack trace: " . $e->getTraceAsString());

            $this->updateProgress($progressId, 0, 0, 'Failed: ' . $e->getMessage(), true);

            // Rollback
            if (DB::connection('mysql')->transactionLevel() > 0) {
                DB::connection('mysql')->rollBack();
            }

            // Cleanup database
            if ($databaseCreated && $databaseName) {
                try {
                    DB::connection('mysql')->statement("DROP DATABASE IF EXISTS `{$databaseName}`");
                } catch (\Exception $cleanupException) {
                    \Log::error('Failed to cleanup database: ' . $cleanupException->getMessage());
                }
            }

            // Cleanup tenant record
            if ($tenant && $tenant->exists) {
                try {
                    DB::connection('mysql')->table('domains')
                        ->where('tenant_id', $tenant->id)
                        ->delete();

                    DB::connection('mysql')->table('tenants')
                        ->where('id', $tenant->id)
                        ->delete();
                } catch (\Exception $cleanupException) {
                    \Log::error('Failed to cleanup tenant: ' . $cleanupException->getMessage());
                }
            }

            $this->clearProgress($progressId);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create academy: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Update progress in cache
     */
    private function updateProgress($progressId, $percentage, $step, $message, $completed = false)
    {
        Cache::put('tenant_progress_' . $progressId, [
            'percentage' => $percentage,
            'step' => $step,
            'message' => $message,
            'completed' => $completed,
            'timestamp' => now()->timestamp
        ], now()->addMinutes(5));
    }
    /**
     * Clear progress from cache
     */
    private function clearProgress($progressId)
    {
        Cache::forget('tenant_progress_' . $progressId);
    }
    private function createTenantDatabase($databaseName)
    {
        try {
            $charset = config('database.connections.mysql.charset', 'utf8mb4');
            $collation = config('database.connections.mysql.collation', 'utf8mb4_unicode_ci');

            \Log::info("Creating database: {$databaseName}");

            DB::connection('mysql')->statement(
                "CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET {$charset} COLLATE {$collation}"
            );

            // Verify database was created
            $result = DB::connection('mysql')->select(
                "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?",
                [$databaseName]
            );

            if (count($result) > 0) {
                \Log::info("Database verified to exist: {$databaseName}");
            } else {
                throw new \Exception("Failed to create database {$databaseName}");
            }

        } catch (\Exception $e) {
            \Log::error("Failed to create database {$databaseName}: " . $e->getMessage());
            throw $e;
        }
    }
    /**
     * Create admin account for a newly created tenant
     */
    public function createAdmin($id)
    {
        $tenant = Tenant::find($id);
        return view('install.createAdmin', compact('tenant'));
    }
    public function storeAdmin(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|min:2|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'first_name.required' => 'First name is required',
            'first_name.min' => 'First name must be at least 2 characters',
            'last_name.required' => 'Last name is required',
            'last_name.min' => 'Last name must be at least 2 characters',
            'email.required' => 'Email address is required',
            'email.email' => 'Please provide a valid email address',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 8 characters',
            'password.confirmed' => 'Passwords do not match',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Get tenant information
            $tenant = Tenant::find($id);

            if (!$tenant) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tenant not found'
                ], 404);
            }

            \Log::info("Creating admin account for tenant: {$tenant->tenant_database}");

            // Configure tenant database connection
            config([
                'database.connections.tenant.database' => $tenant->tenant_database,
            ]);

            DB::purge('tenant');
            DB::reconnect('tenant');

            // Verify connection
            $currentDb = DB::connection('tenant')->select('SELECT DATABASE() as db')[0]->db;

            if ($currentDb !== $tenant->tenant_database) {
                throw new \Exception("Failed to connect to tenant database");
            }

            // Check if email already exists in tenant database
            $emailExists = DB::connection('tenant')
                ->table('users')
                ->where('email', $request->email)
                ->exists();

            $mobileExists = DB::connection('tenant')
                ->table('users')
                ->where('mobile', $request->phone_number)
                ->exists();

            if ($emailExists) {
                return response()->json([
                    'success' => false,
                    'errors' => ['email' => ['This email is already registered in this academy']]
                ], 422);
            }

            if ($mobileExists) {
                return response()->json([
                    'success' => false,
                    'errors' => ['phone_number' => ['This phone number is already registered in this academy']]
                ], 422);
            }

            DB::connection('tenant')->beginTransaction();

            try {
                // Create admin user in tenant database
                $adminId = DB::connection('tenant')->table('users')->insertGetId([
                    'full_name' => $request->first_name,
                    'middle_name' => $request->middle_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'mobile' => $request->phone_number,
                    'password' => \Hash::make($request->password),
                    'role_name' => 'admin',
                    'role_id' => 2,
                    'verified' => 1,
                    'created_at' => time(),
                    'created_date' => now(),
                    'updated_at' => time(),
                ]);

                \Log::info("Admin user created with ID: {$adminId}");

                DB::connection('tenant')->commit();

                \Log::info("Admin account created successfully for tenant: {$tenant->tenant_name}");

                \Log::info("Admin user created with ID: {$adminId}");

                DB::connection('tenant')->commit();

                \Log::info("Admin account created successfully for tenant: {$tenant->tenant_name}");

                // Switch to tenant context for authentication
                $tenant = \App\Models\Tenant::where('tenant_database', $tenant->tenant_database)->first();
                tenancy()->initialize($tenant);

                // Manual database switch (based on your setup)
                Config::set('database.connections.tenant.database', $tenant->tenant_database);
                Config::set('database.default', 'tenant');
                DB::purge('tenant');
                DB::reconnect('tenant');
                DB::setDefaultConnection('tenant');

                // Now authenticate using the tenant database
                $login = Auth::loginUsingId($adminId);

                \Log::info($login);

                // Get the domain for redirect
                $domain = $tenant->domains()->first();

                // Return tenant dashboard URL instead of redirect
                $protocol = app()->environment('local') ? 'http://' : 'https://';
                $tenantUrl = $protocol . $domain->domain . '/admin';

                return response()->json([
                    'success' => true,
                    'redirect_url' => $tenantUrl,
                    'message' => 'Admin account created successfully',
                    'data' => [
                        'admin_id' => $adminId,
                        'email' => $request->email,
                        'full_name' => trim("{$request->first_name} {$request->middle_name} {$request->last_name}"),
                    ]
                ]);

            } catch (\Exception $e) {
                DB::connection('tenant')->rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            \Log::error("Failed to create admin account: " . $e->getMessage());
            \Log::error("Stack trace: " . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Failed to create admin account: ' . $e->getMessage()
            ], 500);
        }
    }
}
