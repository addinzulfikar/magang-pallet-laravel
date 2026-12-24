<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use Tests\TestCase;

class HaloTest extends TestCase
{
    public function test_halaman_halo_menampilkan_nama_dan_jam_wib_dengan_layout(): void
    {
        $this->travelTo(Carbon::parse('2026-12-24 03:15:00', 'UTC'));

        $this->get('/halo')
            ->assertOk()
            ->assertSee('Halo, Addin')
            ->assertSee('Sekarang jam 10:15')
            ->assertSee('DMX Pallet')
            ->assertSee('pico.min.css');
    }

    public function test_html_di_dalam_nama_di_escape(): void
    {
        $this->view('halo', ['nama' => '<b>Tes</b>', 'jam' => '10:15'])
            ->assertSee('&lt;b&gt;Tes&lt;/b&gt;', false)
            ->assertDontSee('<b>Tes</b>', false);
    }
}
