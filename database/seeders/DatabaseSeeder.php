<?php

namespace Database\Seeders;

use App\Enums\CareSessionStatus;
use App\Enums\DailyLogType;
use App\Enums\Gender;
use App\Enums\GuardianRelationship;
use App\Enums\NoteRecipient;
use App\Enums\NoteSenderType;
use App\Enums\UserRole;
use App\Models\AuthorizedPickup;
use App\Models\CareSession;
use App\Models\Child;
use App\Models\DailyLog;
use App\Models\Guardian;
use App\Models\SessionNote;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Setting::DEFAULTS as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@daycare.test'],
            [
                'name' => 'Admin Daycare',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'phone' => '081234567890',
                'is_active' => true,
            ],
        );

        $rina = User::query()->firstOrCreate(
            ['email' => 'rina@daycare.test'],
            [
                'name' => 'Kak Rina',
                'password' => Hash::make('password'),
                'role' => UserRole::Caregiver,
                'phone' => '081298765432',
                'is_active' => true,
            ],
        );

        $dewi = User::query()->firstOrCreate(
            ['email' => 'dewi@daycare.test'],
            [
                'name' => 'Kak Dewi',
                'password' => Hash::make('password'),
                'role' => UserRole::Caregiver,
                'phone' => '081355556666',
                'is_active' => true,
            ],
        );

        if (Child::query()->exists()) {
            return;
        }

        $sampleChildren = [
            [
                'name' => 'Budi Santoso',
                'nickname' => 'Budi',
                'birth_date' => now()->subYears(3)->subMonths(2)->format('Y-m-d'),
                'gender' => Gender::Male,
                'allergies' => 'Kacang tanah',
                'medical_notes' => 'Bawa inhaler ringan di tas.',
                'caregiver' => $rina,
                'guardian' => ['name' => 'Ibu Sari Santoso', 'relationship' => GuardianRelationship::Mother, 'phone' => '081211112222'],
                'pickup' => ['name' => 'Nenek Ratna', 'relationship' => 'Nenek', 'phone' => '081211119999'],
                'checked_in' => true,
            ],
            [
                'name' => 'Nadia Putri',
                'nickname' => 'Nadia',
                'birth_date' => now()->subYears(2)->subMonths(5)->format('Y-m-d'),
                'gender' => Gender::Female,
                'allergies' => null,
                'medical_notes' => null,
                'caregiver' => $rina,
                'guardian' => ['name' => 'Ayah Hendra', 'relationship' => GuardianRelationship::Father, 'phone' => '081233334444'],
                'pickup' => ['name' => 'Tante Maya', 'relationship' => 'Tante', 'phone' => '081233339999'],
                'checked_in' => true,
            ],
            [
                'name' => 'Raka Pratama',
                'nickname' => 'Raka',
                'birth_date' => now()->subYears(4)->format('Y-m-d'),
                'gender' => Gender::Male,
                'allergies' => 'Susu sapi',
                'medical_notes' => 'Minum susu soya yang dibawakan.',
                'caregiver' => $dewi,
                'guardian' => ['name' => 'Ibu Dinda Pratama', 'relationship' => GuardianRelationship::Mother, 'phone' => '081255556666'],
                'pickup' => null,
                'checked_in' => false,
            ],
            [
                'name' => 'Alya Zahra',
                'nickname' => 'Alya',
                'birth_date' => now()->subYear()->subMonths(8)->format('Y-m-d'),
                'gender' => Gender::Female,
                'allergies' => null,
                'medical_notes' => null,
                'caregiver' => $dewi,
                'guardian' => ['name' => 'Ibu Fitriani', 'relationship' => GuardianRelationship::Mother, 'phone' => '081277778888'],
                'pickup' => ['name' => 'Kakek Agus', 'relationship' => 'Kakek', 'phone' => '081277779999'],
                'checked_in' => false,
            ],
        ];

        foreach ($sampleChildren as $item) {
            $child = Child::query()->create([
                'name' => $item['name'],
                'nickname' => $item['nickname'],
                'birth_date' => $item['birth_date'],
                'gender' => $item['gender'],
                'allergies' => $item['allergies'],
                'medical_notes' => $item['medical_notes'],
                'caregiver_id' => $item['caregiver']->id,
                'is_active' => true,
            ]);

            Guardian::query()->create([
                'child_id' => $child->id,
                'name' => $item['guardian']['name'],
                'relationship' => $item['guardian']['relationship'],
                'phone' => $item['guardian']['phone'],
                'address' => 'Jl. Melati No. 12, Jakarta',
            ]);

            if ($item['pickup'] !== null) {
                AuthorizedPickup::query()->create([
                    'child_id' => $child->id,
                    'name' => $item['pickup']['name'],
                    'relationship' => $item['pickup']['relationship'],
                    'phone' => $item['pickup']['phone'],
                ]);
            }

            if ($item['checked_in']) {
                $token = Str::random(64);
                $session = CareSession::query()->create([
                    'child_id' => $child->id,
                    'caregiver_id' => $item['caregiver']->id,
                    'checked_in_at' => now()->subHours(2),
                    'checked_in_by' => $admin->id,
                    'pickup_code' => (string) random_int(10000, 99999),
                    'pickup_code_attempts' => 0,
                    'access_token_hash' => hash('sha256', $token),
                    'access_token_encrypted' => $token,
                    'status' => CareSessionStatus::Active,
                ]);

                DailyLog::query()->create([
                    'care_session_id' => $session->id,
                    'user_id' => $item['caregiver']->id,
                    'type' => DailyLogType::Meal,
                    'details' => [
                        'menu' => 'Sup ayam wortel & nasi lembut',
                        'portion' => 'habis',
                    ],
                    'note' => 'Makan lahap sekali hari ini!',
                    'logged_at' => now()->subHour(),
                ]);

                SessionNote::query()->create([
                    'care_session_id' => $session->id,
                    'sender_type' => NoteSenderType::Parent,
                    'recipient' => NoteRecipient::Caregiver,
                    'body' => 'Kak, hari ini tolong ingatkan minum air putih lebih sering ya.',
                ]);
            }
        }
    }
}
