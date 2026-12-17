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
            ->assertSee('Merry Christmas from Nimal Cafe')
            ->assertSee('LKR 20,000');

        $offer->refresh();
        $this->assertSame(1, $offer->view_count);
        $this->assertSame('viewed', $offer->status);
    }

    public function test_lower_packages_show_fewer_decorations(): void
    {
        Http::fake(['*' => Http::response('ok', 200, ['X-Frame-Options' => 'DENY'])]);
        $offer = $this->offer(['package' => 'sparkle', 'price' => 7500]);

        $this->get($offer->publicUrl())->assertOk()->assertDontSee('Merry Christmas from')->assertDontSee('class="sleigh"', false);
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

    public function test_sending_requires_a_package_and_a_price(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        app(ChristmasOfferService::class)->send($this->offer(['price' => 0]), ['email']);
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
