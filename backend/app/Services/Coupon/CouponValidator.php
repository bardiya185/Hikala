<?php

namespace App\Services\Coupon;

use App\Models\Coupon;
use App\Models\User;

class CouponValidator
{
    /**
     * Validate coupon (basic checks)
     */
    public function validate(Coupon $coupon, int $quantity = 1): bool
    {
        if (!$coupon->is_active) {
            throw new \Exception('کوپن فعال نیست');
        }
        if (!$coupon->discount) {
            throw new \Exception('کوپن تخفیف فعالی ندارد');
        }
        if (!$coupon->discount->is_active) {
            throw new \Exception('تخفیف فعال نیست');
        }
        if ($coupon->discount->starts_at && now()->lt($coupon->discount->starts_at)) {
            throw new \Exception('کوپن هنوز فعال نشده است');
        }
        if ($coupon->discount->ends_at && now()->gt($coupon->discount->ends_at)) {
            throw new \Exception('کوپن منقضی شده است');
        }
        if ($coupon->usage_limit && ($coupon->used_count + $quantity) > $coupon->usage_limit) {
            throw new \Exception('سقف استفاده از کوپن پر شده است');
        }

        return true;
    }

    /**
     * Validate for specific user
     */
    public function validateForUser(Coupon $coupon, ?User $user, int $quantity = 1): bool
    {
        if (!$user) return true;
        $userUsageCount = $coupon->usages()
            ->where('user_id', $user->id)
            ->sum('quantity');
        if ($userUsageCount >= 1) {
            throw new \Exception('قبلاً از این کوپن استفاده کرده‌اید');
        }

        return true;
    }
}