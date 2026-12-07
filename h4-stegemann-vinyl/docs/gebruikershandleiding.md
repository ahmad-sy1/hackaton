# Gebruikershandleiding Stegemann Vinyl

Voor vader en zoon Stegemann. Hierin staat hoe je de website zelf bijhoudt:
bestellingen verwerken, platen toevoegen, voorraad bijwerken, het forum modereren en
een privacyverzoek van een klant afhandelen.

Je hebt geen technische kennis nodig. Alles gaat via één beheeromgeving.

---

## Inloggen

1. Ga naar **<http://localhost:8080/wp-admin/>**.
   (In productie is dat je eigen domeinnaam met `/wp-admin/` erachter.)
2. Vul je gebruikersnaam en wachtwoord in.

Je komt op het **Dashboard**. Links staat het menu; daarmee doe je alles uit deze
handleiding.

Jullie rol heet **Shop manager** in de winkel en **Moderator** op het forum. Je kunt
alles beheren wat met platen, bestellingen en het forum te maken heeft. Wat je niet
kunt, is plug-ins installeren of instellingen van de site wijzigen. Dat is bewust:
raakt iemand aan jullie wachtwoord, dan kan hij de site niet overnemen. Heb je zo'n
wijziging nodig, bel dan de beheerder.

> **Let op:** typ je drie, vier keer een verkeerd wachtwoord, dan wordt je
> internetverbinding een tijdje geblokkeerd. Dat is de beveiliging tegen inbrekers.
> Wacht even, of vraag de beheerder om de blokkade op te heffen.

---

## 1. Een bestelling verwerken

Je krijgt een e-mail op `winkel@example.com` zodra er een bestelling binnen is.
De klant betaalt per bankoverschrijving, dus je wacht eerst op het geld.

### Stap 1 — de bestelling opzoeken

1. Klik in het menu op **WooCommerce → Bestellingen**.
2. Je ziet de lijst met bestellingen. Een nieuwe bestelling staat op **In de wacht**:
   de klant heeft besteld, het geld is nog niet binnen.
3. Klik op het bestelnummer om de bestelling te openen.

Je ziet daar:

- welke platen zijn besteld en voor welk bedrag;
- het factuuradres en het e-mailadres van de klant;
- of de klant heeft gekozen voor **Verzenden binnen Nederland** (€ 6,95) of
  **Afhalen in de winkel** (gratis).

### Stap 2 — geld ontvangen? Zet de bestelling op "In behandeling"

1. Kijk op je bankrekening of het bedrag binnen is. De klant vermeldt het
   bestelnummer als omschrijving.
2. Open de bestelling, kies bij **Status** de optie **In behandeling** en klik op
   **Bijwerken**.

Dit betekent: betaald, wordt ingepakt.

### Stap 3 — verstuur of leg klaar

- **Verzenden:** pak de plaat in en breng hem weg.
- **Afhalen:** leg de plaat klaar met het bestelnummer erbij, en mail de klant dat
  hij klaarligt. Het e-mailadres staat in de bestelling.

### Stap 4 — zet de bestelling op "Voltooid"

Open de bestelling, kies bij **Status** de optie **Voltooid** en klik op
**Bijwerken**. De klant krijgt automatisch bericht dat de bestelling is afgerond.

### Als een klant niet betaalt

Zet de bestelling op **Geannuleerd**. De voorraad gaat dan automatisch weer omhoog,
zodat de plaat weer te koop staat.

### Als een klant de plaat terugstuurt (binnen 14 dagen)

De klant heeft 14 dagen bedenktijd (herroepingsrecht). Als de plaat terug is:

1. Maak het aankoopbedrag en de verzendkosten over naar de klant.
2. Open de bestelling en zet de status op **Terugbetaald**.
3. Zet de plaat weer op voorraad (zie hoofdstuk 3), want dat gebeurt hier niet
   automatisch.

### De statussen op een rij

| Status | Betekent |
| --- | --- |
| In de wacht | besteld, wacht op de bankoverschrijving |
| In behandeling | betaald, wordt ingepakt |
| Voltooid | verzonden of afgehaald |
| Geannuleerd | gaat niet door, voorraad gaat terug omhoog |
| Terugbetaald | retour, geld terug |

---

## 2. Een plaat toevoegen

Elke plaat is één product. Doe het precies zoals hieronder: dan werkt het zoeken en
ziet de klant alles wat hij moet weten.

1. Klik op **Producten → Nieuw product toevoegen**.
2. **Productnaam.** Altijd **`Artiest – Albumtitel`**, met een liggend streepje
   tussen de twee. Bijvoorbeeld: `Pink Floyd – The Dark Side of the Moon`.
   Dit is belangrijk: de zoekfunctie zoekt in de naam, dus zo vindt een klant een
   plaat door de artiest in te typen.
3. **Beschrijving** (het grote vak). Een of twee regels over de plaat. Bijvoorbeeld:
   `The Dark Side of the Moon van Pink Floyd, uitgebracht in 1973 op Harvest.`
4. **Korte beschrijving** (het vak onderaan, "Productkorte beschrijving"). Altijd in
   deze vorm: `Staat: Nieuw · LP 12"`. Dit is wat de klant bovenaan de productpagina
   ziet.
5. **Prijs.** Scroll naar **Productgegevens → Algemeen** en vul bij **Normale prijs**
   de prijs in **inclusief btw** in, met een punt als decimaalteken: `32.99`.
   De klant ziet € 32,99.
6. **Artikelnummer en voorraad.** Ga naar **Productgegevens → Voorraad**:
   - **SKU**: het volgende vrije nummer, in de vorm `SV-0016`.
   - Vink **Voorraadbeheer op productniveau** aan.
   - **Aantal**: hoeveel exemplaren je hebt. Meestal 1 bij tweedehands.
7. **Genre.** Rechts bij **Productcategorieën** vink je **één** genre aan. Nooit
   twee: één plaat hoort bij één genre.
8. **De zes velden op de productpagina.** Ga naar **Productgegevens → Attributen** en
   maak zes attributen aan, in deze volgorde. Klik bij elk op
   **Zichtbaar op de productpagina**:

   | Naam | Waarde (voorbeeld) |
   | --- | --- |
   | Artiest | Pink Floyd |
   | Album | The Dark Side of the Moon |
   | Jaar | 1973 |
   | Label | Harvest |
   | Formaat | LP 12" |
   | Staat | Nieuw |

   Klik daarna op **Attributen opslaan**.
9. **Foto.** Rechts bij **Productafbeelding** → **Productafbeelding instellen**.
   Maak een foto van de hoes en upload hem.
10. Klik rechtsboven op **Publiceren**.

### De staat van een plaat

Gebruik altijd precies een van deze vier. Zo weet de klant wat hij koopt en krijg je
geen discussie achteraf.

| Staat | Betekent |
| --- | --- |
| `Nieuw` | nog in het plastic, nooit gedraaid |
| `Tweedehands – Mint` | als nieuw, geen gebruiksspoor |
| `Tweedehands – VG+` | licht gebruikt, lichte sporen, speelt zonder storing |
| `Tweedehands – VG` | duidelijk gebruikt, hoorbare ruis tussen de nummers |

Dit is de Goldmine-schaal, de standaard onder platenliefhebbers. Twijfel je? Kies de
lagere staat. Een klant die een betere plaat krijgt dan hij verwachtte, klaagt nooit.

### Een plaat wijzigen of weghalen

Ga naar **Producten → Alle producten**, zoek de plaat en klik op de naam. Pas aan en
klik op **Bijwerken**.

Wil je een plaat niet meer verkopen, zet hem dan **niet** op voorraad 0 als hij echt
weg is, maar gebruik **Prullenbak**. Oude bestellingen blijven kloppen: daarin staat
een kopie van de naam en de prijs van toen.

---

## 3. Voorraad bijwerken

Bij elke plaat staat op de website hoeveel er op voorraad zijn ("3 op voorraad").
De voorraad gaat **automatisch** omlaag bij een bestelling via de website.

**Belangrijk:** verkoop je een plaat in de winkel, dan weet de website dat niet. Werk
de voorraad dan zelf bij, anders verkoop je online iets wat er niet meer is.

### Snel bijwerken (aanbevolen)

1. **Producten → Alle producten**.
2. Houd je muis boven de plaat en klik op **Snel bewerken**.
3. Pas **Voorraad** aan en klik op **Bijwerken**.

### Wat de klant ziet

| Voorraad | Op de website |
| --- | --- |
| 1 of meer | "3 op voorraad", met een knop om in de winkelwagen te leggen |
| 0 | "Uitverkocht", geen knop. De plaat blijft wel zichtbaar |

Een klant kan nooit meer exemplaren bestellen dan er op voorraad zijn; de website
weigert dat.

Je krijgt automatisch een e-mail op `winkel@example.com` als een plaat op is.

---

## 4. Het forum modereren

Op het forum praten liefhebbers over muziek. Lezen kan iedereen; schrijven alleen met
een account. Jullie zijn **Moderator** en kunnen ingrijpen als iemand zich niet aan de
[forumregels](http://localhost:8080/forumregels/) houdt.

### Modereren terwijl je het forum leest (het snelste)

1. Log in op de website (niet het dashboard, gewoon de site).
2. Ga naar **Forum** in het menu en open het topic.
3. Onder het bericht zie je knoppen die een gewoon lid niet ziet:

   | Knop | Wanneer gebruik je hem |
   | --- | --- |
   | **Sluiten** | een discussie loopt uit de hand. Het topic blijft leesbaar, maar niemand kan nog reageren |
   | **Spam** | reclame of een link naar een andere webshop |
   | **Prullenbak** | een grove overtreding: bedreiging, of iemands persoonsgegevens geplaatst |
   | **Bewerken** | een kleine correctie, bijvoorbeeld een telefoonnummer uit een bericht halen |

   Je ziet daar ook het **IP-adres** van de schrijver. Dat helpt om terugkerende
   spammers te herkennen.

Grijp zo licht in als kan: eerst sluiten, pas bij grove overtredingen de prullenbak.
Een mening die je niet bevalt haal je niet weg. Dat staat zo in de forumregels en dat
is ook wat jullie de leden hebben beloofd.

### Via het dashboard

Klik op **Onderwerpen** in het menu links voor alle topics, of op **Antwoorden** voor
alle reacties. Daar kun je dezelfde dingen doen, en meerdere berichten in één keer
behandelen.

> Zie je **Forums**, **Onderwerpen** en **Antwoorden** niet in het menu? Herlaad de
> pagina één keer. Bij het eerste bezoek na installatie verschijnen ze nog niet.

### Een gesloten topic weer openen

Open het topic op de website en klik op **Openen** (dezelfde plek als waar eerst
**Sluiten** stond).

### Een lid blijft overtreden

Dan moet het account geblokkeerd worden. Dat kan een Moderator niet zelf; vraag de
beheerder. Zie het servicedocument.

---

## 5. Een privacyverzoek van een klant (AVG)

Een klant mag vragen welke gegevens je van hem hebt, en mag vragen ze te wissen. Je
moet binnen een maand reageren. Die verzoeken komen per e-mail binnen op
`winkel@example.com`.

Voor deze twee handelingen heb je de **beheerder** nodig: ze staan onder **Tools**, en
daar komt een Shop manager niet. Stuur het verzoek door met het e-mailadres van de
klant erbij. De beheerder doet dit:

| Verzoek | Wat de beheerder doet |
| --- | --- |
| "Welke gegevens hebben jullie van mij?" | **Tools → Persoonsgegevens exporteren**, e-mailadres invullen, verzoek aanmaken. De klant krijgt een bestand met al zijn gegevens |
| "Wis mijn gegevens" | **Tools → Persoonsgegevens wissen**, e-mailadres invullen, verzoek aanmaken |

### Belangrijk: wat je niet mag wissen

Een **voltooide bestelling** moet je 7 jaar bewaren; dat eist de Belastingdienst. Je
mag die dus niet weggooien, ook niet als de klant het vraagt. Leg dat uit: zijn
account en zijn forumberichten kunnen weg, de bestelling blijft nog bewaard en wordt
daarna automatisch geanonimiseerd (dan staat zijn naam er niet meer bij).

De site ruimt zelf op:

- onbetaalde, mislukte en geannuleerde bestellingen: na 1 maand weg;
- accounts waarmee 24 maanden niets is gedaan: weg;
- voltooide en terugbetaalde bestellingen: na 7 jaar geanonimiseerd.

### Forumberichten

Wil een lid zijn forumberichten weg hebben, dan kun je dat zelf: zoek de berichten op
onder **Onderwerpen** en **Antwoorden** en zet ze in de prullenbak.

---

## 6. Veelgestelde vragen

**Een klant zegt dat hij geen bevestigingsmail heeft gehad.**
Kijk in de bestelling of het e-mailadres klopt. Je kunt de mail opnieuw sturen: open
de bestelling, kies rechts bij **Bestellingsacties** de optie
**E-mail bestelgegevens naar klant** en klik op het pijltje.

**Ik heb per ongeluk een plaat verwijderd.**
Ga naar **Producten → Alle producten** en klik bovenaan op **Prullenbak**. Daar staat
de plaat; klik op **Herstellen**.

**De prijs klopt niet op de website.**
Prijzen vul je in **inclusief** btw, met een punt: `21.00`, niet `21,00`. Controleer
dat bij **Productgegevens → Algemeen → Normale prijs**.

**Mag ik zelf een plug-in installeren omdat iets handig lijkt?**
Nee, en je kunt het ook niet. Elke plug-in moet worden bijgehouden en kan de site
onveilig maken. Bespreek het met de beheerder.

**Wie kan ik bellen als iets niet werkt?**
Zie het [servicedocument](servicedocument.md).
