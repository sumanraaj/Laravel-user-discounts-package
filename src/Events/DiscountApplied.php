<?php

namespace UserDiscounts\Events;
use UserDiscounts\Models\Discount;
class DiscountApplied
{
    public function __construct(public int $userId, public Discount $discount, public float $amount) {
        
    }
}
