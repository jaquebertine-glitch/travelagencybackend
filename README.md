# Lotus Holidays : backend Laravel

API REST (Laravel 13, PHP 8.3+) pour le site Lotus Holidays : catalogue d'excursions et de circuits bilingue (FR/EN), demandes de réservation, formulaire de contact, newsletter et back-office par API.

> Ce projet est **volontairement séparé** du front Angular : il n'y a encore aucune connexion entre les deux.
> Il reprend exactement les données et les formulaires du front actuel (voir `docs/API.md`, section « Correspondance avec le front »).

## Démarrage rapide

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # SQLite pour démarrer (ou configurez MySQL dans .env)
php artisan migrate --seed            # tables + catalogue + compte administrateur
php artisan storage:link              # pour les photos envoyées depuis le back-office
php artisan serve                     # http://localhost:8000
```

Test rapide : `curl http://localhost:8000/api/v1/activities/dauphins-volcans?lang=en`

- **Compte administrateur** créé par le seeder : `admin@lotusholidays.test` / `password`
  (modifiables dans `.env` avant `migrate --seed` ; **changez-les en production**).
- **Données de départ** : les seeders PHP reprennent les données statiques du front Angular (`tours.data.ts`). Pour les recharger sans toucher aux réservations : `php artisan db:seed --class=CatalogSeeder` (idempotent, clé = slug).
- **E-mails** : par défaut `MAIL_MAILER=log`, les messages sont écrits dans `storage/logs/laravel.log`.
  Passez à `smtp` (ou Mailgun, SES…) dans `.env` pour les envoyer vraiment.
- **Tests** : `php artisan test` (SQLite en mémoire, aucun e-mail réel).

## Ce que contient l'API

| Domaine | Description |
|---|---|
| Catalogue | 11 catégories, 28 excursions et 1 circuit (forfait 3 jours), textes FR/EN, prix, formule privée, horaires, programme, inclus/non inclus |
| Réservations | `POST /bookings` : prix recalculé côté serveur, référence `LH-AAMMJJ-XXXX`, e-mail au client et à l'équipe, suivi par référence + e-mail |
| Contact | `POST /contact` : message enregistré + e-mail à l'équipe, champ piège anti-robot |
| Newsletter | `POST /newsletter` : inscription, e-mail de bienvenue, lien de désinscription |
| Réglages | `GET /settings/contact` : adresse, téléphone, e-mail, lien de carte |
| Back-office | Connexion par jeton (Sanctum), tableau de bord, CRUD activités et catégories, gestion des réservations (confirmer / annuler avec e-mail), messages, abonnés (export CSV), envoi de photos |

Toute la liste des routes, avec exemples, est dans **`docs/API.md`**.

## Structure

```
app/
  Enums/            ActivityType, BookingStatus, Formula
  Http/
    Controllers/Api/V1/         API publique
    Controllers/Api/V1/Admin/   back-office
    Requests/                   validation (formulaires publics et admin)
    Resources/                  forme des réponses JSON (langue appliquée)
    Middleware/                 SetLocale (?lang=fr|en), EnsureUserIsAdmin
  Mail/             5 e-mails (accusé de réception, alerte équipe, statut, contact, newsletter)
  Models/           Activity, Category, Booking, ContactMessage, NewsletterSubscriber, User
  Services/         BookingPricing (calcul du prix)
  Support/          Localizer (textes {fr,en}), Money, ReferenceGenerator
config/lotus.php    adresse, téléphone, e-mail d'alerte, horaires par défaut, voyageurs max
database/
  migrations/       users, jetons, catégories, activités, réservations, contact, newsletter
  seeders/          CatalogSeeder (appelle CategorySeeder, CircuitSeeder, LandExcursionSeeder,
                    DolphinExcursionSeeder, SeaExcursionSeeder), AdminSeeder ; trait Concerns/SeedsActivities
lang/{fr,en}/mail.php   textes des e-mails
resources/views/mail/   gabarits des e-mails
routes/api.php      toutes les routes /api/v1
tests/Feature/      catalogue, réservations, contact/newsletter, back-office
docs/API.md         documentation de l'API
```

## Règles métier importantes

- **Langues** : tous les textes sont stockés en `{"fr": "…", "en": "…"}`. L'API répond dans la langue de `?lang=fr|en` (sinon l'en-tête `X-Locale`, sinon `Accept-Language`, sinon français).
- **Prix** : en euros. `price` = par personne (formule standard) ; `private_price` = tarif du **groupe** (formule privée). Total standard = `price × voyageurs` ; total privé = `private_price`. Sans prix, le total est `null` (« sur demande »).
- **Réservation** : statuts `pending → confirmed / cancelled → completed`. Aucun paiement en ligne n'est géré : la demande est confirmée manuellement par l'équipe (comme sur le front).
- **Date de voyage** : à partir d'aujourd'hui, à l'heure de Maurice (`Indian/Mauritius`).
- **Catégories** : une activité a une catégorie principale et des catégories associées. La catégorie `exclusives` regroupe automatiquement les activités qui ont une formule privée (comme sur le front).
- **Suppression d'une activité** : « douce » (corbeille), pour garder l'historique des réservations.

## Mise en production (liste de contrôle)

1. `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` en HTTPS.
2. Base MySQL/MariaDB/PostgreSQL, puis `php artisan migrate --force`.
3. Mot de passe administrateur fort (`ADMIN_PASSWORD`) avant le seeder, ou changez-le ensuite.
4. E-mails SMTP réels + `LOTUS_ADMIN_EMAIL` (reçoit les alertes) + `MAIL_FROM_ADDRESS`.
5. `CORS_ALLOWED_ORIGINS` = l'adresse du front (ex. `https://www.lotusholidays.com`).
6. Pour des e-mails asynchrones : `QUEUE_CONNECTION=database`, `php artisan queue:table` + `migrate`, et un worker (`php artisan queue:work`).
7. `php artisan config:cache route:cache view:cache` et pointez le serveur web sur `public/`.

## Connexion avec le front Angular

Le front (`lotus-holidays`) est connecté à cette API : `environment.apiUrl = http://localhost:8000/api/v1`.

- Autorisez son adresse dans `.env` : `CORS_ALLOWED_ORIGINS=http://localhost:4200` (en production : l'adresse du site).
- Le front demande les textes avec `?lang=all` (les deux langues d'un coup) pour changer de langue sans nouvel appel.
- Les formulaires du front envoient exactement les champs décrits dans `docs/API.md` (`/bookings`, `/contact`, `/newsletter`).
- Le back-office du site Angular (`/admin`) utilise les routes `/api/v1/admin/*` avec le jeton obtenu à la connexion.
- Les prix affichés par le front sont indicatifs : **le serveur recalcule toujours le total**.
