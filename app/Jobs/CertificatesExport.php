<?php

namespace App\Jobs;

use App\Mail\ExportReadyMail;
use App\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

//class CertificatesExport implements ShouldQueue
//{
//    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
//
//    /**
//     * Create a new job instance.
//     *
//     * @return void
//     */
//    protected $request;
//    protected $email;
//    public function __construct($email, $request)
//    {
//        $this->request = $request;
//        $this->email = $email;
//    }
//
//    /**
//     * Execute the job.
//     *
//     * @return void
//     */
//    public function handle()
//    {
//        set_time_limit(0);
//        ini_set('memory_limit', '-1');
//
//        $filename = 'course_certificates_' . now()->format('Y-m-d_H-i-s') . '.csv';
//        Storage::disk('exports')->makeDirectory('/');
//        $path = Storage::disk('exports')->path($filename);
//
//        $file = fopen($path, 'w');
//
//        $id = $this->request->course ?? null;
//
//        $query = Certificate::join('users', 'certificates.student_id', '=', 'users.id')
//            ->leftJoin('quizzes_results', 'quizzes_results.id', 'certificates.quiz_result_id')
//            ->leftJoin('quizzes', 'quizzes.id', 'quizzes_results.quiz_id')
//            ->leftJoin('webinars as qw', 'qw.id', 'quizzes.webinar_id')
//            ->leftJoin('webinars', 'webinars.id', '=', 'certificates.webinar_id')
//            ->leftJoin('bundles', 'bundles.id', 'certificates.bundle_id')
//            ->leftJoin('affiliates', 'affiliates.referred_user_id', 'users.id')
//            ->leftJoin('affiliates_codes', 'affiliates_codes.user_id', 'affiliates.affiliate_user_id')
//            ->leftJoin('sales', function ($join) {
//                $join->on('sales.webinar_id', '=', 'webinars.id')
//                    ->on('sales.buyer_id', '=', 'users.id');
//            })
//            ->leftJoin('sales as sl', function ($join) {
//                $join->on('sl.webinar_id', '=', 'qw.id')
//                    ->on('sl.buyer_id', '=', 'users.id');
//            })
//            ->leftJoin('sales as s', function ($join) {
//                $join->on('s.bundle_id', '=', 'bundles.id')
//                    ->on('s.buyer_id', '=', 'users.id');
//            })
//            ->select(
//                'users.id as learner_id',
//                'certificates.id as certificate_id',
//                DB::raw("CONCAT(COALESCE(users.full_name, ''), ' ', COALESCE(users.middle_name, ''), ' ', COALESCE(users.last_name, '')) AS student_name"),
//                'users.email',
//                DB::raw("COALESCE(webinars.slug, qw.slug, bundles.slug) AS course_name"),
//                DB::raw("COALESCE(webinars.teacher_id, bundles.teacher_id) AS teacher_id"),
//                'certificates.type',
//                DB::raw("COALESCE(quizzes_results.user_grade, certificates.user_grade, '0') as grade"),
//                DB::raw("FROM_UNIXTIME(certificates.created_at, '%Y-%m-%d') as created_at"),
//            );
//
//        // Apply all filters exactly as you already do
//        if ($id) {
//            $query->where(function ($q) use ($id) {
//                $q->where('webinars.id', $id)
//                    ->orWhere('qw.id', $id)
//                    ->orWhere('bundles.id', $id);
//            });
//        }
//
//        if ($this->request->certificate) {
//            $query->where('certificates.type', $this->request->certificate);
//        }
//
//        if ($this->request->referralCode){
//            $query->where('affiliates_codes.code', $this->request->referralCode);
//        }
//
//        if ($this->request->full_name) {
//            $search = $this->request->full_name;
//
//            $query->where(function ($q) use ($search) {
//                $q->where('users.full_name', 'LIKE', "%{$search}%")
//                    ->orWhere('users.middle_name', 'LIKE', "%{$search}%")
//                    ->orWhere('users.last_name', 'LIKE', "%{$search}%")
//                    ->orWhere('users.email', 'LIKE', "%{$search}%")
//                    ->orWhere('webinars.teacher_id', 'LIKE', "%{$search}%")
//                    ->orWhere('qw.teacher_id', 'LIKE', "%{$search}%")
//                    ->orWhere('bundles.teacher_id', 'LIKE', "%{$search}%");
//            });
//        }
//
//        if (!empty($this->request->completionFrom) || !empty($this->request->completionTo)) {
//            if (!empty($this->request->completionFrom)) {
//                $fromTimestamp = strtotime($this->request->completionFrom);
//                $query->where('certificates.created_at', '>=', $fromTimestamp);
//            }
//
//            if (!empty($request->completionTo)) {
//                // Add 23:59:59 to include the entire "to" date
//                $toTimestamp = strtotime($this->request->completionTo . ' 23:59:59');
//                $query->where('certificates.created_at', '<=', $toTimestamp);
//            }
//        }
//
//        if (!empty($this->request->registeredFrom) || !empty($this->request->registeredTo)) {
//            if (!empty($this->request->registeredFrom)) {
//                $fromTimestamp = strtotime($this->request->registeredFrom);
//                $query->where('users.created_at', '>=', $fromTimestamp);
//            }
//
//            if (!empty($this->request->registeredTo)) {
//                // Add 23:59:59 to include the entire "to" date
//                $toTimestamp = strtotime($this->request->registeredTo . ' 23:59:59');
//                $query->where('users.created_at', '<=', $toTimestamp);
//            }
//        }
//
//        if (!empty($this->request->enrollmentFrom) || !empty($this->request->enrollmentTo)) {
//            $fromTimestamp = !empty($this->request->enrollmentFrom)
//                ? strtotime($this->request->enrollmentFrom)
//                : null;
//
//            $toTimestamp = !empty($this->request->enrollmentTo)
//                ? strtotime($this->request->enrollmentTo . ' 23:59:59')
//                : null;
//
//            $query->where(function ($q) use ($fromTimestamp, $toTimestamp) {
//                if ($fromTimestamp) {
//                    $q->where('sales.created_at', '>=', $fromTimestamp)
//                        ->orWhere('s.created_at', '>=', $fromTimestamp)
//                        ->orWhere('sl.created_at', '>=', $fromTimestamp);
//                }
//
//                if ($toTimestamp) {
//                    $q->where('sales.created_at', '<=', $toTimestamp)
//                        ->orWhere('s.created_at', '<=', $toTimestamp)
//                        ->orWhere('sl.created_at', '<=', $toTimestamp);
//                }
//            });
//        }
//
//        // Chunked export
//        $query->chunk(1000, function ($users) use ($file, $availableFields) {
//            foreach ($users as $user) {
//                $row = [];
//                foreach ($selectedFields as $field) {
//                    $row[] = $availableFields[$field]['value']($user) ?? '';
//                }
//                fputcsv($file, $row);
//            }
//        });
//
//        fclose($file);
//
//        // Send email with download link
//        $url = null;
//        Mail::to($this->email)->send(new ExportReadyMail($url));
//    }
//
//    public function headings(): array
//    {
//        return [
//            'Learner ID',
//            'Certificate ID',
//            'Student Name',
//            'Student Email',
//            'Course Name',
//            'Teacher ID',
//            'Certificate Type',
//            'Grade',
//            'Certificate Created At',
//        ];
//    }
//}

class CertificatesExport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $request;
    protected $email;

    public function __construct($email, $request)
    {
        $this->request = $request;
        $this->email = $email;
    }

    public function handle()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        // File setup
        $filename = 'course_certificates_' . now()->format('Y-m-d_H-i-s') . '.csv';
        Storage::disk('exports')->makeDirectory('/');
        $path = Storage::disk('exports')->path($filename);

        $file = fopen($path, 'w');

        // Write headings
        fputcsv($file, $this->headings());

        $id = $this->request['course'] ?? null;

        $query = Certificate::join('users', 'certificates.student_id', '=', 'users.id')
            ->leftJoin('quizzes_results', 'quizzes_results.id', 'certificates.quiz_result_id')
            ->leftJoin('quizzes', 'quizzes.id', 'quizzes_results.quiz_id')
            ->leftJoin('webinars as qw', 'qw.id', 'quizzes.webinar_id')
            ->leftJoin('webinars', 'webinars.id', '=', 'certificates.webinar_id')
            ->leftJoin('bundles', 'bundles.id', 'certificates.bundle_id')
            ->leftJoin('affiliates', 'affiliates.referred_user_id', 'users.id')
            ->leftJoin('affiliates_codes', 'affiliates_codes.user_id', 'affiliates.affiliate_user_id')
            ->leftJoin('sales', function ($join) {
                $join->on('sales.webinar_id', '=', 'webinars.id')
                    ->on('sales.buyer_id', '=', 'users.id');
            })
            ->leftJoin('sales as sl', function ($join) {
                $join->on('sl.webinar_id', '=', 'qw.id')
                    ->on('sl.buyer_id', '=', 'users.id');
            })
            ->leftJoin('sales as s', function ($join) {
                $join->on('s.bundle_id', '=', 'bundles.id')
                    ->on('s.buyer_id', '=', 'users.id');
            })
            ->select(
                'users.id as learner_id',
                'certificates.id as certificate_id',
                DB::raw("CONCAT(COALESCE(users.full_name, ''), ' ', COALESCE(users.middle_name, ''), ' ', COALESCE(users.last_name, '')) AS student_name"),
                'users.email',
                DB::raw("
                    CONCAT(
                        UPPER(LEFT(REPLACE(COALESCE(webinars.slug, qw.slug, bundles.slug), '-', ' '), 1)),
                        LOWER(SUBSTRING(REPLACE(COALESCE(webinars.slug, qw.slug, bundles.slug), '-', ' '), 2))
                    ) AS course_name
                "),
//                DB::raw("COALESCE(webinars.slug, qw.slug, bundles.slug) AS course_name"),
                DB::raw("COALESCE(webinars.teacher_id, qw.teacher_id, bundles.teacher_id) AS teacher_id"),
                'certificates.type',
                DB::raw("COALESCE(quizzes_results.user_grade, certificates.user_grade, '0') as grade"),
                DB::raw("FROM_UNIXTIME(certificates.created_at, '%Y-%m-%d') as created_at"),
            );

        // Apply filters (using $this->request consistently)
        if ($id) {
            $query->where(function ($q) use ($id) {
                $q->where('webinars.id', $id)
                    ->orWhere('qw.id', $id)
                    ->orWhere('bundles.id', $id);
            });
        }

        if (!empty($this->request['certificate'])) {
            $query->where('certificates.type', $this->request['certificate']);
        }

        if (!empty($this->request['referralCode'])) {
            $query->where('affiliates_codes.code', $this->request->referralCode);
        }

        if (!empty($this->request['full_name'])) {
            $search = $this->request['full_name'];
            $query->where(function ($q) use ($search) {
                $q->where('users.full_name', 'LIKE', "%{$search}%")
                    ->orWhere('users.middle_name', 'LIKE', "%{$search}%")
                    ->orWhere('users.last_name', 'LIKE', "%{$search}%")
                    ->orWhere('users.email', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($this->request['completionFrom']) || !empty($this->request['completionTo'])) {
            if (!empty($this->request['completionFrom'])) {
                $fromTimestamp = strtotime($this->request['completionFrom']);
                $query->where('certificates.created_at', '>=', $fromTimestamp);
            }

            if (!empty($this->request['completionTo'])) {
                $toTimestamp = strtotime($this->request['completionTo'] . ' 23:59:59');
                $query->where('certificates.created_at', '<=', $toTimestamp);
            }
        }

        if (!empty($this->request['registeredFrom']) || !empty($this->request['registeredTo'])) {
            if (!empty($this->request['registeredFrom'])) {
                $fromTimestamp = strtotime($this->request['registeredFrom']);
                $query->where('users.created_at', '>=', $fromTimestamp);
            }

            if (!empty($this->request['registeredTo'])) {
                $toTimestamp = strtotime($this->request['registeredTo'] . ' 23:59:59');
                $query->where('users.created_at', '<=', $toTimestamp);
            }
        }

        if (!empty($this->request['enrollmentFrom']) || !empty($this->request['enrollmentTo'])) {
            $fromTimestamp = !empty($this->request['enrollmentFrom'])
                ? strtotime($this->request['enrollmentFrom'])
                : null;

            $toTimestamp = !empty($this->request['enrollmentTo'])
                ? strtotime($this->request['enrollmentTo'] . ' 23:59:59')
                : null;

            $query->where(function ($q) use ($fromTimestamp, $toTimestamp) {
                if ($fromTimestamp) {
                    $q->where('sales.created_at', '>=', $fromTimestamp)
                        ->orWhere('s.created_at', '>=', $fromTimestamp)
                        ->orWhere('sl.created_at', '>=', $fromTimestamp);
                }
                if ($toTimestamp) {
                    $q->where('sales.created_at', '<=', $toTimestamp)
                        ->orWhere('s.created_at', '<=', $toTimestamp)
                        ->orWhere('sl.created_at', '<=', $toTimestamp);
                }
            });
        }

        // Chunked writing
        $query->chunk(1000, function ($rows) use ($file) {
            foreach ($rows as $row) {
                fputcsv($file, [
                    $row->learner_id,
                    $row->certificate_id,
                    $row->student_name,
                    $row->email,
                    $row->course_name,
                    $row->teacher_id,
                    $row->type,
                    $row->grade,
                    $row->created_at,
                ]);
            }
        });

        fclose($file);

        // Get file URL
        $url = Storage::disk('exports')->url($filename);

        // Email with download link
        Mail::to($this->email)->send(new ExportReadyMail($url));
    }

    public function headings(): array
    {
        return [
            'Learner ID',
            'Certificate ID',
            'Student Name',
            'Student Email',
            'Course Name',
            'Teacher ID',
            'Certificate Type',
            'Grade',
            'Certificate Created At',
        ];
    }
}
