<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Regency;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDestinationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_non_admin_are_blocked_from_admin_panel(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.destinations.index'))
            ->assertRedirect(route('admin.login'));

        $regularUser = User::factory()->create(['is_admin' => false]);

        $this->actingAs($regularUser)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($regularUser)
            ->get(route('admin.destinations.index'))
            ->assertForbidden();
    }

    public function test_admin_can_login_view_dashboard_summary_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $regularUser = User::query()->where('email', 'test@example.com')->firstOrFail();
        $this->post(route('admin.login.store'), [
            'email' => $regularUser->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $response = $this->post(route('admin.login.store'), [
            'email' => 'admin@visitaceh.id',
            'password' => 'admin12345',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        $dashboard = $this->get(route('admin.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('Dashboard Admin');
        $dashboard->assertSee('Total Destinasi');
        $dashboard->assertSee('Kabupaten / Kota');
        $dashboard->assertSee('Kategori Wisata');

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_can_create_update_and_delete_destination_with_image_and_facilities(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@visitaceh.id')->firstOrFail();
        $regency = Regency::query()->where('slug', 'aceh-besar')->firstOrFail();
        $category = Category::query()->where('slug', 'wisata-bahari')->firstOrFail();

        $this->actingAs($admin);

        // Create destination with image and facility checkboxes
        $image = UploadedFile::fake()->image('pantai-lhoknga.jpg', 800, 600);

        $createResponse = $this->post(route('admin.destinations.store'), [
            'regency_id' => $regency->id,
            'category_id' => $category->id,
            'name' => 'Pantai Lhoknga',
            'slug' => '',
            'description' => 'Pantai selancar dan matahari terbenam populer di Aceh Besar.',
            'address' => 'Kec. Lhoknga, Kab. Aceh Besar, Aceh',
            'ticket_price' => 'Rp 5.000/orang',
            'opening_hours' => '07.00 - 18.30 WIB',
            'road_access' => 'Jalan nasional beraspal mulus, bisa dilalui mobil dan bus.',
            'facilities' => ['musala', 'parking', 'car_access'],
            'facilities_notes' => 'Parkir luas dan musala di tepi pantai.',
            'local_rules' => 'Berpakaian sopan sesuai Syariat Islam dan tinggalkan pantai sebelum Maghrib.',
            'transport_guide' => 'Sekitar 25 menit dari Kota Banda Aceh lewat Jl. Banda Aceh–Meulaboh.',
            'latitude' => 5.4685000,
            'longitude' => 95.2432000,
            'image' => $image,
        ]);

        $createResponse->assertRedirect(route('admin.destinations.index'));

        $created = Destination::query()->where('slug', 'pantai-lhoknga')->firstOrFail();
        $this->assertNotNull($created->image);
        Storage::disk('public')->assertExists($created->image);

        $this->assertTrue($created->hasFacility('musala'));
        $this->assertFalse($created->hasFacility('toilet'));
        $this->assertTrue($created->hasFacility('parking'));
        $this->assertTrue($created->hasFacility('car_access'));
        $this->assertFalse($created->hasFacility('kid_friendly'));
        $this->assertSame('Parkir luas dan musala di tepi pantai.', $created->facilities['notes']);

        $oldImagePath = $created->image;

        // Update destination with replacement image & updated facilities
        $replacementImage = UploadedFile::fake()->image('pantai-lhoknga-baru.webp', 800, 600);

        $updateResponse = $this->put(route('admin.destinations.update', $created), [
            'regency_id' => $regency->id,
            'category_id' => $category->id,
            'name' => 'Pantai Lhoknga Indah',
            'slug' => 'pantai-lhoknga',
            'description' => 'Pantai selancar dan matahari terbenam populer di Aceh Besar.',
            'address' => 'Kec. Lhoknga, Kab. Aceh Besar, Aceh',
            'ticket_price' => 'Rp 10.000/orang',
            'opening_hours' => '07.00 - 18.30 WIB',
            'road_access' => 'Jalan nasional beraspal mulus.',
            'facilities' => ['musala', 'toilet', 'kid_friendly'],
            'facilities_notes' => 'Toilet dan musala telah direnovasi.',
            'local_rules' => 'Wajib berpakaian sopan.',
            'transport_guide' => '25 menit dari pusat Banda Aceh.',
            'latitude' => 5.4685000,
            'longitude' => 95.2432000,
            'image' => $replacementImage,
        ]);

        $updateResponse->assertRedirect(route('admin.destinations.index'));

        $created->refresh();
        $this->assertSame('Pantai Lhoknga Indah', $created->name);
        $this->assertTrue($created->hasFacility('toilet'));
        $this->assertTrue($created->hasFacility('kid_friendly'));
        $this->assertFalse($created->hasFacility('car_access'));
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists((string) $created->image);

        $newImagePath = (string) $created->image;

        // Delete destination & confirm image cleanup
        $this->delete(route('admin.destinations.destroy', $created))
            ->assertRedirect(route('admin.destinations.index'));

        $this->assertDatabaseMissing('destinations', ['id' => $created->id]);
        Storage::disk('public')->assertMissing($newImagePath);
    }

    public function test_admin_destination_form_validates_required_fields_and_image_type(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'admin@visitaceh.id')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.destinations.store'), [
                'name' => '',
                'facilities' => ['invalid_facility'],
                'latitude' => 5.5536,
                'image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors([
                'regency_id',
                'category_id',
                'name',
                'description',
                'address',
                'ticket_price',
                'opening_hours',
                'road_access',
                'facilities.0',
                'local_rules',
                'transport_guide',
                'longitude',
                'image',
            ]);
    }
}
