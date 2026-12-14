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
            ['email' => 'admin@movo.test'],
            [
                'name' => 'Movo Admin',
                'phone' => '081100000001',
                'password' => $password,
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ]
        );

        $customer = User::query()->firstOrCreate(
            ['email' => 'customer@movo.test'],
            [
                'name' => 'Budi Santoso',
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
        ])->mapWithKeys(fn (array $data) => [
            $data['slug'] => SportCategory::query()->firstOrCreate(['slug' => $data['slug']], $data),
        ]);

        $vendors = [
            [
                'email' => 'vendor1@movo.test',
                'name' => 'Arena Senayan Sport',
                'phone' => '081300000011',
                'bank_name' => 'BCA',
                'bank_account_number' => '1234567890',
                'bank_account_holder' => 'PT Arena Senayan Sport',
                'venue' => [
                    'name' => 'Senayan Futsal Hub',
                    'slug' => 'senayan-futsal-hub',
                    'category' => 'futsal',
                    'city' => 'Jakarta Selatan',
                    'address' => 'Jl. Asia Afrika No. 18, Gelora, Tanah Abang, Jakarta Selatan',
                    'description' => "Fasilitas: Parkir luas, ruang ganti ber-AC, mushola, kantin, dan Wi-Fi gratis.\n\nPeraturan: Wajib mengenakan sepatu futsal non-marking. Dilarang merokok di area lapangan.",
                    'open_time' => '07:00:00',
                    'close_time' => '23:00:00',
                    'cover_image' => 'https://picsum.photos/200/200',
                ],
                'courts' => [
                    ['name' => 'Lapangan Futsal A', 'surface_type' => 'Vinyl Pro', 'price_per_hour' => 250000],
                    ['name' => 'Lapangan Futsal B', 'surface_type' => 'Rumput Sintetis', 'price_per_hour' => 220000],
                ],
            ],
            [
                'email' => 'vendor2@movo.test',
                'name' => 'Dago Athletic Center',
                'phone' => '081300000012',
                'bank_name' => 'Mandiri',
                'bank_account_number' => '9876543210',
                'bank_account_holder' => 'CV Dago Athletic Center',
                'venue' => [
                    'name' => 'Dago Basketball Arena',
                    'slug' => 'dago-basketball-arena',
                    'category' => 'basket',
                    'city' => 'Bandung',
                    'address' => 'Jl. Ir. H. Juanda No. 142, Dago, Bandung',
                    'description' => "Fasilitas: Parkir motor & mobil, loker, toilet bersih, dan kafe sehat.\n\nPeraturan: Gunakan sepatu basket bersih khusus indoor. Maksimal 15 menit toleransi keterlambatan.",
                    'open_time' => '06:00:00',
                    'close_time' => '22:00:00',
                    'cover_image' => 'https://picsum.photos/200/200',
                ],
                'courts' => [
                    ['name' => 'Court Maple Indoor 1', 'surface_type' => 'Maple Wood', 'price_per_hour' => 350000],
                    ['name' => 'Court Maple Indoor 2', 'surface_type' => 'Flex Court', 'price_per_hour' => 280000],
                ],
            ],
            [
                'email' => 'vendor3@movo.test',
                'name' => 'Surabaya Padel Club',
                'phone' => '081300000013',
                'bank_name' => 'BNI',
                'bank_account_number' => '5566778899',
                'bank_account_holder' => 'PT Surabaya Padel Club',
                'venue' => [
                    'name' => 'Citraland Padel Club',
                    'slug' => 'citraland-padel-club',
                    'category' => 'padel',
                    'city' => 'Surabaya',
                    'address' => 'Jl. Puri Widya Kencana No. 9, Lakarsantri, Surabaya',
                    'description' => "Fasilitas: Sewa raket & bola, shower air hangat, area lounge, dan parkir gratis.\n\nPeraturan: Wajib mengenakan sepatu tenis/padel. Dilarang membawa makanan ke dalam court kaca.",
                    'open_time' => '07:00:00',
                    'close_time' => '22:00:00',
                    'cover_image' => 'https://picsum.photos/200/200',
                ],
                'courts' => [
                    ['name' => 'Padel Panoramic 1', 'category' => 'padel', 'surface_type' => 'Artificial Turf', 'price_per_hour' => 400000],
                    ['name' => 'Padel Panoramic 2', 'category' => 'padel', 'surface_type' => 'Artificial Turf', 'price_per_hour' => 400000],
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
            unset($venueData['category']);

            $venue = Venue::query()->firstOrCreate(
                ['slug' => $venueData['slug']],
                [
                    ...$venueData,
                    'vendor_id' => $vendorUser->id,
                    'sport_category_id' => $categories[$categorySlug]->id,
                    'is_active' => true,
                ]
            );

            foreach ($item['courts'] as $courtData) {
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
