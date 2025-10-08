<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Complain;
use App\Trait\ApiResponse;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ComplainResource;
use App\Notifications\ComplaintRepliedNotification;

class ComplainController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->validate([
            'user' => 'sometimes|in:marketer,office,bankEmployee,user,owner,company',
        ]);
        if (!isset($user['user'])) {
            $complains = Complain::with(['user'])->get();
            return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', ComplainResource::collection($complains));
        }
        $complains = Complain::with(['user'])->where('user_id', User::where('role', $user['user'])->first()->id)->get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', ComplainResource::collection($complains));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string',
        ]);
        $data['user_id'] = Auth::user()->id;
        $complain = Complain::create($data);
        // $complain = Complain::create($data)->load(['user']);
        return ApiResponse::sendResponse(true, 'Data Created Successfully', new ComplainResource($complain));
    }


     public function reply(Request $request, Complain $complain)
    {

        $request->validate([
            'reply' => 'required|string'
        ]);

        $complain->update(['reply' => $request->reply]);
        //  if ($complain->user) {
        //     $complain->user->notify(new ComplaintRepliedNotification($complain));
        // }
        Notification::create([
            'user_id' => $complain->user_id,
            'title_en' => 'Trend Real Estate',
            'title_ar' => 'تراند العقار',
            'description_en' => "{$complain->reply}",
            'description_ar' => "{$complain->reply}",
            'is_read' => false
        ]);

        return ApiResponse::sendResponse(true, 'Complaint replied successfully');
    }
}
