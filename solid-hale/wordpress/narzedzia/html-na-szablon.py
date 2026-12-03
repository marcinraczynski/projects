#!/usr/bin/env python3
"""
Zamienia stronę z podglądu HTML (solid-hale/*.html) na szablon motywu WordPress:
  - solid-hale/template-parts/strony/<slug>.php  znaczniki sekcji, teksty i zdjęcia jako pola,
  - solid-hale/tresci/<slug>.php                 domyślne treści pól (edytowalne też w panelu),
  - solid-hale/assets/css/strony/<slug>.css      style z <style> strony (bez nagłówka i stopki).

Używany raz na stronę, jako punkt wyjścia. Potem szablon i treści poprawia się ręcznie,
więc ponowne uruchomienie nadpisze ręczne zmiany (skrypt pyta o zgodę przez --nadpisz).

Użycie: python3 narzedzia/html-na-szablon.py ../index.html strona-glowna [--nadpisz]
"""
import re, sys, os
from bs4 import BeautifulSoup, NavigableString, Comment, Tag

TU = os.path.dirname(os.path.abspath(__file__))
MOTYW = os.path.join(TU, '..', 'solid-hale')
INLINE = {'span', 'strong', 'em', 'b', 'i', 'br', 'small', 'sup', 'sub'}
POMIN = {'svg', 'script', 'style', 'noscript'}
TEL = '+48 507 444 570'
MAIL = 'biuro@solidhale.pl'

def adres(href):
    """Adres z podglądu HTML na kod PHP z adresem WordPressa."""
    if href.startswith(('http', '#', 'javascript')):
        return None
    if href.startswith('tel:'):
        return "<?php echo esc_attr( sh_tel_href() ); ?>"
    if href.startswith('mailto:'):
        return "mailto:<?php echo esc_attr( antispambot( sh_dane( 'email' ) ) ); ?>"
    m = re.match(r'^([a-z0-9-]+)\.html(#.*)?$', href)
    if not m:
        return None
    s, kotwica = m.group(1), m.group(2) or ''
    if s == 'index':
        sciezka = '/' + kotwica
    elif s.startswith('realizacja-'):
        sciezka = '/realizacje/%s/%s' % (s[len('realizacja-'):], kotwica)
    elif s.startswith('blog-'):
        sciezka = '/blog/%s/%s' % (s[len('blog-'):], kotwica)
    else:
        sciezka = '/%s/%s' % (s, kotwica)
    return "<?php echo esc_url( sh_url( '%s' ) ); ?>" % sciezka

def tekst(html):
    return re.sub(r'\s+', ' ', html.replace('\xa0', ' ')).strip()

def php_str(s):
    return "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"

def main():
    zrodlo, slug = sys.argv[1], sys.argv[2]
    nadpisz = '--nadpisz' in sys.argv
    html = open(zrodlo, encoding='utf-8').read()

    # Treść między nagłówkiem (koniec .stick) a stopką.
    start = html.index('</header>', html.index('<div class="stick"'))
    start = html.index('</div>', start) + len('</div>')
    koniec = html.find('<!-- STOPKA -->')
    if koniec < 0:
        koniec = html.index('<footer')
    tresc = html[start:koniec]

    soup = BeautifulSoup(tresc, 'html.parser')
    pola = []  # (klucz, sekcja, typ, domyślna)
    sekcja = 'hero'  # pierwsza sekcja (komentarz HERO jest przed nagłówkiem)
    licz = {}

    def nowy(typ, dom):
        licz[sekcja] = licz.get(sekcja, 0) + 1
        k = '%s_%02d' % (sekcja, licz[sekcja])
        pola.append((k, sekcja, typ, dom))
        return k

    def obsluz(el):
        if el.name in POMIN:
            return
        if el.name == 'img':
            src = el.get('src', '')
            if el.get('aria-hidden') == 'true' or el.get('alt', None) == '':
                el['src'] = '⟦A:%s⟧' % src.replace('img/', '')
                return
            k = nowy('obraz', src.replace('img/', ''))
            el['src'] = '⟦I:%s⟧' % k
            if el.get('alt'):
                ka = nowy('alt', tekst(el['alt']))
                el['alt'] = '⟦T:%s⟧' % ka
            return
        if el.name == 'a' and el.get('href'):
            a = adres(el['href'])
            if a:
                el['href'] = '⟦H:%s⟧' % len(linki)
                linki.append(a)
        if el.name in ('input', 'textarea', 'select', 'option'):
            return
        dzieci = [c for c in el.children if not isinstance(c, Comment)]
        ma_tekst = any(isinstance(c, NavigableString) and c.strip() for c in dzieci)
        tylko_inline = all(isinstance(c, NavigableString) or c.name in INLINE for c in dzieci)
        if ma_tekst and tylko_inline:
            wn = tekst(el.decode_contents())
            if re.fullmatch(r'\d{1,2}', wn):
                return  # numeracja kart zostaje w szablonie
            if wn in (TEL,):
                el.clear(); el.append('⟦D:telefon⟧'); return
            if wn in (MAIL,):
                el.clear(); el.append('⟦D:email⟧'); return
            k = nowy('html' if '<' in wn else 'tekst', wn)
            el.clear(); el.append('⟦F:%s⟧' % k)
            return
        for c in list(el.children):
            if isinstance(c, NavigableString) and not isinstance(c, Comment):
                if c.strip():
                    k = nowy('tekst', tekst(str(c)))
                    pre = ' ' if c[:1].isspace() else ''
                    post = ' ' if c[-1:].isspace() else ''
                    c.replace_with(pre + '⟦F:%s⟧' % k + post)
            elif isinstance(c, Tag):
                obsluz(c)

    linki = []
    for el in list(soup.children):
        if isinstance(el, Comment):
            sekcja = re.sub(r'[^a-z0-9]+', '_', el.strip().lower().translate(str.maketrans('ąćęłńóśźż', 'acelnoszz'))).strip('_') or 'sekcja'
            continue
        if isinstance(el, Tag):
            obsluz(el)

    out = str(soup)
    out = re.sub(r'\bviewbox=', 'viewBox=', out)
    out = re.sub(r'\bpathlength=', 'pathLength=', out)
    out = re.sub(r'⟦F:([a-z0-9_]+)⟧', r"<?php sh_e( '\1' ); ?>", out)
    out = re.sub(r'⟦T:([a-z0-9_]+)⟧', r"<?php echo esc_attr( sh_pole( '\1' ) ); ?>", out)
    out = re.sub(r'⟦I:([a-z0-9_]+)⟧', r"<?php echo esc_url( sh_obraz( '\1' ) ); ?>", out)
    out = re.sub(r'⟦A:([^⟧]+)⟧', r"<?php echo esc_url( SH_URI . '/assets/img/\1' ); ?>", out)
    out = re.sub(r'⟦D:([a-z]+)⟧', r"<?php echo esc_html( antispambot( sh_dane( '\1' ) ) ); ?>", out)
    out = re.sub(r'⟦H:(\d+)⟧', lambda m: linki[int(m.group(1))], out)
    out = out.replace('action="#"', 'action=""')

    naglowek = ('<?php\n/**\n * Szablon strony „%s” wygenerowany z podglądu HTML (%s) przez narzedzia/html-na-szablon.py.\n'
                ' * Teksty i zdjęcia: tresci/%s.php (domyślne) albo panel, ramka „Treści strony” przy edycji strony.\n */\n'
                "defined( 'ABSPATH' ) || exit;\n?>\n") % (slug, os.path.basename(zrodlo), slug)

    os.makedirs(os.path.join(MOTYW, 'template-parts/strony'), exist_ok=True)
    os.makedirs(os.path.join(MOTYW, 'tresci'), exist_ok=True)
    os.makedirs(os.path.join(MOTYW, 'assets/css/strony'), exist_ok=True)
    cele = {
        'template-parts/strony/%s.php' % slug: naglowek + out.strip() + '\n',
    }
    # Treści domyślne pogrupowane wg sekcji.
    t = ['<?php', '/**', ' * Domyślne treści strony „%s”. Zmiana tutaj albo w panelu (panel ma pierwszeństwo).' % slug,
         ' * Typy: tekst, html (dozwolone <span>, <strong>, <br>), alt (opis zdjęcia), obraz (plik z assets/img lub ID z biblioteki mediów).',
         ' * Twarde spacje dodają się same.', ' */', "defined( 'ABSPATH' ) || exit;", '', 'return array(']
    ost = None
    for k, s, typ, dom in pola:
        if s != ost:
            t.append('\t// %s' % s.replace('_', ' ').upper())
            ost = s
        t.append('\t%s => array( %s, %s ),' % (php_str(k), php_str(typ), php_str(dom)))
    t.append(');')
    cele['tresci/%s.php' % slug] = '\n'.join(t) + '\n'

    # Style strony bez reguł nagłówka, stopki i podstaw (są w main.css).
    m = re.search(r'<style>(.*?)</style>', html, re.S)
    if m:
        wspolne = re.compile(r'^(body|a\{|a:hover|\*\{|\.sh [hp]|\.navl|\.btn-[ydo]|\.lnk|\.cut|\.bp\{|\.stick|\.soc|\.flink|\.burger|\.mnav|\.mextra|\.fld|\.lbl|\.tb-x|\.hdr|\.hcta|\.tbar|@keyframes stk|@supports \(animation-timeline)')
        linie = [l for l in m.group(1).strip().split('\n') if not wspolne.match(l.strip())]
        cele['assets/css/strony/%s.css' % slug] = '/* Style strony „%s” przeniesione z podglądu HTML (%s). */\n' % (slug, os.path.basename(zrodlo)) + '\n'.join(linie) + '\n'

    for p, zaw in cele.items():
        sc = os.path.join(MOTYW, p)
        if os.path.exists(sc) and not nadpisz:
            print('Pomijam (istnieje, użyj --nadpisz):', p)
            continue
        open(sc, 'w', encoding='utf-8').write(zaw)
        print('Zapisano:', p)
    print('Pól:', len(pola))

if __name__ == '__main__':
    main()
