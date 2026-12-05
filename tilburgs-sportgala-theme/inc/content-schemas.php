<?php
/**
 * Editable content per page: labels for editors and the original texts as
 * defaults. Keys are stable; change labels/defaults freely.
 *
 * Image defaults may be a theme path (assets/images/…), an uploads path
 * (uploads/2026/11/…), an absolute URL or an attachment ID.
 */
defined('ABSPATH') || exit;

/** Field helper. */
function tsg_f($type, $label, $default = '', array $extra = []) {
    return ['type' => $type, 'label' => $label, 'default' => $default] + $extra;
}

/** Repeater helper. */
function tsg_r($label, $item_label, array $fields, array $rows, array $extra = []) {
    return ['type' => 'repeater', 'label' => $label, 'item_label' => $item_label, 'fields' => $fields, 'default' => $rows] + $extra;
}

/** The seven nomination categories, shared by the homepage and Aanmelden prestaties. */
function tsg_default_nomination_rows() {
    $forms = [
        'sporter'      => 'https://docs.google.com/forms/d/e/1FAIpQLScOjd9dkoSP6z-AYTalmOr3jUofWw9Q_3aEDOwYBAYfNegbhQ/viewform',
        'ploeg'        => 'https://docs.google.com/forms/d/e/1FAIpQLSeVQ4qWdw7JPeS_3t7c0s1TZrBGqH1lJ0zqRdNbX6ps74zIDw/viewform',
        'vrijwilliger' => 'https://docs.google.com/forms/d/e/1FAIpQLScvONZvbtqXrxIdBV18EaVCkxbrA5lUSJQ7ZcWkctIOl1KjiA/viewform',
    ];
    $general = '<h3>Algemene criteria</h3><ul><li>De prestatie is behaald tussen 1 januari en 20 december 2026.</li>'
        . '<li>De sporter woont in de gemeente Tilburg of is lid van een Tilburgse vereniging.</li></ul>';
    $adult_results = '<h3>Sporters vanaf 18 jaar</h3><p>De sporter heeft ten minste één van deze resultaten behaald:</p><ul>'
        . '<li>Een plek bij de eerste drie op een nationaal kampioenschap.</li>'
        . '<li>Een top 10-plaats op een EK of WK.</li>'
        . '<li>Een top 10-plaats bij een wereldbekerwedstrijd of een belangrijk internationaal toernooi.</li>'
        . '<li>Een top 10-plaats op de Olympische of Paralympische Spelen.</li></ul>';

    return [
        [
            'anchor' => 'mannelijke-sportprestatie',
            'label' => 'Mannelijke sportprestatie',
            'example' => 'mijn clubgenoot, die dit jaar Nederlands kampioen werd',
            'image' => 'uploads/2026/11/ChatGPT-Image-Oct-17-2026-06_29_00-PM-1.png',
            'picker_button' => 'Bekijk de aanmelding voor sporters',
            'intro' => 'Lees aan welke criteria een sporter moet voldoen om genomineerd te worden als Sportman van Tilburg.',
            'body' => $general . $adult_results,
            'form_label' => 'Sporter aanmelden',
            'form_url' => $forms['sporter'],
            'second_label' => '', 'second_url' => '',
            'closed' => '',
        ],
        [
            'anchor' => 'vrouwelijke-sportprestatie',
            'label' => 'Vrouwelijke sportprestatie',
            'example' => 'onze atlete, die een medaille won op het EK',
            'image' => 'uploads/2026/11/ChatGPT-Image-Oct-17-2026-06_29_00-PM-1.png',
            'picker_button' => 'Bekijk de aanmelding voor sporters',
            'intro' => 'Lees aan welke criteria een sporter moet voldoen om genomineerd te worden als Sportvrouw van Tilburg.',
            'body' => $general . $adult_results,
            'form_label' => 'Sporter aanmelden',
            'form_url' => $forms['sporter'],
            'second_label' => '', 'second_url' => '',
            'closed' => '',
        ],
        [
            'anchor' => 'sporter-met-beperking',
            'label' => 'Sporter met beperking',
            'example' => 'mijn teamgenoot, die kampioen werd in het aangepast sporten',
            'image' => 'assets/images/category-adapted.webp',
            'picker_button' => 'Bekijk de aanmelding voor sporters',
            'intro' => 'Lees aan welke criteria een sporter met een beperking moet voldoen om genomineerd te worden.',
            'body' => $general . $adult_results,
            'form_label' => 'Sporter aanmelden',
            'form_url' => $forms['sporter'],
            'second_label' => '', 'second_url' => '',
            'closed' => '',
        ],
        [
            'anchor' => 'sportploeg',
            'label' => 'Sportteam / ploeg',
            'example' => 'onze roeiploeg, die samen goud pakte',
            'image' => 'uploads/2026/11/Golden-Hour-Sculling-on-the-River.png',
            'picker_button' => 'Bekijk de aanmelding voor teams',
            'intro' => 'Welke prestatie heeft jouw team samen neergezet? Je kunt een ploeg voordragen voor een resultaat dat tussen 1 januari en 20 december 2026 is behaald.',
            'body' => '<h3>Teams vanaf 18 jaar</h3><p>De ploeg maakt deel uit van een Tilburgse sportvereniging en heeft ten minste één van deze resultaten behaald:</p><ul>'
                . '<li>Promotie naar de hoogste landelijke afdeling, klasse of divisie binnen de eigen sport.</li>'
                . '<li>Een plek bij de eerste drie op een nationaal kampioenschap.</li>'
                . '<li>Een plek bij de eerste tien op een EK of WK.</li></ul>'
                . '<p>Een jeugdteam onder 18 jaar draag je voor bij <a href="#jeugdsport">Jeugdsport</a>.</p>',
            'form_label' => 'Sportploeg aanmelden',
            'form_url' => $forms['ploeg'],
            'second_label' => '', 'second_url' => '',
            'closed' => '',
        ],
        [
            'anchor' => 'jeugdsport',
            'label' => 'Jeugdsport',
            'example' => 'ons jeugdtalent, dat een mooie sportcarrière tegemoet gaat',
            'image' => 'assets/images/category-youth.webp',
            'picker_button' => 'Bekijk de Jeugdsport Stimuleringsprijs',
            'intro' => 'Voor de Jeugdsport Stimuleringsprijs komen individuele sporters en sportteams onder de 18 jaar in aanmerking die een veelbelovende sportcarrière tegemoet gaan.',
            'body' => '<h3>Wie komt in aanmerking?</h3><ul><li>De sporter of het team is jonger dan 18 jaar.</li>'
                . '<li>De jeugdsporters wonen in de gemeente Tilburg of zijn lid van een Tilburgse vereniging.</li></ul>'
                . '<p>Er wordt één prijs uitgereikt. Een individuele jeugdsporter meld je aan met <strong>Jeugdsporter aanmelden</strong>, een jeugdteam met <strong>Jeugdteam aanmelden</strong>.</p>',
            'form_label' => 'Jeugdsporter aanmelden',
            'form_url' => $forms['sporter'],
            'second_label' => 'Jeugdteam aanmelden',
            'second_url' => $forms['ploeg'],
            'closed' => '',
        ],
        [
            'anchor' => 'sportvrijwilliger',
            'label' => 'Sportvrijwilliger',
            'example' => 'onze trainer, die elke zaterdag voor de jeugd klaarstaat',
            'image' => 'uploads/2026/11/ChatGPT-Image-Oct-17-2026-06_29_02-PM-3.png',
            'picker_button' => 'Bekijk de aanmelding voor vrijwilligers',
            'intro' => 'Wie doet er binnen jouw club iets bijzonders voor anderen? Je kunt één vrijwilliger voordragen of een groep die samen een taak op zich neemt.',
            'body' => '<h3>Wie komt in aanmerking?</h3><ul>'
                . '<li>De inzet is vrijwillig, belangeloos en gaat verder dan gebruikelijk is binnen de sport of de vereniging.</li>'
                . '<li>De vrijwilliger woont in de gemeente Tilburg of is verbonden aan een Tilburgse vereniging. Dit geldt ook bij een groepsaanmelding.</li></ul>'
                . '<h3>Wat vertel je de jury?</h3><p>Beschrijf wat de vrijwilliger of groep doet en waarom dat werk belangrijk is voor jouw vereniging. Een concreet voorbeeld helpt de jury om die bijdrage te zien.</p>',
            'form_label' => 'Vrijwilliger aanmelden',
            'form_url' => $forms['vrijwilliger'],
            'second_label' => '', 'second_url' => '',
            'closed' => '',
        ],
        [
            'anchor' => 'sportvereniging',
            'label' => 'Sportvereniging',
            'example' => 'onze club, waar iedereen kan meedoen',
            'image' => 'uploads/2026/11/230126-Tilburgs-Sportgala-2025-127-2.jpg',
            'picker_button' => 'Bekijk de voorwaarden',
            'intro' => 'De aanmelding voor 2026 is gesloten. Tilburgse sportverenigingen en sportstichtingen konden zich tot 1 november aanmelden.',
            'body' => '<h3>Wie komt in aanmerking?</h3><p>De prijs staat open voor sportverenigingen en sportstichtingen in de gemeente Tilburg die bij de Kamer van Koophandel staan ingeschreven. Een sportieve klassering is geen voorwaarde.</p>'
                . '<h3>Waar let de jury op?</h3><p>Een onafhankelijke jury kijkt naar wat de club voor haar leden en de omgeving betekent. Daarbij let de jury op:</p><ul>'
                . '<li>Hoe de club mensen de kans geeft om samen te sporten.</li>'
                . '<li>Hoe de club zorgt voor een veilige sportomgeving.</li>'
                . '<li>Wat de club bijdraagt aan de samenleving.</li>'
                . '<li>Welke bijzondere activiteiten de club organiseert.</li>'
                . '<li>Hoe de club haar organisatie modern en transparant inricht.</li></ul>',
            'form_label' => '', 'form_url' => '',
            'second_label' => '', 'second_url' => '',
            'closed' => '1',
        ],
    ];
}

function tsg_content_schemas() {
    static $schemas = null;
    if ($schemas !== null) {
        return $schemas;
    }

    $link_help = 'Een volledige link (https://…), een pagina op deze site (/stemmen/) of een anker op dezelfde pagina (#id).';

    $schemas = [];

    /* ------------------------------------------------------------------ */
    $schemas['global'] = [
        'description' => 'Teksten die op alle pagina’s terugkomen: de knop in de navigatie, de footer en de partnerlogo’s.',
        'sections' => [
            [
                'title' => 'Het gala',
                'description' => 'Gebruikt in de hero van de homepage en in de footer.',
                'fields' => [
                    'event_date_label' => tsg_f('text', 'Datum (zoals getoond)', 'Vrijdag 29 januari 2027'),
                    'event_time' => tsg_f('text', 'Aanvang', '20:00 uur'),
                    'venue_name' => tsg_f('text', 'Locatie', 'Schouwburg & Concertzaal Tilburg'),
                    'venue_address' => tsg_f('textarea', 'Adres', "Louis Bouwmeesterplein 1\n5038 TN Tilburg", ['rows' => 2]),
                    'venue_map_url' => tsg_f('url', 'Link naar de kaart', 'https://www.google.com/maps/search/?api=1&query=Louis%20Bouwmeesterplein%201%2C%20Tilburg'),
                ],
            ],
            [
                'title' => 'Navigatie',
                'fields' => [
                    'header_cta_label' => tsg_f('text', 'Knop rechtsboven', 'Steun ons'),
                    'header_cta_url' => tsg_f('url', 'Link van de knop', '/ondersteun-en-win/', ['help' => $link_help]),
                    'social_label' => tsg_f('text', 'Tekst bij social media (mobiel menu)', 'VOLG HET SPORTGALA'),
                    'instagram_url' => tsg_f('url', 'Instagram', 'https://www.instagram.com/tilburgssportgala/'),
                    'facebook_url' => tsg_f('url', 'Facebook', 'https://www.facebook.com/tilburgssportgala/'),
                    'linkedin_url' => tsg_f('url', 'LinkedIn', 'https://www.linkedin.com/company/stichting-tilburgs-sportgala/'),
                ],
            ],
            [
                'title' => 'Footer',
                'fields' => [
                    'footer_tagline' => tsg_f('textarea', 'Tekst onder het logo', 'Het podium voor onze Tilburgse sporthelden. Een avond vol trots, verbinding en waardering.', ['rows' => 2]),
                    'footer_nav_title' => tsg_f('text', 'Kop boven het menu', 'Ontdek'),
                    'footer_event_title' => tsg_f('text', 'Kop boven de galagegevens', 'Het Sportgala 2027'),
                    'footer_map_label' => tsg_f('text', 'Linktekst naar de kaart', 'Bekijk de locatie'),
                    'foundation_name' => tsg_f('text', 'Naam stichting', 'Stichting Tilburgs Sportgala'),
                    'foundation_address' => tsg_f('text', 'Adres stichting', 'Curlingstraat 13, 5022 DZ Tilburg'),
                    'foundation_bank' => tsg_f('text', 'Bank', 'Rabobank'),
                    'foundation_iban' => tsg_f('text', 'Rekeningnummer', 'NL51 RABO 0185 2593 40'),
                    'foundation_kvk' => tsg_f('text', 'KvK-nummer', '41098089'),
                    'footer_bottom_note' => tsg_f('text', 'Tekst rechtsonder', 'Met trots voor Tilburg ✦'),
                ],
            ],
            [
                'title' => 'Partners',
                'description' => 'De logo’s op de homepage en op Partners & sponsoring.',
                'fields' => [
                    'partners' => tsg_r('Partnerlogo’s', 'Partner', [
                        'name' => tsg_f('text', 'Naam (ook alt-tekst)'),
                        'logo' => tsg_f('image', 'Logo'),
                        'url' => tsg_f('url', 'Website (optioneel)'),
                        'home' => tsg_f('checkbox', 'Ook op de homepage tonen', '1'),
                    ], [
                        ['name' => 'Team Tilburg', 'logo' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2024/01/Team-Tilburg.jpg', 'url' => '', 'home' => '1'],
                        ['name' => 'Spiegelglasfonds', 'logo' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2025/01/logo-Spiegelglasfonds.png', 'url' => '', 'home' => '1'],
                        ['name' => 'Indicia', 'logo' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2025/01/thumbnail_Outlook-Afbeelding.png', 'url' => '', 'home' => '1'],
                        ['name' => 'Stichting Jacques de Leeuw', 'logo' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2025/09/Logo-Jacques-de-Leeuw.jpg', 'url' => '', 'home' => '1'],
                        ['name' => 'Boomrooierij Weijtmans', 'logo' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2025/10/ScreenHunter-59.png', 'url' => '', 'home' => '1'],
                        ['name' => 'Willem II Leeuwenmoed', 'logo' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2026/01/Willem-II-Leeuwenmoed_Logo-liggend_RGB-scaled.png', 'url' => '', 'home' => '1'],
                        ['name' => 'Ik ben Bap', 'logo' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2018/12/Ik-ben-Bap.jpg', 'url' => '', 'home' => ''],
                        ['name' => 'Boekenschop', 'logo' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2023/11/Logo-Boekenschop-2023-8.75-MB-2.png', 'url' => '', 'home' => ''],
                    ]),
                ],
            ],
        ],
    ];

    /* ------------------------------------------------------------------ */
    $schemas['planning'] = [
        'description' => 'Wanneer aanmelden, stemmen en tickets bestellen open zijn. De site wisselt automatisch op deze datums (tijdzone Amsterdam).',
        'sections' => [
            [
                'title' => 'Datums',
                'fields' => [
                    'registration_end' => tsg_f('date', 'Laatste dag aanmelden', '2026-12-20'),
                    'voting_start' => tsg_f('date', 'Eerste stemdag', '2027-01-05', ['help' => 'Een editie kan eigen stemdatums hebben (Edities → Publieksstemming); die gaan dan voor.']),
                    'voting_end' => tsg_f('date', 'Laatste stemdag', '2027-01-28'),
                    'gala_date' => tsg_f('date', 'Datum van het gala', '2027-01-29'),
                ],
            ],
            [
                'title' => 'Links',
                'fields' => [
                    'registration_url' => tsg_f('url', 'Aanmeldlink (fallback)', '/aanmelden-prestaties/#categorieen'),
                    'voting_url' => tsg_f('url', 'Link naar het stemformulier', '', ['help' => 'Zichtbaar tijdens de stemperiode. Een stemlink bij de editie gaat voor.']),
                ],
            ],
            [
                'title' => 'Tickets',
                'description' => 'Tickets bestellen gaat automatisch open op de eerste stemdag en sluit na het gala. De knop verschijnt dan in de hero van de homepage, op Stemmen en in de footer.',
                'fields' => [
                    'tickets_mode' => tsg_f('select', 'Tickets bestellen', 'auto', ['options' => [
                        'auto' => 'Automatisch: open vanaf de eerste stemdag t/m de galadag',
                        'open' => 'Altijd open',
                        'closed' => 'Gesloten',
                    ]]),
                    'tickets_url' => tsg_f('url', 'Link naar de ticketverkoop', '', ['help' => 'Bijvoorbeeld de bestelpagina van de schouwburg of een ticketdienst. Zolang dit leeg is, verschijnt er geen ticketknop.']),
                    'tickets_label' => tsg_f('text', 'Knoptekst', 'Bestel tickets'),
                    'tickets_title' => tsg_f('text', 'Kop (op Stemmen)', 'Wees erbij op het gala'),
                    'tickets_text' => tsg_f('textarea', 'Tekst (op Stemmen)', 'Vier de winnaars mee in de zaal. Bestel je tickets voor het Tilburgs Sportgala.', ['rows' => 2]),
                ],
            ],
        ],
    ];

    /* ------------------------------------------------------------------ */
    $spotlight_defaults = [
        ['label' => 'Mannelijke sportprestatie', 'icon' => '★', 'title' => 'Doorzetters in de', 'accent' => 'spotlight', 'text' => 'Sporters die met talent, hard werken en passie het verschil maken.', 'image' => 'assets/images/category-individual.webp', 'link' => '/aanmelden-prestaties/#mannelijke-sportprestatie'],
        ['label' => 'Vrouwelijke sportprestatie', 'icon' => '☆', 'title' => 'Kampioenen in de', 'accent' => 'spotlight', 'text' => 'Sportvrouwen die met talent, hard werken en passie het verschil maken.', 'image' => 'assets/images/category-individual.webp', 'link' => '/aanmelden-prestaties/#vrouwelijke-sportprestatie'],
        ['label' => 'Sporter met beperking', 'icon' => '♿', 'title' => 'Sport zonder', 'accent' => 'grenzen', 'text' => 'Een podium voor bijzondere sportprestaties waarin doorzettingsvermogen centraal staat.', 'image' => 'assets/images/category-adapted.webp', 'link' => '/aanmelden-prestaties/#sporter-met-beperking'],
        ['label' => 'Sportteam / ploeg', 'icon' => '♧', 'title' => 'Samen', 'accent' => 'sterker', 'text' => 'Teams die elkaar versterken, grenzen verleggen en bijzondere prestaties neerzetten.', 'image' => 'assets/images/category-team.webp', 'link' => '/aanmelden-prestaties/#sportploeg'],
        ['label' => 'Jeugdsport', 'icon' => '✦', 'title' => 'Talent van', 'accent' => 'morgen', 'text' => 'Jonge sporters met ambitie, passie en een prachtige toekomst voor zich.', 'image' => 'assets/images/category-youth.webp', 'link' => '/aanmelden-prestaties/#jeugdsport'],
        ['label' => 'Sportvrijwilliger', 'icon' => '♡', 'title' => 'Mensen maken', 'accent' => 'sport', 'text' => 'De onmisbare vrijwilligers die met hun inzet de Tilburgse sportwereld laten groeien.', 'image' => 'assets/images/category-volunteer.webp', 'link' => '/aanmelden-prestaties/#sportvrijwilliger'],
        ['label' => 'Sportvereniging', 'icon' => '♛', 'title' => 'Een stad,', 'accent' => 'één team', 'text' => 'Verenigingen die mensen verbinden en Tilburg iedere dag in beweging brengen.', 'image' => 'assets/images/category-club.webp', 'link' => '/aanmelden-prestaties/#sportvereniging'],
    ];

    $schemas['home'] = [
        'description' => 'Alle teksten en afbeeldingen van de homepage. Datum, tijd en locatie staan onder Sportgala → Algemeen.',
        'sections' => [
            [
                'title' => 'Hero',
                'fields' => [
                    'hero_title_1' => tsg_f('text', 'Titel, regel 1', 'Trots op onze'),
                    'hero_title_2' => tsg_f('text', 'Titel, regel 2', 'Tilburgse'),
                    'hero_title_3' => tsg_f('text', 'Titel, regel 3 (goud)', 'Sporters'),
                    'hero_lead' => tsg_f('textarea', 'Introtekst', 'Beleef het mee! Een feestelijke avond voor alle Tilburgers, waar onze sporters worden gehuldigd.', ['rows' => 2]),
                    'hero_image' => tsg_f('image', 'Afbeelding rechts', 'assets/images/hero-image.webp'),
                    'hero_btn_register' => tsg_f('text', 'Knop tijdens aanmeldperiode', 'Meld een prestatie aan'),
                    'hero_btn_vote' => tsg_f('text', 'Knop tijdens stemperiode', 'Stem op jouw favoriet'),
                    'hero_btn_default' => tsg_f('text', 'Knop buiten deze periodes', 'Meer over het Sportgala'),
                    'hero_btn_default_url' => tsg_f('url', 'Link van die knop', '/over-ons/'),
                    'hero_btn_recap' => tsg_f('text', 'Tweede knop', 'Bekijk de terugblik'),
                    'hero_btn_recap_url' => tsg_f('url', 'Link tweede knop', '/terugblik/'),
                    'hero_scroll' => tsg_f('text', 'Scrolltekst', 'SCROLL OM TE ONTDEKKEN'),
                ],
            ],
            [
                'title' => 'Drie stappen (onder de hero)',
                'fields' => [
                    'steps' => tsg_r('Stappen', 'Stap', [
                        'title' => tsg_f('text', 'Titel'),
                        'text' => tsg_f('text', 'Tekst'),
                        'icon' => tsg_f('select', 'Icoon', 'nominate', ['options' => ['nominate' => 'Pen', 'voters' => 'Mensen', 'trophy' => 'Trofee']]),
                    ], [
                        ['title' => 'Aanmelden', 'text' => 'Nomineer sporters', 'icon' => 'nominate'],
                        ['title' => 'Stemmen', 'text' => 'Breng je stem uit', 'icon' => 'voters'],
                        ['title' => 'Het gala', 'text' => 'Vier de winnaars', 'icon' => 'trophy'],
                    ]),
                ],
            ],
            [
                'title' => 'Categorieën',
                'fields' => [
                    'categories_title' => tsg_f('text', 'Kop', 'Voor wie juicht Tilburg?'),
                    'categories_intro' => tsg_f('textarea', 'Intro', 'Van individuele topprestaties tot de mensen achter de schermen: het Sportgala zet de sportwereld van Tilburg in het licht.', ['rows' => 2]),
                    'spotlight' => tsg_r('Categorieën in de spotlight', 'Categorie', [
                        'label' => tsg_f('text', 'Naam'),
                        'icon' => tsg_f('text', 'Symbool op de knop', '★'),
                        'title' => tsg_f('text', 'Titel (wit)'),
                        'accent' => tsg_f('text', 'Titel (goud, cursief)'),
                        'text' => tsg_f('textarea', 'Beschrijving', '', ['rows' => 2]),
                        'image' => tsg_f('image', 'Foto'),
                        'link' => tsg_f('url', 'Link tijdens de aanmeldperiode', '', ['help' => $link_help]),
                        'button' => tsg_f('text', 'Knoptekst tijdens de aanmeldperiode', 'Meld een prestatie aan'),
                    ], array_map(static function ($row) {
                        return $row + ['button' => $row['label'] === 'Sportvereniging' ? 'Bekijk de voorwaarden' : 'Meld een prestatie aan'];
                    }, $spotlight_defaults)),
                    'categories_note' => tsg_f('textarea', 'Kleine tekst onder de categorieën', '', ['rows' => 2]),
                ],
            ],
            [
                'title' => 'Waarom het Sportgala?',
                'fields' => [
                    'why_title' => tsg_f('text', 'Kop', 'Waarom het Sportgala?'),
                    'why_items' => tsg_r('Redenen', 'Reden', [
                        'title' => tsg_f('text', 'Titel'),
                        'text' => tsg_f('textarea', 'Tekst', '', ['rows' => 2]),
                        'icon' => tsg_f('select', 'Icoon', 'star', ['options' => ['star' => 'Ster', 'heart' => 'Hart', 'trophy' => 'Trofee']]),
                    ], [
                        ['title' => 'Sport verbindt', 'text' => 'Het brengt mensen samen en maakt Tilburg sterker.', 'icon' => 'star'],
                        ['title' => 'Waardering', 'text' => 'We eren de inzet, passie en prestaties van onze sporters.', 'icon' => 'heart'],
                        ['title' => 'Inspiratie', 'text' => 'Het motiveert jong en oud om het beste uit zichzelf te halen.', 'icon' => 'trophy'],
                    ]),
                    'why_footer' => tsg_f('text', 'Tekst onder het scorebord', '3 redenen · één Tilburgs Sportgala'),
                ],
            ],
            [
                'title' => 'Meer dan een prijsuitreiking',
                'fields' => [
                    'about_image' => tsg_f('image', 'Foto', 'assets/images/about-trophy.webp'),
                    'about_image_alt' => tsg_f('text', 'Omschrijving foto', 'Een feestelijke prijsuitreiking op het podium van het Tilburgs Sportgala'),
                    'about_photo_label' => tsg_f('text', 'Label op de foto', 'SPORTGALA'),
                    'about_caption_title' => tsg_f('text', 'Bijschrift (vet)', 'In beeld'),
                    'about_caption_text' => tsg_f('text', 'Bijschrift', 'Een moment van waardering op het podium'),
                    'about_title_1' => tsg_f('text', 'Kop, regel 1', 'Meer dan een'),
                    'about_title_2' => tsg_f('text', 'Kop, regel 2', 'prijsuitreiking'),
                    'about_intro' => tsg_f('textarea', 'Tekst', 'Het Tilburgs Sportgala is een avond waarop prestaties, inzet en liefde voor sport samenkomen. Hier vieren we niet alleen winnaars, maar ook de mensen en verenigingen die Tilburg sportief maken.', ['rows' => 3]),
                    'about_facts' => tsg_r('Drie punten', 'Punt', [
                        'text' => tsg_f('textarea', 'Tekst (Enter = nieuwe regel)', '', ['rows' => 2]),
                        'icon' => tsg_f('select', 'Icoon', 'trophy', ['options' => ['trophy' => 'Trofee', 'people' => 'Mensen', 'calendar' => 'Kalender']]),
                    ], [
                        ['text' => "Een podium voor\nbijzondere prestaties", 'icon' => 'trophy'],
                        ['text' => "Verbinding tussen\nsporters en stad", 'icon' => 'people'],
                        ['text' => "Jaarlijks gevierd\nin Theaters Tilburg", 'icon' => 'calendar'],
                    ]),
                    'about_button' => tsg_f('text', 'Linktekst', 'Meer over het Sportgala'),
                    'about_button_url' => tsg_f('url', 'Link', '/over-ons/#de-stichting'),
                ],
            ],
            [
                'title' => 'Beleef de sfeer (video)',
                'fields' => [
                    'sfeer_title_1' => tsg_f('text', 'Kop, regel 1', 'Beleef de'),
                    'sfeer_title_2' => tsg_f('text', 'Kop, regel 2 (cursief)', 'sfeer'),
                    'sfeer_text' => tsg_f('textarea', 'Tekst', 'Een zaal vol applaus. Verhalen die blijven. Sporters die Tilburg trots maken.', ['rows' => 2]),
                    'sfeer_year' => tsg_f('text', 'Label bij de video', 'Sfeerimpressie 2025'),
                    'sfeer_video' => tsg_f('url', 'Videobestand (MP4)', '', ['help' => 'Upload een MP4 in Media en plak hier de link. Leeg = de video uit het thema.']),
                    'sfeer_poster' => tsg_f('image', 'Stilstaand beeld', 'assets/images/sportgala-sfeer-poster.webp'),
                    'sfeer_play' => tsg_f('text', 'Knoptekst', 'Speel video'),
                    'sfeer_scroll' => tsg_f('text', 'Scrolltekst', 'SCROLL VERDER'),
                ],
            ],
            [
                'title' => 'Partners',
                'description' => 'De logo’s zelf beheer je onder Sportgala → Algemeen → Partners.',
                'fields' => [
                    'partners_title_1' => tsg_f('text', 'Kop, eerste woord', 'Onze'),
                    'partners_title_2' => tsg_f('text', 'Kop, gouden woord', 'partners'),
                    'partners_kicker' => tsg_f('text', 'Bovenkop', '✦ SAMEN VOOR DE SPORT'),
                    'partners_cta_title' => tsg_f('text', 'Kop oproep', 'Ook bijdragen aan Tilburgse sporttrots?'),
                    'partners_cta_text' => tsg_f('textarea', 'Tekst oproep', 'Help mee om bijzondere prestaties de aandacht en waardering te geven die ze verdienen.', ['rows' => 2]),
                    'partners_cta_button' => tsg_f('text', 'Knoptekst', 'Word partner'),
                    'partners_cta_url' => tsg_f('url', 'Link', '/partners-en-sponsoring/'),
                ],
            ],
        ],
    ];

    /* ------------------------------------------------------------------ */
    $schemas['page-aanmelden-prestaties.php'] = [
        'description' => 'De categorieën vullen de nominatiekaart én de uitleg eronder. Volgorde aanpassen kan met de pijltjes.',
        'sections' => [
            [
                'title' => 'Hero',
                'description' => 'De achtergrondfoto is de uitgelichte afbeelding van deze pagina.',
                'fields' => [
                    'hero_title' => tsg_f('text', 'Titel', 'Wie draag jij voor?'),
                    'hero_intro' => tsg_f('textarea', 'Intro', 'Welke Tilburgse sporter, ploeg, vrijwilliger of vereniging verdient volgens jou een plek op het podium? Meld je kandidaat aan voor de sportprijzen van 2026.', ['rows' => 3]),
                    'hero_button' => tsg_f('text', 'Knoptekst', 'Kies een categorie'),
                    'hero_scroll' => tsg_f('text', 'Scrolltekst', 'Naar de nominatiekaart'),
                ],
            ],
            [
                'title' => 'Nominatiekaart',
                'fields' => [
                    'picker_title' => tsg_f('text', 'Kop', 'Nominatiekaart'),
                    'picker_prompt' => tsg_f('text', 'Zin boven het voorbeeld', 'Ik draag voor…'),
                    'picker_closed' => tsg_f('text', 'Zin bij een gesloten categorie', 'Aanmelding voor 2026 gesloten'),
                    'picker_legend' => tsg_f('text', 'Kop boven de keuzes', 'Kies je categorie'),
                ],
            ],
            [
                'title' => 'Categorieën',
                'fields' => [
                    'categories' => tsg_r('Categorieën', 'Categorie', [
                        'label' => tsg_f('text', 'Naam'),
                        'anchor' => tsg_f('text', 'Anker in de link (zonder #)', '', ['help' => 'Bijvoorbeeld "sportploeg" → /aanmelden-prestaties/#sportploeg. Alleen kleine letters, cijfers en streepjes.']),
                        'example' => tsg_f('text', 'Voorbeeld op de nominatiekaart'),
                        'image' => tsg_f('image', 'Foto'),
                        'picker_button' => tsg_f('text', 'Knoptekst op de nominatiekaart'),
                        'intro' => tsg_f('textarea', 'Intro van de uitleg', '', ['rows' => 3]),
                        'body' => tsg_f('html', 'Criteria en uitleg'),
                        'form_label' => tsg_f('text', 'Knoptekst formulier'),
                        'form_url' => tsg_f('url', 'Link formulier'),
                        'second_label' => tsg_f('text', 'Tweede knop: tekst (optioneel)'),
                        'second_url' => tsg_f('url', 'Tweede knop: link'),
                        'closed' => tsg_f('checkbox', 'Aanmelden voor deze categorie is gesloten'),
                    ], tsg_default_nomination_rows(), ['title_field' => 'label']),
                    'back_label' => tsg_f('text', 'Knoptekst bij gesloten categorie', 'Terug naar de categorieën'),
                ],
            ],
        ],
    ];

    /* ------------------------------------------------------------------ */
    $schemas['page-over-ons.php'] = [
        'description' => 'De titel en de tekst bovenaan bewerk je in de editor hierboven.',
        'sections' => [
            [
                'title' => 'De stichting',
                'fields' => [
                    'foundation_kicker' => tsg_f('text', 'Bovenkop', 'De stichting'),
                    'foundation_title' => tsg_f('text', 'Kop', 'Een podium voor heel sportend Tilburg'),
                    'foundation_lead' => tsg_f('textarea', 'Openingszin (groot)', 'Een kampioen staat op het podium. De trainer die jarenlang langs de kant stond, zit vaak in de zaal. Op het Tilburgs Sportgala is er aandacht voor allebei.', ['rows' => 3]),
                    'foundation_body' => tsg_f('html', 'Tekst', '<p>Stichting Tilburgs Sportgala organiseert de jaarlijkse uitreiking van de Tilburgse sportprijzen. Amateurs en profs, jeugdteams en individuele sporters, sporters met en zonder beperking komen er samen. Ook de vrijwilligers en verenigingen die sporten in Tilburg mogelijk maken, krijgen er een podium.</p>'),
                    'foundation_photo' => tsg_f('image', 'Foto', 'assets/images/230126-Tilburgs-Sportgala-2025-126.jpg'),
                    'foundation_photo_alt' => tsg_f('text', 'Omschrijving foto', 'Winnaars van de verenigingsprijs vieren hun prijs op het podium.'),
                ],
            ],
            [
                'title' => 'Het bestuur',
                'fields' => [
                    'board_title' => tsg_f('text', 'Kop', 'De mensen achter het applaus'),
                    'board_intro' => tsg_f('text', 'Intro', 'Dit zijn de bestuursleden van Stichting Tilburgs Sportgala.'),
                    'board' => tsg_r('Bestuursleden', 'Bestuurslid', [
                        'name' => tsg_f('text', 'Naam'),
                        'role' => tsg_f('text', 'Functie', 'Bestuurslid'),
                        'photo' => tsg_f('image', 'Portretfoto (vierkant)'),
                    ], [
                        ['name' => 'Edgar Verkooijen', 'role' => 'Voorzitter', 'photo' => 173],
                        ['name' => 'Frans-Jozef Becx', 'role' => 'Secretaris', 'photo' => 189],
                        ['name' => 'Eveline de Vries', 'role' => 'Penningmeester', 'photo' => 178],
                        ['name' => 'Alphons Bracké', 'role' => 'Bestuurslid', 'photo' => 174],
                        ['name' => 'Peter Franken', 'role' => 'Bestuurslid', 'photo' => 175],
                        ['name' => 'Susan van Schijndel', 'role' => 'Bestuurslid', 'photo' => 172],
                        ['name' => 'Evy van Kempen', 'role' => 'Bestuurslid', 'photo' => 177],
                        ['name' => 'Toin Damen', 'role' => 'Bestuurslid', 'photo' => 176],
                        ['name' => 'Yvonne Visser', 'role' => 'Bestuurslid', 'photo' => 'assets/images/bestuur-yvonne-visser.jpg'],
                    ]),
                ],
            ],
            [
                'title' => 'De jury',
                'fields' => [
                    'jury_title' => tsg_f('text', 'Kop', 'De jury'),
                    'jury_summary' => tsg_f('html', 'Samenvatting', '<p><strong>5 juryleden</strong> uit de sport, de sportmedia, de sportraad en het gemeentebestuur.</p>'),
                    'jury_steps' => tsg_r('Stappen', 'Stap', [
                        'title' => tsg_f('text', 'Titel'),
                        'text' => tsg_f('textarea', 'Tekst', '', ['rows' => 2]),
                    ], [
                        ['title' => 'Beoordelen', 'text' => 'De jury beoordeelt de aanmeldingen.'],
                        ['title' => 'Nomineren', 'text' => 'Met een puntensysteem bepaalt de jury wie er genomineerd worden.'],
                        ['title' => 'Winnaars kiezen', 'text' => 'Bij de keuze van de winnaars tellen ook de stemmen van het publiek mee.'],
                    ]),
                ],
            ],
            [
                'title' => 'Nieuws',
                'description' => 'Hier verschijnen automatisch de laatste 3 berichten uit de categorie “Sportgala nieuws”.',
                'fields' => [
                    'news_title' => tsg_f('text', 'Kop', 'Rondom het Sportgala'),
                ],
            ],
            [
                'title' => 'Geschiedenis',
                'fields' => [
                    'history_title' => tsg_f('text', 'Kop', 'Van stadhuis tot Sportgala'),
                    'history' => tsg_r('Mijlpalen', 'Mijlpaal', [
                        'date' => tsg_f('text', 'Periode of jaartal'),
                        'title' => tsg_f('text', 'Titel'),
                        'text' => tsg_f('textarea', 'Tekst', '', ['rows' => 4]),
                        'photo' => tsg_f('image', 'Foto (optioneel)'),
                        'photo_alt' => tsg_f('text', 'Omschrijving foto'),
                        'highlight' => tsg_f('checkbox', 'Uitlichten als keerpunt'),
                    ], [
                        ['date' => 'Jaren tachtig', 'title' => 'Een oorkonde op het stadhuis', 'text' => 'Wie als Tilburgse sporter een bijzondere prestatie leverde, werd ontvangen in de burgerhal van het stadhuis. Daar overhandigde de sportwethouder de kampioenen een oorkonde.', 'photo' => '', 'photo_alt' => '', 'highlight' => ''],
                        ['date' => '1992', 'title' => 'De Tilburgse Sportprijzen ontstaan', 'text' => 'Op initiatief van Herman Westendorp, directeur van Pellikaan Sportcentrum aan de Rückertbaan, en Harry Nefs, hoofd sportbeleid bij de gemeente Tilburg, kwamen er Tilburgse Sportprijzen. Sinds 1992 worden die tijdens een feestelijk programma uitgereikt.', 'photo' => '', 'photo_alt' => '', 'highlight' => '1'],
                        ['date' => 'Vandaag', 'title' => 'Een podium voor Tilburg', 'text' => 'De huldiging heeft door de jaren heen op verschillende plekken in Tilburg plaatsgevonden. Inmiddels brengt het Sportgala elk jaar sporters, trainers, vrijwilligers en supporters samen. Ook jong talent krijgt een eigen podium met de Jeugdsport Stimuleringsprijs.', 'photo' => 'assets/images/230126-Tilburgs-Sportgala-2025-194.jpg', 'photo_alt' => 'Liveband tijdens het Tilburgs Sportgala.', 'highlight' => ''],
                    ], ['title_field' => 'title']),
                ],
            ],
        ],
    ];

    /* ------------------------------------------------------------------ */
    $schemas['page-stemmen.php'] = [
        'description' => 'De titel en de tekst bovenaan bewerk je in de editor hierboven. De stemdatums staan onder Sportgala → Planning & tickets.',
        'sections' => [
            [
                'title' => 'Hoe werkt stemmen?',
                'fields' => [
                    'how_title' => tsg_f('text', 'Kop', 'Hoe werkt stemmen?'),
                    'open_text' => tsg_f('textarea', 'Tekst tijdens de stemperiode', 'Breng je stem uit via het stemformulier. Je kunt één keer stemmen per e-mailadres.', ['rows' => 2]),
                    'open_button' => tsg_f('text', 'Knoptekst stemformulier', 'Ga naar het stemformulier'),
                    'upcoming_text' => tsg_f('textarea', 'Tekst vóór de stemperiode', 'De publieksstemming loopt van {start} tot en met {eind}. Tijdens de stemperiode vind je hier het stemformulier.', ['rows' => 2, 'help' => '{start} en {eind} worden vervangen door de datums.']),
                    'closed_text' => tsg_f('textarea', 'Tekst na de stemperiode', 'De publieksstemming is gesloten.', ['rows' => 2]),
                    'unavailable_text' => tsg_f('textarea', 'Tekst als er (nog) geen stemformulier is', 'Het stemformulier is nog niet beschikbaar. Kijk later nog eens op deze pagina.', ['rows' => 2]),
                    'shortlist_title' => tsg_f('text', 'Kop boven de genomineerden', 'Genomineerden'),
                ],
            ],
        ],
    ];

    /* ------------------------------------------------------------------ */
    $schemas['page-ondersteun-en-win.php'] = [
        'description' => 'De titel en de tekst bovenaan bewerk je in de editor hierboven.',
        'sections' => [
            [
                'title' => 'Speel je al mee?',
                'fields' => [
                    'existing_title' => tsg_f('text', 'Kop', 'Speel je al mee?'),
                    'existing_intro' => tsg_f('textarea', 'Intro', 'Je kunt het Tilburgs Sportgala ook steunen met je bestaande lot. Dat regel je telefonisch bij de VriendenLoterij.', ['rows' => 2]),
                    'existing_steps' => tsg_f('html', 'Stappen', '<ol><li>Bel de Ledenservice op <a href="tel:+31880201020">088 – 020 1020</a> en kies <strong>optie 5</strong>.</li><li>Vraag de medewerker om het goede doel van je lot te wijzigen naar <strong>Stichting Tilburgs Sportgala</strong> en geef de clubcode door.</li></ol>'),
                    'existing_after' => tsg_f('textarea', 'Tekst eronder', 'Vanaf de eerstvolgende incasso steun je met je lot het Sportgala.', ['rows' => 2]),
                    'clubcode' => tsg_f('text', 'Clubcode (alleen cijfers)', '21802'),
                    'clubcode_label' => tsg_f('text', 'Label boven de clubcode', 'Clubcode VriendenLoterij'),
                    'clubcode_name' => tsg_f('text', 'Naam onder de clubcode', 'Stichting Tilburgs Sportgala'),
                ],
            ],
        ],
    ];

    /* ------------------------------------------------------------------ */
    $schemas['page-partners-sponsoring.php'] = [
        'description' => 'De titel en de tekst bovenaan bewerk je in de editor hierboven. De partnerlogo’s staan onder Sportgala → Algemeen.',
        'sections' => [
            [
                'title' => 'Partners en verhaal',
                'fields' => [
                    'partners_title' => tsg_f('text', 'Kop partners', 'Onze partners'),
                    'story_photo' => tsg_f('image', 'Foto', 'uploads/2026/11/230126-Tilburgs-Sportgala-2025-151.jpg'),
                    'story_title' => tsg_f('text', 'Kop', 'Help het gala gratis te houden'),
                    'story_text' => tsg_f('html', 'Tekst', '<p>Als een Tilburgse sporter een prijs krijgt, wil je dat de trainer, de ploeggenoten en de familie erbij kunnen zijn. Daarom is de toegang tot het Tilburgs Sportgala gratis. Als sponsor help je dat mogelijk te maken.</p>'),
                    'story_link' => tsg_f('text', 'Linktekst', 'Vergelijk de sponsorpakketten'),
                ],
            ],
            [
                'title' => 'Sponsorpakketten',
                'fields' => [
                    'packages_title' => tsg_f('text', 'Kop', 'Sponsormogelijkheden'),
                    'packages_intro' => tsg_f('textarea', 'Intro', 'Met elk pakket krijgt je organisatie een plek op de sponsorwand, op de website, op Instagram, Facebook en LinkedIn en in de filmimpressie van het gala. De duur en omvang van de vermeldingen en de plek en grootte van het logo op de sponsorwand verschillen per pakket.', ['rows' => 4]),
                    'amount_brons' => tsg_f('text', 'Bedrag Brons', 'Tot € 1.000'),
                    'amount_zilver' => tsg_f('text', 'Bedrag Zilver', '€ 2.500'),
                    'amount_goud' => tsg_f('text', 'Bedrag Goud', '€ 5.000'),
                    'table_rows' => tsg_r('Vergelijkingstabel', 'Regel', [
                        'label' => tsg_f('text', 'Onderdeel'),
                        'brons' => tsg_f('text', 'Brons'),
                        'zilver' => tsg_f('text', 'Zilver'),
                        'goud' => tsg_f('text', 'Goud'),
                    ], [
                        ['label' => 'Minimale looptijd', 'brons' => '1 jaar', 'zilver' => '3 jaar', 'goud' => '3 jaar'],
                        ['label' => 'VIP-ontvangst Sportgala', 'brons' => '2 personen', 'zilver' => '4 personen', 'goud' => '4 personen'],
                        ['label' => 'Eigen reclamemateriaal plaatsen', 'brons' => 'Nee', 'zilver' => 'In overleg', 'goud' => 'In overleg'],
                        ['label' => 'Bedrijfsnaam gekoppeld aan een sportprijs', 'brons' => 'Nee', 'zilver' => 'Ja', 'goud' => 'Ja'],
                        ['label' => 'VIP-activiteit bij Willem II', 'brons' => 'Nee', 'zilver' => 'Nee', 'goud' => '4 personen'],
                    ]),
                    'packages_note' => tsg_f('textarea', 'Toelichting onder de tabel', 'De VIP-ontvangst bij het Sportgala is inclusief voorontvangst en vijf consumpties per persoon voor de afterparty. Bij eigen reclamemateriaal hangen de grootte en locatie af van het pakket.', ['rows' => 3]),
                    'packages_button' => tsg_f('text', 'Knoptekst', 'Mail over de sponsorpakketten'),
                    'packages_button_url' => tsg_f('url', 'Link knop', 'mailto:info@tilburgssportgala.nl?subject=Sponsorpakketten%20Tilburgs%20Sportgala'),
                ],
            ],
        ],
    ];

    /* ------------------------------------------------------------------ */
    $schemas['page-terugblik.php'] = [
        'description' => 'Teksten van de terugblik op 2025. De foto’s komen uit de galerijen “gala-fotos” en “gala-winnaars” in de editor hierboven; nieuwe edities voeg je toe onder Edities.',
        'sections' => [
            [
                'title' => 'Hero',
                'fields' => [
                    'hero_title' => tsg_f('textarea', 'Titel (Enter = nieuwe regel)', "Terugblik op het\nTilburgs Sportgala", ['rows' => 2]),
                    'hero_intro' => tsg_f('textarea', 'Intro', 'Van de eerste beelden tot het laatste applaus. Kijk terug op het Tilburgs Sportgala en ontdek wie er in de prijzen vielen.', ['rows' => 2]),
                    'hero_btn_movie' => tsg_f('text', 'Knop aftermovie', 'Bekijk de aftermovie'),
                    'hero_btn_winners' => tsg_f('text', 'Knop winnaars', 'Ontmoet de winnaars'),
                    'hero_scroll' => tsg_f('text', 'Scrolltekst', 'Beleef de avond opnieuw'),
                ],
            ],
            [
                'title' => 'Aftermovie',
                'fields' => [
                    'movie_title' => tsg_f('text', 'Kop', 'After movie'),
                    'movie_text' => tsg_f('text', 'Tekst', 'De avond in een paar minuten: het podium, het publiek en de feestvreugde.'),
                    'movie_url' => tsg_f('url', 'Link naar de aftermovie (YouTube/Vimeo)', '', ['help' => 'Leeg = de eerste video uit de editor hierboven.']),
                ],
            ],
            [
                'title' => 'Winnaars 2025',
                'fields' => [
                    'winners_title' => tsg_f('textarea', 'Kop (Enter = nieuwe regel)', "Het applaus\nklinkt nog na", ['rows' => 2]),
                    'winners_intro' => tsg_f('textarea', 'Intro', 'Acht prijzen, één avond. Dit zijn de winnaars van de Tilburgse Sportprijzen 2025.', ['rows' => 2]),
                    'results_title' => tsg_f('text', 'Kop scorebord', 'Uitslag 2025'),
                    'feature_board_label' => tsg_f('text', 'Uitgelichte prijs: naam op het scorebord', 'Leeuwenmoed Trofee'),
                    'feature_label' => tsg_f('text', 'Uitgelichte prijs: bovenkop', 'De Leeuwenmoedprijs, in samenwerking met Willem II'),
                    'feature_name' => tsg_f('text', 'Uitgelichte prijs: winnaar', 'Samantha van Lokven'),
                    'feature_text' => tsg_f('textarea', 'Uitgelichte prijs: tekst', 'De eerste winnaar van de nieuwe prijs voor een sporter met leeuwenmoed.', ['rows' => 2]),
                    'feature_link' => tsg_f('text', 'Uitgelichte prijs: linktekst', 'Lees het hele verhaal'),
                    'winners' => tsg_r('Winnaars', 'Winnaar', [
                        'category' => tsg_f('text', 'Prijs (op de kaart)'),
                        'board' => tsg_f('text', 'Prijs (kort, op het scorebord)'),
                        'name' => tsg_f('text', 'Winnaar'),
                    ], [
                        ['category' => 'Sportvrouw van Tilburg 2025', 'board' => 'Sportvrouw', 'name' => 'Hetty van de Wouw'],
                        ['category' => 'Sportman van Tilburg 2025', 'board' => 'Sportman', 'name' => 'Agy Sardari'],
                        ['category' => 'Sportploeg van Tilburg 2025', 'board' => 'Sportploeg', 'name' => 'Sylcdance So Crazy'],
                        ['category' => 'Sporter met beperking', 'board' => 'Sporter met beperking', 'name' => 'Juliette Janssen'],
                        ['category' => 'Jeugd individueel', 'board' => 'Jeugd individueel', 'name' => 'Yessenia Thielen'],
                        ['category' => 'Sportvrijwilliger', 'board' => 'Sportvrijwilliger', 'name' => 'Yorick van Krieken'],
                        ['category' => 'Vereniging van het jaar 2025', 'board' => 'Vereniging', 'name' => 'TPC de Rauwbraken'],
                    ], ['title_field' => 'name', 'help' => 'De foto’s komen in dezelfde volgorde uit de galerij “gala-winnaars” (de eerste foto is voor de uitgelichte prijs).']),
                ],
            ],
            [
                'title' => 'Verhaal uitgelichte prijs',
                'fields' => [
                    'story_title' => tsg_f('text', 'Kop', 'Leeuwenmoed prijs'),
                    'story_dek' => tsg_f('text', 'Onderkop', 'Eerste Leeuwenmoed Trofee uitgereikt tijdens Tilburgs Sportgala'),
                    'story_body' => tsg_f('html', 'Tekst', '<p>Willem II en het Tilburgs Sportgala zijn sinds dit jaar op bijzondere wijze met elkaar verbonden. Tijdens het Sportgala op 23 januari 2026 werd voor het eerst de Leeuwenmoed Trofee uitgereikt. Dit is een onderscheiding waarin lef, doorzettingsvermogen en maatschappelijke betekenis centraal staan. Een initiatief van Willem II en haar Leeuwenmoed Partnergroep, in lijn met de missie: ‘Een trotse club in een trotse stad’.</p>'
                        . '<p>De basis voor deze samenwerking werd gelegd tijdens het Tilburgs Sportgala van 2024. Willem II werd daar uitgeroepen tot Sportteam van het Jaar en sprak direct de wens uit om structureel iets terug te doen voor de Tilburgse (amateur)sport. Zo ontstond het idee voor een extra categorie die niet alleen sportieve prestaties beloont, maar ook karakter, mentaliteit en maatschappelijke impact.</p>'
                        . '<h3>Waardering</h3><p>De winnaar ontving ‘het mooiste shirt van het land’ met daarop de naam en het jaartal. Daarnaast stelde Willem II voor alle genomineerden een luxe geschenk beschikbaar. Alle winnaars worden gehuldigd tijdens Willem II – FC Den Bosch op zondag 8 maart en uitgenodigd voor een VIP-arrangement op de hoofdtribune van het Koning Willem II stadion. Dit wordt mede mogelijk gemaakt door de Leeuwenmoed Partnergroep.</p>'
                        . '<h3>Eerste winnaar: Samantha van Lokven</h3><p>Wethouder Sport Maarten van Asten reikte de prijs uit, nadat technisch directeur Freek Heerkens de trofee introduceerde in een videoboodschap. Samantha behoort al jaren tot de absolute top in de kata-karate. Ze is tienvoudig Nederlands kampioen en won recent binnen één week drie keer goud: twee keer op het EK en één keer op het WK.</p>'
                        . '<h3>Verbinding</h3><p>Naast haar prestaties zet Samantha zich actief in voor haar sport. Ze geeft trainingen, begeleidt jong talent en is actief binnen Team Tilburg. Zo belichaamt zij sportieve excellentie gecombineerd met maatschappelijke betrokkenheid.</p>'
                        . '<h3>Op z’n Tilburgs</h3><p>Met de Leeuwenmoed Trofee blijft Willem II betrokken bij wat sport in Tilburg kan betekenen, niet alleen in het Koning Willem II stadion, maar ook daarbuiten. Gewoon, op z’n Tilburgs.</p>'),
                ],
            ],
            [
                'title' => 'Filmpjes van genomineerden',
                'fields' => [
                    'clips_title' => tsg_f('text', 'Kop', 'Filmpjes van genomineerden'),
                    'clips_intro' => tsg_f('text', 'Intro', 'Per categorie een korte film over de genomineerden van 2025.'),
                    'clips' => tsg_r('Filmpjes', 'Filmpje', [
                        'label' => tsg_f('text', 'Categorie'),
                        'video' => tsg_f('text', 'YouTube-link of video-ID'),
                    ], [
                        ['label' => 'Sportman 2025', 'video' => '_w5FOFL4v74'],
                        ['label' => 'Sportvrouw 2025', 'video' => 'rz2vZC8CXWc'],
                        ['label' => 'Sportploeg 2025', 'video' => 'x7NJnD1buSU'],
                        ['label' => 'Jeugdsport Stimuleringsprijs 2025', 'video' => 'Or-fyUz0fPI'],
                        ['label' => 'Sportvrijwilliger 2025', 'video' => 'iqzHKWns5G4'],
                        ['label' => 'Sporter met beperking 2025', 'video' => 'WctiugA9k9s'],
                    ]),
                ],
            ],
            [
                'title' => 'Foto’s en media',
                'fields' => [
                    'photos_title' => tsg_f('text', 'Kop foto’s', 'Foto’s van de avond'),
                    'photos_intro' => tsg_f('text', 'Intro foto’s', 'Klik op een foto en blader verder met de pijltjestoetsen of de knoppen.'),
                    'photos_more' => tsg_f('text', 'Knop meer foto’s', 'Toon alle foto’s'),
                    'press_title' => tsg_f('text', 'Kop media', 'In de media'),
                    'press_intro' => tsg_f('text', 'Intro media', 'Zo berichtten lokale media over het Sportgala.'),
                    'press' => tsg_r('Artikelen', 'Artikel', [
                        'brand' => tsg_f('text', 'Medium'),
                        'date' => tsg_f('date', 'Datum'),
                        'title' => tsg_f('text', 'Titel'),
                        'text' => tsg_f('textarea', 'Samenvatting', '', ['rows' => 2]),
                        'url' => tsg_f('url', 'Link naar het artikel'),
                        'button' => tsg_f('text', 'Knoptekst', 'Lees het artikel'),
                    ], [
                        ['brand' => 'Algemeen Dagblad', 'date' => '2026-01-23', 'title' => 'Hetty van de Wouw opnieuw Sportvrouw van het Jaar', 'text' => 'Het AD blikt terug op de prijsuitreiking en zet ook de andere winnaars van het Tilburgs Sportgala op een rij.', 'url' => 'https://www.ad.nl/tilburg/hetty-van-de-wouw-volgt-zichzelf-op-als-sportvrouw-van-het-jaar-van-tilburg-dit-zijn-de-andere-winnaars-tijdens-het-sportgala~a9a2970c/', 'button' => 'Lees het artikel bij het AD'],
                    ], ['title_field' => 'title']),
                ],
            ],
            [
                'title' => 'Volgende editie',
                'fields' => [
                    'next_title' => tsg_f('text', 'Kop', 'De volgende editie komt eraan'),
                    'next_text' => tsg_f('textarea', 'Tekst', 'Het Sportgala 2027 vindt plaats op vrijdag 29 januari 2027. Ken je een sporter, team, vrijwilliger of vereniging die een podium verdient?', ['rows' => 3]),
                    'next_button' => tsg_f('text', 'Knoptekst', 'Meld een prestatie aan'),
                    'next_url' => tsg_f('url', 'Link', '/aanmelden-prestaties/#categorieen'),
                ],
            ],
        ],
    ];

    return $schemas;
}
