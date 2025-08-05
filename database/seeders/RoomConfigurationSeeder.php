<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Room;
use Illuminate\Support\Facades\DB;

class RoomConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nonaktifkan foreign key checks untuk truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Kosongkan tabel sebelum seeding
        DB::table('room_relations')->truncate();

        // Hapus hanya room konfigurasi, bukan yang fisik jika ada
        Room::whereIn('name', ['Combined 2+3', 'Combined 5+6', 'Ballroom'])->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Definisikan dan pastikan semua ruangan (fisik & gabungan) ada
        $rooms = [
            // Fisik
            'Amaris 2' => ['capacity' => 20, 'type' => 'physical'],
            'Amaris 3' => ['capacity' => 20, 'type' => 'physical'],
            'Amaris 5' => ['capacity' => 20, 'type' => 'physical'],
            'Amaris 6' => ['capacity' => 20, 'type' => 'physical'],
            // Gabungan
            'Combined 2+3' => ['capacity' => 40, 'type' => 'combined'],
            'Combined 5+6' => ['capacity' => 40, 'type' => 'combined'],
            'Ballroom' => ['capacity' => 80, 'type' => 'combined'],
        ];

        $roomModels = [];
        foreach ($rooms as $name => $details) {
            $roomModels[$name] = Room::firstOrCreate(
                ['name' => $name],
                ['capacity' => $details['capacity'], 'is_available' => true] // asumsikan ada 'is_available'
            );
        }

        // 2. Definisikan relasi
        $relations = [
            'Combined 2+3' => ['Amaris 2', 'Amaris 3'],
            'Combined 5+6' => ['Amaris 5', 'Amaris 6'],
            'Ballroom' => ['Amaris 2', 'Amaris 3', 'Amaris 5', 'Amaris 6'],
        ];

        // 3. Isi tabel room_relations
        foreach ($relations as $parentName => $components) {
            $parentRoom = $roomModels[$parentName];
            foreach ($components as $componentName) {
                $componentRoom = $roomModels[$componentName];
                DB::table('room_relations')->insert([
                    'parent_room_id' => $parentRoom->id,
                    'component_room_id' => $componentRoom->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('Room configurations and relations seeded successfully!');
    }
}
