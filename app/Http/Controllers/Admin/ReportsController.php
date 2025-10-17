<?php

namespace App\Http\Controllers\Admin;

use App\Exports\CertificateExport;
use App\Exports\WebinarReportExport;
use App\Http\Controllers\Controller;
use App\Jobs\CertificatesExport;
use App\Models\Bundle;
use App\Models\Group;
use App\Models\NotificationTemplate;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Certificate;
use App\User;
use App\Models\UserLoginHistory;
use App\Models\Sale;
use App\Models\Translation\SettingTranslation;
use App\Models\WebinarReport;
use App\Models\Webinar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\UserActivityExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportsController extends Controller
{
    public function courseCertificate(Request $request)
    {
        $id = $request->course ?? null;
        $course = Webinar::find($id);

        $bundles = Bundle::select('id', 'slug')->get();
        $webinars = Webinar::select('id', 'slug')->orderBy('slug', 'ASC')->get();

        $courses = $bundles->merge($webinars);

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
                DB::raw("COALESCE(webinars.slug, qw.slug, bundles.slug) AS course_name"),
                DB::raw("COALESCE(webinars.id, qw.id, bundles.id) AS webinar_id"),
                DB::raw("COALESCE(webinars.teacher_id, bundles.teacher_id) AS teacher_id"),
                'users.middle_name',
                'users.last_name',
                'users.email',
                'users.role_name as role',
                'certificates.type',
                DB::raw("DATE_FORMAT(users.created_date ,'%d-%m-%Y %h:%i:%s') as registered_at"),
                DB::raw("COALESCE(quizzes_results.user_grade, certificates.user_grade, '0') as grade"),
                DB::raw("COALESCE(quizzes_results.status,'NA') as status"),
                'certificates.created_at'
            );

            if ($id){
                $query->where(function ($q) use ($id) {
                    $q->where('webinars.id', $id)
                        ->orWhere('qw.id', $id)
                        ->orWhere('bundles.id', $id);
                    });
            }

            if ($request->certificate){
                $query->where('certificates.type', $request->certificate);
            }

            if ($request->referralCode){
                $query->where('affiliates_codes.code', $request->referralCode);
            }

            if ($request->full_name) {
                $search = $request->full_name;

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

        if (!empty($request->completionFrom) || !empty($request->completionTo)) {
            if (!empty($request->completionFrom)) {
                $fromTimestamp = strtotime($request->completionFrom);
                $query->where('certificates.created_at', '>=', $fromTimestamp);
            }

            if (!empty($request->completionTo)) {
                // Add 23:59:59 to include the entire "to" date
                $toTimestamp = strtotime($request->completionTo . ' 23:59:59');
                $query->where('certificates.created_at', '<=', $toTimestamp);
            }
        }

        if (!empty($request->registeredFrom) || !empty($request->registeredTo)) {
            if (!empty($request->registeredFrom)) {
                $fromTimestamp = strtotime($request->registeredFrom);
                $query->where('users.created_at', '>=', $fromTimestamp);
            }

            if (!empty($request->registeredTo)) {
                // Add 23:59:59 to include the entire "to" date
                $toTimestamp = strtotime($request->registeredTo . ' 23:59:59');
                $query->where('users.created_at', '<=', $toTimestamp);
            }
        }

        if (!empty($request->enrollmentFrom) || !empty($request->enrollmentTo)) {
            $fromTimestamp = !empty($request->enrollmentFrom)
                ? strtotime($request->enrollmentFrom)
                : null;

            $toTimestamp = !empty($request->enrollmentTo)
                ? strtotime($request->enrollmentTo . ' 23:59:59')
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

        $data = $query->take(5000)->get();

            $userGroups = Group::where('status', 'active')->orderBy('created_at', 'desc')->get();
            $organizations = User::select('id', 'full_name', 'created_at')
                ->where('role_name', Role::$organization)
                ->orderBy('created_at', 'desc')
                ->get();

            $pageTitle = 'Course Certificates';

        return view('admin.reports.course_certificates', compact('data', 'course', 'courses', 'id', 'pageTitle', 'userGroups', 'organizations'));
    }
    public function exportCertificates(Request $request)
    {
        $this->authorize('admin_users_export_excel');
        $user = auth()->user();
        CertificatesExport::dispatch($user->email, $request->all())->onQueue('default');
        return redirect()->route('admin.viewExportedFiles')->with([
            'success' => 'Export queued successfully. Kindly wait for download to complete.',
        ]);
        return (new CertificateExport($request))->download('certificates_'.time().'.xlsx');
    }
    public function issuedCertificates(Request $request)
    {
        $fdate = $request->fdate ?? date('Y-m-01');
        $tdate = $request->tdate ?? date('Y-m-d');
        $data = User::join('certificates', 'certificates.student_id', '=', 'users.id')
            ->leftJoin('quizzes_results', 'quizzes_results.id', 'certificates.quiz_result_id')
            ->leftJoin('webinars', 'webinars.id', 'certificates.webinar_id')
            ->whereRaw('certificates.created_at >= UNIX_TIMESTAMP(?) ', [$fdate])
            ->whereRaw('certificates.created_at <= UNIX_TIMESTAMP(?) ', [$tdate])
            ->select(
                'users.full_name as user_name',
                'users.middle_name',
                'users.last_name',
                'users.email',
                'users.role_name as role',
                'users.id',
                DB::raw("DATE_FORMAT(users.created_date ,'%d-%m-%Y %h:%i:%s') as registered_at"),
                DB::raw("COALESCE(certificates.user_grade,'0') as grade"),
                DB::raw("COALESCE(quizzes_results.status,'N/A') as status"),
                DB::raw("COALESCE(webinars.slug,'N/A') as course")
            )
            ->paginate(10);
        $pageTitle = 'Certificates Issued';
        return view('admin.reports.all_certificates', compact('data', 'fdate', 'tdate', 'pageTitle'));
    }
    public function userActivity(Request $request)
    {
        $fdate = $request->fdate ?? null;
        $tdate = $request->tdate ?? null;
        $search = $request->search ?? '';
        $action = $request->input('action');

        $login = UserLoginHistory::select(
                'user_id',
                DB::raw("MAX(FROM_UNIXTIME(user_login_histories.created_at, '%d-%m-%Y %h:%i:%s')) as last_activity"),
                DB::raw("MAX(user_login_histories.created_at) as logged_at"),
                DB::raw("MAX(user_login_histories.country) as country"),
                DB::raw("MAX(user_login_histories.os) as os"),
                DB::raw(
                    "
                        CONCAT(
                            FLOOR((MAX(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW()))) -
                                  MAX(COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW())))) / 86400), ' days, ',
                            MOD(FLOOR((MAX(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW()))) -
                                      MAX(COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW())))) / 3600), 24), ' hours, ',
                            MOD(FLOOR((MAX(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW()))) -
                                      MAX(COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW())))) / 60), 60), ' minutes, ',
                            MOD((MAX(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW()))) -
                                MAX(COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW())))), 60), ' seconds'
                        ) as study_time"
                ),
                DB::raw(
                    "
                        CONCAT(
                            FLOOR(SUM(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW())) -
                                      COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW()))) / 86400), ' days, ',
                            MOD(FLOOR(SUM(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW())) -
                                          COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW()))) / 3600), 24), ' hours, ',
                            MOD(FLOOR(SUM(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW())) -
                                          COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW()))) / 60), 60), ' minutes, ',
                            MOD(SUM(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW())) -
                                    COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW()))), 60), ' seconds'
                        ) as total_time"
                )
            )
            ->groupBy('user_id');

        $sales = Sale::whereRaw('sales.created_at >= UNIX_TIMESTAMP(?) ', [$fdate])
            ->whereRaw('sales.created_at <= UNIX_TIMESTAMP(?) ', [$tdate])
            ->select(
                'sales.buyer_id',
                DB::raw("MAX(FROM_UNIXTIME(sales.created_at, '%d-%m-%Y %h:%i:%s')) as last_enrollment"),
                DB::raw("COUNT(sales.id) as total_courses")
            )
            ->groupBy('sales.buyer_id');

        $certificates = Certificate::whereRaw('certificates.created_at >= UNIX_TIMESTAMP(?) ', [$fdate])
            ->whereRaw('certificates.created_at <= UNIX_TIMESTAMP(?) ', [$tdate])
            ->select(
                'certificates.student_id',
                DB::raw("COUNT(*) as certificates")
            )
            ->groupBy('student_id');

        $activity = User::leftJoinSub($login, 'logins', function ($join) {
            $join->on('logins.user_id', '=', 'users.id');
        })
            ->leftJoinSub($sales, 'sales', function ($join) {
                $join->on('sales.buyer_id', '=', 'users.id');
            })
            ->leftJoinSub($certificates, 'certs', function ($join) {
                $join->on('certs.student_id', '=', 'users.id');
            })
            ->select(
                'users.id',
                'users.full_name as user_name',
                'users.middle_name',
                'users.last_name',
                'users.email',
                'users.role_name as role',
                DB::raw("DATE_FORMAT(users.created_date ,'%d-%m-%Y %h:%i:%s') as registered_at"),
                DB::raw("COALESCE(logins.last_activity, 'N/A') as last_activity"),
                DB::raw("COALESCE(logins.country, 'N/A') as country"),
                DB::raw("COALESCE(logins.os,'N/A') as os"),
                DB::raw("COALESCE(logins.study_time,'0') as study_time"),
                DB::raw("COALESCE(logins.total_time,'0') as total_time"),
                DB::raw("COALESCE(sales.total_courses,'0') as courses"),
                DB::raw("COALESCE(sales.last_enrollment,'N/A') as last_enrollment"),
                DB::raw("COALESCE(certs.certificates,'0') as certificates")
            );

        if ($search){
            $activity->where(function ($query) use ($search) {
                $query->where('users.full_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('users.email', 'LIKE', '%' . $search . '%')
                    ->orWhere('users.role_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('users.middle_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('users.last_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('logins.country', 'LIKE', '%' . $search . '%')
                    ->orWhere('logins.os', 'LIKE', '%' . $search . '%');
            });
        }

        if ($fdate || $tdate){
            if ($fdate){
                $activity->whereRaw('logins.logged_at >= ?', [strtotime($fdate)]);
            }
            if ($tdate){
                $activity->whereRaw('logins.logged_at <= ?', [strtotime($tdate)]);
            }
        }

        if ($action == 'export') {
            $users = $activity->get();
            $webinarExport = new UserActivityExport($users);

            return Excel::download($webinarExport, 'user_activity_report.xlsx');
        }
        $pageTitle = 'User Activity Report';
        $activities = $activity->take(5000)->get();

        return view('admin.reports.user_activities', compact('activities', 'fdate', 'tdate', 'pageTitle', 'search'));
    }

    public function allUserData(Request $request)
    {
        $fdate = $request->fdate ?? date('Y-m-01');
        $tdate = $request->tdate ?? date('Y-m-d');
        $email = $request->email;
        $action = $request->input('action');

        $login = UserLoginHistory::whereDate('user_login_histories.created_at', '>=', $fdate)
            ->whereDate('user_login_histories.created_at', '<=', $tdate)
            ->select(
                'user_id',
                DB::raw("MAX(FROM_UNIXTIME(user_login_histories.created_at, '%d-%m-%Y %h:%i:%s')) as last_activity"),
                DB::raw("MAX(user_login_histories.country) as country"),
                DB::raw("MAX(user_login_histories.os) as os"),
                DB::raw("
                    CONCAT(
                        FLOOR((MAX(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW()))) -
                              MAX(COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW())))) / 86400), ' days, ',
                        MOD(FLOOR((MAX(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW()))) -
                                  MAX(COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW())))) / 3600), 24), ' hours, ',
                        MOD(FLOOR((MAX(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW()))) -
                                  MAX(COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW())))) / 60), 60), ' minutes, ',
                        MOD((MAX(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW()))) -
                            MAX(COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW())))), 60), ' seconds'
                    ) as study_time
                "),
                DB::raw("
                    CONCAT(
                        FLOOR(SUM(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW())) -
                                  COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW()))) / 86400), ' days, ',
                        MOD(FLOOR(SUM(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW())) -
                                      COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW()))) / 3600), 24), ' hours, ',
                        MOD(FLOOR(SUM(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW())) -
                                      COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW()))) / 60), 60), ' minutes, ',
                        MOD(SUM(COALESCE(user_login_histories.session_end_at, UNIX_TIMESTAMP(NOW())) -
                                COALESCE(user_login_histories.session_start_at, UNIX_TIMESTAMP(NOW()))), 60), ' seconds'
                    ) as total_time
                ")
            )
            ->groupBy('user_id');

        $sales = Sale::whereRaw('sales.created_at >= UNIX_TIMESTAMP(?) ', [$fdate])
            ->whereRaw('sales.created_at <= UNIX_TIMESTAMP(?) ', [$tdate])
            ->select(
                'sales.buyer_id',
                DB::raw("MAX(FROM_UNIXTIME(sales.created_at, '%d-%m-%Y %h:%i:%s')) as last_enrollment"),
                DB::raw("COUNT(sales.id) as total_courses")
            )
            ->groupBy('sales.buyer_id');

        $certificates = Certificate::whereRaw('certificates.created_at >= UNIX_TIMESTAMP(?) ', [$fdate])
            ->whereRaw('certificates.created_at <= UNIX_TIMESTAMP(?) ', [$tdate])
            ->select(
                'certificates.student_id',
                DB::raw("COUNT(*) as certificates")
            )
            ->groupBy('student_id');

        $all_user_data = User::leftJoinSub($login, 'logins', function ($join) {
                $join->on('logins.user_id', '=', 'users.id');
            })
            ->leftJoinSub($sales, 'sales', function ($join) {
                $join->on('sales.buyer_id', '=', 'users.id');
            })
            ->leftJoinSub($certificates, 'certs', function ($join) {
                $join->on('certs.student_id', '=', 'users.id');
            })
            ->select(
                'users.id',
                'users.full_name as user_name',
                'users.middle_name',
                'users.last_name',
                'users.email',
                'users.role_name as role',
                DB::raw("DATE_FORMAT(users.created_date ,'%d-%m-%Y %h:%i:%s') as registered_at"),
                DB::raw("COALESCE(logins.last_activity, 'N/A') as last_activity"),
                DB::raw("COALESCE(logins.country, 'N/A') as country"),
                DB::raw("COALESCE(logins.os,'N/A') as os"),
                DB::raw("COALESCE(logins.study_time,'0') as study_time"),
                DB::raw("COALESCE(logins.total_time,'0') as total_time"),
                DB::raw("COALESCE(sales.total_courses,'0') as courses"),
                DB::raw("COALESCE(sales.last_enrollment,'N/A') as last_enrollment"),
                DB::raw("COALESCE(certs.certificates,'0') as certificates")
            );

        // ✅ Apply email filter
        if (!empty($email)) {
            $all_user_data->where('users.email', 'like', "%$email%");
        }

        // Export to Excel if requested
        if ($action == 'export') {
            $users = $all_user_data->get();
            $webinarExport = new UserActivityExport($users);
            return Excel::download($webinarExport, 'user_activity_report.xlsx');
        }

        // Paginated results
        $all_user_data = $all_user_data->paginate(10);

        return view('admin.reports.all_user_data', compact('all_user_data', 'fdate', 'tdate'));
    }


    public function reasons(Request $request)
    {
        $this->authorize('admin_report_reasons');

        $value = [];

        $settings = Setting::where('name', 'report_reasons')->first();

        $locale = $request->get('locale', getDefaultLocale());
        storeContentLocale($locale, $settings->getTable(), $settings->id);

        if (!empty($settings) and !empty($settings->value)) {
            $value = json_decode($settings->value, true);
        }


        $data = [
            'pageTitle' => trans('admin/pages/setting.report_reasons'),
            'value' => $value,
        ];


        return view('admin.reports.reasons', $data);
    }

    public function storeReasons(Request $request)
    {
        $this->authorize('admin_report_reasons');

        $name = 'report_reasons';

        $values = $request->get('value', null);

        if (!empty($values)) {
            $locale = $request->get('locale', getDefaultLocale());

            $values = array_filter($values, function ($val) {
                if (is_array($val)) {
                    return array_filter($val);
                } else {
                    return !empty($val);
                }
            });

            $values = json_encode($values);
            $values = str_replace('record', rand(1, 600), $values);

            $settings = Setting::updateOrCreate(
                ['name' => $name],
                [
                    'updated_at' => time(),
                ]
            );

            SettingTranslation::updateOrCreate(
                [
                    'setting_id' => $settings->id,
                    'locale' => mb_strtolower($locale)
                ],
                [
                    'value' => $values,
                ]
            );

            cache()->forget('settings.' . $name);
        }

        removeContentLocale();

        return back();
    }

    public function webinarsReports(Request $request)
    {
        $this->authorize('admin_webinar_reports');

        $reports = WebinarReport::with(['user' => function ($query) {
            $query->select('id', 'full_name', 'email');
        }, 'webinar' => function ($query) {
            $query->select('id', 'slug');
        }]);

        if ($request->fdate || $request->tdate) {
            $fdate = $request->get('fdate');
            $fdate = Carbon::parse($fdate)->startOfDay();
            $tdate = $request->get('tdate');
            $tdate = Carbon::parse($tdate)->endOfDay();
            if (!empty($fdate)) {
                $reports->where('created_at', '>=', strtotime($fdate));
            }
            if (!empty($tdate)) {
                $reports->where('created_at', '<=', strtotime($tdate));
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $reports->where(function ($query) use ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%")
                        ->orWhere('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                    ->orWhereHas('webinar', function ($q) use ($search) {
                        $q->where('slug', 'like', "%{$search}%");
                    })
                    ->orWhere('reason', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->action == 'export') {
            $users = $reports->orderBy('webinar_reports.created_at', 'desc')->get();
            $webinarExport = new WebinarReportExport($users);
            return Excel::download($webinarExport, 'webinar_reports_report.xlsx');
        }

        $reports = $reports->orderBy('webinar_reports.created_at', 'desc')->take(5000)->get();

        $data = [
            'pageTitle' => trans('admin/pages/comments.classes_reports'),
            'reports' => $reports,
            'fdate' => $request->get('fdate', null),
            'tdate' => $request->get('tdate', null),
            'search' => $request->get('search', null)
        ];

        return view('admin.webinars.reports', $data);
    }

    public function delete($id)
    {
        $this->authorize('admin_webinar_reports_delete');

        $report = WebinarReport::findOrFail($id);

        $report->delete();

        return redirect()->back();
    }
}
