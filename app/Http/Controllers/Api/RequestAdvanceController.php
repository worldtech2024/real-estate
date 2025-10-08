<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Trait\ApiResponse;
use Illuminate\Http\Request;
use App\Models\RequestAdvance;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RequestAdvanceController extends Controller
{

    // Admin
    public function bankEmployee(User $banEmployee)
    {
        // $requestAdvances = $user->requestAdvances;
        $clientsRequestAdvances = $banEmployee->requestAdvances()->where('bank_employee_id', $banEmployee->id)->select('id','name','phone','image')->get();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', [
            'bankEmployee' => $banEmployee,
            'clients' => $clientsRequestAdvances,
        ]);
    }

    public function client(User $client)
    {
        $requestAdvances = $client->requestAdvances;
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', [
            'client' => $client,
            'requestAdvances' => $requestAdvances,
        ]);
    }


    // user (client Request Advance)
    public function store(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|numeric',
            'bank_id' => 'required|exists:banks,id',
        ]);

        $data['user_id'] = Auth::user()->id;
        $requestAdvance = RequestAdvance::create($data);
        return ApiResponse::sendResponse(true, 'Data Created Successfully', $requestAdvance);
    }


    // bank Employee (accept Request Advance)
    public function update(RequestAdvance $requestAdvance)
    {

        if ($requestAdvance->bank_employee_id != null) {
            return ApiResponse::errorResponse(false, 'Cannot accept Request Advance because already accepted by bank employee');
        }
        $requestAdvance->update([
            'bank_employee_id' => Auth::user()->id,
        ]);
        return ApiResponse::sendResponse(true, 'Data Updated Successfully', $requestAdvance);
    }
}
