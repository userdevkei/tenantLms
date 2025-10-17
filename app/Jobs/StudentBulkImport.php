<?php

/*namespace App\Imports;

use App\User;
use App\Models\Affiliate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Jobs\StudentBulkUploadEmailNotification;
use App\Http\Controllers\Web\traits\UserFormFieldsTrait;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterImport;

class StudentBulkImport implements ToCollection, WithHeadingRow
{
    public $errors = [];

    public function collection(Collection $rows)
    {
        Cache::lock('student-import-lock', 60)->block(60, function () use ($rows) {
            $chunks = $rows->chunk(1000);

            foreach ($chunks as $chunk) {
                // Sort rows by index to reduce row-level deadlocks
                $chunk = $chunk->sortBy('email');
                DB::beginTransaction();
                try {
                    foreach ($chunk as $index => $row) {

                        $rowNumber = $index + 2;
                        //validation
                        $required = [];
                        if (empty($row['email'])) $required[] = 'Email Address';

                        if (!empty($required)){
                            $this->errors [] = [
                                'row' => $rowNumber,
                                'errors' => implode(' and ', $required) . ' is required'
                            ];
                            continue;
                        }
                        $student = DB::table('users')->where('email', $row['email'])->first();
                        if(!$student){
                            $insert = [
                                'full_name' => $row['first_name'],
                                'middle_name' => $row['middle_name'],
                                'last_name' => $row['last_name'],
                                'gender' => $row['gender'],
                                'email' => $row['email'],
                                'mobile' => $row['phone'],
                                'country' => $row['country'],
                                'state' => $row['state'],
                                'lga' => $row['lga'],
                                'organ_id' => $row['organization_id'],
                                'role_name' => 'user',
                                'role_id' => 1,
                                'password' => Hash::make($row['first_name']),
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
//                            DB::table('users')->insert($insert);
                            $userId = DB::table('users')->insertGetId($insert);
                        }else{
                            $userId = $student->id;
                        }
                        $affiliatedTo = DB::table('affiliates_codes')->where(['code' => $row['referral_code']])->first();
                        if($affiliatedTo){
                            DB::table('affiliates')->updateOrInsert(
                                ['referred_user_id' => $userId], // 🔑 Match condition
                                [
                                    'code' => $row['referral_code'],
                                    'affiliate_user_id' => $affiliatedTo->user_id,
                                    'created_at' => time(),
                                ], // ✅ Values to update or insert
                            );
                        }else{
                            // 🚨 Referral code does not exist → push error
                            $this->errors[] = [
                                'row' => $rowNumber,
                                'errors' => "Referral code '{$row['referral_code']}' does not exist"
                            ];
                            continue;
                        }
                    }
                    DB::commit();
                }catch (\Exception $exception){
                    DB::rollBack();
                    $this->errors[] = ['row' => $rowNumber ?? 'N/A', 'errors' => $exception->getMessage()];
                    Log::error("Import error at row {$rowNumber}: " . $exception->getMessage());
                }
            }
            });
    }
}*/


namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentBulkImport implements ToCollection, WithHeadingRow, WithChunkReading, ShouldQueue
{
    public $errors = [];

    public function collection(Collection $rows)
    {
        Log::info("StudentBulkImport running, rows: " . $rows->count());
        // Process in smaller batches to reduce transaction size
        $chunks = $rows->chunk(500); // tune this depending on DB performance

        foreach ($chunks as $chunk) {
            DB::beginTransaction();
            try {
                $usersToInsert = [];
                $affiliatesToInsert = [];

                foreach ($chunk as $index => $row) {
                    $rowNumber = $index + 2;
                    $required = [];

                    if (empty($row['email'])) {
                        $this->errors[] = [
                            'row' => $rowNumber,
                            'errors' => 'Email Address is required'
                        ];
                        continue;
                    }

                    // Check existing user
                    $student = DB::table('users')->where('email', $row['email'])->first();

                    if (!$student) {
                        $usersToInsert[] = [
                            'full_name' => $row['first_name'],
                            'middle_name' => $row['middle_name'],
                            'last_name' => $row['last_name'],
                            'gender' => $row['gender'],
                            'email' => $row['email'],
                            'mobile' => $row['phone'],
                            'country' => $row['country'],
                            'state' => $row['state'],
                            'lga' => $row['lga'],
                            'organ_id' => $row['organization_id'],
                            'role_name' => 'user',
                            'role_id' => 1,
                            'password' => Hash::make($row['password'] ?? '123456'),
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
                    } else {
                        // user exists, reuse ID
                        $row['existing_user_id'] = $student->id;
                    }

                    // Affiliate check
                    if (!empty($row['referral_code'])) {
                        $affiliatedTo = DB::table('affiliates_codes')->where('code', $row['referral_code'])->first();

                        if ($affiliatedTo) {
                            $affiliatesToInsert[] = [
                                'referred_user_email' => $row['email'], // link later
                                'code' => $row['referral_code'],
                                'affiliate_user_id' => $affiliatedTo->user_id,
                                'created_at' => now(),
                            ];
                        } else {
                            $this->errors[] = [
                                'row' => $rowNumber,
                                'errors' => "Referral code '{$row['referral_code']}' does not exist"
                            ];
                        }
                    }
                }

                // Bulk insert users
                if (!empty($usersToInsert)) {
                    DB::table('users')->insert($usersToInsert);
                }

                // Match affiliate rows with user IDs
                foreach ($affiliatesToInsert as $affiliate) {
                    $user = DB::table('users')->where('email', $affiliate['referred_user_email'])->first();
                    if ($user) {
                        DB::table('affiliates')->updateOrInsert(
                            ['referred_user_id' => $user->id],
                            [
                                'code' => $affiliate['code'],
                                'affiliate_user_id' => $affiliate['affiliate_user_id'],
                                'created_at' => now(),
                            ]
                        );
                    }
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                $this->errors[] = ['row' => $rowNumber ?? 'N/A', 'errors' => $e->getMessage()];
                Log::error("Import error: " . $e->getMessage());
            }
        }
    }

    public function chunkSize(): int
    {
        return 1000; // Laravel Excel will only read 1000 rows into memory at a time
    }
}
