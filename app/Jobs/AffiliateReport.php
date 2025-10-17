<?php

namespace App\Jobs;

use App\Helpers\ProgressHelper;
use App\Mail\ExportReadyMail;
use Carbon\Carbon;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AffiliateReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    protected $email;
    protected $filters;
    protected $fields;

    public function __construct(string $email, $fields, $filters)
    {
        $this->email = $email;
        $this->fields = $fields;
        $this->filters = $filters;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        $filterActive = getGeneralOptionsSettings('filter_by_state_code_call_up_number_affiliate');
        $codes = explode(',', getGeneralOptionsSettings('referral_code'));
        $filename = 'affiliate_list_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        Storage::disk('exports')->makeDirectory('/');
        $path = Storage::disk('exports')->path($filename);

        $file = fopen($path, 'w');

        $availableFields = $this->getAvailableFields();

        // Only include requested fields
        $selectedFields = array_intersect($this->fields ?? [], array_keys($availableFields));
        if (empty($selectedFields)) {
            fclose($file);
            return;
        }

        fputcsv($file, array_map(fn($f) => $availableFields[$f]['label'], $selectedFields));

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
        $query = DB::table('affiliates as a')
            ->join('affiliates_codes as ac', 'ac.user_id', '=', 'a.affiliate_user_id')
            ->join('sales as s', 's.buyer_id', '=', 'a.referred_user_id')
            ->join('users', 'users.id', '=', 'a.referred_user_id')
            ->join('webinars as w', 'w.id', '=', 's.webinar_id')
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
                'users.id as user_id', 'full_name as first_name', 'middle_name', 'last_name', 'gender', 'email', 'mobile as phone', DB::raw("'' as user_group"), DB::raw("'' as organization"), 'country', 'state', 'lga', 'code as affiliate_code',
                DB::raw("SUM(CASE WHEN accounting.is_registration_bonus = 1 THEN accounting.amount ELSE 0 END) AS total_registration_amount"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_commission = 1 THEN accounting.amount ELSE 0 END) AS total_affiliate_commission"),
                DB::raw("SUM(CASE WHEN accounting.is_affiliate_amount = 1 THEN accounting.amount ELSE 0 END) AS referred_user_bonus"),
                'w.id as webinar_id', 'call_up_number', 'state_code',
                'w.slug',
                DB::raw("FROM_UNIXTIME(s.created_at, '%Y-%m-%d | %H:%i') AS registered_on"),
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
                    ) AS progress
                "), 'users.status'
            )
//            ->groupBy('w.id', 's.buyer_id')
            ->groupBy(
                'w.id',
                's.buyer_id',
                'users.id',
                'users.full_name',
                'users.middle_name',
                'users.last_name',
                'users.gender',
                'users.email',
                'users.mobile',
                'users.country',
                'users.state',
                'users.lga',
                'ac.code',
                'users.call_up_number',
                'users.state_code',
                'users.status',
                's.created_at',
                'w.slug'
            )

            ->orderByDesc('progress');
        // Apply filters
        $this->applyFilters($query);

        if ($filterActive) {
            $query->where(function ($sQuery) use ($codes) {
                $sQuery->whereNotIn('ac.code', $codes)
                    ->orWhere(function ($sQ) use ($codes) {
                        $sQ->whereIn('ac.code', $codes)
                            ->whereNotNull('users.call_up_number')
                            ->whereNotNull('users.state_code');
                    });
            });
        }

        // Chunked export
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

        // Send email with download link
        $url = null;
        Mail::to($this->email)->send(new ExportReadyMail($url));
    }

    private function getAvailableFields(): array
    {
        return [
            'learner_id' => ['label' => 'Learner ID', 'value' => fn($u) => $u->user_id],
            'first_name' => ['label' => 'First Name', 'value' => fn($u) => $u->first_name],
            'middle_name' => ['label' => 'Middle Name', 'value' => fn($u) => $u->middle_name],
            'last_name' => ['label' => 'Last Name', 'value' => fn($u) => $u->last_name],
            'gender' => ['label' => 'Gender', 'value' => fn($u) => $u->gender],
            'email' => ['label' => 'Email', 'value' => fn($u) => $u->email],
            'phone' => ['label' => 'Phone Number', 'value' => fn($u) => $u->phone],
            'user_group' => ['label' => 'User Group', 'value' => fn($u) => $u->user_group],
            'organization' => ['label' => 'Organizations', 'value' => fn($u) => $u->organization],
            'country' => ['label' => 'Country', 'value' => fn($u) => $u->country],
            'state' => ['label' => 'State', 'value' => fn($u) => $u->state],
            'lga' => ['label' => 'LGA', 'value' => fn($u) => $u->lga],
            'call_up_number' => ['label' => 'Call-up Number', 'value' => fn($u) => $u->call_up_number],
            'state_code' => ['label' => 'State Code', 'value' => fn($u) => $u->state_code],
            'affiliate_code' => ['label' => 'Affiliate Code', 'value' => fn($u) => $u->affiliate_code],
            'total_registration_amount' => ['label' => 'Total Registration Amount', 'value' => fn($u) => $u->total_registration_amount],
            'total_affiliate_commission' => ['label' => 'Total Affiliate Commission', 'value' => fn($u) => $u->total_affiliate_commission],
            'referred_user_bonus' => ['label' => 'Referred User Bonus', 'value' => fn($u) => $u->referred_user_bonus],
            'course_id' => ['label' => 'Course ID', 'value' => fn($u) => $u->webinar_id],
            'course_name' => ['label' => 'Course Name', 'value' => fn($u) => $u->slug],
            'enrolled_on' => ['label' => 'Date Enrolled', 'value' => fn($u) => Carbon::parse($u->registered_on)->toDateTimeString()],
            'progress' => ['label' => 'Progress', 'value' => fn($u) => $u->progress],
            'status' => ['label' => 'Account Status', 'value' => fn($u) => $u->status],
        ];
    }
    private function applyFilters($query)
    {
        // Equality filters
        foreach (['gender','country','state','lga','status','email'] as $filter) {
            if (!empty($this->filters[$filter])) {
                $query->where("users.$filter", $this->filters[$filter]);
            }
        }

        // Search by name/email
        if (!empty($this->filters['item_title'])) {
            $search = $this->filters['item_title'];
            $query->where(function ($q) use ($search) {
                $q->where('users.full_name', 'like', "%{$search}%")
                    ->orWhere('users.last_name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        // Date range
        if (!empty($this->filters['from'])) {
            $query->whereDate('sales.created_at', '>=', $this->filters['from']);
        }
        if (!empty($this->filters['to'])) {
            $query->whereDate('sales.created_at', '<=', $this->filters['to']);
        }

        // Multi-select filters
        if (!empty($this->filters['webinar_ids']) && is_array($this->filters['webinar_ids'])) {
            $query->whereIn('sales.webinar_id', $this->filters['webinar_ids']);
        }
        if (!empty($this->filters['teacher_ids']) && is_array($this->filters['teacher_ids'])) {
            $query->whereIn('teacher.id', $this->filters['teacher_ids']);
        }
        if (!empty($this->filters['student_ids']) && is_array($this->filters['student_ids'])) {
            $query->whereIn('users.id', $this->filters['student_ids']);
        }

        // Affiliate filters
        if (!empty($this->filters['has_affiliate'])) {
            if ($this->filters['has_affiliate'] === 'yes') {
                $query->whereNotNull('referred_affiliate_code.code');
            } elseif ($this->filters['has_affiliate'] === 'no') {
                $query->whereNull('referred_affiliate_code.code');
            }
        }

        if (!empty($this->filters['code'])) {
            $query->where('ac.code', $this->filters['code']);
        }
    }
}
