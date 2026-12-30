# Apoteka USI — Sistem za upravljanje apotekom

Web aplikacija za upravljanje zalihama lekova, magacinima, porudžbinama, prijemom, prodajom, rashodom i izveštajima u apoteci, sa višekorisničkim pristupom i kontrolom pristupa po ulogama (`magacioner`, `apotekar`, `magistar_farmacije`).

## Korišćene tehnologije i zahtevi

- **PHP** >= 8.2
- **Laravel** 12
- **Composer** >= 2.x
- **Node.js** >= 18 i **npm** (opciono, za Vite frontend resurse; aplikacija koristi Bootstrap 5.3)
- **Baza podataka:** SQLite (lokalno) ili MySQL 8.0 (u Docker / Laravel Sail okruženju)
- **Docker Desktop** (za kontejnerizovano pokretanje putem Laravel Sail-a)
- **Alati:** Laravel Blueprint (`draft.yaml`), **Laravel Breeze** (autentifikacija), Pest (testiranje), Laravel Pint (stil koda), GitHub Actions (CI)

---

## Preuzimanje projekta

```bash
git clone https://github.com/pmancic/apoteka-usi
cd apoteka-usi
```

---

## Lokalno pokretanje (bez Docker-a)

1. **Instalacija zavisnosti:**
   ```bash
   composer install
   npm install
   ```

2. **Konfiguracija `.env` fajla i generisanje ključa:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Podrazumevano aplikacija koristi SQLite (`DB_CONNECTION=sqlite`). Ako fajl baze ne postoji, kreirajte ga:
   ```bash
   touch database/database.sqlite
   ```

3. **Priprema baze podataka i inicijalnih podataka (migracije + seederi):**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Priprema frontend resursa (opciono):**
   ```bash
   npm run build
   ```

5. **Pokretanje aplikacije:**
   ```bash
   php artisan serve
   ```
   Aplikacija je dostupna na: `http://127.0.0.1:8000`
   Za zaustavljanje pritisnite `Ctrl + C`.

---

## Pokretanje u kontejnerizovanom okruženju (Laravel Sail / Docker)

Konfiguracija kontejnera se nalazi u fajlu [`compose.yaml`](compose.yaml) i definiše servise:
- `laravel.test` — PHP 8.3 aplikacioni kontejner
- `mysql` — MySQL 8.0 baza podataka

1. **Priprema `.env` fajla za MySQL (Sail):**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=apoteka_usi
   DB_USERNAME=sail
   DB_PASSWORD=password
   ```

2. **Pokretanje kontejnera:**
   ```bash
   ./vendor/bin/sail up -d
   ```
   *(ili `docker compose up -d`)*

   > MySQL je na računaru izložen na portu **3307** (da ne bi bilo konflikta sa lokalnim MySQL-om / XAMPP-om na 3306). Port se može promeniti promenljivom `FORWARD_DB_PORT` u `.env` fajlu. Ako je port 80 zauzet, postavite npr. `APP_PORT=8080`. Unutar kontejnera aplikacija se i dalje povezuje na `mysql:3306`.

3. **Migracije i seederi unutar kontejnera:**
   ```bash
   ./vendor/bin/sail artisan key:generate
   ./vendor/bin/sail artisan migrate:fresh --seed
   ```

4. Aplikacija je dostupna na: `http://localhost`

5. **Zaustavljanje kontejnera:**
   ```bash
   ./vendor/bin/sail down
   ```

---

## Demonstracioni korisnici

Lozinka za sve test naloge je: **`password`**

| Korisničko ime | Ime i prezime | Uloga | Ovlašćenja |
| :--- | :--- | :--- | :--- |
| `mpetrovic` | Marko Petrović | Magistar farmacije | Roba CRUD, Magacini CRUD, Izveštaji CRUD, Porudžbine (kreiranje, odobravanje/odbijanje), Prodaja, Rashod |
| `jjovanovic` | Jelena Jovanović | Apotekar | Prodaja, Rashod, slanje Porudžbine na odobrenje, pregled kataloga i zaliha |
| `nnikolic` | Nikola Nikolić | Magacioner | Prijem robe (ručni i po odobrenim porudžbinama), pregled magacina i zaliha |

---

## REST API

Implementiran je REST API resurs za katalog robe (`/api/roba`) bez dodatne autentifikacije za lokalni razvoj i testiranje, sa JSON odgovorima (`RobaResource`):

| Metoda | Ruta | Opis | Status kod |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/roba` | Lista sve robe (podržava `?q=` pretragu) | `200 OK` |
| `POST` | `/api/roba` | Dodavanje nove robe | `201 Created` / `422` |
| `GET` | `/api/roba/{roba}` | Detalji jednog artikla | `200 OK` / `404` |
| `PUT` / `PATCH` | `/api/roba/{roba}` | Izmena artikla | `200 OK` / `422` |
| `DELETE` | `/api/roba/{roba}` | Brisanje artikla | `204 No Content` / `409` |

Primer poziva:
```bash
curl -H "Accept: application/json" http://127.0.0.1:8000/api/roba
```

---

## Pokretanje testova i provera stila koda

- **Pokretanje svih testova (Unit + Feature):**
  ```bash
  php artisan test
  ```
- **Pokretanje pojedinačnog test fajla ili metode:**
  ```bash
  php artisan test tests/Unit/RobaUnitTest.php
  php artisan test --filter=rashod_zahteva_razlog_i_umanjuje_stanje_zaliha
  ```
- **Provera stila koda (Laravel Pint — bez izmene fajlova):**
  ```bash
  vendor/bin/pint --test
  ```

---

## Licenca

Projekat je licenciran pod **MIT licencom** — detalji se nalaze u fajlu [`LICENSE`](LICENSE).
