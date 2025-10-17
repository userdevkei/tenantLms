<?php

namespace App\Models\Api;

use App\Http\Resources\FileResource;
use App\Http\Resources\SessionResource;
use App\Http\Resources\TextLessonResource;
use App\Http\Resources\WebinarAssignmentResource;
use App\Models\File;
use App\Models\WebinarChapterItem as Model;

class WebinarChapterItem extends Model
{
   public function getItemResource()
{
    $item = $this->item()?->first();

    if (empty($item)) {
        return [];
    }

    $type = $this->type;

    if ($type == self::$chapterFile) {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'file_type' => $item->file_type,
            'storage' => $item->storage,
            'volume' => (empty($item->volume) || $item->volume === "0 bytes" || in_array($item->storage, File::$ignoreVolumeFileSources)) ? null : $item->volume,
            'downloadable' => $item->downloadable,
            'access_after_day' => $item->access_after_day,
            'check_previous_parts' => $item->check_previous_parts,
        ];
    } elseif ($type == self::$chapterSession) {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'date' => $item->date,
            'auth_has_read' => $item->auth_has_read,
            'access_after_day' => $item->access_after_day,
            'check_previous_parts' => $item->check_previous_parts,
        ];
    } elseif ($type == self::$chapterTextLesson) {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'summary' => $item->summary,
            'access_after_day' => $item->access_after_day,
            'check_previous_parts' => $item->check_previous_parts,
            'status' => $item->status,
        ];
    } elseif ($type == self::$chapterQuiz) {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'time' => $item->time,
            'question_count' => $item->quizQuestions->count(),
            'auth_status' => $this->auth_status,
            'passed' => $item->AuthPassedQuiz,
        ];
    } elseif ($type == self::$chapterAssignment) {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'status' => $item->status,
            'assignmentStatus' => $item->assignmentStatus,
            'access_after_day' => $item->access_after_day,
            'check_previous_parts' => $item->check_previous_parts,
        ];
    }

    return [];
}


    public function item()
    {
        $type = $this->type;
        if ($type == self::$chapterFile) {
            return $this->file();
        } elseif ($type == self::$chapterSession) {
            return $this->session();
        } elseif ($type == self::$chapterTextLesson) {
            return $this->textLesson();
        } elseif ($type == self::$chapterQuiz) {
            return $this->quiz();
        } elseif ($type == self::$chapterAssignment) {
            return $this->assignment();
        }
        return null;
    }


    public function session()
    {
        return $this->belongsTo('App\Models\Api\Session', 'item_id', 'id');
    }

    public function file()
    {
        return $this->belongsTo('App\Models\Api\File', 'item_id', 'id');
    }

    public function textLesson()
    {
        return $this->belongsTo('App\Models\Api\TextLesson', 'item_id', 'id');
    }

    public function assignment()
    {
        return $this->belongsTo('App\Models\Api\WebinarAssignment', 'item_id', 'id');
    }

    public function quiz()
    {
        return $this->belongsTo('App\Models\Api\Quiz', 'item_id', 'id');
    }

}
