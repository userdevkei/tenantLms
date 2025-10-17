<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AffiliatesExport;
use App\Exports\AffiliateSummary;
use App\Exports\ReferralHistoryExport;
use App\Exports\ReferralUsersExport;
use App\Http\Controllers\Controller;
use App\Jobs\AffiliateReport;
use App\Models\Accounting;
use App\Models\Affiliate;
use App\Models\AffiliateCode;
use App\Models\Api\User;
use App\Models\Group;
use App\Models\Role;
use App\Models\Webinar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReferralController extends Controller
{
    public function history(Request $request, $export = false)
    {
        $this->authorize('admin_referrals_history');

        $filterActive = getGeneralOptionsSettings('filter_by_state_code_call_up_number_affiliate');
        $codes = explode(',', getGeneralOptionsSettings('referral_code'));

        $filters = $request->all();

        $aff = AffiliateCode::join('affiliates', 'affiliates.affiliate_user_id', '=', 'affiliates_codes.user_id')
            ->leftJoin('sales', 'sales.buyer_id', '=', 'affiliates.referred_user_id')
            ->leftJoin('accounting', 'accounting.user_id', '=', 'sales.buyer_id')
            ->leftJoin('users', 'users.id', '=', 'affiliates.referred_user_id')
            ->select(
                DB::raw("COUNT(DISTINCT affiliates.referred_user_id) as total_referrals"),
                DB::raw("COUNT(DISTINCT affiliates_codes.user_id) as referrers"),
                DB::raw("COUNT(DISTINCT sales.webinar_id) as total_courses"),
                DB::raw("COUNT(sales.webinar_id) as coursesEnrollments"),
                DB::raw("COUNT(DISTINCT sales.buyer_id) as enrollments"),
                DB::raw("SUM(CASE WHEN accounting.is_registration_bonus = 1 THEN accounting.amount ELSE 0 END) AS registration_bonus"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_commission = 1 THEN accounting.amount ELSE 0 END) AS affiliate_commission"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_amount = 1 THEN accounting.amount ELSE 0 END) AS affiliate_amount"),
                'users.call_up_number', 'users.state_code'
            );

        if ($filterActive) {
            $aff->where(function ($query) use ($codes) {
                $query->whereNotIn('affiliates_codes.code', $codes)
                    ->orWhere(function ($query) use ($codes) {
                        $query->whereIn('affiliates_codes.code', $codes)
                            ->whereNotNull('users.call_up_number')
                            ->whereNotNull('users.state_code');
                    });
            });
        }
        $affiliate = $aff->first();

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
            ->leftJoin('users as u', 'u.id', '=', 'affiliates.referred_user_id')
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

            ->select(
                'users.id',
                'affiliates_codes.code',
                'users.email',
                DB::raw("CONCAT(COALESCE(users.full_name, ''),' ', COALESCE(users.middle_name, ''), ' ', COALESCE(users.last_name, '')) AS affiliate_name"),
                DB::raw("COUNT(DISTINCT affiliates.referred_user_id) AS affiliate_count"),
                DB::raw("FROM_UNIXTIME(affiliates_codes.created_at, '%Y-%m-%d') AS date_created"),
                DB::raw("COUNT(sales.buyer_id) AS enrollments"),
                DB::raw("COUNT(DISTINCT sales.buyer_id) AS enrollment"),
                DB::raw("SUM(CASE WHEN accounting.is_registration_bonus = 1 THEN accounting.amount ELSE 0 END) AS registration_bonus"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_commission = 1 THEN accounting.amount ELSE 0 END) AS affiliate_commission"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_amount = 1 THEN accounting.amount ELSE 0 END) AS affiliate_amount"),

                // Distinct students who completed at least one course
                DB::raw("
            COUNT(DISTINCT CASE
                WHEN sales.id IS NOT NULL
                AND (COALESCE(fp.files_completed,0) +
                     COALESCE(tp.text_lessons_completed,0) +
                     COALESCE(sp.sessions_completed,0) +
                     COALESCE(ap.assignments_completed,0) +
                     COALESCE(qp.quizzes_completed,0)) = COALESCE(wi.total_items,0)
                THEN sales.buyer_id
            END) AS completed
        "),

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
            END) AS total_completed_courses
        ")
            )
            ->groupBy('affiliates_codes.code')
            ->orderByDesc('affiliate_count')
            ->orderBy('affiliates_codes.created_at', 'desc');

        // filter by code
        if (!empty($filters['code'])) {
            $affiliates->where('affiliates_codes.code', $filters['code']);
        }

        // filter by full_name (search inside user fields)
        if (!empty($filters['full_name'])) {
            $name = $filters['full_name'];
            $affiliates->where(function ($q) use ($name) {
                $q->where('users.full_name', 'LIKE', "%$name%")
                    ->orWhere('users.middle_name', 'LIKE', "%$name%")
                    ->orWhere('users.last_name', 'LIKE', "%$name%")
                    ->orWhere('users.email', 'LIKE', "%$name%")
                    ->orWhere('webinars.slug', 'LIKE', "%$name%")
                    ->orWhere('users.country', 'LIKE', "%$name%")
                    ->orWhere('users.state', 'LIKE', "%$name%")
                    ->orWhere('users.lga', 'LIKE', "%$name%")
                    ->orWhere('affiliates_codes.code', 'LIKE', "%$name%");
            });
        }

        // filter by date range
        if (!empty($filters['from']) && !empty($filters['to'])) {
            $affiliates->whereBetween(
                DB::raw("FROM_UNIXTIME(affiliates_codes.created_at, '%Y-%m-%d')"),
                [$filters['from'], $filters['to']]
            );
        }

        // filter by organization
        if (!empty($filters['organization_id'])) {
            $affiliates->where('users.organisation_id', $filters['organization_id']);
        }

        // filter by group
        if (!empty($filters['group_id'])) {
            $affiliates->where('users.group_id', $filters['group_id']);
        }

        if ($export) {
            // filter by status
            if (!empty($filters['status'])) {
                if ($filters['status'] === 'course_completed') {
                    $affiliates->having('completed', '>', 0);
                } else {
                    $affiliates->where('users.status', $filters['status']);
                }
            }
        }

        // filter by country, state, lga
        if (!empty($filters['country'])) {
            $affiliates->where('users.country', $filters['country']);
        }
        if (!empty($filters['state'])) {
            $affiliates->where('users.state', $filters['state']);
        }
        if (!empty($filters['lga'])) {
            $affiliates->where('users.lga', $filters['lga']);
        }

        // filter by gender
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
        $affs = $affiliates->get();

        $countries = User::where('role_name', Role::$user)->whereNotNull('country')->pluck('country')->unique()->sort()->values()->toArray();
        $states = User::where('role_name', Role::$user)->whereNotNull('state')->distinct()->pluck('state')->sort()->values()->toArray();
        $lgas = User::where('role_name', Role::$user)->whereNotNull('lga')->distinct()->pluck('lga')->sort()->values()->toArray();
        $codes = AffiliateCode::all();
        $userGroups = Group::where('status', 'active')->orderBy('created_at', 'desc')->get();
        $organizations = User::select('id', 'full_name', 'created_at')
            ->where('role_name', Role::$organization)
            ->orderBy('created_at', 'desc')
            ->get();


        $data = [
            'pageTitle' => trans('admin/main.referrals_history'),
            'affiliatesCount' => $affiliate->total_referrals,
            'affiliateUsersCount' => $affiliate->referrers,
            'allAffiliateAmounts' => $affiliate->affiliate_amount,
            'allAffiliateCommissionAmounts' => $affiliate->affiliate_commission,
            'affiliates' => $affs,
            'lgas' => $lgas,
            'countries' => $countries,
            'states' => $states,
            'codes' => $codes,
            'userGroups' => $userGroups,
            'organizations' => $organizations,
            'coursesEnrolled' => $affiliate->total_courses,
            'coursesEnrollments' => $affiliate->coursesEnrollments,
            'totalCoursesCompleted'   => $affs->sum('total_completed_courses'),
            'totalStudentsCompleted'  => $affs->sum('completed'),
            'totalStudentsEnrolled'   => $affiliate->enrollments,
        ];

        if ($export) {
            return $affs;
        }

        return view('admin.referrals.history', $data);
    }
    public function viewAffiliateUser($id, $export = false)
    {
        $this->authorize('admin_referrals_history');
        $filterActive = getGeneralOptionsSettings('filter_by_state_code_call_up_number_affiliate');
        $codes = explode(',', getGeneralOptionsSettings('referral_code'));

        $aff = AffiliateCode::leftJoin('affiliates', 'affiliates.affiliate_user_id', '=', 'affiliates_codes.user_id')
            ->leftJoin('sales', 'sales.buyer_id', '=', 'affiliates.referred_user_id')
            ->leftJoin('accounting', 'accounting.user_id', '=', 'sales.buyer_id')
            ->leftJoin('users', 'users.id', '=', 'affiliates.referred_user_id')
            ->select(
                DB::raw("affiliates_codes.code as affiliate_code"),
                DB::raw("COUNT(DISTINCT affiliates.referred_user_id) as total_referrals"),
                DB::raw("COUNT(DISTINCT sales.webinar_id) as total_courses"),
                DB::raw("COUNT(sales.webinar_id) as coursesEnrollments"),
                DB::raw("COUNT(sales.buyer_id) as referrers"),
                DB::raw("SUM(CASE WHEN accounting.is_registration_bonus = 1 THEN accounting.amount ELSE 0 END) AS registration_bonus"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_commission = 1 THEN accounting.amount ELSE 0 END) AS affiliate_commission"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_amount = 1 THEN accounting.amount ELSE 0 END) AS affiliate_amount"),
                'users.call_up_number', 'users.state_code'
            )
            ->where(['affiliates_codes.user_id' => $id]);

            if ($filterActive) {
                $aff->where(function ($query) use ($codes) {
                    $query->whereNotIn('affiliates_codes.code', $codes)
                        ->orWhere(function ($query) use ($codes) {
                            $query->whereIn('affiliates_codes.code', $codes)
                                ->whereNotNull('users.call_up_number')
                                ->whereNotNull('users.state_code');
                        });
                });
            }
            $affiliate = $aff->first();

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
            ->join('affiliates_codes', 'affiliates_codes.user_id', '=', 'a.affiliate_user_id')
            ->leftJoin('accounting', 'accounting.user_id', '=', 's.buyer_id')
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
                'users.id',
                'w.id as webinar_id',
                'w.slug',
                DB::raw("CONCAT(COALESCE(users.full_name,''),' ',COALESCE(users.middle_name,''),' ',COALESCE(users.last_name,'')) as affiliate_name"),
                // Bonuses & commissions
                DB::raw("SUM(CASE WHEN accounting.is_registration_bonus = 1 THEN accounting.amount ELSE 0 END) AS registration_bonus"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_commission = 1 THEN accounting.amount ELSE 0 END) AS affiliate_commission"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_amount = 1 THEN accounting.amount ELSE 0 END) AS affiliate_amount"),
                // Date
                DB::raw("FROM_UNIXTIME(s.created_at, '%Y-%m-%d') AS date_created"),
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
                "),
                // Total completed courses = count where progress is 100
                DB::raw("
                    SUM(
                        CASE WHEN (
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
                            )
                        ) = 100 THEN 1 ELSE 0 END
                    ) AS total_completed_courses
                ")
            )
            ->where('a.affiliate_user_id', $id)
            ->groupBy('w.id', 's.buyer_id')
            ->orderByDesc('progress_percentage')
            ->take(2000);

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

        $affiliates = $affs->get();

        $completed = $affiliates->where('progress_percentage', 100)->pluck('id')->unique()->count();
        $enrolledInACourse = $affiliates->pluck('id')->unique()->count();

        $data = [
            'pageTitle' => trans('admin/main.referrals_history'),
            'affiliatesCount' => $affiliate->total_referrals,
            'affiliateUsersCount' => $affiliate->referrers,
            'allAffiliateAmounts' => $affiliate->affiliate_amount,
            'allAffiliateCommissionAmounts' => $affiliate->affiliate_commission,
            'affiliates' => $affiliates,
            'affiliate_code' => $affiliate->affiliate_code,
            'coursesEnrolled' => $affiliate->total_courses,
            'totalCoursesCompleted'   => $affiliates->sum('total_completed_courses'),
            'totalStudentsCompleted'  => $completed,
            'totalStudentsEnrolled'   => $enrolledInACourse,
            'coursesEnrollments' => $affiliate->coursesEnrollments,
        ];

        if ($export) {
            return $affiliates;
        }
        return view('admin.referrals.affiliateUser', $data);
    }
    public function viewAffiliateStudents($id, $export = false)
    {
        $this->authorize('admin_referrals_history');
        $filterActive = getGeneralOptionsSettings('filter_by_state_code_call_up_number_affiliate');
        $codes = explode(',', getGeneralOptionsSettings('referral_code'));

        $aff = AffiliateCode::leftJoin('affiliates', 'affiliates.affiliate_user_id', '=', 'affiliates_codes.user_id')
            ->leftJoin('sales', 'sales.buyer_id', '=', 'affiliates.referred_user_id')
            ->leftJoin('accounting', 'accounting.user_id', '=', 'sales.buyer_id')
            ->leftJoin('users', 'users.id', '=', 'affiliates.referred_user_id')
            ->select(
                DB::raw("affiliates_codes.code as affiliate_code"),
                DB::raw("COUNT(DISTINCT affiliates.referred_user_id) as total_referrals"),
                DB::raw("COUNT(sales.buyer_id) as referrers"),
                DB::raw("SUM(CASE WHEN accounting.is_registration_bonus = 1 THEN accounting.amount ELSE 0 END) AS registration_bonus"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_commission = 1 THEN accounting.amount ELSE 0 END) AS affiliate_commission"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_amount = 1 THEN accounting.amount ELSE 0 END) AS affiliate_amount"),
            )
            ->where(['affiliates_codes.user_id' => $id]);

            if ($filterActive) {
                $aff->where(function ($query) use ($codes) {
                    $query->whereNotIn('affiliates_codes.code', $codes)
                        ->orWhere(function ($query) use ($codes) {
                            $query->whereIn('affiliates_codes.code', $codes)
                                ->whereNotNull('users.call_up_number')
                                ->whereNotNull('users.state_code');
                        });
                });
            }
            $affiliate = $aff->first();

        // Main affiliates query
        $affs = DB::table('affiliates as a')
            ->join('users', 'users.id', '=', 'a.referred_user_id')
            ->leftJoin('sales as s', 's.buyer_id', '=', 'a.referred_user_id')
            ->leftJoin('affiliates_codes', 'affiliates_codes.user_id', '=', 'a.affiliate_user_id')
            ->select(
                'users.id',
                DB::raw("CONCAT(COALESCE(users.full_name,''),' ',COALESCE(users.middle_name,''),' ',COALESCE(users.last_name,'')) as affiliate_name"),
                'gender', 'email', 'mobile as phone', 'call_up_number', 'state_code',
                DB::raw("FROM_UNIXTIME(users.created_at, '%Y-%m-%d') AS registered_date"),
                DB::raw("CASE WHEN s.webinar_id IS NULL THEN 'No' ELSE 'Yes' END AS enrolled"),
            )
            ->where('a.affiliate_user_id', $id)
            ->groupBy('users.id')
            ->orderByDesc('enrolled')
            ->orderBy('registered_date', 'desc')
            ->orderByDesc('affiliate_name', 'asc');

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

            $affiliates = $affs->get();

        $data = [
            'pageTitle' => trans('admin/main.referrals_history'),
            'affiliatesCount' => $affiliate->total_referrals,
            'affiliateUsersCount' => $affiliate->referrers,
            'allAffiliateAmounts' => $affiliate->affiliate_amount,
            'allAffiliateCommissionAmounts' => $affiliate->affiliate_commission,
            'affiliates' => $affiliates,
            'affiliate_code' => $affiliate->affiliate_code,
        ];

        if ($export) {
            return $affiliates;
        }
        return view('admin.referrals.affiliateStudents', $data);
    }

    public function exportAffiliates($affiliateId)
    {
        return Excel::download(new AffiliatesExport($affiliateId), 'affiliate_history_per_affiliate_code_'.time().'.xlsx');
    }

    public function users($export = false)
    {
        $this->authorize('admin_referrals_users');


        $affiliates = Affiliate::query()
            ->with([
                'affiliateUser' => function ($query) {
                    $query->select('id', 'full_name', 'role_id', 'role_name', 'affiliate');
                    $query->with([
                        'affiliateCode',
                        'userGroup'
                    ]);
                },
            ])
            ->groupBy('affiliate_user_id')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $data = [
            'pageTitle' => trans('admin/main.users'),
            'affiliates' => $affiliates
        ];

        if ($export) {
            return $affiliates;
        }

        return view('admin.referrals.users', $data);
    }

    public function exportExcel(Request $request)
    {
        $this->authorize('admin_referrals_export');
        $filters = $request->filters;
        $fields = $request->fields;
        return Excel::download(new AffiliateSummary($filters, $fields), 'affiliate_code_summary_'.time().'.xlsx');
    }
    public function detailedExcel(Request $request)
    {
        $this->authorize('admin_referrals_export');
        $filters = $request->filters;
        $fields = $request->fields;
        $user = auth()->user();
        AffiliateReport::dispatch($user->email, $fields,  $filters)->onQueue('default');
        return redirect()->route('admin.viewExportedFiles')->with('success', 'Download initiated successfully. Email notification will be sent after export is completed.');
    }
    public function affiliateReport(Request $request)
    {
        return Excel::download(new \App\Exports\AffiliateReport($request), 'affiliate_history_'.time().'.xlsx');
    }
}
