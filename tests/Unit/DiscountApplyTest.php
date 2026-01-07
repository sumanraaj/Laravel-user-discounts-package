<?php

namespace UserDiscounts\Tests\Unit;

use UserDiscounts\Tests\TestCase;
use UserDiscounts\Models\Discount;
use UserDiscounts\Services\DiscountService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use UserDiscounts\Models\UserDiscount;

class DiscountApplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_discount_usage_cap_enforced()
    {
        $discount = Discount::create([
            'name' => '10% OFF',
            'type' => 'percentage',
            'value' => 10,
        ]);

        $ud = UserDiscount::create([
            'user_id' => 1,
            'discount_id' => $discount->id,
            'usage_limit' => 1,
            'usage_count' => 0,
        ]);

        $service = new DiscountService();

        $service->apply(1, 100);
        $result = $service->apply(1, 100);

        $this->assertEquals(100, $result);
    }
}
