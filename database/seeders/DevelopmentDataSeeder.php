<?php

namespace Database\Seeders;

use App\Models\LifestyleProfile;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RentalApplication;
use App\Models\RoomTenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DevelopmentDataSeeder extends Seeder
{
    /**
     * Run the development phase database reset and seeding.
     */
    public function run(): void
    {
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
            '2025121149@student.uitm.edu.my',
            'urhpjasin@gmail.com',
        ];

        $preservedUserIds = User::whereIn('email', $preservedEmails)->pluck('id')->toArray();

        // 3. Clear property-related relational data cleanly
        DB::statement('SET CONSTRAINTS ALL DEFERRED');

        RentalApplication::truncate();
        RoomTenant::truncate();
        LifestyleProfile::truncate();
        PropertyRoom::truncate();
        Property::truncate();

        // 4. Clear non-preserved student accounts
        User::where('role', 'student')
            ->whereNotIn('id', $preservedUserIds)
            ->delete();

        // Ensure Muhammad Ikmal student account has known credentials
        User::updateOrCreate(
            ['email' => '2025121149@student.uitm.edu.my'],
            [
                'name' => 'Muhammad Ikmal',
                'password' => Hash::make('Password123!'),
                'email_verified_at' => now(),
                'role' => 'student',
                'gender' => 'Male',
                'student_id' => '2025121149',
                'phone_number' => '+601110203040',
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

        // 5. Setup and verify Landlord 1: muhdikmal0425@gmail.com
        $landlord1 = User::where('email', 'muhdikmal0425@gmail.com')->first();
        if (!$landlord1) {
            $landlord1 = User::create([
                'name' => 'Muhammad Ikmal',
                'email' => 'muhdikmal0425@gmail.com',
                'password' => Hash::make('Password123!'),
                'role' => 'landlord',
                'gender' => 'Male',
                'phone_number' => '+601110203040',
                'email_verified_at' => now(),
            ]);
        }

        $landlord1->update([
            'role' => 'landlord',
            'is_identity_verified' => true,
            'verification_status' => 'verified',
            'verification_method' => 'biometric_ekyc',
            'identity_verified_at' => now(),
            'identity_score' => 96.5,
            'mykad_name' => 'MUHAMMAD IKMAL BIN RUSSLI',
            'mykad_number' => '040609-01-0425',
            'password' => Hash::make('Password123!'),
            'email_verified_at' => now(),
        ]);

        // 6. Setup and verify Landlord 2: ikmal1020304050@gmail.com
        $landlord2 = User::where('email', 'ikmal1020304050@gmail.com')->first();
        if (!$landlord2) {
            $landlord2 = User::create([
                'name' => 'Roslan Bin Ahmad',
                'email' => 'ikmal1020304050@gmail.com',
                'password' => Hash::make('Password123!'),
                'role' => 'landlord',
                'gender' => 'Male',
                'phone_number' => '+60198765432',
                'email_verified_at' => now(),
            ]);
        }

        $landlord2->update([
            'role' => 'landlord',
            'is_identity_verified' => true,
            'verification_status' => 'verified',
            'verification_method' => 'biometric_ekyc',
            'identity_verified_at' => now(),
            'identity_score' => 95.0,
            'mykad_name' => 'ROSLAN BIN AHMAD',
            'mykad_number' => '720415-04-5123',
            'password' => Hash::make('Password123!'),
            'email_verified_at' => now(),
        ]);

        // 7. Seed 10 Realistic Properties (5 for Landlord 1, 5 for Landlord 2)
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
                'title' => 'Taman Maju Jasin Single Storey House',
                'address' => 'No. 54, Jalan Maju 10, Taman Maju, 77000 Jasin, Melaka',
                'monthly_rent' => 850.00,
                'distance_km' => 10.7,
                'latitude' => 2.316800,
                'longitude' => 102.433200,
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
                'user_id' => $landlord1->id,
                'title' => 'Taman Serkam Ria Semi-Detached House',
                'address' => 'No. 15, Jalan SR 4, Taman Serkam Ria, 77300 Merlimau, Melaka',
                'monthly_rent' => 900.00,
                'distance_km' => 6.3,
                'latitude' => 2.185200,
                'longitude' => 102.408500,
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
                'user_id' => $landlord1->id,
                'title' => 'Taman Saujana Permai Corner Lot House',
                'address' => 'No. 8, Jalan Saujana 5, Taman Saujana Permai, 77000 Jasin, Melaka',
                'monthly_rent' => 1100.00,
                'distance_km' => 10.1,
                'latitude' => 2.308200,
                'longitude' => 102.421500,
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
                'title' => 'Taman Merlimau Baru Cozy Landed House',
                'address' => 'No. 33, Jalan Merlimau Baru 2, Taman Merlimau Baru, 77300 Merlimau, Melaka',
                'monthly_rent' => 900.00,
                'distance_km' => 8.7,
                'latitude' => 2.148200,
                'longitude' => 102.428000,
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
                'title' => 'Taman Bemban Jaya Peaceful Semi-Detached House',
                'address' => 'No. 19, Jalan BJ 8, Taman Bemban Jaya, 77200 Bemban, Melaka',
                'monthly_rent' => 950.00,
                'distance_km' => 9.7,
                'latitude' => 2.271200,
                'longitude' => 102.378500,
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
                'title' => 'Taman Kesang Indah Double Storey House',
                'address' => 'No. 7, Jalan Kesang Indah 4, Taman Kesang Indah, 77000 Jasin, Melaka',
                'monthly_rent' => 1000.00,
                'distance_km' => 9.2,
                'latitude' => 2.304500,
                'longitude' => 102.441200,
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
            [
                'user_id' => $landlord2->id,
                'title' => 'Taman Seri Serkam Single Storey House',
                'address' => 'No. 26, Jalan SS 2, Taman Seri Serkam, 77300 Merlimau, Melaka',
                'monthly_rent' => 850.00,
                'distance_km' => 6.3,
                'latitude' => 2.179200,
                'longitude' => 102.415200,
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
                'user_id' => $landlord2->id,
                'title' => 'Taman Merlimau Utara 2-Storey House',
                'address' => 'No. 41, Jalan MU 6, Taman Merlimau Utara, 77300 Merlimau, Melaka',
                'monthly_rent' => 1050.00,
                'distance_km' => 8.1,
                'latitude' => 2.152500,
                'longitude' => 102.431200,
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

        // 8. Create the 4 Requested Student Users (2 Male, 2 Female with Patronymics)
        $students = [
            [
                'name' => 'Muhammad Abu Bin Hassan',
                'email' => 'muhammadabu@student.uitm.edu.my',
                'password' => Hash::make('Password123!'),
                'gender' => 'Male',
                'student_id' => '2025110001',
                'phone_number' => '+60123456781',
                'course_code' => 'CDCS240',
                'part_number' => 4,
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
                'email' => 'danieliman@student.uitm.edu.my',
                'password' => Hash::make('Password123!'),
                'gender' => 'Male',
                'student_id' => '2025110002',
                'phone_number' => '+60123456782',
                'course_code' => 'CDCS244',
                'part_number' => 3,
                'sleeping_routine' => 'night_owl',
                'cleanliness_level' => 'moderate',
                'smoking_vaping' => 'strictly_no',
                'study_environment' => 'moderate',
                'ac_usage' => 'aircond_shared',
                'guest_policy' => 'same_gender',
                'cooking_habit' => 'frequent',
                'transport_mode' => 'own_transport',
                'target_unit' => 'Taman Maju Jasin Single Storey House',
                'target_property_id' => $createdProperties[2]->id,
                'roommates_needed' => 1,
            ],
            [
                'name' => 'Siti Aminah Binti Abdullah',
                'email' => 'sitiaminah@student.uitm.edu.my',
                'password' => Hash::make('Password123!'),
                'gender' => 'Female',
                'student_id' => '2025110003',
                'phone_number' => '+60123456783',
                'course_code' => 'CDCS240',
                'part_number' => 4,
                'sleeping_routine' => 'early_bird',
                'cleanliness_level' => 'strict',
                'smoking_vaping' => 'strictly_no',
                'study_environment' => 'silent',
                'ac_usage' => 'fan_minimal',
                'guest_policy' => 'no_guests',
                'cooking_habit' => 'frequent',
                'transport_mode' => 'own_transport',
                'target_unit' => 'Taman Jasin Bestari 2-Storey Modern Terrace',
                'target_property_id' => $createdProperties[1]->id,
                'roommates_needed' => 2,
            ],
            [
                'name' => 'Nur Alicia Binti Musa',
                'email' => 'nuralicia@student.uitm.edu.my',
                'password' => Hash::make('Password123!'),
                'gender' => 'Female',
                'student_id' => '2025110004',
                'phone_number' => '+60123456784',
                'course_code' => 'CDCS244',
                'part_number' => 2,
                'sleeping_routine' => 'night_owl',
                'cleanliness_level' => 'moderate',
                'smoking_vaping' => 'strictly_no',
                'study_environment' => 'moderate',
                'ac_usage' => 'aircond_shared',
                'guest_policy' => 'same_gender',
                'cooking_habit' => 'light_dining_out',
                'transport_mode' => 'need_carpool',
                'target_unit' => 'Taman Serkam Ria Semi-Detached House',
                'target_property_id' => $createdProperties[3]->id,
                'roommates_needed' => 1,
            ],
        ];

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
            ]);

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
                'property_id' => $s['target_property_id'],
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
        }
    }
}
