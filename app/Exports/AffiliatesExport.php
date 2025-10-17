<?php

namespace App\Exports;

use App\Models\AffiliateCode;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AffiliatesExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $affiliateId;

    public function __construct($affiliateId)
    {
        $this->affiliateId = $affiliateId;
    }
    public function collection()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $filterActive = getGeneralOptionsSettings('filter_by_state_code_call_up_number_affiliate');
        $codes = explode(',', getGeneralOptionsSettings('referral_code'));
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

// Main affiliates query
        $affs = DB::table('affiliates as a')
            ->join('sales as s', 's.buyer_id', '=', 'a.referred_user_id')
            ->join('users', 'users.id', '=', 's.buyer_id')
            ->join('webinars as w', 'w.id', '=', 's.webinar_id')
            ->leftJoin('accounting', 'accounting.user_id', '=', 's.buyer_id')
            ->join('affiliates_codes', 'affiliates_codes.user_id', '=', 'a.affiliate_user_id')
            // Join pre-aggregated progress
            ->leftJoinSub($fileProgress, 'fp', function($join){
                $join->on('fp.user_id', '=', 's.buyer_id')
                    ->on('fp.webinar_id', '=', 'w.id');
            })
            ->leftJoinSub($textLessonProgress, 'tp', function($join){
                $join->on('tp.user_id', '=', 's.buyer_id')
                    ->on('tp.webinar_id', '=', 'w.id');
            })
            ->leftJoinSub($sessionProgress, 'sp', function($join){
                $join->on('sp.user_id', '=', 's.buyer_id')
                    ->on('sp.webinar_id', '=', 'w.id');
            })
            ->leftJoinSub($assignmentProgress, 'ap', function($join){
                $join->on('ap.user_id', '=', 's.buyer_id')
                    ->on('ap.webinar_id', '=', 'w.id');
            })
            ->leftJoinSub($quizProgress, 'qp', function($join){
                $join->on('qp.user_id', '=', 's.buyer_id')
                    ->on('qp.webinar_id', '=', 'w.id');
            })
            ->select(
                'w.id as webinar_id', 's.buyer_id',
                'w.slug', 'users.country', 'users.state', 'users.lga', 'users.gender', 'users.email',
                DB::raw("CONCAT(COALESCE(users.full_name,''),' ',COALESCE(users.middle_name,''),' ',COALESCE(users.last_name,'')) as affiliate_name"),
                // Bonuses & commissions
                DB::raw("SUM(CASE WHEN accounting.is_registration_bonus = 1 THEN accounting.amount ELSE 0 END) AS registration_bonus"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_commission = 1 THEN accounting.amount ELSE 0 END) AS affiliate_commission"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_amount = 1 THEN accounting.amount ELSE 0 END) AS affiliate_amount"),
                // Date
                DB::raw("FROM_UNIXTIME(s.created_at, '%Y-%m-%d | %H:%i') AS date_created"),
                // Progress percentage calculation
                DB::raw("
                    ROUND(
                        (
                            COALESCE(fp.files_completed,0) +
                            COALESCE(tp.text_lessons_completed,0) +
                            COALESCE(sp.sessions_completed,0) +
                            COALESCE(ap.assignments_completed,0) +
                            COALESCE(qp.quizzes_completed,0)
                        ) * 100.0 /
                        GREATEST(
                            (SELECT COUNT(DISTINCT f2.id) FROM files f2 WHERE f2.webinar_id = w.id) +
                            (SELECT COUNT(DISTINCT tl2.id) FROM text_lessons tl2 WHERE tl2.webinar_id = w.id) +
                            (SELECT COUNT(DISTINCT se2.id) FROM sessions se2 WHERE se2.webinar_id = w.id) +
                            (SELECT COUNT(DISTINCT wa2.id) FROM webinar_assignments wa2 WHERE wa2.webinar_id = w.id) +
                            (SELECT COUNT(DISTINCT q2.id) FROM quizzes q2 WHERE q2.webinar_id = w.id),
                            1
                        ), 2
                    ) AS progress_percentage
                ")
            )
            ->where('a.affiliate_user_id', $this->affiliateId)
            ->groupBy('w.id', 's.buyer_id')
            ->orderByDesc('progress_percentage');

            if ($filterActive) {
                $affs->where(function ($query) use ($codes) {
                    $query->whereNotIn('affiliates_codes.code', $codes)
                        ->orWhere(function ($query) use ($codes) {
                            $query->whereIn('affiliates_codes.code', $codes)
                                ->whereNotNull('users.call_up_number')
                                ->whereNotNull('users.state_code');
                        });
                });
            }
            $rows = $affs->get();

        return $rows->map(function ($row) {
            return [
                $row->buyer_id,
                $row->affiliate_name,
                $row->gender,
                $row->email,
                $row->country,
                $row->state,
                $row->lga,
                $row->webinar_id,
                $row->slug,
                handlePrice($row->registration_bonus),
                handlePrice($row->affiliate_commission),
                handlePrice($row->affiliate_amount),
                $row->progress_percentage,
                $row->date_created,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Buyer ID',
            'Buyer Name',
            'Gender',
            'Email',
            'Country',
            'State',
            'LGA',
            'Webinar ID',
            'Slug',
            'Registration Bonus',
            'Affiliate Commission',
            'Affiliate Amount',
            'Completion %',
            'Date Enrolled',
        ];
    }
}

