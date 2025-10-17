<?php

namespace App\Jobs;
use App\Helpers\ProgressHelper;
use App\Mail\ExportReadyMail;
use App\Models\Api\User;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
class ExportEnrollmentHistory implements ShouldQueue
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

    public function handle()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $filename = 'enrollment_list_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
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

        // Write header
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

        // Base query
        $query = User::join('sales as s', 's.buyer_id', '=', 'users.id')
            ->join('webinars as w', 's.webinar_id', '=', 'w.id')
            ->leftJoin('users as teacher', 'w.teacher_id', '=', 'teacher.id')
            ->leftJoin('affiliates', 'users.id', '=', 'affiliates.referred_user_id')
            ->leftJoin('affiliates_codes as referred_affiliate_code', 'affiliates.affiliate_user_id', '=', 'referred_affiliate_code.user_id')
            ->leftJoin('users as affiliate', 'affiliate.id', '=', 'referred_affiliate_code.user_id')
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
            ->whereNotNull('s.webinar_id')
            ->select(
                'users.id as user_id',
                'users.full_name',
                'users.middle_name',
                'users.last_name',
                'users.email',
                'users.mobile',
                'users.country',
                'users.call_up_number',
                'users.state_code',
                'users.state',
                'users.lga',
                'users.gender',
                'teacher.id as teacher_id',
                DB::raw("CONCAT(COALESCE(teacher.full_name,''),' ',COALESCE(teacher.middle_name,''),' ',COALESCE(teacher.last_name,'')) as teacher_name"),
                DB::raw("CONCAT(COALESCE(affiliate.full_name,''),' ',COALESCE(affiliate.middle_name,''),' ',COALESCE(affiliate.last_name,'')) as affiliate_name"),
                'w.type',
                'w.slug',
                's.created_at',
                'referred_affiliate_code.code',
                'users.status',
                's.webinar_id',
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
            ->orderByDesc('progress_percentage')
            ->orderBy('webinar_id')
            ->orderBy('user_id');

        // Apply filters
        $this->applyFilters($query);

        $filterActive = getGeneralOptionsSettings('filter_by_state_code_call_up_number_students');
        $codes = explode(',', getGeneralOptionsSettings('referral_code'));

        if ($filterActive) {
            $query->where(function($q) use ($codes) {
                // Include records without referral_code in the list
                $q->whereNotIn('referred_affiliate_code.code', $codes)
                    // OR include records with referral_code but only if both fields are not null
                    ->orWhere(function($subQ) use ($codes) {
                        $subQ->whereIn('referred_affiliate_code.code', $codes)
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
            'first_name' => ['label' => 'First Name', 'value' => fn($u) => $u->full_name],
            'middle_name' => ['label' => 'Middle Name', 'value' => fn($u) => $u->middle_name],
            'last_name' => ['label' => 'Last Name', 'value' => fn($u) => $u->last_name],
            'gender' => ['label' => 'Gender', 'value' => fn($u) => $u->gender],
            'email' => ['label' => 'Email', 'value' => fn($u) => $u->email],
            'phone' => ['label' => 'Phone Number', 'value' => fn($u) => $u->mobile],
            'affiliate_referer' => ['label' => 'Affiliate Referer', 'value' => fn($u) => $u->code],
            'affiliate_code' => ['label' => 'Affiliated To', 'value' => fn($u) => $u->affiliateCode],
            'country' => ['label' => 'Country', 'value' => fn($u) => $u->country],
            'call_up_number' => ['label' => 'Call-up Number', 'value' => fn($u) => $u->call_up_number],
            'state_code' => ['label' => 'State Code', 'value' => fn($u) => $u->state_code],
            'state' => ['label' => 'State', 'value' => fn($u) => $u->state],
            'lga' => ['label' => 'LGA', 'value' => fn($u) => $u->lga],
            'enrolled_on' => ['label' => 'Enrolled On', 'value' => fn($u) => Carbon::parse($u->created_at)->toDateTimeString()],
            'instructor_id' => ['label' => 'Instructor ID', 'value' => fn($u) => $u->teacher_id],
            'teacher_name' => ['label' => 'Teacher Name', 'value' => fn($u) => $u->teacher_name],
            'course_type' => ['label' => 'Course Type', 'value' => fn($u) => $u->type],
            'course_name' => ['label' => 'Course Name', 'value' => fn($u) => $u->slug],
            'progress' => ['label' => 'Progress %', 'value' => fn($u) => $u->progress_percentage],
            'status' => ['label' => 'Student Status', 'value' => fn($u) => $u->status],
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

//        // Search by name/email
        if (!empty($this->filters['full_name'])) {
            $search = $this->filters['full_name'];
            $query->where(function ($q) use ($search) {
                $q->where('users.full_name', 'like', "%{$search}%")
                    ->orWhere('users.last_name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        // Replace your existing code with this:
        if (!empty($this->filters['from']) || !empty($this->filters['to'])) {
            if (!empty($this->filters['from'])) {
                $fromTimestamp = strtotime($this->filters['from']);
                $query->where('s.created_at', '>=', $fromTimestamp);
            }

            if (!empty($this->filters['to'])) {
                // Add 23:59:59 to include the entire "to" date
                $toTimestamp = strtotime($this->filters['to'] . ' 23:59:59');
                $query->where('s.created_at', '<=', $toTimestamp);
            }
        }

        // Multi-select filters
        if (!empty($this->filters['webinar_ids']) && is_array($this->filters['webinar_ids'])) {
            $query->whereIn('s.webinar_id', $this->filters['webinar_ids']);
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
        if (!empty($this->filters['affiliate_code'])) {
            $query->where('referred_affiliate_code.code', $this->filters['affiliate_code']);
        }
    }
}
