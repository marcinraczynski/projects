#!/usr/bin/env python3
"""
Eksportuje dane realizacji i wpisów bloga z generatorów podglądu (_zrodla/generuj-podstrony.py,
_zrodla/generuj-blog.py) do JSON w motywie: solid-hale/dane-startowe/{realizacje,wpisy}.json.
Z tych plików motyw importuje treści startowe (Narzędzia > Solid Hale: treści startowe).

Użycie: python3 narzedzia/eksport-danych.py
"""
import json, os, re

TU = os.path.dirname(os.path.abspath(__file__))
ZR = os.path.join(TU, '..', '..', '_zrodla')
CEL = os.path.join(TU, '..', 'solid-hale', 'dane-startowe')


def wytnij(plik, od, do):
    s = open(os.path.join(ZR, plik), encoding='utf-8').read()
    ns = {}
    exec(s[s.index(od):s.index(do)], ns)
    return ns


def adres(h):
    """konfigurator.html#x -> /konfigurator/#x, blog-x.html -> /blog/x/, realizacja-x.html -> /realizacje/x/."""
    def z(m):
        s, k = m.group(1), m.group(2) or ''
        if s == 'index':
            return '/' + k
        if s.startswith('realizacja-'):
            return '/realizacje/%s/%s' % (s[11:], k)
        if s.startswith('blog-'):
            return '/blog/%s/%s' % (s[5:], k)
        return '/%s/%s' % (s, k)
    return re.sub(r'\b([a-z0-9-]+)\.html(#[a-z0-9-]+)?', z, h)


def czysc(t):
    return adres(t.replace('&nbsp;', ' ').replace('\xa0', ' ')) if isinstance(t, str) else t


# Realizacje
ns = wytnij('generuj-podstrony.py', 'KAT = {', 'ARR = ')
real = []
for i, r in enumerate(ns['REALIZACJE']):
    real.append({
        'slug': r['slug'], 'nazwa': r['nazwa'], 'rodzaj_hali': ns['KAT'][r['kat']][1], 'krotko': r['krotko'],
        'opis': r.get('opis') or '', 'lokalizacja': r['lok'] or '', 'powierzchnia': r['pow'] or '', 'rok': r['rok'] or '',
        'rodzaj': r['rodzaj'] or '', 'obudowa': r['obudowa'] or '', 'wyposazenie': r['wypos'] or '',
        'uzycie': r.get('uzycie', ns['KAT'][r['kat']][3]),
        'opinia': r['opinia'][0] if r.get('opinia') else '', 'opinia_autor': r['opinia'][1] if r.get('opinia') else '',
        'zdjecia': [{'plik': f, 'alt': a} for f, a in r['zdj']], 'kolejnosc': i + 1,
    })

# Blog
ns = wytnij('generuj-blog.py', 'WPISY = [', '# ---------- pomocnicze')
wpisy = []
for i, w in enumerate(ns['WPISY']):
    bloki = []
    for k, x in w['tresc']:
        if k == 'ul':
            x = [czysc(a) for a in x]
        elif k == 'cta':
            x = [czysc(a) for a in x]
        else:
            x = czysc(x)
        bloki.append([k, x])
    wpisy.append({
        'slug': w['slug'], 'tytul': czysc(w['tytul']), 'kategoria': w['kat'], 'zdjecie': w['img'], 'alt': w['alt'],
        'seo_title': czysc(w['seo_title']), 'seo_desc': czysc(w['seo_desc']), 'lead': czysc(w['lead']),
        'odp': czysc(w['odp']), 'odp_link': czysc(w['odp_cta'][0]), 'odp_przycisk': w['odp_cta'][1],
        'tresc': bloki, 'faq': [[czysc(q), czysc(a)] for q, a in w['faq']],
        'cta': [czysc(a) for a in w['cta']], 'kolejnosc': i + 1,
    })

os.makedirs(CEL, exist_ok=True)
for n, d in (('realizacje', real), ('wpisy', wpisy)):
    json.dump(d, open(os.path.join(CEL, n + '.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    print('Zapisano dane-startowe/%s.json (%d)' % (n, len(d)))
