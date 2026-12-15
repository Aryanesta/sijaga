<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_hero_section_and_three_main_apps(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('landing-portal-ambient', false);
        $response->assertSee('portal-background-decor--landing', false);
        $response->assertSee('RS Sehat Sejahtera');
        $response->assertSee('Layanan Kesehatan');
        $response->assertSee('Modern');
        $response->assertSee('Pendamping Setia');
        $response->assertSee('Keluarga Anda');
        $response->assertSee('Layanan medis kami');
        $response->assertSee('Perjalanan layanan terpadu');
        $response->assertSee('nomor rekam medis');
        $response->assertSee('Persiapan sebelum operasi');

        $response->assertSee('Surgicare');
        $response->assertSee('Panduan persiapan dan pemulihan operasi');
        $response->assertSee('Angsmart');
        $response->assertSee('Perawatan di bangsal tercatat rapi');
        $response->assertSee('ANSafe');
        $response->assertSee('Penilaian risiko jatuh');

        $response->assertSee('Kontak');
        $response->assertSee('(021) 555-0123');

        $response->assertSee('Masuk ke Aplikasi');

        $response->assertSee('Galeri');
        $response->assertSee('Galeri fasilitas');
        $response->assertSee('Bangsal rawat inap dengan perawat mendampingi pasien');

        $response->assertSee('Hak Cipta Dilindungi Undang-Undang');
    }

    public function test_authenticated_user_sees_dashboard_link_on_landing_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Buka Dashboard');
    }
}
