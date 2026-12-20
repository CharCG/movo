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
            ['email' => 'admin@movo.com'],
            [
                'name' => 'Super Admin',
                'phone' => '081100000001',
                'password' => $password,
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ]
        );

        $customer = User::query()->firstOrCreate(
            ['email' => 'customer@movo.com'],
            [
                'name' => 'Lucky Andreas',
                'phone' => '081200000002',
                'password' => $password,
                'role' => UserRole::Customer,
                'email_verified_at' => now(),
            ]
        );

        $categories = collect([
            ['name' => 'Futsal', 'slug' => 'futsal', 'icon' => 'futsal'],
            ['name' => 'Badminton', 'slug' => 'badminton', 'icon' => 'badminton'],
            ['name' => 'Basket', 'slug' => 'basket', 'icon' => 'basketball'],
            ['name' => 'Mini Soccer', 'slug' => 'mini-soccer', 'icon' => 'mini-soccer'],
            ['name' => 'Padel', 'slug' => 'padel', 'icon' => 'padel'],
            ['name' => 'Baseball', 'slug' => 'baseball', 'icon' => 'baseball'],
            ['name' => 'Bowling', 'slug' => 'bowling', 'icon' => 'bowling'],
            ['name' => 'Volley', 'slug' => 'volley', 'icon' => 'volleyball'],
        ])->mapWithKeys(fn (array $data) => [
            $data['slug'] => SportCategory::query()->firstOrCreate(['slug' => $data['slug']], $data),
        ]);

        $vendors = [
            [
                'email' => 'vendor1@movo.test',
                'name' => 'Central Sport Management',
                'phone' => '081300000014',
                'bank_name' => 'BCA',
                'bank_account_number' => '1122334455',
                'bank_account_holder' => 'PT Central Sport Management',
                'venue' => [
                    'name' => 'Central Badminton',
                    'slug' => 'central-badminton',
                    'category' => 'badminton',
                    'city' => 'Jakarta Utara',
                    'address' => 'Jl. Kapuk Kencana No.2D, RT.2/RW.3, Kapuk Muara, Kecamatan Penjaringan, Jakarta, Daerah Khusus Ibukota Jakarta 14460',
                    'description' => "Fasilitas: Parkir kendaraan, ruang tunggu, toilet, dan area istirahat.\n\nPeraturan: Wajib memakai sepatu olahraga khusus lapangan. Dilarang merokok di area court.",
                    'open_time' => '08:00:00',
                    'close_time' => '23:00:00',
                    'cover_image' => 'https://lh3.googleusercontent.com/gps-cs-s/ALf8eb7aKqm6VNd-WDrH0XxrLb21l_Rou-ogGDG6lOxwDVtFfhoclx1FQJx62gseUXy1pS8Ls7LRX4gqqlIEzjyFfWW8W-C5VbSFC4TM8Q_aNvG7BpCgHN8TljuP2dJAukIzyxzRG1WN=s680-w680-h510-rw',
                    'courts' => [
                        ['name' => 'Court Badminton 1', 'surface_type' => 'Vinyl Mat', 'price_per_hour' => 80000],
                        ['name' => 'Court Badminton 2', 'surface_type' => 'Vinyl Mat', 'price_per_hour' => 80000],
                    ],
                ],
            ],
            [
                'email' => 'vendor2@movo.test',
                'name' => 'Lindung Arena Sport',
                'phone' => '081300000015',
                'bank_name' => 'Mandiri',
                'bank_account_number' => '2233445566',
                'bank_account_holder' => 'CV Lindung Arena Sport',
                'venue' => [
                    'name' => 'Lindung Badminton Arena',
                    'slug' => 'lindung-badminton-arena',
                    'category' => 'badminton',
                    'city' => 'Jakarta Utara',
                    'address' => 'Jalan Lindung 40a - 45, Jl. Teluk Gong Raya No.012 Rt01, RT.1/RW.8, Pejagalan, Kecamatan Penjaringan, Jkt Utara, Daerah Khusus Ibukota Jakarta 14450',
                    'description' => "Fasilitas: Area parkir, mushola, toilet bersih, dan jual shuttlecock.\n\nPeraturan: Gunakan sepatu non-marking. Harap datang tepat waktu sesuai jadwal booking.",
                    'open_time' => '06:00:00',
                    'close_time' => '23:00:00',
                    'cover_image' => 'https://lh3.googleusercontent.com/gps-cs-s/ALf8eb4L5Tw8Zj9CBDorh2uRoWHP8E2rvhY9dbS7E3XmpsL2RKfxihvXgJFhJdL2B0AFEHKrhtElYeqYinYX9vhLpfS7Ff9jVllo1NswfKGfeRo0hUFtRs5gKOwAfCiodBwkCHps3eyB_Q=s680-w680-h510-rw',
                    'courts' => [
                        ['name' => 'Lapangan Lindung A', 'surface_type' => 'Karpet Vinyl', 'price_per_hour' => 75000],
                        ['name' => 'Lapangan Lindung B', 'surface_type' => 'Karpet Vinyl', 'price_per_hour' => 75000],
                    ],
                ],
            ],
            [
                'email' => 'vendor3@movo.test',
                'name' => 'Pluit Mas Sport Hub',
                'phone' => '081300000016',
                'bank_name' => 'BCA',
                'bank_account_number' => '3344556677',
                'bank_account_holder' => 'PT Pluit Mas Sport Hub',
                'venue' => [
                    'name' => 'GOR Badminton Pluit Mas',
                    'slug' => 'gor-badminton-pluit-mas',
                    'category' => 'badminton',
                    'city' => 'Jakarta Utara',
                    'address' => 'Jl. Pluit Mas Selatan VI No.8 - 11 Blk L, RT.4/RW.18, Pejagalan, Kecamatan Penjaringan, Jkt Utara, Daerah Khusus Ibukota Jakarta 14450',
                    'description' => "Fasilitas: Parkir luas, ruang ganti, kursi pemain, dan pencahayaan terang.\n\nPeraturan: Wajib memakai sepatu olahraga yang sesuai. Jaga kebersihan area GOR.",
                    'open_time' => '08:00:00',
                    'close_time' => '23:00:00',
                    'cover_image' => 'https://lh3.googleusercontent.com/gps-cs-s/ALf8eb4QY5vv_pf_M774oSs1bSVnNJ5kSFS-60zj47v4YFwOifdudKfhK4PCXTVkaoqvv_u5ZxbTh2IyOps_5Z9Yltavs-g3Dkkug9y7KkHvLHLbbDJ8tOpgi862pGVqiVM60TSqsvp9=s680-w680-h510-rw',
                    'courts' => [
                        ['name' => 'Court Pluit Mas 1', 'surface_type' => 'Vinyl Indoor', 'price_per_hour' => 85000],
                        ['name' => 'Court Pluit Mas 2', 'surface_type' => 'Vinyl Indoor', 'price_per_hour' => 85000],
                    ],
                ],
            ],
            [
                'email' => 'vendor4@movo.test',
                'name' => 'Playfield Sport Jakarta',
                'phone' => '081300000017',
                'bank_name' => 'BNI',
                'bank_account_number' => '4455667788',
                'bank_account_holder' => 'PT Playfield Sport Jakarta',
                'venue' => [
                    'name' => 'Playfield Court Signature',
                    'slug' => 'playfield-court-signature',
                    'category' => 'padel',
                    'city' => 'Jakarta Selatan',
                    'address' => 'Jl. Bang Pitung No.121, RT.9/RW.11, Grogol Utara, Kec. Kebayoran Lama, Jakarta, Daerah Khusus Ibukota Jakarta 12210',
                    'description' => "Fasilitas: Lounge, ruang ganti, loker, dan area parkir.\n\nPeraturan: Wajib memakai alas kaki olahraga yang layak. Ikuti aturan keamanan lapangan.",
                    'open_time' => '06:00:00',
                    'close_time' => '23:00:00',
                    'cover_image' => 'https://lh3.googleusercontent.com/gps-cs-s/ALf8eb5mfozwFqB85w-Nvr036Y2WaSSO8RNwlxWXnek5LDzuR0a0hd471unbSIHGvFbBAXRgsQmRQ-_cuEaA6OCH7w47zkJxem-ejgieaBXv4viHfQeuQ2CPFP0HFbV9G76Q_8ctkaKPWg=s680-w680-h510-rw',
                    'courts' => [
                        ['name' => 'Signature Court 1', 'surface_type' => 'Artificial Turf', 'price_per_hour' => 350000],
                        ['name' => 'Signature Court 2', 'surface_type' => 'Artificial Turf', 'price_per_hour' => 350000],
                    ],
                ],
            ],
            [
                'email' => 'vendor5@movo.test',
                'name' => 'Samrucci Sport Venue',
                'phone' => '081300000018',
                'bank_name' => 'BCA',
                'bank_account_number' => '6677889900',
                'bank_account_holder' => 'CV Samrucci Sport Venue',
                'venue' => [
                    'name' => 'Hall Badminton Samrucci',
                    'slug' => 'hall-badminton-samrucci',
                    'category' => 'badminton',
                    'city' => 'Jakarta Selatan',
                    'address' => 'Jl. Kemandoran VIII No.6 4, RT.4/RW.11, Grogol Utara, Kec. Kebayoran Lama, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12210',
                    'description' => "Fasilitas: Parkir, toilet, area duduk pemain, dan pencahayaan indoor.\n\nPeraturan: Wajib memakai sepatu badminton. Dilarang membawa makanan berminyak ke lapangan.",
                    'open_time' => '07:00:00',
                    'close_time' => '23:00:00',
                    'cover_image' => 'https://lh3.googleusercontent.com/gps-cs-s/ALf8eb6rihiPsYHsXdVONNJkPtsou1g0hIfnAkEVrhDsL10P-Kchcshz5iidUNe17YVHKTU4oNjVglmBin0tc7zfwH9WVutD5LQBEIO5fPMmt72S0H1BXwPmxoXbVqefdNW8DLjoVSXjJFL7nLYY=s680-w680-h510-rw',
                    'courts' => [
                        ['name' => 'Court Samrucci 1', 'surface_type' => 'Vinyl Mat', 'price_per_hour' => 90000],
                        ['name' => 'Court Samrucci 2', 'surface_type' => 'Vinyl Mat', 'price_per_hour' => 90000],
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
                ['booking_code' => 'MOVO-SEED-001'],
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
                    'gateway_reference' => 'MID-SEED-001',
                    'payment_type' => 'qris',
                    'amount' => $firstCourt->price_per_hour,
                    'payment_status' => 'settlement',
                    'paid_at' => now()->subDay(),
                ]
            );
        }
    }
}
