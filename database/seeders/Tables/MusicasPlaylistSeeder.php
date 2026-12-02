<?php
namespace Database\Seeders\Tables;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MusicasPlaylistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /**
         * Command :
         * artisan seed:generate --table-mode --tables=musicas,musicas_historico,musicas_playlist
         *
         */

        $dataTables = [
            [
                'data' => '2026-11-17',
                'id' => 2,
                'musicas' => '[4, 6]',
            ],
            [
                'data' => '2026-11-18',
                'id' => 4,
                'musicas' => '[4, 6, 5]',
            ],
            [
                'data' => '2026-11-18',
                'id' => 5,
                'musicas' => '[6, 5, 4]',
            ],
            [
                'data' => '2026-11-18',
                'id' => 6,
                'musicas' => '[4, 6, 5]',
            ]
        ];
        
        DB::table("musicas_playlist")->insert($dataTables);
    }
}