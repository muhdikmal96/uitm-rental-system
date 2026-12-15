<?php

namespace Database\Seeders;

use App\Models\LifestyleProfile;
use App\Models\MonthlyRentRecord;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RentalApplication;
use App\Models\RoomTenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DevelopmentDataSeeder extends Seeder
{
    /**
     * Run the development phase database reset and seeding.
     */
    public function run(): void
    {
        $publicDisk = Storage::disk('public');
        $manifestPath = 'demo-assets/manifest.json';
        $demoAssets = $publicDisk->exists($manifestPath)
            ? json_decode($publicDisk->get($manifestPath), true, flags: JSON_THROW_ON_ERROR)
            : [];

        // 1. Delete landlord@gmail.com (Encik Kamaruddin) completely
        $kamaruddin = User::where('email', 'landlord@gmail.com')->first();
        if ($kamaruddin) {
            $kamaruddinProperties = Property::where('user_id', $kamaruddin->id)->pluck('id');
            RoomTenant::whereHas('room', fn($q) => $q->whereIn('property_id', $kamaruddinProperties))->delete();
            PropertyRoom::whereIn('property_id', $kamaruddinProperties)->delete();
            RentalApplication::whereHas('room', fn($q) => $q->whereIn('property_id', $kamaruddinProperties))->delete();
            Property::where('user_id', $kamaruddin->id)->delete();
            $kamaruddin->delete();
        }

        // 2. Identify users to preserve
        $preservedEmails = [
            'muhdikmal0425@gmail.com',
            'ikmal1020304050@gmail.com',
            'albert10203040506070@gmail.com',
            'kyogoo96@gmail.com',
            '2025121149@student.uitm.edu.my',
            'urhpjasin@gmail.com',
        ];

        $preservedUserIds = User::whereIn('email', $preservedEmails)->pluck('id')->toArray();

        // 3. Clear property-related relational data cleanly
        DB::statement('SET CONSTRAINTS ALL DEFERRED');

        MonthlyRentRecord::truncate();
        RentalApplication::truncate();
        RoomTenant::truncate();
        LifestyleProfile::truncate();
        PropertyRoom::truncate();
        Property::truncate();

        // 4. Clear non-preserved student & landlord accounts
        User::whereIn('role', ['student', 'landlord'])
            ->whereNotIn('id', $preservedUserIds)
            ->delete();

        // Ensure Muhammad Ikmal student account has known credentials
        User::updateOrCreate(
            ['email' => '2025121149@student.uitm.edu.my'],
            [
                'name' => 'MUHAMMAD IKMAL BIN RUSSLI',
                'password' => Hash::make('Password123!'),
                'email_verified_at' => now(),
                'role' => 'student',
                'gender' => 'Male',
                'student_id' => '2025121149',
                'phone_number' => '+601110203040',
                'is_identity_verified' => true,
                'verification_status' => 'verified',
                'verification_method' => 'biometric_ekyc',
                'identity_verified_at' => now(),
                'identity_score' => 97.0,
            ]
        );

        // Ensure Administrator account
        User::updateOrCreate(
            ['email' => 'urhpjasin@gmail.com'],
            [
                'name' => 'Admin URHP Jasin',
                'password' => Hash::make('Password123!'),
                'email_verified_at' => now(),
                'role' => 'admin',
                'gender' => 'Male',
                'phone_number' => '+60199999999',
            ]
        );

        // 5. Setup and verify all 4 Landlord accounts
        $landlordsConfig = [
            [
                'email' => 'muhdikmal0425@gmail.com',
                'name' => 'Muhammad Ikmal Bin Russli',
                'gender' => 'Male',
                'phone_number' => '+601110203040',
                'mykad_name' => 'MUHAMMAD IKMAL BIN RUSSLI',
                'mykad_number' => '040609-01-0425',
                'identity_score' => 96.5,
            ],
            [
                'email' => 'ikmal1020304050@gmail.com',
                'name' => 'Roslan Bin Ahmad',
                'gender' => 'Male',
                'phone_number' => '+60198765432',
                'mykad_name' => 'ROSLAN BIN AHMAD',
                'mykad_number' => '720415-04-5123',
                'identity_score' => 95.0,
            ],
            [
                'email' => 'albert10203040506070@gmail.com',
                'name' => 'Albert Lim Wei Ming',
                'gender' => 'Male',
                'phone_number' => '+60126489310',
                'mykad_name' => 'ALBERT LIM WEI MING',
                'mykad_number' => '850312-04-5521',
                'identity_score' => 96.0,
            ],
            [
                'email' => 'kyogoo96@gmail.com',
                'name' => 'Hafizuddin Bin Razak',
                'gender' => 'Male',
                'phone_number' => '+60137742918',
                'mykad_name' => 'HAFIZUDDIN BIN RAZAK',
                'mykad_number' => '960819-04-5317',
                'identity_score' => 95.5,
            ],
        ];

        $landlords = [];
        foreach ($landlordsConfig as $cfg) {
            $landlords[] = User::updateOrCreate(
                ['email' => $cfg['email']],
                [
                    'name' => $cfg['name'],
                    'password' => Hash::make('Password123!'),
                    'role' => 'landlord',
                    'gender' => $cfg['gender'],
                    'phone_number' => $cfg['phone_number'],
                    'email_verified_at' => now(),
                    'is_identity_verified' => true,
                    'verification_status' => 'verified',
                    'verification_method' => 'biometric_ekyc',
                    'identity_verified_at' => now(),
                    'identity_score' => $cfg['identity_score'],
                    'mykad_name' => $cfg['mykad_name'],
                    'mykad_number' => $cfg['mykad_number'],
                ]
            );
        }

        [$landlord1, $landlord2, $landlord3, $landlord4] = $landlords;

        // 7. Seed 10 Realistic Properties (3 for Landlord 1, 3 for Landlord 2, 2 for Landlord 3, 2 for Landlord 4)
        // UiTM Cawangan Melaka Kampus Jasin reference coordinates: Lat 2.2227, Lng 102.4514
        $propertiesData = [
            // --- Landlord 1 Properties (muhdikmal0425@gmail.com) ---
            [
                'user_id' => $landlord1->id,
                'title' => 'Taman Seri Mendapat Modern Terrace House',
                'address' => 'No. 12, Jalan Seri Mendapat 3, Taman Seri Mendapat, 77300 Merlimau, Melaka',
                'monthly_rent' => 950.00,
                'distance_km' => 1.3,
                'latitude' => 2.234500,
                'longitude' => 102.452500,
                'gender_preference' => 'Male Only',
                'room_count' => 4,
                'furnishing' => 'Fully Furnished',
                'status' => 'verified',
                'amenities' => [
                    'High-Speed WiFi',
                    'Washing Machine',
                    'Refrigerator',
                    'Air Conditioning',
                    'Cooking Allowed',
                    'Water Heater',
                    'Covered Parking'
                ],
                'property_image' => 'properties/images/0dUoQTtHbjhr5c8GQjoVSEzbbQEltA4LVDTaNBCh.jpg',
                'property_images' => [
                    'properties/images/0dUoQTtHbjhr5c8GQjoVSEzbbQEltA4LVDTaNBCh.jpg',
                    'properties/images/1q6yZPDIcC7SUtlEXwzsXKUBqyWh313FX9kVrCZD.jpg',
                    'properties/images/buSyaWQCERXf0lA0dqTrLPWOT7itC1dUtbpEmlX7.jpg',
                ],
                'rooms' => [
                    ['room_name' => 'Master Bedroom (Attached Bath)', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Middle Bedroom 1', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Middle Bedroom 2', 'capacity' => 1, 'is_private' => true],
                    ['room_name' => 'Single Bedroom', 'capacity' => 1, 'is_private' => true],
                ],
            ],
            [
                'user_id' => $landlord1->id,
                'title' => 'Taman Jasin Bestari 2-Storey Modern Terrace',
                'address' => 'No. 28, Jalan JB 7, Taman Jasin Bestari, Seksyen 2, 77200 Bemban, Melaka',
                'monthly_rent' => 1050.00,
                'distance_km' => 10.3,
                'latitude' => 2.312100,
                'longitude' => 102.428500,
                'gender_preference' => 'Female Only',
                'room_count' => 4,
                'furnishing' => 'Fully Furnished',
                'status' => 'verified',
                'amenities' => [
                    'High-Speed WiFi',
                    'Washing Machine',
                    'Refrigerator',
                    'Air Conditioning',
                    'Cooking Allowed',
                    'Water Filter',
                    'Gated Security'
                ],
                'property_image' => 'properties/images/FL9fae3Ohy5A2WUmMkCKaR458PrGXZFLqnaiLYeo.jpg',
                'property_images' => [
                    'properties/images/FL9fae3Ohy5A2WUmMkCKaR458PrGXZFLqnaiLYeo.jpg',
                    'properties/images/GakYDycf55gJ7mXaTF5v8MoNLXUcJT9dMLxffbTQ.jpg',
                    'properties/images/ho5sJeGjVLakRxObbGKKqWcc7mln4sasZAlZ4I1z.jpg',
                ],
                'rooms' => [
                    ['room_name' => 'Master Bedroom (Ensuite)', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Middle Bedroom Upstairs', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Upper Single Bedroom', 'capacity' => 1, 'is_private' => true],
                    ['room_name' => 'Ground Floor Bedroom', 'capacity' => 1, 'is_private' => true],
                ],
            ],
            [
                'user_id' => $landlord1->id,
                'title' => 'Kampung Seri Mendapat Single Storey House',
                'address' => 'Lot 148, Kampung Seri Mendapat, 77300 Merlimau, Melaka',
                'monthly_rent' => 850.00,
                'distance_km' => 0.8,
                'latitude' => 2.220550,
                'longitude' => 102.455780,
                'gender_preference' => 'Any / Mixed',
                'room_count' => 3,
                'furnishing' => 'Fully Furnished',
                'status' => 'verified',
                'amenities' => [
                    'High-Speed WiFi',
                    'Washing Machine',
                    'Refrigerator',
                    'Cooking Allowed',
                    'Water Filter',
                    'Covered Parking',
                    'Wardrobe'
                ],
                'property_image' => 'properties/images/NSji94u35NZ5aen59kQj1hNvRz5vftAhtc9eaUqP.jpg',
                'property_images' => [
                    'properties/images/NSji94u35NZ5aen59kQj1hNvRz5vftAhtc9eaUqP.jpg',
                    'properties/images/oPI9T5V2eZDmvIqpDgxtnRRi6rbCdJgNqi5Q1SaZ.jpg',
                    'properties/images/JJtcbQV3RYRoIizh1oEBI5FOihL1ymXTsl6UPoDZ.jpg',
                ],
                'rooms' => [
                    ['room_name' => 'Front Master Bedroom', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Middle Shared Bedroom', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Rear Single Bedroom', 'capacity' => 1, 'is_private' => true],
                ],
            ],
            [
                'user_id' => $landlord3->id,
                'title' => 'Taman Scientex Jasin Terrace House',
                'address' => 'No. 15, Jalan Scientex Jaya 4, Taman Scientex Jasin, 77000 Jasin, Melaka',
                'monthly_rent' => 900.00,
                'distance_km' => 5.5,
                'latitude' => 2.210130,
                'longitude' => 102.403620,
                'gender_preference' => 'Female Only',
                'room_count' => 3,
                'furnishing' => 'Fully Furnished',
                'status' => 'verified',
                'amenities' => [
                    'High-Speed WiFi',
                    'Washing Machine',
                    'Refrigerator',
                    'Air Conditioning',
                    'Cooking Allowed',
                    'Ceiling Fan',
                    'Large Backyard'
                ],
                'property_image' => 'properties/images/Ktx0pi9vgcCwcC2bUSzZSSbOsK9laxZFiqaEATbH.jpg',
                'property_images' => [
                    'properties/images/Ktx0pi9vgcCwcC2bUSzZSSbOsK9laxZFiqaEATbH.jpg',
                    'properties/images/mYHKLJqdzSDLZoXbibiDw8phopDx9JFyyETJU6QO.jpg',
                    'properties/images/Z4m8W2QihtD8jDHOLUa9zgWkucWHaIgkmI25mJQe.jpg',
                ],
                'rooms' => [
                    ['room_name' => 'Master Bedroom', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Middle Bedroom', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Single Bedroom', 'capacity' => 1, 'is_private' => true],
                ],
            ],
            [
                'user_id' => $landlord3->id,
                'title' => 'Taman Scientex Jasin Mutiara Corner Lot',
                'address' => 'No. 8, Jalan Mutiara 5, Taman Scientex Jasin Mutiara, 77000 Jasin, Melaka',
                'monthly_rent' => 1100.00,
                'distance_km' => 5.2,
                'latitude' => 2.213500,
                'longitude' => 102.406800,
                'gender_preference' => 'Male Only',
                'room_count' => 4,
                'furnishing' => 'Fully Furnished',
                'status' => 'verified',
                'amenities' => [
                    'Air Conditioning',
                    'High-Speed WiFi',
                    'Washing Machine',
                    'Kitchen Cabinet',
                    'Car Porch (2 cars)',
                    'Dining Table',
                    'Cooking Allowed'
                ],
                'property_image' => 'properties/images/Z4m8W2QihtD8jDHOLUa9zgWkucWHaIgkmI25mJQe.jpg',
                'property_images' => [
                    'properties/images/Z4m8W2QihtD8jDHOLUa9zgWkucWHaIgkmI25mJQe.jpg',
                    'properties/images/buSyaWQCERXf0lA0dqTrLPWOT7itC1dUtbpEmlX7.jpg',
                    'properties/images/0dUoQTtHbjhr5c8GQjoVSEzbbQEltA4LVDTaNBCh.jpg',
                ],
                'rooms' => [
                    ['room_name' => 'Master Bedroom (Aircond)', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Bedroom 2 (Aircond)', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Bedroom 3 (Single)', 'capacity' => 1, 'is_private' => true],
                    ['room_name' => 'Bedroom 4 (Single)', 'capacity' => 1, 'is_private' => true],
                ],
            ],

            // --- Landlord 2 Properties (ikmal1020304050@gmail.com) ---
            [
                'user_id' => $landlord2->id,
                'title' => 'Taman Lipat Kajang Perdana Terrace House',
                'address' => 'No. 33, Jalan LKP 2, Taman Lipat Kajang Perdana, 77000 Jasin, Melaka',
                'monthly_rent' => 900.00,
                'distance_km' => 5.8,
                'latitude' => 2.273540,
                'longitude' => 102.441800,
                'gender_preference' => 'Female Only',
                'room_count' => 3,
                'furnishing' => 'Fully Furnished',
                'status' => 'verified',
                'amenities' => [
                    'High-Speed WiFi',
                    'Washing Machine',
                    'Refrigerator',
                    'Cooking Allowed',
                    'Water Heater',
                    'Covered Porch',
                    'Study Desks'
                ],
                'property_image' => 'properties/images/RCIX9if2vZK9GSe8tWdRLTFPEumjfokOb25rPYof.jpg',
                'property_images' => [
                    'properties/images/RCIX9if2vZK9GSe8tWdRLTFPEumjfokOb25rPYof.jpg',
                    'properties/images/GakYDycf55gJ7mXaTF5v8MoNLXUcJT9dMLxffbTQ.jpg',
                    'properties/images/1q6yZPDIcC7SUtlEXwzsXKUBqyWh313FX9kVrCZD.jpg',
                ],
                'rooms' => [
                    ['room_name' => 'Master Bedroom', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Middle Bedroom', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Single Bedroom', 'capacity' => 1, 'is_private' => true],
                ],
            ],
            [
                'user_id' => $landlord2->id,
                'title' => 'Taman Lipat Kajang Semi-Detached House',
                'address' => 'No. 19, Jalan LK 8, Taman Lipat Kajang, 77000 Jasin, Melaka',
                'monthly_rent' => 950.00,
                'distance_km' => 5.3,
                'latitude' => 2.269200,
                'longitude' => 102.444500,
                'gender_preference' => 'Any / Mixed',
                'room_count' => 3,
                'furnishing' => 'Fully Furnished',
                'status' => 'verified',
                'amenities' => [
                    'Washing Machine',
                    'Refrigerator',
                    'Cooking Allowed',
                    'Water Heater',
                    'Ceiling Fan',
                    'Covered Parking',
                    'High-Speed WiFi'
                ],
                'property_image' => 'properties/images/VMa3s6TAlssBR09PZlu5o17wMGwZl9SJxvLQN12L.jpg',
                'property_images' => [
                    'properties/images/VMa3s6TAlssBR09PZlu5o17wMGwZl9SJxvLQN12L.jpg',
                    'properties/images/ho5sJeGjVLakRxObbGKKqWcc7mln4sasZAlZ4I1z.jpg',
                    'properties/images/NSji94u35NZ5aen59kQj1hNvRz5vftAhtc9eaUqP.jpg',
                ],
                'rooms' => [
                    ['room_name' => 'Master Bedroom', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Middle Bedroom', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Single Bedroom', 'capacity' => 1, 'is_private' => true],
                ],
            ],
            [
                'user_id' => $landlord2->id,
                'title' => 'Taman Semujuk Single Storey House',
                'address' => 'No. 7, Jalan Semujuk 4, Taman Semujuk, 77300 Merlimau, Melaka',
                'monthly_rent' => 1000.00,
                'distance_km' => 2.6,
                'latitude' => 2.201500,
                'longitude' => 102.442500,
                'gender_preference' => 'Any / Mixed',
                'room_count' => 4,
                'furnishing' => 'Fully Furnished',
                'status' => 'verified',
                'amenities' => [
                    'High-Speed WiFi',
                    'Washing Machine',
                    'Refrigerator',
                    'Air Conditioning',
                    'Cooking Allowed',
                    'Water Heater',
                    'Iron & Board'
                ],
                'property_image' => 'properties/images/1q6yZPDIcC7SUtlEXwzsXKUBqyWh313FX9kVrCZD.jpg',
                'property_images' => [
                    'properties/images/1q6yZPDIcC7SUtlEXwzsXKUBqyWh313FX9kVrCZD.jpg',
                    'properties/images/buSyaWQCERXf0lA0dqTrLPWOT7itC1dUtbpEmlX7.jpg',
                    'properties/images/FL9fae3Ohy5A2WUmMkCKaR458PrGXZFLqnaiLYeo.jpg',
                ],
                'rooms' => [
                    ['room_name' => 'Master Bedroom (Attached Bath)', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Bedroom 2 (Shared)', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Bedroom 3 (Single)', 'capacity' => 1, 'is_private' => true],
                    ['room_name' => 'Bedroom 4 (Single)', 'capacity' => 1, 'is_private' => true],
                ],
            ],
            // --- Landlord 4 Properties (kyogoo96@gmail.com) ---
            [
                'user_id' => $landlord4->id,
                'title' => 'Kampung Seri Mendapat Cozy Student House',
                'address' => 'Lot 26, Kampung Seri Mendapat, 77300 Merlimau, Melaka',
                'monthly_rent' => 850.00,
                'distance_km' => 0.6,
                'latitude' => 2.221200,
                'longitude' => 102.453900,
                'gender_preference' => 'Male Only',
                'room_count' => 3,
                'furnishing' => 'Fully Furnished',
                'status' => 'verified',
                'amenities' => [
                    'High-Speed WiFi',
                    'Washing Machine',
                    'Refrigerator',
                    'Cooking Allowed',
                    'Ceiling Fan',
                    'Covered Car Porch'
                ],
                'property_image' => 'properties/images/GakYDycf55gJ7mXaTF5v8MoNLXUcJT9dMLxffbTQ.jpg',
                'property_images' => [
                    'properties/images/GakYDycf55gJ7mXaTF5v8MoNLXUcJT9dMLxffbTQ.jpg',
                    'properties/images/ho5sJeGjVLakRxObbGKKqWcc7mln4sasZAlZ4I1z.jpg',
                    'properties/images/Ktx0pi9vgcCwcC2bUSzZSSbOsK9laxZFiqaEATbH.jpg',
                ],
                'rooms' => [
                    ['room_name' => 'Master Bedroom', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Middle Bedroom', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Single Bedroom', 'capacity' => 1, 'is_private' => true],
                ],
            ],
            [
                'user_id' => $landlord4->id,
                'title' => 'Taman Jasin Bestari Seksyen 3 Terrace',
                'address' => 'No. 41, Jalan JB 3/6, Taman Jasin Bestari, Seksyen 3, 77200 Bemban, Melaka',
                'monthly_rent' => 1050.00,
                'distance_km' => 9.9,
                'latitude' => 2.309500,
                'longitude' => 102.430500,
                'gender_preference' => 'Female Only',
                'room_count' => 4,
                'furnishing' => 'Fully Furnished',
                'status' => 'verified',
                'amenities' => [
                    'High-Speed WiFi',
                    'Washing Machine',
                    'Refrigerator',
                    'Air Conditioning',
                    'Cooking Allowed',
                    'Water Heater',
                    'Security Grill'
                ],
                'property_image' => 'properties/images/JJtcbQV3RYRoIizh1oEBI5FOihL1ymXTsl6UPoDZ.jpg',
                'property_images' => [
                    'properties/images/JJtcbQV3RYRoIizh1oEBI5FOihL1ymXTsl6UPoDZ.jpg',
                    'properties/images/Ktx0pi9vgcCwcC2bUSzZSSbOsK9laxZFiqaEATbH.jpg',
                    'properties/images/oPI9T5V2eZDmvIqpDgxtnRRi6rbCdJgNqi5Q1SaZ.jpg',
                ],
                'rooms' => [
                    ['room_name' => 'Master Bedroom Upstairs', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Bedroom 2 Upstairs', 'capacity' => 2, 'is_private' => false],
                    ['room_name' => 'Bedroom 3 Upstairs', 'capacity' => 1, 'is_private' => true],
                    ['room_name' => 'Ground Floor Bedroom', 'capacity' => 1, 'is_private' => true],
                ],
            ],
        ];

        $createdProperties = [];
        foreach ($propertiesData as $prop) {
            $rooms = $prop['rooms'];
            unset($prop['rooms']);

            $assets = $demoAssets[$prop['title']] ?? null;
            if ($assets !== null) {
                $prop['verification_document'] = $assets['verification_document'];
                $prop['property_images'] = $assets['property_images'];
                $prop['property_image'] = $assets['property_images'][0];
            }

            $p = Property::create($prop);
            $createdProperties[] = $p;

            foreach ($rooms as $r) {
                PropertyRoom::create([
                    'property_id' => $p->id,
                    'room_name' => $r['room_name'],
                    'capacity' => $r['capacity'],
                    'is_private' => $r['is_private'],
                ]);
            }
        }

        // 8. Create the 4 Demo Student Users (2025 intake format, UiTM Jasin KPPIM & FPA courses)
        $students = [
            [
                'name' => 'Muhammad Amirul Bin Hassan',
                'email' => '2025114821@student.uitm.edu.my',
                'password' => Hash::make('Password123!'),
                'gender' => 'Male',
                'student_id' => '2025114821',
                'phone_number' => '+60123456781',
                'course_code' => 'CS266',
                'part_number' => 3,
                'sleeping_routine' => 'early_bird',
                'cleanliness_level' => 'strict',
                'smoking_vaping' => 'strictly_no',
                'study_environment' => 'silent',
                'ac_usage' => 'fan_minimal',
                'guest_policy' => 'no_guests',
                'cooking_habit' => 'light_dining_out',
                'transport_mode' => 'own_transport',
                'target_unit' => 'Taman Seri Mendapat Modern Terrace House',
                'target_property_id' => $createdProperties[0]->id,
                'roommates_needed' => 2,
            ],
            [
                'name' => 'Daniel Iman Bin Zulkifli',
                'email' => '2025138492@student.uitm.edu.my',
                'password' => Hash::make('Password123!'),
                'gender' => 'Male',
                'student_id' => '2025138492',
                'phone_number' => '+60123456782',
                'course_code' => 'AT240',
                'part_number' => 3,
                'sleeping_routine' => 'night_owl',
                'cleanliness_level' => 'moderate',
                'smoking_vaping' => 'strictly_no',
                'study_environment' => 'moderate',
                'ac_usage' => 'aircond_shared',
                'guest_policy' => 'same_gender',
                'cooking_habit' => 'frequent',
                'transport_mode' => 'own_transport',
                'target_unit' => 'Taman Lipat Kajang Semi-Detached House',
                'target_property_id' => $createdProperties[6]->id,
                'roommates_needed' => 1,
            ],
            [
                'name' => 'Siti Nurul Ain Binti Abdullah',
                'email' => '2025162904@student.uitm.edu.my',
                'password' => Hash::make('Password123!'),
                'gender' => 'Female',
                'student_id' => '2025162904',
                'phone_number' => '+60123456783',
                'course_code' => 'CS230',
                'part_number' => 3,
                'sleeping_routine' => 'early_bird',
                'cleanliness_level' => 'strict',
                'smoking_vaping' => 'strictly_no',
                'study_environment' => 'silent',
                'ac_usage' => 'fan_minimal',
                'guest_policy' => 'no_guests',
                'cooking_habit' => 'frequent',
                'transport_mode' => 'own_transport',
                'target_unit' => 'Taman Scientex Jasin Terrace House',
                'target_property_id' => $createdProperties[3]->id,
                'roommates_needed' => 2,
            ],
            [
                'name' => 'Nur Alicia Binti Musa',
                'email' => '2025175318@student.uitm.edu.my',
                'password' => Hash::make('Password123!'),
                'gender' => 'Female',
                'student_id' => '2025175318',
                'phone_number' => '+60123456784',
                'course_code' => 'AT243',
                'part_number' => 3,
                'sleeping_routine' => 'night_owl',
                'cleanliness_level' => 'moderate',
                'smoking_vaping' => 'strictly_no',
                'study_environment' => 'moderate',
                'ac_usage' => 'aircond_shared',
                'guest_policy' => 'same_gender',
                'cooking_habit' => 'light_dining_out',
                'transport_mode' => 'need_carpool',
                'target_unit' => 'Taman Jasin Bestari Seksyen 3 Terrace',
                'target_property_id' => $createdProperties[9]->id,
                'roommates_needed' => 1,
            ],
        ];

        $leaseStart = Carbon::now()->subMonthsNoOverflow(1)->startOfMonth();
        $termMonths = 6;
        $leaseEnd = $leaseStart->copy()->addMonthsNoOverflow($termMonths)->subDay();

        foreach ($students as $s) {
            $user = User::create([
                'name' => $s['name'],
                'email' => $s['email'],
                'password' => $s['password'],
                'role' => 'student',
                'gender' => $s['gender'],
                'student_id' => $s['student_id'],
                'phone_number' => $s['phone_number'],
                'email_verified_at' => now(),
                'is_identity_verified' => true,
                'verification_status' => 'verified',
                'verification_method' => 'biometric_ekyc',
                'identity_verified_at' => now(),
                'identity_score' => 96.0,
            ]);

            $targetProperty = Property::with('rooms')->find($s['target_property_id']);
            $targetRoom = $targetProperty?->rooms->first();

            // Create rich Lifestyle Profile for housemate matching
            LifestyleProfile::create([
                'user_id' => $user->id,
                'gender' => $s['gender'],
                'course_code' => $s['course_code'],
                'part_number' => $s['part_number'],
                'sleeping_routine' => $s['sleeping_routine'],
                'cleanliness_level' => $s['cleanliness_level'],
                'smoking_vaping' => $s['smoking_vaping'],
                'study_environment' => $s['study_environment'],
                'ac_usage' => $s['ac_usage'],
                'guest_policy' => $s['guest_policy'],
                'cooking_habit' => $s['cooking_habit'],
                'transport_mode' => $s['transport_mode'],
                'target_unit' => $s['target_unit'],
                'property_room_id' => $targetRoom?->id,
                'roommates_needed' => $s['roommates_needed'],
                'weight_sleeping' => 3,
                'weight_cleanliness' => 3,
                'weight_smoking' => 3,
                'weight_study' => 2,
                'weight_ac' => 2,
                'weight_guest' => 2,
                'weight_cooking' => 2,
                'weight_transport' => 2,
            ]);

            if ($targetProperty && $targetRoom) {
                $capacitySum = $targetProperty->rooms->sum('capacity');
                $roomSharePrice = $capacitySum > 0
                    ? round(($targetProperty->monthly_rent ?? 0) / $capacitySum, 2)
                    : round(($targetProperty->monthly_rent ?? 0) / max(1, ($targetProperty->room_count ?? 1) * 2), 2);
                $roomRent = $targetRoom->is_private
                    ? ($roomSharePrice * ($targetRoom->capacity ?? 2))
                    : $roomSharePrice;
                $depositAmount = $targetProperty->deposit_amount ?? $roomRent;

                RentalApplication::create([
                    'room_id' => $targetRoom->id,
                    'student_id' => $user->id,
                    'check_in_date' => $leaseStart->toDateString(),
                    'check_out_date' => $leaseEnd->toDateString(),
                    'term_months' => $termMonths,
                    'is_private' => (bool) $targetRoom->is_private,
                    'message' => 'Hello, I am a UiTM Jasin student (' . $s['course_code'] . ') looking for a clean and quiet place near campus for this semester.',
                    'contract_terms' => "1. Tenancy duration is {$termMonths} months.\n2. Monthly rent must be paid on or before the 5th of each month.\n3. Security deposit is refundable upon satisfactory room inspection at check-out.",
                    'house_rules' => $targetProperty->house_rules ?? 'No smoking indoors. Keep shared kitchen and bathroom clean. Quiet hours after 11:00 PM.',
                    'deposit_amount' => $depositAmount,
                    'deposit_status' => 'verified',
                    'deposit_paid_at' => $leaseStart->copy()->subDays(3),
                    'deposit_verified_at' => $leaseStart->copy()->subDays(2),
                    'student_agreed_at' => $leaseStart->copy()->subDays(4),
                    'student_agreed_ip' => '127.0.0.1',
                    'student_signature_name' => strtoupper($s['name']),
                    'status' => 'approved',
                    'landlord_notes' => 'Deposit verified and tenancy agreement confirmed.',
                ]);

                RoomTenant::create([
                    'property_room_id' => $targetRoom->id,
                    'user_id' => $user->id,
                    'share_count' => $targetRoom->is_private ? ($targetRoom->capacity ?? 2) : 1,
                    'status' => 'active',
                    'term_months' => $termMonths,
                    'start_date' => $leaseStart->toDateString(),
                    'end_date' => $leaseEnd->toDateString(),
                    'joined_at' => $leaseStart,
                ]);
            }
        }
    }
}
