<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsActivities;
use Illuminate\Database\Seeder;

/**
 * Excursions terrestres, randonnées et tours tout compris sur terre.
 * Données reprises des fichiers statiques du front Angular (src/app/data/tours.data.ts).
 * Idempotent : relancer le seeder met à jour les fiches existantes (clé : slug).
 */
class LandExcursionSeeder extends Seeder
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
                'slug' => 'tour-prive-nord',
                'sort_order' => 2,
                'name' => $this->t('Tour privé du Nord', 'Private North Day Tour'),
                'description' => $this->t('L’incontournable tour du Nord : quatre sites emblématiques en une journée d’environ 8 heures, avec chauffeur privé et prise en charge à l’hôtel. Vous visitez chaque lieu à votre rythme pendant que le chauffeur vous attend.', 'The iconic North tour: four beloved attractions in one day of about 8 hours, with a private driver and hotel pick-up. You explore each place at your own pace while the driver waits for you.'),
                'place' => $this->t('Port-Louis, Pamplemousses, Château de Labourdonnais', 'Port Louis, Pamplemousses, Château de Labourdonnais'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.pexels.com/photos/7836850/pexels-photo-7836850.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 132,
                'slots' => ['09:00'],
                'categories' => ['terrestres'],
                'primary_category' => 'terrestres',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Environ 8 h (journée)', 'About 8 hours (full day)'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Visite privée avec chauffeur', 'Private sightseeing tour with driver'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Hôtel, partout à Maurice', 'Your hotel, anywhere in Mauritius'),
                    ],
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Premières visites, familles, couples, croisiéristes', 'First-time visitors, families, couples, cruise passengers'),
                    ],
                ],
                'highlights' => [
                    $this->t('Jardin botanique de Pamplemousses et ses nénuphars géants', 'Pamplemousses Botanical Garden and its giant waterlilies'),
                    $this->t('L’Aventure du Sucre : histoire du sucre et dégustation de rhums', 'L’Aventure du Sucre: sugar history and rum tasting'),
                    $this->t('Château de Labourdonnais, jardin, tortues géantes et distillerie', 'Château de Labourdonnais, gardens, giant tortoises and distillery'),
                    $this->t('Port-Louis : marché, Caudan Waterfront, Citadelle', 'Port Louis: market, Caudan Waterfront, the Citadel'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Jardin botanique de Pamplemousses', 'Pamplemousses Botanical Garden'),
                        'text' => $this->t('Nénuphars géants, 85 variétés de palmiers du monde entier, épices et plantes médicinales, espèces endémiques et importées.', 'Giant waterlilies, 85 varieties of palm trees from around the world, spices and medicinal plants, endemic and imported species.'),
                    ],
                    [
                        'title' => $this->t('L’Aventure du Sucre', 'L’Aventure du Sucre (Sugar Museum)'),
                        'text' => $this->t('Un musée dans une ancienne usine : histoire du sucre, de l’île et de l’esclavage, avec dégustation de sucres et de rhums locaux.', 'A museum in an old sugar factory: the history of sugar, the island and slavery, with tastings of local sugars and rums.'),
                    ],
                    [
                        'title' => $this->t('Château de Labourdonnais', 'Château de Labourdonnais'),
                        'text' => $this->t('Demeure coloniale restaurée (1859), verger, jardin d’oiseaux, tortues géantes, visite de la distillerie et dégustation de rhum au bar.', 'Restored colonial mansion (1859), orchard, bird garden, giant tortoises, a distillery tour and rum tasting at the bar.'),
                    ],
                    [
                        'title' => $this->t('Port-Louis', 'Port Louis'),
                        'text' => $this->t('Le bazar historique (1828), le Caudan Waterfront, la mosquée Jummah, le Blue Penny Museum, l’Aapravasi Ghat (UNESCO) et un arrêt à la Citadelle.', 'The historic bazaar (1828), the Caudan Waterfront, Jummah Mosque, Blue Penny Museum, Aapravasi Ghat (UNESCO) and a stop at the Citadel.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Rythme et itinéraire flexibles', 'Flexible pacing and itinerary'),
                ],
                'excluded' => [
                    $this->t('Frais d’entrée aux sites', 'Entrance fees to attractions'),
                    $this->t('Déjeuner (formule tout compris disponible)', 'Lunch (all-inclusive version available)'),
                ],
                'notes' => [
                    $this->t('Prévoyez un répulsif anti-moustiques pour le château.', 'Bring mosquito spray for the château.'),
                    $this->t('Le flash est interdit à l’intérieur du château.', 'Flash photography is not allowed inside the château.'),
                ],
                'bring' => [
                    $this->t('Chaussures de marche confortables', 'Comfortable walking shoes'),
                    $this->t('Crème solaire et chapeau', 'Sunscreen and a hat'),
                    $this->t('Eau et appareil photo', 'Water and a camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'tour-prive-sud-ouest',
                'sort_order' => 3,
                'name' => $this->t('Tour privé du Sud-Ouest', 'Private South West Day Tour'),
                'description' => $this->t('Une journée privée dans l’intérieur montagneux de l’île : cratère volcanique, lac sacré hindou, parc national et Terre des Sept Couleurs. Le chauffeur vient vous chercher à l’hôtel et vous attend à chaque arrêt.', 'A private day through the island’s mountainous interior: a volcanic crater, a sacred Hindu lake, a national park and the Seven Coloured Earth. The driver picks you up at your hotel and waits at each stop.'),
                'place' => $this->t('Trou aux Cerfs, Grand Bassin, Chamarel', 'Trou aux Cerfs, Grand Bassin, Chamarel'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.pexels.com/photos/7836851/pexels-photo-7836851.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 132,
                'categories' => ['terrestres'],
                'primary_category' => 'terrestres',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Environ 8 h (journée)', 'About 8 hours (full day)'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Visite privée avec chauffeur', 'Private sightseeing tour with driver'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Hôtel, partout à Maurice', 'Your hotel, anywhere in Mauritius'),
                    ],
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Amoureux de nature, couples, familles, premières visites', 'Nature lovers, couples, families, first-time visitors'),
                    ],
                ],
                'highlights' => [
                    $this->t('Panorama à 360° depuis le cratère du Trou aux Cerfs', '360° views from the Trou aux Cerfs crater'),
                    $this->t('Grand Bassin, lac de cratère sacré, et statue de Shiva', 'Grand Bassin, a sacred crater lake, and the Shiva statue'),
                    $this->t('Gorges de la Rivière Noire et chutes d’Alexandra', 'Black River Gorges and Alexandra Falls'),
                    $this->t('Chamarel : Terre des Sept Couleurs et cascade', 'Chamarel: Seven Coloured Earth and waterfall'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Trou aux Cerfs', 'Trou aux Cerfs'),
                        'text' => $this->t('Promenade autour du cratère d’un volcan endormi culminant à environ 600 m, avec vue panoramique par temps clair.', 'A stroll around the crater of a dormant volcano at about 600 m, with panoramic views on clear days.'),
                    ],
                    [
                        'title' => $this->t('Mare-aux-Vacoas et Grand Bassin', 'Mare-aux-Vacoas and Grand Bassin'),
                        'text' => $this->t('Passage devant le plus grand réservoir de l’île, puis visite des temples autour du lac sacré, de la haute statue de Shiva et du plus haut temple. Attention aux singes.', 'Drive past the island’s largest reservoir, then visit the temples around the sacred lake, the tall Shiva statue and the highest temple. Watch out for monkeys.'),
                    ],
                    [
                        'title' => $this->t('Gorges de la Rivière Noire', 'Black River Gorges National Park'),
                        'text' => $this->t('Plus grand parc national de Maurice (6 754 ha), faune et flore endémiques, arrêt aux chutes et au point de vue d’Alexandra.', 'The largest national park in Mauritius (6,754 ha), endemic flora and fauna, with a stop at Alexandra Falls and viewpoint.'),
                    ],
                    [
                        'title' => $this->t('Chamarel', 'Chamarel'),
                        'text' => $this->t('Les dunes aux sept couleurs, la cascade de Chamarel, la plus célèbre du pays, et l’enclos des tortues géantes.', 'The seven coloured dunes, Chamarel Waterfall, the most famous in the country, and the giant tortoise pens.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Rythme et itinéraire flexibles', 'Flexible pacing and itinerary'),
                ],
                'excluded' => [
                    $this->t('Droit d’entrée à Chamarel', 'Chamarel entrance fee'),
                    $this->t('Déjeuner', 'Lunch'),
                ],
                'notes' => [
                    $this->t('L’arrêt au Grand Bassin peut être impossible en février ou mars (pèlerinage de Maha Shivaratree).', 'The Grand Bassin stop may not be possible in February or March (Maha Shivaratree pilgrimage).'),
                ],
                'bring' => [
                    $this->t('Chaussures de marche confortables', 'Comfortable walking shoes'),
                    $this->t('Crème solaire et chapeau', 'Sunscreen and a hat'),
                    $this->t('Eau et appareil photo', 'Water and a camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'tour-prive-sud',
                'sort_order' => 4,
                'name' => $this->t('Tour privé du Sud', 'Private South Day Tour'),
                'description' => $this->t('Le Sud montre un visage plus vert et plus sauvage de Maurice : patrimoine du thé, parc naturel, falaises battues par les vagues et points de vue sur la côte. Une journée privée avec prise en charge à l’hôtel.', 'The South shows a greener, wilder side of Mauritius: tea heritage, a nature park, wave-battered cliffs and coastal viewpoints. A private day with hotel pick-up.'),
                'place' => $this->t('Bois Chéri, La Vanille, Gris Gris', 'Bois Chéri, La Vanille, Gris Gris'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.unsplash.com/flagged/photo-1587843734892-d18f1e98e17b?auto=format&fit=crop&q=70&w=1200',
                'price' => 132,
                'categories' => ['terrestres'],
                'primary_category' => 'terrestres',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Environ 8 h (journée)', 'About 8 hours (full day)'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Visite privée avec chauffeur', 'Private sightseeing tour with driver'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Hôtel, partout à Maurice', 'Your hotel, anywhere in Mauritius'),
                    ],
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Nature, familles, photographes, amateurs de thé', 'Nature lovers, families, photographers, tea lovers'),
                    ],
                ],
                'highlights' => [
                    $this->t('Usine de thé de Bois Chéri', 'Bois Chéri Tea Factory'),
                    $this->t('Parc naturel La Vanille', 'La Vanille Nature Park'),
                    $this->t('Gris Gris et La Roche qui Pleure', 'Gris Gris and La Roche qui Pleure'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Bois Chéri', 'Bois Chéri Tea Factory'),
                        'text' => $this->t('Patrimoine du thé et paysages de plantation.', 'Tea heritage and plantation scenery.'),
                    ],
                    [
                        'title' => $this->t('La Vanille Nature Park', 'La Vanille Nature Park'),
                        'text' => $this->t('Faune et attractions de plantation.', 'Wildlife and plantation attractions.'),
                    ],
                    [
                        'title' => $this->t('Côte sauvage du Sud', 'The wild south coast'),
                        'text' => $this->t('Gris Gris, La Roche qui Pleure et points de vue côtiers.', 'Gris Gris, La Roche qui Pleure and coastal viewpoints.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Rythme et itinéraire flexibles', 'Flexible pacing and itinerary'),
                ],
                'excluded' => [
                    $this->t('Frais d’entrée aux sites', 'Entrance fees to attractions'),
                    $this->t('Déjeuner', 'Lunch'),
                ],
                'bring' => [
                    $this->t('Chaussures de marche confortables', 'Comfortable walking shoes'),
                    $this->t('Crème solaire et chapeau', 'Sunscreen and a hat'),
                    $this->t('Eau et appareil photo', 'Water and a camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'randonnee-le-morne-brabant',
                'sort_order' => 11,
                'name' => $this->t('Randonnée au Morne Brabant', 'Le Morne Brabant hike'),
                'description' => $this->t('L’une des randonnées les plus emblématiques de Maurice, sur un site classé à l’UNESCO. Le sommet offre des vues spectaculaires sur le lagon, la côte et l’océan Indien ; la montagne est aussi liée à l’histoire de l’esclavage.', 'One of the most iconic hikes in Mauritius, on a UNESCO World Heritage site. The summit offers spectacular views of the lagoon, coastline and Indian Ocean; the mountain is also tied to the island’s history of slavery.'),
                'place' => $this->t('Le Morne, côte sud-ouest', 'Le Morne, south-west coast'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.pexels.com/photos/7836851/pexels-photo-7836851.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 207,
                'categories' => ['randonnee'],
                'primary_category' => 'randonnee',
                'facts' => [
                    [
                        'label' => $this->t('Difficulté', 'Difficulty'),
                        'value' => $this->t('Exigeante près du sommet', 'Challenging near the top'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Randonnée guidée', 'Guided hike'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Hôtel', 'Your hotel'),
                    ],
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Voyageurs actifs, photographes', 'Active travellers, photographers'),
                    ],
                ],
                'highlights' => [
                    $this->t('Site du patrimoine mondial de l’UNESCO', 'UNESCO World Heritage site'),
                    $this->t('Vues sur le lagon et la côte', 'Views over the lagoon and coastline'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Briefing et montée', 'Briefing and climb'),
                        'text' => $this->t('Consignes de sécurité, puis ascension avec un guide expérimenté.', 'Safety briefing, then the climb with an experienced guide.'),
                    ],
                    [
                        'title' => $this->t('Sommet', 'Summit'),
                        'text' => $this->t('Panorama sur le lagon et l’océan Indien.', 'Panoramic views over the lagoon and the Indian Ocean.'),
                    ],
                ],
                'included' => [
                    $this->t('Guide de randonnée', 'Hiking guide'),
                    $this->t('Briefing de sécurité', 'Safety briefing'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                ],
                'notes' => [
                    $this->t('Collations ou rafraîchissements selon l’excursion choisie.', 'Snacks or refreshments depending on the selected tour.'),
                ],
                'bring' => [
                    $this->t('Chaussures de randonnée et vêtements légers', 'Hiking shoes and lightweight clothing'),
                    $this->t('Eau, crème solaire, lunettes, chapeau', 'Water, sunscreen, sunglasses, hat'),
                    $this->t('Répulsif anti-insectes et petit sac à dos', 'Insect repellent and a small backpack'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'randonnee-tamarind-falls',
                'sort_order' => 12,
                'name' => $this->t('Randonnée aux chutes de Tamarin (7 cascades)', 'Tamarind Falls (7 Cascades) hike'),
                'description' => $this->t('Un trek guidé à travers la forêt tropicale, les rivières et les bassins naturels, jusqu’aux chutes en cascade. Selon les conditions, il est parfois possible de se baigner dans les bassins.', 'A guided trek through tropical forest, rivers and natural pools, up to the cascading falls. Depending on conditions, you can sometimes swim in the natural basins.'),
                'place' => $this->t('Tamarind Falls, centre-ouest', 'Tamarind Falls, centre-west'),
                'duration' => 'half',
                'kind' => 'terre',
                'image' => 'https://images.unsplash.com/flagged/photo-1587843734892-d18f1e98e17b?auto=format&fit=crop&q=70&w=1200',
                'price' => 197,
                'categories' => ['randonnee'],
                'primary_category' => 'randonnee',
                'facts' => [
                    [
                        'label' => $this->t('Difficulté', 'Difficulty'),
                        'value' => $this->t('Selon le parcours choisi', 'Depending on the selected route'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Randonnée guidée', 'Guided hike'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Hôtel', 'Your hotel'),
                    ],
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Nature, aventure, photographes', 'Nature, adventure, photographers'),
                    ],
                ],
                'highlights' => [
                    $this->t('Cascades et bassins naturels', 'Waterfalls and natural pools'),
                    $this->t('Forêt tropicale et rivières', 'Tropical forest and rivers'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Sentier forestier', 'Forest trail'),
                        'text' => $this->t('Marche à travers la forêt et le long des rivières.', 'A walk through the forest and along the rivers.'),
                    ],
                    [
                        'title' => $this->t('Cascades', 'The cascades'),
                        'text' => $this->t('Photos des chutes et baignade éventuelle dans les bassins.', 'Photos of the falls and a possible swim in the pools.'),
                    ],
                ],
                'included' => [
                    $this->t('Guide de randonnée', 'Hiking guide'),
                    $this->t('Briefing de sécurité', 'Safety briefing'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                ],
                'notes' => [
                    $this->t('Prévoyez maillot de bain et serviette pour les bassins naturels.', 'Bring swimwear and a towel for the natural pools.'),
                ],
                'bring' => [
                    $this->t('Chaussures de randonnée et vêtements légers', 'Hiking shoes and lightweight clothing'),
                    $this->t('Eau, crème solaire, lunettes, chapeau', 'Water, sunscreen, sunglasses, hat'),
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'tour-tout-compris-nord',
                'sort_order' => 13,
                'name' => $this->t('Tour du Nord tout compris', 'All-inclusive North tour'),
                'description' => $this->t('Le tour privé du Nord avec déjeuner local et droits d’entrée inclus : jardin botanique, musée du sucre, château et Port-Louis, sans mauvaise surprise.', 'The private North tour with a local lunch and entrance fees included: botanical garden, sugar museum, château and Port Louis, with no surprises.'),
                'place' => $this->t('Port-Louis, Pamplemousses', 'Port Louis, Pamplemousses'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.pexels.com/photos/7836850/pexels-photo-7836850.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 209,
                'slots' => ['09:00'],
                'categories' => ['tout-compris', 'terrestres'],
                'primary_category' => 'tout-compris',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Environ 8 h (journée)', 'About 8 hours (full day)'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Visite privée avec chauffeur', 'Private sightseeing tour with driver'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Hôtel', 'Your hotel'),
                    ],
                    [
                        'label' => $this->t('Repas', 'Meals'),
                        'value' => $this->t('Déjeuner mauricien de 3 plats', '3-course Mauritian lunch'),
                    ],
                ],
                'highlights' => [
                    $this->t('Déjeuner local avec entrée, plat, dessert et boissons sans alcool', 'Local lunch with appetizer, main course, dessert and soft drinks'),
                    $this->t('Tous les droits d’entrée inclus', 'All entrance fees included'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Pamplemousses et L’Aventure du Sucre', 'Pamplemousses and L’Aventure du Sucre'),
                        'text' => $this->t('Jardin botanique et musée du sucre.', 'The botanical garden and the sugar museum.'),
                    ],
                    [
                        'title' => $this->t('Château de Labourdonnais', 'Château de Labourdonnais'),
                        'text' => $this->t('Demeure coloniale, jardin et distillerie.', 'Colonial mansion, gardens and distillery.'),
                    ],
                    [
                        'title' => $this->t('Port-Louis', 'Port Louis'),
                        'text' => $this->t('Marché, Caudan Waterfront et points de vue.', 'The market, Caudan Waterfront and viewpoints.'),
                    ],
                ],
                'included' => [
                    $this->t('Tour privé du Nord', 'Private tour of the North'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Déjeuner local de 3 plats avec boissons sans alcool', 'Local 3-course lunch with soft drinks'),
                    $this->t('Tous les droits d’entrée', 'All entrance fees'),
                ],
                'bring' => [
                    $this->t('Chaussures de marche confortables', 'Comfortable walking shoes'),
                    $this->t('Crème solaire et chapeau', 'Sunscreen and a hat'),
                    $this->t('Eau et appareil photo', 'Water and a camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'eco-tour-aigrettes',
                'sort_order' => 17,
                'name' => $this->t('Éco-tour : Île aux Aigrettes, Blue Bay, La Vanille et Gris Gris', 'Eco tour: Île aux Aigrettes, Blue Bay, La Vanille and Gris Gris'),
                'description' => $this->t('Une journée nature dans le sud-est et le sud : randonnée dans la réserve naturelle de l’Île aux Aigrettes, plage de sable blanc de Blue Bay, parc naturel La Vanille et Gris Gris.', 'A nature day in the south-east and south: hiking around the Île aux Aigrettes Nature Reserve, the white sandy beach of Blue Bay, La Vanille Nature Park and Gris Gris.'),
                'place' => $this->t('Sud-est et sud de l’île', 'South-east and south of the island'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.unsplash.com/flagged/photo-1587843734892-d18f1e98e17b?auto=format&fit=crop&q=70&w=1200',
                'price' => 192,
                'categories' => ['terrestres'],
                'primary_category' => 'terrestres',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Jusqu’à 8 h', 'Up to 8 hours'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Privé, sauf la partie Île aux Aigrettes', 'Private except for the Île aux Aigrettes portion'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                ],
                'highlights' => [
                    $this->t('Randonnée dans la réserve de l’Île aux Aigrettes', 'Hike around the Île aux Aigrettes Nature Reserve'),
                    $this->t('Plage de sable blanc de Blue Bay', 'The white sandy beach of Blue Bay'),
                    $this->t('La Vanille Nature Park et Gris Gris', 'La Vanille Nature Park and Gris Gris'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Île aux Aigrettes', 'Île aux Aigrettes'),
                        'text' => $this->t('Randonnée dans la réserve naturelle.', 'A hike around the nature reserve.'),
                    ],
                    [
                        'title' => $this->t('Blue Bay', 'Blue Bay'),
                        'text' => $this->t('Temps libre sur la plage de sable blanc.', 'Free time on the white sandy beach.'),
                    ],
                    [
                        'title' => $this->t('La Vanille et Gris Gris', 'La Vanille and Gris Gris'),
                        'text' => $this->t('Parc naturel, puis la côte sauvage du sud.', 'The nature park, then the wild south coast.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                ],
                'bring' => [
                    $this->t('Chaussures de marche confortables', 'Comfortable walking shoes'),
                    $this->t('Crème solaire et chapeau', 'Sunscreen and a hat'),
                    $this->t('Eau et appareil photo', 'Water and a camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'tout-compris-sud-ouest',
                'sort_order' => 23,
                'name' => $this->t('Sud-Ouest tout compris : déjeuner local et entrées', 'All-inclusive Southwest day tour with local lunch and entrance fees'),
                'description' => $this->t('Le tour privé du Sud-Ouest avec déjeuner mauricien local et droits d’entrée inclus : cratère, lac sacré, gorges de la Rivière Noire et Chamarel, sans frais à prévoir sur place.', 'The private Southwest tour with a local Mauritian lunch and entrance fees included: crater, sacred lake, Black River Gorges and Chamarel, with nothing extra to pay on the day.'),
                'place' => $this->t('Trou aux Cerfs, Grand Bassin, Chamarel', 'Trou aux Cerfs, Grand Bassin, Chamarel'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.pexels.com/photos/7836851/pexels-photo-7836851.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 187,
                'categories' => ['tout-compris', 'terrestres'],
                'primary_category' => 'tout-compris',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Jusqu’à 8 h', 'Up to 8 hours'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Visite privée avec chauffeur', 'Private sightseeing tour with driver'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                    [
                        'label' => $this->t('Repas', 'Meals'),
                        'value' => $this->t('Déjeuner mauricien local', 'Local Mauritian lunch'),
                    ],
                ],
                'highlights' => [
                    $this->t('Déjeuner local et droits d’entrée inclus', 'Local lunch and entrance fees included'),
                    $this->t('Promenade autour du cratère d’un volcan endormi, panorama de l’île', 'A stroll around a dormant volcano crater with views over the island'),
                    $this->t('Grand Bassin, Gorges de la Rivière Noire et Chamarel', 'Grand Bassin, Black River Gorges and Chamarel'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Trou aux Cerfs et Grand Bassin', 'Trou aux Cerfs and Grand Bassin'),
                        'text' => $this->t('Cratère volcanique, lac sacré hindou et temples.', 'Volcanic crater, sacred Hindu lake and temples.'),
                    ],
                    [
                        'title' => $this->t('Gorges de la Rivière Noire', 'Black River Gorges'),
                        'text' => $this->t('Points de vue et chutes d’Alexandra.', 'Viewpoints and Alexandra Falls.'),
                    ],
                    [
                        'title' => $this->t('Chamarel', 'Chamarel'),
                        'text' => $this->t('Terre des Sept Couleurs et cascade, déjeuner local.', 'Seven Coloured Earth and waterfall, local lunch.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Déjeuner mauricien local', 'Local Mauritian lunch'),
                    $this->t('Droits d’entrée', 'Entrance fees'),
                ],
                'excluded' => [
                    $this->t('Dégustation de rhum (voir la formule avec rhum)', 'Rum tasting (see the rum tasting version)'),
                ],
                'notes' => [
                    $this->t('Le Grand Bassin peut ne pas être accessible en février ou mars (pèlerinage de Maha Shivaratree).', 'Grand Bassin may not be accessible in February or March (Maha Shivaratree pilgrimage).'),
                ],
                'bring' => [
                    $this->t('Chaussures de marche confortables', 'Comfortable walking shoes'),
                    $this->t('Crème solaire et chapeau', 'Sunscreen and a hat'),
                    $this->t('Eau et appareil photo', 'Water and a camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'tout-compris-sud-ouest-rhum',
                'sort_order' => 24,
                'name' => $this->t('Sud-Ouest tout compris avec dégustation de rhum', 'All-inclusive Southwest tour with local lunch and rum tasting'),
                'description' => $this->t('La formule tout compris du Sud-Ouest, avec en plus une dégustation de rhum : déjeuner mauricien local et droits d’entrée inclus.', 'The all-inclusive Southwest tour with a rum tasting on top: local Mauritian lunch and entrance fees included.'),
                'place' => $this->t('Trou aux Cerfs, Grand Bassin, Chamarel', 'Trou aux Cerfs, Grand Bassin, Chamarel'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.pexels.com/photos/7836851/pexels-photo-7836851.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 205,
                'categories' => ['tout-compris', 'terrestres'],
                'primary_category' => 'tout-compris',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('Jusqu’à 8 h', 'Up to 8 hours'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Visite privée avec chauffeur', 'Private sightseeing tour with driver'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                    [
                        'label' => $this->t('Repas', 'Meals'),
                        'value' => $this->t('Déjeuner local et dégustation de rhum', 'Local lunch and rum tasting'),
                    ],
                ],
                'highlights' => [
                    $this->t('Déjeuner local, dégustation de rhum et droits d’entrée inclus', 'Local lunch, rum tasting and entrance fees included'),
                    $this->t('Culture hindoue au lac sacré de Grand Bassin', 'Hindu culture at the Grand Bassin sacred lake'),
                    $this->t('Trou aux Cerfs, Gorges de la Rivière Noire et Chamarel', 'Trou aux Cerfs, Black River Gorges and Chamarel'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Trou aux Cerfs et Grand Bassin', 'Trou aux Cerfs and Grand Bassin'),
                        'text' => $this->t('Cratère volcanique, lac sacré hindou et temples.', 'Volcanic crater, sacred Hindu lake and temples.'),
                    ],
                    [
                        'title' => $this->t('Gorges de la Rivière Noire et Chamarel', 'Black River Gorges and Chamarel'),
                        'text' => $this->t('Points de vue, Terre des Sept Couleurs et cascade.', 'Viewpoints, Seven Coloured Earth and waterfall.'),
                    ],
                    [
                        'title' => $this->t('Déjeuner et rhum', 'Lunch and rum'),
                        'text' => $this->t('Repas mauricien local et dégustation de rhum.', 'Local Mauritian meal and rum tasting.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Déjeuner mauricien local', 'Local Mauritian lunch'),
                    $this->t('Dégustation de rhum', 'Rum tasting'),
                    $this->t('Droits d’entrée', 'Entrance fees'),
                ],
                'notes' => [
                    $this->t('Le Grand Bassin peut ne pas être accessible en février ou mars (pèlerinage de Maha Shivaratree).', 'Grand Bassin may not be accessible in February or March (Maha Shivaratree pilgrimage).'),
                ],
                'bring' => [
                    $this->t('Chaussures de marche confortables', 'Comfortable walking shoes'),
                    $this->t('Crème solaire et chapeau', 'Sunscreen and a hat'),
                    $this->t('Eau et appareil photo', 'Water and a camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'aventure-vallee-des-couleurs',
                'sort_order' => 25,
                'name' => $this->t('Tour aventure : Vallée des Couleurs, La Vanille, Gris Gris', 'Adventure tour: La Vallée des Couleurs, La Vanille, Gris Gris'),
                'description' => $this->t('Une journée privée mêlant parcs naturels et côte sauvage, avec des activités optionnelles à La Vallée des Couleurs (quad, tyrolienne et plus).', 'A private day mixing nature parks and the wild coast, with optional activities at La Vallée des Couleurs (quad biking, zip lining and more).'),
                'place' => $this->t('Sud de l’île', 'South of the island'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.unsplash.com/flagged/photo-1587843734892-d18f1e98e17b?auto=format&fit=crop&q=70&w=1200',
                'price' => 132,
                'categories' => ['terrestres'],
                'primary_category' => 'terrestres',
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
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Aventuriers, familles', 'Adventure seekers, families'),
                    ],
                ],
                'highlights' => [
                    $this->t('Activités optionnelles à La Vallée des Couleurs : quad, tyrolienne…', 'Optional activities at La Vallée des Couleurs: quad biking, zip lining…'),
                    $this->t('Parc naturel La Vanille', 'La Vanille Nature Park'),
                    $this->t('Gris Gris et La Roche qui Pleure', 'Gris Gris and La Roche qui Pleure'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('La Vallée des Couleurs', 'La Vallée des Couleurs'),
                        'text' => $this->t('Parc naturel, avec activités payantes en option.', 'Nature park, with optional paid activities.'),
                    ],
                    [
                        'title' => $this->t('La Vanille', 'La Vanille Nature Park'),
                        'text' => $this->t('Faune et plantation.', 'Wildlife and plantation.'),
                    ],
                    [
                        'title' => $this->t('Gris Gris et La Roche qui Pleure', 'Gris Gris and La Roche qui Pleure'),
                        'text' => $this->t('Falaises et points de vue sur la côte sud.', 'Cliffs and viewpoints along the south coast.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                    $this->t('Itinéraire flexible', 'Flexible itinerary'),
                ],
                'excluded' => [
                    $this->t('Activités optionnelles payantes (quad, tyrolienne…)', 'Optional paid activities (quad biking, zip lining…)'),
                    $this->t('Déjeuner et droits d’entrée', 'Lunch and entrance fees'),
                ],
                'bring' => [
                    $this->t('Chaussures de marche confortables', 'Comfortable walking shoes'),
                    $this->t('Crème solaire et chapeau', 'Sunscreen and a hat'),
                    $this->t('Eau et appareil photo', 'Water and a camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'plages-du-nord',
                'sort_order' => 26,
                'name' => $this->t('Les 4 plages du Nord', 'The 4 northern beaches'),
                'description' => $this->t('Une journée de détente et de baignade sur quatre des plus belles plages de Maurice, en véhicule privé climatisé avec chauffeur.', 'A day of relaxing and swimming at four of the most beautiful beaches in Mauritius, in a private air-conditioned vehicle with a driver.'),
                'place' => $this->t('Trou aux Biches, Mont Choisy, La Cuvette, Péreybère', 'Trou aux Biches, Mont Choisy, La Cuvette, Pereybere'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.pexels.com/photos/7836850/pexels-photo-7836850.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 132,
                'categories' => ['terrestres'],
                'primary_category' => 'terrestres',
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
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Détente, familles, couples', 'Relaxing, families, couples'),
                    ],
                ],
                'highlights' => [
                    $this->t('Trou aux Biches, Mont Choisy, La Cuvette et Péreybère', 'Trou aux Biches, Mont Choisy, La Cuvette and Pereybere'),
                    $this->t('Baignade et temps libre à chaque plage', 'Swimming and free time at each beach'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Trou aux Biches et Mont Choisy', 'Trou aux Biches and Mont Choisy'),
                        'text' => $this->t('Longues plages de sable blanc.', 'Long white-sand beaches.'),
                    ],
                    [
                        'title' => $this->t('La Cuvette et Péreybère', 'La Cuvette and Pereybere'),
                        'text' => $this->t('Criques et plage animée du nord.', 'Coves and a lively northern beach.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                ],
                'excluded' => [
                    $this->t('Déjeuner', 'Lunch'),
                ],
                'bring' => [
                    $this->t('Maillot de bain et serviette', 'Swimsuit and towel'),
                    $this->t('Crème solaire et chapeau', 'Sunscreen and a hat'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'tour-artisanat',
                'sort_order' => 27,
                'name' => $this->t('Tour artisanat : thé, rhum, maquettes de bateaux et diamants', 'Craft tour: tea, rum, ship models and diamonds'),
                'description' => $this->t('Un tour culturel privé : usine, plantation et musée du thé de Bois Chéri avec dégustation, rhumerie de Saint-Aubin, atelier artisanal de maquettes de bateaux et musée du diamant.', 'A private cultural tour: the Bois Chéri tea factory, plantation and museum with a tasting, the St. Aubin Rhumerie, an artisanal ship model workshop and the Diamond Museum.'),
                'place' => $this->t('Bois Chéri, Saint-Aubin, sud de l’île', 'Bois Chéri, St. Aubin, south of the island'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.unsplash.com/flagged/photo-1587843734892-d18f1e98e17b?auto=format&fit=crop&q=70&w=1200',
                'price' => 132,
                'categories' => ['terrestres'],
                'primary_category' => 'terrestres',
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
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Culture et savoir-faire locaux', 'Local culture and craftsmanship'),
                    ],
                ],
                'highlights' => [
                    $this->t('Usine de thé de Bois Chéri avec dégustation', 'Bois Chéri tea factory with a tea tasting'),
                    $this->t('Rhumerie de Saint-Aubin', 'St. Aubin Rhumerie'),
                    $this->t('Atelier de maquettes de bateaux et musée du diamant', 'Ship model workshop and Diamond Museum'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Bois Chéri', 'Bois Chéri'),
                        'text' => $this->t('Usine, plantation et musée du thé, avec dégustation.', 'Tea factory, plantation and museum, with a tasting.'),
                    ],
                    [
                        'title' => $this->t('Saint-Aubin', 'St. Aubin'),
                        'text' => $this->t('Rhumerie et domaine.', 'Rhumerie and estate.'),
                    ],
                    [
                        'title' => $this->t('Ateliers et musée', 'Workshop and museum'),
                        'text' => $this->t('Maquettes de bateaux artisanales et musée du diamant.', 'Artisanal ship models and the Diamond Museum.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                ],
                'excluded' => [
                    $this->t('Droits d’entrée, sauf mention contraire', 'Entrance fees unless specified'),
                    $this->t('Déjeuner', 'Lunch'),
                ],
                'bring' => [
                    $this->t('Chaussures de marche confortables', 'Comfortable walking shoes'),
                    $this->t('Crème solaire et chapeau', 'Sunscreen and a hat'),
                    $this->t('Eau et appareil photo', 'Water and a camera'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'tour-shopping',
                'sort_order' => 28,
                'name' => $this->t('Tour shopping : Port-Louis, Caudan, Bagatelle', 'Shopping tour: Port Louis, Caudan Waterfront, Bagatelle Mall'),
                'description' => $this->t('Une journée shopping privée : boutiques locales et internationales du centre commercial de Bagatelle, marché central de Port-Louis et Caudan Waterfront.', 'A private shopping day: local and international stores at Bagatelle Mall, the Central Market in Port Louis and the Caudan Waterfront.'),
                'place' => $this->t('Port-Louis, Bagatelle', 'Port Louis, Bagatelle'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.pexels.com/photos/7836850/pexels-photo-7836850.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 132,
                'categories' => ['terrestres'],
                'primary_category' => 'terrestres',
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
                    [
                        'label' => $this->t('Idéal pour', 'Best for'),
                        'value' => $this->t('Shopping et souvenirs', 'Shopping and souvenirs'),
                    ],
                ],
                'highlights' => [
                    $this->t('Centre commercial moderne de Bagatelle', 'The modern Bagatelle Mall'),
                    $this->t('Marché central de Port-Louis, en plein air', 'The open-air Central Market in Port Louis'),
                    $this->t('Caudan Waterfront', 'Le Caudan Waterfront'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Bagatelle', 'Bagatelle Mall'),
                        'text' => $this->t('Marques locales et internationales.', 'Local and international brands.'),
                    ],
                    [
                        'title' => $this->t('Port-Louis', 'Port Louis'),
                        'text' => $this->t('Marché central animé et Caudan Waterfront.', 'The bustling Central Market and the Caudan Waterfront.'),
                    ],
                ],
                'included' => [
                    $this->t('Véhicule privé climatisé avec chauffeur', 'Private air-conditioned vehicle with driver'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                ],
                'excluded' => [
                    $this->t('Déjeuner et achats', 'Lunch and purchases'),
                ],
                'bring' => [
                    $this->t('Chaussures confortables', 'Comfortable shoes'),
                    $this->t('Espèces pour le marché', 'Cash for the market'),
                ],
            ],
            [
                'type' => 'excursion',
                'slug' => 'randonnee-morne-maconde-chamarel',
                'sort_order' => 29,
                'name' => $this->t('Aventure : Le Morne, Maconde, Terre des Sept Couleurs et cascade', 'Adventure Instagram tour: hike Le Morne, Maconde, 7-Coloured Earth and waterfall'),
                'description' => $this->t('Montée au sommet du Morne Brabant, site UNESCO, panorama sur le lagon, point de vue de Maconde, puis Terre des Sept Couleurs et cascade de Chamarel : les plus beaux décors de photos du Sud-Ouest.', 'Climb to the summit of Le Morne Brabant, a UNESCO site, enjoy views of the lagoon, the Maconde viewpoint, then the Seven Coloured Earth and a waterfall at Chamarel: the south-west’s best photo spots.'),
                'place' => $this->t('Le Morne, Maconde, Chamarel', 'Le Morne, Maconde, Chamarel'),
                'duration' => 'full',
                'kind' => 'terre',
                'image' => 'https://images.pexels.com/photos/7836851/pexels-photo-7836851.jpeg?auto=compress&cs=tinysrgb&w=700',
                'price' => 207,
                'categories' => ['randonnee', 'terrestres'],
                'primary_category' => 'randonnee',
                'facts' => [
                    [
                        'label' => $this->t('Durée', 'Duration'),
                        'value' => $this->t('8 h', '8 hours'),
                    ],
                    [
                        'label' => $this->t('Difficulté', 'Difficulty'),
                        'value' => $this->t('Exigeante près du sommet', 'Challenging near the top'),
                    ],
                    [
                        'label' => $this->t('Type', 'Type'),
                        'value' => $this->t('Randonnée guidée', 'Guided hike'),
                    ],
                    [
                        'label' => $this->t('Rendez-vous', 'Meeting point'),
                        'value' => $this->t('Votre hôtel', 'Your hotel'),
                    ],
                ],
                'highlights' => [
                    $this->t('Sommet du Morne Brabant, l’un des deux sites UNESCO de Maurice', 'Summit of Le Morne Brabant, one of only two UNESCO sites in Mauritius'),
                    $this->t('Vues sur le célèbre lagon mauricien', 'Views over the famous Mauritian lagoon'),
                    $this->t('Point de vue de Maconde, où passe la route côtière', 'The Maconde viewpoint, where the coastal road is built'),
                    $this->t('Terre des Sept Couleurs et cascade de Chamarel', 'The 7-Coloured Earth of Chamarel and a waterfall'),
                ],
                'stops' => [
                    [
                        'title' => $this->t('Le Morne Brabant', 'Le Morne Brabant'),
                        'text' => $this->t('Ascension guidée jusqu’au sommet.', 'Guided climb to the summit.'),
                    ],
                    [
                        'title' => $this->t('Maconde', 'Maconde'),
                        'text' => $this->t('Point de vue pittoresque sur la côte.', 'A picturesque viewpoint over the coast.'),
                    ],
                    [
                        'title' => $this->t('Chamarel', 'Chamarel'),
                        'text' => $this->t('Terre des Sept Couleurs et cascade.', 'Seven Coloured Earth and a waterfall.'),
                    ],
                ],
                'included' => [
                    $this->t('Guide de randonnée', 'Hiking guide'),
                    $this->t('Prise en charge et retour à l’hôtel', 'Hotel pick-up and drop-off'),
                ],
                'excluded' => [
                    $this->t('Droit d’entrée à Chamarel', 'Chamarel entrance fee'),
                    $this->t('Déjeuner', 'Lunch'),
                ],
                'bring' => [
                    $this->t('Chaussures de randonnée et vêtements légers', 'Hiking shoes and lightweight clothing'),
                    $this->t('Eau, crème solaire, lunettes, chapeau', 'Water, sunscreen, sunglasses, hat'),
                ],
            ],
        ];
    }
}
