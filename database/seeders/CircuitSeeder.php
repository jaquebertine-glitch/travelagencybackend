<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsActivities;
use Illuminate\Database\Seeder;

/**
 * Circuits de plusieurs jours.
 * Données reprises des fichiers statiques du front Angular (src/app/data/tours.data.ts).
 * Idempotent : relancer le seeder met à jour les fiches existantes (clé : slug).
 */
class CircuitSeeder extends Seeder
{
    use SeedsActivities;

    public function run(): void
    {
        $this->seedActivities($this->activities());
    }

    /** @return array<int, array<string, mixed>> */
    private function activities(): array
    {
        return [
            [
                'type' => 'circuit',
                'slug' => 'forfait-3-jours',
                'sort_order' => 1,
                'name' => $this->t('Forfait 3 jours : Nord, Sud et Sud-Ouest', '3-day package: North, South and South-West'),
                'description' => $this->t('Un forfait pour découvrir l’île à votre rythme : trois journées privées consacrées au Nord, au Sud et au Sud-Ouest, avec transport en taxi ou minibus et prise en charge à l’hôtel. Les trois jours n’ont pas besoin d’être consécutifs : intercalez plages, sorties en mer ou détente entre deux visites.', 'A package to discover the island at your own pace: three private days dedicated to the North, South and South-West, with taxi or minibus transport and hotel pick-up. The three days do not need to be consecutive: fit in beach time, sea trips or relaxation between sightseeing days.'),
                'route' => [
                    $this->t('Nord', 'North'),
                    $this->t('Sud', 'South'),
                    $this->t('Sud-Ouest', 'South-West'),
                ],
                'tag' => $this->t('Terre', 'Land'),
                'days' => 3,
                'image' => 'https://images.pexels.com/photos/7836851/pexels-photo-7836851.jpeg?auto=compress&cs=tinysrgb&w=1000',
                'gallery' => [
                    'https://images.pexels.com/photos/7836851/pexels-photo-7836851.jpeg?auto=compress&cs=tinysrgb&w=1000',
                    'https://images.pexels.com/photos/7836851/pexels-photo-7836851.jpeg?auto=compress&cs=tinysrgb&w=700',
                    'https://images.pexels.com/photos/7836850/pexels-photo-7836850.jpeg?auto=compress&cs=tinysrgb&w=700',
                    'https://images.unsplash.com/flagged/photo-1587843734892-d18f1e98e17b?auto=format&fit=crop&q=70&w=1200',
                ],
                'price' => 396,
                'price_note' => $this->t('Tarif du forfait de 3 journées privées (site de référence)', 'Price of the 3 private days package (reference site)'),
                'categories' => [],
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('3 jours (environ 8 h chacun)', '3 days (about 8 h each)'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Circuit privé et flexible', 'Private, flexible tour'),
                    ],
                    [
                        'label' => $this->t('Transport', 'Transport'),
                        'value' => $this->t('Taxi ou minibus privé', 'Private taxi or minibus'),
                    ],
                    [
                        'label' => $this->t('Planification', 'Scheduling'),
                        'value' => $this->t('Jours non consécutifs possibles', 'Days need not be consecutive'),
                    ],
                ],
                'highlights' => [
                    $this->t('Trois régions en trois journées : Nord, Sud, Sud-Ouest', 'Three regions in three days: North, South, South-West'),
                    $this->t('Rythme libre : passez plus de temps là où vous le souhaitez, ou sautez un arrêt', 'Free pace: spend more time where you like, or skip a stop'),
                    $this->t('Option : nage avec les dauphins sauvages (partie partagée, sauf mise à niveau privée)', 'Optional wild dolphin swim add-on (shared unless upgraded to private)'),
                    $this->t('Idéal pour une première découverte de l’île', 'A great first overview of the island'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Jour 1 · Le Nord', 'Day 1 · The North'),
                        'text' => $this->t('Jardin botanique de Pamplemousses, Port-Louis, Marché Central, Caudan Waterfront et L’Aventure du Sucre : jardins, histoire du sucre, marchés et vie de la capitale.', 'Pamplemousses Botanical Garden, Port Louis, the Central Market, Caudan Waterfront and L’Aventure du Sucre: gardens, sugar heritage, markets and capital-city life.'),
                    ],
                    [
                        'title' => $this->t('Jour 2 · Le Sud', 'Day 2 · The South'),
                        'text' => $this->t('Usine de thé de Bois Chéri, parc naturel La Vanille, Gris Gris, La Roche qui Pleure et points de vue sur la côte sauvage du sud.', 'Bois Chéri Tea Factory, La Vanille Nature Park, Gris Gris, La Roche qui Pleure and viewpoints along the wild south coast.'),
                    ],
                    [
                        'title' => $this->t('Jour 3 · Le Sud-Ouest', 'Day 3 · The South-West'),
                        'text' => $this->t('Trou aux Cerfs, Grand Bassin, parc national des Gorges de la Rivière Noire, chutes d’Alexandra, cascade de Chamarel et Terre des Sept Couleurs.', 'Trou aux Cerfs, Grand Bassin, Black River Gorges National Park, Alexandra Falls, Chamarel Waterfall and the Seven Coloured Earth.'),
                    ],
                ],
                'included' => [
                    $this->t('Transport privé en taxi ou minibus', 'Private taxi or minibus transport'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Itinéraire régional pour chaque journée', 'Regional itinerary for each day'),
                ],
                'excluded' => [
                    $this->t('Frais d’entrée aux sites (Chamarel, etc.)', 'Entrance fees (Chamarel, etc.)'),
                    $this->t('Repas', 'Meals'),
                    $this->t('Dépenses personnelles', 'Personal expenses'),
                ],
                'notes' => [
                    $this->t('Les jours de visite peuvent être espacés pour laisser place à la plage ou aux sorties en mer.', 'Tour days can be spread out to leave room for beach time or sea trips.'),
                    $this->t('Le Grand Bassin peut ne pas être accessible en février ou mars (pèlerinage de Maha Shivaratree).', 'Grand Bassin may not be accessible in February or March (Maha Shivaratree pilgrimage).'),
                ],
            ],
        ];
    }
}
