<?php
namespace UserDiscounts\Events;

use UserDiscounts\Models\UserDiscount;

class DiscountAssigned
{
    public function __construct(public UserDiscount $userDiscount) {
        
    }
}

