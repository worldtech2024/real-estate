<?php

namespace App\Http\Controllers\Api;

use App\Models\Deal;
use App\Models\User;
use App\Models\RealEstate;
use App\Trait\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\DealResource;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\RealEstateResource;

class DealController extends Controller
{
    public function owners()
    {
        $users = User::where('role', 'owner')->get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', UserResource::collection($users));
    }


    public function companies()
    {
        $users = User::where('role', 'company')->get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', UserResource::collection($users));
    }


    public function dealsUser(User $user)
    {
        $deals = Deal::with(['user', 'category'])->where('user_id', $user->id)->get();

        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', DealResource::collection($deals));
    }



    public function store(Request $request, User $user)
    {
        if ($user->role != 'owner' && $user->role != 'company') {
            return ApiResponse::errorResponse(false, 'Can not create deal');
        }
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric',
        ]);
        $data['user_id'] = $user->id;
        // dd($data);
        $deal = Deal::create($data);
        return ApiResponse::sendResponse(true, 'Data Created Successfully', new DealResource($deal));
    }

    public function destroy(Deal $deal)
    {
        $deal->delete();
        return ApiResponse::sendResponse(true, 'Data Delete Successfully');
    }

    public function commissions(User $user)
    {
        $user = User::where('id', $user->id)->first();
        $realEstates = RealEstate::where('user_id', $user->id)->get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', DealResource::collection($realEstates));
    }
    public function UpdateCommission(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'real_estate_id' => 'required|exists:real_estates,id',
            'commissionPaid' => 'required|boolean',
        ]);
        $realEstate = RealEstate::find($data['real_estate_id']);

        $realEstate->commissionPaid = $data['commissionPaid'];
        $realEstate->save();

        return ApiResponse::sendResponse(true, 'Commission updated successfully', new RealEstateResource($realEstate));
    }
}