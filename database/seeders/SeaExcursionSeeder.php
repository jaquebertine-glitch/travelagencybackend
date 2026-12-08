<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsActivities;
use Illuminate\Database\Seeder;

/**
 * Sorties en mer : Île aux Cerfs, tortues, snorkeling, marche sous-marine.
 * Données reprises des fichiers statiques du front Angular (src/app/data/tours.data.ts).
 * Idempotent : relancer le seeder met à jour les fiches existantes (clé : slug).
 */
class SeaExcursionSeeder extends Seeder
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
                'type' => 'excursion',
                'slug' => 'ile-aux-cerfs-catamaran',
                'sort_order' => 8,
                'name' => $this->t('Île aux Cerfs en catamaran', 'Île aux Cerfs catamaran cruise'),
                'description' => $this->t('Une journée de navigation tranquille dans les lagons de la côte est, avec la cascade de Grand River Sud-Est, baignade et snorkeling, barbecue et boissons à bord, puis temps libre sur l’Île aux Cerfs.', 'A relaxed day sailing through the east coast lagoons, with the Grand River South East waterfall, swimming and snorkelling, a BBQ lunch and drinks on board, then free time on Île aux Cerfs.'),
                'place' => $this->t('Côte est, Trou d’Eau Douce', 'East coast, Trou d’Eau Douce'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7450373/pexels-photo-7450373.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 206,
                'slots' => ['09:00'],
                'categories' => ['ile-aux-cerfs', 'en-mer'],
                'primary_category' => 'ile-aux-cerfs',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('7 h (9 h – 16 h)', '7 hours (9am – 4pm)'),
                    ],
                    [
                        'label' => $this->t('Départ', 'Start'),
                        'value' => $this->t('Trou d’Eau Douce, côte est', 'Trou d’Eau Douce, east coast'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Croisière en catamaran', 'Catamaran cruise'),
                    ],
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Couples, lunes de miel, familles, groupes', 'Couples, honeymooners, families, groups'),
                    ],
                ],
                'highlights' => [
                    $this->t('Navigation dans les lagons turquoise de la côte est', 'Sailing through the turquoise east coast lagoons'),
                    $this->t('Cascade de Grand River Sud-Est (GRSE)', 'Grand River South East Waterfall (GRSE)'),
                    $this->t('Plages de sable blanc de l’Île aux Cerfs', 'White sandy beaches of Île aux Cerfs'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Navigation dans les lagons', 'Lagoon sailing'),
                        'text' => $this->t('Vues sur la côte, musique tropicale et ambiance détendue à bord.', 'Coastal views, tropical music and a relaxed atmosphere on board.'),
                    ],
                    [
                        'title' => $this->t('Cascade GRSE', 'GRSE Waterfall'),
                        'text' => $this->t('Visite d’une rivière bordée de végétation tropicale ; singes et roussettes parfois visibles.', 'A visit to a river lined with tropical vegetation; monkeys and fruit bats can sometimes be spotted.'),
                    ],
                    [
                        'title' => $this->t('Baignade et snorkeling', 'Swimming and snorkelling'),
                        'text' => $this->t('Arrêts dans des zones de récif : poissons tropicaux et coraux.', 'Stops in reef areas: tropical fish and coral.'),
                    ],
                    [
                        'title' => $this->t('Barbecue à bord', 'BBQ lunch on board'),
                        'text' => $this->t('Poisson ou poulet grillé, salades, pain à l’ail, fruits tropicaux et boissons.', 'Grilled fish or chicken, salads, garlic bread, tropical fruit and drinks.'),
                    ],
                    [
                        'title' => $this->t('Temps libre sur l’île', 'Free time on the island'),
                        'text' => $this->t('Plage, baignade, balade ; activités nautiques en option sur place.', 'Beach, swimming, walking; optional water sports on the island.'),
                    ],
                ],
                'included' => [
                    $this->t('Croisière en catamaran', 'Catamaran cruise'),
                    $this->t('Barbecue et boissons (eau, softs, jus, bière, rhum, vin)', 'BBQ lunch and drinks (water, soft drinks, juices, beer, rum, wine)'),
                    $this->t('Prise en charge et retour privés à l’hôtel', 'Private hotel pick-up and drop-off'),
                ],
                'excluded' => [
                    $this->t('Activités nautiques optionnelles sur l’île (parachute ascensionnel, bouée tractée, marche sous-marine…)', 'Optional water sports on the island (parasailing, tube rides, undersea walk…)'),
                ],
                'notes' => [
                    $this->t('Le catamaran est plus lent et plus tranquille que le speedboat.', 'The catamaran is slower and more relaxed than the speedboat.'),
                ],
                'bring' => [
                    $this->t('Maillot de bain, serviette et sandales', 'Swimwear, towel and sandals'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Étui étanche pour téléphone ou appareil photo', 'Waterproof camera or phone case'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'ile-aux-cerfs-speedboat',
                'sort_order' => 9,
                'name' => $this->t('Île aux Cerfs en speedboat', 'Île aux Cerfs speedboat excursion'),
                'description' => $this->t('La version rapide et dynamique : transferts en speedboat pour explorer davantage du lagon du sud-est, avec la cascade GRSE, barbecue et boissons, baignade et temps de plage sur l’Île aux Cerfs.', 'The faster, more active version: speedboat transfers to explore more of the south-east lagoon, with the GRSE waterfall, a BBQ lunch and drinks, swimming and beach time on Île aux Cerfs.'),
                'place' => $this->t('Côte est, Trou d’Eau Douce', 'East coast, Trou d’Eau Douce'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7836849/pexels-photo-7836849.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 198,
                'private_price' => 555,
                'categories' => ['ile-aux-cerfs', 'en-mer'],
                'primary_category' => 'ile-aux-cerfs',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('6 h', '6 hours'),
                    ],
                    [
                        'label' => $this->t('Départ', 'Start'),
                        'value' => $this->t('Trou d’Eau Douce, côte est', 'Trou d’Eau Douce, east coast'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Speedboat ; option 100 % privée', 'Speedboat; fully private option'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Hôtel', 'Your hotel'),
                    ],
                ],
                'highlights' => [
                    $this->t('Transferts rapides entre les sites du lagon', 'Quick transfers between lagoon attractions'),
                    $this->t('Cascade de Grand River Sud-Est', 'Grand River South East Waterfall'),
                    $this->t('Déjeuner et boissons inclus, avec temps de plage', 'Lunch and drinks included, with beach time'),
                    $this->t('Singes et roussettes parfois visibles près de la cascade', 'Monkeys and fruit bats can sometimes be spotted near the waterfall'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Traversée en speedboat', 'Speedboat crossing'),
                        'text' => $this->t('Croisière dans le lagon jusqu’à l’Île aux Cerfs.', 'Lagoon cruising to Île aux Cerfs.'),
                    ],
                    [
                        'title' => $this->t('Cascade GRSE', 'GRSE Waterfall'),
                        'text' => $this->t('Escale dans le cadre naturel de Grand River Sud-Est.', 'A stop in the natural setting of Grand River South East.'),
                    ],
                    [
                        'title' => $this->t('Barbecue et plage', 'BBQ lunch and beach'),
                        'text' => $this->t('Déjeuner, baignade et temps libre sur l’île.', 'Lunch, swimming and free time on the island.'),
                    ],
                ],
                'included' => [
                    $this->t('Transferts en speedboat', 'Speedboat transfers'),
                    $this->t('Barbecue et boissons', 'BBQ lunch and drinks'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                ],
                'excluded' => [
                    $this->t('Activités nautiques optionnelles sur l’île', 'Optional water sports on the island'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'ile-aux-cerfs-multi-iles',
                'sort_order' => 10,
                'name' => $this->t('Excursion 5 îles avec Île aux Cerfs', '5 Islands excursion including Île aux Cerfs'),
                'description' => $this->t('Une journée d’îles en îles dans un lagon cristallin, avec snorkeling sur des sites coralliens, histoire et nature, puis barbecue fraîchement préparé sur l’Île aux Cerfs.', 'A day hopping between islands across a crystal-clear lagoon, with snorkelling at coral sites, history and nature, followed by a freshly prepared barbecue on Île aux Cerfs.'),
                'place' => $this->t('Côte sud-est, lagon', 'South-east coast, lagoon'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7450373/pexels-photo-7450373.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 232,
                'private_price' => 655,
                'categories' => ['en-mer', 'ile-aux-cerfs', 'snorkeling'],
                'primary_category' => 'en-mer',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('6 h', '6 hours'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Tout compris ; option 100 % privée', 'All inclusive; fully private option'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Hôtel', 'Your hotel'),
                    ],
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Curieux de nature et d’histoire, familles, couples', 'Nature and history fans, families, couples'),
                    ],
                ],
                'highlights' => [
                    $this->t('5 îles au large des côtes sud-est et est, dont l’Île aux Cerfs', '5 islands off the south-east and east coasts, including Île aux Cerfs'),
                    $this->t('Snorkeling sur des sites de récif', 'Snorkelling at reef sites'),
                    $this->t('Barbecue sur l’Île aux Cerfs', 'Barbecue on Île aux Cerfs'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Île aux Aigrettes', 'Île aux Aigrettes'),
                        'text' => $this->t('Arrêt à proximité de cette réserve naturelle.', 'A stop near this nature reserve.'),
                    ],
                    [
                        'title' => $this->t('Île au Phare et Île de la Passe', 'Lighthouse Island and Île de la Passe'),
                        'text' => $this->t('Îlots chargés d’histoire dans le lagon.', 'Islets rich in history in the lagoon.'),
                    ],
                    [
                        'title' => $this->t('Snorkeling sur le récif', 'Reef snorkelling'),
                        'text' => $this->t('Poissons tropicaux et formations coralliennes.', 'Tropical fish and coral formations.'),
                    ],
                    [
                        'title' => $this->t('Barbecue sur l’Île aux Cerfs', 'Barbecue on Île aux Cerfs'),
                        'text' => $this->t('Déjeuner puis temps de plage.', 'Lunch, then beach time.'),
                    ],
                ],
                'included' => [
                    $this->t('Excursion en bateau', 'Boat excursion'),
                    $this->t('Déjeuner et boissons', 'Lunch and drinks'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'tortues-geantes-nord',
                'sort_order' => 14,
                'name' => $this->t('Snorkeling avec les tortues et le Nord', 'Snorkelling with giant turtles and the North'),
                'description' => $this->t('Une sortie en bateau depuis la côte nord-ouest pour nager avec les tortues géantes dans l’océan Indien, puis une visite du Nord : l’Église rouge, le jardin de Pamplemousses et Port-Louis.', 'A boat ride from the north-west coast to snorkel with giant turtles in the Indian Ocean, followed by a tour of the North: the Red Church, Pamplemousses Garden and Port Louis.'),
                'place' => $this->t('Côte nord-ouest, Église rouge, Pamplemousses, Port-Louis', 'North-west coast, Red Church, Pamplemousses, Port Louis'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7450373/pexels-photo-7450373.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 178,
                'private_price' => 329,
                'categories' => ['tortues', 'snorkeling'],
                'primary_category' => 'tortues',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Jusqu’à 8 h', 'Up to 8 hours'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Privé, sauf la partie nage avec les tortues ; option 100 % privée', 'Private except for the turtle swim; fully private option'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                    [
                        'label' => $this->t('Option privée', 'Private option'),
                        'value' => $this->t('Bateau privé, snorkeling inclus', 'Private boat, snorkelling included'),
                    ],
                ],
                'highlights' => [
                    $this->t('Sortie en bateau depuis la côte nord-ouest', 'A boat ride from the north-west coast'),
                    $this->t('Snorkeling avec les tortues géantes dans l’océan Indien', 'Snorkelling with giant turtles in the Indian Ocean'),
                    $this->t('Photos devant Notre-Dame Auxiliatrice (l’Église rouge)', 'Photos at Notre Dame Auxiliatrice (the Red Church)'),
                    $this->t('Jardin botanique de Pamplemousses et Port-Louis', 'Pamplemousses Botanical Garden and Port Louis'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Snorkeling avec les tortues', 'Snorkelling with giant turtles'),
                        'text' => $this->t('Départ en bateau depuis la côte nord-ouest.', 'Boat departure from the north-west coast.'),
                    ],
                    [
                        'title' => $this->t('Notre-Dame Auxiliatrice', 'Notre Dame Auxiliatrice (Red Church)'),
                        'text' => $this->t('Arrêt photo devant l’église rouge.', 'A photo stop at the red church.'),
                    ],
                    [
                        'title' => $this->t('Pamplemousses et Port-Louis', 'Pamplemousses and Port Louis'),
                        'text' => $this->t('Jardin botanique, puis la capitale.', 'The botanical garden, then the capital.'),
                    ],
                ],
                'included' => [
                    $this->t('Sortie en bateau et snorkeling avec les tortues', 'Boat trip and snorkelling with turtles'),
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                ],
                'notes' => [
                    $this->t('Tarif privé : bateau privé pour la nage avec les tortues, en plus du tour privé du Nord.', 'Private price: a private boat for the turtle swim, in addition to the private North tour.'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'tortues-4-plages-nord',
                'sort_order' => 15,
                'name' => $this->t('Snorkeling avec les tortues et 4 plages du Nord', 'Snorkelling with giant turtles and 4 northern beaches'),
                'description' => $this->t('Snorkeling avec les tortues géantes depuis un bateau parti de la côte nord-ouest, puis une journée sur jusqu’à 4 belles plages du nord de l’île.', 'Snorkelling with giant turtles from a boat leaving the north-west coast, followed by a day visiting up to 4 stunning beaches in the north of the island.'),
                'place' => $this->t('Côte nord-ouest, plages du Nord', 'North-west coast, northern beaches'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7836849/pexels-photo-7836849.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 178,
                'categories' => ['tortues', 'snorkeling'],
                'primary_category' => 'tortues',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Jusqu’à 8 h', 'Up to 8 hours'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Privé, sauf la partie nage avec les tortues', 'Private except for the turtle swim'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                ],
                'highlights' => [
                    $this->t('Sortie en bateau depuis la côte nord-ouest', 'A boat ride from the north-west coast'),
                    $this->t('Snorkeling avec les tortues géantes', 'Snorkelling with giant turtles'),
                    $this->t('Jusqu’à 4 plages du nord', 'Up to 4 northern beaches'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Snorkeling avec les tortues', 'Snorkelling with giant turtles'),
                        'text' => $this->t('Sortie en bateau depuis la côte nord-ouest.', 'A boat trip from the north-west coast.'),
                    ],
                    [
                        'title' => $this->t('Plages du Nord', 'Northern beaches'),
                        'text' => $this->t('Jusqu’à 4 plages, en véhicule privé.', 'Up to 4 beaches, by private vehicle.'),
                    ],
                ],
                'included' => [
                    $this->t('Sortie en bateau et snorkeling', 'Boat trip and snorkelling'),
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'sud-blue-bay-snorkeling',
                'sort_order' => 16,
                'name' => $this->t('Tour du Sud : Blue Bay en bateau à fond de verre, snorkeling et rhum', 'South day tour with Blue Bay glass bottom boat, snorkelling and rum tasting'),
                'description' => $this->t('Explorez le parc marin de Blue Bay, sans doute le meilleur site de snorkeling de Maurice, en bateau à fond de verre, puis visitez la réserve naturelle de La Vanille avec une dégustation de rhum.', 'Explore Blue Bay Marine Park, arguably the best snorkelling location in Mauritius, by glass bottom boat, then visit La Vanille Nature Reserve and enjoy a rum tasting.'),
                'place' => $this->t('Blue Bay, La Vanille', 'Blue Bay, La Vanille'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7836849/pexels-photo-7836849.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 169,
                'categories' => ['snorkeling', 'terrestres'],
                'primary_category' => 'snorkeling',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Jusqu’à 8 h', 'Up to 8 hours'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Visite privée avec chauffeur', 'Private tour with driver'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                ],
                'highlights' => [
                    $this->t('Parc marin de Blue Bay en bateau à fond de verre', 'Blue Bay Marine Park by glass bottom boat'),
                    $this->t('Poissons tropicaux colorés et formations coralliennes en snorkeling', 'Colourful tropical fish and diverse coral formations while snorkelling'),
                    $this->t('Réserve naturelle de La Vanille et dégustation de rhum', 'La Vanille Nature Reserve and a rum tasting'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Blue Bay', 'Blue Bay Marine Park'),
                        'text' => $this->t('Bateau à fond de verre, puis snorkeling dans le parc marin.', 'Glass bottom boat, then snorkelling in the marine park.'),
                    ],
                    [
                        'title' => $this->t('La Vanille', 'La Vanille Nature Reserve'),
                        'text' => $this->t('Visite de la réserve et dégustation de rhum.', 'A visit to the reserve and a rum tasting.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Bateau à fond de verre et snorkeling à Blue Bay', 'Glass bottom boat and snorkelling at Blue Bay'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'marche-sous-marine-nord',
                'sort_order' => 18,
                'name' => $this->t('Marche sous-marine et plages du Nord', 'Underwater sea walk and northern beaches'),
                'description' => $this->t('Marchez au fond de la mer coiffé d’un casque qui permet de respirer, puis profitez des plages du Nord, avec transport depuis votre hôtel. Le temps passé sous l’eau est d’environ 10 à 12 minutes.', 'Walk on the seabed wearing a helmet that lets you breathe, then enjoy the beaches of the North, with transportation from your hotel. Time spent underwater is about 10–12 minutes.'),
                'place' => $this->t('Nord de l’île', 'North of the island'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7450260/pexels-photo-7450260.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 211,
                'categories' => ['marche-sous-marine', 'en-mer'],
                'primary_category' => 'marche-sous-marine',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('8 h', '8 hours'),
                    ],
                    [
                        'label' => $this->t('Sous l’eau', 'Underwater'),
                        'value' => $this->t('Environ 10 à 12 minutes', 'About 10–12 minutes'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                ],
                'highlights' => [
                    $this->t('La célèbre marche sous-marine, au fond de la mer', 'The famous underwater sea walk on the seabed'),
                    $this->t('Casque pour respirer sans savoir plonger', 'A helmet to breathe, no diving skills needed'),
                    $this->t('Plages du Nord et transport depuis l’hôtel', 'Northern beaches and hotel transportation'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Marche sous-marine', 'Underwater sea walk'),
                        'text' => $this->t('Briefing, puis marche sur le fond avec casque (environ 10 à 12 minutes).', 'A briefing, then a walk on the seabed with a helmet (about 10–12 minutes).'),
                    ],
                    [
                        'title' => $this->t('Plages du Nord', 'Northern beaches'),
                        'text' => $this->t('Détente sur les plages du nord de l’île.', 'Relaxing on the beaches of the north.'),
                    ],
                ],
                'included' => [
                    $this->t('Marche sous-marine avec casque', 'Underwater sea walk with helmet'),
                    $this->t('Transport, prise en charge et retour à l’hôtel', 'Transportation, hotel pick-up and drop-off'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'tout-compris-tortues-nord',
                'sort_order' => 22,
                'name' => $this->t('Tout compris : tortues et Nord, avec déjeuner local et entrées', 'All inclusive: turtles and North day tour with local lunch and entrance fees'),
                'description' => $this->t('Une journée complète en véhicule climatisé avec déjeuner mauricien local et droits d’entrée inclus : snorkeling avec les tortues géantes, Église rouge et jardin botanique de Pamplemousses.', 'A full day in an air-conditioned vehicle with a local Mauritian lunch and entrance fees included: snorkelling with giant turtles, the Red Church and Pamplemousses Garden.'),
                'place' => $this->t('Côte nord-ouest, Pamplemousses', 'North-west coast, Pamplemousses'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7836850/pexels-photo-7836850.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 208,
                'categories' => ['tout-compris', 'tortues', 'snorkeling'],
                'primary_category' => 'tout-compris',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Jusqu’à 8 h', 'Up to 8 hours'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Privé, sauf la partie nage avec les tortues', 'Private except for the swimming with giant turtles'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                ],
                'highlights' => [
                    $this->t('Déjeuner mauricien local et droits d’entrée inclus', 'Local Mauritian lunch and entrance fees included'),
                    $this->t('Snorkeling avec les tortues géantes', 'Snorkelling with giant turtles'),
                    $this->t('Église rouge et jardin de Pamplemousses', 'The Red Church and Pamplemousses Garden'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Tortues géantes', 'Giant turtles'),
                        'text' => $this->t('Snorkeling en mer depuis la côte nord-ouest.', 'Snorkelling at sea from the north-west coast.'),
                    ],
                    [
                        'title' => $this->t('Église rouge et Pamplemousses', 'Red Church and Pamplemousses'),
                        'text' => $this->t('Arrêt photo, puis jardin botanique.', 'A photo stop, then the botanical garden.'),
                    ],
                    [
                        'title' => $this->t('Déjeuner local', 'Local lunch'),
                        'text' => $this->t('Repas mauricien inclus.', 'Mauritian meal included.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Déjeuner mauricien local', 'Local Mauritian lunch'),
                    $this->t('Droits d’entrée', 'Entrance fees'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
        ];
    }
}
