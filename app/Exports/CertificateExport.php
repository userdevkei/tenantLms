<?php

namespace App\Exports;

use App\Models\Certificate;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CertificateExport implements FromQuery, WithHeadings, ShouldAutoSize
{
    use Exportable;

    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        $id = $this->request->course ?? null;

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
                DB::raw("COALESCE(webinars.slug, qw.slug, bundles.slug) AS course_name"),
                DB::raw("COALESCE(webinars.teacher_id, bundles.teacher_id) AS teacher_id"),
                'certificates.type',
                DB::raw("COALESCE(quizzes_results.user_grade, certificates.user_grade, '0') as grade"),
                DB::raw("FROM_UNIXTIME(certificates.created_at, '%Y-%m-%d') as created_at"),
            );

        // Apply all filters exactly as you already do
        if ($id) {
            $query->where(function ($q) use ($id) {
                $q->where('webinars.id', $id)
                    ->orWhere('qw.id', $id)
                    ->orWhere('bundles.id', $id);
            });
        }

        if ($this->request->certificate) {
            $query->where('certificates.type', $this->request->certificate);
        }

        if ($this->request->referralCode){
            $query->where('affiliates_codes.code', $this->request->referralCode);
        }

        if ($this->request->full_name) {
            $search = $this->request->full_name;

            $query->where(function ($q) use ($search) {
                $q->where('users.full_name', 'LIKE', "%{$search}%")
                    ->orWhere('users.middle_name', 'LIKE', "%{$search}%")
                    ->orWhere('users.last_name', 'LIKE', "%{$search}%")
                    ->orWhere('users.email', 'LIKE', "%{$search}%")
                    ->orWhere('webinars.teacher_id', 'LIKE', "%{$search}%")
                    ->orWhere('qw.teacher_id', 'LIKE', "%{$search}%")
                    ->orWhere('bundles.teacher_id', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($this->request->completionFrom) || !empty($this->request->completionTo)) {
            if (!empty($this->request->completionFrom)) {
                $fromTimestamp = strtotime($this->request->completionFrom);
                $query->where('certificates.created_at', '>=', $fromTimestamp);
            }

            if (!empty($request->completionTo)) {
                // Add 23:59:59 to include the entire "to" date
                $toTimestamp = strtotime($this->request->completionTo . ' 23:59:59');
                $query->where('certificates.created_at', '<=', $toTimestamp);
            }
        }

        if (!empty($this->request->registeredFrom) || !empty($this->request->registeredTo)) {
            if (!empty($this->request->registeredFrom)) {
                $fromTimestamp = strtotime($this->request->registeredFrom);
                $query->where('users.created_at', '>=', $fromTimestamp);
            }

            if (!empty($this->request->registeredTo)) {
                // Add 23:59:59 to include the entire "to" date
                $toTimestamp = strtotime($this->request->registeredTo . ' 23:59:59');
                $query->where('users.created_at', '<=', $toTimestamp);
            }
        }

        if (!empty($this->request->enrollmentFrom) || !empty($this->request->enrollmentTo)) {
            $fromTimestamp = !empty($this->request->enrollmentFrom)
                ? strtotime($this->request->enrollmentFrom)
                : null;

            $toTimestamp = !empty($this->request->enrollmentTo)
                ? strtotime($this->request->enrollmentTo . ' 23:59:59')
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

        return $query;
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
