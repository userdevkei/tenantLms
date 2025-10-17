<?php

namespace App\Http\Controllers\Admin;

use App\Exports\salesExport;
use App\Http\Controllers\Controller;
use App\Jobs\ExportEnrollmentHistory;
use App\Models\Accounting;
use App\Models\Bundle;
use App\Models\CourseLearning;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\QuizzesResult;
use App\Models\ReserveMeeting;
use App\Models\Reward;
use App\Models\RewardAccounting;
use App\Models\Sale;
use App\Models\SaleLog;
use App\Models\Webinar;
use App\Models\WebinarAssignmentHistory;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentBulkEnrollment;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
 public function history(Request $request, $is_export_excel = false)
{
    $this->authorize('admin_enrollment_history');
    $filterActive = getGeneralOptionsSettings('filter_by_state_code_call_up_number_enrollment');
    $codes = explode(',', getGeneralOptionsSettings('referral_code'));

    $query = Sale::whereNotNull('webinar_id');

    // Apply filters
    $salesQuery = $this->getSalesFilters($query, $request);

       $query = $salesQuery
        ->join('webinars', 'webinars.id', '=', 'sales.webinar_id')
        ->join('users', 'users.id', '=', 'sales.buyer_id')
        ->leftJoin('affiliates', 'affiliates.referred_user_id', '=', 'users.id')
        ->leftJoin('affiliates_codes', 'affiliates_codes.user_id', '=', 'affiliates.affiliate_user_id')
        ->leftJoin('users as affiliators', 'affiliators.id', '=', 'affiliates_codes.user_id')
        ->leftJoin('users as teachers', 'teachers.id', '=', 'sales.seller_id')
        ->select('users.id', 'sales.buyer_id', 'webinars.id as webinar_id', DB::raw("CONCAT(COALESCE(users.full_name, ''),' ',COALESCE(users.middle_name, ''),' ',COALESCE(users.last_name, '')) AS student_name"), 'users.gender', 'users.email', 'users.mobile', 'users.country', 'users.state', 'users.lga',  DB::raw("CONCAT(COALESCE(teachers.full_name, ''),' ',COALESCE(teachers.middle_name, ''),' ',COALESCE(teachers.last_name, '')) AS teacher_name"), 'teachers.id as teacher_id', 'webinars.slug', DB::raw("CONCAT(COALESCE(affiliators.full_name, ''),' ',COALESCE(affiliators.middle_name, ''),' ',COALESCE(affiliators.last_name, '')) AS affiliator_name"), 'affiliators.id as affiliator_id', 'affiliates_codes.code', DB::raw("FROM_UNIXTIME(sales.created_at) AS updated_at"), 'manual_added', 'access_to_purchased_item', 'sales.id as sale_id');

     // Apply the filter if active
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

    // Clone the query for reuse (important to avoid overwriting)
    $baseQuery = clone $query;

// ✅ Total enrollments (all time)
     $totalEnrollments = (clone $baseQuery)->count();

// ✅ This month
     $thisMonthEnrollments = (clone $baseQuery)
         ->whereBetween('sales.created_at', [
             Carbon::now()->startOfMonth()->getTimestamp(),
             Carbon::now()->endOfMonth()->getTimestamp(),
         ])
         ->count();

// ✅ Enrollments this week
     $thisWeekEnrollments = (clone $baseQuery)
         ->whereBetween('sales.created_at', [
             Carbon::now()->startOfWeek()->timestamp,
             Carbon::now()->endOfWeek()->timestamp
         ])
         ->count();

// ✅ Enrollments today
     $todayEnrollments = (clone $baseQuery)
         ->whereBetween('sales.created_at', [
             Carbon::today()->startOfDay()->timestamp,
             Carbon::today()->endOfDay()->timestamp
         ])
         ->count();


     $sales = $query->take(500)
        ->orderBy('sales.created_at', 'desc')
        ->get();

    // Filters for populating form values
    $teacher_ids = $request->get('teacher_ids');
    $student_ids = $request->get('student_ids');
    $webinar_ids = $request->get('webinar_ids');

//    return $teacher_ids;

    $data = [
        'pageTitle' => trans('public.history'),
        'sales' => $sales,
        'todayEnrollments' => $todayEnrollments,
        'thisMonthEnrollments' => $thisMonthEnrollments,
        'thisWeekEnrollments' => $thisWeekEnrollments,
        'totalEnrollments' => $totalEnrollments,
    ];

    if (!empty($teacher_ids)) {
        $data['teachers'] = User::select('id', 'full_name', 'middle_name', 'last_name')
            ->whereIn('id', $teacher_ids)->get();
    }

    if (!empty($student_ids)) {
        $data['students'] = User::select('id', 'full_name', 'middle_name', 'last_name')
            ->whereIn('id', $student_ids)->get();
    }

    // ✅ FIX: don’t try to select title directly; let Laravel handle translations
    if (!empty($webinar_ids)) {
        $data['webinars'] = Webinar::whereIn('id', $webinar_ids)->get();
    }

    $data['countries'] = User::whereNotNull('country')->pluck('country')->unique()->sort()->values();
    $data['states'] = User::whereNotNull('state')->pluck('state')->unique()->sort()->values();
    $data['lgas'] = User::whereNotNull('lga')->pluck('lga')->unique()->sort()->values();

    return view('admin.enrollment.history', $data);
}

    private function makeTitle($sale)
    {
        $item = $sale->webinar;

        $sale->item_title = $item ? $item->title : trans('update.deleted_item');
        $sale->item_id = $item ? $item->id : '';
        $sale->item_seller = ($item and $item->creator) ? $item->creator->full_name : trans('update.deleted_item');
        $sale->seller_id = ($item and $item->creator) ? $item->creator->id : '';
        $sale->sale_type = ($item and $item->creator) ? $item->creator->id : '';

        return $sale;
    }

      private function getSalesFilters($query, $request)
{
    $item_title = $request->get('item_title');
    $from = $request->get('from');
    $to = $request->get('to');
    $email = $request->get('email');
    $status = $request->get('status');
    $webinar_ids = $request->get('webinar_ids', []);
    $teacher_ids = $request->get('teacher_ids', []);
    $student_ids = $request->get('student_ids', []);
    $userIds = array_merge($teacher_ids, $student_ids);

    $country = $request->get('country');
    $state = $request->get('state');
    $lga = $request->get('lga');
    $gender = $request->get('gender');
    $hasAffiliate = $request->get('has_affiliate');
    $affiliateCode = $request->get('affiliate_code');

    if (!empty($email)) {
        $query->whereHas('buyer', function ($q) use ($email) {
            $q->where('email', 'like', "%$email%");
        });
    }

    if (!empty($item_title)) {
        $ids = Webinar::whereTranslationLike('title', "%$item_title%")->pluck('id')->toArray();
        $webinar_ids = array_merge($webinar_ids, $ids);
    }

    $query = fromAndToDateFilter($from, $to, $query, 'sales.created_at');

    if (!empty($status)) {
        if ($status == 'success') {
            $query->whereNull('refund_at');
        } elseif ($status == 'refund') {
            $query->whereNotNull('refund_at');
        } elseif ($status == 'blocked') {
            $query->where('access_to_purchased_item', false);
        }
    }

    if (!empty($webinar_ids)) {
        $query->whereIn('sales.webinar_id', $webinar_ids);
    }

    if (!empty($userIds)) {
        $query->where(function ($query) use ($userIds) {
            $query->whereIn('buyer_id', $userIds)
                  ->orWhereIn('seller_id', $userIds);
        });
    }

    if (!empty($country)) {
        $query->whereHas('buyer', function ($q) use ($country) {
            $q->where('country', $country);
        });
    }

    if (!empty($state)) {
        $query->whereHas('buyer', function ($q) use ($state) {
            $q->where('state', $state);
        });
    }

    if (!empty($lga)) {
        $query->whereHas('buyer', function ($q) use ($lga) {
            $q->where('lga', $lga);
        });
    }

    if (!empty($gender)) {
        $query->whereHas('buyer', function ($q) use ($gender) {
            $q->where('gender', $gender);
        });
    }

    // ✅ Filter: Has Affiliate
    if (!empty($hasAffiliate)) {
        if ($hasAffiliate == 'yes') {
            $query->whereHas('buyer.referredBy');
        } elseif ($hasAffiliate == 'no') {
            $query->whereDoesntHave('buyer.referredBy');
        }
    }

    // ✅ Filter: Affiliate Code
    if (!empty($affiliateCode)) {
        $query->whereHas('buyer.referredBy.affiliateUser.affiliateCodeRelation', function ($q) use ($affiliateCode) {
            $q->where('code', 'like', '%' . $affiliateCode . '%');
        });
    }

    return $query;
}

    public function addStudentToClass()
    {
        $this->authorize('admin_enrollment_add_student_to_items');

        $data = [
            'pageTitle' => trans('update.add_student_to_a_class')
        ];

        return view('admin.enrollment.add_student_to_a_class', $data);
    }

    public function bulkStudentEnrollment(Request $request){
        $this->authorize('admin_users_create');
        $request->validate([
            'file' => ['required']
        ]);
        try {
            Excel::import(new StudentBulkEnrollment(), $request->file('file'));
            return response()->json(['message' => 'Students uploaded successfully and notification emails queued.'], 200);

        } catch (\Exception $e) {
            return response()->json(['errors' => ['file' => $e->getMessage()]], 500);
        }
    }


        public function addBulkStudentToCourse()
    {
        $this->authorize('admin_enrollment_add_student_to_items');

        $data = [
            'pageTitle' => trans('update.add_student_to_a_class')
        ];

        return view('admin.enrollment.enroll_bulk', $data);
    }

    public function store(Request $request)
    {
        $this->authorize('admin_enrollment_add_student_to_items');

        $data = $request->all();
        $rules = [
            'user_id' => 'required|exists:users,id',
        ];

        if (!empty($data['webinar_id'])) {
            $rules['webinar_id'] = 'required|exists:webinars,id';
        } elseif (!empty($data['bundle_id'])) {
            $rules['bundle_id'] = 'required|exists:bundles,id';
        } elseif (!empty($data['product_id'])) {
            $rules['product_id'] = 'required|exists:products,id';
        }

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response([
                    'code' => 422,
                    'errors' => $validator->errors(),
                ], 422);
            } else {
                return back()->withErrors($validator->errors()->getMessages());
            }
        }

        $user = User::find($data['user_id']);

        if (!empty($user)) {
            $sellerId = null;
            $itemType = null;
            $itemId = null;
            $itemColumnName = null;
            $checkUserHasBought = false;
            $isOwner = false;
            $product = null;

            if (!empty($data['webinar_id'])) {
                $course = Webinar::find($data['webinar_id']);

                if (!empty($course)) {
                    $sellerId = $course->creator_id;
                    $itemId = $course->id;
                    $itemType = Sale::$webinar;
                    $itemColumnName = 'webinar_id';
                    $isOwner = $course->isOwner($user->id);

                    $checkUserHasBought = $course->checkUserHasBought($user);
                }
            } elseif (!empty($data['bundle_id'])) {

                $bundle = Bundle::find($data['bundle_id']);

                if (!empty($bundle)) {
                    $sellerId = $bundle->creator_id;
                    $itemId = $bundle->id;
                    $itemType = Sale::$bundle;
                    $itemColumnName = 'bundle_id';
                    $isOwner = $bundle->isOwner($user->id);

                    $checkUserHasBought = $bundle->checkUserHasBought($user);
                }
            } elseif (!empty($data['product_id'])) {

                $product = Product::find($data['product_id']);

                if (!empty($product)) {
                    $sellerId = $product->creator_id;
                    $itemId = $product->id;
                    $itemType = Sale::$product;
                    $itemColumnName = 'product_order_id';

                    $isOwner = ($product->creator_id == $user->id);

                    $checkUserHasBought = $product->checkUserHasBought($user);
                }
            }

            $errors = [];

            if ($isOwner) {
                $errors = [
                    'user_id' => [trans('cart.cant_purchase_your_course')],
                    'webinar_id' => [trans('cart.cant_purchase_your_course')],
                    'bundle_id' => [trans('cart.cant_purchase_your_course')],
                    'product_id' => [trans('update.cant_purchase_your_product')],
                ];
            }

            if ((empty($errors) or !count($errors)) and $checkUserHasBought) {
                $errors = [
                    'user_id' => [trans('site.you_bought_webinar')],
                    'webinar_id' => [trans('site.you_bought_webinar')],
                    'bundle_id' => [trans('update.you_bought_bundle')],
                    'product_id' => [trans('update.you_bought_product')],
                ];
            }

            if (!empty($errors) and count($errors)) {
                if ($request->ajax()) {
                    return response([
                        'code' => 422,
                        'errors' => $errors,
                    ], 422);
                } else {
                    return back()->withErrors($errors);
                }
            }

            if (!empty($itemType) and !empty($itemId) and !empty($itemColumnName) and !empty($sellerId)) {

                $productOrder = null;
                if (!empty($product)) {
                    $productOrder = ProductOrder::create([
                        'product_id' => $product->id,
                        'seller_id' => $product->creator_id,
                        'buyer_id' => $user->id,
                        'specifications' => null,
                        'quantity' => 1,
                        'status' => 'pending',
                        'created_at' => time()
                    ]);

                    $itemId = $productOrder->id;
                    $itemType = Sale::$product;
                    $itemColumnName = 'product_order_id';
                }

                $sale = Sale::create([
                    'buyer_id' => $user->id,
                    'seller_id' => $sellerId,
                    $itemColumnName => $itemId,
                    'type' => $itemType,
                    'manual_added' => true,
                    'payment_method' => Sale::$credit,
                    'amount' => 0,
                    'total_amount' => 0,
                    'created_at' => time(),
                ]);

                if (!empty($product) and !empty($productOrder)) {
                    $productOrder->update([
                        'sale_id' => $sale->id,
                        'status' => $product->isVirtual() ? ProductOrder::$success : ProductOrder::$waitingDelivery,
                    ]);
                }

                if ($request->ajax()) {
                    return response()->json([
                        'code' => 200
                    ]);
                } else {
                    $toastData = [
                        'title' => trans('public.request_success'),
                        'msg' => trans('webinars.success_store'),
                        'status' => 'success'
                    ];
                    return redirect(getAdminPanelUrl().'/enrollments/history')->with(['toast' => $toastData]);
                }
            }
        }

        $errors = [
            'user_id' => [trans('update.something_went_wrong')],
            'webinar_id' => [trans('update.something_went_wrong')],
            'bundle_id' => [trans('update.something_went_wrong')],
            'product_id' => [trans('update.something_went_wrong')],
        ];

        if ($request->ajax()) {
            return response([
                'code' => 422,
                'errors' => $errors,
            ], 422);
        } else {
            return back()->withErrors($errors);
        }
    }

    public function blockAccess($saleId)
    {
        $this->authorize('admin_enrollment_block_access');

        $sale = Sale::where('id', $saleId)
            ->whereNull('refund_at')
            ->first();

        if (!empty($sale)) {
            if ($sale->manual_added) {
                $sale->delete();
            } else {
                $sale->update([
                    'access_to_purchased_item' => false
                ]);
            }

            $toastData = [
                'title' => trans('public.request_success'),
                'msg' => trans('update.delete-student-access_successfully'),
                'status' => 'success'
            ];
            return back()->with(['toast' => $toastData]);
        }

        abort(404);
    }

    public function enableAccess($saleId)
    {
        $this->authorize('admin_enrollment_enable_access');

        $sale = Sale::where('id', $saleId)
            ->whereNull('refund_at')
            ->first();

        if (!empty($sale)) {
            $sale->update([
                'access_to_purchased_item' => true
            ]);

            $toastData = [
                'title' => trans('public.request_success'),
                'msg' => trans('update.enable-student-access_successfully'),
                'status' => 'success'
            ];
            return back()->with(['toast' => $toastData]);
        }

        abort(404);
    }

  public function exportExcel(Request $request)
    {
        $this->authorize('admin_users_export_excel');
        $filters = $request->filters;
        $fields = $request->fields;
        $user = auth()->user();
        ExportEnrollmentHistory::dispatch($user->email, $fields, $filters)->onQueue('default');
        return redirect()->route('admin.viewExportedFiles')->with([
            'success' => 'Your file is being exported. You will get notification once done',
        ]);
    }

    public function fetchCourseProgress($userId, $webinarId)
    {
        $progress = 0;

        $webinar = Webinar::find($webinarId); // simpler and cleaner

        if (!$webinar) {
            return 0; // no course found → no progress
        }

        $filesStat       = $this->getFilesStats($webinar, $userId);
        $sessionsStat    = $this->getSessionsStats($webinar, $userId);
        $textLessonsStat = $this->getTextLessonsStats($webinar, $userId);
        $assignmentsStat = $this->getAssignmentsStats($webinar, $userId);
        $quizzesStat     = $this->getQuizzesLearningStats($webinar, $userId);

        $passed = $filesStat['passed'] + $sessionsStat['passed'] + $textLessonsStat['passed'] + $assignmentsStat['passed'] + $quizzesStat['passed'];
        $count  = $filesStat['count']  + $sessionsStat['count']  + $textLessonsStat['count']  + $assignmentsStat['count']  + $quizzesStat['count'];

        if ($passed > 0 && $count > 0) {
            $progress = ($passed * 100) / $count;
            $this->handleLearningProgress100Reward($progress, $userId, $webinar->id);
        }

        return round($progress, 2);
    }

    public function getFilesStats($webinar, $userId)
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

    public function getSessionsStats($webinar, $userId)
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

    public function getTextLessonsStats($webinar, $userId)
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

    public function getAssignmentsStats($webinar, $userId)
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

    public function getQuizzesLearningStats($webinar, $userId)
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

    public function handleLearningProgress100Reward($progress, $userId, $itemId)
    {
        if ($progress >= 100) {
            $rewardScore = RewardAccounting::calculateScore(Reward::LEARNING_PROGRESS_100);
            RewardAccounting::makeRewardAccounting($userId, $rewardScore, Reward::LEARNING_PROGRESS_100, $itemId, true);
        }
    }


}
