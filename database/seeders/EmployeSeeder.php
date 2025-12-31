<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employe;
use Illuminate\Support\Facades\DB; // N'oubliez pas l'import
use Carbon\Carbon;

class EmployeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ajout le code dans la colonne pointages.code_pointage
        /*DB::table('pointages')
            ->update([
            'code_pointage' => DB::raw("
                CASE
                    WHEN strftime('%w', date_pointage) = '0' THEN '03'
                    ELSE '98'
                END
            ")
        ]);*/

         // Employe::factory()->count(10)->create();
        // 1. Définir les dates de début et de fin
        $start = Carbon::create(2025, 10, 21); // 21 octobre 2025
        $end = Carbon::create(2025, 11, 26);   // 26 novembre 2025

        /*
        while ($start->lte($end)){
            
            DB::table('pointages')->insert([
                'employe_id' => 3,
                'date_pointage' => $start->toDateString(),
                'code_pointage' => DB::raw("
                    CASE
                        WHEN strftime('%w', date_pointage) = '0' THEN '03'
                        ELSE '98'
                    END
                "),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $start->addDay();
        }
        */
        $now = now();
        $rows = [];
        $libelle = ['erere','JOURS OUVRABLES', 'CONGÉ', 'GRATIFICATION', 'DIMANCHE', 
        'C. DIM ET J.F', 'FIN CARRIЀRE', 'PRÉAVIS', 'RP', 'INDEMNITÉ DE LOGEMENT', 
        'PRIME ENERGETIQUE', 'JOUR FERIÉ NON PRESTÉ', 'JOUR FERIÉ PRESTÉ',
        'ABSENCE NON AUTORISÉE', 'ABSENCE AUTORISÉE'];

        for ($i = 1; $i < 15; $i++) {
            $rows[] = [
                'libelle'    => $libelle[$i],
                'ordre'      => $i,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('rubriques')->insert($rows);

    }
}
