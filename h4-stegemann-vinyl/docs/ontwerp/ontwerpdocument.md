# Eis aan een ontwerp

| | |
| --- | --- |
| Opdrachtgever | Familie Stegemann (vader en zoon), vertegenwoordigd door de docent |
| Auteur | Ahmad Alasmi |
| Datum | 28.11.2026 |
| Versie | V.1.0.0 |
| Projectnaam | Hackathon 4 · Stegemann Vinyl |

# Probleemomschrijving

Stegemann Vinyl is een platenzaak van vader en zoon Stegemann. Vinyl is weer populair, maar de winkel verkoopt alleen aan mensen die langskomen. De familie wil klanten beter bereiken en het afzetgebied vergroten. Ze weten niets van ICT en ook niet wat er mogelijk is.

De vraag is daarom tweeledig: adviseer welke oplossing past, en bouw die met een standaard contentmanagementsysteem. De klant noemt twee wensen: een webshop, zodat mensen in heel Nederland platen kunnen kopen, en een digitale ontmoetingsplek waar liefhebbers met elkaar over muziek praten.

# Advies: welke oplossing past bij Stegemann?

Ik heb vier oplossingen vergeleken op wat voor deze klant telt: zelf kunnen bijhouden zonder ICT-kennis, kosten, eigenaarschap van de klantrelatie en of beide wensen (webshop én ontmoetingsplek) worden ingevuld.

| Oplossing | Zelf bij te houden | Kosten per maand | Webshop | Ontmoetingsplek | Eigen klantrelatie |
| --- | --- | --- | --- | --- | --- |
| **A. WordPress + WooCommerce + bbPress** (gekozen) | Ja, één beheeromgeving in het Nederlands | ± € 10–20 hosting | Ja | Ja, forum op de eigen site | Ja |
| B. Shopify + aparte Facebookgroep of Discord | Ja | ± € 40 + transactiekosten | Ja | Ja, maar op een platform van een ander | Deels |
| C. Verkopen via Discogs of Bol.com | Ja | Commissie per verkoop (± 8–15%) | Alleen via het platform | Nee | Nee |
| D. Maatwerk (bijv. Next.js) | Nee, elke wijziging kost een ontwikkelaar | Hosting + onderhoudsuren | Na lange bouwtijd | Na lange bouwtijd | Ja |

**Advies: oplossing A.** WordPress is het meest gebruikte CMS, met een Nederlandstalige beheeromgeving die de familie na een korte uitleg zelf kan gebruiken. WooCommerce maakt er een webshop van en bbPress een forum, beide gratis en op dezelfde site met hetzelfde account. Daardoor blijft de klant van Stegemann ook écht hun klant (anders dan bij Discogs of Bol.com) en blijven de kosten laag. Maatwerk (D) is te duur en maakt de familie afhankelijk van een ontwikkelaar; dat past niet bij een kleine zaak. De casus vraagt bovendien expliciet om een standaard CMS.

Kanttekening: WordPress moet bijgehouden worden (updates en back-ups). Dat leg ik vast in een servicedocument en ik richt het zo in dat het grotendeels automatisch gaat.

# Aannames en vragen aan de opdrachtgever

De familie Stegemann weet niet wat er mogelijk is, en de casus beschrijft hun wens maar kort. Ik heb daarom de volgende aannames gedaan. Ze staan hier zodat de opdrachtgever ze bij het akkoord kan bevestigen of aanpassen.

| # | Vraag | Aanname in dit ontwerp |
| --- | --- | --- |
| 1 | Waar willen jullie verkopen? | Heel Nederland. Buitenland (België, EU) is een vervolgstap: andere verzendkosten en btw-regels. |
| 2 | Hoe willen klanten betalen? | Online het liefst met iDEAL. In de demo bankoverschrijving, omdat iDEAL een contract met een betaalprovider vraagt. |
| 3 | Mogen klanten bestellingen ophalen? | Ja, gratis afhalen in de winkel, naast verzenden (€ 6,95). |
| 4 | Verkopen jullie nieuw én tweedehands? | Ja. Tweedehands platen krijgen een staat volgens de Goldmine-schaal (Mint, VG+, VG). |
| 5 | Wie houdt de site bij? | De familie zelf (bestellingen, platen, forum). Updates en back-ups doet een beheerder. |
| 6 | Wie modereert het forum? | Vader en zoon Stegemann allebei. |
| 7 | Moet een klant een account hebben? | Nee, bestellen kan als gast. Een account is nodig om op het forum te schrijven. |
| 8 | Wie maakt de productfoto's? | De familie, bij het toevoegen van een plaat. De demo heeft geen foto's. |

# Requirements (PvE, programma van Eisen: wat wil de klant?)

**Functionele eisen**

- Bezoekers bekijken de catalogus per genre en zoeken op artiest of titel.
- Per plaat zien ze artiest, albumtitel, jaar, label, formaat, staat (nieuw of tweedehands met kwaliteit), prijs en voorraad.
- Een uitverkochte plaat is zichtbaar maar niet te bestellen.
- Klanten bestellen met een winkelwagen en rekenen af, met of zonder account.
- De klant kiest tussen verzenden binnen Nederland (€ 6,95) en gratis afhalen in de winkel.
- Na een bestelling krijgen klant en winkel een e-mail en wordt de voorraad verlaagd.
- De familie Stegemann verwerkt bestellingen en beheert platen (toevoegen, prijs, voorraad) zelf.
- Bezoekers lezen het forum zonder account. Leden plaatsen topics en reageren.
- De familie Stegemann modereert het forum: topics sluiten, als spam markeren of verwijderen.
- De beheerder maakt automatisch back-ups en voert updates uit, beschreven in een servicedocument.

**Niet-functionele eisen**

- Gebouwd met een standaard CMS (WordPress) en plug-ins uit de officiële WordPress-bibliotheek; geen eigen plug-ins voor de functionaliteit van de site.
- De beheeromgeving en de website zijn Nederlandstalig.
- Alle prijzen zijn inclusief 21% btw.
- Gegevens worden zo kort mogelijk bewaard (zie onderbouwing): alleen wat nodig is voor de bestelling.
- E-mailadressen van forumleden zijn nooit zichtbaar voor andere bezoekers.
- Elke gebruiker heeft alleen de rechten die hij nodig heeft (rollen).
- De website werkt in een desktopbrowser (ontworpen op 1280 × 800). Het gekozen thema (Storefront) is responsive, dus de site werkt ook op een telefoon, maar daar ontwerp en test ik niet apart voor.
- De ontwikkelomgeving is met één script opnieuw op te bouwen (Docker), zodat het resultaat herhaalbaar is.

# Beschrijving van de oplossing voor de klant

_(Hoe ziet het eruit voor de klant, hoe werkt het voor de klant)_

## Gebruikersperspectief

Een liefhebber vindt Stegemann Vinyl via Google of via een vriend. In het menu kiest hij een genre of hij zoekt meteen op een artiest. Hij ziet per plaat de staat en de prijs, legt een paar platen in de winkelwagen en rekent af als gast of met een account. Hij kiest verzenden of afhalen, betaalt per bankoverschrijving en krijgt een bevestiging per e-mail.

Op het forum leest hij zonder account wat anderen over muziek schrijven. Wil hij zelf iets vragen, dan maakt hij een account aan met een zelfgekozen gebruikersnaam. Die naam staat bij zijn berichten; zijn e-mailadres niet.

Voor de familie Stegemann is er één beheeromgeving (WordPress-dashboard). Daar zien ze nieuwe bestellingen, zetten ze een bestelling op "voltooid", voegen ze platen toe en modereren ze het forum.

### Wireframes

![Wireframe winkel](img/wireframe-winkel.png)

![Wireframe productpagina](img/wireframe-product.png)

![Wireframe afrekenen](img/wireframe-afrekenen.png)

![Wireframe bedankpagina](img/wireframe-bedankt.png)

![Wireframe forumoverzicht](img/wireframe-forum.png)

![Wireframe nieuw topic](img/wireframe-nieuw-topic.png)

![Wireframe topic](img/wireframe-topic.png)

Bron: [wireframes/](wireframes/) (SVG) · gerenderd in [img/](img/)

De wireframes zijn low-fi en volgen de opbouw van het thema Storefront, zodat wat je hier ziet ook echt zo gebouwd wordt. De platen, namen en bedragen zijn voorbeelden. Gele notities verwijzen naar de acceptatiecriteria.

### Schermnavigatie

Zie [diagrammen.md](diagrammen/diagrammen.md#schermnavigatie) voor de navigatie tussen de schermen en de statussen van een bestelling en een topic.

### Use case diagram

![Use case diagram Stegemann Vinyl](img/use-case.png)

Bron: [use-case.puml](diagrammen/use-case.puml)

**`<<include>>`**: verplicht, gebeurt altijd

**`<<extend>>`**: optioneel, alleen onder een voorwaarde

Klant en Forumlid zijn allebei een Bezoeker (generalisatie): ze kunnen alles wat een bezoeker kan, en meer. In de praktijk is één persoon vaak allebei, met hetzelfde account.

## User stories

_Use cases met definition of done, voorzien van prioritering en tijdsindicatie._

De kernflow van deze hackathon bestaat uit US-01 en US-02. Samen dekken ze beide klantwensen: verkopen aan een groter publiek en een ontmoetingsplek voor liefhebbers.

## US-01 | Plaat bestellen | Prioriteit: Must have | Tijdsindicatie: 1,5 dag

Als muziekliefhebber wil ik online een plaat uit de collectie van Stegemann zoeken en bestellen, zodat ik niet naar de winkel hoef om een plaat te kopen.

**Acceptatiecriteria**

- AC-01.1 De bezoeker kan de catalogus filteren op genre (via het menu Winkel) en zoeken op artiest of albumtitel. Bij een zoekopdracht zonder resultaat ziet hij een melding dat er niets is gevonden.
- AC-01.2 De productpagina toont artiest, albumtitel, jaar, label, formaat, staat, genre, prijs (incl. btw) en het aantal op voorraad.
- AC-01.3 Een plaat met voorraad 0 heeft in de catalogus geen knop "In winkelwagen" (alleen "Lees meer"). Op de productpagina staat dat de plaat niet op voorraad is, zonder aantal-veld en zonder knop. De klant kan niet meer exemplaren in de winkelwagen leggen dan er op voorraad zijn.
- AC-01.4 Afrekenen kan als gast. Voornaam, achternaam, straat en huisnummer, postcode, plaats en e-mailadres zijn verplicht. Zonder vinkje bij de algemene voorwaarden wordt de bestelling niet geplaatst en ziet de klant een melding.
- AC-01.5 De klant kiest tussen "Verzenden binnen Nederland" (€ 6,95) en "Afhalen in de winkel" (gratis). Het totaalbedrag past zich direct aan.
- AC-01.6 Na het plaatsen ziet de klant een bedankpagina met bestelnummer en betaalinstructie. Hij ontvangt een bevestigingsmail, de winkel ontvangt een melding, de voorraad gaat omlaag en de bestelling staat in het beheer met status "In de wacht".

**Prioritering:** US-01 eerst. De webshop is de kern van de klantwens (afzetgebied vergroten) en het account dat een klant bij het afrekenen kan aanmaken, is ook het forumaccount van US-02.

## US-02 | Topic plaatsen op het forum | Prioriteit: Must have | Tijdsindicatie: 1 dag

Als muziekliefhebber wil ik op de site van Stegemann een topic starten en reageren op anderen, zodat ik met andere liefhebbers over muziek kan praten.

**Acceptatiecriteria**

- AC-02.1 Iedereen kan de forums en topics lezen, ook zonder account.
- AC-02.2 Alleen ingelogde leden kunnen een topic of reactie plaatsen. Een bezoeker die niet is ingelogd, ziet in plaats van het formulier een melding dat hij moet inloggen. Bij het registreren kiest hij een gebruikersnaam en wachtwoord en ziet hij een link naar de privacyverklaring en de forumregels.
- AC-02.3 Een topic heeft een titel en tekst en hoort bij één forum. Zonder titel of zonder tekst wordt het topic niet geplaatst en ziet het lid een foutmelding.
- AC-02.4 Bij een topic en een reactie staat de gebruikersnaam (weergavenaam) en de datum. Het e-mailadres is nergens voor andere bezoekers zichtbaar.
- AC-02.5 Een medewerker van Stegemann (rol Moderator) kan een topic sluiten, als spam markeren of naar de prullenbak verplaatsen. Op een gesloten topic kan niemand meer reageren. Gewone leden zien deze knoppen niet.
- AC-02.6 Een ingelogd lid kan reageren op een open topic; de reactie verschijnt direct onder het topic.

**Prioritering:** US-02 na US-01. Het forum is de tweede klantwens; het bouwt voort op de accounts die er voor de winkel al zijn, en zonder winkel heeft de ontmoetingsplek voor Stegemann geen commerciële waarde.

## Definition of Done

- Configuratie en provisioning gepusht en via een pull request gemerged naar h4-stegemann-vinyl in GitHub
- De omgeving is vanaf nul op te bouwen met `scripts/setup.sh` en het resultaat voldoet aan dit ontwerp
- Getest volgens het testplan: hoofdscenario + minimaal één alternatief scenario, alle acceptatiecriteria geslaagd
- Integratie- en acceptatietest voor deze story uitgevoerd en vastgelegd in het testrapport
- Systeemdocumentatie, gebruikershandleiding en servicedocument bijgewerkt
- Door een ander gereviewd (begeleider of medestudent)

## Hardware

De klant gebruikt de website in een browser. De familie Stegemann heeft alleen een computer met internet nodig voor het beheer. Er is geen aparte hardware nodig.

# Beschrijving van de oplossing voor opdrachtgever

## Datamodel

![ERD Stegemann Vinyl](img/erd.png)

Bron: [erd.dbml](diagrammen/erd.dbml)

Het ERD is een **logisch model**. Ik bouw geen eigen tabellen: WordPress, WooCommerce en bbPress hebben hun eigen database. Het ERD laat zien welke gegevens het systeem bewaart en hoe ze samenhangen; in de note van elke tabel staat waar WordPress ze opslaat. Zo kan ik bij het testen controleren of de juiste gegevens op de juiste plek komen, en zie je ook wélke persoonsgegevens er zijn.

- `users` is één account voor winkel én forum. De gebruikersnaam is zelfgekozen, omdat die in het forum zichtbaar is. WooCommerce maakt anders een gebruikersnaam van het e-mailadres, en dan lekt het e-mailadres alsnog.
- `records` zijn de platen. De productnaam is altijd "Artiest – Albumtitel", omdat WooCommerce alleen in de naam en beschrijving zoekt. Zo werkt zoeken op artiest zonder extra plug-in. Eén plaat hoort bij één genre (bedrijfsregel), ook al staat WooCommerce meer categorieën toe.
- `orders` kan zonder account (`customer_id` NULL = gast). `order_addresses` en `order_items` zijn een kopie op het moment van bestellen: als een klant later verhuist of een plaat wordt verwijderd, klopt de bestelling nog steeds. Dat is ook nodig voor de fiscale bewaarplicht.
- `forums`, `topics` en `replies` zijn een boomstructuur: een reactie hoort bij een topic, een topic bij een forum.
- WooCommerce legt bij een bestelling het IP-adres en de browser van de koper vast (`customer_ip_address`, `customer_user_agent`) en bbPress het IP-adres van elke schrijver (`author_ip`). Dat doen de pakketten standaard. Het zijn persoonsgegevens, dus ze staan in het ERD en in de onderbouwing.

## Programmalogica

![Activiteitendiagram plaat bestellen](img/activiteitendiagram-bestellen.png)

Bron: [activiteitendiagram-bestellen.puml](diagrammen/activiteitendiagram-bestellen.puml)

Het eerste activiteitendiagram toont US-01 in drie swimlanes: Klant, Website en Medewerker. De klant zoekt of filtert, de website controleert bij elke stap de voorraad (op de productpagina, bij "In winkelwagen" en nog een keer bij het plaatsen, omdat iemand anders de laatste plaat net gekocht kan hebben). Afrekenen herhaalt zich tot alle verplichte velden en het akkoord in orde zijn. Na het opslaan gebeuren drie dingen tegelijk (fork/join): voorraad verlagen, bevestigingsmail naar de klant en melding naar de winkel. Daarna verwerkt de medewerker de bestelling.

![Activiteitendiagram topic plaatsen](img/activiteitendiagram-forum.png)

Bron: [activiteitendiagram-forum.puml](diagrammen/activiteitendiagram-forum.puml)

Het tweede activiteitendiagram toont US-02: lezen kan iedereen, voor plaatsen moet je ingelogd zijn (eventueel eerst registreren). De website controleert titel en tekst en toont het topic met de weergavenaam. Daarna kan een medewerker modereren: spam, sluiten of prullenbak, afhankelijk van de ernst.

## Hardware

Geen aparte hardware. In productie draait de site bij een Nederlandse webhoster.

## Infrastructuur

**Ontwikkel- en demo-omgeving (deze hackathon).** Alles draait in Docker op een laptop, met één `docker-compose.yml`:

| Container | Doel |
| --- | --- |
| `wordpress` | WordPress (PHP 8.3 + Apache), bereikbaar op `http://localhost:8080` |
| `db` | MariaDB 11.4, de database |
| `cli` | WP-CLI, om WordPress vanuit scripts in te richten, back-ups te maken en te updaten |
| `mailpit` | Vangt alle e-mail op (`http://localhost:8025`), zodat bevestigingsmails testbaar zijn zonder echte mail te versturen |

`scripts/setup.sh` installeert WordPress en de plug-ins, en richt winkel, forum, rollen, pagina's en dummydata in. Zo is de omgeving altijd opnieuw op te bouwen en staat de hele inrichting als code in git.

**Productie (advies).** Een Nederlandse WordPress-hoster met HTTPS (Let's Encrypt), dagelijkse server-back-ups en servers in de EU. Daar komt dezelfde configuratie op, met als verschillen: iDEAL via Mollie in plaats van alleen bankoverschrijving, echte e-mail via de mailservice van de hoster en back-ups ook naar externe opslag.

**Gebruikte componenten (allemaal gratis, uit de officiële WordPress-bibliotheek):**

| Component | Waarom |
| --- | --- |
| Thema Storefront | Het officiële thema van WooCommerce: werkt zonder aanpassing met winkel en forum, responsive, licht |
| WooCommerce | Webshop: catalogus, winkelwagen, afrekenen, voorraad, bestellingen, e-mails |
| bbPress | Forum van de makers van WordPress: gebruikt dezelfde accounts en rollen |
| UpdraftPlus | Automatische back-ups die de familie zelf kan terugzetten |
| Limit Login Attempts Reloaded | Blokkeert inlogpogingen na herhaald foute wachtwoorden (brute force) |

Ik gebruik bewust geen extra plug-ins: elke plug-in moet worden bijgehouden en is een mogelijk beveiligingsrisico.

# Onderbouwing / verantwoording

_Waarom gekozen voor X en niet voor Y (ethiek/privacy/security)_

**Haalbaarheid: standaard CMS in plaats van maatwerk.** Zie het advies hierboven. De familie moet het zelf kunnen bijhouden; met WordPress kan dat, met maatwerk niet. Ook in één realisatieweek is dit haalbaar: ik richt in en configureer, ik programmeer geen eigen plug-ins.

**Haalbaarheid: inrichting als code.** In plaats van alles met de hand aan te klikken, richt `scripts/setup.sh` de site in met WP-CLI. Dat kost iets meer tijd vooraf, maar het resultaat is herhaalbaar (testen vanaf een schone start), controleerbaar in git en bij een fout snel opnieuw op te bouwen.

**Haalbaarheid: afbakening.** Deze hackathon bouwt US-01 (bestellen) en US-02 (forum). Functies die WooCommerce en bbPress standaard aanzetten maar die niet in dit ontwerp staan, zet ik uit: productreviews (de ontmoetingsplek is het forum), favorieten, topictags en zoeken in het forum. Elke extra functie is iets om uit te leggen, te testen en bij te houden. Ook buiten scope: iDEAL-betalingen (vraagt een contract met een betaalprovider, de demo gebruikt bankoverschrijving), verzenden naar het buitenland, kortingscodes, productfoto's (de familie voegt die zelf toe) en een koppeling met de kassa in de winkel. Die laatste is wel een logische vervolgstap: nu moet de familie de voorraad bijwerken als ze een plaat in de winkel verkopen.

**Security: rollen en minimale rechten.** De beheerder (ik, of later de hoster) is Administrator. De familie Stegemann is Shop manager in WooCommerce en Moderator in bbPress: ze beheren producten, bestellingen en het forum, maar kunnen geen plug-ins installeren of instellingen breken. Klanten zijn Klant en Forumlid. Zo kan een gestolen wachtwoord van een medewerker niet de hele site overnemen.

**Security: aanvalsoppervlak klein houden.** Weinig plug-ins, alleen uit de officiële bibliotheek. De bestandseditor in het dashboard staat uit (`DISALLOW_FILE_EDIT`), zodat iemand die toch binnenkomt geen PHP-code kan aanpassen. Na een aantal foute inlogpogingen wordt een IP-adres tijdelijk geblokkeerd. In productie draait de site alleen via HTTPS.

**Security: updates en back-ups.** De meeste WordPress-hacks gebruiken bekende lekken in verouderde plug-ins. Daarom staan kleine (beveiligings)updates van WordPress automatisch aan, net als automatische updates van de plug-ins. Grote updates doet de beheerder bewust, na een back-up. UpdraftPlus maakt elke dag een back-up van de database (bestellingen veranderen dagelijks) en elke week van de bestanden. Alles staat in het servicedocument.

**Security: voorraad op de server gecontroleerd.** Een klant kan in de browser het aantal aanpassen, maar WooCommerce controleert de voorraad op de server, ook nog een keer bij het plaatsen van de bestelling. Zo kan er niet meer verkocht worden dan er is.

**Privacy: dataminimalisatie.** Afrekenen kan als gast; een account is optioneel. Telefoon is optioneel. Er zijn geen trackingcookies of statistiekdiensten: alleen de functionele cookies van WooCommerce (winkelwagen, inloggen). Daardoor is er volgens de AVG en de Telecommunicatiewet geen cookiebanner nodig. Het delen van gebruiksgegevens met WooCommerce (tracking) staat uit.

**Privacy: alleen de velden die nodig zijn.** WooCommerce vraagt standaard ook een bedrijfsnaam en een tweede adresregel. Die heb ik uitgezet: een platenzaak verkoopt aan consumenten en "straat en huisnummer" is genoeg. Het land staat vast op Nederland, omdat de winkel alleen binnen Nederland verkoopt.

**Privacy: IP-adressen.** WooCommerce slaat bij een bestelling het IP-adres en de browser van de koper op, om fraude te kunnen herkennen. bbPress slaat het IP-adres van elke schrijver op, zodat een moderator spam en misbruik kan herkennen en blokkeren. Alleen moderatoren en de beheerder zien deze IP-adressen. Ik laat dit aan, omdat het een gerechtvaardigd belang is (veiligheid van winkel en forum), en noem het in de privacyverklaring. De IP-adressen worden samen met de bestelling of het bericht bewaard en verdwijnen bij anonimiseren of verwijderen. Limit Login Attempts Reloaded bewaart daarnaast tijdelijk de IP-adressen van mislukte inlogpogingen, alleen zolang de blokkade duurt.

**Privacy: bewaartermijnen.** Ik heb de privacyinstellingen van WooCommerce ingesteld:

| Gegevens | Bewaartermijn | Waarom |
| --- | --- | --- |
| Voltooide bestellingen | 7 jaar, daarna geanonimiseerd | Fiscale bewaarplicht (Belastingdienst) |
| Geannuleerde, mislukte en onbetaalde bestellingen | 1 maand | Geen reden om ze te bewaren |
| Inactieve klantaccounts | 24 maanden na laatste activiteit | Lang genoeg voor terugkerende klanten, niet onbeperkt |

Klanten kunnen hun gegevens laten exporteren of wissen; de beheerder doet dat met de standaard privacytools van WordPress (Extra → Persoonsgegevens exporteren/wissen).

**Privacy: e-mailadres nooit zichtbaar.** In het forum staat alleen de zelfgekozen gebruikersnaam. Omdat WooCommerce standaard een gebruikersnaam van het e-mailadres maakt, heb ik ingesteld dat de klant zelf een gebruikersnaam kiest. Bij het registreren en afrekenen staat een link naar de privacyverklaring.

**Ethiek: een eerlijke winkel.** De klant ziet vóór het afrekenen de verzendkosten en de totaalprijs inclusief btw: geen verrassingen achteraf. Tweedehands platen krijgen een staat volgens de bekende Goldmine-schaal (Mint, VG+, VG), zodat de klant weet wat hij koopt. De algemene voorwaarden noemen het herroepingsrecht van 14 dagen dat bij online kopen geldt.

**Ethiek: een veilige ontmoetingsplek.** Een forum kan ook worden misbruikt (spam, kwetsende berichten). Daarom zijn er forumregels (respect, geen persoonsgegevens van anderen, geen handel buiten de winkel om) en kan de familie modereren. De moderatie is getrapt: sluiten bij een discussie die uit de hand loopt, spam bij reclame, prullenbak bij grove overtredingen. Zo is ingrijpen proportioneel en is er geen sprake van censuur van gewone meningen.

## Budget

| Post | Kosten |
| --- | --- |
| WordPress, WooCommerce, bbPress, Storefront, UpdraftPlus, Limit Login Attempts | € 0 (open source) |
| Hosting met HTTPS en server-back-ups | ± € 10–20 per maand |
| Domeinnaam (.nl) | ± € 10 per jaar |
| Mollie (iDEAL) in productie | Geen vaste kosten, ± € 0,30 per transactie |
| Onderhoud | ± 1 uur per maand volgens het servicedocument |

**Uren (3 weken × 21 lesuren = 63 uur)**

| Fase | Onderdeel | Uren |
| --- | --- | --- |
| Ontwerpen | advies, PvE, diagrammen, wireframes, onderbouwing, akkoord | 21 |
| Realiseren | Docker-omgeving en inrichting winkel (US-01) | 9 |
| | forum, rollen en moderatie (US-02) | 5 |
| | back-ups, updates, servicedocument, gebruikershandleiding | 7 |
| Testen | testplan, integratietest, acceptatietest, testrapport | 15 |
| | instructievideo voor de familie Stegemann | 6 |
| **Totaal** | | **63** |

**Resources:** een laptop met Docker, de testpersoon voor de acceptatietest en de opdrachtgever (docent) voor akkoord en vragen.

## Planning/Fasering

Week 1: ontwerpen (W2), dit document en akkoord van de opdrachtgever.

Week 2: realiseren (W3), eerst US-01 (winkel), dan US-02 (forum), daarna back-ups, updates, servicedocument en gebruikershandleiding.

Week 3: testen (W4), integratie- en acceptatietest, testrapport en instructievideo voor de familie Stegemann.

**Mijlpalen**

| Mijlpaal | Wanneer | Bewijs |
| --- | --- | --- |
| Ontwerp akkoord | eind week 1 | handtekening hieronder, tag `h4-fase1` |
| Webshop en forum werken met dummydata | eind week 2 | tag `h4-fase2` |
| Tests uitgevoerd, video opgeleverd | eind week 3 | testrapport, tag `h4-fase3` |

**Afhankelijkheden**

- Realiseren start pas na akkoord op dit ontwerp, met name op de aannames hierboven.
- US-02 bouwt voort op US-01: het account uit de winkel is het forumaccount.
- Voor de acceptatietest is een testpersoon nodig die de site niet heeft gebouwd.
- Voor de eerste installatie is internet nodig (WordPress, plug-ins en vertalingen worden gedownload).

# Akkoord opdrachtgever

Met dit akkoord bevestigt de opdrachtgever het advies, de aannames, de kernflow (US-01 en US-02) en de acceptatiecriteria die de basis vormen voor de realisatie en de beoordeling.

| | Naam | Datum | Handtekening |
| --- | --- | --- | --- |
| Opdrachtgever (docent namens familie Stegemann) | | | |
| Student | Ahmad Alasmi | | |

Opmerkingen van de opdrachtgever:
