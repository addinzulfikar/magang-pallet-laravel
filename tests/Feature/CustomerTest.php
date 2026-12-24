<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\PalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_bisa_ditambah_diubah_dan_dihapus(): void
    {
        $this->get(route('customers.create'))->assertOk();
        $this->post(route('customers.store'), ['name' => 'PT Maju', 'phone' => '0812'])
            ->assertRedirect(route('customers.index'))
            ->assertSessionHas('success');

        $customer = Customer::sole();
        $this->get(route('customers.edit', $customer))->assertOk()->assertSee('PT Maju');
        $this->put(route('customers.update', $customer), ['name' => 'PT Jaya'])
            ->assertRedirect(route('customers.index'));
        $this->get(route('customers.index'))->assertOk()->assertSee('PT Jaya');

        $this->delete(route('customers.destroy', $customer))->assertSessionHas('success');
        $this->assertModelMissing($customer);
    }

    public function test_isian_customer_yang_salah_ditolak_dan_isian_lama_tetap_ada(): void
    {
        $this->from(route('customers.create'))
            ->post(route('customers.store'), ['name' => '', 'phone' => str_repeat('1', 25)])
            ->assertRedirect(route('customers.create'))
            ->assertSessionHasErrors(['name', 'phone'])
            ->assertSessionHasInput('phone', str_repeat('1', 25));

        $this->assertDatabaseEmpty('customers');
    }

    public function test_customer_yang_punya_transaksi_tidak_bisa_dihapus(): void
    {
        $customer = Customer::factory()->has(PalletTransaction::factory(), 'transactions')->create();

        $this->delete(route('customers.destroy', $customer))->assertSessionHas('error');

        $this->assertModelExists($customer);
    }

    public function test_customer_yang_tidak_ada_menghasilkan_404(): void
    {
        $this->get('/customers/99999/edit')->assertNotFound();
    }
}
