<?php

namespace UserDiscounts\Services;

use UserDiscounts\Models\DiscountAudit;
use UserDiscounts\Models\UserDiscount;
use Illuminate\Support\Facades\DB;
use UserDiscounts\Events\DiscountApplied;
use UserDiscounts\Events\DiscountAssigned;
use UserDiscounts\Events\DiscountRevoked;

class DiscountService
{
    public function assign($userId, $discountId)
    {
        $userDiscount = UserDiscount::firstOrCreate([
            'user_id' => $userId,
            'discount_id' => $discountId
        ]);

        event(new DiscountAssigned($userDiscount));
        return $userDiscount;
    }

    public function revoke($userId, $discountId)
    {
        UserDiscount::where(compact('userId', 'discountId'))->delete();
        event(new DiscountRevoked($userId, $discountId));
    }

    public function eligibleFor($userId)
    {
        return UserDiscount::with('discount')
            ->where('user_id', $userId)
            ->get()
            ->filter(fn ($ud) =>
                $ud->discount->isValid() &&
                (!$ud->usage_limit || $ud->usage_count < $ud->usage_limit)
            );
    }

    public function apply($userId, $amount)
    {
        return DB::transaction(function () use ($userId, $amount) {

            $discounts = $this->eligibleFor($userId);

            $totalDiscount = 0;

            foreach ($discounts as $userDiscount) {
                $discount = $userDiscount->discount;

                $value = $discount->type === 'percentage'
                    ? ($amount * $discount->value / 100)
                    : $discount->value;

                $totalDiscount += $value;

                $userDiscount->increment('usage_count');

                DiscountAudit::create([
                    'user_id' => $userId,
                    'discount_id' => $discount->id,
                    'amount' => $value,
                ]);

                event(new DiscountApplied($userId, $discount, $value));
            }

            $cap = config('discounts.max_percentage_cap');
            $totalDiscount = min($totalDiscount, $amount * $cap / 100);

            return round($amount - $totalDiscount, config('discounts.rounding'));
        });
    }
}


