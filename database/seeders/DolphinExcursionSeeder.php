<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsActivities;
use Illuminate\Database\Seeder;

/**
 * Nage avec les dauphins et observation des baleines.
 * Données reprises des fichiers statiques du front Angular (src/app/data/tours.data.ts).
 * Idempotent : relancer le seeder met à jour les fiches existantes (clé : slug).
 */
class DolphinExcursionSeeder extends Seeder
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
                'slug' => 'dauphins-volcans',
                'sort_order' => 5,
                'name' => $this->t('Dauphins et merveilles volcaniques', 'Dolphins & Mauritius Volcanic Wonders'),
                'description' => $this->t('Une journée complète sans stress : nage avec les dauphins sauvages le matin en pleine mer, puis volcan endormi, lac de cratère, gorges, cascades et Terre des Sept Couleurs, en véhicule climatisé avec chauffeur.', 'A stress-free full day: swimming with wild dolphins in the open sea in the morning, then a dormant volcano, a crater lake, gorges, waterfalls and the Seven Coloured Earth, in an air-conditioned vehicle with a friendly driver.'),
                'place' => $this->t('Tamarin Bay, Trou aux Cerfs, Chamarel', 'Tamarin Bay, Trou aux Cerfs, Chamarel'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7450260/pexels-photo-7450260.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 204,
                'private_price' => 549,
                'price_note' => $this->t('Tarif relevé pour le 5 décembre 2026', 'Price shown for 5 December 2026'),
                'slots' => ['07:30'],
                'categories' => ['dauphins', 'terrestres'],
                'primary_category' => 'dauphins',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Jusqu’à 8 h', 'Up to 8 hours'),
                    ],
                    [
                        'label' => $this->t('Départ', 'Start'),
                        'value' => $this->t('07:30 sur la côte ouest (prise en charge entre 5 h 30 et 6 h 30)', '7:30 am on the west coast (pick-up typically 5:30–6:30 am)'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Privé, sauf la partie nage avec les dauphins', 'Private, except for the swimming with wild dolphins'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                ],
                'highlights' => [
                    $this->t('Rencontre de 2 h 30 avec les dauphins sauvages en pleine mer', 'A 2.5-hour encounter with wild dolphins in the open sea'),
                    $this->t('Promenade autour du cratère du Trou aux Cerfs et vue panoramique', 'A stroll around the Trou aux Cerfs crater with panoramic views'),
                    $this->t('Grand Bassin et temples hindous autour du lac sacré', 'Grand Bassin and the Hindu temples around the sacred lake'),
                    $this->t('Gorges de la Rivière Noire, chutes d’Alexandra, Chamarel', 'Black River Gorges, Alexandra Falls, Chamarel'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Nage avec les dauphins sauvages', 'Swimming with wild dolphins'),
                        'text' => $this->t('Briefing par les skippers à bord du speedboat, puis cap sur Tamarin Bay. Les skippers vous accompagnent dans l’eau à votre tour. Selon le temps restant, arrêt à The Aquarium (corail et poissons tropicaux).', 'A briefing from the skippers aboard the speedboat, then on to Tamarin Bay. Skippers accompany you in the water when it is your turn. Depending on time left, a stop at The Aquarium (coral and tropical fish).'),
                    ],
                    [
                        'title' => $this->t('Trou aux Cerfs', 'Trou aux Cerfs'),
                        'text' => $this->t('Vue à 360° depuis ce volcan endormi d’environ 600 m, par temps clair.', '360° views from this dormant volcano of around 600 m, on clear days.'),
                    ],
                    [
                        'title' => $this->t('Mare-aux-Vacoas et Grand Bassin', 'Mare-aux-Vacoas and Grand Bassin'),
                        'text' => $this->t('Le plus grand réservoir de l’île, puis le lac de cratère sacré pour les hindous, la statue de Shiva et le plus haut temple.', 'The island’s largest reservoir, then the crater lake sacred to Hindus, the Shiva statue and the highest temple.'),
                    ],
                    [
                        'title' => $this->t('Gorges de la Rivière Noire', 'Black River Gorges National Park'),
                        'text' => $this->t('Traversée du parc et de la Plaine des Champagnes, arrêt aux chutes et au point de vue d’Alexandra.', 'Drive through the park and Plaine des Champagnes, stopping at Alexandra Falls and viewpoint.'),
                    ],
                    [
                        'title' => $this->t('Chamarel', 'Chamarel'),
                        'text' => $this->t('Les sept dunes colorées, la cascade de Chamarel et l’enclos des tortues géantes.', 'The seven coloured dunes, Chamarel Falls and the giant tortoise pens.'),
                    ],
                ],
                'included' => [
                    $this->t('Rencontre de 2 h 30 avec les dauphins sauvages en pleine mer', 'A 2.5-hour encounter with wild dolphins in the open sea'),
                    $this->t('Snorkeling près du récif (équipement fourni)', 'Snorkelling near the coral reef (gear provided)'),
                    $this->t('Chauffeur qualifié et licencié', 'Fully licensed, qualified driver'),
                    $this->t('Taxi, minibus ou car climatisé et assuré', 'Air-conditioned and insured taxi, minibus or coach'),
                    $this->t('Transfert privé aller-retour depuis l’hôtel', 'Private transfer to and from your hotel'),
                    $this->t('Temps d’attente et frais de parking', 'Waiting time and parking fees'),
                ],
                'excluded' => [
                    $this->t('Droit d’entrée à Chamarel (vous pouvez l’ignorer)', 'Chamarel entrance fee (you can skip it)'),
                    $this->t('Déjeuner et snacks', 'Lunch or snacks'),
                ],
                'notes' => [
                    $this->t('Partie dauphins déconseillée aux femmes enceintes ; enfants de moins de 12 ans accompagnés.', 'The dolphin portion is not recommended for pregnant women; children under 12 must be accompanied.'),
                    $this->t('Dauphins vus dans plus de 90 % des cas. Sinon, une seconde sortie en bateau est offerte (transport non inclus). Pas de remboursement une fois l’activité réalisée.', 'Dolphins are seen in 90%+ of cases. If not, a second boat outing is offered free of charge (transport not included). No refund once the activity is completed.'),
                    $this->t('Vous confirmez l’heure exacte de prise en charge par e-mail dans les 3 jours suivant la réservation.', 'You receive a second email within three days with your exact pick-up time.'),
                    $this->t('Vous choisissez le temps passé à chaque site : selon votre rythme, tous les arrêts ne seront peut-être pas possibles. Arrêt déjeuner possible.', 'You choose how long to spend at each stop; depending on your pace you may not see every attraction. You can stop for lunch.'),
                    $this->t('Si le retour se fait ailleurs qu’à l’hôtel, précisez-le dans les notes : un supplément peut s’appliquer.', 'If your drop-off is not your hotel, say so in the notes: an extra cost may apply.'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'nage-avec-les-dauphins',
                'sort_order' => 6,
                'name' => $this->t('Nage avec les dauphins sauvages', 'Swimming with wild dolphins'),
                'description' => $this->t('Observez et nagez près des dauphins dans leur habitat naturel, au large de la côte ouest. Départ tôt le matin depuis la région de Tamarin Bay, à bord d’un speedboat, avec des skippers expérimentés.', 'Watch and swim alongside dolphins in their natural habitat off the west coast. An early-morning departure from the Tamarin Bay area aboard a speedboat, led by experienced skippers.'),
                'place' => $this->t('Tamarin Bay, Rivière Noire', 'Tamarin Bay, Black River'),
                'duration' => 'half',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7450260/pexels-photo-7450260.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 179,
                'private_price' => 524,
                'categories' => ['dauphins', 'en-mer'],
                'primary_category' => 'dauphins',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('2 h 30', '2.5 hours'),
                    ],
                    [
                        'label' => $this->t('Départ', 'Start'),
                        'value' => $this->t('Tôt le matin, côte ouest', 'Early morning, west coast'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Speedboat ; option bateau 100 % privé', 'Speedboat; fully private boat option'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Hôtel, B&B ou appartement', 'Your hotel, B&B or apartment'),
                    ],
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Familles, couples, non-nageurs, premiers snorkelers', 'Families, couples, non-swimmers, first-time snorkellers'),
                    ],
                ],
                'highlights' => [
                    $this->t('Dauphins à long bec et grands dauphins, fréquents toute l’année', 'Spinner and bottlenose dolphins, commonly seen all year round'),
                    $this->t('Accessible aux débutants : gilets fournis et guides dans l’eau', 'Beginner-friendly: life jackets provided and guides in the water'),
                    $this->t('Possible de rester à bord et d’observer depuis le bateau', 'You can stay on board and watch from the boat'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Prise en charge et briefing', 'Pick-up and briefing'),
                        'text' => $this->t('Départ tôt, puis consignes de sécurité avant d’embarquer sur le speedboat.', 'An early start, then a safety briefing before boarding the speedboat.'),
                    ],
                    [
                        'title' => $this->t('À la recherche des dauphins', 'Searching for dolphins'),
                        'text' => $this->t('Observation depuis le bateau, puis mise à l’eau avec équipement de snorkeling pour nager près d’eux, dans le respect des animaux.', 'Observation from the boat, then entering the water with snorkelling gear to swim near them, respecting the animals.'),
                    ],
                    [
                        'title' => $this->t('Arrêts snorkeling (selon la formule)', 'Snorkelling stops (depending on the option)'),
                        'text' => $this->t('Récifs, lagons ou sites voisins ; options Crystal Rock, Île aux Bénitiers ou barbecue.', 'Reefs, lagoons or nearby spots; options include Crystal Rock, Île aux Bénitiers or a barbecue lunch.'),
                    ],
                ],
                'included' => [
                    $this->t('Transfert privé aller-retour pour votre groupe', 'Private transfer to and from your accommodation for your group'),
                    $this->t('Sortie en speedboat avec skipper', 'Speedboat trip with skipper'),
                    $this->t('Briefing de sécurité et gilets de sauvetage', 'Safety briefing and life jackets'),
                    $this->t('Équipement de snorkeling', 'Snorkelling equipment'),
                ],
                'notes' => [
                    $this->t('Les dauphins sont des animaux sauvages : les observations ne peuvent pas être garanties.', 'Dolphins are wild animals: sightings cannot be guaranteed.'),
                    $this->t('Les départs du matin sont recommandés : mer plus calme, dauphins plus actifs, meilleure visibilité.', 'Morning departures are recommended: calmer sea, more active dolphins, better visibility.'),
                    $this->t('Combinaisons possibles : baleines, déjeuner à l’Île aux Bénitiers, bateau privé.', 'Combinations available: whale watching, lunch on Île aux Bénitiers, private boat.'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'observation-des-baleines',
                'sort_order' => 7,
                'name' => $this->t('Dauphins et observation des baleines', 'Wild dolphins and whale watching'),
                'description' => $this->t('Une matinée au large de la côte ouest : nage avec les dauphins sauvages, puis observation des baleines à bosse ou des cachalots en pleine mer, à l’extérieur du lagon, avec des bateaux plus grands et plus puissants.', 'A morning off the west coast: swimming with wild dolphins, then watching humpback or sperm whales in the open sea, outside the lagoon, on larger, more powerful boats.'),
                'place' => $this->t('Côte ouest, pleine mer', 'West coast, open sea'),
                'duration' => 'half',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7450260/pexels-photo-7450260.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 80,
                'private_price' => 660,
                'price_note' => $this->t('Dès 80 € (137 € avec transport privé en option). Privé : 660 € pour le groupe (6 personnes maximum).', 'From €80 (€137 with optional private transport). Private: €660 for the group (max 6 guests).'),
                'slots' => ['07:00'],
                'categories' => ['baleines', 'dauphins', 'en-mer'],
                'primary_category' => 'baleines',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Environ 4 à 5 h (7 h – 12 h)', 'Approximately 4–5 hours (7am – 12pm)'),
                    ],
                    [
                        'label' => $this->t('Chances d’observation', 'Chance of sightings'),
                        'value' => $this->t('Environ 60 à 70 % par jour', 'About 60–70% on any given day'),
                    ],
                    [
                        'label' => $this->t('Meilleure saison', 'Best season'),
                        'value' => $this->t('Juillet à novembre (baleines à bosse)', 'July to November (humpbacks)'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Sortie en pleine mer ; option privée (6 pers. max)', 'Open-sea trip; private option (max 6 guests)'),
                    ],
                ],
                'highlights' => [
                    $this->t('Matinée avec les dauphins sauvages, puis observation des baleines (selon la saison)', 'A morning with wild dolphins, then whale watching (seasonal)'),
                    $this->t('Baleines à bosse de 12 à 16 m, de juillet à novembre', 'Humpback whales of 12–16 m, July to November'),
                    $this->t('Cachalots visibles toute l’année', 'Sperm whales can be seen all year round'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Nage avec les dauphins', 'Swimming with dolphins'),
                        'text' => $this->t('Observation et nage avec les dauphins sauvages le long de la côte ouest.', 'Watching and swimming with wild dolphins along the west coast.'),
                    ],
                    [
                        'title' => $this->t('Observation des baleines', 'Whale watching'),
                        'text' => $this->t('Sortie hors du lagon à la recherche de baleines à bosse ou de cachalots.', 'Heading outside the lagoon in search of humpback or sperm whales.'),
                    ],
                ],
                'included' => [
                    $this->t('Sortie en bateau avec équipage', 'Boat trip with crew'),
                    $this->t('Transport privé en option (prix selon l’option choisie)', 'Optional private transportation (price depends on the option chosen)'),
                ],
                'notes' => [
                    $this->t('La durée peut varier selon le comportement des animaux.', 'The duration may vary depending on the animals’ behaviour.'),
                    $this->t('Déconseillé aux femmes enceintes et aux enfants de moins de 3 ans (sortie en pleine mer).', 'Not recommended for pregnant women or children under 3 (open-sea trip).'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'dauphins-ile-aux-benitiers',
                'sort_order' => 19,
                'name' => $this->t('Nage avec les dauphins et déjeuner à l’Île aux Bénitiers', 'Swimming with wild dolphins and lunch on Benitiers Island'),
                'description' => $this->t('Une journée sur la côte ouest de 7 h 30 à 14 h 30 : 2 heures de nage avec les dauphins sauvages, snorkeling dans une eau claire et déjeuner sur l’Île aux Bénitiers, avec transfert privé depuis votre hébergement.', 'A day on the west coast from 7:30am to 2:30pm: 2 hours swimming with wild dolphins, snorkelling in clear waters and lunch on Benitiers Island, with a private transfer from your accommodation.'),
                'place' => $this->t('Côte ouest, Île aux Bénitiers', 'West coast, Benitiers Island'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7450260/pexels-photo-7450260.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 215,
                'private_price' => 559,
                'slots' => ['07:30'],
                'categories' => ['dauphins', 'en-mer'],
                'primary_category' => 'dauphins',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('7 h (7 h 30 – 14 h 30)', '7 hours (7:30am – 2:30pm)'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Excursion en bateau ; option 100 % privée', 'Boat excursion; fully private option'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                ],
                'highlights' => [
                    $this->t('Transfert privé aller-retour depuis votre hébergement', 'Private transfer to and from your accommodation'),
                    $this->t('2 heures de nage avec les dauphins sauvages', '2 hours swimming with wild dolphins'),
                    $this->t('Snorkeling et déjeuner sur l’Île aux Bénitiers', 'Snorkelling and lunch on Benitiers Island'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Nage avec les dauphins', 'Swimming with dolphins'),
                        'text' => $this->t('2 heures en mer avec les dauphins sauvages dans leur milieu naturel.', '2 hours at sea with wild dolphins in their natural environment.'),
                    ],
                    [
                        'title' => $this->t('Snorkeling', 'Snorkelling'),
                        'text' => $this->t('Baignade dans une eau claire.', 'Swimming in clear waters.'),
                    ],
                    [
                        'title' => $this->t('Déjeuner sur l’Île aux Bénitiers', 'Lunch on Benitiers Island'),
                        'text' => $this->t('Pause déjeuner sur l’îlot avant le retour.', 'A lunch break on the islet before heading back.'),
                    ],
                ],
                'included' => [
                    $this->t('Transfert privé aller-retour', 'Private transfer to and from your accommodation'),
                    $this->t('Sortie en bateau et 2 h avec les dauphins', 'Boat trip and 2 h with dolphins'),
                    $this->t('Déjeuner sur l’Île aux Bénitiers', 'Lunch on Benitiers Island'),
                ],
                'notes' => [
                    $this->t('Les dauphins sont sauvages : les observations ne peuvent pas être garanties.', 'Dolphins are wild animals: sightings cannot be guaranteed.'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'nature-discovery',
                'sort_order' => 20,
                'name' => $this->t('Découverte nature : dauphins, tortues géantes, crocodiles et sud sauvage', 'Nature Discovery: dolphins, giant tortoises, crocodiles and the wild south'),
                'description' => $this->t('Une journée complète sans stress : nage avec les dauphins sauvages en pleine mer, puis tortues géantes, crocodiles et découverte du sud sauvage de Maurice, en véhicule climatisé avec chauffeur.', 'A stress-free full day: swimming with wild dolphins in the open sea, then giant tortoises, crocodiles and a discovery of the wild south of Mauritius, in an air-conditioned vehicle with a friendly driver.'),
                'place' => $this->t('Côte ouest et sud sauvage', 'West coast and the wild south'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7450260/pexels-photo-7450260.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 204,
                'categories' => ['dauphins', 'terrestres', 'tortues'],
                'primary_category' => 'dauphins',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Jusqu’à 8 h', 'Up to 8 hours'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Privé, sauf la partie nage avec les dauphins', 'Private except for the swimming with wild dolphins'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                ],
                'highlights' => [
                    $this->t('Nage avec les dauphins sauvages en pleine mer', 'Swimming with wild dolphins in the open sea'),
                    $this->t('Tortues géantes et crocodiles', 'Giant tortoises and crocodiles'),
                    $this->t('Découverte du sud sauvage', 'Exploring the wild south'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Dauphins sauvages', 'Wild dolphins'),
                        'text' => $this->t('Sortie en mer le matin pour nager avec les dauphins.', 'A morning trip to sea to swim with the dolphins.'),
                    ],
                    [
                        'title' => $this->t('Tortues géantes et crocodiles', 'Giant tortoises and crocodiles'),
                        'text' => $this->t('Visite en véhicule privé.', 'A visit by private vehicle.'),
                    ],
                    [
                        'title' => $this->t('Le sud sauvage', 'The wild south'),
                        'text' => $this->t('Paysages et côte du sud de l’île.', 'Landscapes and coast of the island’s south.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Sortie en mer avec les dauphins', 'Boat trip with the dolphins'),
                ],
                'notes' => [
                    $this->t('Partie dauphins déconseillée aux femmes enceintes ; enfants de moins de 12 ans accompagnés.', 'The dolphin portion is not recommended for pregnant women; children under 12 must be accompanied.'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire, lunettes de soleil et chapeau', 'Sunscreen, sunglasses and a hat'),
                    $this->t('Protection étanche pour téléphone ou appareil photo', 'Waterproof protection for phone or camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'dauphins-plages-nord',
                'sort_order' => 21,
                'name' => $this->t('Nage avec les dauphins et 4 plages du Nord', 'Swimming with wild dolphins and 4 northern beaches'),
                'description' => $this->t('Nage avec les dauphins sauvages en pleine mer le matin, puis visite de 4 belles plages du nord de Maurice, en véhicule climatisé avec chauffeur.', 'Swim with wild dolphins in the open sea in the morning, then visit 4 beautiful beaches in the north of Mauritius, in an air-conditioned vehicle with a friendly driver.'),
                'place' => $this->t('Côte ouest et plages du Nord', 'West coast and northern beaches'),
                'duration' => 'full',
                'kind' => 'mer',
                'image' => 'https://images.pexels.com/photos/7836851/pexels-photo-7836851.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 204,
                'categories' => ['dauphins', 'terrestres'],
                'primary_category' => 'dauphins',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Jusqu’à 8 h', 'Up to 8 hours'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Privé, sauf la partie nage avec les dauphins', 'Private except for the swimming with wild dolphins'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                ],
                'highlights' => [
                    $this->t('Nage avec les dauphins sauvages en pleine mer', 'Swimming with wild dolphins in the open sea'),
                    $this->t('4 plages du nord de l’île', '4 beaches in the north of the island'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Dauphins sauvages', 'Wild dolphins'),
                        'text' => $this->t('Sortie en mer le matin.', 'A trip to sea in the morning.'),
                    ],
                    [
                        'title' => $this->t('4 plages du Nord', '4 northern beaches'),
                        'text' => $this->t('Baignade et détente en véhicule privé.', 'Swimming and relaxing, by private vehicle.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Sortie en mer avec les dauphins', 'Boat trip with the dolphins'),
                ],
                'notes' => [
                    $this->t('Partie dauphins déconseillée aux femmes enceintes ; enfants de moins de 12 ans accompagnés.', 'The dolphin portion is not recommended for pregnant women; children under 12 must be accompanied.'),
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
