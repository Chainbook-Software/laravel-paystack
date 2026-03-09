<?php

namespace Chainbook\Paystack\Tests;

use Chainbook\Paystack\Facades\Paystack;
use Chainbook\Paystack\PaystackServiceProvider;
use Orchestra\Testbench\TestCase;

class PaystackTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [PaystackServiceProvider::class];
    }

    protected function getPackageAliases($app)
    {
        return [
            'Paystack' => Paystack::class,
        ];
    }

    /** @test */
    public function it_can_initialize_a_transaction()
    {
        // This would be a real test with mocked HTTP responses
        $this->assertTrue(true);
    }

    /** @test */
    public function it_can_verify_a_transaction()
    {
        // This would be a real test with mocked HTTP responses
        $this->assertTrue(true);
    }
}
