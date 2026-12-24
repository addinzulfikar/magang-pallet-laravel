<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\PalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PalletBalanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $maju = Customer::factory()->create(['name' => 'PT Maju Jaya']);
        $sinar = Customer::factory()->create(['name' => 'CV Sinar Logistik']);
        Customer::factory()->create(['name' => 'UD Berkah Abadi']);

        PalletTransaction::factory()->for($maju)->create(['type' => 'out', 'quantity' => 100, 'notes' => 'milik maju']);
        PalletTransaction::factory()->for($maju)->create(['type' => 'in', 'quantity' => 40]);
        PalletTransaction::factory()->for($sinar)->create(['type' => 'out', 'quantity' => 70, 'notes' => 'milik sinar']);
    }

    public function test_daftar_customer_menampilkan_saldo_termasuk_yang_nol(): void
    {
        $this->get(route('customers.index'))->assertOk()->assertSeeInOrder([
            'CV Sinar Logistik', '<td>70</td>', '<td>0</td>', '<strong>70</strong>',
            'PT Maju Jaya', '<td>100</td>', '<td>40</td>', '<strong>60</strong>',
            'UD Berkah Abadi', '<td>0</td>', '<td>0</td>', '<strong>0</strong>',
        ], false);
    }

    public function test_daftar_customer_hanya_memakai_satu_query(): void
    {
        $this->expectsDatabaseQueryCount(1);

        $this->get(route('customers.index'))->assertOk();
    }

    public function test_detail_customer_hanya_menampilkan_riwayat_miliknya(): void
    {
        $this->get(route('customers.show', Customer::firstWhere('name', 'PT Maju Jaya')))
            ->assertOk()
            ->assertSee('Sedang memegang: 60 palet')
            ->assertSee('milik maju')
            ->assertDontSee('milik sinar');
    }

    public function test_dashboard_menampilkan_total_palet(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHasAll(['customerCount' => 3, 'totalOut' => 170, 'totalIn' => 40, 'outstanding' => 130]);
    }
}
