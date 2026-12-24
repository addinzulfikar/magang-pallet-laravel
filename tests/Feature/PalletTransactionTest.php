<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\PalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PalletTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_palet_kembali_tidak_boleh_melebihi_yang_dipegang(): void
    {
        $customer = $this->customerHolding(10);

        $this->post(route('transactions.store'), $this->input($customer, ['type' => 'in', 'quantity' => 11]))
            ->assertSessionHasErrors(['quantity' => 'Customer ini hanya sedang memegang 10 palet.']);

        $this->assertSame(10, $customer->palletBalance());
    }

    public function test_palet_kembali_sesuai_saldo_berhasil_dicatat(): void
    {
        $customer = $this->customerHolding(10);

        $this->post(route('transactions.store'), $this->input($customer, ['type' => 'in', 'quantity' => 10]))
            ->assertRedirect(route('transactions.index'));

        $this->assertSame(0, $customer->palletBalance());
        $this->get(route('transactions.index'))->assertOk()->assertSee($customer->name)->assertSee('Kembali');
    }

    /**
     * @param  array<string, mixed>  $wrongInput
     */
    #[DataProvider('wrongInputs')]
    public function test_isian_transaksi_yang_salah_ditolak(string $field, array $wrongInput): void
    {
        $customer = Customer::factory()->create();

        $this->post(route('transactions.store'), $this->input($customer, $wrongInput))
            ->assertSessionHasErrors($field);

        $this->assertDatabaseEmpty('pallet_transactions');
    }

    /**
     * @return array<string, array{string, array<string, mixed>}>
     */
    public static function wrongInputs(): array
    {
        return [
            'customer tidak ada' => ['customer_id', ['customer_id' => 99999]],
            'customer bukan angka' => ['customer_id', ['customer_id' => 'abc']],
            'jenis tidak dikenal' => ['type', ['type' => 'pinjam']],
            'jumlah minus' => ['quantity', ['quantity' => -5]],
            'jumlah nol' => ['quantity', ['quantity' => 0]],
            'jumlah pecahan' => ['quantity', ['quantity' => 2.5]],
            'jumlah terlalu besar' => ['quantity', ['quantity' => 9999999999]],
            'tanggal besok' => ['transaction_date', ['transaction_date' => now()->addDay()->toDateString()]],
        ];
    }

    public function test_menghapus_transaksi_keluar_tidak_boleh_membuat_saldo_minus(): void
    {
        $customer = $this->customerHolding(50);
        $out = $customer->transactions()->sole();
        $in = PalletTransaction::factory()->for($customer)->create(['type' => 'in', 'quantity' => 30]);

        $this->delete(route('transactions.destroy', $out))->assertSessionHas('error');
        $this->assertSame(20, $customer->palletBalance());

        $this->delete(route('transactions.destroy', $in))->assertSessionHas('success');
        $this->assertSame(50, $customer->palletBalance());
    }

    public function test_customer_dari_url_otomatis_terpilih_di_form(): void
    {
        $customer = Customer::factory()->create();

        $this->get(route('transactions.create', ['customer_id' => $customer->id]))
            ->assertOk()
            ->assertSeeInOrder(['value="'.$customer->id.'"', 'selected', e($customer->name)], false);
    }

    private function customerHolding(int $quantity): Customer
    {
        return Customer::factory()
            ->has(PalletTransaction::factory()->state(['quantity' => $quantity]), 'transactions')
            ->create();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function input(Customer $customer, array $overrides = []): array
    {
        return array_merge([
            'customer_id' => $customer->id,
            'type' => 'out',
            'quantity' => 1,
            'transaction_date' => now()->toDateString(),
        ], $overrides);
    }
}
