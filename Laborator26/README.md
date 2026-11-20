# Sarcinile mele

Aplicație web pentru autentificare și gestionarea unei liste personale de sarcini. Proiectul este realizat în **PHP procedural**, cu **MySQL/MariaDB** și **PDO**. Sunt utilizate sesiuni PHP pentru autentificare și un cookie pentru tema interfeței.

## 1. Cerințe tehnice

- PHP 8.x, cu extensiile `pdo` și `pdo_mysql` activate;
- MySQL 8.x sau MariaDB și un server HTTP (Apache, inclus în XAMPP, de exemplu);
- browser web modern;
- phpMyAdmin sau un client MySQL pentru importarea schemei.

Nu sunt necesare Composer, Node.js sau biblioteci externe.

## 2. Instalare

1. Extrageți directorul `Laborator26` în `C:\xampp\htdocs\` (Windows) sau în directorul rădăcină al serverului local.
2. Porniți **Apache** și **MySQL** din XAMPP.
3. Deschideți `http://localhost/phpmyadmin`, selectați **Import** și importați `Laborator26/schema.sql`. Acesta creează baza de date `lab_uc7` și tabelele `users`, `tasks`.
4. Copiați `db.example.php` ca `db.local.php` și introduceți credențialele **locale** ale bazei de date. Nu publicați `db.local.php`.
5. Verificați în `php.ini` că extensia `pdo_mysql` este activă. Reporniți Apache dacă ați modificat configurația PHP.
6. Accesați `http://localhost/Laborator26/`.
7. Deschideți „Creare cont”, înregistrați un utilizator și autentificați-vă.

În loc de `db.local.php` se pot utiliza variabilele de mediu `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` și `DB_PASSWORD`. Dacă nu sunt configurate, aplicația încearcă `127.0.0.1:3306`, baza `lab_uc7`, utilizator `root`, parolă goală (configurația locală uzuală din XAMPP).

### Observație privind confidențialitatea

`db.local.php` este exclus prin `.gitignore`. Regula `.htaccess` împiedică accesul direct HTTP prin Apache la fișierele de configurare și la schema SQL. Pentru publicarea pe internet se recomandă stocarea secretelor în afara directorului public al serverului.

## 3. Organizarea fișierelor

| Fișier | Rol |
|---|---|
| `index.php` | Redirecționare la autentificare sau panou |
| `config.php` | Inițializare sesiune, configurare cookie de sesiune, token CSRF |
| `functions.php` | Funcții procedurale pentru validare, escapare, redirecționări |
| `db.php` | Conectare MySQL prin PDO în `try/catch` |
| `db.example.php` | Exemplu de configurare locală (fără credențiale reale) |
| `schema.sql` | Structura bazei de date |
| `register.php` | Înregistrare cont, validare, hash parolă |
| `login.php` | Autentificare și creare sesiune |
| `dashboard.php` | Lista personală, filtre, statistici și formular de adăugare |
| `task_add.php` | Inserare sarcină prin POST |
| `task_update.php` | Modificare status prin POST |
| `task_delete.php` | Ștergere sarcină prin POST |
| `preferinte.php` | Cookie-ul pentru tema light/dark |
| `logout.php` | Invalidare sesiune și deconectare |
| `partials/` | Antetul și subsolul interfeței |
| `style.css` | Stilizare responsive pentru ambele teme |
| `teste/` | Pașii de testare și interogări de verificare |
| `capturi/` | Locul capturilor reale, realizate după instalare |

## 4. Modelul bazei de date

```text
+-----------------------+                +-------------------------+
| users                 |                | tasks                   |
+-----------------------+                +-------------------------+
| id (PK)               |  1 -------- N  | id (PK)                 |
| username (UNIQUE)     |----------------| user_id (FK -> users.id)|
| password_hash         |                | title                   |
| created_at            |                | status                  |
+-----------------------+                | created_at              |
                                         +-------------------------+
```

Un utilizator poate avea mai multe sarcini. `tasks.user_id` identifică proprietarul sarcinii și este cheie externă către `users.id`; ștergerea utilizatorului determină ștergerea sarcinilor sale (`ON DELETE CASCADE`).

Interogările pentru listare, modificare și ștergere folosesc `user_id` extras exclusiv din `$_SESSION['user_id']`, nu din formulare sau parametri URL.

## 5. Funcționalități

1. Înregistrare cu nume de utilizator de 3–50 caractere și parolă de minimum 8 caractere. Pentru a evita trunchierea în algoritmul bcrypt utilizat implicit, parola este limitată la 72 de octeți. Parola este salvată exclusiv prin `password_hash(..., PASSWORD_DEFAULT)`.
2. Autentificare cu interogare pregătită și `password_verify()`. După autentificare se execută `session_regenerate_id(true)`; în sesiune se păstrează `user_id`, `username` și tokenul CSRF necesar formularelor.
3. Adăugare sarcini (titlu 1–150 caractere), vizualizare, filtrare după status, marcare drept finalizată sau nouă și ștergere.
4. Protecție împotriva accesului la sarcinile altui cont prin condiția `WHERE id = :id AND user_id = :user_id`.
5. Token CSRF de 32 de octeți, verificat prin `hash_equals()` la toate formularele POST care schimbă date sau starea sesiunii.
6. Afișarea datelor provenite de la utilizator prin `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
7. Comutare temă light/dark cu cookie `tema` valabil 7 zile, `HttpOnly`, `SameSite=Lax`, `path=/`, `Secure` pe HTTPS. Cookie-ul temei **nu conține date de autentificare**.
8. Deconectare prin curățarea sesiunii, ștergerea cookie-ului de sesiune și `session_destroy()`. Tema rămâne activă la următoarea conectare.

Toate operațiile SQL cu date (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) folosesc `PDO::prepare()` și `execute()`. Nu sunt folosite clase definite în proiect, ORM, MVC sau framework.

## 6. Conturi de test locale

După instalare, creați prin formular următoarele două conturi, folosind parole de test alese local (nu parole reale):

| Cont | Nume de utilizator propus | Utilizare |
|---|---|---|
| A | `test_elev_a` | Adaugă două sarcini și finalizează una |
| B | `test_elev_b` | Adaugă o sarcină; nu trebuie să vadă sau să poată modifica sarcinile contului A |

Nu sunt livrate conturi preconfigurate sau parole în clar în fișierul SQL. Conturile se creează în instalarea locală, astfel încât hash-urile sunt generate de PHP.

## 7. Testarea funcțională și de securitate

Pașii detaliați sunt în [`teste/VERIFICARE.md`](teste/VERIFICARE.md), inclusiv **T1–T8**, rezultatele așteptate și comenzile pentru capturile solicitate. Interogările SQL de verificare se găsesc în [`teste/verificari.sql`](teste/verificari.sql).

**Stare la livrare:** toate fișierele PHP au trecut verificarea sintactică, iar verificările HTTP pentru formulare, CSRF, tema cookie și accesul neautentificat au reușit. Detalii în [`teste/RAPORT_VALIDARE.md`](teste/RAPORT_VALIDARE.md). Testele care necesită MySQL, două conturi și capturi din browser trebuie executate după instalarea locală; ele nu sunt raportate drept trecute înainte de execuție.

## 8. Fișierele pentru predare

Arhiva include fișierele PHP, CSS, schema SQL, documentația și scenariile de testare. După instalarea proiectului, realizați capturile pentru:

- **T1:** conturile A și B au sarcini diferite;
- **T3:** în `users.password_hash` sunt hash-uri, nu parole;
- **T5:** cererea POST fără CSRF valid primește `403 Forbidden`;
- **T7:** după logout, accesul direct la `dashboard.php` redirecționează către `login.php`.

Salvați capturile în `capturi/` conform instrucțiunilor din acel director, apoi refaceți arhiva pentru predarea practică.

## 9. Documentație PHP

- PDO: <https://www.php.net/manual/en/pdo.prepare.php>
- Parole: <https://www.php.net/manual/en/function.password-hash.php>
- Sesiuni: <https://www.php.net/manual/en/function.session-start.php>
- Cookie-uri: <https://www.php.net/manual/en/function.setcookie.php>
