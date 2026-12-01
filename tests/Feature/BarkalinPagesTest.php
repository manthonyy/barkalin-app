<?php

namespace Tests\Feature;

use App\Models\ClientPartner;
use App\Models\CompanyContact;
use App\Models\Facility;
use App\Models\User;
use Database\Seeders\FacilitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BarkalinPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_returns_successful_response(): void
    {
        $this->seed();

        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('CV Barkalin Artha Prima');
        $response->assertSee('Bergerak Bersama Membangun Energi untuk');
        $response->assertSee('Tahun berdiri');
        $response->assertSee('Kegiatan utama');
        $response->assertSee('High Grade');
        $response->assertSee('Medium Grade');
        $response->assertSee('Low Grade');
        $response->assertSee('CJ CheilJedang');
        $response->assertSee('Wings Surya');
        $response->assertDontSee('data-client-carousel', false);
        $response->assertDontSee('Bisnis Kami');
    }

    public function test_home_page_shows_all_partners_in_a_carousel_without_pagination(): void
    {
        foreach (range(1, 5) as $order) {
            ClientPartner::create([
                'name' => 'Partner ' . $order,
                'logo' => 'partner-' . $order . '.png',
                'sort_order' => $order,
                'active' => true,
            ]);
        }

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Partner 5');
        $response->assertSee('data-client-carousel', false);
        $response->assertDontSee('Pagination Navigation', false);
    }

    public function test_about_page_returns_successful_response(): void
    {
        $response = $this->get(route('about'));
        $response->assertStatus(200);
        $response->assertSee('29 Maret 2011');
        $response->assertSee('Jl. Veteran 9G');
        $response->assertSee('Vision');
        $response->assertSee('Mission');
        $response->assertSee('Analisis Dampak Lingkungan');
    }

    public function test_business_page_is_removed(): void
    {
        $this->get('/business')->assertNotFound();
    }

    public function test_operations_page_displays_facilities_from_database(): void
    {
        $this->seed();

        $response = $this->get(route('operations'));
        $response->assertStatus(200);
        $response->assertSee('Mining');
        $response->assertSee('Shipment');
        $response->assertSee('Stockpile');
        $response->assertSee('<article class="operations-activity" data-reveal>', false);
        $response->assertSee('<article class="operations-activity operations-activity--reverse" data-reveal>', false);
        $this->assertFalse(Schema::hasColumn('facilities', 'reverse'));
    }

    public function test_admin_partner_list_keeps_pagination(): void
    {
        foreach (range(1, 5) as $order) {
            ClientPartner::create([
                'name' => 'Admin Partner ' . $order,
                'logo' => 'admin-partner-' . $order . '.png',
                'sort_order' => $order,
                'active' => true,
            ]);
        }

        $user = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@barkalin.com',
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Pagination Navigation', false);
        $response->assertSee('Admin Partner 4');
        $response->assertDontSee('Admin Partner 5');
    }

    public function test_admin_can_search_partners_and_keep_search_when_paginating(): void
    {
        foreach (range(1, 5) as $order) {
            ClientPartner::create([
                'name' => 'Partner ' . $order,
                'logo' => 'partner-' . $order . '.png',
                'industry' => 'Coal',
                'sort_order' => $order,
                'active' => true,
            ]);
        }

        ClientPartner::create([
            'name' => 'Coal Logistics',
            'logo' => 'coal-logistics.png',
            'industry' => 'Energy',
            'sort_order' => 6,
            'active' => true,
        ]);

        $user = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@barkalin.com',
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->actingAs($user)->get(route('admin.dashboard', [
            'partner_search' => 'Coal',
            'page' => 2,
        ]));

        $response->assertStatus(200);
        $response->assertSee('value="Coal"', false);
        $response->assertSee('Partner 5');
        $response->assertSee('Coal Logistics');
        $response->assertSee('partner_search=Coal', false);
        $response->assertDontSee('Partner 1');
    }

    public function test_contact_page_returns_successful_response(): void
    {
        $this->seed();

        $response = $this->get(route('contact'));
        $response->assertStatus(200);
        $response->assertSee('Kantor Pusat');
        $response->assertSee('Stockpile');
        $response->assertSee('coal@barkalin.com');
    }

    // ─── AUTH & ADMIN TESTS ───────────────────────────────────────────────────

    public function test_guest_is_redirected_when_accessing_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_login_successfully(): void
    {
        $user = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@barkalin.com',
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->post('/login', [
            'email'    => 'admin@barkalin.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_can_access_dashboard_when_logged_in(): void
    {
        $this->seed(FacilitySeeder::class);

        $user = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@barkalin.com',
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Barkalin Management');
        $response->assertSee('Tambah Tahap');
        $response->assertSee('Edit Tahap');
        $response->assertDontSee('name="phone_tel"', false);
    }

    public function test_admin_can_add_an_operation_stage(): void
    {
        Storage::fake('public');
        $this->seed(FacilitySeeder::class);

        $user = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@barkalin.com',
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->actingAs($user)->post(route('admin.operations.store'), [
            'title'       => 'Quality Check',
            'description' => 'Material diperiksa sebelum pengiriman.',
            'image'       => new UploadedFile(
                public_path('images/barkalin-hero.jpg'),
                'quality-check.jpg',
                'image/jpeg',
                null,
                true
            ),
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('success');

        $stage = Facility::where('title', 'Quality Check')->firstOrFail();
        $this->assertSame('04', $stage->number);
        $this->assertTrue($stage->active);
        Storage::disk('public')->assertExists($stage->image);
    }

    public function test_partner_logo_validation_under_1mb_succeeds(): void
    {
        Storage::fake('public');

        $user = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@barkalin.com',
            'password' => Hash::make('admin123'),
        ]);

        // Upload valid logo (< 1024 KB, e.g. 500 KB)
        $file = UploadedFile::fake()->image('partner_logo.png')->size(500);

        $response = $this->actingAs($user)->post(route('admin.partners.store'), [
            'name'     => 'PT Rekan Sukses',
            'industry' => 'Manufaktur',
            'logo'     => $file,
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('success');

        $partner = ClientPartner::where('name', 'PT Rekan Sukses')->first();
        $this->assertNotNull($partner);
        Storage::disk('public')->assertExists($partner->logo);
    }

    public function test_partner_logo_validation_fails_if_over_1mb(): void
    {
        Storage::fake('public');

        $user = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@barkalin.com',
            'password' => Hash::make('admin123'),
        ]);

        // Upload oversized logo (> 1024 KB, e.g. 1500 KB)
        $file = UploadedFile::fake()->image('partner_large.png')->size(1500);

        $response = $this->actingAs($user)->post(route('admin.partners.store'), [
            'name'     => 'PT Ukuran Besar',
            'industry' => 'Manufaktur',
            'logo'     => $file,
        ]);

        $response->assertSessionHasErrors('logo');
    }

    public function test_admin_can_update_contact_information(): void
    {
        $user = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@barkalin.com',
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->actingAs($user)->put(route('admin.contact.update'), [
            'office_address'    => 'Jl. Baru No. 10, Surabaya',
            'stockpile_address' => 'Jl. Baru Osowilangon No. 99',
            'phone'             => '0812-3456-7890',
            'fax'               => '031 – 999 7777',
            'email'             => 'info@barkalin.com',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('company_contacts', [
            'office_address' => 'Jl. Baru No. 10, Surabaya',
            'phone'          => '0812-3456-7890',
            'phone_tel'      => '+6281234567890',
            'email'          => 'info@barkalin.com',
        ]);

        $this->get(route('contact'))
            ->assertSee('tel:+6281234567890');
    }
}
