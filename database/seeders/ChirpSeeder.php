<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class ChirpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::count() < 3 ? [
            User::create([
                'name' => 'あゆみ',
                'email' => 'ayumi@example.com',
                'password' => bcrypt('password'),
            ]),
            User::create([
                'name' => 'ばばさん',
                'email' => 'baba@example.com',
                'password' => bcrypt('password'),
            ]),
            User::create([
                'name' => '栗栖',
                'email' => 'kurisu@example.com',
                'password' => bcrypt('password'),
            ])
        ] : User::take(3)->get();

        $chirps = [
            'こんにちは、世界！',
            'Laravelよくわからん', 
            'クリスマスまであと少し',
            'もういくつ寝るとお正月',
            'サボるドアラとつば九郎',
            '食べるスターマン'
        ];

        foreach ($chirps as $chirp) {
            $users->random()->chirps()->create([
                'message' => $chirp,
                'created_at' => now()->subMinutes(rand(5, 1440)),
            ]);
        }

        
    }
}
