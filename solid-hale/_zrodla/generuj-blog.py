# -*- coding: utf-8 -*-
"""Generator bloga Solid Hale (podgląd).

Buduje blog.html (lista wpisów) i blog-<slug>.html (pojedynczy wpis) z tej samej powłoki
co reszta podstron (nagłówek, kontakt i stopka z realizacje.html).

Uruchom z folderu solid-hale:  python3 _zrodla/generuj-blog.py
Treść wpisów jest w liście WPISY poniżej. Wpisy są przykładowe, do zatwierdzenia przez klienta
(na stronie widać żółtą etykietę). W WordPressie lista = archiwum wpisów, wpis = single.php.

Bloki treści: ('h2', tekst), ('p', tekst), ('ul', [punkty]), ('cta', (nagłówek, tekst, adres, przycisk)),
('info', tekst). W tekście można używać <a>, <strong>, <em>. Twarde spacje dodawane są automatycznie.
"""
import re, os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
os.chdir(ROOT)

ARR = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>'

# ---------- treść wpisów ----------
WPISY = [
    dict(
        slug='od-czego-zalezy-koszt-hali-stalowej', kat='Poradnik', img='budowa-konstrukcja.jpg',
        alt='Stalowa konstrukcja hali w trakcie montażu',
        tytul='Od czego zależy koszt hali stalowej',
        lead='Dwie hale o tej samej powierzchni mogą kosztować zupełnie inaczej. Poniżej to, co w praktyce decyduje o kwocie, i jak szybko sprawdzić szacunek dla własnej hali.',
        tresc=[
            ('p', 'Pytanie „ile kosztuje metr hali” pada najczęściej, ale sama powierzchnia mówi niewiele. Na cenę składa się konstrukcja, obudowa, wyposażenie i warunki na działce. Każdy z tych elementów można dobrać do potrzeb, dlatego warto wiedzieć, które z nich ważą najwięcej.'),
            ('h2', 'Wymiary: nie tylko metry kwadratowe'),
            ('p', 'Liczy się kształt hali, a nie tylko jej powierzchnia. Trzy wymiary mają największy wpływ na ilość stali i obudowy:'),
            ('ul', ['<strong>rozpiętość</strong>, czyli szerokość bez słupów w środku. Im większa, tym mocniejsze ramy konstrukcji,',
                    '<strong>wysokość w okapie</strong>. Wyższa hala to dłuższe słupy i więcej ścian do obudowania,',
                    '<strong>długość</strong>, czyli liczba ram ustawionych jedna za drugą.']),
            ('p', 'Dlatego przed wyceną warto ustalić, czego hala naprawdę potrzebuje: czy wjedzie do niej ciężarówka, czy będzie suwnica, jak wysokie będą regały.'),
            ('h2', 'Obudowa: hala ciepła czy zimna'),
            ('p', 'Obudowa ścian i dachu to jedna z największych pozycji w kosztorysie. Hala zimna z blachy trapezowej jest tańsza od hali ciepłej z płyty warstwowej, ale nie do każdego zastosowania się nadaje. Różnice opisujemy w osobnym wpisie: <a href="blog-hala-ciepla-czy-zimna.html">Hala ciepła czy zimna: jak wybrać obudowę</a>.'),
            ('cta', ('Sprawdź szacunek dla swoich wymiarów', 'W konfiguratorze ustawisz wymiary i obudowę, a widełki ceny netto zobaczysz od razu, bez podawania danych.', 'konfigurator.html#standard', 'Uruchom konfigurator')),
            ('h2', 'Śnieg i wiatr, czyli lokalizacja'),
            ('p', 'Konstrukcję liczy się na obciążenie śniegiem i wiatrem, a te zależą od miejsca budowy. Polska jest podzielona na strefy śniegowe i wiatrowe. Ta sama hala w strefie z małymi opadami i w górach będzie miała inną konstrukcję, a więc inną cenę.'),
            ('h2', 'Bramy, okna i wyposażenie'),
            ('p', 'Liczba i wielkość bram, okna, świetliki dachowe, drzwi, doki przeładunkowe czy część biurowa to pozycje, które potrafią wyraźnie zmienić kwotę. Dobrze jest od początku wiedzieć, ile bram potrzeba i gdzie mają się znaleźć.'),
            ('h2', 'Fundamenty, posadzka i teren'),
            ('p', 'Fundamenty zależą od gruntu i obciążeń, a posadzka od tego, co będzie po niej jeździć. Do tego dochodzą przyłącza, utwardzenie placu i dojazd dla transportu i dźwigu. Te elementy różnią się dla każdej działki, dlatego w wycenie zawsze warto sprawdzić, co jest w cenie, a co poza nią.'),
            ('h2', 'Jak szybko sprawdzić szacunek'),
            ('p', 'Konfigurator na stronie pokazuje widełki netto dla wybranych wymiarów, obudowy i wyposażenia oraz listę: co jest w cenie, a co poza ceną. To szacunek, a nie oferta. Dokładną kwotę podajemy po rozmowie o działce i szczegółach. Hale poniżej 200 m² wyceniamy indywidualnie.'),
        ],
        cta=('Ile może kosztować Twoja hala?', 'Ustaw wymiary i obudowę w konfiguratorze. Szacunek zobaczysz od razu.', 'konfigurator.html#standard', 'Skonfiguruj halę'),
    ),
    dict(
        slug='pozwolenie-na-budowe-hali', kat='Formalności', img='budowa-fundament.jpg',
        alt='Prace fundamentowe pod halę stalową',
        tytul='Pozwolenie na budowę hali: od czego zacząć',
        lead='Formalności trwają często dłużej niż sama budowa. Kolejność kroków od sprawdzenia działki do rozpoczęcia prac, w skrócie.',
        tresc=[
            ('p', 'Montaż hali stalowej to zwykle krótki etap inwestycji. Zanim się zacznie, trzeba przejść przez kilka kroków w urzędzie. Dobrze zaplanowane formalności to najprostszy sposób, żeby nie przesuwać terminu budowy.'),
            ('h2', '1. Sprawdź, co wolno zbudować na działce'),
            ('p', 'Pierwszy krok to miejscowy plan zagospodarowania przestrzennego (MPZP). Plan określa przeznaczenie terenu, linie zabudowy, dopuszczalną wysokość budynku i powierzchnię zabudowy. Jeśli dla działki nie ma planu, trzeba wystąpić o decyzję o warunkach zabudowy (WZ). Na tę decyzję czeka się zwykle dłużej, więc warto złożyć wniosek jak najwcześniej.'),
            ('h2', '2. Mapa i badania gruntu'),
            ('p', 'Do projektu potrzebna jest mapa do celów projektowych, którą przygotowuje geodeta. Przy hali warto też zlecić badania geotechniczne gruntu. Od ich wyniku zależy rodzaj fundamentów, a więc także koszt.'),
            ('h2', '3. Projekt budowlany'),
            ('p', 'Projekt przygotowuje architekt i konstruktor z uprawnieniami. Do urzędu składa się projekt zagospodarowania działki oraz projekt architektoniczno-budowlany. Projekt techniczny, czyli szczegóły konstrukcji i instalacji, musi być gotowy przed rozpoczęciem robót.'),
            ('cta', ('Projekt i budowa u jednego wykonawcy', 'W konfiguratorze wybierz ścieżkę „Zaprojektuj i wybuduj”. Opiszesz potrzeby, a my zajmiemy się resztą od projektu do odbioru.', 'konfigurator.html#pod-klucz', 'Zaprojektuj i wybuduj')),
            ('h2', '4. Pozwolenie czy zgłoszenie'),
            ('p', 'Większość hal wymaga pozwolenia na budowę. Niektóre budynki, na przykład część budynków gospodarczych w rolnictwie, mogą wymagać tylko zgłoszenia. O tym decydują przepisy prawa budowlanego i parametry konkretnej hali, dlatego najlepiej potwierdzić to z projektantem albo w starostwie.'),
            ('p', 'Urząd ma na wydanie pozwolenia ustawowy termin 65 dni. W praktyce czas zależy głównie od tego, czy wniosek jest kompletny.'),
            ('h2', '5. Zanim ruszy budowa'),
            ('ul', ['decyzja o pozwoleniu musi stać się ostateczna,',
                    'inwestor ustanawia kierownika budowy,',
                    'zakłada się dziennik budowy (dziś najczęściej elektroniczny),',
                    'do nadzoru budowlanego trzeba zawiadomić o planowanym rozpoczęciu robót.']),
            ('p', 'Po zakończeniu budowy, w zależności od rodzaju obiektu, składa się zawiadomienie o zakończeniu budowy albo wniosek o pozwolenie na użytkowanie.'),
            ('info', 'Wpis ma charakter ogólny i nie zastępuje porady projektanta. Przepisy i wymagane dokumenty zależą od działki i rodzaju hali.'),
        ],
        cta=('Masz działkę i pomysł na halę?', 'Opisz potrzeby w konfiguratorze. Szacunek zobaczysz od razu, a w sprawie formalności oddzwonimy.', 'konfigurator.html#pod-klucz', 'Skonfiguruj halę'),
    ),
    dict(
        slug='hala-ciepla-czy-zimna', kat='Technologia', img='budowa-obudowa.jpg',
        alt='Montaż obudowy ścian hali stalowej',
        tytul='Hala ciepła czy zimna: jak wybrać obudowę',
        lead='Wybór obudowy wpływa na koszt, komfort pracy i to, co można w hali przechowywać. Kiedy wystarczy blacha trapezowa, a kiedy potrzebna jest płyta warstwowa.',
        tresc=[
            ('p', 'Konstrukcja stalowa może być taka sama, a hala zupełnie inna w użytkowaniu. Decyduje obudowa ścian i dachu. Najprościej zacząć od pytania: czy w hali będzie ogrzewanie albo będą pracować ludzie.'),
            ('h2', 'Hala zimna: blacha trapezowa'),
            ('p', 'Ściany i dach z blachy trapezowej, bez izolacji. To rozwiązanie tańsze i szybsze w montażu. Sprawdza się tam, gdzie temperatura w środku nie ma znaczenia:'),
            ('ul', ['magazyny materiałów odpornych na mróz,',
                    'przechowywanie maszyn i sprzętu,',
                    'magazyny płodów rolnych i budynki gospodarcze,',
                    'wiaty i zadaszenia.']),
            ('p', 'W hali zimnej na wewnętrznej stronie blachy może skraplać się para wodna. Dlatego na dach często stosuje się blachę z warstwą przeciwkondensacyjną.'),
            ('h2', 'Hala ciepła: płyta warstwowa'),
            ('p', 'Płyta warstwowa to dwie blachy z rdzeniem izolacyjnym w środku. Najczęściej spotyka się trzy rodzaje rdzenia:'),
            ('ul', ['<strong>wełna mineralna</strong>, niepalna, dobra tam, gdzie liczą się wymagania przeciwpożarowe,',
                    '<strong>pianka PIR</strong>, lepiej izoluje przy mniejszej grubości płyty,',
                    '<strong>styropian (EPS)</strong>, lżejszy i tańszy, ale z ograniczeniami przeciwpożarowymi.']),
            ('p', 'Grubość płyty dobiera się do tego, jak ciepło ma być w środku, i do wymagań przepisów dla budynków ogrzewanych. Halę ciepłą wybiera się do produkcji, warsztatów, biur i magazynów towaru wrażliwego na temperaturę.'),
            ('cta', ('Porównaj obie obudowy w konfiguratorze', 'Przełącz obudowę i zobacz, jak zmienia się szacunek dla Twoich wymiarów.', 'konfigurator.html#standard', 'Uruchom konfigurator')),
            ('h2', 'Część ciepła, część zimna'),
            ('p', 'Nie cała hala musi być ogrzewana. Często część biurową, socjalną albo warsztat obudowuje się płytą warstwową, a magazyn blachą trapezową. Taki podział warto ustalić na etapie projektu, bo wpływa na układ ścian i konstrukcję.'),
            ('h2', 'Chłodnie i mroźnie'),
            ('p', 'Do przechowywania w niskiej temperaturze stosuje się płyty o większej grubości i specjalne rozwiązania szczelności. Więcej na stronie <a href="chlodnie-i-mroznie.html">Chłodnie i mroźnie</a>.'),
            ('h2', 'Jak zdecydować'),
            ('ul', ['ogrzewanie albo stała praca ludzi w hali: hala ciepła,',
                    'magazyn bez ogrzewania, sprzęt, płody rolne: hala zimna,',
                    'różne potrzeby w jednym budynku: podział na część ciepłą i zimną.']),
            ('p', 'Przykłady hal z obudową z płyty warstwowej znajdziesz w <a href="realizacje.html">realizacjach</a>.'),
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
    txt = ' '.join([w['lead']] + [x[1] if isinstance(x[1], str) else ' '.join(x[1]) for x in w['tresc'] if x[0] != 'cta'])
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


def page(fname, title, body, desc):
    h = re.sub(r'<title>.*?</title>', '<title>%s - Solid Hale</title>\n<meta name="description" content="%s">' % (title, desc), HEAD)
    h = h.replace('<a class="navl cur" href="realizacje.html" aria-current="page">', '<a class="navl" href="realizacje.html">')
    h = h.replace('<a class="navl" href="blog.html">', '<a class="navl cur" href="blog.html" aria-current="page">')
    h = h.replace('<link rel="stylesheet" href="css/front.css">', '<link rel="stylesheet" href="css/front.css">\n<link rel="stylesheet" href="css/blog.css">')
    out = h + body + '\n' + KONTAKT + STOPKA
    out = out.replace('<script src="js/front.js" defer></script>\n', '<script src="js/front.js" defer></script>\n<script src="js/formularz.js" defer></script>\n')
    open(fname, 'w', encoding='utf-8').write(out)
    print('zapisano', fname)


assert '<link rel="stylesheet" href="css/front.css">' in HEAD, 'brak css/front.css w powłoce'
assert 'href="blog.html">Blog</a>' in HEAD, 'brak pozycji Blog w menu'

PRZYKLAD = T('Wpis przykładowy, do zatwierdzenia przez klienta. Data publikacji i ewentualny autor do uzupełnienia.', True)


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
<section style="background: #F3F3F1; padding: 72px 0 96px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
    <div style="margin-bottom: 32px">%s</div>
    %s
    <div class="bgrid">
      %s
    </div>
  </div>
</section>
''' % (crumbs((None, 'Blog')), nb('Poradniki o budowie hal stalowych: koszty, formalności i technologia. Krótko i konkretnie, z odnośnikiem do konfiguratora przy każdym temacie.'),
       ''.join('<a href="blog-%s.html">%s</a>' % (w['slug'], w['kat']) for w in WPISY),
       T('Trzy wpisy przykładowe, do zatwierdzenia przez klienta. Kolejne tematy w planie: realizacje od kuchni i pytania klientów (zgodnie z cyklami w social media).', True),
       karta(WPISY[0], True), '\n      '.join(karta(w) for w in WPISY[1:]))
lst += cta('Wolisz od&nbsp;razu policzyć?', 'Szacunkowy koszt hali zobaczysz w konfiguratorze, bez podawania danych.', 'konfigurator.html', 'Uruchom konfigurator')
page('blog.html', 'Blog', lst, 'Poradniki o budowie hal stalowych: koszty, formalności i technologia.')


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
        <div style="margin-bottom: 28px">%s</div>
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
       w['img'], w['alt'], PRZYKLAD, '\n        '.join(blok(b) for b in w['tresc']),
       label('W tym wpisie'), toc, nb('Ustaw wymiary i obudowę. Szacunek netto zobaczysz od razu, bez podawania danych.'), w['cta'][2], ARR,
       label('Blog'), '\n      '.join(karta(x) for x in inne))
    body += cta(*w['cta'])
    page('blog-%s.html' % w['slug'], w['tytul'], body, re.sub(r'<[^>]+>', '', w['lead']).replace('"', '&quot;'))
