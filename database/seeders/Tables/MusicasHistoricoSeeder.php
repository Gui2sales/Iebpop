<?php
namespace Database\Seeders\Tables;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MusicasHistoricoSeeder extends Seeder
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
            
        ];
        
        DB::table("musicas_historico")->insert($dataTables);
    }
}