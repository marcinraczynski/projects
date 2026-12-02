# -*- coding: utf-8 -*-
"""Generator podstron podglądu Solid Hale.

Buduje z jednej powłoki (nagłówek, sekcja kontaktu i stopka z realizacje.html):
  - realizacja-<slug>.html  (13 podstron realizacji, jeden szablon)
  - kariera.html, blog.html, polityka-prywatnosci.html, dziekujemy.html, 404.html

Uruchom z folderu solid-hale:  python3 _zrodla/generuj-podstrony.py
Dane realizacji są w liście REALIZACJE poniżej. None = pole do uzupełnienia przez klienta
(na stronie widać żółtą, kreskowaną etykietę „do uzupełnienia”).
W WordPressie te same pola trafią do CPT „realizacje” (zob. _zrodla/zalozenia-wp.md).
"""
import re, os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
os.chdir(ROOT)

KAT = {  # kategoria z listy -> (etykieta, filtr na liście, podstrona rodzaju, przeznaczenie w konfiguratorze)
    'Magazynowe': ('Hale magazynowe', 'magazynowe', 'hale-magazynowe.html', 'magazyn'),
    'Produkcyjne': ('Hale produkcyjne', 'produkcyjne', 'hale-produkcyjne.html', 'produkcja'),
    'Usługowe': ('Hale usługowe', 'uslugowe', 'hale-uslugowe.html', 'warsztat'),
    'Komercyjne': ('Hale komercyjne', 'komercyjne', 'hale-komercyjne.html', 'inne'),
    'Rolnicze': ('Hale rolnicze', 'rolnicze', 'hale-rolnicze.html', 'rolnicza'),
}

# Kolejność jak na liście realizacji. Zdjęcia: pierwsze = główne.
REALIZACJE = [
    dict(slug='fimm-logistick', nazwa='Fimm Logistick', kat='Magazynowe', krotko='Kompleks hal magazynowych z biurem',
         opis='Kompleks hal magazynowych dla firmy transportowej, z częścią biurową i placem manewrowym dla ciężarówek. Charakterystyczny żółty pas na elewacji powtarza się na wszystkich budynkach.',
         lok=None, pow=None, rok=None, rodzaj='hale magazynowe z biurem', obudowa='płyta warstwowa', wypos='bramy segmentowe',
         zdj=[('fimm-aerial.jpg', 'Kompleks hal magazynowych Fimm Logistick z lotu ptaka'), ('magazyn.jpg', 'Hala magazynowa z żółtym pasem na elewacji i bramami segmentowymi')]),
    dict(slug='hydrotop', nazwa='Hydrotop', kat='Usługowe', krotko='Serwis hydrauliki siłowej i wulkanizacja',
         lok=None, pow=None, rok=None, rodzaj='hala usługowa z warsztatem', obudowa=None, wypos=None,
         zdj=[('r-hydrotop.jpg', 'Hala Hydrotop z żółtą elewacją'), ('hero2-b.jpg', 'Hala usługowa Hydrotop z żółtą elewacją, widok z drona')]),
    dict(slug='ssg-performance', nazwa='SSG Performance', kat='Usługowe', krotko='Warsztat z przeszklonym salonem',
         lok=None, pow=None, rok=None, rodzaj='warsztat z salonem', obudowa=None, wypos='przeszklony salon od frontu',
         zdj=[('uslugowa.jpg', 'Hala SSG Performance z przeszklonym salonem'), ('ssg-aerial.jpg', 'Hala usługowa SSG Performance z lotu ptaka')],
         opinia=('Bardzo sprawna współpraca. Szybko, zgodnie z harmonogramem, rzetelnie, bez zbędnych przestojów.', 'Michał Gałązka, SSG Performance')),
    dict(slug='gospodarstwo-rolne', nazwa='Gospodarstwo rolne', kat='Rolnicze', krotko='Magazyny płodów rolnych z bramami 5 × 5 m',
         lok=None, pow=None, rok=None, rodzaj='magazyny płodów rolnych', obudowa=None, wypos='bramy 5 × 5 m',
         zdj=[('rolnicza-aerial.jpg', 'Magazyny płodów rolnych wśród pól, widok z drona'), ('rolna-brama.jpg', 'Hala rolnicza z dużą bramą')]),
    dict(slug='tiross-sekocin-stary', nazwa='Tiross, Sękocin Stary', kat='Magazynowe', krotko='Magazyn z dokiem przeładunkowym',
         lok='Sękocin Stary', pow=None, rok=None, rodzaj='hala magazynowa', obudowa=None, wypos='dok przeładunkowy',
         zdj=[('dok.jpg', 'Hala magazynowa Tiross z dokiem przeładunkowym'), ('tiros.jpg', 'Hala Tiross w Sękocinie Starym')]),
    dict(slug='litex-zawislak', nazwa='Litex Zawiślak', kat='Produkcyjne', krotko='Hala produkcyjno-magazynowa przy trasie',
         lok=None, pow=None, rok=None, rodzaj='hala produkcyjno-magazynowa', obudowa=None, wypos=None,
         zdj=[('r-litex.jpg', 'Hala Litex Zawiślak z lotu ptaka'), ('hero-litex.jpg', 'Hala produkcyjno-magazynowa Litex Zawiślak z lotu ptaka')]),
    dict(slug='gorscy-transport', nazwa='Górscy Transport', kat='Magazynowe', krotko='Hala dla firmy transportowej',
         lok=None, pow=None, rok=None, rodzaj='hala magazynowa', obudowa=None, wypos=None,
         zdj=[('gorscy.jpg', 'Hala firmy Górscy Transport'), ('hero2-c.jpg', 'Hala Górscy Transport z dwuspadowym dachem, widok z drona')]),
    dict(slug='rim-kowalczyk', nazwa='RIM Kowalczyk', kat='Produkcyjne', krotko='Hala produkcyjna ze świetlikami',
         lok=None, pow=None, rok=None, rodzaj='hala produkcyjna', obudowa=None, wypos='świetliki dachowe',
         zdj=[('r-rim.jpg', 'Hala produkcyjna RIM Kowalczyk ze świetlikami')]),
    dict(slug='solhouse', nazwa='Solhouse', kat='Komercyjne', krotko='Hala z dwukondygnacyjną częścią biurową',
         lok=None, pow=None, rok=None, rodzaj='hala z biurem', obudowa=None, wypos='dwukondygnacyjna część biurowa',
         zdj=[('r-solhouse.jpg', 'Hala Solhouse z częścią biurową'), ('hero-solhouse.jpg', 'Hala Solhouse z dwukondygnacyjną częścią biurową')]),
    dict(slug='kruk-skaratki', nazwa='Kruk, Skaratki', kat='Rolnicze', krotko='Hala rolnicza 600 m²',
         lok='Skaratki', pow='600 m²', rok=None, rodzaj='hala rolnicza', obudowa=None, wypos=None,
         zdj=[('r-kruk.jpg', 'Hala rolnicza w Skaratkach')]),
    dict(slug='gama-wola-mrokowska', nazwa='Gama, Wola Mrokowska', kat='Magazynowe', krotko='Hala magazynowa z biurem',
         lok='Wola Mrokowska', pow=None, rok=None, rodzaj='hala magazynowa z biurem', obudowa=None, wypos='przeszklona część biurowa',
         zdj=[('r-gama.jpg', 'Hala Gama w Woli Mrokowskiej')]),
    dict(slug='bilcza', nazwa='Bilcza', kat='Komercyjne', krotko='Zespół hal usługowych do wynajęcia', uzycie='wynajem',
         lok='Bilcza', pow=None, rok=None, rodzaj='hale usługowe pod wynajem', obudowa=None, wypos=None,
         zdj=[('r-bilcza.jpg', 'Zespół hal usługowych w Bilczy')]),
    dict(slug='suchy-las', nazwa='Suchy Las', kat='Komercyjne', krotko='Hala z drewnianą elewacją frontową',
         lok='Suchy Las', pow=None, rok=None, rodzaj='hala komercyjna', obudowa=None, wypos='drewniana elewacja frontowa',
         zdj=[('r-suchylas.jpg', 'Hala z drewnianą elewacją frontową w Suchym Lesie')]),
]

ARR = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>'


def nb(t):
    """Twarde spacje po jednoliterowych spójnikach i między liczbą a jednostką (jak w reszcie projektu)."""
    p = None
    while p != t:
        p = t
        t = re.sub(r'(^|[\s(])([aiouwzAIOUWZ]) ', r'\1\2&nbsp;', t)
    return re.sub(r'(\d) (?=[^\s\d-])', r'\1&nbsp;', t)


def T(txt='do uzupełnienia', box=False):
    return '<span class="tbd%s">%s</span>' % (' tbd-box' if box else '', txt)


def v(x):
    return nb(x) if x else T()


# ---------- powłoka ----------
src = open('realizacje.html', encoding='utf-8').read()
HEAD = src[:src.index('<!-- HERO PODSTRONY -->')]
KONTAKT = src[src.index('<!-- KONTAKT -->'):src.index('<!-- STOPKA -->')]
KONTAKT = KONTAKT.replace('<!-- KONTAKT -->\n<section ', '<!-- KONTAKT -->\n<section id="kontakt" ', 1)
STOPKA = src[src.index('<!-- STOPKA -->'):]
STOPKA = STOPKA.replace('<script src="js/realizacje.js" defer></script>\n', '').replace('<script src="js/formularz.js" defer></script>\n', '')


def page(fname, title, body, cur='realizacje', kontakt=True, scripts=(), robots=None):
    h = re.sub(r'<title>.*?</title>', '<title>%s - Solid Hale</title>' % title, HEAD)
    h = h.replace('<a class="navl cur" href="realizacje.html" aria-current="page">', '<a class="navl" href="realizacje.html">')
    if cur:
        h = h.replace('<a class="navl" href="%s.html">' % cur, '<a class="navl cur" href="%s.html" aria-current="page">' % cur)
    out = h + body + '\n' + (KONTAKT if kontakt else '') + STOPKA
    js = list(scripts) + (['formularz'] if kontakt else [])
    out = out.replace('<script src="js/front.js" defer></script>\n',
                      '<script src="js/front.js" defer></script>\n' + ''.join('<script src="js/%s.js" defer></script>\n' % j for j in js))
    open(fname, 'w', encoding='utf-8').write(out)
    print('zapisano', fname)


def crumbs(*items):
    a = ['<a href="index.html" style="color: #D9DBDE; text-decoration: none">Strona główna</a>']
    for href, t in items[:-1]:
        a.append('<a href="%s" style="color: #D9DBDE; text-decoration: none">%s</a>' % (href, t))
    a.append('<span style="color: #FFDA00">%s</span>' % items[-1][1])
    return '<nav aria-label="Ścieżka" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1">' + '<span aria-hidden="true">/</span>'.join(a) + '</nav>'


def hero(crumb, h1, lead, right=''):
    return '''<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 48px 32px 64px; display: flex; flex-wrap: wrap; gap: 40px 56px; align-items: flex-end; justify-content: space-between">
    <div style="flex: 1 1 480px; min-width: 0; max-width: 680px">
      %s
      <h1 style="font: 800 clamp(44px, 4.6vw, 68px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 22px 0 0">%s</h1>
      <p style="font-size: 17px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 560px">%s</p>
    </div>
    %s
  </div>
</section>
''' % (crumb, h1, lead, right)


def label(t, color='#55595E'):
    return '<div style="font: 600 13px \'Barlow\', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: %s">%s</div>' % (color, t)


H2 = "font: 800 clamp(34px, 3.4vw, 48px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 12px 0 0"


def card(r):
    k = KAT[r['kat']]
    img, alt = r['zdj'][0]
    return '''<a class="card rcard" href="realizacja-%s.html" style="text-decoration: none; color: #1F2124; display: flex; flex-direction: column; background: #FFFFFF">
          <div class="cut-s" style="overflow: hidden; aspect-ratio: 4 / 3; position: relative; background: #E4E5E7"><img src="img/%s" alt="%s" loading="lazy" style="width: 100%%; height: 100%%; object-fit: cover; display: block"><span style="position: absolute; left: 0; bottom: 0; background: #1F2124; color: #FFDA00; font: 700 12px 'Barlow', sans-serif; letter-spacing: .08em; text-transform: uppercase; padding: 7px 11px">%s</span></div>
          <div style="padding: 18px 18px 18px; display: flex; gap: 16px; align-items: flex-start; justify-content: space-between">
            <div><h3 style="font: 800 26px/1.05 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0">%s</h3><p style="margin: 6px 0 0; font-size: 15px; line-height: 1.5; color: #55595E">%s</p></div>
            <span class="arr" style="flex: none; width: 42px; height: 42px; background: #F3F3F1; display: flex; align-items: center; justify-content: center"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1F2124" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></span>
          </div>
        </a>''' % (r['slug'], img, alt, r['kat'], r['nazwa'], nb(r['krotko']))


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
''' % (h, p, href, btn, ARR)


# ---------- realizacje ----------
N = len(REALIZACJE)
for i, r in enumerate(REALIZACJE):
    lab, filt, typ, use = KAT[r['kat']]
    use = r.get('uzycie', use)
    # Góra podstrony bez tabelki z danymi: tytuł, krótki opis i jedna linia z rodzajem hali (i miejscowością, jeśli znana).
    meta = '<a href="%s" style="color: #FFDA00; text-decoration: none">%s</a>' % (typ, lab)
    if r['lok']:
        meta += ' · ' + nb(r['lok'])
    body = hero(crumbs(('realizacje.html', 'Realizacje'), (None, nb(r['nazwa']))),
                nb(r['nazwa']), nb(r['krotko']) + '.<br><span style="display: inline-block; margin-top: 10px; font: 600 14px \'Barlow\', sans-serif; letter-spacing: .08em; text-transform: uppercase; color: #B9BCC1">%s</span>' % meta)

    zd = r['zdj']
    th = ''.join('<button type="button" aria-current="%s" aria-label="Zdjęcie %d"><img src="img/%s" alt="%s" loading="lazy"></button>' % ('true' if j == 0 else 'false', j + 1, f, a) for j, (f, a) in enumerate(zd))
    th += ''.join('<div class="ph-tbd">zdjęcie %d<br>do uzupełnienia</div>' % (j + 1) for j in range(len(zd), 4))
    gal = '<div class="gal-main cut"><img src="img/%s" alt="%s"></div><div class="gal-th">%s</div>' % (zd[0][0], zd[0][1], th)
    gal += '<p style="margin: 12px 0 0; font-size: 14px; color: #6B6F75">%s</p>' % T('więcej zdjęć z realizacji (najlepiej 6 do 10: z drona, front, wnętrze, detale)')

    opis = '<p style="font-size: 17px; line-height: 1.65; color: #3A3D41; margin: 18px 0 0">%s</p>' % nb(r['opis']) if r.get('opis') else \
        '<p style="font-size: 17px; line-height: 1.65; color: #3A3D41; margin: 18px 0 0">%s.</p><p style="margin: 14px 0 0">%s</p>' % (
            nb(r['krotko']), T('opis inwestycji: 2 do 4 zdań. Dla kogo, do czego służy hala, co było wyzwaniem, jak je rozwiązaliśmy.', True))
    spec = [('Rodzaj', nb(r['rodzaj'])), ('Lokalizacja', v(r['lok'])), ('Powierzchnia', v(r['pow'])), ('Rok realizacji', v(r['rok'])),
            ('Obudowa', v(r['obudowa'])), ('Wyposażenie', v(r['wypos'])), ('Zakres prac', T())]
    specs = '<ul class="spec" style="margin-top: 26px">%s</ul>' % ''.join('<li><span>%s</span><b>%s</b></li>' % kv for kv in spec)
    body += '''
<!-- GALERIA I OPIS -->
<section style="background: #FFFFFF; padding: 72px 0 96px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: flex; flex-wrap: wrap; gap: 48px 56px; align-items: flex-start">
    <div style="flex: 1.5 1 560px; min-width: 0">%s</div>
    <div style="flex: 1 1 360px; min-width: 0">
      %s
      <h2 style="%s">%s</h2>
      %s
      %s
      <div style="display: flex; flex-wrap: wrap; gap: 14px 24px; align-items: center; margin-top: 32px">
        <a class="btn-y cut-s" href="konfigurator.html#%s" style="padding: 17px 24px; font: 700 15px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center">Skonfiguruj podobną halę %s</a>
        <a class="lnk" href="#kontakt">Zapytaj o&nbsp;wycenę</a>
      </div>
    </div>
  </div>
</section>
''' % (gal, label('O inwestycji'), H2, 'Jak powstała ta hala', opis, specs, use, ARR)

    if r.get('opinia'):
        q, who = r['opinia']
        body += '''
<!-- OPINIA -->
<section class="bp" style="color: #FFFFFF; padding: 80px 0">
  <div style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: center">
    <svg width="64" height="52" viewBox="0 0 30 24" fill="#FFDA00" aria-hidden="true" style="flex: none"><path d="M0 24V13C0 5.5 4 1.2 11 0l1.5 3.4C8.2 4.6 6.3 7 6 10.5h6V24zm17 0V13c0-7.5 4-11.8 11-13l1.5 3.4c-4.3 1.2-6.2 3.6-6.5 7.1h6V24z"></path></svg>
    <figure style="flex: 1 1 600px; min-width: 0; margin: 0">
      <blockquote style="margin: 0; font: 700 clamp(26px, 2.6vw, 36px)/1.2 'Barlow Condensed', sans-serif; text-transform: uppercase">%s</blockquote>
      <figcaption style="margin-top: 18px; font-size: 15px; color: #B9BCC1"><strong style="color: #FFFFFF; font-weight: 600">%s</strong>&nbsp;· opinia z&nbsp;Google</figcaption>
    </figure>
  </div>
</section>
''' % (nb(q), nb(who))

    same = [x for x in REALIZACJE if x['kat'] == r['kat'] and x is not r]
    other = [REALIZACJE[(i + d) % N] for d in range(1, N) if REALIZACJE[(i + d) % N]['kat'] != r['kat']]
    inne = (same + other)[:3]
    prv, nxt = REALIZACJE[(i - 1) % N], REALIZACJE[(i + 1) % N]
    body += '''
<!-- INNE REALIZACJE -->
<section style="background: #F3F3F1; padding: 80px 0 96px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
    <div style="display: flex; flex-wrap: wrap; gap: 16px 40px; align-items: flex-end; justify-content: space-between">
      <div>%s<h2 style="%s">Zobacz też</h2></div>
      <a class="lnk" href="realizacje.html#%s">Wszystkie: %s</a>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 28px 20px; margin-top: 36px">
        %s
    </div>
    <nav class="rnav" aria-label="Poprzednia i następna realizacja" style="margin-top: 40px">
      <a href="realizacja-%s.html"><span>← Poprzednia</span><b>%s</b></a>
      <a class="nx" href="realizacja-%s.html"><span>Następna →</span><b>%s</b></a>
    </nav>
  </div>
</section>
''' % (label('Inne realizacje'), H2, filt, lab.lower(), '\n        '.join(card(x) for x in inne), prv['slug'], nb(prv['nazwa']), nxt['slug'], nb(nxt['nazwa']))
    body += cta('Chcesz podobną halę?', 'Ustawimy w&nbsp;konfiguratorze typowe parametry dla tego przeznaczenia. Szacunek zobaczysz od&nbsp;razu.',
                'konfigurator.html#' + use, 'Skonfiguruj halę')
    page('realizacja-%s.html' % r['slug'], r['nazwa'], body, scripts=['realizacja'])


# ---------- kariera ----------
def sekcja(tytul, tresc):
    return '<div style="background: #FFFFFF; padding: 28px 26px"><h3 style="font: 800 24px \'Barlow Condensed\', sans-serif; text-transform: uppercase; margin: 0">%s</h3><div style="margin-top: 12px">%s</div></div>' % (tytul, tresc)


kar = hero(crumbs(('o-nas.html', 'O&nbsp;nas'), (None, 'Kariera')), 'Dołącz do&nbsp;<span style="color: #FFDA00">zespołu</span>',
           'Szukamy ludzi, którzy lubią konkretną robotę i&nbsp;dobrze zorganizowaną budowę.')
kar += '''
<!-- OFERTY -->
<section style="background: #F3F3F1; padding: 80px 0 96px">
  <div style="max-width: 1100px; margin: 0 auto; padding: 0 32px">
    %s
    <h2 style="%s">Aktualne oferty pracy</h2>
    <article id="monter-konstrukcji-stalowych" class="cut" style="margin-top: 32px; background: #1F2124; color: #FFFFFF; padding: 36px 36px 32px; scroll-margin-top: 90px">
      <div style="display: flex; flex-wrap: wrap; gap: 16px 32px; align-items: flex-end; justify-content: space-between">
        <div>
          <h3 style="font: 800 clamp(30px, 3vw, 42px)/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0">Monter konstrukcji stalowych</h3>
          <p style="margin: 10px 0 0; color: #C9CCD0">Rozalin&nbsp;· umowa o&nbsp;pracę&nbsp;· pełny etat</p>
        </div>
        <a class="btn-y cut-s" href="mailto:biuro@solidhale.pl?subject=Aplikacja%%3A%%20Monter%%20konstrukcji%%20stalowych" style="padding: 16px 24px; font: 700 15px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center">Aplikuj %s</a>
      </div>
    </article>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 12px; margin-top: 12px">
      %s%s%s
    </div>
    <div style="margin-top: 40px; padding: 28px 26px; background: #FFFFFF; border-left: 6px solid #FFDA00">
      <h3 style="font: 800 24px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0">Jak aplikować</h3>
      <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #3A3D41">Wyślij CV na&nbsp;<a class="lnk" href="mailto:biuro@solidhale.pl">biuro@solidhale.pl</a> albo zadzwoń: <a class="lnk" href="tel:+48507444570">+48 507 444 570</a>. Nie ma oferty dla Ciebie? Napisz i&nbsp;tak, odezwiemy się, gdy pojawi się miejsce.</p>
      <p style="margin: 14px 0 0">%s</p>
    </div>
  </div>
</section>
''' % (label('Kariera'), H2, ARR,
       sekcja('Czym się zajmiesz', T('3 do 5 obowiązków', True)),
       sekcja('Czego oczekujemy', T('wymagania: doświadczenie, uprawnienia (np. praca na wysokości, spawanie), prawo jazdy', True)),
       sekcja('Co oferujemy', T('wynagrodzenie (widełki), sprzęt, szkolenia, dojazd na budowy', True)),
       T('klauzula informacyjna RODO dla kandydatów (treść dostarczy klient)'))
page('kariera.html', 'Kariera', kar, cur='o-nas', kontakt=False)

# ---------- blog ----------
posty = [('budowa-konstrukcja.jpg', 'Poradnik', 'Ile kosztuje hala stalowa w&nbsp;2026 roku'),
         ('budowa-fundament.jpg', 'Formalności', 'Pozwolenie na&nbsp;budowę hali: od&nbsp;czego zacząć'),
         ('budowa-obudowa.jpg', 'Technologia', 'Hala ciepła czy zimna: jak wybrać obudowę')]
blog = hero(crumbs((None, 'Blog')), 'Blog <span style="color: #FFDA00">Solid Hale</span>',
            'Poradniki o&nbsp;budowie hal stalowych: koszty, formalności, technologia i&nbsp;nasze realizacje od&nbsp;kuchni.')
blog += '''
<!-- WPISY -->
<section style="background: #FFFFFF; padding: 80px 0 96px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
    <p style="margin: 0 0 28px">%s</p>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 28px 20px">
      %s
    </div>
  </div>
</section>
''' % (T('szablon listy wpisów. Tytuły poniżej to przykłady tematów, wpisów jeszcze nie ma. Do decyzji: czy blog startuje razem ze stroną.', True),
       '\n      '.join('''<article style="display: flex; flex-direction: column; background: #FFFFFF">
        <div class="cut-s" style="overflow: hidden; aspect-ratio: 16 / 10; background: #E4E5E7"><img src="img/%s" alt="" loading="lazy" style="width: 100%%; height: 100%%; object-fit: cover; display: block"></div>
        <div style="padding: 18px 2px 0">%s<h3 style="font: 800 26px/1.05 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 10px 0 0">%s</h3><p style="margin: 8px 0 0">%s</p></div>
      </article>''' % (img, label(kat, '#8A7400'), t, T('lead i treść wpisu')) for img, kat, t in posty))
blog += cta('Wolisz od&nbsp;razu policzyć?', 'Szacunkowy koszt hali zobaczysz w&nbsp;konfiguratorze, bez podawania danych.', 'konfigurator.html', 'Uruchom konfigurator')
page('blog.html', 'Blog', blog, cur=None)

# ---------- polityka prywatności i cookies ----------
# Treść w _zrodla/polityka-tresc.html (scalona z obecnych polityk prywatności i cookies ze solidhale.pl).
tresc = open(os.path.join('_zrodla', 'polityka-tresc.html'), encoding='utf-8').read()
tresc = re.sub(r'<!--.*?-->\n?', '', tresc, count=1, flags=re.S)
tresc = re.sub(r'>([^<]+)<', lambda m: '>' + nb(m.group(1)) + '<', tresc)  # twarde spacje tylko w tekście, nie w znacznikach
tresc = tresc.replace('<!-- TBD-TABELA -->', '<p>%s</p>' % T('tabela z obecnej strony. Po wdrożeniu WordPressa i banera zgód do zastąpienia listą plików cookies, które faktycznie ustawia nowa strona.'))
tresc = tresc.replace('<!-- TBD-DATA -->', '<p class="pol-date">Ostatnia aktualizacja: %s</p>' % T('data po zatwierdzeniu'))
pol = hero(crumbs((None, 'Polityka prywatności i&nbsp;cookies')), 'Polityka prywatności i&nbsp;cookies',
           'Jak przetwarzamy dane osób korzystających ze&nbsp;strony i&nbsp;jakich plików cookies używamy.')
pol += '''
<section style="background: #FFFFFF; padding: 72px 0 96px">
  <div class="pol" style="max-width: 860px; margin: 0 auto; padding: 0 32px">
    %s
    %s
  </div>
</section>
''' % (T('Wersja robocza: treść obu obecnych dokumentów ze&nbsp;solidhale.pl (polityka prywatności z&nbsp;25.05.2026 i&nbsp;polityka cookies) połączona w&nbsp;jeden. Przed publikacją do&nbsp;aktualizacji pod narzędzia nowej strony i&nbsp;do&nbsp;zatwierdzenia przez klienta lub jego prawnika.', True), tresc)
page('polityka-prywatnosci.html', 'Polityka prywatności i cookies', pol, cur=None, kontakt=False)

# ---------- dziękujemy ----------
CHK = '<span style="width: 72px; height: 72px; background: #FFDA00; display: flex; align-items: center; justify-content: center"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#1A1C1E" stroke-width="3" aria-hidden="true"><path d="m5 12 5 5 9-10"></path></svg></span>'
krok = lambda n, h, p: '<li style="background: #FFFFFF; padding: 26px 24px; list-style: none"><div style="font: 600 13px \'JetBrains Mono\', monospace; color: #8A7400">%s</div><h3 style="font: 800 24px \'Barlow Condensed\', sans-serif; text-transform: uppercase; margin: 10px 0 0">%s</h3><p style="margin: 8px 0 0; font-size: 15px; line-height: 1.6; color: #55595E">%s</p></li>' % (n, h, p)
dz = '''<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
  <div style="max-width: 1100px; margin: 0 auto; padding: 72px 32px 80px">
    %s
    <h1 style="font: 800 clamp(44px, 5vw, 76px)/0.95 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 28px 0 0">Dziękujemy, <span style="color: #FFDA00">zapytanie dotarło</span></h1>
    <p style="font-size: 18px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 600px">Oddzwonimy w&nbsp;dni robocze (pn.-pt. 8:00-16:00), zwykle w&nbsp;ciągu jednego dnia. Jeśli sprawa jest pilna, zadzwoń: <a href="tel:+48507444570" style="color: #FFDA00; text-decoration: none; font-weight: 700; white-space: nowrap">+48 507 444 570</a>.</p>
  </div>
</section>
<section style="background: #F3F3F1; padding: 72px 0 90px">
  <div style="max-width: 1100px; margin: 0 auto; padding: 0 32px">
    %s
    <h2 style="%s">Co dalej</h2>
    <ol style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 12px; padding: 0; margin: 28px 0 0">%s%s%s</ol>
    <div style="display: flex; flex-wrap: wrap; gap: 14px 28px; align-items: center; margin-top: 40px">
      <a class="btn-d" href="realizacje.html" style="padding: 17px 26px; font: 700 15px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center">Zobacz nasze realizacje %s</a>
      <a class="lnk" href="index.html">Wróć na&nbsp;stronę główną</a>
    </div>
  </div>
</section>
''' % (CHK, label('Co dalej', '#55595E').replace('Co dalej', 'Kolejne kroki'), H2,
       krok('01', 'Oddzwaniamy', 'Doprecyzujemy przeznaczenie hali, wymiary i&nbsp;termin.'),
       krok('02', 'Koncepcja i&nbsp;wycena', 'Przygotujemy rozwiązanie i&nbsp;wycenę z&nbsp;jasnym podziałem, co jest w&nbsp;cenie.'),
       krok('03', 'Spotkanie', 'Omówimy ofertę, a&nbsp;jeśli trzeba, obejrzymy działkę.'), ARR)
page('dziekujemy.html', 'Dziękujemy', dz, cur=None, kontakt=False, robots=True)

# ---------- 404 ----------
lk = [('index.html', 'Strona główna'), ('hale-stalowe.html', 'Hale stalowe'), ('realizacje.html', 'Realizacje'), ('konfigurator.html', 'Konfigurator'), ('kontakt.html', 'Kontakt')]
e404 = '''<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px; min-height: 78vh; display: flex; align-items: center">
  <div style="max-width: 1100px; width: 100%%; margin: 0 auto; padding: 72px 32px 90px">
    <div style="font: 800 clamp(120px, 18vw, 220px)/0.8 'Barlow Condensed', sans-serif; color: #FFDA00">404</div>
    <h1 style="font: 800 clamp(40px, 4.4vw, 64px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 28px 0 0">Tej strony tu&nbsp;nie ma</h1>
    <p style="font-size: 18px; line-height: 1.6; color: #C9CCD0; margin: 20px 0 0; max-width: 560px">Adres mógł się zmienić albo strona została przeniesiona. Zacznij od&nbsp;jednej z&nbsp;tych stron:</p>
    <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 32px">%s</div>
  </div>
</section>
''' % ''.join('<a class="%s" href="%s" style="padding: 15px 22px; font: 600 15px \'Barlow\', sans-serif">%s</a>' % ('btn-y cut-s' if j == 0 else 'btn-o', h, t) for j, (h, t) in enumerate(lk))
page('404.html', 'Nie znaleziono strony', e404, cur=None, kontakt=False)
