# Cloud aplikacija – Laravel 11

Jednostavna "cloud" aplikacija za upload, download i brisanje datoteka, s ulogama korisnika i ograničenim prostorom za pohranu.

## Funkcionalnosti

- Prijava korisničkim imenom i lozinkom
- Korisnici mogu imati jednu ili više uloga (`super_admin`, `admin`, `user`) – many-to-many preko pivot tablice `role_user`
- **User**: upload, pregled, download i brisanje vlastitih datoteka; uređivanje profila; prikaz preostalog prostora (zadano 3 GB)
- **Super administrator**: pregled svih datoteka sa stupcem *Added By*, download i brisanje bilo koje datoteke; pregled svih korisnika s ulogom *user* i njihovog preostalog prostora
- Paginacija (5 datoteka po stranici)
- Ikona datoteke ovisi o ekstenziji
- Vlastiti middleware `RoleMiddleware` za ograničavanje pristupa prema ulozi

## Tehnologije

- PHP 8.2+, Laravel 11, MySQL
- Bootstrap 5 i Bootstrap Icons (CDN)

## Pokretanje

```bash
git clone <url-repozitorija>
cd cloud-app
composer install
cp .env.example .env
php artisan key:generate
```

U `.env` postaviti podatke za MySQL bazu (zadano `cloud_app`, korisnik `root`), napraviti bazu pa:

```bash
php artisan migrate --seed
php artisan serve
```

Za upload većih datoteka u `php.ini` povećati `upload_max_filesize` i `post_max_size` (npr. 100M).

## Testni korisnici

Lozinka za sve: `password`

| Korisničko ime | Uloge |
|---|---|
| `superadmin` | super_admin |
| `user` | user (8 testnih datoteka – za prikaz paginacije) |
| `Ana7` | admin, user (primjer korisnika s više uloga) |

Seeder dodatno stvara 5 nasumičnih korisnika s 0–6 datoteka.

## Struktura

| Dio | Lokacija |
|---|---|
| Migracije | `database/migrations` |
| Factories | `database/factories` (`UserFactory`, `DocumentFactory`) |
| Seeder | `database/seeders/DatabaseSeeder.php` |
| Middleware | `app/Http/Middleware/RoleMiddleware.php` (alias `role` u `bootstrap/app.php`) |
| Kontroleri | `app/Http/Controllers` (`Auth/LoginController`, `DocumentController`, `AdminController`, `ProfileController`) |
| Predlošci | `resources/views` |

## Napomene

- **Laravel 11** je korišten jer ga zadatak traži. Ta verzija više nema sigurnosnu podršku, pa Composer po defaultu blokira instalaciju; u `composer.json` je zato isključen `audit.block-insecure`. Za produkciju bi trebalo prijeći na aktualnu verziju.
- Datoteke se spremaju u privatni `storage` pod nasumičnim imenom i dostupne su samo kroz kontroler, koji provjerava je li korisnik vlasnik datoteke ili super administrator.
- Testne datoteke iz seedera imaju izmišljenu veličinu u bazi (radi realnog prikaza kvote), a na disku su male tekstualne datoteke.
- Popis korisnika koristi `withCount`/`withSum`, a popis svih datoteka eager loading (`with('user')`), kako bi se izbjegao N+1 problem.