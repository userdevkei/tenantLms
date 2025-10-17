<?php
//
//namespace App\Exports;
//
//use Maatwebsite\Excel\Concerns\FromCollection;
//
//class AffiliateSummary implements FromCollection
//{
//    public $filters;
//    public $fields;
//    public function __construct($filters, $fields){
//        $this->filters = $filters;
//        $this->fields = $fields;
//    }
//    /**
//    * @return \Illuminate\Support\Collection
//    */
//    public function collection()
//    {
//        //
//    }
//}


namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\AffiliateCode;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AffiliateSummary implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public $filters;
    public $fields;

    public function __construct($filters, $fields)
    {
        $this->filters = $filters;
        $this->fields = $fields;
    }

    public function collection()
    {
        $filters = $this->filters;
        $fields = $this->fields;
        $filterActive = getGeneralOptionsSettings('filter_by_state_code_call_up_number_affiliate');
        $codes = explode(',', getGeneralOptionsSettings('referral_code'));

        $affiliate = AffiliateCode::leftJoin('affiliates', 'affiliates.affiliate_user_id', '=', 'affiliates_codes.user_id')
            ->leftJoin('sales', 'sales.buyer_id', '=', 'affiliates.referred_user_id')
            ->leftJoin('accounting', 'accounting.user_id', '=', 'sales.buyer_id')
            ->select(
                DB::raw("COUNT(DISTINCT affiliates.referred_user_id) as total_referrals"),
                DB::raw("COUNT(DISTINCT affiliates_codes.user_id) as referrers"),
                DB::raw("SUM(CASE WHEN accounting.is_registration_bonus = 1 THEN accounting.amount ELSE 0 END) AS registration_bonus"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_commission = 1 THEN accounting.amount ELSE 0 END) AS affiliate_commission"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_amount = 1 THEN accounting.amount ELSE 0 END) AS affiliate_amount"),
            )
            ->first();

        // Pre-aggregate content progress per webinar and user
        $fileProgress = DB::table('course_learning as cl')
            ->join('files as f', 'cl.file_id', '=', 'f.id')
            ->select('cl.user_id', 'f.webinar_id', DB::raw('COUNT(DISTINCT f.id) as files_completed'))
            ->groupBy('cl.user_id', 'f.webinar_id');

        $textLessonProgress = DB::table('course_learning as cl')
            ->join('text_lessons as tl', 'cl.text_lesson_id', '=', 'tl.id')
            ->select('cl.user_id', 'tl.webinar_id', DB::raw('COUNT(DISTINCT tl.id) as text_lessons_completed'))
            ->groupBy('cl.user_id', 'tl.webinar_id');

        $sessionProgress = DB::table('course_learning as cl')
            ->join('sessions as se', 'cl.session_id', '=', 'se.id')
            ->select('cl.user_id', 'se.webinar_id', DB::raw('COUNT(DISTINCT se.id) as sessions_completed'))
            ->groupBy('cl.user_id', 'se.webinar_id');

        $assignmentProgress = DB::table('webinar_assignment_history as wah')
            ->join('webinar_assignments as wa', 'wah.assignment_id', '=', 'wa.id')
            ->select('wah.student_id as user_id', 'wa.webinar_id', DB::raw('COUNT(DISTINCT wa.id) as assignments_completed'))
            ->groupBy('wah.student_id', 'wa.webinar_id');

        $quizProgress = DB::table('quizzes_results as qr')
            ->join('quizzes as q', 'qr.quiz_id', '=', 'q.id')
            ->where('qr.status', 'passed')
            ->select('qr.user_id', 'q.webinar_id', DB::raw('COUNT(DISTINCT q.id) as quizzes_completed'))
            ->groupBy('qr.user_id', 'q.webinar_id');


        // Precompute total items per webinar
        $webinarItems = DB::table('webinars as w')
            ->leftJoin('files as f', 'f.webinar_id', '=', 'w.id')
            ->leftJoin('text_lessons as tl', 'tl.webinar_id', '=', 'w.id')
            ->leftJoin('sessions as se', 'se.webinar_id', '=', 'w.id')
            ->leftJoin('webinar_assignments as wa', 'wa.webinar_id', '=', 'w.id')
            ->leftJoin('quizzes as q', 'q.webinar_id', '=', 'w.id')
            ->select(
                'w.id as webinar_id',
                DB::raw('COUNT(DISTINCT f.id) + COUNT(DISTINCT tl.id) + COUNT(DISTINCT se.id) + COUNT(DISTINCT wa.id) + COUNT(DISTINCT q.id) AS total_items')
            )
            ->groupBy('w.id');

        $affiliates = AffiliateCode::join('users', 'affiliates_codes.user_id', '=', 'users.id')
            ->leftJoin('affiliates', 'affiliates_codes.user_id', '=', 'affiliates.affiliate_user_id')
            ->leftJoin('sales', function($join) {
                $join->on('sales.buyer_id', '=', 'affiliates.referred_user_id')
                    ->whereNotNull('sales.webinar_id'); // only actual enrollments
            })
            ->leftJoin('accounting', 'accounting.user_id', '=', 'affiliates.referred_user_id')
            ->leftJoin('webinars', 'webinars.id', '=', 'sales.webinar_id')
            ->leftJoin('users as u', 'u.id', '=', 'affiliates.referred_user_id')
            // Pre-aggregated progress
            ->leftJoinSub($fileProgress, 'fp', function($join){
                $join->on('fp.user_id', '=', 'sales.buyer_id')
                    ->on('fp.webinar_id', '=', 'sales.webinar_id');
            })
            ->leftJoinSub($textLessonProgress, 'tp', function($join){
                $join->on('tp.user_id', '=', 'sales.buyer_id')
                    ->on('tp.webinar_id', '=', 'sales.webinar_id');
            })
            ->leftJoinSub($sessionProgress, 'sp', function($join){
                $join->on('sp.user_id', '=', 'sales.buyer_id')
                    ->on('sp.webinar_id', '=', 'sales.webinar_id');
            })
            ->leftJoinSub($assignmentProgress, 'ap', function($join){
                $join->on('ap.user_id', '=', 'sales.buyer_id')
                    ->on('ap.webinar_id', '=', 'sales.webinar_id');
            })
            ->leftJoinSub($quizProgress, 'qp', function($join){
                $join->on('qp.user_id', '=', 'sales.buyer_id')
                    ->on('qp.webinar_id', '=', 'sales.webinar_id');
            })
            ->leftJoinSub($webinarItems, 'wi', function($join){
                $join->on('wi.webinar_id', '=', 'sales.webinar_id');
            })
            ->select(
                'users.id as user_id', 'users.full_name as first_name', 'users.middle_name', 'users.last_name', 'users.gender', 'users.email', 'users.mobile as phone', DB::raw("'' as user_group"), DB::raw("'' as organization"), 'users.country', 'users.state', 'users.lga', 'affiliates_codes.code as affiliate_code',
                DB::raw("FROM_UNIXTIME(affiliates_codes.created_at, '%Y-%m-%d | %H:%i') AS registered_on"),
                DB::raw("COUNT(DISTINCT affiliates.referred_user_id) AS total_affiliates"),
                DB::raw("SUM(CASE WHEN accounting.is_registration_bonus = 1 THEN accounting.amount ELSE 0 END) AS total_registration_amount"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_commission = 1 THEN accounting.amount ELSE 0 END) AS total_affiliate_commission"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_amount = 1 THEN accounting.amount ELSE 0 END) AS referred_user_bonus"),
                DB::raw("COUNT(sales.buyer_id) AS enrollments"),
                DB::raw("COUNT(DISTINCT sales.buyer_id) AS enrollment"),
                DB::raw(" COUNT(DISTINCT CASE WHEN sales.id IS NOT NULL AND (COALESCE(fp.files_completed,0) + COALESCE(tp.text_lessons_completed,0) + COALESCE(sp.sessions_completed,0) + COALESCE(ap.assignments_completed,0) + COALESCE(qp.quizzes_completed,0)) = COALESCE(wi.total_items,0) THEN sales.buyer_id END) AS total_enrollment "),

                // Total fully completed courses across all students
                DB::raw("
            SUM(CASE
                WHEN sales.id IS NOT NULL
                AND (COALESCE(fp.files_completed,0) +
                     COALESCE(tp.text_lessons_completed,0) +
                     COALESCE(sp.sessions_completed,0) +
                     COALESCE(ap.assignments_completed,0) +
                     COALESCE(qp.quizzes_completed,0)) = COALESCE(wi.total_items,0)
                THEN 1
                ELSE 0
            END) AS completions
        "), 'users.status'
            )
            ->groupBy('affiliates_codes.code')
            ->orderByDesc('total_affiliates')
            ->orderBy('affiliates_codes.created_at', 'desc');

        // --- Apply filters ---
        if (!empty($filters['code'])) {
            $affiliates->where('affiliates_codes.code', $filters['code']);
        }

        if (!empty($filters['full_name'])) {
            $name = $filters['full_name'];
            $affiliates->where(function ($q) use ($name) {
                $q->where('users.full_name', 'LIKE', "%$name%")
                    ->orWhere('users.middle_name', 'LIKE', "%$name%")
                    ->orWhere('users.last_name', 'LIKE', "%$name%")
                    ->orWhere('users.email', 'LIKE', "%$name%")
                    ->orWhere('users.country', 'LIKE', "%$name%")
                    ->orWhere('users.state', 'LIKE', "%$name%")
                    ->orWhere('users.lga', 'LIKE', "%$name%")
                    ->orWhere('affiliates_codes.code', 'LIKE', "%$name%");
            });
        }

        if (!empty($filters['from']) && !empty($filters['to'])) {
            $affiliates->whereBetween(
                DB::raw("FROM_UNIXTIME(affiliates_codes.created_at, '%Y-%m-%d')"),
                [$filters['from'], $filters['to']]
            );
        }

        if (!empty($filters['organization_id'])) {
            $affiliates->where('users.organisation_id', $filters['organization_id']);
        }

        if (!empty($filters['group_id'])) {
            $affiliates->where('users.group_id', $filters['group_id']);
        }

        if (!empty($filters['status'])) {
            if ($filters['status'] === 'course_completed') {
                $affiliates->having('completions', '>', 0);
            } else {
                $affiliates->where('users.status', $filters['status']);
            }
        }

        if (!empty($filters['country'])) {
            $affiliates->where('users.country', $filters['country']);
        }
        if (!empty($filters['state'])) {
            $affiliates->where('users.state', $filters['state']);
        }
        if (!empty($filters['lga'])) {
            $affiliates->where('users.lga', $filters['lga']);
        }
        if (!empty($filters['gender'])) {
            $affiliates->where('users.gender', $filters['gender']);
        }

        if ($filterActive) {
            $affiliates->where(function ($query) use ($codes) {
                $query->whereNotIn('affiliates_codes.code', $codes)
                    ->orWhere(function ($query) use ($codes) {
                        $query->whereIn('affiliates_codes.code', $codes)
                            ->whereNotNull('u.call_up_number')
                            ->whereNotNull('u.state_code');
                    });
            });
        }

        $results = $affiliates->get();

        // ✅ Keep only requested fields
        return $results->map(function ($row) use ($fields) {
            return collect($row)->only($fields);
        });
    }

    public function headings(): array
    {
        $headingsMap = [
            'user_id' => 'User ID',
            'first_name' => 'First Name',
            'middle_name' => 'Middle Name',
            'last_name' => 'Last Name',
            'gender' => 'Gender',
            'email' => 'Email',
            'phone' => 'Phone Number',
            'user_group' => 'User Group',
            'organization' => 'Organizations',
            'country' => 'Country',
            'state' => 'State',
            'lga' => 'LGA',
            'affiliate_code' => 'Affiliate Code',
            'registered_on' => 'Registered On',
            'total_affiliates' => 'Total Affiliates',
            'total_registration_amount' => 'Total Registration Amount',
            'total_affiliate_commission' => 'Total Affiliate Commission',
            'referred_user_bonus' => 'Referred User Bonus',
            'enrollments' => 'Total Enrollments',
            'enrollment' => 'Unique Student Enrolled Course',
            'total_enrollment' => 'Total Students',
            'completions' => 'Total Courses Completed',
            'status' => 'Account Status',
        ];

        return array_map(fn($f) => $headingsMap[$f] ?? $f, $this->fields);
    }
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // row 1 (headings) bold
        ];
    }
}
