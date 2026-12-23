<?php

namespace Tests\Feature;

use App\Mail\ChristmasOfferMail;
use App\Models\ChristmasOffer;
use App\Models\Customer;
use App\Services\ChristmasOfferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ChristmasOfferTest extends TestCase
{
    use RefreshDatabase;

    private function offer(array $overrides = []): ChristmasOffer
    {
        $customer = Customer::create(['name' => 'Nimal', 'company_name' => 'Nimal Cafe', 'email' => 'nimal@example.lk', 'phone' => '0771234567']);

        return ChristmasOffer::create(array_merge([
            'customer_id' => $customer->id,
            'website_url' => 'https://nimalcafe.lk',
            'package' => 'magic',
            'price' => 20000,
        ], $overrides));
    }

    public function test_the_public_demo_page_opens_without_login_and_counts_the_view(): void
    {
        Http::fake(['*' => Http::response('ok', 200, ['X-Frame-Options' => 'DENY'])]);
        $offer = $this->offer();

        $this->get($offer->publicUrl())
            ->assertOk()
            ->assertSee('from Nimal Cafe')
            ->assertSee('20,000');

        $offer->refresh();
        $this->assertSame(1, $offer->view_count);
        $this->assertSame('viewed', $offer->status);
    }

    public function test_lower_packages_show_fewer_decorations(): void
    {
        Http::fake(['*' => Http::response('ok', 200, ['X-Frame-Options' => 'DENY'])]);
        $offer = $this->offer(['package' => 'sparkle', 'price' => 7500]);

        $this->get($offer->publicUrl())->assertOk()->assertSee('id="xmas" aria-hidden="true" data-level="1"', false);
    }

    public function test_customer_can_choose_a_package_and_order_it(): void
    {
        $offer = $this->offer(['package' => 'festive', 'price' => 11000]);

        $this->postJson(route('christmas.order', $offer->token), ['package' => 'magic', 'phone' => '0771234567'])
            ->assertOk()
            ->assertJsonPath('order.package', 'Magic')
            ->assertJsonPath('order.amount', '20,000.00');

        $offer->refresh();
        $this->assertSame('accepted', $offer->status);
        $this->assertSame('magic', $offer->ordered_package);
        $this->assertSame('20000.00', $offer->invoice->total);
        $this->assertSame('issued', $offer->invoice->status);

        // a second submit must not create a second invoice
        $this->postJson(route('christmas.order', $offer->token), ['package' => 'sparkle', 'phone' => '0771234567'])->assertOk();
        $this->assertSame(1, \App\Models\Invoice::count());
    }

    public function test_the_offered_package_keeps_its_negotiated_price(): void
    {
        $offer = $this->offer(['package' => 'festive', 'price' => 11000]);

        $this->postJson(route('christmas.order', $offer->token), ['package' => 'festive', 'phone' => '0771234567'])->assertOk();

        $this->assertSame('11000.00', $offer->fresh()->invoice->total);
    }

    public function test_an_order_needs_a_phone_number(): void
    {
        $offer = $this->offer();

        $this->postJson(route('christmas.order', $offer->token), ['package' => 'magic'])->assertStatus(422);
    }

    public function test_customer_can_accept(): void
    {
        $offer = $this->offer();

        $this->postJson(route('christmas.respond', $offer->token), ['choice' => 'accept'])->assertOk()->assertJson(['status' => 'accepted']);
        $this->assertSame('accepted', $offer->fresh()->status);
    }

    public function test_unknown_tokens_are_404(): void
    {
        $this->get('/christmas/does-not-exist')->assertNotFound();
    }

    public function test_offer_without_package_lets_the_customer_choose_and_order(): void
    {
        $offer = $this->offer(['package' => null, 'price' => null]);

        $this->get(route('christmas.demo', $offer->token))->assertOk()->assertSee('Choose your package');

        $this->postJson(route('christmas.order', $offer->token), ['package' => 'magic', 'phone' => '0771234567'])
            ->assertOk();
        $this->assertSame('magic', $offer->fresh()->ordered_package);
        $this->assertNotNull($offer->fresh()->invoice_id);
    }

    public function test_email_is_sent_and_recorded(): void
    {
        Mail::fake();
        $offer = $this->offer();

        $results = app(ChristmasOfferService::class)->send($offer, ['email']);

        Mail::assertSent(ChristmasOfferMail::class, fn ($mail) => $mail->hasTo('nimal@example.lk'));
        $this->assertNotNull($offer->fresh()->email_sent_at);
        $this->assertSame('sent', $offer->fresh()->status);
        $this->assertStringContainsString('Email sent', $results['email']);
    }
}
