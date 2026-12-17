<?php

namespace Tests\Feature;

use App\Filament\Resources\ChristmasOfferResource\Pages\CreateChristmasOffer;
use App\Filament\Resources\ChristmasOfferResource\Pages\ListChristmasOffers;
use App\Mail\ChristmasOfferMail;
use App\Models\ChristmasOffer;
use App\Models\Customer;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ChristmasAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Gate::before(fn () => true);
        $this->actingAs(User::factory()->create());
        Filament::setCurrentPanel('admin');
    }

    public function test_choosing_a_package_fills_the_price_and_an_offer_can_be_created(): void
    {
        $customer = Customer::create(['name' => 'Nimal', 'email' => 'n@example.lk', 'phone' => '0771234567']);

        Livewire::test(CreateChristmasOffer::class)
            ->fillForm(['customer_id' => $customer->id, 'website_url' => 'https://nimal.lk', 'package' => 'festive'])
            ->assertFormSet(['price' => 12500])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('christmas_offers', ['package' => 'festive', 'status' => 'draft']);
    }

    public function test_admin_can_send_an_offer_by_email_from_the_table(): void
    {
        Mail::fake();
        $customer = Customer::create(['name' => 'Nimal', 'email' => 'n@example.lk', 'phone' => '0771234567']);
        $offer = ChristmasOffer::create(['customer_id' => $customer->id, 'website_url' => 'https://nimal.lk', 'package' => 'magic', 'price' => 20000]);

        Livewire::test(ListChristmasOffers::class)
            ->assertCanSeeTableRecords([$offer])
            ->callAction(TestAction::make('send')->table($offer), ['channels' => ['email']]);

        Mail::assertSent(ChristmasOfferMail::class);
    }
}
