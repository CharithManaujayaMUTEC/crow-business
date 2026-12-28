<?php

namespace Tests\Feature;

use App\Models\SmsPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmsPackagePaymentLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_enabled_packages_expose_their_payment_links_in_the_catalog(): void
    {
        $package = SmsPackage::create([
            'name' => '500 SMS',
            'sms_count' => 500,
            'price' => 950,
            'payment_link' => 'https://payhere.lk/pay/ABC123',
            'enabled' => true,
            'sort_order' => 1,
        ]);

        $this->getJson('/api/v1/sms-packages')->assertOk()
            ->assertJsonFragment([
                'id' => $package->id,
                'payment_link' => 'https://payhere.lk/pay/ABC123',
            ]);
    }
}
