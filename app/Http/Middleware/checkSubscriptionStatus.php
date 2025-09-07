<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscriptionStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // الأدوار التي تخضع للاشتراك
        $subscribedRoles = ['marketer', 'office', 'bankEmployee'];

        // إذا كان الدور غير خاضع للاشتراك، كمل عادي
        if (!in_array($user->role, $subscribedRoles)) {
            return $next($request);
        }

        // إذا لم يكن لديه تاريخ اشتراك
        if (!$user->date_subscribe) {
            return $this->denyResponse($user->role);
        }

        $daysPassed = now()->diffInDays($user->date_subscribe);

        if ($daysPassed >= 30) {
            return $this->denyResponse($user->role);
        }

        return $next($request);
    }

    protected function denyResponse(string $role): Response
    {
        if ($role === 'bankEmployee') {
            return response()->json([
                'status' => false,
                'message' => 'انتهى اشتراكك. لا يمكنك طلب السلفة حتى تجدد الاشتراك.',
            ], 403);
        }

        // marketer و office
        return response()->json([
            'status' => false,
            'message' => 'انتهى اشتراكك. لا يمكنك إضافة عقار حتى تجدد الاشتراك.',
        ], 403);
    }
}