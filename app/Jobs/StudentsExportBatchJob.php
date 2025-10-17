<?php
namespace App\Jobs;
use App\Mail\ExportReadyMail;
use App\Models\Api\User;
use Carbon\Carbon;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
class StudentsExportBatchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    protected $email;
    protected $filters;
    protected $fields;

    public function __construct($email, $fields, $filters)
    {
        $this->email = $email;
        $this->filters = $filters;
        $this->fields = $fields;
    }

    public function handle()
    {
        // Unlimited execution time & memory (required for big exports)
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        // Generate filename and path
        $filename = 'student_list_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        Storage::disk('exports')->makeDirectory('/');
        $path = Storage::disk('exports')->path($filename);
        $file = fopen($path, 'w');

        // --- Available fields mapping ---
        $availableFields = [
            'learner_id'      => ['label' => 'Learner ID', 'value' => fn($u) => $u->usersId],
            'first_name'      => ['label' => 'First Name', 'value' => fn($u) => $u->full_name],
            'middle_name'     => ['label' => 'Middle Name', 'value' => fn($u) => $u->middle_name],
            'last_name'       => ['label' => 'Last Name', 'value' => fn($u) => $u->last_name],
            'gender'          => ['label' => 'Gender', 'value' => fn($u) => $u->gender],
            'email'           => ['label' => 'Email', 'value' => fn($u) => $u->email],
            'phone'           => ['label' => 'Phone Number', 'value' => fn($u) => $u->mobile],
            'user_group'      => ['label' => 'User Group', 'value' => fn($u) => $u->student_groups_names],
            'affiliate_code'  => ['label' => 'Affiliate Code (User)', 'value' => fn($u) => $u->userCode],
            'affiliated_to'   => ['label' => 'Affiliated To', 'value' => fn($u) => $u->affiliatedTo],
            'call_up_number'   => ['label' => 'Call-up Number', 'value' => fn($u) => $u->call_up_number],
            'state_code'   => ['label' => 'State Code', 'value' => fn($u) => $u->state_code],
            'country'         => ['label' => 'Country', 'value' => fn($u) => $u->country],
            'state'           => ['label' => 'State', 'value' => fn($u) => $u->state],
            'lga'             => ['label' => 'LGA', 'value' => fn($u) => $u->lga],
            'registered_on'   => ['label' => 'Registered On', 'value' => fn($u) => Carbon::createFromTimestamp($u->created_at)->toDateTimeString() ?? null],
            'total_courses'   => ['label' => 'Total Courses', 'value' => fn($u) => $u->unique_courses],
            'courses'         => ['label' => 'Courses', 'value' => fn($u) => $u->student_courses_slugs],
            'meetings'        => ['label' => 'Meetings', 'value' => fn($u) => $u->meetingsPurchasedsCount ?? 0],
            'balance'         => ['label' => 'Account Balance', 'value' => fn($u) => number_format($u->getAccountingBalance(), 2, '.', '')],
            'income'          => ['label' => 'Income', 'value' => fn($u) => number_format($u->getIncome(), 2, '.', '')],
            'organization_students' => ['label' => 'Organization Students', 'value' => fn($u) => $u->getStudentsAttribute() ?? ''],
            'certificates_count'    => ['label' => 'Total Certificates', 'value' => fn($u) => $u->certificates_count ?? 0],
            'certificates'    => ['label' => 'Certificates', 'value' => fn($u) => $u->certificates ?? ''],
            'status'          => ['label' => 'Account Status', 'value' => fn($u) => $u->status],
        ];

        // --- Get requested fields from the form ---
        $selectedFields = $this->fields ?? []; // assume injected in constructor
        $selectedFields = array_intersect($selectedFields, array_keys($availableFields));

        if (empty($selectedFields)) {
            fclose($file);
            return;
        }
        // --- Write header row ---
        fputcsv($file, array_map(fn($f) => $availableFields[$f]['label'], $selectedFields));

        // --- Subqueries ---
        // Purchased courses with slugs
        $courseSlugs = DB::table('sales as s')
            ->join('webinars as w', 'w.id', '=', 's.webinar_id')
            ->whereNotNull('s.webinar_id')
            ->groupBy('s.buyer_id')
            ->select(
                's.buyer_id',
                DB::raw("GROUP_CONCAT(DISTINCT w.slug ORDER BY w.slug SEPARATOR ', ') as slugs"),
                DB::raw("COUNT(DISTINCT s.webinar_id) as unique_courses")
            );

        // Groups
        $groupNames = DB::table('group_users as gu')
            ->join('groups as g', 'g.id', '=', 'gu.group_id')
            ->groupBy('gu.user_id')
            ->select(
                'gu.user_id',
                DB::raw("GROUP_CONCAT(DISTINCT g.name ORDER BY g.name SEPARATOR ', ') as group_names")
            );

        // Pre-aggregated content progress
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

        // Totals per course
        $courseTotals = DB::table('webinars as w')
            ->leftJoin('files as f', 'f.webinar_id', '=', 'w.id')
            ->leftJoin('text_lessons as tl', 'tl.webinar_id', '=', 'w.id')
            ->leftJoin('sessions as se', 'se.webinar_id', '=', 'w.id')
            ->leftJoin('webinar_assignments as wa', 'wa.webinar_id', '=', 'w.id')
            ->leftJoin('quizzes as q', 'q.webinar_id', '=', 'w.id')
            ->groupBy('w.id')
            ->select(
                'w.id as webinar_id',
                DB::raw('COUNT(DISTINCT f.id) as total_files'),
                DB::raw('COUNT(DISTINCT tl.id) as total_text_lessons'),
                DB::raw('COUNT(DISTINCT se.id) as total_sessions'),
                DB::raw('COUNT(DISTINCT wa.id) as total_assignments'),
                DB::raw('COUNT(DISTINCT q.id) as total_quizzes')
            );

        // Unified course completion subquery
        $courseCompletion = DB::table('sales as s')
            ->join('webinars as w', 'w.id', '=', 's.webinar_id')
            ->leftJoinSub($fileProgress, 'fp', fn($join) =>
            $join->on('fp.user_id', '=', 's.buyer_id')->on('fp.webinar_id', '=', 's.webinar_id'))
            ->leftJoinSub($textLessonProgress, 'tp', fn($join) =>
            $join->on('tp.user_id', '=', 's.buyer_id')->on('tp.webinar_id', '=', 's.webinar_id'))
            ->leftJoinSub($sessionProgress, 'sp', fn($join) =>
            $join->on('sp.user_id', '=', 's.buyer_id')->on('sp.webinar_id', '=', 's.webinar_id'))
            ->leftJoinSub($assignmentProgress, 'ap', fn($join) =>
            $join->on('ap.user_id', '=', 's.buyer_id')->on('ap.webinar_id', '=', 's.webinar_id'))
            ->leftJoinSub($quizProgress, 'qp', fn($join) =>
            $join->on('qp.user_id', '=', 's.buyer_id')->on('qp.webinar_id', '=', 's.webinar_id'))
            ->leftJoinSub($courseTotals, 'ct', fn($join) =>
            $join->on('ct.webinar_id', '=', 's.webinar_id'))
            ->groupBy('s.buyer_id', 's.webinar_id', 'w.slug')
            ->select(
                's.buyer_id',
                DB::raw("
            CASE WHEN
                (
                    COALESCE(fp.files_completed,0) +
                    COALESCE(tp.text_lessons_completed,0) +
                    COALESCE(sp.sessions_completed,0) +
                    COALESCE(ap.assignments_completed,0) +
                    COALESCE(qp.quizzes_completed,0)
                ) >= (
                    COALESCE(ct.total_files,0) +
                    COALESCE(ct.total_text_lessons,0) +
                    COALESCE(ct.total_sessions,0) +
                    COALESCE(ct.total_assignments,0) +
                    COALESCE(ct.total_quizzes,0)
                )
            THEN 1 ELSE 0 END as is_completed,
            CASE WHEN
                (
                    COALESCE(fp.files_completed,0) +
                    COALESCE(tp.text_lessons_completed,0) +
                    COALESCE(sp.sessions_completed,0) +
                    COALESCE(ap.assignments_completed,0) +
                    COALESCE(qp.quizzes_completed,0)
                ) >= (
                    COALESCE(ct.total_files,0) +
                    COALESCE(ct.total_text_lessons,0) +
                    COALESCE(ct.total_sessions,0) +
                    COALESCE(ct.total_assignments,0) +
                    COALESCE(ct.total_quizzes,0)
                )
            THEN w.slug ELSE NULL END as completed_slug
        ")
            );

        $query = User::query()
            ->leftJoinSub($courseSlugs, 'course_slugs', fn($join) => $join->on('course_slugs.buyer_id', '=', 'users.id'))
            ->leftJoinSub($groupNames, 'group_names', fn($join) => $join->on('group_names.user_id', '=', 'users.id'))
            ->leftJoinSub($courseCompletion, 'cc', fn($join) => $join->on('cc.buyer_id', '=', 'users.id'))
            ->leftJoin('affiliates_codes', 'affiliates_codes.user_id', '=', 'users.id')
            ->leftJoin('affiliates', 'affiliates.referred_user_id', '=', 'users.id')
            ->leftJoin('affiliates_codes as affiliated_to', 'affiliated_to.user_id', '=', 'affiliates.affiliate_user_id')
            ->where('users.role_name', 'user')
            ->select(
                'users.id as usersId','users.id',
                'users.full_name','users.middle_name','users.last_name','users.gender',
                'users.email','users.mobile','users.country','users.state','users.lga','users.created_at',
                'users.status','affiliates_codes.code as userCode','affiliated_to.code as affiliatedTo',
                DB::raw("COALESCE(course_slugs.slugs, '') as student_courses_slugs"),
                DB::raw("COALESCE(group_names.group_names, '') as student_groups_names"),
                DB::raw("COALESCE(course_slugs.unique_courses, 0) as unique_courses"),
                DB::raw("SUM(cc.is_completed) as certificates_count"),
                DB::raw("GROUP_CONCAT(DISTINCT cc.completed_slug ORDER BY cc.completed_slug ASC SEPARATOR ', ') as certificates"),
                'users.call_up_number', 'state_code'
            )
            ->groupBy(
                'users.id',
                'users.full_name','users.middle_name','users.last_name','users.gender',
                'users.email','users.mobile','users.country','users.state','users.lga','users.created_at',
                'users.status','affiliates_codes.code','affiliated_to.code',
                'course_slugs.slugs','course_slugs.unique_courses','group_names.group_names', 'users.call_up_number', 'state_code'
            );

        // --- Apply filters ---
        foreach (['gender','country','state','status'] as $filter) {
            if (!empty($this->filters[$filter])) {
                $query->where("users.$filter", $this->filters[$filter]);
            }
        }

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('users.full_name', 'like', "%{$search}%")
                    ->orWhere('users.last_name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        if (!empty($this->filters['referralCode'])) {
            $query->where('affiliated_to.code', $this->filters['referralCode']);
        }

        if (!empty($this->filters['from']) || !empty($this->filters['to'])) {
            $query = fromAndToDateFilter($this->filters['from'], $this->filters['to'], $query, 'users.created_at');
        }

        $filterActive = getGeneralOptionsSettings('filter_by_state_code_call_up_number_students');
        $codes = explode(',', getGeneralOptionsSettings('referral_code'));

        // Apply the filter if active
        if ($filterActive) {
            $query->where(function($q) use ($codes) {
                // Include records without referral_code in the list
                $q->whereNotIn('affiliated_to.code', $codes)
                    // OR include records with referral_code but only if both fields are not null
                    ->orWhere(function($subQ) use ($codes) {
                        $subQ->whereIn('affiliated_to.code', $codes)
                            ->whereNotNull('users.call_up_number')
                            ->whereNotNull('users.state_code');
                    });
            });
        }

        // --- Chunked export ---
        $query->chunk(1000, function ($users) use ($file, $selectedFields, $availableFields) {
            foreach ($users as $user) {
                $row = [];
                foreach ($selectedFields as $field) {
                    $row[] = $availableFields[$field]['value']($user) ?? '';
                }
                fputcsv($file, $row);
            }
        });

        fclose($file);

        // --- Send email with download link ---
        $url = route('admin.downloadStudentsExport', $filename);
        Mail::to($this->email)->send(new ExportReadyMail($url));
    }
}



