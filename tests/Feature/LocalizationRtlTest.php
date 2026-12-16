<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationRtlTest extends TestCase
{
    use RefreshDatabase;

    public function test_locale_switches_to_arabic_and_sets_rtl_direction(): void
    {
        $response = $this->from('/')->get(route('locale.switch', 'ar'));

        $response->assertRedirect('/');
        $response->assertSessionHas('locale', 'ar');

        $home = $this->withSession(['locale' => 'ar'])->get('/');
        $home->assertStatus(200);
        $home->assertSee('dir="rtl"', false);
        $home->assertSee('الحرفي المناسب');
    }

    public function test_locale_switches_back_to_french_and_sets_ltr_direction(): void
    {
        $response = $this->withSession(['locale' => 'ar'])
            ->from('/')
            ->get(route('locale.switch', 'fr'));

        $response->assertRedirect('/');
        $response->assertSessionHas('locale', 'fr');

        $home = $this->withSession(['locale' => 'fr'])->get('/');
        $home->assertStatus(200);
        $home->assertSee('dir="ltr"', false);
        $home->assertSee('Le bon artisan.');
    }
}