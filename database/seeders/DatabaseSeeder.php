<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Court;
use App\Models\Payment;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\VendorProfile;
use App\Models\Venue;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $password = Hash::make('password');

        User::query()->firstOrCreate(
            ['email' => 'admin@movo.my.id'],
            [
                'name' => 'Super Admin',
                'phone' => '080000000001',
                'password' => $password,
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ]
        );

        $customer = User::query()->firstOrCreate(
            ['email' => 'customer@movo.my.id'],
            [
                'name' => 'Lucky Andreas',
                'phone' => '080000000002',
                'password' => $password,
                'role' => UserRole::Customer,
                'email_verified_at' => now(),
            ]
        );

        $categories = collect([
            ['name' => 'Futsal', 'slug' => 'futsal', 'icon' => 'futsal'],
            ['name' => 'Bulu Tangkis', 'slug' => 'badminton', 'icon' => 'badminton'],
            ['name' => 'Basket', 'slug' => 'basket', 'icon' => 'basketball'],
            ['name' => 'Sepak Bola Mini', 'slug' => 'mini-soccer', 'icon' => 'mini-soccer'],
            ['name' => 'Padel', 'slug' => 'padel', 'icon' => 'padel'],
            ['name' => 'Voli', 'slug' => 'volley', 'icon' => 'volleyball'],
        ])->mapWithKeys(fn (array $data) => [
            $data['slug'] => SportCategory::query()->firstOrCreate(['slug' => $data['slug']], $data),
        ]);

        $vendors = [
            [
                'email' => 'vendor1@movo.my.id',
                'name' => 'Nusantara Sport Management',
                'phone' => '080000000003',
                'bank_name' => 'BCA',
                'bank_account_number' => '1020304050',
                'bank_account_holder' => 'PT Nusantara Sport Management',
                'venue' => [
                    'name' => 'Nusantara Badminton Hall',
                    'slug' => 'nusantara-badminton-hall',
                    'category' => 'badminton',
                    'city' => 'Jakarta Utara',
                    'address' => 'Jl. Pantai Indah Timur No. 18, Kel. Kapuk Muara, Kec. Penjaringan',
                    'description' => "Fasilitas: Parkir kendaraan, ruang tunggu, toilet bersih, dan area istirahat.\n\nPeraturan: Wajib memakai sepatu olahraga non-marking. Dilarang merokok di area lapangan.",
                    'open_time' => '08:00:00',
                    'close_time' => '23:00:00',
                    'cover_image' => 'images/venues/vendor1.png',
                    'courts' => [
                        ['name' => 'Lapangan Bulu Tangkis 1', 'surface_type' => 'Karpet Vinyl', 'price_per_hour' => 80000],
                        ['name' => 'Lapangan Bulu Tangkis 2', 'surface_type' => 'Karpet Vinyl', 'price_per_hour' => 80000],
                    ],
                ],
            ],
            [
                'email' => 'vendor2@movo.my.id',
                'name' => 'Cakrawala Basket Hub',
                'phone' => '080000000004',
                'bank_name' => 'Mandiri',
                'bank_account_number' => '2030405060',
                'bank_account_holder' => 'PT Cakrawala Basket Hub',
                'venue' => [
                    'name' => 'GOR Cakrawala Basket',
                    'slug' => 'gor-cakrawala-basket',
                    'category' => 'basket',
                    'city' => 'Jakarta Pusat',
                    'address' => 'Jl. Cempaka Putih Tengah No. 25, Kel. Cempaka Putih Timur, Kec. Cempaka Putih',
                    'description' => "Fasilitas: Parkir luas, ruang ganti, papan skor digital, dan tribun penonton.\n\nPeraturan: Wajib memakai sepatu basket indoor. Harap hadir 10 menit sebelum jadwal main.",
                    'open_time' => '07:00:00',
                    'close_time' => '23:00:00',
                    'cover_image' => 'images/venues/vendor2.png',
                    'courts' => [
                        ['name' => 'Lapangan Basket A', 'surface_type' => 'Parket Kayu', 'price_per_hour' => 150000],
                        ['name' => 'Lapangan Basket B', 'surface_type' => 'Parket Kayu', 'price_per_hour' => 150000],
                    ],
                ],
            ],
            [
                'email' => 'vendor3@movo.my.id',
                'name' => 'Surya Padel Club',
                'phone' => '080000000005',
                'bank_name' => 'BNI',
                'bank_account_number' => '3040506070',
                'bank_account_holder' => 'PT Surya Padel Club',
                'venue' => [
                    'name' => 'Surya Padel Court',
                    'slug' => 'surya-padel-court',
                    'category' => 'padel',
                    'city' => 'Jakarta Selatan',
                    'address' => 'Jl. Kemang Utara IX No. 7, Kel. Bangka, Kec. Mampang Prapatan',
                    'description' => "Fasilitas: Lounge, ruang ganti, loker, sewa raket, dan area parkir.\n\nPeraturan: Wajib memakai sepatu olahraga khusus padel. Ikuti tata tertib keamanan lapangan.",
                    'open_time' => '06:00:00',
                    'close_time' => '23:00:00',
                    'cover_image' => 'images/venues/vendor3.png',
                    'courts' => [
                        ['name' => 'Lapangan Padel 1', 'surface_type' => 'Rumput Sintetis', 'price_per_hour' => 350000],
                        ['name' => 'Lapangan Padel 2', 'surface_type' => 'Rumput Sintetis', 'price_per_hour' => 350000],
                    ],
                ],
            ],
            [
                'email' => 'vendor4@movo.my.id',
                'name' => 'Garuda Voli Arena',
                'phone' => '080000000006',
                'bank_name' => 'BCA',
                'bank_account_number' => '4050607080',
                'bank_account_holder' => 'CV Garuda Voli Arena',
                'venue' => [
                    'name' => 'Garuda Voli Indoor',
                    'slug' => 'garuda-voli-indoor',
                    'category' => 'volley',
                    'city' => 'Jakarta Barat',
                    'address' => 'Jl. Tanjung Duren Raya No. 42, Kel. Tanjung Duren Selatan, Kec. Grogol Petamburan',
                    'description' => "Fasilitas: Parkir kendaraan, ruang ganti, toilet, dan pencahayaan indoor terang.\n\nPeraturan: Wajib memakai sepatu voli/olahraga. Dilarang membawa makanan berminyak ke area lapangan.",
                    'open_time' => '08:00:00',
                    'close_time' => '22:00:00',
                    'cover_image' => 'images/venues/vendor4.png',
                    'courts' => [
                        ['name' => 'Lapangan Voli 1', 'surface_type' => 'Karpet Vinyl Indoor', 'price_per_hour' => 120000],
                        ['name' => 'Lapangan Voli 2', 'surface_type' => 'Karpet Vinyl Indoor', 'price_per_hour' => 120000],
                    ],
                ],
            ],
            [
                'email' => 'vendor5@movo.my.id',
                'name' => 'Bintang Mini Soccer',
                'phone' => '080000000007',
                'bank_name' => 'BRI',
                'bank_account_number' => '5060708090',
                'bank_account_holder' => 'CV Bintang Mini Soccer',
                'venue' => [
                    'name' => 'Bintang Field Mini Soccer',
                    'slug' => 'bintang-field-mini-soccer',
                    'category' => 'mini-soccer',
                    'city' => 'Tangerang',
                    'address' => 'Jl. Boulevard Gading Timur No. 12, Kel. Kelapa Dua, Kec. Kelapa Dua',
                    'description' => "Fasilitas: Parkir luas, mushola, ruang ganti, bench pemain, dan lampu sorot malam.\n\nPeraturan: Gunakan sepatu bola pull karet/turf (dilarang pul besi). Harap jaga kebersihan lapangan.",
                    'open_time' => '06:00:00',
                    'close_time' => '23:00:00',
                    'cover_image' => 'images/venues/vendor5.png',
                    'courts' => [
                        ['name' => 'Lapangan Mini Soccer A', 'surface_type' => 'Rumput Sintetis', 'price_per_hour' => 450000],
                        ['name' => 'Lapangan Mini Soccer B', 'surface_type' => 'Rumput Sintetis', 'price_per_hour' => 450000],
                    ],
                ],
            ],
        ];

        $firstCourt = null;

        foreach ($vendors as $item) {
            $vendorUser = User::query()->firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'phone' => $item['phone'],
                    'password' => $password,
                    'role' => UserRole::Vendor,
                    'email_verified_at' => now(),
                ]
            );

            VendorProfile::query()->firstOrCreate(
                ['user_id' => $vendorUser->id],
                [
                    'bank_name' => $item['bank_name'],
                    'bank_account_number' => $item['bank_account_number'],
                    'bank_account_holder' => $item['bank_account_holder'],
                ]
            );

            $venueData = $item['venue'];
            $categorySlug = $venueData['category'];
            $courts = $venueData['courts'] ?? [];
            unset($venueData['category'], $venueData['courts']);

            $venue = Venue::query()->firstOrCreate(
                ['slug' => $venueData['slug']],
                [
                    ...$venueData,
                    'vendor_id' => $vendorUser->id,
                    'sport_category_id' => $categories[$categorySlug]->id,
                    'is_active' => true,
                ]
            );

            foreach ($courts as $courtData) {
                $court = Court::query()->firstOrCreate(
                    ['venue_id' => $venue->id, 'name' => $courtData['name']],
                    [
                        'surface_type' => $courtData['surface_type'],
                        'price_per_hour' => $courtData['price_per_hour'],
                        'is_active' => true,
                    ]
                );

                $firstCourt ??= $court;
            }
        }

        if ($firstCourt) {
            $bookingDate = now()->subDay()->toDateString();

            $booking = Booking::query()->firstOrCreate(
                ['booking_code' => 'MOVO-A8CD3F'],
                [
                    'user_id' => $customer->id,
                    'court_id' => $firstCourt->id,
                    'booking_date' => $bookingDate,
                    'total_price' => $firstCourt->price_per_hour,
                    'status' => BookingStatus::Paid,
                ]
            );

            BookingSlot::query()->firstOrCreate(
                [
                    'booking_id' => $booking->id,
                    'court_id' => $firstCourt->id,
                    'booking_date' => $bookingDate,
                    'start_time' => '19:00:00',
                ],
                [
                    'end_time' => '20:00:00',
                    'price' => $firstCourt->price_per_hour,
                ]
            );

            Payment::query()->firstOrCreate(
                ['booking_id' => $booking->id],
                [
                    'gateway_reference' => 'MOVO-A8CD3F',
                    'payment_type' => 'qris',
                    'amount' => $firstCourt->price_per_hour,
                    'payment_status' => 'settlement',
                    'paid_at' => now()->subDay(),
                ]
            );
        }
    }
}
