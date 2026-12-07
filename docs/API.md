# API Lotus Holidays : v1

Base : `http://localhost:8000/api/v1` · JSON uniquement · prix en euros.

## Généralités

- **Langue** : `?lang=fr|en` (sinon `X-Locale`, sinon `Accept-Language`, sinon `fr`). `?lang=all` renvoie les textes bruts dans les deux langues (`{ "fr": …, "en": … }`) : c'est ce que le front Angular utilise pour changer de langue sans recharger.
- **Erreurs de validation** : `422` `{ "message": "...", "errors": { "champ": ["..."] } }`.
- **Introuvable** : `404`. **Non connecté** : `401`. **Pas administrateur** : `403`. **Trop de requêtes** : `429`.
- **Pagination** (listes) : `data`, `links`, `meta` (`current_page`, `last_page`, `total`…) ; `?page=` et `?per_page=` (max 100).
- **Back-office** : en-tête `Authorization: Bearer <jeton>` (jeton obtenu par `POST /admin/login`, valable 7 jours).

## Catalogue public

| Méthode | Route | Description |
|---|---|---|
| GET | `/health` | Vérification de service |
| GET | `/categories` | Catégories d'excursions (`slug`, `label`) |
| GET | `/activities` | Liste. Filtres : `type=excursion\|circuit`, `category=<slug>`, `search=`, `private=1`, `per_page=`. `view=card` pour une liste allégée |
| GET | `/activities/{slug}` | Détail complet |
| GET | `/activities/{slug}/related` | 3 activités liées (même catégorie d'abord) |
| GET | `/settings/contact` | Adresse, téléphone, e-mail, lien de carte |

Exemple : `GET /activities/dauphins-volcans?lang=en`

```json
{
  "data": {
    "id": 5, "type": "excursion", "slug": "dauphins-volcans",
    "name": "Dolphins & Mauritius Volcanic Wonders Tour",
    "description": "…", "place": "Tamarin Bay, Trou aux Cerfs, Chamarel",
    "route": null, "tag": null, "duration": "full", "kind": "mer", "days": null,
    "image": "https://…", "price": 204, "private_price": 549, "currency": "EUR",
    "price_note": "Price shown for 5 December 2026", "slots": ["07:30"],
    "category": "dauphins", "categories": ["dauphins", "terrestres"], "has_private": true,
    "gallery": [],
    "facts": [{ "label": "Duration", "value": "Up to 8 hours" }],
    "highlights": ["…"], "stops": [{ "title": "…", "text": "…" }],
    "included": ["…"], "excluded": ["…"], "notes": ["…"], "bring": ["…"]
  }
}
```

Pour un circuit, `route` est la liste des étapes, `days` le nombre de jours, `tag` le type, et `stops` le programme jour par jour.

## Réservation

### `POST /bookings` (6 / minute / IP)

```json
{
  "activity": "dauphins-volcans",
  "formula": "shared",
  "travel_date": "2026-12-20",
  "slot": "07:30",
  "travellers": 2,
  "first_name": "Marie", "last_name": "Dupont",
  "email": "marie@example.com", "phone": "+230 5900 0000",
  "hotel": "Hôtel Exemple, Grand Baie",
  "notes": "Allergie aux arachides",
  "locale": "fr",
  "accept_terms": true
}
```

- `formula` : `shared` (défaut) ou `private` (seulement si l'activité a `private_price`).
- `slot` : un des `slots` de l'activité (par défaut le premier). `travel_date` : aujourd'hui ou plus tard.
- `travellers` : 1 à 12. Le **prix est recalculé par le serveur** (le front ne l'envoie pas).

Réponse `201` :

```json
{
  "data": {
    "reference": "LH-261204-AB12", "status": "pending",
    "activity": { "slug": "dauphins-volcans", "type": "excursion", "name": "…" },
    "formula": "shared", "travel_date": "2026-12-20", "slot": "07:30", "travellers": 2,
    "unit_price": 204, "total": 408, "currency": "EUR",
    "customer": { "first_name": "Marie", "last_name": "Dupont", "email": "…", "phone": "…", "hotel": "…" },
    "notes": "…", "created_at": "2026-12-04T10:00:00+04:00"
  }
}
```

Deux e-mails partent : un accusé de réception au client (dans sa langue) et une alerte à `LOTUS_ADMIN_EMAIL`.

### `POST /bookings/lookup` (10 / minute / IP)

`{ "reference": "LH-261204-AB12", "email": "marie@example.com" }` → même réponse que ci-dessus, ou `404`.

## Contact et newsletter

### `POST /contact` (5 / minute / IP)

```json
{ "name": "Paul Martin", "email": "paul@example.com", "phone": "", "subject": "custom",
  "message": "Nous voudrions un circuit de 5 jours.", "locale": "fr", "consent": true }
```

`subject` : `info`, `booking`, `custom`, `other`. Le champ `website` doit rester vide (piège à robots). Réponse `201` `{ "message": "ok", "id": 1 }`.

### `POST /newsletter` (5 / minute / IP)

`{ "email": "lea@example.com", "locale": "fr" }` → `201`. Un e-mail de bienvenue contient le lien `GET /newsletter/unsubscribe/{token}`.

## Back-office (jeton + administrateur)

| Méthode | Route | Description |
|---|---|---|
| POST | `/admin/login` | `{ email, password }` → `{ token, user }` (5 / minute) |
| POST | `/admin/logout` · GET `/admin/me` | Déconnexion · utilisateur courant |
| GET | `/admin/dashboard` | Réservations par statut, à venir, chiffre d'affaires confirmé, messages non lus, abonnés |
| GET/POST | `/admin/activities` | Liste (`type`, `search`, `active`) · création |
| GET/PUT/PATCH/DELETE | `/admin/activities/{id}` | Détail brut (textes FR+EN) · modification · corbeille |
| GET/POST/PUT/DELETE | `/admin/categories[/{id}]` | Catégories |
| GET | `/admin/bookings` | Filtres : `status`, `from`, `to` (date du voyage), `activity` (slug), `search`, `sort`, `direction` |
| GET | `/admin/bookings/{id}` | Détail |
| PATCH | `/admin/bookings/{id}/status` | `{ status: pending\|confirmed\|cancelled\|completed, admin_note?, notify? }` : e-mail au client si confirmé/annulé (`notify` vrai par défaut) |
| DELETE | `/admin/bookings/{id}` | Suppression |
| GET/PATCH/DELETE | `/admin/contact-messages[/{id}]` | Messages (`status` : new, read, replied) |
| GET | `/admin/newsletter-subscribers` · `/export` | Liste · CSV des abonnés actifs |
| DELETE | `/admin/newsletter-subscribers/{id}` | Suppression |
| POST | `/admin/media` | Photo (multipart, champ `image`, jpg/png/webp, 5 Mo) → `{ url }` |

Création d'une activité (`POST /admin/activities`) : les textes sont toujours `{ "fr": "…", "en": "…" }`.

```json
{
  "type": "excursion", "slug": "nouvelle-sortie",
  "name": { "fr": "Nouvelle sortie", "en": "New trip" },
  "description": { "fr": "…", "en": "…" },
  "place": { "fr": "Lagon", "en": "Lagoon" },
  "duration": "half", "kind": "mer", "price": 99, "private_price": null, "slots": ["09:00", "14:00"],
  "facts": [{ "label": { "fr": "Durée", "en": "Duration" }, "value": { "fr": "Demi-journée", "en": "Half day" } }],
  "highlights": [{ "fr": "…", "en": "…" }],
  "stops": [{ "title": { "fr": "…", "en": "…" }, "text": { "fr": "…", "en": "…" } }],
  "included": [], "excluded": [], "notes": [], "bring": [],
  "categories": ["en-mer"], "primary_category": "en-mer", "is_active": true
}
```

## Correspondance avec le front Angular

| Front (Angular) | API |
|---|---|
| `CATEGORIES` | `GET /categories` |
| `EXCURSIONS` / `CIRCUITS` (`tours.data.ts`) | `GET /activities` (`type=excursion` / `circuit`) |
| `Excursion.category` + `also` | `category` + `categories` |
| `Excursion.private` | `private_price` (`has_private`) |
| `Excursion.priceNote` | `price_note` |
| `Excursion.stops` / `Circuit.itinerary` | `stops` |
| `Circuit.notIncluded` | `excluded` |
| `Excursion.slots` (sinon défaut selon `duration`) | `slots` (défaut appliqué par l'API) |
| Fiche détail `/excursions/:slug`, `/circuits/:slug` | `GET /activities/{slug}` + `/related` |
| Liste filtrée par catégorie | `GET /activities?category=…` (« exclusives » inclus) |
| Page `/booking` (3 étapes) | `POST /bookings` avec `activity`, `formula`, `travel_date`, `slot`, `travellers`, coordonnées, `accept_terms` |
| Page `/contact` (formulaire) | `POST /contact` · `GET /settings/contact` |
| Newsletter (accueil) | `POST /newsletter` |
| Langue FR/EN | `?lang=` ou `X-Locale` |
