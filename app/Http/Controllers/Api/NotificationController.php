<?php

namespace App\Http\Controllers\Api;

use App\Trait\ApiResponse;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GPBMetadata\Google\Protobuf\Api;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\NotificationResource;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::user()->id)
            ->latest()
            ->get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', NotificationResource::collection($notifications));
    }

    public function show($id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->first();

        if (!$notification) {
            return ApiResponse::errorResponse(false, 'Notification not found');
        }

        $notification->update(['is_read' => true]);
        return ApiResponse::sendResponse(true, 'Notifications retrieved successfully', new NotificationResource($notification));

    }
}