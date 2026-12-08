<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(\Database\Seeders\Tables\MusicasSeeder::class);
        $this->call(\Database\Seeders\Tables\MusicasHistoricoSeeder::class);
        $this->call(\Database\Seeders\Tables\MusicasPlaylistSeeder::class);
    }
}
