<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DefaultSubscriptionResource;
use App\Models\DefaultSubscription;
use App\Trait\ApiResponse;
use Illuminate\Http\Request;

class DefaultSubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = DefaultSubscription::get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', DefaultSubscriptionResource::collection($subscriptions));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|numeric',
            'type'   => 'required|in:other,bankEmployee',
        ]);
        $subscription = DefaultSubscription::create($data);
        return ApiResponse::sendResponse(true, 'Data Created Successfully', new DefaultSubscriptionResource($subscription));
    }

    public function update(Request $request, DefaultSubscription $defaultSubscription)
    {
        $amount = $request->amount;
        $defaultSubscription->update([
            'amount' => $amount,
        ]);
        return ApiResponse::sendResponse(true, 'Data Updated Successfully', new DefaultSubscriptionResource($defaultSubscription));
    }

    public function destroy(DefaultSubscription $defaultSubscription)
    {
        $defaultSubscription->delete();
        return ApiResponse::sendResponse(true, 'Data Delete Successfully');
    }
}
