<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Trait\ApiResponse;
use App\Models\Subscription;
use Illuminate\Http\Request;
use App\Models\DefaultSubscription;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\DefaultSubscriptionResource;

class SubscriptionController extends Controller
{
    public function offices()
    {
        $users = User::where('role', 'office')->get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', UserResource::collection($users));
    }
    public function marketers()
    {
        $users = User::where('role', 'marketer')->get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', UserResource::collection($users));
    }
    public function bankEmployees()
    {
        $users = User::where('role', 'bankEmployee')->get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', UserResource::collection($users));
    }

    public function subscriptions()
    {
        $subscriptions = DefaultSubscription::get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', DefaultSubscriptionResource::collection($subscriptions));
    }


    public function store()
    {
        $data = request()->validate([
            'amount' => 'required|numeric',
            'type' => 'required|in:other,bankEmployee',
        ]);
        $subscription = DefaultSubscription::create($data);
        return ApiResponse::sendResponse(true, 'Data Created Successfully', new DefaultSubscriptionResource($subscription));

    }

    public function update(Request $request, DefaultSubscription $defaultSubscription)
    {
        $amount = $request->amount;
        $defaultSubscription->update([
            'amount' => $amount
        ]);
        return ApiResponse::sendResponse(true, 'Data Updated Successfully', $defaultSubscription);
    }


    public function mySubscription(Request $request)
    {
        $user = Auth::user();

        $subscription = $user->subscription;
        $defaultSubscription = $subscription?->defaultSubscription;

        if (!$subscription || !$defaultSubscription) {
            return ApiResponse::sendResponse(false, 'No active subscription found');
        }

        // حساب الأيام المتبقية
        $totalDays = $subscription->duration ?? 30;
        $startDate = $subscription->created_at;
        $daysPassed = now()->diffInDays($startDate);
        $daysLeft = max($totalDays - $daysPassed, 0);
        $percentage = round(($daysLeft / $totalDays) * 100);

        return ApiResponse::sendResponse(true, 'Subscription retrieved successfully', [
            'current_subscription' => [
                'price' => $subscription->price,
                'duration' => $totalDays,
                'remaining_days' => $daysLeft,
                'progress' => $percentage,
            ],
            'subscription_details' => [
                'type' => $defaultSubscription->type,
                'amount' => $defaultSubscription->amount,
            ],
        ]);
    }




    public function renewSubscription(Request $request)
    {
        $user = Auth::user();
        // تحويل نوع الدور إلى نوع الاشتراك
        $role = $user->role;
        $type = in_array($role, ['bankEmployee']) ? 'bankEmployee' : 'other';

        $defaultSubscription = DefaultSubscription::where('type', $type)->first();

        if (!$defaultSubscription) {
            return ApiResponse::sendResponse(false, 'لم يتم العثور على اشتراك افتراضي لهذا النوع.');
        }

        if ($user->date_subscribe) {
            $daysPassed = now()->diffInDays($user->date_subscribe);

            if ($daysPassed < 30) {
                $daysLeft = 30 - $daysPassed;
                return ApiResponse::sendResponse(false, "لا يمكنك التجديد الآن. متبقٍ {$daysLeft} يوم على انتهاء الاشتراك الحالي.");
            }
        }

        $now = now();

        $user->update([
            'date_subscribe' => $now
        ]);

        Subscription::create([
            'user_id' => $user->id,
            'default_subscription_id' => $defaultSubscription->id,
            'date_subscribe' => $now,
        ]);

        return ApiResponse::sendResponse(true, 'تم تجديد الاشتراك بنجاح.');
    }


}