<?php

namespace UserDiscounts\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use UserDiscounts\DiscountServiceProvider;

// use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app)
    {
        return [
            DiscountServiceProvider::class,
        ];
    }
}
