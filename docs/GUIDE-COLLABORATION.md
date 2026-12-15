# BRIKOL — Guide de développement sans conflits (T02 à T12)

Ce socle commun prépare les routes modulaires, les layouts partagés, les composants Blade, les modèles Eloquent et les constantes métier afin que chaque étudiant développe sa mission sur sa propre branche **sans conflit Git**.

---

## 1. Règles d'or Git

1. Toujours partir de `main` à jour :
   ```bash
   git checkout main
   git pull origin main
   git checkout -b feature/task-TXX-nom-court
   ```
2. **Ne modifiez pas** `routes/web.php`, `resources/views/layouts/*.blade.php`, ni les fichiers d'une autre mission (`routes/tasks/tYY_*.php`).
3. Ajoutez vos routes **uniquement** dans votre fichier `routes/tasks/tXX_*.php`.
4. Créez vos propres contrôleurs et votre propre dossier de vues (`resources/views/<votre-module>/...`).
5. Si une donnée de démonstration supplémentaire vous manque, créez un seeder dédié (ex. `BookingSeeder.php`) plutôt que de réécrire les seeders existants.

---

## 2. Layouts & Composants Blade disponibles

Les barres de navigation et barres latérales détectent automatiquement vos routes dès que vous utilisez les noms de routes prévus (`Route::has(...)`).

| Layout | Usage | Section principale |
| --- | --- | --- |
| `layouts.app` | Pages publiques (accueil, annuaire, fiche artisan, auth) | `@section('content')` |
| `layouts.client` | Espace client (T02, T06) | `@section('workspace')` |
| `layouts.artisan` | Espace artisan (T02, T05, T07) | `@section('workspace')` |
| `layouts.admin` | Back-office admin / agent (T03, T08, T09, T10, T11) | `@section('workspace')` |

### Composants réutilisables

- `<x-status-badge :status="$status" />` : badge couleur unifié (`pending`, `approved`, `accepted`, `completed`, `rescheduled`, `suspended`, `refused`, `rejected`, `cancelled`, `published`, `reported`, `hidden`, `active`, `inactive`).
- `<x-empty-state title="..." message="..." actionUrl="..." actionLabel="..." />` : état vide cohérent.
- `<x-stat-card label="..." value="..." hint="..." />` : carte indicateur KPI.
- `<x-artisan-card :artisan="$artisan" />` : carte artisan pour l'annuaire et la recherche.
- `@include('partials.flash')` : déjà inclus automatiquement dans `layouts.client`, `layouts.artisan` et `layouts.admin` (à inclure dans vos pages publiques `layouts.app` si besoin).

### Classes CSS communes (sans npm ni React)

Utilisez directement : `.page-shell`, `.panel`, `.dashboard-title`, `.grid`, `.form-grid`, `.field`, `.field.full`, `.button`, `.button-light`, `.button-lime`, `.button-danger`, `.button-sm`, `.table-wrap`, `.table`, `.alert-success`, `.alert-error`, `.badge`, `.eyebrow`, `.muted`.

---

## 3. Constantes & Helpers des Modèles (Socle commun)

Utilisez ces constantes au lieu de chaînes libres :

- **`App\Models\User`** : `ROLE_ADMIN` (`admin`), `ROLE_AGENT` (`agent`), `ROLE_ARTISAN` (`artisan`), `ROLE_CLIENT` (`client`), `ROLE_USER` (`user`). Helpers : `hasRole(...)`, `isAdmin()`, `isArtisan()`, `isAgent()`, `isClient()`.
- **`App\Models\Artisan`** : `STATUS_PENDING` (`pending`), `STATUS_APPROVED` (`approved`), `STATUS_SUSPENDED` (`suspended`), `STATUS_REJECTED` (`rejected`). Scope : `Artisan::approved()`. Relations : `user`, `categories`, `neighborhoods`, `services`, `availabilities`, `bookings`, `reviews` (`hasManyThrough`), `portfolioImages`.
- **`App\Models\Booking`** : `STATUS_PENDING` (`pending`), `STATUS_ACCEPTED` (`accepted`), `STATUS_REFUSED` (`refused`), `STATUS_RESCHEDULED` (`rescheduled`), `STATUS_COMPLETED` (`completed`), `STATUS_CANCELLED` (`cancelled`).
- **`App\Models\Review`** : `MODERATION_PUBLISHED` (`published`), `MODERATION_REPORTED` (`reported`), `MODERATION_HIDDEN` (`hidden`). Scope : `Review::published()`.

Middleware multi-rôles disponible : `->middleware(['auth', 'role:admin,agent'])` ou `role:user,client`.

---

## 4. Attribution des fichiers par mission

| Mission | Fichier de routes | Contrôleur(s) suggéré(s) | Dossier de vues | Noms de routes attendus par les layouts |
| --- | --- | --- | --- | --- |
| **T02** Comptes, rôles & profils | `routes/tasks/t02_auth.php` | `AuthController`, `ArtisanRegisterController` | `resources/views/auth/`, `artisan/profile/` | `login`, `register`, `user.dashboard`, `artisan.profile.edit` |
| **T03** Catégories admin *(référence intégrée)* | `routes/tasks/t03_categories.php` | `Admin\CategoryController` | `resources/views/admin/categories/` | `admin.categories.*`, `admin.categories.toggle` |
| **T04** Annuaire & recherche | `routes/tasks/t04_directory.php` | `DirectoryController` | `resources/views/directory/` | `directory.index` |
| **T05** Fiche artisan & services | `routes/tasks/t05_artisan_profile.php` | `ArtisanProfileController` | `resources/views/artisans/` | `artisans.show` |
| **T06** Réservation client | `routes/tasks/t06_client_bookings.php` | `ClientBookingController` | `resources/views/bookings/` | `bookings.index`, `bookings.create`, `bookings.store`, `bookings.show` |
| **T07** Demandes artisan | `routes/tasks/t07_artisan_bookings.php` | `Artisan\DashboardController`, `Artisan\BookingController` | `resources/views/artisan/` | `artisan.dashboard`, `artisan.bookings.index` |
| **T08** Dashboard & validation admin | `routes/tasks/t08_admin_moderation.php` | `Admin\DashboardController`, `Admin\ArtisanModerationController` | `resources/views/admin/artisans/` | `admin.dashboard`, `admin.artisans.index` |
| **T09** Ajout assisté & CSV | `routes/tasks/t09_agent_import.php` | `Agent\ArtisanController`, `Agent\CsvImportController` | `resources/views/agent/` | `agent.artisans.index`, `agent.artisans.create` |
| **T10** Avis & modération | `routes/tasks/t10_reviews.php` | `ReviewController`, `Admin\ReviewModerationController` | `resources/views/admin/reviews/` | `reviews.store`, `admin.reviews.index` |
| **T11** Notifications async | `routes/tasks/t11_notifications.php` | `Services\DemoNotificationProvider`, `Jobs\SendBookingNotification` | `resources/views/admin/notifications/` | `admin.notifications.index` *(contrat : `App\Contracts\NotificationProviderInterface`)* |
| **T12** FR / AR & RTL | `routes/tasks/t12_localization.php` | `LocaleController` | `lang/fr/`, `lang/ar/` | `locale.switch` |

---

## 5. Comptes de démonstration (`php artisan migrate:fresh --seed`)

Mot de passe commun : `password`

- Admin : `admin@demo.com` (`role: admin`)
- Client : `client@demo.com` (`role: user`)
- Artisan validé : `artisan@demo.com` (`role: artisan`, `validation_status: approved`)
- Artisan en attente : `artisan.attente@demo.com` (`role: artisan`, `validation_status: pending`)
- Agent terrain : `agent@demo.com` (`role: agent`)
