<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Catalogue complet : catégories, circuits et excursions.
 * L'ordre compte : les catégories doivent exister avant les activités.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            CircuitSeeder::class,
            LandExcursionSeeder::class,
            DolphinExcursionSeeder::class,
            SeaExcursionSeeder::class,
        ]);
    }
}
