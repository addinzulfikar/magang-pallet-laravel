<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\PalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_dan_transaksi_saling_terhubung(): void
    {
        $customer = Customer::factory()->create(['name' => 'PT Maju Jaya']);
        $transaction = PalletTransaction::factory()->for($customer)->create(['transaction_date' => '2026-12-01']);

        $this->assertTrue($customer->transactions->first()->is($transaction));
        $this->assertSame('PT Maju Jaya', $transaction->customer->name);
        $this->assertSame('01 Dec 2026', $transaction->transaction_date->format('d M Y'));
    }

    public function test_kolom_di_luar_fillable_diabaikan(): void
    {
        $customer = Customer::create(['name' => 'Penyusup', 'created_at' => '2000-01-01']);

        $this->assertNotSame(2000, $customer->created_at->year);
    }
}
