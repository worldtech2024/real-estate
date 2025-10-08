<?php

namespace App\Http\Controllers\Api;

use Exception;
use Carbon\Carbon;
use App\Models\Bank;
use App\Models\User;
use App\Models\RealEstate;
use App\Trait\ApiResponse;
use App\Models\Subscription;
use Illuminate\Http\Request;
use App\Models\DefaultSubscription;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\SubscriptionResource;
use App\Http\Resources\DefaultSubscriptionResource;
use MyFatoorah\Library\API\Payment\MyFatoorahPayment;
use MyFatoorah\Library\API\Payment\MyFatoorahPaymentStatus;

class SubscriptionController extends Controller
{

    public $mfConfig = [];
    public function __construct()
    {
        $this->mfConfig = [
            'apiKey'      => config('myfatoorah.api_key'),
            'isTest'      => config('myfatoorah.test_mode'),
            'countryCode' => config('myfatoorah.country_iso'),
        ];
    }

    // User
    public function mySubscription(Request $request)
    {
        $user = Auth::user();

        if (in_array($user->role, ['user', 'owner', 'company'])) {
            return ApiResponse::errorResponse(false, 'هذا الدور غير مسموح له بالاشتراك.');
        }

        $type = in_array($user->role, ['bankEmployee']) ? 'bankEmployee' : 'other';
        $defaultSubscription = DefaultSubscription::where('type', $type)->first();

        if (!$defaultSubscription) {
            return ApiResponse::errorResponse(false, 'لم يتم العثور على اشتراك افتراضي لهذا النوع.');
        }

        $totalDays = 30;
        $price = $defaultSubscription->amount;

        if (!$user->date_subscribe) {
            return ApiResponse::sendResponse(true, 'لا يوجد لديك اشتراك حالي.');
        }
        $subscriptionStart = Carbon::parse($user->date_subscribe);
        $expireDate = $subscriptionStart->copy()->addDays($totalDays);

        $isActive = now()->lt($expireDate);

        $daysLeft   = $isActive ? now()->diffInDays($expireDate, true) : 0;
        $daysPassed = $isActive ? $totalDays - $daysLeft : $totalDays;
        $percentage = $isActive ? round(($daysPassed / $totalDays) * 100, 2) : 100;

        return ApiResponse::sendResponse(true, 'Subscription retrieved successfully', [
            'currentSubscription' => [
                'price' => $price,
                'duration' => $totalDays,
                'remainingDays' => round($daysLeft, 1),
                'progress' => $percentage,
                'expireDate' => $expireDate->toDateString(),
                'isActive' => $isActive,
            ],
        ]);
    }
    public function checkOrCreateSubscription(Request $request)
    {
        $user = Auth::user();

        $type = in_array($user->role, ['bankEmployee']) ? 'bankEmployee' : 'other';
        $defaultSubscription = DefaultSubscription::where('type', $type)->first();

        if (!$defaultSubscription) {
            return ApiResponse::errorResponse(false, 'لم يتم العثور على اشتراك افتراضي لهذا النوع.');
        }

        $lastSubscription = $user->date_subscribe;

        if (!$lastSubscription) {
            return $this->createInvoice($user, $defaultSubscription);
        }
        $expireDate = Carbon::parse($lastSubscription)->addDays(30);
        if (now()->greaterThanOrEqualTo($expireDate)) {
            return $this->createInvoice($user, $defaultSubscription);
        }
        $daysLeft = now()->diffInDays($expireDate, true);
        $daysLeft = round($daysLeft, 0);
        return ApiResponse::sendResponse(true, "اشتراكك مازال ساري. متبقٍ {$daysLeft} يوم على انتهائه.");
    }

    private function createInvoice($user, $defaultSubscription)
    {
        try {
            $orderId = uniqid("sub_" . $user->id . "_");
            $callbackURL = route('myfatoorah.callback');

            $mfObj   = new MyFatoorahPayment($this->mfConfig);
            $payment = $mfObj->getInvoiceURL([
                'CustomerName'       => $user->name,
                'InvoiceValue'       => $defaultSubscription->amount,
                'DisplayCurrencyIso' => 'SAR',
                'CustomerEmail'      => $user->email ?? 'noemail@test.com',
                'CallBackUrl'        => $callbackURL,
                'ErrorUrl'           => $callbackURL,
                'MobileCountryCode'  => '+966',
                'CustomerMobile'     => $user->phone ?? '000000000',
                'Language'           => 'ar',
                'CustomerReference'  => $orderId,
            ], 0, $orderId);

            return ApiResponse::sendResponse(true, 'تم إنشاء فاتورة الاشتراك بنجاح', [
                'payment_url' => $payment['invoiceURL']
            ]);
        } catch (\Exception $ex) {
            return ApiResponse::errorResponse(false, 'فشل في إنشاء الفاتورة: ' . $ex->getMessage());
        }
    }
    public function callback(Request $request)
    {
        try {
            $paymentId = $request->paymentId;

            $mfObj = new MyFatoorahPaymentStatus($this->mfConfig);
            $data  = $mfObj->getPaymentStatus($paymentId, 'PaymentId');

            if ($data->InvoiceStatus == 'Paid') {
                $reference = $data->CustomerReference;
                $userId = explode("_", $reference)[1] ?? null;
                $user = User::find($userId);

                if (!$user) {
                    return ApiResponse::errorResponse(false, 'المستخدم غير موجود.');
                }

                $invoiceValue = floatval(
                    preg_replace('/[^\d.]/', '', $data->InvoiceDisplayValue)
                );
                $defaultSubscription = DefaultSubscription::firstWhere('amount', $invoiceValue);

                $subscription = Subscription::create([
                    'user_id' => $user->id,
                    'default_subscription_id' => $defaultSubscription->id ?? null,
                    'date_subscribe' => now(),
                    'paid' => 'paid',
                ]);
                $user->update(['date_subscribe' => now()]);

                return view('payment.success', compact('subscription'));
            }

            return view('payment.fail');
        } catch (Exception $ex) {
            return ApiResponse::errorResponse(false, 'خطأ: ' . $ex->getMessage());
        }
    }


    // Admin
 public function index(Request $request)
    {
        $validated = $request->validate([
            'user' => 'required|in:office,marketer,bankEmployee',
        ]);

        $users = User::where('role', $validated['user'])
            ->whereHas('subscription')
            ->with('bank')
            ->get();

        return ApiResponse::sendResponse(
            true,
            'Data Retrieved Successfully',
            CustomerResource::collection($users)
        );
    }
public function bankUsers(Bank $bank)
{
    $users = User::where('bank_id', $bank->id)
        ->whereHas('subscription', function ($query) {
            $query->where('paid', 'paid')
                  ->whereDate('date_subscribe', '>=', now()->subDays(30));
        })
        ->with(['subscription' => function ($query) {
            $query->where('paid', 'paid')
                  ->whereDate('date_subscribe', '>=', now()->subDays(30));
        }])
        ->get();

    return ApiResponse::sendResponse(true, 'Data Retrieve Successfully', [
        'bank' => $bank,
        'users' => $users
    ]);
}




    // This method remove from api
//     public function subscriptionsUser(User $user)
// {
//     // جلب آخر اشتراك
//     $lastSubscription = Subscription::where('user_id', $user->id)
//         ->latest()
//         ->first();

//     // جلب العقارات
//     $realEstates = RealEstate::where('user_id', $user->id)->get();

//     // تجهيز البيانات
//     $data = [
//         'user' => $user,
//         'real_estates' => $realEstates,
//         'last_subscription' => $lastSubscription,
//     ];

//     return ApiResponse::sendResponse(true, 'Data retrieved successfully', $data);
// }


}
