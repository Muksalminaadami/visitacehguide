<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Regency;
use Illuminate\Database\Seeder;
use RuntimeException;

class DestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regencies = Regency::query()->pluck('id', 'slug');
        $categories = Category::query()->pluck('id', 'slug');

        $destinations = [
            [
                'regency_slug' => 'banda-aceh',
                'category_slug' => 'wisata-religi',
                'name' => 'Masjid Raya Baiturrahman',
                'slug' => 'masjid-raya-baiturrahman',
                'description' => 'Ikon utama Kota Banda Aceh peninggalan Kesultanan Aceh yang menjadi pusat ibadah, wisata religi, dan simbol keteguhan masyarakat Aceh pascatsunami 2004.',
                'address' => 'Jl. Moh. Jam No. 1, Kampung Baru, Kec. Baiturrahman, Kota Banda Aceh, Aceh 23242',
                'ticket_price' => 'Gratis (Parkir basement motor Rp 2.000, mobil Rp 5.000)',
                'opening_hours' => '04.30 - 22.00 WIB (Kunjungan wisata di luar waktu salat berjemaah)',
                'road_access' => 'Jalan protokol pusat kota beraspal mulus dan lebar. Dapat diakses bus pariwisata besar, mobil pribadi, dan sepeda motor melalui gerbang parkir basement resmi.',
                'facilities' => [
                    'musala' => true,
                    'toilet' => true,
                    'parking' => true,
                    'car_access' => true,
                    'kid_friendly' => true,
                    'notes' => 'Area salat sangat luas, tempat wudhu dan toilet terpisah pria/wanita, parkir basement teduh, eskalator/lift ramah difabel, serta pos peminjaman jubah/mukena.',
                ],
                'local_rules' => 'Wajib menutup aurat dan berpakaian sopan sesuai Syariat Islam (wanita mengenakan hijab dan pakaian longgar; pria mengenakan celana panjang sopan). Lepas alas kaki di batas suci marmer, jaga ketenangan saat waktu salat, dan dilarang makan atau minum di ruang ibadah utama.',
                'transport_guide' => 'Dari Bandara Sultan Iskandar Muda (~25-30 menit) tersedia taksi bandara, ojek online, dan bus Trans Koetaradja koridor Bandara–Pusat Kota yang berhenti tepat di Halte Masjid Raya. Dari Pelabuhan Ulee Lheue (~15 menit) dapat menggunakan Trans Koetaradja atau becak mesin.',
                'latitude' => 5.5536310,
                'longitude' => 95.3171926,
                'image' => 'destinations/masjid-raya-baiturrahman.jpg',
            ],
            [
                'regency_slug' => 'banda-aceh',
                'category_slug' => 'wisata-sejarah-tsunami',
                'name' => 'Museum Tsunami Aceh',
                'slug' => 'museum-tsunami-aceh',
                'description' => 'Museum edukasi kebencanaan dan monumen peringatan gempa serta tsunami Aceh 26 Desember 2004 yang dirancang oleh Ridwan Kamil dengan arsitektur sarat makna.',
                'address' => 'Jl. Sultan Iskandar Muda No. 3, Sukaramai, Kec. Baiturrahman, Kota Banda Aceh, Aceh 23243',
                'ticket_price' => 'Rp 3.000 (Pelajar/Anak), Rp 5.000 (Dewasa Domestik), Rp 20.000 (Wisman)',
                'opening_hours' => 'Sabtu - Kamis 09.00 - 16.00 WIB (Istirahat 12.00 - 14.00 WIB; Jumat Tutup)',
                'road_access' => 'Jalan utama perkotaan beraspal mulus, datar, dan dilengkapi trotoar lebar. Sangat aman untuk bus rombongan sekolah, mobil keluarga, maupun sepeda motor.',
                'facilities' => [
                    'musala' => true,
                    'toilet' => true,
                    'parking' => true,
                    'car_access' => true,
                    'kid_friendly' => true,
                    'notes' => 'Tersedia musala, toilet bersih di area gedung, kantong parkir di sisi museum dan Lapangan Blang Padang, serta jalur ramp bagi kursi roda dan stroller.',
                ],
                'local_rules' => 'Berpakaian sopan dan rapi (hindari celana pendek di atas lutut atau baju tanpa lengan). Jaga sikap hormat di area Lorong Tsunami dan Ruang Sumur Doa, dilarang menyentuh artefak atau menggunakan lampu kilat di zona tertentu, serta dilarang merokok.',
                'transport_guide' => 'Berjarak sekitar 500 meter (5 menit berjalan kaki) ke arah selatan dari Masjid Raya Baiturrahman tepat di seberang Lapangan Blang Padang. Dilalui koridor bus Trans Koetaradja serta mudah dijangkau ojek online dan becak mesin.',
                'latitude' => 5.5478201,
                'longitude' => 95.3151652,
                'image' => 'destinations/museum-tsunami-aceh.jpg',
            ],
            [
                'regency_slug' => 'sabang',
                'category_slug' => 'wisata-bahari',
                'name' => 'Pantai Iboih',
                'slug' => 'pantai-iboih',
                'description' => 'Pantai berair jernih kebiruan di Pulau Weh yang menjadi titik utama aktivitas snorkeling, diving, dan penyeberangan menuju taman laut Pulau Rubiah.',
                'address' => 'Gampong Iboih, Kec. Sukakarya, Kota Sabang, Pulau Weh, Aceh 23518',
                'ticket_price' => 'Gratis masuk pantai (Parkir motor Rp 3.000, mobil Rp 10.000; Perahu Pulau Rubiah Rp 300.000 - Rp 350.000 PP)',
                'opening_hours' => '07.00 - 18.30 WIB (Aktivitas snorkeling/perahu 08.00 - 17.00 WIB)',
                'road_access' => 'Jalan aspal mulus namun berkelok dengan tanjakan dan turunan khas perbukitan Pulau Weh. Nyaman dilalui mobil pribadi, minibus travel, dan motor; bus besar tidak dianjurkan masuk hingga bibir pantai karena ruang parkir terbatas.',
                'facilities' => [
                    'musala' => true,
                    'toilet' => true,
                    'parking' => true,
                    'car_access' => true,
                    'kid_friendly' => true,
                    'notes' => 'Tersedia musala dekat area parkir dermaga, kamar bilas dan toilet berbayar Rp 3.000 - Rp 5.000, penyewaan perlengkapan snorkeling, warung makan, dan perairan teluk tenang bagi anak dengan pengawasan.',
                ],
                'local_rules' => 'Saat berada di daratan, area parkir, maupun pemukiman warga, kenakan pakaian sopan yang menutup bahu dan lutut (dilarang berkeliaran dengan bikini/pakaian renang terbuka). Patuhi norma Syariat Islam, jangan menginjak atau mengambil terumbu karang, dan tidak ada aktivitas wisata laut pada Jumat pagi hingga usai salat Jumat.',
                'transport_guide' => 'Dari Pelabuhan Ulee Lheue Banda Aceh naik kapal cepat Express Bahari (~45 menit) atau kapal feri KMP Aceh Hebat 2 / KMP BRR (~2 jam) menuju Pelabuhan Balohan Sabang. Lanjutkan perjalanan darat ~45-50 menit (28 km) ke barat menggunakan sewa motor (~Rp 100.000/hari), mobil carter, atau becak wisata.',
                'latitude' => 5.8739524,
                'longitude' => 95.2564364,
                'image' => 'destinations/pantai-iboih-sabang.jpg',
            ],
            [
                'regency_slug' => 'aceh-tengah',
                'category_slug' => 'wisata-alam-dataran-tinggi',
                'name' => 'Danau Lut Tawar',
                'slug' => 'danau-lut-tawar',
                'description' => 'Danau tektonik-vulkanik luas di jantung dataran tinggi Gayo yang dikelilingi perbukitan hijau berkabut, spot memancing ikan depik, dan kafe tepi air.',
                'address' => 'Kec. Lut Tawar & Kec. Kebayakan, Takengon, Kab. Aceh Tengah, Aceh 24519',
                'ticket_price' => 'Gratis akses tepi jalan lingkar (Spot dermaga/taman wisata Rp 5.000 - Rp 15.000/orang)',
                'opening_hours' => '24 Jam (Disarankan berkunjung 06.30 - 18.00 WIB sebelum kabut malam turun)',
                'road_access' => 'Jalan lingkar danau beraspal baik untuk mobil pribadi, sepeda motor, dan minibus travel. Beberapa segmen di sisi selatan sedikit menyempit di antara tebing dan tepi danau sehingga pengemudi perlu berhati-hati saat berpapasan.',
                'facilities' => [
                    'musala' => true,
                    'toilet' => true,
                    'parking' => true,
                    'car_access' => true,
                    'kid_friendly' => true,
                    'notes' => 'Tersedia musala dan toilet di beberapa titik rest area serta kafe tepi danau (kawasan One-One dan Mendale), kantong parkir di dermaga wisata, dan area duduk datar untuk keluarga.',
                ],
                'local_rules' => 'Hormati adat istiadat masyarakat Gayo yang menjunjung kesopanan dan kelestarian danau. Dilarang membuang sampah ke perairan, jangan mengganggu keramba atau perahu nelayan lokal, kenakan pakaian sopan dan hangat (suhu berkisar 16-22°C), serta jaga etika pergaulan sesuai Syariat Islam.',
                'transport_guide' => 'Dari Banda Aceh naik bus travel Hiace/L300 (~6-7 jam via jalur Bireuen–Takengon) atau pesawat perintis menuju Bandara Rembele Bener Meriah (~30 menit dari Takengon). Dari pusat Kota Takengon, bibir Danau Lut Tawar berjarak 5-10 menit menggunakan becak, ojek, atau kendaraan sewaan.',
                'latitude' => 4.6111776,
                'longitude' => 96.9230476,
                'image' => 'destinations/danau-lut-tawar.jpg',
            ],
            [
                'regency_slug' => 'aceh-besar',
                'category_slug' => 'wisata-bahari',
                'name' => 'Pantai Lampuuk',
                'slug' => 'pantai-lampuuk',
                'description' => 'Garis pantai pasir putih sepanjang beberapa kilometer yang menghadap Samudra Hindia, populer untuk bersantai di gazebo teduh dan menikmati ikan bakar khas pesisir Aceh.',
                'address' => 'Gampong Meunasah Mesjid, Kec. Lhoknga, Kab. Aceh Besar, Aceh 23353',
                'ticket_price' => 'Rp 5.000 - Rp 10.000/orang (Parkir motor Rp 3.000, mobil Rp 10.000)',
                'opening_hours' => '07.00 - 18.30 WIB (Area pantai wajib dikosongkan menjelang waktu Maghrib)',
                'road_access' => 'Jalan nasional Banda Aceh–Meulaboh beraspal mulus hingga simpang gerbang Lampuuk, disambung jalan aspal datar ~1,5 km menuju bibir pantai. Dapat dilalui bus wisata, mobil pribadi, dan sepeda motor.',
                'facilities' => [
                    'musala' => true,
                    'toilet' => true,
                    'parking' => true,
                    'car_access' => true,
                    'kid_friendly' => true,
                    'notes' => 'Tersedia musala di area kuliner pantai, kamar mandi dan bilas air tawar berbayar, lahan parkir luas di bawah pepohonan cemara, serta hamparan pasir landai bagi anak (wajib awasi saat ombak besar).',
                ],
                'local_rules' => 'Pengunjung wajib berpakaian sopan sesuai Syariat Islam baik di pantai maupun gazebo makan (tidak mengenakan pakaian renang terbuka/bikini). Jaga etika pergaulan bagi non-mahram, dilarang berada di bibir pantai setelah adzan Maghrib, dan patuhi bendera peringatan ombak Samudra Hindia.',
                'transport_guide' => 'Berjarak ~16 km (20-25 menit) ke arah barat daya dari pusat Kota Banda Aceh lewat Jalan Banda Aceh–Meulaboh. Dapat diakses dengan kendaraan pribadi, sewa motor/mobil, angkutan labi-labi jurusan Lhoknga, atau ojek online (disarankan memesan kendaraan sewa atau mengatur jemputan pulang sebelum sore).',
                'latitude' => 5.4901986,
                'longitude' => 95.2295702,
                'image' => 'destinations/pantai-lampuuk.jpg',
            ],
            [
                'regency_slug' => 'aceh-besar',
                'category_slug' => 'wisata-sejarah-tsunami',
                'name' => 'Rumah Adat Cut Nyak Dhien',
                'slug' => 'rumah-adat-cut-nyak-dhien',
                'description' => 'Replika Rumoh Aceh bersejarah milik pahlawan nasional Cut Nyak Dhien yang berdiri di Lampisang, menampilkan arsitektur tradisional panggung serta koleksi sejarah perjuangan Aceh.',
                'address' => 'Gampong Lampisang, Kec. Peukan Bada, Kab. Aceh Besar, Aceh 23351',
                'ticket_price' => 'Gratis / Donasi sukarela perawatan (Parkir motor Rp 2.000, mobil Rp 5.000)',
                'opening_hours' => 'Selasa - Minggu 09.00 - 17.00 WIB (Istirahat 12.30 - 14.00 WIB)',
                'road_access' => 'Berada tepat di tepi jalan raya Banda Aceh–Lhoknga yang beraspal mulus dan rata. Sangat ramah untuk bus pariwisata, mobil keluarga, serta sepeda motor.',
                'facilities' => [
                    'musala' => true,
                    'toilet' => true,
                    'parking' => true,
                    'car_access' => true,
                    'kid_friendly' => true,
                    'notes' => 'Tersedia musala di halaman samping, toilet umum, area parkir langsung di depan gerbang, dan halaman hijau teduh yang aman bagi anak-anak serta rombongan pelajar.',
                ],
                'local_rules' => 'Kenakan pakaian sopan dan rapi saat berkunjung ke situs cagar budaya pahlawan Aceh. Wajib melepas alas kaki sebelum menaiki tangga kayu Rumoh Aceh, dilarang menyentuh benda bersejarah tanpa izin penjaga, dan jaga kebersihan pekarangan.',
                'transport_guide' => 'Hanya sekitar 15 menit (8 km) dari pusat Kota Banda Aceh searah jalur menuju Pantai Lampuuk. Dilalui angkutan umum labi-labi rute Lhoknga/Peukan Bada dan mudah dicapai dengan ojek online, becak mesin, maupun kendaraan sewaan.',
                'latitude' => 5.5166870,
                'longitude' => 95.2716191,
                'image' => 'destinations/rumah-cut-nyak-dhien.jpg',
            ],
            [
                'regency_slug' => 'aceh-tengah',
                'category_slug' => 'wisata-alam-dataran-tinggi',
                'name' => 'Bukit Pantan Terong',
                'slug' => 'bukit-pantan-terong',
                'description' => 'Puncak bukit pandang di ketinggian dataran tinggi Gayo yang menyajikan pemandangan 360 derajat Kota Takengon, hamparan kebun kopi, dan Danau Lut Tawar dari atas awan.',
                'address' => 'Gampong Ulu Nuih, Kec. Bebesen, Takengon, Kab. Aceh Tengah, Aceh 24552',
                'ticket_price' => 'Rp 10.000/orang (Parkir motor Rp 3.000, mobil Rp 5.000)',
                'opening_hours' => '05.30 - 18.00 WIB (Terbaik pukul 06.00 - 08.30 WIB untuk panorama kabut pagi)',
                'road_access' => 'Jalan aspal menanjak tajam dengan beberapa tikungan curam khas lereng gunung. Tidak disarankan untuk bus pariwisata besar maupun motor matic berboncengan dengan rem lemah; pastikan kendaraan dalam kondisi prima.',
                'facilities' => [
                    'musala' => true,
                    'toilet' => true,
                    'parking' => true,
                    'car_access' => true,
                    'kid_friendly' => false,
                    'notes' => 'Tersedia musala sederhana, toilet umum, kantong parkir berundak, dan kedai kopi Gayo. Kurang ramah anak balita/stroller karena banyak tangga curam dan anjungan tepi tebing terbuka.',
                ],
                'local_rules' => 'Gunakan pakaian sopan, tertutup, dan jaket hangat sesuai norma Syariat Islam serta suhu dingin pegunungan. Dilarang memanjat pagar pembatas jurang demi foto, jangan membuang sampah di lereng bukit, dan waspada saat kabut tebal atau angin kencang.',
                'transport_guide' => 'Berjarak ~7,5 km (20-25 menit menanjak) dari pusat Kota Takengon. Karena tidak dilalui angkutan kota reguler hingga ke puncak, wisatawan disarankan menggunakan motor manual/prima, menyewa mobil dengan pengemudi lokal berpengalaman, atau memakai jasa ojek setempat.',
                'latitude' => 4.6473400,
                'longitude' => 96.8078600,
                'image' => 'destinations/pantan-terong-takengon.jpg',
            ],
            [
                'regency_slug' => 'sabang',
                'category_slug' => 'wisata-bahari',
                'name' => 'Pulau Rubiah',
                'slug' => 'pulau-rubiah',
                'description' => 'Pulau karang kecil di seberang Pantai Iboih yang menjadi surga taman laut Sabang dengan ratusan spesies ikan tropis, terumbu karang dangkal, dan peninggalan bangunan karantina haji masa kolonial.',
                'address' => 'Perairan Gampong Iboih, Kec. Sukakarya, Kota Sabang, Aceh 23518',
                'ticket_price' => 'Rp 25.000/orang (Penyeberangan boat reguler PP dari Dermaga Teupin Layee Iboih; carter 1 perahu ±Rp 300.000)',
                'opening_hours' => '08.00 - 17.00 WIB (Mengikuti jadwal penyeberangan perahu dari Pantai Iboih)',
                'road_access' => 'Tidak ada akses jalan raya atau kendaraan bermotor menuju pulau. Kendaraan pribadi harus diparkir di area Dermaga Teupin Layee/Pantai Iboih lalu dilanjutkan menyeberang laut sekitar 10 menit.',
                'facilities' => [
                    'musala' => false,
                    'toilet' => true,
                    'parking' => false,
                    'car_access' => false,
                    'kid_friendly' => true,
                    'notes' => 'Tersedia toilet, kamar bilas sederhana, dan warung makanan di pulau. Belum tersedia musala permanen maupun lahan parkir kendaraan (mobil/motor diparkir di Pantai Iboih sebelum menyeberang). Perairan teluk dangkal ramah keluarga dengan pelampung.',
                ],
                'local_rules' => 'Dilarang keras menginjak, mematahkan, atau mengambil terumbu karang dan biota laut. Kenakan pakaian sopan saat bersantai di warung pulau, tidak membuang sampah plastik ke laut, dan tidak ada penyeberangan wisata pada hari Jumat pagi hingga selesai salat Jumat.',
                'transport_guide' => 'Dari Pelabuhan Balohan Sabang berkendara ~45 menit menuju Dermaga Teupin Layee di Pantai Iboih. Titipkan kendaraan di area parkir pantai, lalu sewa boat reguler atau glass-bottom boat selama 5-10 menit langsung ke bibir Pulau Rubiah.',
                'latitude' => 5.8814597,
                'longitude' => 95.2578787,
                'image' => 'destinations/pulau-rubiah-sabang.jpg',
            ],
        ];

        foreach ($destinations as $item) {
            $regencyId = $regencies->get($item['regency_slug']);
            $categoryId = $categories->get($item['category_slug']);

            if ($regencyId === null || $categoryId === null) {
                throw new RuntimeException("Missing regency or category for destination [{$item['slug']}].");
            }

            Destination::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'regency_id' => $regencyId,
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'description' => $item['description'],
                    'address' => $item['address'],
                    'ticket_price' => $item['ticket_price'],
                    'opening_hours' => $item['opening_hours'],
                    'road_access' => $item['road_access'],
                    'facilities' => $item['facilities'],
                    'local_rules' => $item['local_rules'],
                    'transport_guide' => $item['transport_guide'],
                    'latitude' => $item['latitude'],
                    'longitude' => $item['longitude'],
                    'image' => $item['image'],
                ]
            );
        }
    }
}
