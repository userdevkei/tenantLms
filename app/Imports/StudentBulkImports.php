<?php

namespace App\Imports;

use App\Mail\AdminImportReportMail;
use App\Mail\StudentWelcomeMail;
use App\Models\Sale;
use App\Models\Webinar;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Concerns\WithEvents;

class StudentBulkImports implements ToCollection, WithHeadingRow, WithChunkReading, ShouldQueue, WithEvents
{
    public $errors = [];
    public $disk;
    public $path;
    public $user;
    public $importId; // Unique identifier for this import

    public function __construct($disk, $path, $user)
    {
        $this->disk = $disk;
        $this->path = $path;
        $this->user = $user;
        $this->importId = uniqid('import_', true); // Generate unique ID for this import
    }

    /**
     * Generate a strong password with digits, uppercase, lowercase, and special characters
     */
    private function generateStrongPassword($length = 12)
    {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $digits = '0123456789';
        $special = '!@#$%^&*()_+-=[]{}|;:,.<>?';

        // Ensure at least one of each type
        $password = '';
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password .= $digits[random_int(0, strlen($digits) - 1)];
        $password .= $special[random_int(0, strlen($special) - 1)];

        // Fill remaining characters
        $allChars = $uppercase . $lowercase . $digits . $special;
        for ($i = 4; $i < $length; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }

        // Shuffle the password
        return str_shuffle($password);
    }

    /**
     * Validate required fields
     */
    private function validateRequiredFields($row, $rowNumber)
    {
        $missingFields = [];

        if (empty($row['first_name'])) {
            $missingFields[] = 'first_name';
        }

        if (empty($row['last_name'])) {
            $missingFields[] = 'last_name';
        }

        if (empty($row['email'])) {
            $missingFields[] = 'email';
        }

        if (!empty($missingFields)) {
            $this->addError([
                'row' => $rowNumber,
                'type' => 'missing_required_fields',
                'errors' => 'Missing required fields: ' . implode(', ', $missingFields)
            ]);
            return false;
        }

        // Validate email format
        if (!filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
            $this->addError([
                'row' => $rowNumber,
                'type' => 'invalid_email',
                'errors' => 'Invalid email format: ' . $row['email']
            ]);
            return false;
        }

        return true;
    }

    /**
     * Store error in cache (persists across jobs)
     */
    private function addError($error)
    {
        $errors = Cache::get("{$this->importId}_errors", []);
        $errors[] = $error;
        Cache::put("{$this->importId}_errors", $errors, now()->addHours(2));
    }

    /**
     * Increment successful imports counter in cache
     */
    private function incrementSuccessfulImports($count)
    {
        $current = Cache::get("{$this->importId}_successful", 0);
        Cache::put("{$this->importId}_successful", $current + $count, now()->addHours(2));
    }

    /**
     * Store student credentials in cache
     */
    private function storeCredentials($credentials)
    {
        $allCredentials = Cache::get("{$this->importId}_credentials", []);
        $allCredentials[] = $credentials;
        Cache::put("{$this->importId}_credentials", $allCredentials, now()->addHours(2));
    }

    public function collection(Collection $rows)
    {
        Log::info("StudentBulkImport running, rows: " . $rows->count());

        // Process in smaller batches to reduce transaction size
        $chunks = $rows->chunk(500);

        foreach ($chunks as $chunk) {
            DB::beginTransaction();
            try {
                $usersToInsert = [];
                $affiliatesToInsert = [];
                $salesToInsert = [];
                $emailsInChunk = [];
                $seenEmailsInBatch = [];

                foreach ($chunk as $index => $row) {
                    $rowNumber = $index + 2;

                    // Validate required fields
                    if (!$this->validateRequiredFields($row, $rowNumber)) {
                        continue;
                    }

                    $email = trim(strtolower($row['email']));

                    // Check if this email already appeared in this batch
                    if (isset($seenEmailsInBatch[$email])) {
                        $this->addError([
                            'row' => $rowNumber,
                            'type' => 'duplicate_in_file',
                            'errors' => 'Duplicate email in import file: ' . $row['email']
                        ]);
                        continue;
                    }

                    // Mark this email as seen in this batch
                    $seenEmailsInBatch[$email] = true;

                    // Check if user exists in database
                    $student = DB::table('users')->where('email', $email)->first();

                    if (!$student) {
                        // Generate strong password
                        $generatedPassword = $this->generateStrongPassword();

                        // Only add email to chunk if user doesn't exist
                        $emailsInChunk[] = $email;

                        $usersToInsert[] = [
                            'full_name' => $row['first_name'],
                            'middle_name' => $row['middle_name'] ?? null,
                            'last_name' => $row['last_name'],
                            'gender' => $row['gender'] ?? null,
                            'email' => $email,
                            'mobile' => $row['phone'] ?? null,
                            'country' => $row['country'] ?? null,
                            'state' => $row['state'] ?? null,
                            'lga' => $row['lga'] ?? null,
                            'organ_id' => $row['organization_id'] ?? null,
                            'role_name' => 'user',
                            'role_id' => 1,
                            'password' => Hash::make($generatedPassword),
                            'logged_count' => 1,
                            'enable_installments' => 1,
                            'avatar_settings' => '{"color":"000000","background":"ff9800"}',
                            'meeting_type' => 'all',
                            'status' => 'active',
                            'access_content' => 1,
                            'affiliate' => 1,
                            'created_at' => time(),
                            'created_date' => now(),
                            'password_status' => 1,
                        ];

                        // Store credentials for email notification
                        $this->storeCredentials([
                            'email' => $email,
                            'password' => $generatedPassword,
                            'first_name' => $row['first_name'],
                            'last_name' => $row['last_name'],
                        ]);
                    }
                }

                // Insert new users
                if (!empty($usersToInsert)) {
                    DB::table('users')->insert($usersToInsert);
                    $this->incrementSuccessfulImports(count($usersToInsert));
                }

                // Build email → id map (includes both new and existing users)
                $usersMap = DB::table('users')
                    ->whereIn('email', $emailsInChunk)
                    ->pluck('id', 'email');

                // Re-loop chunk to build affiliates + sales
                foreach ($chunk as $index => $row) {
                    if (empty($row['email'])) {
                        continue;
                    }

                    $email = trim(strtolower($row['email']));
                    $buyerId = $usersMap[$email] ?? null;

                    if (!$buyerId) {
                        continue;
                    }

                    // Affiliates
                    if (!empty($row['referral_code'])) {
                        $affiliatedTo = DB::table('affiliates_codes')
                            ->where('code', $row['referral_code'])
                            ->first();

                        if ($affiliatedTo) {
                            // Check if affiliate relationship already exists (GLOBALLY, not just this import)
                            $exists = DB::table('affiliates')
                                ->where('referred_user_id', $buyerId)
                                ->exists();

                            if (!$exists) {
                                // Also check if we're about to insert it in this batch
                                $alreadyQueued = collect($affiliatesToInsert)
                                    ->contains('referred_user_id', $buyerId);

                                if (!$alreadyQueued) {
                                    $affiliatesToInsert[] = [
                                        'referred_user_id' => $buyerId,
                                        'affiliate_user_id' => $affiliatedTo->user_id,
                                        'created_at' => time(),
                                    ];
                                }
                            }
                        } else {
                            $this->addError([
                                'row' => $index + 2,
                                'type' => 'invalid_referral_code',
                                'errors' => 'Referral code not found: ' . $row['referral_code']
                            ]);
                        }
                    }

                    // Courses → Sales
                    if (!empty($row['courses'])) {
                        $courses = array_map('trim', explode(',', $row['courses']));
                        $webinars = Webinar::whereIn('id', $courses)->get();

                        foreach ($webinars as $webinar) {
                            // Check if sale already exists
                            $exists = DB::table('sales')
                                ->where('webinar_id', $webinar->id)
                                ->where('buyer_id', $buyerId)
                                ->exists();

                            if (!$exists) {
                                $salesToInsert[] = [
                                    'buyer_id' => $buyerId,
                                    'seller_id' => $webinar->creator_id,
                                    'webinar_id' => $webinar->id,
                                    'type' => Sale::$webinar,
                                    'payment_method' => Sale::$credit,
                                    'amount' => 0,
                                    'total_amount' => 0,
                                    'created_at' => time(),
                                ];
                            }
                        }
                    }
                }

                // Bulk insert affiliates
                if (!empty($affiliatesToInsert)) {
                    DB::table('affiliates')->insert($affiliatesToInsert);
                }

                // Bulk insert sales
                if (!empty($salesToInsert)) {
                    DB::table('sales')->insert($salesToInsert);
                }

                DB::commit();

            } catch (\Exception $e) {
                DB::rollBack();
                $this->addError([
                    'row' => $rowNumber ?? 'N/A',
                    'type' => 'exception',
                    'errors' => $e->getMessage()
                ]);
                Log::error("Import error: " . $e->getMessage());
            }
        }
    }

    public function chunkSize(): int
    {
        return 500;
    }

    /**
     * Generate import report from cached data
     */
    private function generateReport()
    {
        $errors = Cache::get("{$this->importId}_errors", []);
        $successfulImports = Cache::get("{$this->importId}_successful", 0);

        $report = [
            'total_successful' => $successfulImports,
            'total_errors' => count($errors),
            'errors_breakdown' => [
                'missing_required_fields' => [],
                'duplicate_in_file' => [],
                'invalid_email' => [],
                'invalid_referral_code' => [],
                'other_errors' => [],
            ],
        ];

        // Categorize errors
        foreach ($errors as $error) {
            $type = $error['type'] ?? 'other_errors';
            $report['errors_breakdown'][$type][] = $error;
        }

        return $report;
    }

    public function registerEvents(): array
    {
        return [
            AfterImport::class => function (AfterImport $event) {
                Log::info("Import completed. Sending notifications...");

                // Retrieve stored credentials from cache
                $newStudentCredentials = Cache::get("{$this->importId}_credentials", []);

                Log::info("Found " . count($newStudentCredentials) . " new students to notify");

                // Send welcome emails to new students
                foreach ($newStudentCredentials as $credentials) {
                    try {
                        Mail::to($credentials['email'])->send(
                            new StudentWelcomeMail(
                                $credentials['first_name'],
                                $credentials['last_name'],
                                $credentials['email'],
                                $credentials['password']
                            )
                        );
                        Log::info("Welcome email sent to: " . $credentials['email']);
                    } catch (\Exception $e) {
                        Log::error("Failed to send welcome email to {$credentials['email']}: " . $e->getMessage());
                    }
                }

                // Generate report from cached data
                $report = $this->generateReport();

                $errorCount = $report['total_errors'];
                $successfulImports = $report['total_successful'];

                $summaryMessage = $errorCount > 0
                    ? "Import completed with {$errorCount} errors. {$successfulImports} students imported successfully."
                    : "Import completed successfully! {$successfulImports} students imported.";

                Log::info($summaryMessage);

                if ($errorCount > 0) {
                    $errors = Cache::get("{$this->importId}_errors", []);
                    Log::warning("Import errors:", $errors);
                }

                // Send completion email to admin with report
                try {
                    $userName = $this->user->full_name.' '.$this->user->last_name;
                    Mail::to($this->user->email)->send(
                        new AdminImportReportMail($report, $summaryMessage, $userName)
                    );
                    Log::info("Admin report email sent to: " . $this->user->email);
                } catch (\Exception $e) {
                    Log::error("Failed to send admin report email: " . $e->getMessage());
                }

                // Clean up cache
                Cache::forget("{$this->importId}_errors");
                Cache::forget("{$this->importId}_successful");
                Cache::forget("{$this->importId}_credentials");

                // Delete temp file AFTER import finishes
                \Storage::disk($this->disk)->delete($this->path);

                Log::info("Import process completed.");
            },
        ];
    }
}
