# Tilburgs Sportgala

Maatwerk WordPress-thema voor Stichting Tilburgs Sportgala. Het thema staat in [`tilburgs-sportgala-theme/`](tilburgs-sportgala-theme/).

## Lokaal ontwikkelen

1. Open de WordPress-site in Local, of maak een nieuwe WordPress-installatie aan.
2. Plaats de map `tilburgs-sportgala-theme` in `wp-content/themes/`. Activeer **Tilburgs Sportgala** via **Weergave → Thema’s**.
3. Gebruik de tijdzone **Amsterdam** en koppel het WordPress-menu aan **Hoofdnavigatie**.
4. Importeer waar nodig de pagina’s, berichten en media van de ontwikkelsite. Controleer daarna het menu, de uitgelichte afbeeldingen en de aanmeld- en stemlinks.

WordPress bewaart pagina-inhoud en instellingen in de database. Het thema bevat de PHP-templates en de bijbehorende CSS, JavaScript en thema-assets. Houd databaseback-ups, `wp-config.php`, inloggegevens en inzendingen buiten Git.

## Bestanden

| Pad | Inhoud |
| --- | --- |
| `front-page.php` | Homepage |
| `header.php`, `footer.php` | Navigatie en footer |
| `functions.php` | Thema-instellingen, assets en seizoensfasen |
| `assets/` | Stylesheets, scripts en thema-assets |

De paden in deze tabel zijn relatief aan de themamap.

## Testpreview

Genereer vanuit de actuele lokale WordPress-site een statische export voor een aparte HTTPS-preview. Controleer menu’s, interne links, foto’s en video’s op mobiel en desktop. Draai Lighthouse op de preview-URL.

Test dynamische WordPress-functies, zoals het verwerken van formulieren en het versturen van e-mail, op een WordPress-omgeving. Controleer vóór publicatie ook de actueel ingestelde seizoensfase en de bijbehorende links.
