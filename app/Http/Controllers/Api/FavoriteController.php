<?php

namespace App\Http\Controllers\Api;

use App\Models\Favorite;
use App\Trait\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\FavoriteResource;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Auth::user()->favorite()->with(['realEstate', 'user'])->get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', FavoriteResource::collection($favorites));
    }

    public function show(Favorite $favorite)
    {
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', new FavoriteResource($favorite->load(['realEstate', 'user'])));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'real_estate_id' => 'required|exists:real_estates,id',
        ]);
        $favorite = Auth::user()->favorite()->create($data);
        return ApiResponse::sendResponse(true, 'Data Created Successfully', );
    }

    public function destroy(Favorite $favorite)
    {
        $favorite->delete();
        return ApiResponse::sendResponse(true, 'Data Deleted Successfully');
    }


}
