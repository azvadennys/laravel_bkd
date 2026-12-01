<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $faker = Faker::create('id_ID');

        User::create([
            'name' => $faker->name,
            'email' => $faker->unique()->safeEmail,
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        for ($i = 0; $i < 5; $i++) {
            User::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('password'),
                'role' => 'operator',
                'is_active' => true,
            ]);
        }

        for ($i = 0; $i < 20; $i++) {
            User::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_active' => true,
            ]);
        }


        // Generate absensi data 
        $users = User::where('role', 'user')->get();

        foreach ($users as $user) {
            $absensiData = [];
            for ($j = 0; $j < 30; $j++) {
                $carbonDate = now()->subDays($j);

                if ($carbonDate->isWeekend()) {
                    continue;
                }

                $tanggal = $carbonDate->format('Y-m-d');
                $status = $faker->randomElement(['H', 'I', 'TK']);

                $absensiData[] = [
                    'user_id' => $user->id,
                    'tanggal' => $tanggal,
                    'status'  => $status,
                ];
            }

            Absensi::insert($absensiData);
        }
    }
}
