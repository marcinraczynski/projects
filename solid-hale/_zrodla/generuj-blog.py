# -*- coding: utf-8 -*-
"""Generator bloga Solid Hale (podgląd).

Buduje blog.html (lista wpisów) i blog-<slug>.html (pojedynczy wpis) z tej samej powłoki
co reszta podstron (nagłówek, kontakt i stopka z realizacje.html).

Uruchom z folderu solid-hale:  python3 _zrodla/generuj-blog.py
Treść wpisów jest w liście WPISY poniżej. Wpisy są przykładowe, do zatwierdzenia przez klienta
(bez oznaczenia na stronie, na prośbę Marcina). W WordPressie lista = archiwum wpisów, wpis = single.php.

Wpis pod SEO i wyszukiwarki AI: seo_title i seo_desc (meta), odp (krótka odpowiedź na początku, 2 do 4 zdań),
nagłówki h2 jako pytania klientów, faq (pytanie, odpowiedź) na końcu. Generator dodaje dane strukturalne
schema.org (Article, FAQPage, BreadcrumbList). Adresy w danych strukturalnych zakładają domenę BASE poniżej,
w WordPressie do podmiany na docelowe adresy wpisów.

Bloki treści: ('h2', tekst), ('p', tekst), ('ul', [punkty]), ('cta', (nagłówek, tekst, adres, przycisk)),
('info', tekst). W tekście można używać <a>, <strong>, <em>. Twarde spacje dodawane są automatycznie.
"""
import re, os, json

BASE = 'https://solidhale.pl/'

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
os.chdir(ROOT)

ARR = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>'

# ---------- treść wpisów ----------
WPISY = [
    dict(
        slug='od-czego-zalezy-koszt-hali-stalowej', kat='Koszty', img='budowa-konstrukcja.jpg',
        alt='Stalowa konstrukcja hali w trakcie montażu',
        tytul='Od czego zależy koszt hali stalowej',
        seo_title='Koszt hali stalowej: od czego zależy cena i jak ją oszacować',
        seo_desc='Co wpływa na cenę hali stalowej: wymiary, obudowa, strefa śniegowa, bramy i prace na działce. Szacunek netto sprawdzisz w konfiguratorze.',
        lead='Dwie hale o tej samej powierzchni mogą kosztować zupełnie inaczej. Co decyduje o cenie i jak szybko sprawdzić szacunek dla własnej hali.',
        odp='Koszt hali stalowej zależy od pięciu rzeczy: wymiarów (rozpiętość, wysokość i długość), obudowy (hala ciepła z płyty warstwowej albo zimna z blachy trapezowej), lokalizacji (strefa śniegowa i wiatrowa), wyposażenia (bramy, okna, świetliki, doki) oraz prac na działce (fundamenty, posadzka, przyłącza). Sama cena za metr kwadratowy nie wystarczy do wyceny. Szacunek netto dla swoich parametrów sprawdzisz w konfiguratorze.',
        odp_cta=('konfigurator.html#standard', 'Sprawdź szacunek'),
        tresc=[
            ('h2', 'Czy cena za metr kwadratowy wystarczy do wyceny hali?'),
            ('p', 'Nie. Cena za metr kwadratowy to tylko przybliżenie, bo na koszt hali składa się konstrukcja, obudowa, wyposażenie i warunki na działce. Każdy z tych elementów można dobrać do potrzeb, dlatego dwie hale o tej samej powierzchni mogą mieć zupełnie inną cenę.'),
            ('h2', 'Jak wymiary hali wpływają na koszt?'),
            ('p', 'Liczy się kształt hali, a nie tylko jej powierzchnia. Trzy wymiary mają największy wpływ na ilość stali i obudowy:'),
            ('ul', ['<strong>rozpiętość</strong>, czyli szerokość hali bez słupów w środku. Im większa, tym mocniejsze ramy konstrukcji,',
                    '<strong>wysokość w okapie</strong>. Wyższa hala to dłuższe słupy i więcej ścian do obudowania,',
                    '<strong>długość</strong>, czyli liczba ram ustawionych jedna za drugą.']),
            ('p', 'Przed wyceną warto ustalić, czego hala naprawdę potrzebuje: czy wjedzie do niej ciężarówka, czy będzie suwnica, jak wysokie będą regały.'),
            ('cta', ('Sprawdź szacunek dla swoich wymiarów', 'Ustaw wymiary i obudowę. Widełki ceny netto zobaczysz od razu, bez podawania danych.', 'konfigurator.html#standard', 'Uruchom konfigurator')),
            ('h2', 'Jak obudowa wpływa na cenę hali?'),
            ('p', 'Obudowa ścian i dachu to jedna z największych pozycji w kosztorysie. Hala zimna z blachy trapezowej jest tańsza od hali ciepłej z płyty warstwowej, ale nie do każdego zastosowania się nadaje. Różnice opisujemy we wpisie <a href="blog-hala-ciepla-czy-zimna.html">Hala ciepła czy zimna: jak wybrać obudowę</a>.'),
            ('h2', 'Dlaczego lokalizacja zmienia cenę hali?'),
            ('p', 'Konstrukcję hali liczy się na obciążenie śniegiem i wiatrem, a te zależą od miejsca budowy. Polska jest podzielona na strefy śniegowe i wiatrowe. Ta sama hala w strefie z małymi opadami i w górach będzie miała inną konstrukcję, a więc inną cenę. Na koszt wpływa też odległość budowy, bo elementy trzeba przywieźć i zmontować dźwigiem.'),
            ('h2', 'Jakie wyposażenie najbardziej podnosi koszt hali?'),
            ('p', 'Najwięcej zmieniają liczba i wielkość bram, okna, świetliki dachowe, drzwi, doki przeładunkowe i część biurowa. Dobrze jest od początku wiedzieć, ile bram potrzeba i gdzie mają się znaleźć.'),
            ('h2', 'Co zwykle jest poza ceną hali?'),
            ('p', 'Fundamenty zależą od gruntu i obciążeń, a posadzka od tego, co będzie po niej jeździć. Do tego dochodzą przyłącza, utwardzenie placu i dojazd dla transportu. Te prace różnią się dla każdej działki, dlatego w wycenie zawsze warto sprawdzić, co jest w cenie, a co poza nią. Konfigurator pokazuje to w osobnej liście.'),
            ('h2', 'Jak szybko oszacować koszt hali stalowej?'),
            ('p', 'Najszybciej w konfiguratorze: wybierz przeznaczenie, wymiary, obudowę i wyposażenie, a zobaczysz widełki netto i listę „w cenie” oraz „poza ceną”. To szacunek, a nie oferta. Dokładną kwotę podajemy po rozmowie o działce i szczegółach.'),
        ],
        faq=[
            ('Czy konfigurator podaje ostateczną cenę hali?', 'Nie. Konfigurator pokazuje szacunkowe widełki netto dla wybranych parametrów. Ostateczna cena zależy od działki, projektu i szczegółów wyposażenia.'),
            ('Czy trzeba podać dane kontaktowe, żeby zobaczyć szacunek?', 'Nie. Widełki ceny widać od razu. Dane kontaktowe podaje się na końcu, tylko jeśli chcesz otrzymać ofertę.'),
            ('Czy Solid Hale wycenia małe hale?', 'Tak, ale hale poniżej 200 m² wyceniamy indywidualnie, bez automatycznego szacunku w konfiguratorze.'),
            ('Czy fundamenty są w cenie hali?', 'To zależy od zakresu oferty. Wycena w konfiguratorze pokazuje osobno, co jest w cenie, a co poza ceną. Fundamenty dobiera się do gruntu i obciążeń, dlatego ustala się je indywidualnie.'),
        ],
        cta=('Ile może kosztować Twoja hala?', 'Ustaw wymiary i obudowę w konfiguratorze. Szacunek zobaczysz od razu.', 'konfigurator.html#standard', 'Skonfiguruj halę'),
    ),
    dict(
        slug='pozwolenie-na-budowe-hali', kat='Formalności', img='budowa-fundament.jpg',
        alt='Prace fundamentowe pod halę stalową',
        tytul='Pozwolenie na budowę hali: od czego zacząć',
        seo_title='Pozwolenie na budowę hali stalowej: kroki od działki do budowy',
        seo_desc='Jak uzyskać pozwolenie na budowę hali: MPZP lub warunki zabudowy, mapa, badania gruntu, projekt budowlany, pozwolenie lub zgłoszenie. Kolejność kroków.',
        lead='Formalności trwają często dłużej niż sama budowa. Kolejność kroków od sprawdzenia działki do rozpoczęcia prac, w skrócie.',
        odp='Budowę hali zaczyna się od sprawdzenia, co wolno postawić na działce: w miejscowym planie zagospodarowania przestrzennego (MPZP) albo, gdy planu nie ma, w decyzji o warunkach zabudowy (WZ). Potem potrzebne są mapa do celów projektowych, badania gruntu i projekt budowlany. Na końcu składa się wniosek o pozwolenie na budowę, a w niektórych przypadkach wystarczy zgłoszenie. Urząd ma na wydanie pozwolenia ustawowo 65 dni.',
        odp_cta=('konfigurator.html#pod-klucz', 'Zaprojektuj i wybuduj'),
        tresc=[
            ('h2', 'Jak sprawdzić, czy na działce można postawić halę?'),
            ('p', 'Pierwszy krok to miejscowy plan zagospodarowania przestrzennego (MPZP), dostępny w urzędzie gminy lub w internetowym serwisie gminy. Plan określa przeznaczenie terenu, linie zabudowy, dopuszczalną wysokość budynku i powierzchnię zabudowy. Jeśli dla działki nie ma planu, trzeba wystąpić o decyzję o warunkach zabudowy (WZ). Na tę decyzję czeka się zwykle dłużej, więc warto złożyć wniosek jak najwcześniej.'),
            ('h2', 'Jakie dokumenty są potrzebne do projektu hali?'),
            ('ul', ['<strong>mapa do celów projektowych</strong>, którą przygotowuje geodeta,',
                    '<strong>badania geotechniczne gruntu</strong>, od których zależy rodzaj fundamentów, a więc także koszt,',
                    '<strong>warunki przyłączenia</strong> do sieci (prąd, woda, kanalizacja), jeśli hala ma być do nich podłączona.']),
            ('h2', 'Kto przygotowuje projekt budowlany hali?'),
            ('p', 'Projekt przygotowuje architekt i konstruktor z uprawnieniami. Do urzędu składa się projekt zagospodarowania działki oraz projekt architektoniczno-budowlany. Projekt techniczny, czyli szczegóły konstrukcji i instalacji, musi być gotowy przed rozpoczęciem robót.'),
            ('cta', ('Projekt i budowa u jednego wykonawcy', 'Wybierz w konfiguratorze ścieżkę „Zaprojektuj i wybuduj”. Opiszesz potrzeby i zobaczysz szacunek, a resztę ustalimy w rozmowie.', 'konfigurator.html#pod-klucz', 'Zaprojektuj i wybuduj')),
            ('h2', 'Czy hala wymaga pozwolenia na budowę, czy wystarczy zgłoszenie?'),
            ('p', 'Większość hal wymaga pozwolenia na budowę. Niektóre budynki, na przykład część budynków gospodarczych w rolnictwie, mogą wymagać tylko zgłoszenia. Decydują o tym przepisy prawa budowlanego i parametry konkretnej hali, dlatego najlepiej potwierdzić to z projektantem albo w starostwie.'),
            ('h2', 'Ile trwa uzyskanie pozwolenia na budowę hali?'),
            ('p', 'Urząd ma na wydanie pozwolenia ustawowy termin 65 dni od złożenia wniosku. W praktyce czas zależy głównie od tego, czy wniosek jest kompletny. Do tego trzeba doliczyć czas na warunki zabudowy (jeśli nie ma planu) i przygotowanie projektu.'),
            ('h2', 'Co trzeba zrobić przed rozpoczęciem budowy hali?'),
            ('ul', ['poczekać, aż decyzja o pozwoleniu stanie się ostateczna,',
                    'ustanowić kierownika budowy,',
                    'założyć dziennik budowy (dziś najczęściej elektroniczny),',
                    'zawiadomić nadzór budowlany o planowanym rozpoczęciu robót.']),
            ('p', 'Po zakończeniu budowy, w zależności od rodzaju obiektu, składa się zawiadomienie o zakończeniu budowy albo wniosek o pozwolenie na użytkowanie.'),
            ('info', 'Wpis ma charakter ogólny i nie zastępuje porady projektanta. Przepisy i wymagane dokumenty zależą od działki i rodzaju hali.'),
        ],
        faq=[
            ('Co to jest MPZP?', 'Miejscowy plan zagospodarowania przestrzennego to uchwała gminy, która określa, co i jak można budować na danym terenie: przeznaczenie, wysokość budynków, linie zabudowy i powierzchnię zabudowy.'),
            ('Co to są warunki zabudowy (WZ)?', 'Decyzja o warunkach zabudowy określa zasady budowy na działce, dla której nie ma miejscowego planu. Wydaje ją wójt, burmistrz lub prezydent miasta na wniosek inwestora.'),
            ('Ile czasu urząd ma na wydanie pozwolenia na budowę?', 'Ustawowy termin to 65 dni od złożenia wniosku. Braki w dokumentach wydłużają ten czas.'),
            ('Czy hala rolnicza zawsze wymaga pozwolenia na budowę?', 'Nie zawsze. Część budynków gospodarczych w rolnictwie może wymagać tylko zgłoszenia. Zależy to od parametrów obiektu i przepisów, dlatego warto to potwierdzić z projektantem lub w starostwie.'),
        ],
        cta=('Masz działkę i pomysł na halę?', 'Opisz potrzeby w konfiguratorze. Szacunek zobaczysz od razu, a w sprawie formalności oddzwonimy.', 'konfigurator.html#pod-klucz', 'Skonfiguruj halę'),
    ),
    dict(
        slug='hala-ciepla-czy-zimna', kat='Technologia', img='budowa-obudowa.jpg',
        alt='Montaż obudowy ścian hali stalowej z płyty warstwowej',
        tytul='Hala ciepła czy zimna: jak wybrać obudowę',
        seo_title='Hala ciepła czy zimna? Płyta warstwowa a blacha trapezowa',
        seo_desc='Czym różni się hala ciepła od zimnej, kiedy wystarczy blacha trapezowa, a kiedy potrzebna jest płyta warstwowa (wełna, PIR, styropian).',
        lead='Wybór obudowy wpływa na koszt, komfort pracy i to, co można w hali przechowywać. Kiedy wystarczy blacha trapezowa, a kiedy potrzebna jest płyta warstwowa.',
        odp='Hala zimna ma ściany i dach z blachy trapezowej bez izolacji i sprawdza się jako magazyn, wiata albo budynek gospodarczy bez ogrzewania. Hala ciepła ma obudowę z płyty warstwowej z rdzeniem izolacyjnym (wełna mineralna, PIR albo styropian) i jest potrzebna tam, gdzie hala jest ogrzewana lub pracują w niej ludzie. Hala zimna jest tańsza, hala ciepła pozwala utrzymać stałą temperaturę.',
        odp_cta=('konfigurator.html#standard', 'Porównaj w konfiguratorze'),
        tresc=[
            ('h2', 'Czym jest hala zimna i do czego się nadaje?'),
            ('p', 'Hala zimna to hala obudowana blachą trapezową, bez izolacji. To rozwiązanie tańsze i szybsze w montażu. Sprawdza się tam, gdzie temperatura w środku nie ma znaczenia:'),
            ('ul', ['magazyny materiałów odpornych na mróz,',
                    'przechowywanie maszyn i sprzętu,',
                    'magazyny płodów rolnych i budynki gospodarcze,',
                    'wiaty i zadaszenia.']),
            ('p', 'W hali zimnej na wewnętrznej stronie blachy może skraplać się para wodna. Dlatego na dach często stosuje się blachę z warstwą przeciwkondensacyjną.'),
            ('h2', 'Czym jest hala ciepła?'),
            ('p', 'Hala ciepła to hala obudowana płytą warstwową, czyli dwiema blachami z rdzeniem izolacyjnym w środku. Grubość płyty dobiera się do tego, jak ciepło ma być w środku, i do wymagań przepisów dla budynków ogrzewanych. Halę ciepłą wybiera się do produkcji, warsztatów, biur i magazynów towaru wrażliwego na temperaturę.'),
            ('cta', ('Porównaj obie obudowy w konfiguratorze', 'Przełącz obudowę i zobacz, jak zmienia się szacunek dla Twoich wymiarów.', 'konfigurator.html#standard', 'Uruchom konfigurator')),
            ('h2', 'Wełna, PIR czy styropian: jaki rdzeń płyty warstwowej wybrać?'),
            ('ul', ['<strong>wełna mineralna</strong> jest niepalna, dobra tam, gdzie liczą się wymagania przeciwpożarowe,',
                    '<strong>pianka PIR</strong> lepiej izoluje przy mniejszej grubości płyty,',
                    '<strong>styropian (EPS)</strong> jest lżejszy i tańszy, ale ma ograniczenia przeciwpożarowe.']),
            ('h2', 'Czy można połączyć część ciepłą i zimną w jednej hali?'),
            ('p', 'Tak. Często część biurową, socjalną albo warsztat obudowuje się płytą warstwową, a magazyn blachą trapezową. Taki podział warto ustalić na etapie projektu, bo wpływa na układ ścian i konstrukcję.'),
            ('h2', 'Jaka obudowa do chłodni i mroźni?'),
            ('p', 'Do przechowywania w niskiej temperaturze stosuje się płyty o większej grubości i specjalne rozwiązania szczelności. Więcej na stronie <a href="chlodnie-i-mroznie.html">Chłodnie i mroźnie</a>.'),
            ('h2', 'Hala ciepła czy zimna: jak zdecydować?'),
            ('ul', ['ogrzewanie albo stała praca ludzi w hali: hala ciepła,',
                    'magazyn bez ogrzewania, sprzęt, płody rolne: hala zimna,',
                    'różne potrzeby w jednym budynku: podział na część ciepłą i zimną.']),
            ('p', 'Przykłady hal znajdziesz w <a href="realizacje.html">realizacjach</a>.'),
        ],
        faq=[
            ('Co to jest płyta warstwowa?', 'Płyta warstwowa to element obudowy złożony z dwóch blach stalowych i rdzenia izolacyjnego między nimi, najczęściej z wełny mineralnej, pianki PIR albo styropianu.'),
            ('Czy halę zimną można później ocieplić?', 'Jest to możliwe, ale wymaga dodatkowych prac i często zmian w konstrukcji, dlatego decyzję o obudowie warto podjąć na etapie projektu.'),
            ('Czy w hali zimnej skrapla się woda?', 'Może, szczególnie pod dachem. Ogranicza to blacha z warstwą przeciwkondensacyjną i dobra wentylacja.'),
            ('Która hala jest tańsza, ciepła czy zimna?', 'Hala zimna z blachy trapezowej jest tańsza. Różnicę dla swoich wymiarów sprawdzisz w konfiguratorze, przełączając rodzaj obudowy.'),
        ],
        cta=('Nie wiesz, którą obudowę wybrać?', 'Zacznij od przeznaczenia hali. Konfigurator podpowie typowe parametry i pokaże szacunek.', 'konfigurator.html#nie-wiem', 'Skonfiguruj halę'),
    ),
]

# ---------- pomocnicze ----------
KROTKIE = 'aiouwzAIOUWZ'
PRZYIMKI = ['do', 'na', 'od', 'po', 'za', 'ze', 'we', 'ku', 'od', 'oraz', 'Do', 'Na', 'Od', 'Po', 'Za', 'Ze', 'We']


def nb_txt(t):
    """Twarde spacje po jednoliterowych słowach i krótkich przyimkach, liczba z jednostką."""
    p = None
    while p != t:
        p = t
        t = re.sub(r'(^|[\s(„>;])([%s]) ' % KROTKIE, r'\1\2&nbsp;', t)
        t = re.sub(r'(^|[\s(„>;])(%s) ' % '|'.join(PRZYIMKI), r'\1\2&nbsp;', t)
    t = re.sub(r'(\d) (?=[^\s\d-])', r'\1&nbsp;', t)
    return t


def nb(html):
    """Stosuje nb_txt tylko do tekstu, nie do znaczników."""
    parts = re.split(r'(<[^>]+>)', html)
    return ''.join(x if x.startswith('<') else nb_txt(x) for x in parts)


def T(txt='do uzupełnienia', box=False):
    return '<span class="tbd%s">%s</span>' % (' tbd-box' if box else '', txt)


def czas(w):
    txt = ' '.join([w['lead'], w['odp']] + [x[1] if isinstance(x[1], str) else ' '.join(x[1]) for x in w['tresc'] if x[0] != 'cta'] + [q + ' ' + a for q, a in w['faq']])
    n = len(re.sub(r'<[^>]+>', '', txt).split())
    return max(1, round(n / 200))


def label(t, color='#55595E'):
    return '<div style="font: 600 13px \'Barlow\', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: %s">%s</div>' % (color, t)


def crumbs(*items):
    a = ['<a href="index.html" style="color: #D9DBDE; text-decoration: none">Strona główna</a>']
    for href, t in items[:-1]:
        a.append('<a href="%s" style="color: #D9DBDE; text-decoration: none">%s</a>' % (href, t))
    a.append('<span style="color: #FFDA00">%s</span>' % items[-1][1])
    return '<nav aria-label="Ścieżka" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1">' + '<span aria-hidden="true">/</span>'.join(a) + '</nav>'


def cta(h, p, href, btn):
    return '''<!-- CTA KONFIGURATOR -->
<section style="background: #FFDA00; position: relative; overflow: hidden">
  <img src="img/sygnet-black.png" alt="" aria-hidden="true" style="position: absolute; right: -80px; top: -120px; width: 420px; height: auto; opacity: .025">
  <div style="max-width: 1320px; margin: 0 auto; padding: 64px 32px; display: flex; flex-wrap: wrap; gap: 24px 48px; align-items: center; justify-content: space-between; position: relative">
    <div style="flex: 1 1 520px; min-width: 0">
      <h2 style="font: 800 clamp(34px, 3.6vw, 50px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0; color: #1A1C1E">%s</h2>
      <p style="font-size: 17px; line-height: 1.6; color: #2E2A12; margin: 12px 0 0; max-width: 560px">%s</p>
    </div>
    <a class="btn-d" href="%s" style="padding: 19px 30px; font: 700 16px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center">%s %s</a>
  </div>
</section>
''' % (nb(h), nb(p), href, btn, ARR)


# ---------- powłoka ----------
src = open('realizacje.html', encoding='utf-8').read()
HEAD = src[:src.index('<!-- HERO PODSTRONY -->')]
KONTAKT = src[src.index('<!-- KONTAKT -->'):src.index('<!-- STOPKA -->')]
KONTAKT = KONTAKT.replace('<!-- KONTAKT -->\n<section ', '<!-- KONTAKT -->\n<section id="kontakt" ', 1)
STOPKA = src[src.index('<!-- STOPKA -->'):]
STOPKA = STOPKA.replace('<script src="js/realizacje.js" defer></script>\n', '').replace('<script src="js/formularz.js" defer></script>\n', '')


def page(fname, title, body, desc, ld=None):
    meta = '<title>%s | Solid Hale</title>\n<meta name="description" content="%s">' % (title, desc.replace('"', '&quot;'))
    if ld:
        meta += '\n<script type="application/ld+json">\n%s\n</script>' % json.dumps(ld, ensure_ascii=False, indent=1)
    h = re.sub(r'<title>.*?</title>', lambda m: meta, HEAD)
    h = h.replace('<a class="navl cur" href="realizacje.html" aria-current="page">', '<a class="navl" href="realizacje.html">')
    h = h.replace('<link rel="stylesheet" href="css/front.css">', '<link rel="stylesheet" href="css/front.css">\n<link rel="stylesheet" href="css/blog.css">')
    out = h + body + '\n' + KONTAKT + STOPKA
    out = out.replace('<script src="js/front.js" defer></script>\n', '<script src="js/front.js" defer></script>\n<script src="js/formularz.js" defer></script>\n')
    open(fname, 'w', encoding='utf-8').write(out)
    print('zapisano', fname)


assert '<link rel="stylesheet" href="css/front.css">' in HEAD, 'brak css/front.css w powłoce'



def meta_line(w, dark=False):
    c = '#B9BCC1' if dark else '#6B6F75'
    return '<div class="bmeta" style="color: %s"><span style="color: %s">%s</span><span>%d&nbsp;min czytania</span>%s</div>' % (
        c, '#FFDA00' if dark else '#8A7400', w['kat'], czas(w), T('data'))


def karta(w, duza=False):
    return '''<article class="bcard%s">
        <a class="bcard-img cut-s" href="blog-%s.html" tabindex="-1" aria-hidden="true"><img src="img/%s" alt="" loading="lazy"></a>
        <div class="bcard-tx">
          %s
          <h3><a href="blog-%s.html">%s</a></h3>
          <p>%s</p>
          <a class="lnk" href="blog-%s.html">Czytaj wpis</a>
        </div>
      </article>''' % (' bcard-big' if duza else '', w['slug'], w['img'], meta_line(w), w['slug'], nb(w['tytul']), nb(w['lead']), w['slug'])


# ---------- lista wpisów ----------
lst = '''<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 48px 32px 64px; display: flex; flex-wrap: wrap; gap: 32px 56px; align-items: flex-end; justify-content: space-between">
    <div style="flex: 1 1 480px; min-width: 0; max-width: 720px">
      %s
      <h1 style="font: 800 clamp(44px, 4.6vw, 68px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 22px 0 0">Blog <span style="color: #FFDA00">Solid Hale</span></h1>
      <p style="font-size: 17px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 560px">%s</p>
    </div>
    <nav class="btags" aria-label="Kategorie wpisów">%s</nav>
  </div>
</section>

<!-- WPISY -->
<section style="background: #FFFFFF; padding: 72px 0 96px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
    %s
    <div class="bgrid">
      %s
    </div>
  </div>
</section>
''' % (crumbs((None, 'Blog')), nb('Poradniki o budowie hal stalowych: koszty, formalności i technologia. Krótko i konkretnie, z odnośnikiem do konfiguratora przy każdym temacie.'),
       ''.join('<a href="blog-%s.html">%s</a>' % (w['slug'], w['kat']) for w in WPISY),
       karta(WPISY[0], True), '\n      '.join(karta(w) for w in WPISY[1:]))
lst += cta('Wolisz od&nbsp;razu policzyć?', 'Szacunkowy koszt hali zobaczysz w konfiguratorze, bez podawania danych.', 'konfigurator.html', 'Uruchom konfigurator')
page('blog.html', 'Blog o budowie hal stalowych: koszty, formalności, technologia', lst,
     'Poradniki o budowie hal stalowych: od czego zależy koszt hali, jak uzyskać pozwolenie na budowę, hala ciepła czy zimna.',
     {'@context': 'https://schema.org', '@type': 'Blog', 'name': 'Blog Solid Hale', 'url': BASE + 'blog.html', 'inLanguage': 'pl-PL',
      'blogPost': [{'@type': 'BlogPosting', 'headline': w['tytul'], 'url': BASE + 'blog-%s.html' % w['slug']} for w in WPISY]})


# ---------- pojedynczy wpis ----------
def slug_h(t):
    s = t.lower()
    for a, b in zip('ąćęłńóśźż', 'acelnoszz'):
        s = s.replace(a, b)
    return re.sub(r'[^a-z0-9]+', '-', re.sub(r'^\d+\.\s*', '', s)).strip('-')


def blok(b):
    k, x = b
    if k == 'h2':
        return '<h2 id="%s">%s</h2>' % (slug_h(x), nb(x))
    if k == 'p':
        return '<p>%s</p>' % nb(x)
    if k == 'ul':
        return '<ul>%s</ul>' % ''.join('<li>%s</li>' % nb(i) for i in x)
    if k == 'odp':
        txt, (href, btn) = x
        return '''<div class="art-odp">
          <div class="art-odp-k">Krótka odpowiedź</div>
          <p>%s</p>
          <a class="btn-y cut-s" href="%s">%s %s</a>
        </div>''' % (nb(txt), href, btn, ARR)
    if k == 'faq':
        return '<section class="art-faq" aria-labelledby="faq"><h2 id="faq">Najczęściej zadawane pytania</h2>%s</section>' % ''.join(
            '<div class="art-faq-i"><h3>%s</h3><p>%s</p></div>' % (nb(q), nb(a)) for q, a in x)
    if k == 'info':
        return '<p class="art-info">%s</p>' % nb(x)
    if k == 'cta':
        h, p, href, btn = x
        return '''<aside class="art-cta cut">
          <div><strong>%s</strong><p>%s</p></div>
          <a class="btn-y cut-s" href="%s">%s %s</a>
        </aside>''' % (nb(h), nb(p), href, btn, ARR)
    raise ValueError(k)


for i, w in enumerate(WPISY):
    h2 = [x for k, x in w['tresc'] if k == 'h2']
    toc = ''.join('<li><a href="#%s">%s</a></li>' % (slug_h(t), nb(re.sub(r'^\d+\.\s*', '', t))) for t in h2)
    toc += '<li><a href="#faq">Najczęściej zadawane pytania</a></li>'
    bloki = [('odp', (w['odp'], w['odp_cta']))] + w['tresc'] + [('faq', w['faq'])]
    url = BASE + 'blog-%s.html' % w['slug']
    czysty = lambda t: re.sub(r'<[^>]+>', '', t)
    ld = {'@context': 'https://schema.org', '@graph': [
        {'@type': 'Article', 'headline': w['tytul'], 'description': w['seo_desc'], 'inLanguage': 'pl-PL',
         'image': BASE + 'img/' + w['img'], 'mainEntityOfPage': url, 'articleSection': w['kat'],
         'author': {'@type': 'Organization', 'name': 'Solid Hale'},
         'publisher': {'@type': 'Organization', 'name': 'Solid Hale Sp. z o.o.', 'url': BASE, 'logo': {'@type': 'ImageObject', 'url': BASE + 'img/logo.png'}}},
        {'@type': 'FAQPage', 'mainEntity': [{'@type': 'Question', 'name': q, 'acceptedAnswer': {'@type': 'Answer', 'text': czysty(a)}} for q, a in w['faq']]},
        {'@type': 'BreadcrumbList', 'itemListElement': [
            {'@type': 'ListItem', 'position': 1, 'name': 'Strona główna', 'item': BASE},
            {'@type': 'ListItem', 'position': 2, 'name': 'Blog', 'item': BASE + 'blog.html'},
            {'@type': 'ListItem', 'position': 3, 'name': w['tytul'], 'item': url}]}]}
    inne = [x for x in WPISY if x is not w]
    body = '''<!-- HERO WPISU -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
  <div style="max-width: 1100px; margin: 0 auto; padding: 48px 32px 56px">
    %s
    <div style="margin-top: 26px">%s</div>
    <h1 style="font: 800 clamp(40px, 4.8vw, 72px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 16px 0 0; max-width: 900px">%s</h1>
    <p style="font-size: 19px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 720px">%s</p>
  </div>
</section>

<!-- TREŚĆ WPISU -->
<section style="background: #FFFFFF; padding: 0 0 88px">
  <div class="art-wrap">
    <figure class="art-img cut"><img src="img/%s" alt="%s"></figure>
    <div class="art-lay">
      <article class="art">
        %s
      </article>
      <aside class="art-side">
        <nav class="art-toc" aria-label="Spis treści">
          %s
          <ol>%s</ol>
        </nav>
        <div class="art-box bp cut">
          <div style="font: 800 28px/1 'Barlow Condensed', sans-serif; text-transform: uppercase">Policz koszt hali</div>
          <p>%s</p>
          <a class="btn-y cut-s" href="%s">Konfigurator %s</a>
        </div>
      </aside>
    </div>
  </div>
</section>

<!-- CZYTAJ TEŻ -->
<section style="background: #F3F3F1; padding: 80px 0 96px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
    <div style="display: flex; flex-wrap: wrap; gap: 16px 40px; align-items: flex-end; justify-content: space-between">
      <div>%s<h2 style="font: 800 clamp(34px, 3.4vw, 48px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 12px 0 0">Czytaj też</h2></div>
      <a class="lnk" href="blog.html">Wszystkie wpisy</a>
    </div>
    <div class="bgrid" style="margin-top: 36px">
      %s
    </div>
  </div>
</section>
''' % (crumbs(('blog.html', 'Blog'), (None, nb(w['tytul']))), meta_line(w, True), nb(w['tytul']), nb(w['lead']),
       w['img'], w['alt'], '\n        '.join(blok(b) for b in bloki),
       label('W tym wpisie'), toc, nb('Ustaw wymiary i obudowę. Szacunek netto zobaczysz od razu, bez podawania danych.'), w['cta'][2], ARR,
       label('Blog'), '\n      '.join(karta(x) for x in inne))
    body += cta(*w['cta'])
    page('blog-%s.html' % w['slug'], w['seo_title'], body, w['seo_desc'], ld)
