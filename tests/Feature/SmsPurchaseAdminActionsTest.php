<?php

namespace Tests\Feature;

use App\Filament\Resources\SmsPackagePurchaseResource\Pages\ListSmsPackagePurchases;
use App\Models\SmsPackagePurchase;
use App\Models\SmsPackage;
use App\Models\SmsApiClient;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class SmsPurchaseAdminActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_activate_a_package_manually_and_client_can_fetch_it(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo(Permission::findOrCreate('Create:SmsPackage', 'web'));
        $admin->givePermissionTo(Permission::findOrCreate('ViewAny:SmsPackage', 'web'));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $client = SmsApiClient::create(['name' => 'ChuttakPay', 'api_token' => 'api-secret', 'purchase_token' => 'purchase-secret', 'sender_id' => 'TEST', 'enabled' => true]);
        $package = SmsPackage::create(['name' => '100 SMS', 'sms_count' => 100, 'price' => 500, 'validity_days' => 30, 'enabled' => true]);

        Livewire::actingAs($admin)->test(ListSmsPackagePurchases::class)
            ->callTableAction('activateManualPurchase', data: [
                'sms_api_client_id' => $client->id, 'package_id' => $package->id, 'payment_id' => 'MANUAL-PAY-1',
            ])->assertNotified('SMS package activated');

        $this->assertDatabaseHas('sms_package_purchases', ['sms_api_client_id' => $client->id, 'payment_method' => 'manual', 'payment_status' => 'paid', 'payment_id' => 'MANUAL-PAY-1', 'validity_days' => 30]);
        $this->withToken('purchase-secret')->withHeader('X-Sms-Client-Token', 'api-secret')
            ->getJson('/api/v1/sms-package-purchases/manual')->assertOk()
            ->assertJsonPath('data.0.payment_id', 'MANUAL-PAY-1')
            ->assertJsonPath('data.0.validity_days', 30);
    }

    public function test_staff_can_cancel_and_bulk_delete_cancelled_requests_but_paid_records_remain(): void
    {
        $admin = User::factory()->create();
        foreach (['ViewAny:SmsPackage', 'Update:SmsPackage', 'DeleteAny:SmsPackage'] as $permission) {
            $admin->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        }
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $pending = $this->purchase('PENDING-1', 'pending');
        $paid = $this->purchase('PAID-1', 'paid');

        Livewire::actingAs($admin)->test(ListSmsPackagePurchases::class)
            ->callTableAction('cancelPayment', $pending)
            ->assertNotified('Purchase request cancelled');
        $this->assertSame('cancelled', $pending->fresh()->payment_status);

        Livewire::actingAs($admin)->test(ListSmsPackagePurchases::class)
            ->callTableBulkAction('deleteCancelled', [$pending, $paid]);
        $this->assertSoftDeleted($pending);
        $this->assertNotNull($paid->fresh());
    }

    private function purchase(string $orderId, string $status): SmsPackagePurchase
    {
        return SmsPackagePurchase::create([
            'order_id' => $orderId, 'package_id' => 1, 'package_name' => '100 SMS',
            'sms_count' => 100, 'amount' => 500, 'currency' => 'LKR',
            'payment_method' => 'payhere-link', 'payment_status' => $status,
            'payment_id' => $status === 'paid' ? 'PAY-1' : null,
            'purchased_at' => $status === 'paid' ? now() : null,
            'buyer' => ['first_name' => 'Buyer', 'email' => 'buyer@example.com'],
        ]);
    }
}
