<?php

namespace App\Http\Controllers\Api;

use App\Models\Bank;
use App\Models\User;
use App\Trait\ApiResponse;
use Illuminate\Http\Request;
use App\Trait\UploadFileTrait;
use App\Http\Controllers\Controller;
use App\Http\Resources\BankResource;
use App\Http\Resources\CustomerResource;

class BankController extends Controller
{
    public function index()
    {
        $banks = Bank::all();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', BankResource::collection($banks));
    }

    public function show(Bank $bank)
    {
        $users = User::where('bank_id', $bank->id)->get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', [
            'bank' => new BankResource($bank),
            'users' => CustomerResource::collection($users)
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'image' => 'required|image',
            'city' => 'required|string',
        ]);
        $data['image'] = UploadFileTrait::store($request->file('image'), 'uploads/images/banks');
        $bank = Bank::create($data);
        return ApiResponse::sendResponse(true, 'Data Created Successfully');
    }

    public function update(Request $request, Bank $bank)
    {
        $data = $request->validate([
            'status' => 'required|in:active,inactive',
        ]);
        $bank->update($data);
        return ApiResponse::sendResponse(true, 'Data Updated Successfully');
    }



}
