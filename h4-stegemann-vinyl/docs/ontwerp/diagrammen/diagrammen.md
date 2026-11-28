# Aanvullende diagrammen Stegemann Vinyl

Mermaid-diagrammen (schermnavigatie en statussen). GitHub rendert ze direct.
De beoordeelde ontwerplagen staan in erd.dbml, use-case.puml, activiteitendiagram-bestellen.puml
en activiteitendiagram-forum.puml.

## Schermnavigatie

```mermaid
flowchart LR
    W["Winkel<br>catalogus per genre"] -->|Plaat openen| P["Productpagina"]
    Z["Zoekresultaten"] -->|Plaat openen| P
    W -->|Zoeken| Z
    P -->|In winkelwagen| C["Winkelwagen"]
    C -->|Verder winkelen| W
    C -->|Afrekenen| A["Afrekenen"]
    A -->|Bestelling plaatsen| B["Bedankpagina"]
    F["Forumoverzicht"] -->|Forum kiezen| FF["Forum<br>topics + nieuw topic"]
    FF -->|Topic openen| T["Topic<br>reacties + reageren"]
    FF -->|Niet ingelogd| M["Mijn account<br>inloggen / registreren"]
    M -->|Ingelogd| FF
    W <-->|Hoofdmenu| F
```

## Status van een bestelling

```mermaid
stateDiagram-v2
    [*] --> InDeWacht: Klant plaatst bestelling (bankoverschrijving)
    InDeWacht --> InBehandeling: Medewerker ziet betaling binnen
    InDeWacht --> Geannuleerd: Geen betaling / klant annuleert
    InBehandeling --> Voltooid: Verzonden of afgehaald
    Voltooid --> Terugbetaald: Retour (herroepingsrecht)
    Geannuleerd --> [*]
    Voltooid --> [*]
    Terugbetaald --> [*]
```

Bij Geannuleerd zet WooCommerce de voorraad automatisch terug.

## Status van een topic

```mermaid
stateDiagram-v2
    [*] --> Gepubliceerd: Forumlid plaatst topic
    Gepubliceerd --> Gesloten: Moderator sluit (geen reacties meer)
    Gesloten --> Gepubliceerd: Moderator heropent
    Gepubliceerd --> Spam: Moderator markeert als spam
    Gepubliceerd --> Prullenbak: Moderator verwijdert
    Prullenbak --> Gepubliceerd: Terugzetten
```
