<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Regency;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use Tests\TestCase;

class DestinationDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_tourism_tables_have_expected_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('regencies', [
            'id',
            'name',
            'slug',
            'description',
            'created_at',
            'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('categories', [
            'id',
            'name',
            'slug',
            'icon',
            'description',
            'created_at',
            'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('destinations', [
            'id',
            'regency_id',
            'category_id',
            'name',
            'slug',
            'description',
            'address',
            'ticket_price',
            'opening_hours',
            'road_access',
            'facilities',
            'local_rules',
            'transport_guide',
            'latitude',
            'longitude',
            'image',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_database_seeder_populates_realistic_aceh_data_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('regencies', 4);
        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('destinations', 8);

        foreach ([
            'masjid-raya-baiturrahman',
            'museum-tsunami-aceh',
            'pantai-iboih',
            'danau-lut-tawar',
            'pantai-lampuuk',
        ] as $slug) {
            $this->assertDatabaseHas('destinations', ['slug' => $slug]);
        }
    }

    public function test_eloquent_relationships_and_casts_work_correctly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $masjid = Destination::query()
            ->with(['regency', 'category'])
            ->where('slug', 'masjid-raya-baiturrahman')
            ->firstOrFail();

        $this->assertInstanceOf(Regency::class, $masjid->regency);
        $this->assertInstanceOf(Category::class, $masjid->category);
        $this->assertSame('Kota Banda Aceh', $masjid->regency->name);
        $this->assertSame('Wisata Religi', $masjid->category->name);

        $this->assertIsArray($masjid->facilities);
        $this->assertTrue($masjid->hasFacility('musala'));
        $this->assertTrue($masjid->hasFacility('toilet'));
        $this->assertTrue($masjid->hasFacility('parking'));
        $this->assertTrue($masjid->hasFacility('car_access'));
        $this->assertTrue($masjid->hasFacility('kid_friendly'));
        $this->assertFalse($masjid->hasFacility('nonexistent'));
        $this->assertSame(0, $masjid->estimatedTicketPrice());
        $this->assertSame('Gratis', $masjid->formattedEstimatedTicket());
        $this->assertIsFloat($masjid->latitude);
        $this->assertIsFloat($masjid->longitude);
        $this->assertSame('slug', $masjid->getRouteKeyName());

        $bandaAceh = Regency::query()->where('slug', 'banda-aceh')->firstOrFail();
        $this->assertCount(2, $bandaAceh->destinations);

        $bahari = Category::query()->where('slug', 'wisata-bahari')->firstOrFail();
        $this->assertCount(3, $bahari->destinations);
    }

    public function test_with_facility_scope_filters_destinations_and_guards_keys(): void
    {
        $this->seed(DatabaseSeeder::class);

        $kidFriendlyDestinations = Destination::query()
            ->withFacility('kid_friendly')
            ->pluck('slug')
            ->all();

        $this->assertContains('pantai-lampuuk', $kidFriendlyDestinations);
        $this->assertNotContains('bukit-pantan-terong', $kidFriendlyDestinations);
        $this->assertCount(7, $kidFriendlyDestinations);

        $carAccessibleDestinations = Destination::query()
            ->withFacility('car_access')
            ->pluck('slug')
            ->all();

        $this->assertContains('pantai-iboih', $carAccessibleDestinations);
        $this->assertNotContains('pulau-rubiah', $carAccessibleDestinations);
        $this->assertCount(7, $carAccessibleDestinations);

        $this->expectException(InvalidArgumentException::class);

        Destination::query()->withFacility('invalid_key')->get();
    }

    public function test_factories_create_valid_records(): void
    {
        $destination = Destination::factory()->create();

        $this->assertDatabaseHas('destinations', ['id' => $destination->id]);
        $this->assertNotNull($destination->regency);
        $this->assertNotNull($destination->category);
    }
}
