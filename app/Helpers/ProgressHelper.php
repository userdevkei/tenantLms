<?php
namespace App\Helpers;

use App\Models\Webinar;
use App\Models\CourseLearning;
use App\Models\WebinarAssignmentHistory;
use App\Models\QuizzesResult;
use App\Models\Reward;
use App\Models\RewardAccounting;

class ProgressHelper
{
    public static function fetchCourseProgress($userId, $webinarId)
    {
        $progress = 0;

        $webinar = Webinar::find($webinarId);

        if (!$webinar) {
            return 0;
        }

        $filesStat = self::getFilesStats($webinar, $userId);
        $sessionsStat = self::getSessionsStats($webinar, $userId);
        $textLessonsStat = self::getTextLessonsStats($webinar, $userId);
        $assignmentsStat = self::getAssignmentsStats($webinar, $userId);
        $quizzesStat = self::getQuizzesLearningStats($webinar, $userId);

        $passed = $filesStat['passed'] + $sessionsStat['passed'] + $textLessonsStat['passed'] + $assignmentsStat['passed'] + $quizzesStat['passed'];
        $count = $filesStat['count'] + $sessionsStat['count'] + $textLessonsStat['count'] + $assignmentsStat['count'] + $quizzesStat['count'];

        if ($passed > 0 && $count > 0) {
            $progress = ($passed * 100) / $count;
            self::handleLearningProgress100Reward($progress, $userId, $webinar->id);
        }

        return round($progress, 2);
    }


    public static  function getFilesStats($webinar, $userId)
    {
        $passed = 0;

        if (!$webinar) {
            return ['passed' => 0, 'count' => 0];
        }

        $files = $webinar->files()->where('status', 'active')->get();

        foreach ($files as $file) {
            $status = CourseLearning::where('user_id', $userId)
                ->where('file_id', $file->id)
                ->first();

            if ($status) {
                $passed++;
            }
        }

        return [
            'passed' => $passed,
            'count'  => $files->count(),
        ];
    }

    public static function getSessionsStats($webinar, $userId)
    {
        $passed = 0;

        if (!$webinar) {
            return ['passed' => 0, 'count' => 0];
        }

        $sessions = $webinar->sessions()->where('status', 'active')->get();

        foreach ($sessions as $session) {
            $status = CourseLearning::where('user_id', $userId)
                ->where('session_id', $session->id)
                ->first();

            if ($status) {
                $passed++;
            }
        }

        return [
            'passed' => $passed,
            'count'  => $sessions->count(),
        ];
    }

    public static function getTextLessonsStats($webinar, $userId)
    {
        $passed = 0;

        if (!$webinar) {
            return ['passed' => 0, 'count' => 0];
        }

        $lessons = $webinar->textLessons()->where('status', 'active')->get();

        foreach ($lessons as $lesson) {
            $status = CourseLearning::where('user_id', $userId)
                ->where('text_lesson_id', $lesson->id)
                ->first();

            if ($status) {
                $passed++;
            }
        }

        return [
            'passed' => $passed,
            'count'  => $lessons->count(),
        ];
    }

    public static function getAssignmentsStats($webinar, $userId)
    {
        $passed = 0;

        if (!$webinar) {
            return ['passed' => 0, 'count' => 0];
        }

        $assignments = $webinar->assignments()->where('status', 'active')->get();

        foreach ($assignments as $assignment) {
            $assignmentHistory = WebinarAssignmentHistory::where('assignment_id', $assignment->id)
                ->where('student_id', $userId)
                ->where('status', WebinarAssignmentHistory::$passed)
                ->first();

            if ($assignmentHistory) {
                $passed++;
            }
        }

        return [
            'passed' => $passed,
            'count'  => $assignments->count(),
        ];
    }

    public static function getQuizzesLearningStats($webinar, $userId)
    {
        $passed = 0;

        if (!$webinar) {
            return ['passed' => 0, 'count' => 0];
        }

        $quizzes = $webinar->quizzes()->where('status', 'active')->get();

        foreach ($quizzes as $quiz) {
            $quizHistory = QuizzesResult::where('quiz_id', $quiz->id)
                ->where('user_id', $userId)
                ->where('status', QuizzesResult::$passed)
                ->first();

            if ($quizHistory) {
                $passed++;
            }
        }

        return [
            'passed' => $passed,
            'count'  => $quizzes->count(),
        ];
    }

    public static function handleLearningProgress100Reward($progress, $userId, $itemId)
    {
        if ($progress >= 100) {
            $rewardScore = RewardAccounting::calculateScore(Reward::LEARNING_PROGRESS_100);
            RewardAccounting::makeRewardAccounting($userId, $rewardScore, Reward::LEARNING_PROGRESS_100, $itemId, true);
        }
    }
}
