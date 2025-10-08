<?php

namespace App\Http\Controllers\Api;

use App\Models\Deal;
use App\Models\User;
use App\Models\RealEstate;
use App\Trait\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Requests\DealRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\DealResource;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\RealEstateResource;

class DealController extends Controller
{

    public function index(Request $request)
    {
        $validated = $request->validate([
            'user' => 'required|in:owner,company',
        ]);

        // Get users with deals only
        $users = User::select('id', 'name', 'image', 'phone')->where('role', $validated['user'])
            ->whereHas('deals')
            ->get();


        return ApiResponse::sendResponse(
            true,
            'Data Retrieved Successfully',
            $users
        );
    }

    public function dealsUser(User $user)
    {
        $deals = Deal::with(['category'])
            ->where('user_id', $user->id)
            ->get();

        $realEstates = RealEstate::where('user_id', $user->id)->get();

        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', [
            'user' => new CustomerResource($user),
            'deals' => DealResource::collection($deals),
            'realEstates' => RealEstateResource::collection($realEstates),
        ]);
    }

    public function store(DealRequest $request)
    {
        $data = $request->validated();

        $deal = Deal::create($data)->load(['user', 'category']);
        // $deal->load(['user', 'category']);

        return ApiResponse::sendResponse(true, 'Data Created Successfully', new DealResource($deal));
    }
        public function destroy(Deal $deal)
    {
        $deal->delete();
        return ApiResponse::sendResponse(true, 'Data Delete Successfully');
    }

    // public function commissions(User $user)
    // {
    //     $user        = User::where('id', $user->id)->first();
    //     $realEstates = RealEstate::where('user_id', $user->id)->get();
    //     return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', DealResource::collection($realEstates));
    // }

    

}
