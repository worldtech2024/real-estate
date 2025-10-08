<?php

namespace App\Http\Controllers\Api;

use App\Models\Deal;
use App\Models\FilterSave;
use App\Models\RealEstate;
use App\Trait\ApiResponse;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Trait\UploadFileTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\RealEstateResource;
use App\Http\Requests\User\RealEstateRequest;
use App\Notifications\MatchingRealEstateNotification;

class RealEstateController extends Controller
{
    public function home(Request $request)
    {
        $type = $request->query('type');
        $categoryId = $request->query('category');

        $query = RealEstate::query();

        if ($type) {
            $query->where('type', $type);
        }

        if ($categoryId && $categoryId !== 'all') {
            $query->where('category_id', $categoryId);
        }

        $realEstates = $query->get();

        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', RealEstateResource::collection($realEstates));
    }


    // change this function and remove siteRequest from table realEstates
    public function show(Request $request, RealEstate $realEstate)
    {
        $type = $request->query('type');

        if ($type === 'view') {
            $realEstate->increment('views');
        } elseif ($type === 'siteRequest') {
            $realEstate->increment('siteRequest');
        }

        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', $realEstate);
    }

    public function store(RealEstateRequest $request)
    {
        $user = Auth::user();

        $allowedCategories = Deal::where('user_id', $user->id)
            ->pluck('category_id')
            ->toArray();

        if (empty($allowedCategories)) {
            return ApiResponse::errorResponse(false, 'You must have at least one paid deal with admin before adding real estate');
        }

        if (! in_array($request->category_id, $allowedCategories)) {
            return ApiResponse::errorResponse(false, 'You are not allowed to add real-estate in this category');
        }

        if ($request->deal_id && Deal::find($request->deal_id)->user_id !== $user->id) {
            return ApiResponse::errorResponse(false, 'You are not allowed to add real-estate in this deal');
        }

        $data = $request->validated();
        $data['user_id'] = $user->id;

        $data['commission'] = Deal::find($data['deal_id'])->amount;
        $data['totalPrice'] = $data['price'] + ($data['price'] * ($data['commission']  / 100));

        if ($request->hasFile('electronicPdf')) {
            $data['electronicPdf'] = UploadFileTrait::store($request->file('electronicPdf'), 'uploads/pdfs/realEstates');
        }
        $realEstate = RealEstate::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $storedPath = UploadFileTrait::store($image, 'uploads/images/realEstates');
                $realEstate->galleries()->create([
                    'image' => $storedPath,
                ]);
            }
        }
        $filters = FilterSave::query()
            ->where(function ($q) use ($realEstate) {
                $q->whereNull('city')->orWhere('city', 'LIKE', '%' . $realEstate->city . '%');
            })
            ->where(function ($q) use ($realEstate) {
                $q->whereNull('category_id')->orWhere('category_id', $realEstate->category_id);
            })
            ->where(function ($q) use ($realEstate) {
                $q->whereNull('type')->orWhere('type', $realEstate->type);
            })
            ->where(function ($q) use ($realEstate) {
                $q->whereNull('price_min')->orWhere('price_min', '<=', $realEstate->price);
            })
            ->where(function ($q) use ($realEstate) {
                $q->whereNull('price_max')->orWhere('price_max', '>=', $realEstate->price);
            })
            ->where(function ($q) use ($realEstate) {
                $q->whereNull('area_min')->orWhere('area_min', '<=', $realEstate->area);
            })
            ->where(function ($q) use ($realEstate) {
                $q->whereNull('area_max')->orWhere('area_max', '>=', $realEstate->area);
            })
            ->get();

        foreach ($filters as $filter) {
            $user = $filter->user;
            $user->notify(new MatchingRealEstateNotification($realEstate));
            Notification::create([
                'user_id' => $user->id,
                'title_en' => 'Matching Real Estate Found',
                'title_ar' => 'تم العثور على عقار مشابه',
                'description_en' => 'A new real estate matches your saved filter.',
                'description_ar' => 'يوجد عقار جديد يطابق الفلتر الذي قمت بحفظه.',
                'is_read' => false,
            ]);
        }


        return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', new RealEstateResource($realEstate));
    }

    public function filter(Request $request)
    {
        $query = RealEstate::query();

        if ($request->filled('city')) {
            $query->where('city', 'like', $request->city);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }


        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('price_min')) {
            $query->where('totalPrice', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('totalPrice', '<=', $request->price_max);
        }

        if ($request->filled('area_min')) {
            $query->where('area', '>=', $request->area_min);
        }

        if ($request->filled('area_max')) {
            $query->where('area', '<=', $request->area_max);
        }

        $realEstates = $query->latest()->get();

        return ApiResponse::sendResponse(true, 'Filtered results', $realEstates);
    }


    public function saveFilter(Request $request)
    {
        $data = $request->validate([
            'city' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'type' => 'nullable|in:sale,rent',
            'price_min' => 'nullable|numeric',
            'price_max' => 'nullable|numeric',
            'area_min' => 'nullable|numeric',
            'area_max' => 'nullable|numeric',
        ]);

        $data['user_id'] = Auth::user()->id;

        $filter = FilterSave::create($data);

        return ApiResponse::sendResponse(true, 'Filter saved successfully', $filter);
    }
    public function getSavedFilters(Request $request)
    {
        $user = Auth::user();

        $savedFilters = FilterSave::where('user_id', $user->id)->get();

        $filtersWithRealEstates = $savedFilters->map(function ($filter) {
            $realEstates = RealEstate::where(function ($query) use ($filter) {
                if ($filter->city) {
                    $query->where('city', 'like', '%' . $filter->city . '%');
                }
                if ($filter->category_id) {
                    $query->where('category_id', $filter->category_id);
                }
                if ($filter->type) {
                    $query->where('type', $filter->type);
                }
                if ($filter->price_min) {
                    $query->where('price', '>=', $filter->price_min);
                }
                if ($filter->price_max) {
                    $query->where('price', '<=', $filter->price_max);
                }
                if ($filter->area_min) {
                    $query->where('area', '>=', $filter->area_min);
                }
                if ($filter->area_max) {
                    $query->where('area', '<=', $filter->area_max);
                }
            })->get();

            $filter->realEstates = $realEstates;

            return $filter;
        });

        return ApiResponse::sendResponse(true, 'Filters and RealEstates Retrieved Successfully', [
            'filters' => $filtersWithRealEstates,
            'savedFilters' => $savedFilters
        ]);
    }

    public function deleteSavedFilter(FilterSave $filter)
    {
        $filter->delete();
        return ApiResponse::sendResponse(true, 'Filter deleted successfully');
    }

    public function update(Request $request , RealEstate $realEstate)
    {
        $data = $request->validate([
            'status' => 'required|in:sold,reserved,available',
        ]);
        $realEstate->update($data);
        return ApiResponse::sendResponse(true, 'Data Updated Successfully', new RealEstateResource($realEstate));
    }
}
