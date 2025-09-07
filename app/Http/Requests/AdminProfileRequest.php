<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use App\Rules\ValidatePasswordUpdate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class AdminProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
   protected function failedValidation(Validator $validator)
{
    $response = response()->json([
        'status' => false,
        'message' => implode("\n ", $validator->errors()->all()),
    ], 422);

    throw new HttpResponseException($response);
}

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = Auth::guard('admin')->user();
        return [
            'name' => 'sometimes|string',
            "image" => 'sometimes',
            "phone" => "sometimes|unique:admins,phone," . $user->id,
            'current_password' => [
                'nullable',
                'string',
                new ValidatePasswordUpdate('admin'),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
                new ValidatePasswordUpdate('admin'),
            ],

        ];
    }
}
