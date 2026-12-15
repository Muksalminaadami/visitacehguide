<?php

namespace Tests\Feature;

use App\Models\Destination;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestinationPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_seeded_destinations_filters_and_map_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('destinations.index'));

        $response->assertOk();
        $response->assertSee('VisitAceh Guide');
        $response->assertSee('Masjid Raya Baiturrahman');
        $response->assertSee('Pantai Iboih');
        $response->assertSee('Pulau Rubiah');
        $response->assertSee('aceh-map');
        $response->assertSee('Lihat Panduan');
    }

    public function test_multi_criteria_filters_filter_destinations_by_search_regency_category_and_facilities(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Filter by regency & category
        $sabangBahari = $this->get(route('destinations.index', [
            'regency' => 'sabang',
            'category' => 'wisata-bahari',
        ]));

        $sabangBahari->assertOk();
        $sabangBahari->assertSee('Pantai Iboih');
        $sabangBahari->assertSee('Pulau Rubiah');
        $sabangBahari->assertDontSee('Pantai Lampuuk');

        // Filter by facilities: Ada Musala + Akses Mobil (should exclude Pulau Rubiah)
        $carAndMusala = $this->get(route('destinations.index', [
            'regency' => 'sabang',
            'facilities' => ['musala', 'car_access'],
        ]));

        $carAndMusala->assertOk();
        $carAndMusala->assertSee('Pantai Iboih');
        $carAndMusala->assertDontSee(route('destinations.show', 'pulau-rubiah'));
        $carAndMusala->assertViewHas('destinations', fn ($destinations) => $destinations->pluck('slug')->all() === ['pantai-iboih']);

        // Filter by kid_friendly in Aceh Tengah (should include Danau Lut Tawar, exclude Bukit Pantan Terong)
        $kidFriendly = $this->get(route('destinations.index', [
            'regency' => 'aceh-tengah',
            'facilities' => ['kid_friendly'],
        ]));

        $kidFriendly->assertOk();
        $kidFriendly->assertSee('Danau Lut Tawar');
        $kidFriendly->assertDontSee('Bukit Pantan Terong');

        // Filter by search query
        $search = $this->get(route('destinations.index', ['q' => 'Tsunami']));
        $search->assertOk();
        $search->assertSee('Museum Tsunami Aceh');
        $search->assertDontSee('Masjid Raya Baiturrahman');

        // Wildcard characters like % in search should be escaped literally
        $wildcardSearch = $this->get(route('destinations.index', ['q' => '%']));
        $wildcardSearch->assertOk();
        $wildcardSearch->assertViewHas('destinations', fn ($destinations) => $destinations->isEmpty());
    }

    public function test_ticket_estimation_parses_varied_price_formats_accurately(): void
    {
        $plain = new Destination(['ticket_price' => '15000']);
        $dotted = new Destination(['ticket_price' => '15.000']);
        $currencyWithGroup = new Destination(['ticket_price' => 'Rp 15.000 untuk 2 orang']);
        $freeWithParking = new Destination(['ticket_price' => 'Gratis (Parkir motor Rp 2.000)']);

        $this->assertSame(15000, $plain->estimatedTicketPrice());
        $this->assertSame(15000, $dotted->estimatedTicketPrice());
        $this->assertSame(15000, $currencyWithGroup->estimatedTicketPrice());
        $this->assertSame(0, $freeWithParking->estimatedTicketPrice());
    }

    public function test_destination_detail_page_displays_field_guide_sections(): void
    {
        $this->seed(DatabaseSeeder::class);

        $destination = Destination::query()
            ->where('slug', 'pantai-iboih')
            ->firstOrFail();

        $response = $this->get(route('destinations.show', $destination));

        $response->assertOk();
        $response->assertSee('Pantai Iboih');
        $response->assertSee('Ketersediaan Fasilitas Publik');
        $response->assertSee('Kondisi &amp; Akses Jalan', false);
        $response->assertSee('Aturan Lokal &amp; Etika Syariat Setempat', false);
        $response->assertSee('Panduan Transportasi Menuju Lokasi');
        $response->assertSee($destination->road_access);
        $response->assertSee($destination->local_rules);
        $response->assertSee($destination->transport_guide);
    }

    public function test_session_bookmark_toggle_and_total_ticket_estimation_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $museum = Destination::query()->where('slug', 'museum-tsunami-aceh')->firstOrFail();
        $lampuuk = Destination::query()->where('slug', 'pantai-lampuuk')->firstOrFail();
        $masjid = Destination::query()->where('slug', 'masjid-raya-baiturrahman')->firstOrFail();

        // Toggle via regular form POST
        $this->post(route('destinations.bookmark.toggle', $museum))
            ->assertRedirect();

        // Toggle via JSON AJAX
        $jsonResponse = $this->postJson(route('destinations.bookmark.toggle', $lampuuk));
        $jsonResponse->assertOk()
            ->assertJson([
                'bookmarked' => true,
                'count' => 2,
                'total_estimated_ticket' => 15000,
                'formatted_total_estimated_ticket' => 'Rp 15.000',
            ]);

        // Add a free destination (Rp 0)
        $this->postJson(route('destinations.bookmark.toggle', $masjid))
            ->assertOk()
            ->assertJson([
                'bookmarked' => true,
                'count' => 3,
                'total_estimated_ticket' => 15000,
            ]);

        // Check bookmarks page shows all 3 and total Rp 15.000
        $bookmarksPage = $this->get(route('destinations.bookmarks'));
        $bookmarksPage->assertOk();
        $bookmarksPage->assertSee('Daftar Kunjungan Saya');
        $bookmarksPage->assertSee('Museum Tsunami Aceh');
        $bookmarksPage->assertSee('Pantai Lampuuk');
        $bookmarksPage->assertSee('Masjid Raya Baiturrahman');
        $bookmarksPage->assertSee('Rp 15.000');

        // Toggle Museum off -> total becomes Rp 10.000
        $this->postJson(route('destinations.bookmark.toggle', $museum))
            ->assertOk()
            ->assertJson([
                'bookmarked' => false,
                'count' => 2,
                'total_estimated_ticket' => 10000,
                'formatted_total_estimated_ticket' => 'Rp 10.000',
            ]);

        // Clear all bookmarks via JSON (used by header modal)
        $this->deleteJson(route('destinations.bookmarks.clear'))
            ->assertOk()
            ->assertJson([
                'count' => 0,
                'total_estimated_ticket' => 0,
                'formatted_total_estimated_ticket' => 'Rp 0',
                'items' => [],
            ]);

        $this->get(route('destinations.bookmarks'))
            ->assertOk()
            ->assertSee('Daftar Kunjungan Anda masih kosong')
            ->assertSee('Rp 0');
    }
}
