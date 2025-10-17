<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\CourseForum;
use App\Models\CourseLearning;
use App\Models\Gift;
use App\Models\InstallmentOrder;
use App\Models\Quiz;
use App\Models\QuizzesResult;
use App\Models\Role;
use App\Models\Sale;
use App\Models\Session;
use App\Models\Webinar;
use App\Models\WebinarAssignment;
use App\Models\WebinarAssignmentHistory;
use App\Models\WebinarChapter;
use App\Models\WebinarReview;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class WebinarStatisticController extends Controller
{
    public function index(Request $request, $webinarId)
    {
        $this->authorize('admin_webinar_statistics');

        /*$webinar = Webinar::leftJoin('sales', 'webinars.id', '=', 'sales.webinar_id')
                            ->leftJoin('comments', 'comments.webinar_id', '=', 'webinars.id')
                            ->leftJoin('gifts', 'webinars.id', '=', 'gifts.webinar_id')
                            ->select('webinars.id', 'webinars.slug', 'sales.buyer_id', 'sales.amount',
                                    DB::raw("COUNT(DISTINCT sales.buyer_id) as totalBuyers"),
                                    DB::raw("COUNT(comments.webinar_id) as totalComments"),
                                )
                            ->where('webinars.id', $webinarId)
            ->get();*/

            /*$webinar = Webinar::leftJoin('sales', 'webinars.id', '=', 'sales.webinar_id')
                ->leftJoin('comments', 'comments.webinar_id', '=', 'webinars.id')
                ->leftJoin('gifts', 'webinars.id', '=', 'gifts.webinar_id')
                ->select(
                    'webinars.id',
                    'webinars.slug',
                    // total unique buyers
                    DB::raw('COUNT(DISTINCT sales.buyer_id) as totalBuyers'),
                    // total comments (each comment counted once)
                    DB::raw('COUNT(DISTINCT comments.id) as totalComments'),
                    // total number of sales
                    DB::raw('COUNT(DISTINCT sales.id) as totalSales'),
                    DB::raw('COUNT(DISTINCT gifts.id) as totalGifts'),
                    // total revenue collected
                    DB::raw('SUM(sales.amount) as totalAmount')
                )
                ->where('webinars.id', $webinarId)
                ->where(function ($query) {
                    $query->where('gifts.status', 'active')
                        ->orWhereNull('gifts.date')
                        ->orWhere('date', '<', time());
                })
                ->groupBy('webinars.id', 'webinars.slug')
                ->first();*/

            /*$webinar = Webinar::query()
                ->select('webinars.id', 'webinars.slug')
                ->addSelect([
                    'totalBuyers' => Sale::selectRaw('COUNT(DISTINCT buyer_id)')
                        ->whereColumn('webinar_id', 'webinars.id'),
                    'totalAmount' => Sale::selectRaw('COALESCE(SUM(amount), 0)')
                        ->whereColumn('webinar_id', 'webinars.id'),
                    'totalComments' => Comment::selectRaw('COUNT(id)')
                        ->whereColumn('webinar_id', 'webinars.id'),
                    'totalGifts' => Gift::selectRaw('COUNT(id)')
                        ->whereColumn('webinar_id', 'webinars.id')
                        ->where(function ($query) {
                            $query->where('status', 'active')
                                ->orWhereNull('date')
                                ->orWhere('date', '<', time());
                        }),
                    'totalChapters' => WebinarChapter::selectRaw('COUNT(id)')
                        ->whereColumn('webinar_id', 'webinars.id')
                        ->where(function ($query) {
                            $query->where('status', 'active');
                        }),
                    'totalSessions' => Session::selectRaw('COUNT(id)')
                            ->whereColumn('webinar_id', 'webinars.id')
                            ->where(function ($query) {
                                $query->where('status', 'active');
                            }),
                    'totalPendingQuizzes' => Quiz::selectRaw('COUNT(id)')
                            ->whereColumn('webinar_id', 'webinars.id')
                            ->where(function ($query) {
                                $query->where('status', 'active');
                            })
                            ->whereHas('quizResults', function ($query) {
                                $query->where('status', 'waiting');
                            }),
                    'totalPendingAssignments' => WebinarAssignment::selectRaw('COUNT(id)')
                            ->whereColumn('webinar_id', 'webinars.id')
                            ->where(function ($query) {
                                $query->where('status', 'active');
                            })
                            ->whereHas('assignmentHistory', function ($query) {
                                $query->where('status', 'pending');
                            }),
                    'totalReviews' => WebinarReview::selectRaw('COUNT(id)')
                            ->whereColumn('webinar_id', 'webinars.id')
                            ->where(function ($query) {
                                $query->where('status', 'active');
                            }),
                    'totalQuizzes' => Quiz::selectRaw('COUNT(id)')
                            ->whereColumn('webinar_id', 'webinars.id')
                            ->where(function ($query) {
                                $query->where('status', 'active');
                            }),
                    'totalAssignments' => WebinarAssignment::selectRaw('COUNT(id)')
                        ->whereColumn('webinar_id', 'webinars.id')
                        ->where(function ($query) {
                            $query->where('status', 'active');
                        }),
                    'courseForumsMessagesCount' => CourseForum::join('course_forum_answers', 'course_forum_answers.forum_id', 'course_forums.id')
                        ->selectRaw('COUNT(course_forum_answers.id)')
                        ->whereColumn('course_forums.webinar_id', 'webinars.id'),
                    'courseForumsStudentsCount' => CourseForum::join('course_forum_answers', 'course_forum_answers.forum_id', 'course_forums.id')
                        ->selectRaw('COUNT(DISTINCT course_forum_answers.user_id)')
                        ->whereColumn('course_forums.webinar_id', 'webinars.id'),
                ])
                ->where('webinars.id', $webinarId)
                ->first();*/

        $webinar = Webinar::query()
            ->select('webinars.id', 'webinars.slug')
            ->addSelect([
                'totalBuyers' => Sale::selectRaw('COUNT(DISTINCT buyer_id)')
                    ->whereColumn('webinar_id', 'webinars.id'),
                'totalAmount' => Sale::selectRaw('COALESCE(SUM(amount), 0)')
                    ->whereColumn('webinar_id', 'webinars.id'),
                'totalComments' => Comment::selectRaw('COUNT(id)')
                    ->whereColumn('webinar_id', 'webinars.id'),
                'totalGifts' => Gift::selectRaw('COUNT(id)')
                    ->whereColumn('webinar_id', 'webinars.id')
                    ->where(function ($query) {
                        $query->where('status', 'active')
                            ->orWhereNull('date')
                            ->orWhere('date', '<', time());
                    }),
                'totalChapters' => WebinarChapter::selectRaw('COUNT(id)')
                    ->whereColumn('webinar_id', 'webinars.id')
                    ->where('status', 'active'),
                'totalSessions' => Session::selectRaw('COUNT(id)')
                    ->whereColumn('webinar_id', 'webinars.id')
                    ->where('status', 'active'),
                'totalPendingQuizzes' => Quiz::selectRaw('COUNT(id)')
                    ->whereColumn('webinar_id', 'webinars.id')
                    ->where('status', 'active')
                    ->whereHas('quizResults', function ($query) {
                        $query->where('status', 'waiting');
                    }),
                'totalPendingAssignments' => WebinarAssignment::selectRaw('COUNT(id)')
                    ->whereColumn('webinar_id', 'webinars.id')
                    ->where('status', 'active')
                    ->whereHas('assignmentHistory', function ($query) {
                        $query->where('status', 'pending');
                    }),
                'totalReviews' => WebinarReview::selectRaw('COUNT(id)')
                    ->whereColumn('webinar_id', 'webinars.id')
                    ->where('status', 'active'),
                'totalQuizzes' => Quiz::selectRaw('COUNT(id)')
                    ->whereColumn('webinar_id', 'webinars.id')
                    ->where('status', 'active'),
                'totalAssignments' => WebinarAssignment::selectRaw('COUNT(id)')
                    ->whereColumn('webinar_id', 'webinars.id')
                    ->where('status', 'active'),
                'courseForumsMessagesCount' => CourseForum::join('course_forum_answers', 'course_forum_answers.forum_id', 'course_forums.id')
                    ->selectRaw('COUNT(course_forum_answers.id)')
                    ->whereColumn('course_forums.webinar_id', 'webinars.id'),
                'courseForumsStudentsCount' => CourseForum::join('course_forum_answers', 'course_forum_answers.forum_id', 'course_forums.id')
                    ->selectRaw('COUNT(DISTINCT course_forum_answers.user_id)')
                    ->whereColumn('course_forums.webinar_id', 'webinars.id'),

                // Optimized average quiz grade
                'averageQuizGrade' => Quiz::join('quizzes_results', 'quizzes_results.quiz_id', 'quizzes.id')
                    ->selectRaw('AVG(quizzes_results.user_grade)')
                    ->whereColumn('quizzes.webinar_id', 'webinars.id')
                    ->whereIn('quizzes_results.status', ['passed', 'failed']),

                // Optimized average assignment grade
                'averageAssignmentGrade' => WebinarAssignment::join('webinar_assignment_history', 'webinar_assignment_history.assignment_id', 'webinar_assignments.id')
                    ->selectRaw('AVG(webinar_assignment_history.grade)')
                    ->whereColumn('webinar_assignments.webinar_id', 'webinars.id')
                    ->whereIn('webinar_assignment_history.status', ['passed', 'not_passed']),
            ])
            ->where('webinars.id', $webinarId)
            ->first();

//        return $webinar = Webinar::where('id', $webinarId)
//            ->with([
//                'chapters' => function ($query) {
//                    $query->where('status', 'active');
//                },
//                'sessions' => function ($query) {
//                    $query->where('status', 'active');
//                },
//                'assignments' => function ($query) {
//                    $query->where('status', 'active');
//                },
//                'quizzes' => function ($query) {
//                    $query->where('status', 'active');
//                },
//                'files' => function ($query) {
//                    $query->where('status', 'active');
//                },
//                'reviews' => function ($query) {
//                    $query->where('status', 'active');
//                },
//                'sales' => function ($query) {
//                $query->where('webinar_id' != null);
//                },
//                'buyer' => function ($query) {
//                $query->where('webinar_id' != null);
//                }
//            ])
//            ->withCount(['sales', 'comments'])
//            ->first();

        if (!empty($webinar)) {
//            $studentsIds = Sale::where('webinar_id', $webinarId)
//                ->whereNull('refund_at')
//                ->pluck('buyer_id')
//                ->toArray();
//
//            $gifts = Gift::query()->where('webinar_id', $webinar->id)
//                ->where('status', 'active')
//                ->where(function ($query) {
//                    $query->whereNull('date');
//                    $query->orWhere('date', '<', time());
//                })
//                ->whereHas('sale')
//                ->get();
//
//            $installmentStudentIds = InstallmentOrder::query()
//                ->where('webinar_id', $webinar->id)
//                ->where('status', 'open')
//                ->pluck('user_id')
//                ->toArray();
//
//            $studentsIds = array_merge($studentsIds, $installmentStudentIds);
//
//            $getStudents = $this->getStudents($request, $webinar, $studentsIds, $gifts);

            $data = [
                'pageTitle' => trans('update.course_statistics'),
                'webinar' => $webinar,
//                'students' => $getStudents['users'],
//                'unregisteredUsers' => $getStudents['unregisteredUsers'],
                'studentsCount' => ($webinar->totalBuyers + $webinar->totalGifts),
                'commentsCount' => $webinar->totalComments,
                'salesCount' => ($webinar->totalBuyers + $webinar->totalGifts),
                'salesAmount' => $webinar->totalAmount,
                'chaptersCount' => $webinar->totalChapters,
                'sessionsCount' => $webinar->totalSessions,
                'pendingQuizzesCount' => $webinar->totalPendingQuizzes,
                'pendingAssignmentsCount' => $webinar->totalPendingAssignments,
                'courseRate' => $webinar->getRate(),
                'courseRateCount' => $webinar->totalReviews,
                'totalQuizzes' => $webinar->totalQuizzes,
                'quizzesAverageGrade' => $webinar->averageQuizGrade,
                'totalAssignments' => $webinar->totalAssignments,
                'assignmentsAverageGrade' => $webinar->averageAssignmentGrade,
                'courseForumsMessagesCount' => $webinar->courseForumsMessagesCount,
                'courseForumsStudentsCount' => $webinar->courseForumsStudentsCount,
//                'studentsUserRolesChart' => $this->handleStudentsUserRolesChart($studentsIds),
//                'courseProgressChart' => $this->handleCourseProgressChart($webinar, $studentsIds),
//                'quizStatusChart' => $this->handleQuizStatusChart($webinar),
//                'assignmentsStatusChart' => $this->handleAssignmentsStatusChart($webinar),
//                'monthlySalesChart' => $this->getMonthlySalesChart($webinarId),
//                'courseProgressLineChart' => $this->handleCourseProgressLineChart($webinar, $studentsIds),
            ];

            return view('admin.webinars.course_statistics.index', $data);
        }

        abort(404);
    }

    // Add these methods to your controller

    public function getChartData(Request $request, $webinarId)
    {
        $chartType = $request->get('chart_type');

        $webinar = Webinar::findOrFail($webinarId);

        switch ($chartType) {
            case 'studentsUserRoles':
                return response()->json($this->handleStudentsUserRolesChart($webinarId));
            case 'courseProgress':
                return response()->json($this->handleCourseProgressChart($webinarId));
            case 'quizStatus':
                return response()->json($this->handleQuizStatusChart($webinar));
            case 'assignmentsStatus':
                return response()->json($this->handleAssignmentsStatusChart($webinar));
            case 'monthlySales':
                return response()->json($this->getMonthlySalesChart($webinarId));
            case 'courseProgressLine':
                return response()->json($this->handleCourseProgressLineChart($webinarId));
            default:
                return response()->json(['error' => 'Invalid chart type'], 400);
        }
    }

    private function handleStudentsUserRolesChart($webinarId)
    {
        $labels = [
            trans('public.students'),
            trans('public.instructors'),
            trans('home.organizations'),
        ];

        $users = Sale::where('webinar_id', $webinarId)
            ->join('users', 'users.id', '=', 'sales.buyer_id')
            ->select('users.role_name', DB::raw('COUNT(DISTINCT users.id) as count'))
            ->groupBy('users.role_name')
            ->get();

        $data = [0, 0, 0];

        foreach ($users as $user) {
            if ($user->role_name == Role::$user) {
                $data[0] = $user->count;
            } else if ($user->role_name == Role::$teacher) {
                $data[1] = $user->count;
            } else if ($user->role_name == Role::$organization) {
                $data[2] = $user->count;
            }
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    public function handleCourseProgressChart($webinarId)
    {
        $labels = [
            trans('update.completed'),
            trans('webinars.in_progress'),
            trans('update.not_started'),
        ];

        $data = [0, 0, 0]; // completed, in_progress, not_started

        $webinar = Webinar::with([
            'files' => fn($q) => $q->where('status', 'active'),
            'sessions' => fn($q) => $q->where('status', 'active'),
            'textLessons' => fn($q) => $q->where('status', 'active'),
            'assignments' => fn($q) => $q->where('status', 'active'),
            'quizzes' => fn($q) => $q->where('status', 'active')
        ])->findOrFail($webinarId);

        $studentsIds = Sale::where('webinar_id', $webinarId)
            ->pluck('buyer_id')
            ->unique()
            ->toArray();

        foreach ($studentsIds as $userId) {
            $progress = $this->getCourseProgressForStudent($webinar, $userId);

            if ($progress > 0 && $progress < 100) {
                $data[1] += 1;
            } elseif ($progress == 100) {
                $data[0] += 1;
            } else {
                $data[2] += 1;
            }
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    public function getCourseProgressForStudent($webinar, $userId)
    {
        $filesStat = $webinar->getFilesLearningProgressStat($userId);
        $sessionsStat = $webinar->getSessionsLearningProgressStat($userId);
        $textLessonsStat = $webinar->getTextLessonsLearningProgressStat($userId);
        $assignmentsStat = $webinar->getAssignmentsLearningProgressStat($userId);
        $quizzesStat = $webinar->getQuizzesLearningProgressStat($userId);

        $passed = $filesStat['passed'] + $sessionsStat['passed'] + $textLessonsStat['passed']
            + $assignmentsStat['passed'] + $quizzesStat['passed'];
        $count = $filesStat['count'] + $sessionsStat['count'] + $textLessonsStat['count']
            + $assignmentsStat['count'] + $quizzesStat['count'];

        if ($passed > 0 && $count > 0) {
            return round(($passed * 100) / $count, 2);
        }

        return 0;
    }

    private function handleQuizStatusChart($webinar)
    {
        $labels = [
            trans('quiz.passed'),
            trans('public.pending'),
            trans('quiz.failed'),
        ];

        $results = Quiz::where('webinar_id', $webinar->id)
            ->join('quizzes_results', 'quizzes_results.quiz_id', '=', 'quizzes.id')
            ->select(
                'quizzes_results.status',
                DB::raw('COUNT(*) as count')
            )
            ->whereIn('quizzes_results.status', [QuizzesResult::$passed, QuizzesResult::$waiting, QuizzesResult::$failed])
            ->groupBy('quizzes_results.status')
            ->get();

        $data = [0, 0, 0];

        foreach ($results as $result) {
            if ($result->status == QuizzesResult::$passed) {
                $data[0] = $result->count;
            } else if ($result->status == QuizzesResult::$waiting) {
                $data[1] = $result->count;
            } else if ($result->status == QuizzesResult::$failed) {
                $data[2] = $result->count;
            }
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function handleAssignmentsStatusChart($webinar)
    {
        $labels = [
            trans('quiz.passed'),
            trans('public.pending'),
            trans('quiz.failed'),
        ];

        $results = WebinarAssignment::where('webinar_id', $webinar->id)
            ->join('webinar_assignment_history', 'webinar_assignment_history.assignment_id', '=', 'webinar_assignments.id')
            ->select(
                'webinar_assignment_history.status',
                DB::raw('COUNT(*) as count')
            )
            ->whereIn('webinar_assignment_history.status', [
                WebinarAssignmentHistory::$passed,
                WebinarAssignmentHistory::$pending,
                WebinarAssignmentHistory::$notPassed
            ])
            ->groupBy('webinar_assignment_history.status')
            ->get();

        $data = [0, 0, 0];

        foreach ($results as $result) {
            if ($result->status == WebinarAssignmentHistory::$passed) {
                $data[0] = $result->count;
            } else if ($result->status == WebinarAssignmentHistory::$pending) {
                $data[1] = $result->count;
            } else if ($result->status == WebinarAssignmentHistory::$notPassed) {
                $data[2] = $result->count;
            }
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function getMonthlySalesChart($webinarId)
    {
        $labels = [];
        $data = [];
        $year = date('Y');

        for ($month = 1; $month <= 12; $month++) {
            $date = Carbon::create($year, $month);
            $start_date = $date->timestamp;
            $end_date = $date->copy()->endOfMonth()->timestamp;

            $labels[] = trans('panel.month_' . $month);

            $amount = Sale::whereNull('refund_at')
                ->whereBetween('created_at', [$start_date, $end_date])
                ->where('webinar_id', $webinarId)
                ->sum('total_amount');

            $data[] = round($amount, 2);
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

   /* public function handleCourseProgressLineChart($webinarId)
    {
        $labels = [];
        $data = [];

        $webinar = Webinar::with([
            'files' => fn($q) => $q->where('status', 'active'),
            'sessions' => fn($q) => $q->where('status', 'active'),
            'textLessons' => fn($q) => $q->where('status', 'active'),
            'assignments' => fn($q) => $q->where('status', 'active'),
            'quizzes' => fn($q) => $q->where('status', 'active')
        ])->findOrFail($webinarId);

        $studentsIds = Sale::where('webinar_id', $webinarId)
            ->pluck('buyer_id')
            ->unique()
            ->toArray();

        $progress = [];
        foreach ($studentsIds as $userId) {
            $progress[] = $this->getCourseProgressForStudent($webinar, $userId);
        }

        for ($percent = 0; $percent < 100; $percent += 10) {
            $endPercent = $percent + 10;
            $labels[] = $percent . '-' . $endPercent;

            $count = 0;
            foreach ($progress as $value) {
                if ($value >= $percent && $value < $endPercent) {
                    $count += 1;
                }
            }

            $data[] = $count;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }*/

    public function getFilesLearningProgressStat($userId = null)
    {
        $userId = $userId ?? auth()->id();

        $fileIds = $this->files()
            ->where('status', 'active')
            ->pluck('id');

        $passed = CourseLearning::where('user_id', $userId)
            ->whereIn('file_id', $fileIds)
            ->distinct('file_id')
            ->count('file_id');

        return [
            'passed' => $passed,
            'count' => $fileIds->count()
        ];
    }

    public function getSessionsLearningProgressStat($userId = null)
    {
        $userId = $userId ?? auth()->id();

        $sessionIds = $this->sessions()
            ->where('status', 'active')
            ->pluck('id');

        $passed = CourseLearning::where('user_id', $userId)
            ->whereIn('session_id', $sessionIds)
            ->distinct('session_id')
            ->count('session_id');

        return [
            'passed' => $passed,
            'count' => $sessionIds->count()
        ];
    }

    public function getTextLessonsLearningProgressStat($userId = null)
    {
        $userId = $userId ?? auth()->id();

        $textLessonIds = $this->textLessons()
            ->where('status', 'active')
            ->pluck('id');

        $passed = CourseLearning::where('user_id', $userId)
            ->whereIn('text_lesson_id', $textLessonIds)
            ->distinct('text_lesson_id')
            ->count('text_lesson_id');

        return [
            'passed' => $passed,
            'count' => $textLessonIds->count()
        ];
    }

    public function getAssignmentsLearningProgressStat($userId = null)
    {
        $userId = $userId ?? auth()->id();

        $assignmentIds = $this->assignments()
            ->where('status', 'active')
            ->pluck('id');

        $passed = WebinarAssignmentHistory::where('student_id', $userId)
            ->whereIn('assignment_id', $assignmentIds)
            ->where('status', WebinarAssignmentHistory::$passed)
            ->distinct('assignment_id')
            ->count('assignment_id');

        return [
            'passed' => $passed,
            'count' => $assignmentIds->count()
        ];
    }

    public function getQuizzesLearningProgressStat($userId = null)
    {
        $userId = $userId ?? auth()->id();

        $quizIds = $this->quizzes()
            ->where('status', 'active')
            ->pluck('id');

        $passed = QuizzesResult::where('user_id', $userId)
            ->whereIn('quiz_id', $quizIds)
            ->where('status', QuizzesResult::$passed)
            ->distinct('quiz_id')
            ->count('quiz_id');

        return [
            'passed' => $passed,
            'count' => $quizIds->count()
        ];
    }

    public function handleCourseProgressLineChart($webinarId)
    {
        $webinar = Webinar::with([
            'files' => fn($q) => $q->where('status', 'active'),
            'sessions' => fn($q) => $q->where('status', 'active'),
            'textLessons' => fn($q) => $q->where('status', 'active'),
            'assignments' => fn($q) => $q->where('status', 'active'),
            'quizzes' => fn($q) => $q->where('status', 'active')
        ])->findOrFail($webinarId);

        $studentsIds = Sale::where('webinar_id', $webinarId)
            ->distinct('buyer_id')
            ->pluck('buyer_id')
            ->toArray();

        // Batch calculate progress for all students
        $progress = [];
        foreach ($studentsIds as $userId) {
            $progress[] = $this->getCourseProgressForStudent($webinar, $userId);
        }

        // Use array_count_values for efficient counting
        $labels = [];
        $data = [];

        for ($percent = 0; $percent < 100; $percent += 10) {
            $endPercent = $percent + 10;
            $labels[] = $percent . '-' . $endPercent . '%';

            $count = count(array_filter($progress, function($value) use ($percent, $endPercent) {
                return $value >= $percent && ($percent === 90 ? $value <= $endPercent : $value < $endPercent);
            }));

            $data[] = (int) $count;
        }

        // Ensure we're returning proper arrays, not collections
        $labels = array_values($labels);
        $data = array_values($data);

        return [
            'labels' => $labels,
            'data' => $data,
            'total_students' => count($studentsIds),
            'progress_calculated' => count($progress)
        ];
    }

    // ============================================
// 1. CONTROLLER METHOD (Add to your Controller)
// ============================================

    /*public function getStudentsData(Request $request, $id)
    {
        $webinar = Webinar::findOrFail($id);

        if ($request->ajax()) {
            $draw = $request->get('draw');
            $start = $request->get('start', 0);
            $length = $request->get('length', 50);
            $searchValue = $request->get('search')['value'] ?? '';
            $orderColumn = $request->get('order')[0]['column'] ?? 0;
            $orderDir = $request->get('order')[0]['dir'] ?? 'asc';

            // Column mapping
            $columns = ['full_name', 'course_progress', 'passed_quizzes', 'unsent_assignments', 'pending_assignments', 'created_at'];
            $orderColumnName = $columns[$orderColumn] ?? 'created_at';

            // Base query - get students who purchased the course
            $query = User::select([
                'users.id',
                'users.full_name',
                'users.email',
                'users.avatar',
                'sales.created_at'
            ])
                ->join('sales', 'sales.buyer_id', '=', 'users.id')
                ->where('sales.webinar_id', $id)
                ->where('sales.type', 'webinar')
                ->groupBy('users.id', 'users.full_name', 'users.email', 'users.avatar', 'sales.created_at');

            // Search functionality
            if (!empty($searchValue)) {
                $query->where(function($q) use ($searchValue) {
                    $q->where('users.full_name', 'like', "%{$searchValue}%")
                        ->orWhere('users.email', 'like', "%{$searchValue}%");
                });
            }

            // Get total count before pagination
            $totalRecords = User::join('sales', 'sales.buyer_id', '=', 'users.id')
                ->where('sales.webinar_id', $id)
                ->where('sales.type', 'webinar')
                ->distinct('users.id')
                ->count('users.id');

            $filteredRecords = $query->count();

            // Get paginated results
            $students = $query
                ->skip($start)
                ->take($length)
                ->get();

            // Calculate progress and stats for each student
            $studentsData = [];
            foreach ($students as $student) {
                $courseProgress = $this->getCourseProgressForStudent($webinar, $student->id);
                $passedQuizzes = $this->getPassedQuizzesCount($webinar, $student->id);
                $unsentAssignments = $this->getUnsentAssignmentsCount($webinar, $student->id);
                $pendingAssignments = $this->getPendingAssignmentsCount($webinar, $student->id);

                $studentsData[] = [
                    'id' => $student->id,
                    'full_name' => $student->full_name,
                    'email' => $student->email,
                    'avatar' => User::find($student->id)->getAvatar() ?? url('/assets/default_images/default_profile.jpg'),
                    'course_progress' => round($courseProgress, 1),
                    'passed_quizzes' => $passedQuizzes,
                    'unsent_assignments' => $unsentAssignments,
                    'pending_assignments' => $pendingAssignments,
                    'created_at' => $student->created_at,
                    'created_at_formatted' => dateTimeFormat($student->created_at, 'j M Y | H:i')
                ];
            }

            // Sort data if needed (for non-database columns)
            if (in_array($orderColumnName, ['course_progress', 'passed_quizzes', 'unsent_assignments', 'pending_assignments'])) {
                usort($studentsData, function($a, $b) use ($orderColumnName, $orderDir) {
                    $result = $a[$orderColumnName] <=> $b[$orderColumnName];
                    return $orderDir === 'asc' ? $result : -$result;
                });
            }

            return response()->json([
                'draw' => intval($draw),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $studentsData
            ]);
        }
    }*/

    public function getStudentsData(Request $request, $id)
    {
        $webinar = Webinar::findOrFail($id);

        if ($request->ajax()) {
            $draw = $request->get('draw');
            $start = $request->get('start', 0);
            $length = $request->get('length', 10);
            $searchValue = $request->get('search')['value'] ?? '';
            $orderColumn = $request->get('order')[0]['column'] ?? 5; // Default to created_at
            $orderDir = $request->get('order')[0]['dir'] ?? 'desc';

            // Column mapping
            $columns = ['full_name', 'course_progress', 'passed_quizzes', 'unsent_assignments', 'pending_assignments', 'created_at'];
            $orderColumnName = $columns[$orderColumn] ?? 'created_at';

            // Base query - get students who purchased the course
            $baseQuery = User::select([
                'users.id',
                'users.full_name',
                'users.email',
                'users.avatar',
                'sales.created_at'
            ])
                ->join('sales', 'sales.buyer_id', '=', 'users.id')
                ->where('sales.webinar_id', $id)
                ->where('sales.type', 'webinar')
                ->groupBy('users.id', 'users.full_name', 'users.email', 'users.avatar', 'sales.created_at');

            // Get total count (without any filters)
            // Need to use a fresh query because of groupBy
            $totalRecords = User::join('sales', 'sales.buyer_id', '=', 'users.id')
                ->where('sales.webinar_id', $id)
                ->where('sales.type', 'webinar')
                ->distinct('users.id')
                ->count('users.id');

            // Apply search filter
            if (!empty($searchValue)) {
                $baseQuery->where(function($q) use ($searchValue) {
                    $q->where('users.full_name', 'like', "%{$searchValue}%")
                        ->orWhere('users.email', 'like', "%{$searchValue}%");
                });
            }

            // Get filtered count (after search, before pagination)
            // Using get()->count() instead of count() because of groupBy
            $filteredRecords = $baseQuery->get()->count();

            // Handle sorting and pagination based on column type
            if (in_array($orderColumnName, ['full_name', 'created_at'])) {
                // Database columns - sort in query then paginate
                $students = $baseQuery
                    ->orderBy($orderColumnName, $orderDir)
                    ->skip($start)
                    ->take($length)
                    ->get();

                // Calculate progress and stats only for current page
                $studentsData = [];
                foreach ($students as $student) {
                    $studentsData[] = $this->formatStudentData($webinar, $student);
                }

            } else {
                // Calculated columns - need to fetch all, calculate, sort, then paginate
                $students = $baseQuery->get();

                // Calculate progress and stats for all filtered students
                $studentsData = [];
                foreach ($students as $student) {
                    $studentsData[] = $this->formatStudentData($webinar, $student);
                }

                // Sort the complete dataset
                usort($studentsData, function($a, $b) use ($orderColumnName, $orderDir) {
                    $result = $a[$orderColumnName] <=> $b[$orderColumnName];
                    return $orderDir === 'asc' ? $result : -$result;
                });

                // Apply pagination after sorting
                $studentsData = array_slice($studentsData, $start, $length);
            }

            return response()->json([
                'draw' => intval($draw),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $studentsData
            ]);
        }
    }

// Helper method to format student data
    private function formatStudentData($webinar, $student)
    {
        $courseProgress = $this->getCourseProgressForStudent($webinar, $student->id);
        $passedQuizzes = $this->getPassedQuizzesCount($webinar, $student->id);
        $unsentAssignments = $this->getUnsentAssignmentsCount($webinar, $student->id);
        $pendingAssignments = $this->getPendingAssignmentsCount($webinar, $student->id);

        return [
            'id' => $student->id,
            'full_name' => $student->full_name,
            'email' => $student->email,
            'avatar' => User::find($student->id)->getAvatar() ?? url('/assets/default_images/default_profile.jpg'),
            'course_progress' => round($courseProgress, 1),
            'passed_quizzes' => $passedQuizzes,
            'unsent_assignments' => $unsentAssignments,
            'pending_assignments' => $pendingAssignments,
            'created_at' => $student->created_at,
            'created_at_formatted' => dateTimeFormat($student->created_at, 'j M Y | H:i')
        ];
    }

// Helper methods - add these to your controller or model

    private function getPassedQuizzesCount($webinar, $userId)
    {
        $quizIds = $webinar->quizzes()
            ->where('status', 'active')
            ->pluck('id');

        return QuizzesResult::where('user_id', $userId)
            ->whereIn('quiz_id', $quizIds)
            ->where('status', QuizzesResult::$passed)
            ->distinct('quiz_id')
            ->count('quiz_id');
    }

    private function getUnsentAssignmentsCount($webinar, $userId)
    {
        $assignmentIds = $webinar->assignments()
            ->where('status', 'active')
            ->pluck('id');

        $sentCount = WebinarAssignmentHistory::where('student_id', $userId)
            ->whereIn('assignment_id', $assignmentIds)
            ->distinct('assignment_id')
            ->count('assignment_id');

        return $assignmentIds->count() - $sentCount;
    }

    private function getPendingAssignmentsCount($webinar, $userId)
    {
        $assignmentIds = $webinar->assignments()
            ->where('status', 'active')
            ->pluck('id');

        return WebinarAssignmentHistory::where('student_id', $userId)
            ->whereIn('assignment_id', $assignmentIds)
            ->where('status', WebinarAssignmentHistory::$pending)
            ->distinct('assignment_id')
            ->count('assignment_id');
    }


    private function getStudents(Request $request, $webinar, $studentsIds, $gifts)
    {
        $receiptsGift = [];
        $unregisteredGift = [];

        foreach ($gifts as $gift) {
            $receipt = $gift->receipt;

            if (!empty($receipt)) {
                $receiptsGift[] = $receipt->id;
            } else {
                $unregisteredGift[] = $gift;
            }
        }

        $studentsIds = array_merge($studentsIds, $receiptsGift);

        $users = User::whereIn('id', $studentsIds)
            ->select('id', 'email', 'full_name')
            ->paginate(10);

        $quizzesIds = $webinar->quizzes->pluck('id')->toArray();
        $assignmentsIds = $webinar->assignments->pluck('id')->toArray();

        foreach ($users as $user) {
            $user->course_progress = $this->getCourseProgressForStudent($webinar, $user->id);

            $user->passed_quizzes = Quiz::whereIn('quizzes.id', $quizzesIds)
                ->join('quizzes_results', 'quizzes_results.quiz_id', 'quizzes.id')
                ->select(DB::raw('count(quizzes_results.id) as count'))
                ->where('quizzes_results.user_id', $user->id)
                ->where('quizzes_results.status', QuizzesResult::$passed)
                ->first()->count;

            $assignmentsHistoriesCount = WebinarAssignmentHistory::whereIn('assignment_id', $assignmentsIds)
                ->where('student_id', $user->id)
                ->count();

            $user->unsent_assignments = count($assignmentsIds) - $assignmentsHistoriesCount;

            $user->pending_assignments = WebinarAssignmentHistory::whereIn('assignment_id', $assignmentsIds)
                ->where('student_id', $user->id)
                ->where('status', WebinarAssignmentHistory::$pending)
                ->count();
        }

        $unregisteredUsers = Collection::make(new User());

        if (count($unregisteredGift) and $request->get('page', 1) == 1) {
            foreach ($unregisteredGift as $item) {
                $newUser = new User();
                $newUser->full_name = $item->name;
                $newUser->email = $item->email;

                $unregisteredUsers = $unregisteredUsers->push($newUser);
            }
        }

        return [
            'users' => $users,
            'unregisteredUsers' => $unregisteredUsers,
        ];
    }

    private function getCommentsCount($webinarId)
    {
        return Comment::where('webinar_id', $webinarId)
            ->where('status', 'active')
            ->count();
    }

    private function getSalesAmounts($webinarId, $giftsIds)
    {
        return Sale::query()
            ->where(function ($query) use ($webinarId, $giftsIds) {
                $query->where('webinar_id', $webinarId);
                $query->orWhereIn('gift_id', $giftsIds);
            })
            ->whereNull('refund_at')
            ->sum('total_amount');
    }

    private function getPendingQuizzesCount($webinarId)
    {
        return Quiz::where('webinar_id', $webinarId)
            ->where('status', 'active')
            ->whereHas('quizResults', function ($query) {
                $query->where('status', 'waiting');
            })
            ->count();
    }

//    private function getPendingAssignmentsCount($webinarId)
//    {
//        return WebinarAssignment::where('webinar_id', $webinarId)
//            ->where('status', 'active')
//            ->whereHas('assignmentHistory', function ($query) {
//                $query->where('status', 'pending');
//            })
//            ->count();
//    }

    private function getQuizzesAverageGrade($webinarId)
    {
        $quizzes = Quiz::where('webinar_id', $webinarId)
            ->join('quizzes_results', 'quizzes_results.quiz_id', 'quizzes.id')
            ->select(DB::raw('avg(quizzes_results.user_grade) as result_grade'))
            ->whereIn('quizzes_results.status', ['passed', 'failed'])
            ->groupBy('quizzes_results.quiz_id')
            ->get();

        return $quizzes->avg('result_grade');
    }

    private function getAssignmentsAverageGrade($webinarId)
    {
        $assignments = WebinarAssignment::where('webinar_id', $webinarId)
            ->join('webinar_assignment_history', 'webinar_assignment_history.assignment_id', 'webinar_assignments.id')
            ->select(DB::raw('avg(webinar_assignment_history.grade) as result_grade'))
            ->whereIn('webinar_assignment_history.status', ['passed', 'not_passed'])
            ->groupBy('webinar_assignment_history.assignment_id')
            ->get();

        return $assignments->avg('result_grade') ?? 0;
    }

    private function getCourseForumsMessagesCount($webinarId)
    {
        $forums = CourseForum::where('webinar_id', $webinarId)
            ->join('course_forum_answers', 'course_forum_answers.forum_id', 'course_forums.id')
            ->select(DB::raw('count(course_forum_answers.id) as count'))
            ->groupBy('course_forum_answers.forum_id')
            ->get();

        return $forums->sum('count') ?? 0;
    }

    private function getCourseForumsStudentsCount($webinarId)
    {
        $forums = CourseForum::where('webinar_id', $webinarId)
            ->join('course_forum_answers', 'course_forum_answers.forum_id', 'course_forums.id')
            ->select(DB::raw('count(distinct course_forum_answers.user_id) as count'))
            ->groupBy('course_forum_answers.forum_id')
            ->get();

        return $forums->sum('count') ?? 0;
    }
}
