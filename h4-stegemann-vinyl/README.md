# Stegemann Vinyl — systeemdocumentatie

Webshop en forum voor platenzaak Stegemann Vinyl, gebouwd met een standaard CMS:
WordPress met WooCommerce (winkel) en bbPress (forum). Hackathon 4, kerntaak B1-K1.

De hele inrichting staat als code in deze map. Je bouwt de omgeving met één script
opnieuw op, dus het resultaat is herhaalbaar en controleerbaar.

- Ontwerp (bron van waarheid): [docs/ontwerp/ontwerpdocument.md](docs/ontwerp/ontwerpdocument.md)
- Voor de familie Stegemann: [docs/gebruikershandleiding.md](docs/gebruikershandleiding.md)
- Voor de beheerder: [docs/servicedocument.md](docs/servicedocument.md)

---

## 1. Opzetten

Je hebt Docker Desktop nodig (met `docker compose`). Verder niets: PHP, MySQL en
WP-CLI draaien allemaal in containers.

```bash
cd h4-stegemann-vinyl
cp .env.example .env     # en vul eigen wachtwoorden in
./scripts/setup.sh
```

`setup.sh` duurt een paar minuten (WordPress, plug-ins en vertalingen worden
gedownload) en doet dit:

1. Containers starten en wachten tot WordPress zijn `wp-config.php` heeft gemaakt.
2. WordPress installeren, Nederlands activeren, tagline, tijdzone Europe/Amsterdam,
   Nederlandse datumnotatie en permalinks `/%postname%/`.
3. Thema Storefront en de vier plug-ins installeren. **Eerst de nl_NL-vertalingen,
   daarna activeren** — anders maakt WooCommerce zijn pagina's met Engelse namen aan.
   Daarna `akismet` en `hello` verwijderen, auto-updates aanzetten en de bestellingen
   in de WooCommerce-ordertabellen (HPOS) laten opslaan.
4. De zes provision-bestanden uitvoeren en de permalinks doorspoelen.

Als alles goed is gegaan:

| | |
| --- | --- |
| Website | <http://localhost:8080> |
| Beheer | <http://localhost:8080/wp-admin/> (gebruiker uit `WP_ADMIN_USER`) |
| E-mail | <http://localhost:8025> (Mailpit vangt alle uitgaande mail op) |

Opnieuw beginnen met een schone database:

```bash
docker compose down -v && ./scripts/setup.sh
```

`setup.sh` stopt met een melding als WordPress al geïnstalleerd is, zodat je nooit
per ongeluk over een bestaande winkel heen werkt.

### .env

`.env` staat in `.gitignore` en komt nooit in git. `.env.example` is het voorbeeld.

| Variabele | Waarvoor |
| --- | --- |
| `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_ROOT_PASSWORD` | MariaDB |
| `WP_PORT`, `MAILPIT_PORT`, `WP_URL` | poorten en de URL van de site |
| `WP_ADMIN_USER`, `WP_ADMIN_PASSWORD`, `WP_ADMIN_EMAIL` | het beheerdersaccount |
| `DEMO_USER_PASSWORD` | wachtwoord van de vijf demo-accounts |

---

## 2. Containers

| Service | Image | Doel |
| --- | --- | --- |
| `wordpress` | `wordpress:php8.3-apache` | de website, op poort `WP_PORT` (8080) |
| `db` | `mariadb:11.4` | de database, met healthcheck zodat WordPress pas start als de database klaar is |
| `cli` | `wordpress:cli-php8.3` | WP-CLI, voor inrichten, back-ups en updates. Zit in profiel `cli`, dus start niet mee met `docker compose up` |
| `mailpit` | `axllent/mailpit` | vangt alle uitgaande e-mail op, op poort `MAILPIT_PORT` (8025) |

Twee named volumes: `db_data` (de database) en `wp_data` (de WordPress-bestanden).
`docker compose down -v` gooit die weg.

De `cli`-container draait als `33:33`, dezelfde uid/gid als `www-data` in de
wordpress-container. Anders krijgt WordPress bestanden te zien die het niet mag
aanpassen.

Twee constanten komen via `WORDPRESS_CONFIG_EXTRA` in `wp-config.php`:

- `DISALLOW_FILE_EDIT = true` — de bestandseditor in het dashboard staat uit.
- `WP_AUTO_UPDATE_CORE = 'minor'` — kleine (beveiligings)updates gaan automatisch.

Het image evalueert die variabele **tijdens het draaien**, niet bij het aanmaken van
`wp-config.php`. Daarom staat hij ook op de `cli`-service: anders ziet WP-CLI de
constanten niet en kun je ze niet controleren.

---

## 3. Mapstructuur

```
h4-stegemann-vinyl/
├── docker-compose.yml       de vier containers
├── .env.example             voorbeeldinstellingen (.env zelf staat niet in git)
├── mu-plugins/
│   └── local-mail.php       stuurt uitgaande mail naar Mailpit
├── provision/               de inrichting, als PHP voor `wp eval-file`
│   ├── store.php            WooCommerce: land, btw, voorraad, accounts, betalen, verzenden
│   ├── pages.php            pagina's, winkelwagen/afrekenen, winkel als homepage
│   ├── catalog.php          genres en de 15 demo-platen
│   ├── community.php        accounts, rollen, bbPress-instellingen, forums en topics
│   ├── navigation.php       hoofdmenu en footermenu
│   └── maintenance.php      back-upschema van UpdraftPlus
├── scripts/
│   ├── lib.sh               laadt .env en levert de wp()-functie
│   ├── setup.sh             alles vanaf nul
│   ├── backup.sh            database + wp-content naar backups/<datum-tijd>/
│   ├── restore.sh           een back-up terugzetten, met bevestiging
│   └── update.sh            back-up, daarna core, plug-ins, thema's en vertalingen
├── backups/                 staat in .gitignore
└── docs/
    ├── ontwerp/             het ontwerpdocument met ERD, diagrammen en wireframes
    ├── gebruikershandleiding.md
    └── servicedocument.md
```

### mu-plugins/local-mail.php

Dit is het enige eigen PHP-bestand dat op de site draait, en het doet **niets aan de
functionaliteit** van winkel of forum: het stuurt uitgaande mail naar Mailpit in
plaats van naar echte mailboxen. Het werkt alleen als de omgevingsvariabele
`LOCAL_SMTP_HOST` is gezet, dus in productie is het automatisch inactief.

### provision

Elk bestand is idempotent: je kunt het opnieuw uitvoeren zonder dubbele pagina's,
platen of topics. Pagina's worden gezocht op slug, platen op artikelnummer, forums en
topics op titel, en menu's worden leeggemaakt en opnieuw opgebouwd.

Los uitvoeren, bijvoorbeeld na een wijziging in de catalogus:

```bash
docker compose run --rm cli wp eval-file /provision/catalog.php
```

De volgorde is niet vrij: `navigation.php` heeft de genres uit `catalog.php` en de
pagina's uit `pages.php` nodig.

---

## 4. Gebruikte componenten

Allemaal gratis en uit de officiële WordPress-bibliotheek. Geen eigen plug-ins voor
de functionaliteit van de site.

| Component | Versie bij oplevering | Waarvoor |
| --- | --- | --- |
| WordPress | 7.1.5 | het CMS |
| Thema Storefront | 4.6.2 | het officiële WooCommerce-thema |
| WooCommerce | 11.3.1 | catalogus, winkelwagen, afrekenen, voorraad, bestellingen, e-mail |
| bbPress | 2.6.23 | het forum, met dezelfde accounts |
| UpdraftPlus | 1.26.16 | automatische back-ups die de familie zelf kan terugzetten |
| Limit Login Attempts Reloaded | 3.4.11 | blokkeert brute force op het inlogformulier |

---

## 5. ERD → WordPress-tabellen

Het [ERD](docs/ontwerp/diagrammen/erd.dbml) is een **logisch model**: er zijn geen
eigen tabellen gebouwd. Hieronder waar elke logische tabel echt staat, zodat je bij
het testen kunt controleren of de gegevens op de juiste plek terechtkomen.

| ERD | Werkelijke tabellen |
| --- | --- |
| `users` | `wp_users` + `wp_usermeta` (rol, bbPress-rol, factuuradres van het account) |
| `genres` | `wp_terms` + `wp_term_taxonomy` (taxonomie `product_cat`) + `wp_termmeta` (sorteerorde) |
| `records` | `wp_posts` (`post_type=product`) + `wp_postmeta` (prijs, voorraad, attributen) + `wp_wc_product_meta_lookup` |
| `orders` | `wp_wc_orders` + `wp_wc_order_operational_data` + `wp_wc_orders_meta` |
| `order_addresses` | `wp_wc_order_addresses` (één rij `billing`, één rij `shipping`) |
| `order_items` | `wp_woocommerce_order_items` + `wp_woocommerce_order_itemmeta` + `wp_wc_order_product_lookup` |
| `forums` | `wp_posts` (`post_type=forum`) + `wp_postmeta` (`_bbp_*`) |
| `topics` | `wp_posts` (`post_type=topic`, `post_parent` = forum) + `wp_postmeta` (o.a. `_bbp_author_ip`) |
| `replies` | `wp_posts` (`post_type=reply`, `post_parent` = topic) + `wp_postmeta` |

De bestellingen staan in de WooCommerce-ordertabellen (HPOS), zoals het ERD
beschrijft. WooCommerce zet dat normaal pas aan via een uitgestelde taak, waardoor het
van toeval afhangt of een verse installatie HPOS gebruikt of de oude opslag in
`wp_posts`. `setup.sh` zet het daarom expliciet aan met `wp wc hpos enable
--for-new-shop`, zodat elke opbouw hetzelfde resultaat geeft.

Zelf kijken:

```bash
docker compose run --rm cli wp db query "SELECT id,status,total_amount,payment_method FROM wp_wc_orders;"
docker compose run --rm cli wp wc hpos status
```

### Persoonsgegevens in de database

| Gegeven | Waar | Wie ziet het |
| --- | --- | --- |
| Naam, adres, e-mail, telefoon | `wp_wc_order_addresses` | beheerder en shop manager |
| IP-adres en browser van de koper | `wp_wc_orders` (`customer_ip_address`, `customer_user_agent`) | beheerder en shop manager |
| IP-adres van een forumschrijver | `wp_postmeta` (`_bbp_author_ip`) | beheerder en moderatoren |
| E-mailadres van een forumlid | `wp_users` | **nooit** zichtbaar op de website |
| IP van mislukte inlogpogingen | tabellen van Limit Login Attempts | beheerder, tijdelijk |

---

## 6. Beveiliging

**Rollen en minimale rechten.** De beheerder is Administrator. Vader en zoon
Stegemann zijn Shop manager in WooCommerce en Moderator in bbPress. Klanten zijn
Klant en Deelnemer.

| | Beheerder | Familie Stegemann | Klant / forumlid |
| --- | --- | --- | --- |
| Producten en bestellingen | ja | ja | nee |
| Forum modereren | ja | ja | nee |
| Plug-ins installeren of instellingen wijzigen | ja | **nee** | nee |
| Bestanden aanpassen in het dashboard | **nee** (uitgezet) | nee | nee |

Aangetoond: een shop manager krijgt **403 Forbidden** op `plugin-install.php`,
`plugins.php`, `theme-editor.php`, `plugin-editor.php`, `options-general.php` en op de
privacytools `export-personal-data.php` en `erase-personal-data.php`. Ook de beheerder
krijgt 403 op `theme-editor.php` en `plugin-editor.php`, want `DISALLOW_FILE_EDIT`
staat aan.

Een shop manager komt wél bij **Gebruikers** (`users.php`). Dat is standaardgedrag van
WooCommerce en nodig om klantgegevens bij een bestelling te kunnen nakijken. Hij kan
daar geen beheerders aanmaken of wijzigen.

**Klein aanvalsoppervlak.** Vier plug-ins, allemaal uit de officiële bibliotheek. De
bestandseditor staat uit, zodat iemand die toch binnenkomt geen PHP-code kan
aanpassen. Limit Login Attempts Reloaded blokkeert een IP-adres tijdelijk na
herhaalde foute inlogpogingen.

**Updates.** Kleine WordPress-updates gaan automatisch (`WP_AUTO_UPDATE_CORE =
'minor'`), en auto-updates staan aan voor alle plug-ins en thema's. Grote updates doet
de beheerder bewust met `./scripts/update.sh`, dat eerst een back-up maakt.

**Voorraad op de server gecontroleerd.** Een klant kan het aantal in de browser
aanpassen, maar WooCommerce controleert de voorraad op de server. Aangetoond:
`?add-to-cart=<id>&quantity=5` op een plaat met voorraad 3 geeft "Je kunt dit aantal
… niet toevoegen aan je winkelwagen, omdat er niet voldoende voorraad is (3
resterend)".

**Validatie op twee plekken.** De browser controleert de verplichte velden voor het
gemak, maar de echte controle staat in WooCommerce op de server. Een POST
rechtstreeks naar het afrekenproces, zonder adresvelden, wordt geweigerd met een
foutmelding per veld.

**Beperking die je moet kennen.** Het vinkje bij de algemene voorwaarden wordt
server-side gecontroleerd, maar WooCommerce doet die controle alleen als het
verborgen veld `terms-field` wordt meegestuurd. Een zelfgemaakte POST zonder dat veld
plaatst de bestelling zonder akkoord. Dat is standaardgedrag van WooCommerce en niet
iets in deze inrichting; het dichten zou een eigen plug-in vragen, en die vallen
buiten deze casus. De verplichte adresvelden worden in alle gevallen wel afgedwongen.

**In productie** komt daar HTTPS bij (Let's Encrypt), een Nederlandse hoster met
servers in de EU, en back-ups ook naar externe opslag.

---

## 7. Privacy en AVG

| Instelling | Waarde |
| --- | --- |
| Bestellen als gast | aan, een account is optioneel |
| Gebruikersnaam | de klant kiest hem zelf (anders maakt WooCommerce er een van het e-mailadres) |
| Wachtwoord | de klant kiest het zelf |
| Bedrijfsnaam en adresregel 2 | uitgezet |
| Telefoon | optioneel |
| Land | vast op Nederland |
| Gebruiksgegevens delen met WooCommerce | uit |
| Marketplace-suggesties in het dashboard | uit |
| Cookiebanner | niet nodig: alleen functionele cookies (winkelwagen en inloggen), geen statistiekdienst |

Bewaartermijnen (Instellingen → Accounts en privacy):

| Gegevens | Termijn |
| --- | --- |
| Voltooide bestellingen | 7 jaar, daarna anonimiseren (fiscale bewaarplicht) |
| Terugbetaalde bestellingen | 7 jaar, daarna anonimiseren |
| Onbetaalde, mislukte en geannuleerde bestellingen | 1 maand, dan prullenbak |
| Inactieve klantaccounts | 24 maanden na laatste activiteit |

Op het forum is alleen de zelfgekozen gebruikersnaam zichtbaar. Aangetoond: het
e-mailadres komt nul keer voor in de HTML van een topic en van een profielpagina,
bekeken als bezoeker zonder account, als de gebruiker zelf en als moderator.

Verzoeken van klanten (inzage, export, wissen) doet de beheerder met de standaardtools
van WordPress onder Extra → Persoonsgegevens exporteren en Persoonsgegevens wissen.
Zie de gebruikershandleiding.

---

## 8. Uitgezette standaardfuncties

Functies die WooCommerce en bbPress standaard aanzetten, maar die niet in het ontwerp
staan. Elke extra functie is iets om uit te leggen, te testen en bij te houden.

| Functie | Instelling | Waarom uit |
| --- | --- | --- |
| Productbeoordelingen | `woocommerce_enable_reviews = no` | de ontmoetingsplek is het forum |
| Kortingscodes | `woocommerce_enable_coupons = no` | buiten scope volgens het ontwerp |
| Forum-favorieten | `_bbp_enable_favorites = 0` | staat niet in het ontwerp |
| Topictags | `_bbp_allow_topic_tags = 0` | staat niet in het ontwerp |
| Zoeken binnen het forum | `_bbp_allow_search = 0` | staat niet in het ontwerp |
| Abonneren op een topic | `_bbp_enable_subscriptions = 1` (**aan**) | een lid mag zijn eigen topic volgen |
| Betaalmethoden behalve bankoverschrijving | cheque, rembours en PayPal uit | de demo gebruikt bankoverschrijving; iDEAL vraagt een contract |

---

## 9. Afwijkingen van het ontwerp

Deze verschillen zijn gevonden door de gebouwde site te vergelijken met de wireframes
en het ontwerpdocument. Ze staan hier zodat de opdrachtgever kan beslissen of ze zo
mogen blijven.

### Teksten die uit de Nederlandse vertaling komen

| Scherm | Ontwerp | Werkelijkheid |
| --- | --- | --- |
| Catalogus | knop "In winkelwagen" | "Toevoegen aan winkelwagen" |
| Catalogus | knop "Lees meer" bij uitverkocht | "Lees verder" |
| Productpagina | "niet op voorraad" | "Uitverkocht" |
| Productpagina | korte beschrijving `LP 12"` | `LP 12″` (WordPress maakt van het inch-teken een typografisch teken; in de attributentabel staat wel `LP 12"`) |
| Afrekenen | knop "Bestelling plaatsen" | "Plaats bestelling" |
| Afrekenen | "Postcode is een verplicht veld." | "Facturering Postcode is een vereist veld." |
| Forumoverzicht | kop "Forum", kolom "Topics" | kop "Forums", kolom "Onderwerpen" |
| Nieuw topic | "Topictitel" | "Onderwerptitel" |
| Nieuw topic | "Je topic moet een titel hebben." | "Fout: Je onderwerp moet een titel bevatten." |
| Topic | moderatierij "… Plakken · Samenvoegen · … · Reageren" | "… Samenvoegen · Sluiten · **Stick** · (naar voren) · … · **Afkeuren** · Reageer"; "Stick" is onvertaald en "Afkeuren" staat niet in het ontwerp |

Deze teksten komen uit de officiële nl_NL-vertaling van WooCommerce en bbPress.
Aanpassen kan alleen met eigen code, en dat valt buiten de casus.

### Opbouw van de schermen

| Scherm | Ontwerp | Werkelijkheid |
| --- | --- | --- |
| Alle schermen | full-width, geen zijbalk | Storefront toont rechts de standaardwidgets (Zoeken, Recente berichten, Archieven, Categorieën). Alleen het footermenu is ingericht; de zijbalk is niet aangeraakt |
| Catalogus | platen in de volgorde SV-0001 t/m SV-0005 | alfabetisch op naam, want dat is de standaardsortering van WooCommerce |
| Afrekenen | geen regel over inloggen | bovenaan staat "Terugkerende klant? Klik hier voor login". Dit is standaardgedrag van WooCommerce en het ontwerp zegt er niets over, dus het staat nog aan |
| Registratie | link met de tekst "privacyverklaring" | de tekst `[privacy_policy]` wordt door WooCommerce altijd vervangen door het vaste label "privacybeleid". De link wijst wel naar `/privacyverklaring/`. Op de afrekenpagina staat daarom een directe link in plaats van de placeholder |
| Bedankpagina | bovenste rij met ook het e-mailadres | WooCommerce toont daar Bestelnummer, Datum, Totaal en Betaalmethode, zonder e-mailadres |
| Bedankpagina | alleen "Factuuradres" | ook een blok "Verzendadres" met dezelfde gegevens, omdat verzenden standaard het factuuradres overneemt |
| Forum | breadcrumb "Forum" | "Winkel › Forums", omdat de winkelpagina de homepage is |

### Keuzes die het ontwerp open laat

- **Winkeladres.** Het ontwerp noemt geen adres, maar WooCommerce heeft een
  vestigingsadres nodig als btw-basis. Er staat een verzonnen demo-adres
  (Grotestraat 1, 6511 AA Nijmegen), dat ook op de contactpagina staat.
- **IP-adressen bij de demo-topics.** bbPress legt een IP-adres alleen vast bij een
  bericht dat echt via het formulier wordt geplaatst. De demo-topics worden met
  `bbp_insert_topic` aangemaakt en zouden dus geen IP hebben, terwijl het ERD dat veld
  wel noemt. Daarom krijgen ze een IP uit het documentatiebereik 198.51.100.x
  (RFC 5737), zodat je het ERD-veld in het dashboard kunt terugzien. Het zijn geen
  echte adressen.
- **Forummenu's bij het eerste bezoek.** bbPress toont Forums, Onderwerpen en
  Antwoorden pas vanaf het tweede bezoek aan het dashboard (zie Problemen oplossen).
  Modereren op de website zelf, zoals de wireframe laat zien, werkt direct.
- **Ongebruikte standaardthema's.** WordPress installeert Twenty Twenty-Three,
  -Four en -Five mee. Ze zijn niet actief en krijgen auto-updates, maar ze staan er
  wel. Verwijderen kan, maar het ontwerp vraagt het niet.

---

## 10. Problemen oplossen

**`setup.sh` stopt met "Er is nog geen .env".**
`cp .env.example .env` en vul de wachtwoorden in.

**`setup.sh` stopt met "WordPress is al geïnstalleerd".**
Dat is bedoeld. Voor een schone start: `docker compose down -v && ./scripts/setup.sh`.

**`setup.sh` stopt met "wp-config.php is niet aangemaakt".**
De wordpress-container komt niet op. Kijk met `docker compose logs wordpress`. Vaak is
poort 8080 al bezet; zet dan een andere `WP_PORT` in `.env`.

**De site is Engels, of WooCommerce heeft Engelse pagina's.**
Dan zijn de vertalingen na het activeren van de plug-ins geïnstalleerd. Bouw opnieuw
op met `docker compose down -v && ./scripts/setup.sh`; de volgorde in het script is
bewust eerst vertalen, dan activeren.

**Ik krijg geen e-mail.**
Er gaat nooit echte mail uit. Alles staat in Mailpit op <http://localhost:8025>. Via de
API kun je het ook controleren:

```bash
curl -s http://localhost:8025/api/v1/messages | head -c 400
```

**Pagina's geven een 404.**
Permalinks doorspoelen:

```bash
docker compose run --rm cli wp rewrite flush --hard
```

De waarschuwing "Regenerating a .htaccess file requires special configuration" is
normaal: het image beheert `.htaccess` zelf en de regels staan er al in.

**`restore.sh` breekt af op een read-only bestandssysteem.**
Dat kon gebeuren met back-ups van vóór de fix in `backup.sh`: `wp-content/mu-plugins`
is een read-only mount uit git en hoort niet in de back-up. Maak een nieuwe back-up met
het huidige script.

**Een plaat staat niet in de catalogus.**
Controleer voorraad en status:

```bash
docker compose run --rm cli wp post list --post_type=product --fields=ID,post_title,post_status
docker compose run --rm cli wp eval-file /provision/catalog.php
```

**De menu's Forums, Onderwerpen en Antwoorden staan niet in het dashboard.**
Herlaad de beheerpagina één keer. bbPress maakt de beheerder pas tijdens zijn eerste
bezoek Keymaster, en registreert zijn menu's daarvóór. Vanaf het tweede bezoek staan
ze er. Dit raakt alleen het dashboard: modereren op de website zelf werkt direct.

**Alles opnieuw, maar met behoud van je bestellingen.**
Maak eerst een back-up (`./scripts/backup.sh`), bouw dan opnieuw op en zet de back-up
terug met `./scripts/restore.sh backups/<datum-tijd>`.
