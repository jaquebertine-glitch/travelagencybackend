<?php

namespace Database\Seeders;

use App\Models\Category;
use Database\Seeders\Concerns\SeedsActivities;
use Illuminate\Database\Seeder;

/**
 * Catégories d'excursions (menu du site).
 * Données reprises du front Angular (CATEGORIES dans tours.data.ts).
 */
class CategorySeeder extends Seeder
{
    use SeedsActivities;

    public function run(): void
    {
        $categories = [
            ['terrestres', $this->t('Excursions terrestres', 'Land excursions')],
            ['en-mer', $this->t('Excursions en mer', 'Sea excursions')],
            ['dauphins', $this->t('Nage avec dauphins', 'Swimming with dolphins')],
            ['baleines', $this->t('Baleines', 'Whale watching')],
            ['ile-aux-cerfs', $this->t('Île aux Cerfs', 'Île aux Cerfs')],
            ['tortues', $this->t('Tortues géantes', 'Giant turtles')],
            ['exclusives', $this->t('Activités exclusives', 'Exclusive activities')],
            ['tout-compris', $this->t('Tours tout compris', 'All-inclusive tours')],
            ['snorkeling', $this->t('Snorkeling', 'Snorkelling')],
            ['randonnee', $this->t('Randonnée', 'Hiking')],
            ['marche-sous-marine', $this->t('Marche sous-marine', 'Underwater walk')],
        ];

        foreach ($categories as $index => [$slug, $label]) {
            Category::updateOrCreate(
                ['slug' => $slug],
                ['label' => $label, 'sort_order' => $index + 1],
            );
        }
    }
}
