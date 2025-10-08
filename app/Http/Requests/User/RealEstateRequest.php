<?php

namespace App\Http\Requests\User;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class RealEstateRequest extends FormRequest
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
        if ($this->is('api/*')) {
            $lang = App::getLocale();
            $message = $lang === 'ar' ? 'خطأ في التحقق' : 'Validation Error';

            $response = response()->json([
                'status' => false,
                'message' => $validator->errors()->all(),
            ], 422);

            throw new HttpResponseException($response);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:sale,rent',
            'latitude' => 'required|string',
            'longitude' => 'required|string',
            'address' => 'required|string',
            'price' => 'required|numeric',
            'city' => 'required|string',
            'region' => 'required|string',
            'neighborhood' => 'required|string',
            'street' => 'required|string',
            'buildingNumber' => 'required|integer',
            'area' => 'required|integer',
            'features' => 'required|min:4',
            'features.*' => 'required|string',
            'rentType' => 'required_if:type,rent|in:day,month,year',
            'rentPrice' => 'required_if:type,rent|numeric',
            'rentDuration' => 'required_if:type,rent|integer',
            'electronicPdf' => 'required|mimes:pdf',
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp',
        ];

        if (Auth::user()->role === 'owner' || Auth::user()->role === 'company') {
            $rules['deal_id'] = 'required|exists:deals,id';
        }

        if (Auth::user()->role === 'office' || Auth::user()->role === 'marketer') {
            $rules['commission'] = 'required|numeric';
        }

        return $rules;
    }
}
