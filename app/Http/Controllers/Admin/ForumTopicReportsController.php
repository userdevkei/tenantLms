<?php

namespace App\Http\Controllers\Admin;

use App\Exports\CommentsReportExport;
use App\Http\Controllers\Controller;
use App\Models\ForumTopicReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ForumTopicReportsController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('admin_forum_topic_post_reports');

        $reports = ForumTopicReport::with([
            'user' => function ($query) {
                $query->select('id', 'full_name', 'email');
            },
            'topic',
            'topicPost'
        ])->orderBy('created_at', 'desc');

        if ($request->fdate || $request->tdate) {
            $fdate = $request->get('fdate');
            $fdate = Carbon::parse($fdate)->startOfDay();
            $tdate = $request->get('tdate');
            $tdate = Carbon::parse($tdate)->endOfDay();
            if (!empty($fdate)) {
                $reports->where('forum_topic_reports.created_at', '>=', strtotime($fdate));
            }
            if (!empty($tdate)) {
                $reports->where('forum_topic_reports.created_at', '<=', strtotime($tdate));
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
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhere('forum_topic_reports.topic_id', 'like', "%{$search}%");
            });
        }

        if ($request->action == 'export') {
            $users = $reports->orderBy('forum_topic_reports.created_at', 'desc')->get();
            $webinarExport = new CommentsReportExport($users);
            return Excel::download($webinarExport, 'forum_topic_reports_report.xlsx');
        }

        $data = [
            'pageTitle' => trans('update.topic_and_post_reports'),
            'reports' => $reports,
            'fdate' => $request->get('fdate'),
            'tdate' => $request->get('tdate'),
            'search' => $request->get('search')
        ];

        return view('admin.forums.topics.reports', $data);
    }

    public function delete($id)
    {
        $this->authorize('admin_forum_topic_post_reports');

        $report = ForumTopicReport::findOrFail($id);

        $report->delete();

        return back();
    }
}
