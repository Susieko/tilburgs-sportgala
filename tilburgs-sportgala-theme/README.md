# Tilburgs Sportgala — WordPress custom theme v0.3.0

## Inhoud bewerken (v0.3)

Alle teksten, foto’s en links die eerder in de templates stonden, zijn nu in WordPress te bewerken. Er is geen extra plugin nodig.

- **Sportgala → Algemeen & footer**: galadatum, tijd en locatie, de knop rechtsboven, social media, footergegevens en de partnerlogo’s.
- **Sportgala → Homepage**: alle teksten en afbeeldingen van de homepage, inclusief de categorieën in de spotlight.
- **Sportgala → Planning & tickets**: einde aanmelden, de stemperiode (standaard 5 t/m 28 januari 2027), de galadatum, de stemlink en de ticketverkoop. Tickets bestellen gaat automatisch open op de eerste stemdag. De knop verschijnt pas als er een ticketlink is ingevuld.
- **Pagina’s → [pagina] → Pagina-inhoud**: elke pagina met een themasjabloon heeft onder de editor een eigen blok met de teksten van die pagina. In de nieuwe editor staat dit blok onderaan onder **Meta Boxes**; klap het open met het pijltje.

Lijsten (bestuursleden, categorieën, winnaars, sponsortabel, mijlpalen) kun je aanvullen, verwijderen en met ↑ ↓ op volgorde zetten. Een leeg gemaakt veld blijft leeg op de site. De standaardteksten staan in `inc/content-schemas.php`.


**Doel:** Een werkende en responsive homepage-basis voor het Sportgala. Dit is een startversie, **niet** de finale pixel-perfect vertaling van de bestaande Figma-desktopmockup. Daarvoor zijn een node-specifieke Figma-link en de originele media nodig.

## Installatie in LocalWP / WordPress
1. Maak een nieuwe lokale WordPress-site (of gebruik de bestaande development-site).
2. Upload het zip-bestand via **Weergave → Thema's → Nieuwe toevoegen → Thema uploaden**.
3. Activeer **Tilburgs Sportgala**.
4. Zet **Instellingen → Algemeen → Tijdzone** op **Amsterdam**.
5. Open **Weergave → Customizer → Sportgala – event & knoppen**. Stel de aanmeldlink in; laat de stemlink leeg tot die er is. Voeg daar ook een eigen hero-foto toe (bij voorkeur 1920×1200, WebP/AVIF).
6. Upload het officiële logo via **Customizer → Site-identiteit**, of **Weergave → Aanpassen** afhankelijk van WP-versie.
7. Maak onder **Weergave → Menu's** een hoofdmenu indien gewenst. Anders heeft het thema een werkend anker-menu op de homepage.
8. Ga naar de homepage. Het thema gebruikt `front-page.php` automatisch.

## Inhoud
- Responsive homepage met hero, categorieën, over het gala, terugblik, partners, footer.
- Mobile menu met toegankelijke bedieningsknop; ondersteuning voor minder animatie.
- Aanmeld-CTA, tijdelijk gelinkt aan het bestaande formulier, zolang het oude domein nog online is.
- Stem-CTA verschijnt pas met een echte stemlink. Als er geen stemlink is, staat er een informatieve knop.
- Reguliere pagina's via `page.php` en berichten via `index.php`.
- Onder de hero zijn de illustraties nog placeholderdecoratie; het hero-beeld en fallback-logo zijn tijdelijke crops uit het gedeelde ontwerp.

## Seizoensplanning (controleer met klant vóór livegang)
Tijdzone: Europe/Amsterdam. De datums staan in `functions.php` > `tsg_phase()`.
- Nu t/m 20 december 2026 23:59: aanmeldperiode
- 21–31 december: aanmelden gesloten
- 1–28 januari 2027: stemmen; alleen actieve link indien ingevuld
- 29–31 januari: gala-periode
- Vanaf 1 februari 2027: volgende editie — geen automatische hergebruik van het formulier 2026

**Let op:** De server HTML wisselt bij paginaladen. Gebruik bij full-page caching een automatische cache-purge rond fasewisselingen. De datums en stemperiode zijn eerdere projectafspraken, niet allemaal extern geverifieerd. Het bestaande aanmeldformulier noemt 20 december als einde prestatietijdvak.

## Vervolg
1. Exacte Figma-layout en breakpoints reproduceren (desktop + mobiel).
2. Vervang de foto-CSS en decoratie door eigen assets uit Figma/video.
3. Maak Aanmelden, Stemmen/Genomineerden, Organisatie, Nieuws, Partners, Privacy pagina's.
4. Voeg de echte logo's van partners, captions en media toe met toestemming.
5. Controleer toegankelijkheid (toetsenbord/contrast) en Lighthouse.
6. Migratie van oude links en redirectplan vóór livegang.

## Richtlijnen
- Geen nieuwe betaalde plugin nodig voor de theme-basis.
- Gebruik bestaande formulierdienst(en) totdat scope, privacy en beheer van nieuw systeem bevestigd zijn.
- Pas de tekst en de zes samenvattende categorie-kaarten aan naar definitieve jurynominaal/categorieën met de klant.
- Dit theme neemt geen WordPress-data weg en activeert geen databasewijzigingen.


## 0.2 · Navigatie + hero (hybride ontwerp)
- Lichte navigatie met fallback-logo, vijf navigatiepunten en **Steun ons** (tijdelijke ankerlink naar Partners; geen betaalfunctie).
- Donkere, afgeronde hero met titel ‘Trots op onze Tilburgse Sporters’, evenementdatum, aangepaste call-to-action en seizoensstatus.
- De CTA in de hero volgt nog steeds de bestaande `tsg_phase()`-datums. Stemmen wordt dus niet als actieve actie aangeboden vóór de stemperiode.
- De afbeeldingen `assets/images/brand-logo.png` en `hero-collage.webp` zijn tijdelijke crops uit de door de opdrachtgever gedeelde designscreenshots. Voor livegang vervangen door originele logo/exports met voldoende resolutie en juiste licentie.
- Er is **niets gewijzigd** aan de bestaande onderliggende secties, formulieren of event-logica. De donkere content eronder wordt in een volgende stap naar de hybride stijl gebracht.
- `../preview-header-hero.html` kan zonder WordPress in de browser worden geopend om deze twee onderdelen snel te bekijken; de live WordPress-versie gebruikt `header.php` en `front-page.php`.
- Heb je onder **Weergave → Menu's** al een menu gekoppeld aan ‘Hoofdnavigatie’, dan wordt dat menu getoond in plaats van de fallback ‘Home / Het Sportgala / Meedoen / Beleef / Partners’. Pas het menu in WordPress aan indien nodig.
