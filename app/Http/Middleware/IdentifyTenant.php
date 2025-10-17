<?php
///*
//namespace App\Http\Middleware;
//
//use Closure;
//use Illuminate\Http\Request;
//use Illuminate\Support\Facades\DB;
//use Stancl\Tenancy\Tenancy;
//
//class IdentifyTenant
//{
//    public function handle(Request $request, Closure $next)
//    {
//        // Skip setup routes
//        if ($request->is('new-academy') || $request->is('new-academy/*')) {
//            return $next($request);
//        }
//
//        $host = $request->getHost();
//        $port = $request->getPort();
//        $hostWithPort = $host . ':' . $port;
//
//        $centralDomains = config('tenancy.central_domains', []);
//
//        // Skip central domains
//        if (in_array($host, $centralDomains)) {
//            \Log::info('Skipping: Central domain detected');
//            return $next($request);
//        }
//
//        try {
//            $domain = \App\Models\Domain::where('domain', $hostWithPort)
//                ->orWhere('domain', $host)
//                ->first();
//
//            if (!$domain) {
//                abort(404, 'Tenant not found');
//            }
//
//            tenancy()->initialize($domain->tenant); // ✅ This already switches DB to tenant
//
////            dd(tenant());
//
//            \Log::info('Tenancy initialized successfully', [
//                'tenant_id' => tenant()->tenant_id,
//                'database' => tenant()->tenant_database
//            ]);
//
//        } catch (\Exception $e) {
//            \Log::error('Tenancy initialization failed', [
//                'error' => $e->getMessage(),
//                'trace' => $e->getTraceAsString(),
//            ]);
//            abort(500, 'Failed to initialize tenant');
//        }
//
//
//        /*try {
//            // Look for domain with AND without port
//            $domain = \App\Models\Domain::where('domain', $hostWithPort)
//                ->orWhere('domain', $host)
//                ->first();
//
//            if (!$domain) {
//                \Log::error('Domain not found', [
//                    'searched_with_port' => $hostWithPort,
//                    'searched_without_port' => $host,
//                ]);
//                abort(404, 'Tenant not found');
//            }
//
//            // Initialize tenancy
//            tenancy()->initialize($domain->tenant);
//
//            // Force DB reconnection
//            DB::purge('mysql');
//            DB::reconnect('mysql');
//
//            \Log::info('Tenancy initialized successfully', [
//                'tenant_id' => $domain->tenant->id,
//                'database' => $domain->tenant->database,
//            ]);
//
//        } catch (\Exception $e) {
//            \Log::error('Tenancy initialization failed', [
//                'error' => $e->getMessage(),
//                'trace' => $e->getTraceAsString(),
//            ]);
//            abort(500, 'Failed to initialize tenant');
//        }*/
//
//        return $next($request);
//    }
//}*/


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Stancl\Tenancy\Database\Models\Domain;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next)
    {
        // Skip setup routes
        if ($request->is('new-academy') || $request->is('new-academy/*')) {
            return $next($request);
        }

        $host = $request->getHost();
        $centralDomains = config('tenancy.central_domains', []);

        // Skip central domains
        if (in_array($host, $centralDomains)) {
            return $next($request);
        }

        try {
            $domain = Domain::where('domain', $host)->first();

            if (!$domain) {
                abort(404, 'Tenant could not be identified on domain ' . $host);
            }

            // Initialize tenancy
            tenancy()->initialize($domain->tenant);

            // MANUAL DATABASE SWITCH (because DatabaseTenancyBootstrapper isn't running)
            $tenantDatabase = tenant()->tenant_database;

            // Update the tenant connection config
            Config::set('database.connections.tenant.database', $tenantDatabase);

            // Switch to tenant connection
            Config::set('database.default', 'tenant');

            // Purge and reconnect
            DB::purge('tenant');
            DB::reconnect('tenant');

            // Set the default connection for new instances
            DB::setDefaultConnection('tenant');

            \Log::info('Database switched', [
                'connection' => DB::connection()->getName(),
                'database' => DB::connection()->getDatabaseName(),
                'tenant_db' => $tenantDatabase,
            ]);

        } catch (\Exception $e) {
            \Log::error('Tenancy initialization failed', [
                'error' => $e->getMessage(),
                'host' => $host,
            ]);
            abort(500, 'Failed to initialize tenant: ' . $e->getMessage());
        }

        return $next($request);
    }
}
