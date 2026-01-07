<?php
namespace UserDiscounts\Events;

class DiscountRevoked
{
    public function __construct(public int $userId, public int $discountId) {
        
    }
}