<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Trait\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\UserResource;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->validate([
            'user' => 'sometimes|in:marketer,office,bankEmployee,user,owner,company',
        ]);
        if (!isset($user['user'])) {
            $users = User::select('id', 'name', 'image', 'phone')->get();
            return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', $users);
        }
        $users = User::select('id', 'name', 'image', 'phone')->where('role', $user['user'])->get();

        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', $users);
    }

    public function show(User $user)
    {
        $user =$user->load([ 'realEstates']);
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', new CustomerResource($user));
    }
}
