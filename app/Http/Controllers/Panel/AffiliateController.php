<?php

namespace App\Http\Controllers\Panel;

use App\Exports\AffiliatesExport;
use App\Exports\ExportUserAffiliate;
use App\Http\Controllers\Controller;
use App\Models\Accounting;
use App\Models\Affiliate;
use App\Models\AffiliateCode;
use App\Models\Api\User;
use App\Models\Api\Webinar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class AffiliateController extends Controller
{
    public function affiliates(Request $request)
    {
        $this->authorize("panel_marketing_affiliates");
        $filterActive = getGeneralOptionsSettings('filter_by_state_code_call_up_number_affiliate');
        $codes = explode(',', getGeneralOptionsSettings('referral_code'));

        $user = auth()->user();
        $filters = $request->all();

        $query = AffiliateCode::leftJoin('affiliates', 'affiliates.affiliate_user_id', '=', 'affiliates_codes.user_id')
            ->leftJoin('sales', 'sales.buyer_id', '=', 'affiliates.referred_user_id')
            ->leftJoin('accounting', 'accounting.user_id', '=', 'sales.buyer_id')
            ->leftJoin('users', 'users.id', '=', 'affiliates.referred_user_id')
            ->select(
                DB::raw("affiliates_codes.code as affiliate_code"),
                DB::raw("COUNT(DISTINCT affiliates.referred_user_id) as total_referrals"),
                DB::raw("COUNT(DISTINCT sales.webinar_id) as total_courses"),
                DB::raw("COUNT(sales.webinar_id) as coursesEnrollments"),
                DB::raw("COUNT(DISTINCT sales.buyer_id) as referrers"),
                DB::raw("SUM(CASE WHEN accounting.is_registration_bonus = 1 THEN accounting.amount ELSE 0 END) AS registration_bonus"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_commission = 1 THEN accounting.amount ELSE 0 END) AS affiliate_commission"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_amount = 1 THEN accounting.amount ELSE 0 END) AS affiliate_amount"),
            )
            ->where(['affiliates_codes.user_id' => $user->id]);
            if ($filterActive) {
                $query->where(function($q) use ($codes) {
                    // Include records without referral_code in the list
                    $q->whereNotIn('affiliates_codes.code', $codes)
                        // OR include records with referral_code but only if both fields are not null
                        ->orWhere(function($subQ) use ($codes) {
                            $subQ->whereIn('affiliates_codes.code', $codes)
                                ->whereNotNull('users.call_up_number')
                                ->whereNotNull('users.state_code');
                        });
                });
            }

        $affiliate = $query->first();

        $webinars = AffiliateCode::leftJoin('affiliates', 'affiliates.affiliate_user_id', '=', 'affiliates_codes.user_id')
            ->leftJoin('sales', 'sales.buyer_id', '=', 'affiliates.referred_user_id')
            ->join('webinars', 'webinars.id', '=', 'sales.webinar_id')
            ->where(['affiliates_codes.user_id' => $user->id, 'webinars.status' => Webinar::$active])
            ->select('webinars.id', 'slug')
            ->groupBy('webinars.id', 'slug')
            ->get();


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

        $affiliates = User::join('affiliates_codes', 'affiliates_codes.user_id', '=', 'users.id')
            ->join('affiliates', 'affiliates_codes.user_id', '=', 'affiliates.affiliate_user_id')
            ->join('users as u', 'u.id', '=', 'affiliates.referred_user_id')
            ->leftJoin('sales', 'sales.buyer_id', '=', 'affiliates.referred_user_id')
            ->leftJoin('accounting', 'accounting.user_id', '=', 'affiliates.referred_user_id')
            ->leftJoin('webinars', 'webinars.id', '=', 'sales.webinar_id')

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

            ->select('u.id as learner_id', 'u.gender', 'users.id', 'affiliates_codes.code', 'u.email', 'slug',
                DB::raw("CONCAT(COALESCE(u.full_name, ''),' ', COALESCE(u.middle_name, ''), ' ', COALESCE(u.last_name, '')) AS affiliate_name"),
                DB::raw("FROM_UNIXTIME(u.created_at, '%Y-%m-%d') AS date_created"),
                DB::raw("COUNT(sales.webinar_id) AS enrollments"),
                DB::raw("SUM(CASE WHEN accounting.is_registration_bonus = 1 THEN accounting.amount ELSE 0 END) AS registration_bonus"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_commission = 1 THEN accounting.amount ELSE 0 END) AS affiliate_commission"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_amount = 1 THEN accounting.amount ELSE 0 END) AS affiliate_amount"),
                DB::raw("
                    SUM(
                        CASE
                            WHEN sales.id IS NOT NULL
                            AND wi.total_items > 0
                            AND (
                                COALESCE(fp.files_completed,0) +
                                COALESCE(tp.text_lessons_completed,0) +
                                COALESCE(sp.sessions_completed,0) +
                                COALESCE(ap.assignments_completed,0) +
                                COALESCE(qp.quizzes_completed,0)
                            ) >= wi.total_items
                            THEN 1
                            ELSE 0
                        END
                    ) AS completed_courses
                ")
            )
            ->where('affiliates_codes.user_id', $user->id)
            ->groupBy('learner_id')
            ->orderByDesc('enrollments')
            ->orderByDesc('completed_courses');

        // filter by full_name (search inside user fields)
        if (!empty($filters['full_name'])) {
            $name = $filters['full_name'];
            $affiliates->where(function ($q) use ($name) {
                $q->where('u.full_name', 'LIKE', "%$name%")
                    ->orWhere('u.middle_name', 'LIKE', "%$name%")
                    ->orWhere('u.last_name', 'LIKE', "%$name%")
                    ->orWhere('slug', 'LIKE', "%$name%");
            });
        }

        // filter by date range
        if (!empty($filters['from']) && !empty($filters['to'])) {
            $affiliates->whereBetween(
                DB::raw("FROM_UNIXTIME(users.created_at, '%Y-%m-%d')"),
                [$filters['from'], $filters['to']]
            );
        }

        if (!empty($filters['status'])) {
            if ($filters['status'] == 'complete') {
                $affiliates->having('completed_courses', '>', 0);
            }else{
                $affiliates->having('completed_courses', '=', 0);
            }
        }

        if (!empty($filters['webinar'])) {
            $affiliates->where('webinars.id', $filters['webinar']);
        }

        if ($filterActive) {
            $affiliates->where(function($q) use ($codes) {
                // Include records without referral_code in the list
                $q->whereNotIn('affiliates_codes.code', $codes)
                    // OR include records with referral_code but only if both fields are not null
                    ->orWhere(function($subQ) use ($codes) {
                        $subQ->whereIn('affiliates_codes.code', $codes)
                            ->whereNotNull('u.call_up_number')
                            ->whereNotNull('u.state_code');
                    });
            });
        }

        $affiliates = $affiliates->take(2000)->get();


        $totalCoursesCompleted = $affiliates->where('completed_courses', '>', 0)->sum('completed_courses');
        $totalStudentsCompleted = $affiliates->where('completed_courses', '>', 0)->pluck('learner_id')->unique()->count();
        $affiliateCode = $user->affiliateCode;

        $data = [
            'pageTitle' => trans('panel.affiliates_page'),
            'affiliateCode' => $affiliateCode,
            'registrationBonus' => $affiliate->registration_bonus,
            'affiliateBonus' => $affiliate->affiliate_bonus,
            'affiliatesCount' => $affiliate->total_referrals,
            'affiliates' => $affiliates,
            'totalEnrolments' => $affiliate->coursesEnrollments,
            'allAffiliateAmounts' => $affiliate->registration_bonus,
            'allAffiliateCommissionAmounts' => $affiliate->affiliate_commission,
            'coursesEnrolled' => $affiliate->total_courses,
            'totalCoursesCompleted' => $totalCoursesCompleted,
            'totalStudentsEnrolled' => $affiliate->referrers,
            'totalStudentsCompleted' => $totalStudentsCompleted,
            'webinars' => $webinars,
        ];

        return view('web.default.panel.marketing.affiliates', $data);
    }
    private function makeUserAffiliateCode($user)
    {
        $code = mt_rand(100000, 999999);

        $check = AffiliateCode::where('code', $code)->first();

        if (!empty($check)) {
            return $this->makeUserAffiliateCode($user);
        }

        $affiliateCode = AffiliateCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'created_at' => time()
        ]);

        return $affiliateCode;
    }
    public function exportReferrals(Request $request)
    {
        $filters = $request->all();
        $user = auth()->user();
        return Excel::download(new ExportUserAffiliate($user->id, $filters), 'referrals_'.time().'.xlsx');
    }
}
