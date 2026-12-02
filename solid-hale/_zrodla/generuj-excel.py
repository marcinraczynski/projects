# -*- coding: utf-8 -*-
"""Arkusz dla klienta: stawki konfiguratora i dane realizacji do uzupełnienia.
Uruchom z folderu solid-hale: python3 _zrodla/generuj-excel.py <ścieżka.xlsx>
Wartości „obecne” = to, co dziś liczy js/konfigurator-logika.js."""
import sys, importlib.util
from openpyxl import Workbook
from openpyxl.styles import Font, PatternFill, Alignment, Border, Side
from openpyxl.worksheet.datavalidation import DataValidation

out = sys.argv[1]
src = open('_zrodla/generuj-podstrony.py', encoding='utf-8').read()
REAL = {}
exec(src[src.index('KAT = {'):src.index('ARR =')], REAL)

F = 'Arial'
H = Font(name=F, bold=True, color='FFFFFF'); HF = PatternFill('solid', fgColor='1F2124')
BLUE = Font(name=F, color='0000FF'); BLACK = Font(name=F); BOLD = Font(name=F, bold=True)
YEL = PatternFill('solid', fgColor='FFF2A8'); GREY = PatternFill('solid', fgColor='F3F3F1')
thin = Side(style='thin', color='D0D0D0'); BRD = Border(top=thin, bottom=thin, left=thin, right=thin)
WRAP = Alignment(wrap_text=True, vertical='top')

wb = Workbook()


def header(ws, row, cols, widths):
    for i, (c, w) in enumerate(zip(cols, widths), 1):
        x = ws.cell(row=row, column=i, value=c); x.font = H; x.fill = HF; x.alignment = Alignment(wrap_text=True, vertical='center')
        ws.column_dimensions[x.column_letter].width = w
    ws.row_dimensions[row].height = 32


def style_all(ws):
    for r in ws.iter_rows():
        for c in r:
            if c.font is None or c.font.name != F:
                c.font = Font(name=F, bold=c.font.bold if c.font else False, color=c.font.color if c.font else None)


# ---------- Instrukcja ----------
ws = wb.active; ws.title = 'Instrukcja'
ws.column_dimensions['A'].width = 4; ws.column_dimensions['B'].width = 110
rows = [
    ('Solid Hale: dane do konfiguratora i realizacji', Font(name=F, bold=True, size=16)),
    ('Ten plik zbiera liczby, na podstawie których konfigurator na stronie liczy szacunek, oraz brakujące dane realizacji. Prosimy o sprawdzenie i poprawienie, a potem odesłanie pliku.', BLACK),
    ('', BLACK),
    ('Jak wypełniać', BOLD),
    ('1. Niebieski tekst = wartość, której strona używa dziś (z projektu). Nie trzeba jej zmieniać.', BLACK),
    ('2. Żółte pole = miejsce na Państwa poprawkę. Wpisują Państwo tylko to, co ma być inaczej. Puste żółte pole oznacza: zostaje jak jest.', BLACK),
    ('3. Kolumna „Uwagi” jest na komentarze, np. „zależy od dostawcy bram” albo „to liczymy inaczej, zadzwonię”.', BLACK),
    ('4. Arkusz „Test wyceny” liczy przykładową halę na stawkach po poprawkach. Można tam zmieniać wymiary i porównać wynik z własną kalkulacją.', BLACK),
    ('5. Wszystkie kwoty są netto w złotych.', BLACK),
    ('', BLACK),
    ('Arkusze', BOLD),
    ('Stawki: ceny za m², bramy, okna, dopłaty, widełki, dopłaty za lokalizację.', BLACK),
    ('Przeznaczenia: domyślne ustawienia hali po wyborze przeznaczenia (magazyn, warsztat, produkcja...).', BLACK),
    ('Warianty: trzy gotowe przykłady pokazywane na stronie.', BLACK),
    ('Test wyceny: przykładowa hala policzona tak, jak robi to strona.', BLACK),
    ('Realizacje: dane 13 realizacji na stronie. Żółte pola są dziś puste i na stronie widać „do uzupełnienia”.', BLACK),
    ('', BLACK),
    ('Szacunek na stronie jest orientacyjny i to jest tam wyraźnie napisane. Chodzi o to, żeby widełki były realne dla typowej hali.', Font(name=F, italic=True, color='55595E')),
]
for i, (t, f) in enumerate(rows, 2):
    c = ws.cell(row=i, column=2, value=t); c.font = f; c.alignment = Alignment(wrap_text=True, vertical='top')
c = ws.cell(row=21, column=2, value='Przykład: pole do uzupełnienia'); c.fill = YEL; c.font = BLACK
c = ws.cell(row=22, column=2, value='Przykład: wartość używana dziś na stronie'); c.font = BLUE

# ---------- Stawki ----------
st = wb.create_sheet('Stawki')
header(st, 1, ['Grupa', 'Parametr', 'Jednostka', 'Wartość dziś', 'Państwa wartość', 'Używana w teście', 'Uwagi'], [16, 52, 12, 14, 16, 16, 44])
ST = [
    ('Hala', 'Hala ciepła (płyta warstwowa), cena bazowa', 'zł/m²', 880, 'K_CIEPLA'),
    ('Hala', 'Hala zimna (blacha trapezowa), cena bazowa', 'zł/m²', 680, 'K_ZIMNA'),
    ('Wielkość', 'Mnożnik: hala poniżej 300 m²', 'x', 1.15, 'M_300'),
    ('Wielkość', 'Mnożnik: 300 do 499 m²', 'x', 1.06, 'M_500'),
    ('Wielkość', 'Mnożnik: 500 do 999 m²', 'x', 1.00, 'M_1000'),
    ('Wielkość', 'Mnożnik: 1000 do 1999 m²', 'x', 0.94, 'M_2000'),
    ('Wielkość', 'Mnożnik: 2000 m² i więcej', 'x', 0.90, 'M_MAX'),
    ('Wysokość', 'Dopłata za każdy metr powyżej 6 m w okapie', '%', 0.04, 'H_UP'),
    ('Wysokość', 'Obniżka za każdy metr poniżej 6 m', '%', 0.02, 'H_DOWN'),
    ('Posadzka', 'Posadzka przemysłowa zamiast betonowej, dopłata', 'zł/m²', 90, 'POSADZKA'),
    ('Bramy', 'Brama segmentowa 3 × 3 m z napędem', 'zł/szt.', 9000, 'B33'),
    ('Bramy', 'Brama segmentowa 4 × 4 m z napędem', 'zł/szt.', 13500, 'B44'),
    ('Bramy', 'Brama segmentowa 5 × 5 m z napędem', 'zł/szt.', 19000, 'B55'),
    ('Stolarka', 'Drzwi (pierwsze w cenie), każde kolejne', 'zł/szt.', 3500, 'DRZWI'),
    ('Stolarka', 'Okno', 'zł/szt.', 2500, 'OKNO'),
    ('Dach', 'Świetliki dachowe', 'zł/m² hali', 35, 'SWIETLIKI'),
    ('Zaplecze', 'Zaplecze socjalne lub biuro w bryle hali', 'zł/m² zaplecza', 2800, 'ZAPLECZE'),
    ('Widełki', 'Dolna granica szacunku (wynik × (1 − x))', '%', 0.08, 'W_DOL'),
    ('Widełki', 'Górna granica szacunku (wynik × (1 + x))', '%', 0.12, 'W_GORA'),
    ('Pod klucz', '„Zaprojektuj i wybuduj”: od', 'zł/m²', 2500, 'DIB_OD'),
    ('Pod klucz', '„Zaprojektuj i wybuduj”: do', 'zł/m²', 3200, 'DIB_DO'),
    ('Progi', 'Poniżej tej powierzchni: „wyceniamy indywidualnie”', 'm²', 200, 'MIN_M2'),
]
for z, p in [('0', 0), ('1', .05), ('2', .02), ('3', .05), ('4', .04), ('5', .05), ('6', .04), ('7', .05), ('8', .04), ('9', .02)]:
    ST.append(('Lokalizacja', 'Kod pocztowy zaczyna się od %s: dopłata (strefa śniegowa, dojazd)' % z, '%', p, 'LOK' + z))
ST += [
    ('Zakresy', 'Szerokość hali: min / max w konfiguratorze', 'm', '8 / 40', None),
    ('Zakresy', 'Długość hali: min / max', 'm', '10 / 120', None),
    ('Zakresy', 'Wysokość w okapie: min / max', 'm', '4 / 12', None),
    ('Zakresy', 'Liczba bram: max', 'szt.', 12, None),
    ('Zakresy', 'Zaplecze: max', 'm²', 120, None),
]
REF = {}
for i, (g, p, u, v, key) in enumerate(ST, 2):
    st.cell(row=i, column=1, value=g).font = BLACK
    st.cell(row=i, column=2, value=p).font = BLACK
    st.cell(row=i, column=3, value=u).font = BLACK
    c = st.cell(row=i, column=4, value=v); c.font = BLUE
    e = st.cell(row=i, column=5); e.fill = YEL
    if key:
        f = st.cell(row=i, column=6, value='=IF(E%d="",D%d,E%d)' % (i, i, i)); f.font = BLACK
        REF[key] = "Stawki!$F$%d" % i
        fmt = '0%' if u == '%' else ('0.00' if u == 'x' else '#,##0')
        for col in (4, 5, 6):
            st.cell(row=i, column=col).number_format = fmt
    st.cell(row=i, column=7).fill = YEL
    for col in range(1, 8):
        st.cell(row=i, column=col).border = BRD
st.freeze_panes = 'A2'
n = len(ST) + 3
st.cell(row=n, column=2, value='Źródło wartości „dziś”: logika konfiguratora z projektu (js/konfigurator-logika.js). Kwoty netto.').font = Font(name=F, italic=True, color='55595E')

# ---------- Przeznaczenia ----------
pz = wb.create_sheet('Przeznaczenia')
header(pz, 1, ['Przeznaczenie', 'Opis na kafelku', 'Obudowa', 'Wysokość (m)', 'Bramy (szt.)', 'Rozmiar bramy', 'Posadzka', 'Zaplecze (m²)', 'Poprawki', 'Uwagi'], [22, 30, 12, 13, 12, 14, 14, 13, 30, 30])
USES = [('Magazyn', 'Składowanie, logistyka', 'ciepła', 7, 2, '4 × 4', 'betonowa', 0),
        ('Warsztat lub serwis', 'Pierwsza własna hala firmy', 'ciepła', 6, 1, '4 × 4', 'przemysłowa', 30),
        ('Produkcja', 'Maszyny, linie, suwnice', 'ciepła', 7, 2, '5 × 5', 'przemysłowa', 40),
        ('Hala rolnicza', 'Maszyny, nawozy, zboże', 'zimna', 6, 2, '5 × 5', 'betonowa', 0),
        ('Pod wynajem', 'Moduły dla najemców', 'ciepła', 7, 4, '4 × 4', 'przemysłowa', 0),
        ('Inne', 'Opiszesz w uwagach', '(bez zmian)', None, None, None, None, None)]
for i, r in enumerate(USES, 2):
    for j, v in enumerate(r, 1):
        c = pz.cell(row=i, column=j, value=v); c.font = BLUE if j > 1 else BOLD; c.border = BRD
    for j in (9, 10):
        c = pz.cell(row=i, column=j); c.fill = YEL; c.border = BRD

# ---------- Warianty ----------
wa = wb.create_sheet('Warianty')
header(wa, 1, ['Wariant', 'Szer. (m)', 'Dł. (m)', 'Wys. (m)', 'Obudowa', 'Bramy', 'Posadzka', 'Zaplecze (m²)', 'Okna', 'Poprawki', 'Uwagi'], [24, 10, 10, 10, 12, 16, 14, 13, 8, 30, 30])
for i, r in enumerate([('Magazyn na nawozy', 20, 20, 6, 'zimna', '2 × 5 × 5 m', 'betonowa', 0, 0),
                       ('Warsztat z zapleczem', 20, 25, 6, 'ciepła', '2 × 4 × 4 m', 'przemysłowa', 30, 4),
                       ('Magazyn pod wynajem', 30, 40, 7, 'ciepła', '4 × 4 × 4 m', 'przemysłowa', 0, 0)], 2):
    for j, v in enumerate(r, 1):
        c = wa.cell(row=i, column=j, value=v); c.font = BLUE if j > 1 else BOLD; c.border = BRD
    for j in (10, 11):
        c = wa.cell(row=i, column=j); c.fill = YEL; c.border = BRD

# ---------- Test wyceny ----------
t = wb.create_sheet('Test wyceny')
t.column_dimensions['A'].width = 46; t.column_dimensions['B'].width = 18; t.column_dimensions['C'].width = 50
t['A1'] = 'Test wyceny: hala w standardzie'; t['A1'].font = Font(name=F, bold=True, size=14)
t['A2'] = 'Zmieniaj żółte pola. Wynik liczy się tak jak na stronie, na stawkach z kolumny „Używana w teście”.'; t['A2'].font = Font(name=F, italic=True, color='55595E')
inp = [('Szerokość (m)', 20), ('Długość (m)', 30), ('Wysokość w okapie (m)', 7), ('Obudowa (ciepła / zimna)', 'ciepła'),
       ('Posadzka (betonowa / przemysłowa)', 'betonowa'), ('Liczba bram', 2), ('Rozmiar bramy (3x3 / 4x4 / 5x5)', '4x4'),
       ('Liczba drzwi', 1), ('Liczba okien', 2), ('Świetliki (tak / nie)', 'nie'), ('Zaplecze (m²)', 0), ('Pierwsza cyfra kodu pocztowego (0-9, puste = brak)', 0)]
for i, (k, v) in enumerate(inp, 4):
    t.cell(row=i, column=1, value=k).font = BLACK
    c = t.cell(row=i, column=2, value=v); c.fill = YEL; c.font = BLUE; c.border = BRD
dv = DataValidation(type='list', formula1='"ciepła,zimna"'); t.add_data_validation(dv); dv.add('B7')
dv = DataValidation(type='list', formula1='"betonowa,przemysłowa"'); t.add_data_validation(dv); dv.add('B8')
dv = DataValidation(type='list', formula1='"3x3,4x4,5x5"'); t.add_data_validation(dv); dv.add('B10')
dv = DataValidation(type='list', formula1='"tak,nie"'); t.add_data_validation(dv); dv.add('B13')
R = REF
lok = 'IF(B15="",0,CHOOSE(B15+1,%s))' % ','.join(R['LOK%d' % d] for d in range(10))
calc = [
    ('Powierzchnia (m²)', '=B4*B5', '#,##0'),
    ('Cena bazowa (zł/m²)', '=IF(B7="zimna",%s,%s)' % (R['K_ZIMNA'], R['K_CIEPLA']), '#,##0'),
    ('Mnożnik wielkości', '=IF(B17<300,%s,IF(B17<500,%s,IF(B17<1000,%s,IF(B17<2000,%s,%s))))' % (R['M_300'], R['M_500'], R['M_1000'], R['M_2000'], R['M_MAX']), '0.00'),
    ('Mnożnik wysokości', '=1+IF(B6>6,(B6-6)*%s,(B6-6)*%s)' % (R['H_UP'], R['H_DOWN']), '0.00'),
    ('Hala (konstrukcja, obudowa, fundamenty)', '=B17*B18*B19*B20', '#,##0'),
    ('Posadzka przemysłowa', '=IF(B8="przemysłowa",B17*%s,0)' % R['POSADZKA'], '#,##0'),
    ('Bramy', '=B9*IF(B10="3x3",%s,IF(B10="5x5",%s,%s))' % (R['B33'], R['B55'], R['B44']), '#,##0'),
    ('Drzwi (pierwsze w cenie)', '=MAX(0,B11-1)*%s' % R['DRZWI'], '#,##0'),
    ('Okna', '=B12*%s' % R['OKNO'], '#,##0'),
    ('Świetliki', '=IF(B13="tak",B17*%s,0)' % R['SWIETLIKI'], '#,##0'),
    ('Zaplecze', '=B14*%s' % R['ZAPLECZE'], '#,##0'),
    ('Dopłata za lokalizację', '=SUM(B21:B27)*' + lok, '#,##0'),
    ('Razem (środek)', '=SUM(B21:B28)', '#,##0'),
    ('Szacunek OD (netto)', '=B29*(1-%s)' % R['W_DOL'], '#,##0'),
    ('Szacunek DO (netto)', '=B29*(1+%s)' % R['W_GORA'], '#,##0'),
    ('Cena za m² od / do', '=ROUND(B30/B17,0)&" - "&ROUND(B31/B17,0)&" zł/m²"', None),
    ('„Zaprojektuj i wybuduj” od (netto)', '=B17*%s*(1+%s)' % (R['DIB_OD'], lok), '#,##0'),
    ('„Zaprojektuj i wybuduj” do (netto)', '=B17*%s*(1+%s)' % (R['DIB_DO'], lok), '#,##0'),
]
for i, (k, f, fmt) in enumerate(calc, 17):
    t.cell(row=i, column=1, value=k).font = BOLD if 'Szacunek' in k else BLACK
    c = t.cell(row=i, column=2, value=f); c.font = BOLD if 'Szacunek' in k else BLACK; c.border = BRD
    if fmt: c.number_format = fmt
t['C30'] = 'Na stronie zaokrąglone do 10 tys. zł'; t['C30'].font = Font(name=F, italic=True, color='55595E')
t['C17'] = 'Poniżej progu z arkusza Stawki strona pokazuje „wyceniamy indywidualnie”'; t['C17'].font = Font(name=F, italic=True, color='55595E')

# ---------- Realizacje ----------
rz = wb.create_sheet('Realizacje')
cols = ['Nazwa na stronie', 'Kategoria', 'Krótki opis (na karcie)', 'Lokalizacja', 'Powierzchnia (m²)', 'Rok realizacji', 'Rodzaj', 'Obudowa', 'Wyposażenie', 'Zakres prac', 'Opis inwestycji (2-4 zdania)', 'Zdjęcia: link do folderu', 'Czy klient zgadza się na publikację nazwy?', 'Uwagi']
header(rz, 1, cols, [24, 13, 32, 18, 14, 12, 26, 20, 26, 24, 50, 28, 18, 28])
for i, r in enumerate(REAL['REALIZACJE'], 2):
    vals = [r['nazwa'], r['kat'], r['krotko'], r['lok'], r['pow'], r['rok'], r['rodzaj'], r['obudowa'], r['wypos'], None, r.get('opis'), None, None, None]
    for j, v in enumerate(vals, 1):
        c = rz.cell(row=i, column=j, value=v); c.border = BRD; c.alignment = WRAP
        if v in (None, ''):
            c.fill = YEL; c.font = BLACK
        else:
            c.font = BLUE if j > 1 else BOLD
    rz.row_dimensions[i].height = 48
rz.freeze_panes = 'B2'
rz.cell(row=len(REAL['REALIZACJE']) + 3, column=1, value='Niebieskie = dziś na stronie (można poprawić, nadpisując). Żółte = brak, na stronie widać „do uzupełnienia”. Zdjęcia: najlepiej 6-10 na realizację (dron, front, wnętrze, detale).').font = Font(name=F, italic=True, color='55595E')

wb.save(out)
print('zapisano', out)
