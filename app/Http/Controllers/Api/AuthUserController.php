<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Models\User;
use App\Mail\AuthMail;
use App\Trait\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\User\RegisterRequest;
use App\Http\Requests\User\UserProfileRequest;

class AuthUserController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['otp'] = rand(111111, 999999);
        $data['password'] = isset($data['password']) ? Hash::make($data['password']) : null;

        $user = User::where('email', $data['email'])->first();

        if ($user && $user->is_verify == 1) {
            return ApiResponse::errorResponse(false, 'This account is already verified and cannot register again.');
        }

        $user = user::updateOrCreate(
            ['email' => $data['email']],
            array_filter($data, fn($value) => $value !== null)
        );
        Mail::to($user->email)->send(new AuthMail($data['otp']));
        // dd($user);

        return ApiResponse::sendResponse(true, 'user Account Created Successfully', new UserResource($user));
    }


    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|string|exists:users,email',
                'password' => 'required|string|min:8',
            ]);
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return ApiResponse::errorResponse(false, ('email number does not exist. Please register'));
            }

            if (!$user->is_verify) {
                return ApiResponse::errorResponse(false, ('email number not verified. Please verify to log in'));
            }

            if (!Hash::check($request->password, $user->password)) {
                return ApiResponse::errorResponse(false, 'Invalid credentials.');
            }
            // if ($request->filled('fcm_token') && $user->fcm_token !== $request->fcm_token) {
            //     $user->update(['fcm_token' => $request->fcm_token]);
            // }

            $user->tokens()->delete();
            $user["token"] = $user->createToken('Bearer ', ['app:all'])->plainTextToken;
            return ApiResponse::sendResponse(true, 'Login Successful!', new UserResource($user));
        } catch (Exception $e) {
            return ApiResponse::errorResponse(false, $e->getMessage());
        }
    }
    public function logout(Request $request)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return ApiResponse::errorResponse(false, 'No authenticated user.');
            }
            $user->currentAccessToken()->delete();
            return ApiResponse::sendResponse(true, 'Logout Successful!');
        } catch (\Exception $e) {
            return ApiResponse::errorResponse(false, $e->getMessage());
        }
    }
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string',
            'email' => 'required|exists:users,email'
        ]);
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return ApiResponse::errorResponse(false, 'User not found');
        }

        if ($user->otp != $request->otp) {
            return ApiResponse::errorResponse(false, 'Invalid OTP.');
        }
        $user->update([
            'is_verify' => true,
        ]);

        return ApiResponse::sendResponse(true, 'email verified successfully');
    }
    public function forgetPassword(Request $request)
    {
        try {
            $request->validate([
                'email' => [
                    'required',
                    'string',
                    'exists:users,email',
                ],
            ]);

            $otp = rand(111111, 999999);
            $user = User::where('email', $request->email)->where('is_verify', true)->first();
            Mail::to($user->email)->send(new AuthMail([$otp]));
            if (!$user) {
                return ApiResponse::errorResponse(false, 'User not found');
            }
            $user->update(['otp' => $otp]);

            return ApiResponse::sendResponse(true, 'OTP sent successfully. Please verify to reset your password.',['OTP' => $otp]);
        } catch (\Exception $e) {
            return ApiResponse::errorResponse(false, $e->getMessage());
        }
    }
    public function changePassword(Request $request)
    {
        try {
            $request->validate([
                'email' => [
                    'required',
                    'string',
                    'exists:users,email',
                ],
                'password' => 'required|string|min:8|confirmed',

            ]);

            $user = User::where('email', $request->email)->where('is_verify', 1)->first();

            if (!$user) {
                return ApiResponse::errorResponse(false, 'User not found');
            }

            $user->update([
                'password' => Hash::make($request->password),
            ]);


            return ApiResponse::sendResponse(true, 'Password reset successfully.');
        } catch (\Exception $e) {
            return ApiResponse::errorResponse(false, $e->getMessage());

        }
    }
    public function profile()
    {
        $user = Auth::guard('user')->user();
        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', new UserResource($user));
    }
    public function updateProfile(UserProfileRequest $request)
    {
        $user = Auth::guard('user')->user();
        $data = $request->validated();

        if (!isset($data['image']) || $data['image'] === null) {
            unset($data['image']);
        } elseif ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $path = 'uploads/images/users';

            if (!empty($user->image)) {
                $oldImagePath = str_replace('storage/', '', $user->image);
                if (Storage::disk('public')->exists($oldImagePath)) {
                    Storage::disk('public')->delete($oldImagePath);
                }
            }

            $uploadedFilePath = $file->store($path, 'public');
            $data['image'] = 'storage/' . $uploadedFilePath;
        }

        if (!isset($data['password']) || empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return ApiResponse::sendResponse(true, 'Data Updated Successfully', new UserResource($user));
    }


    public function resetCode(Request $request)
    {
        try {
            $data = $request->validate([
                'email' => 'required|string',
            ]);
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return ApiResponse::errorResponse(false, 'User not found');
            }
            $data['otp'] = rand(111111, 999999);
            $user->update($data);
            Mail::to($user->email)->send(new AuthMail($data['otp']));
            return ApiResponse::sendResponse(true, 'Code Resend Successful');
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(false, $e->getMessage());
        }
    }
}