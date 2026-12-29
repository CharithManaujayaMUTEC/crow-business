<?php

namespace Tests\Feature;

use App\Filament\Resources\InvoiceResource\Pages\CreateInvoice;
use App\Filament\Resources\InvoiceResource\Pages\EditInvoice;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\User;
use App\Services\PdfDocumentService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

class InvoicePaymentSyncTest extends TestCase
{
    use RefreshDatabase;

    private Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();
        Gate::before(fn () => true);
        $this->actingAs(User::factory()->create());
        Filament::setCurrentPanel('admin');
        $this->customer = Customer::create(['name' => 'Nimal', 'email' => 'n@example.lk', 'phone' => '0771234567']);

        $pdf = Mockery::mock(PdfDocumentService::class)->shouldIgnoreMissing();
        $this->app->instance(PdfDocumentService::class, $pdf);
    }

    private function create(array $extra): Invoice
    {
        Livewire::test(CreateInvoice::class)
            ->set('data.customer_id', $this->customer->id)
            ->set('data.status', $extra['status'])
            ->set('data.issued_at', now()->toDateString())
            ->set('data.items', [
                ['item_type' => 'custom', 'description' => 'A', 'quantity' => 2, 'unit_price' => 1000, 'tax_rate' => 0],
                ['item_type' => 'custom', 'description' => 'B', 'quantity' => 1, 'unit_price' => 500, 'tax_rate' => 0],
            ])
            ->set('data.total', 2500)
            ->set('data.skip_sms', true)
            ->set('data.amount_paid', $extra['amount_paid'] ?? null)
            ->call('create')
            ->assertHasNoFormErrors();

        return Invoice::query()->latest('id')->firstOrFail();
    }

    public function test_invoice_created_as_paid_records_a_full_payment(): void
    {
        $invoice = $this->create(['status' => 'paid']);

        $this->assertSame(1, $invoice->payments()->count());
        $this->assertEquals(2500, $invoice->payments()->sum('amount'));
        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertEquals(0, $invoice->fresh()->balance);
    }

    public function test_invoice_created_as_partially_paid_records_that_amount(): void
    {
        $invoice = $this->create(['status' => 'partially_paid', 'amount_paid' => 1000]);

        $this->assertEquals(1000, $invoice->payments()->sum('amount'));
        $this->assertSame('partially_paid', $invoice->fresh()->status);
        $this->assertEquals(1500, $invoice->fresh()->balance);
    }

    public function test_issued_invoice_records_no_payment(): void
    {
        $invoice = $this->create(['status' => 'issued']);

        $this->assertSame(0, $invoice->payments()->count());
        $this->assertEquals(2500, $invoice->fresh()->balance);
    }

    public function test_removing_an_item_updates_totals_and_balance(): void
    {
        $invoice = $this->create(['status' => 'partially_paid', 'amount_paid' => 1000]);

        $page = Livewire::test(EditInvoice::class, ['record' => $invoice->getKey()]);
        $items = collect($page->get('data.items'));
        // keep only the first item (A = 2 x 1000)
        $kept = $items->filter(fn ($i, $k) => ($i['description'] ?? '') === 'A')->all();
        $page->set('data.items', $kept)->call('save')->assertHasNoFormErrors();

        $invoice->refresh();
        $this->assertSame(1, $invoice->items()->count());
        $this->assertEquals(2000, $invoice->subtotal);
        $this->assertEquals(2000, $invoice->total);
        $this->assertEquals(1000, $invoice->balance);
        $page->assertSet('data.total', 2000);
    }
}
