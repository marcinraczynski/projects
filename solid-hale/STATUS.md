# Solid Hale: status prac

Gałąź robocza: `solid-hale/front-klikalny` (etap 1.9: `claude/project-thread-u6dmsi`). Plan całości: `PLAN.md`.

## Zrobione

- [x] Etap 1.1: plan i status w repo.
- [x] Etap 1.2: 14 stron z paczki + zdjęcia, noindex na każdej. Źródła (spec konfiguratora, logika, założenia WP) w `_zrodla/`.
- [x] Etap 1.3: wspólny pasek górny i nagłówek z menu mobilnym na wszystkich stronach (`css/front.css`), bieżąca strona podświetlona w menu.
- [x] Etap 1.4: linki „#” podpięte (menu, stopka, CTA, rodzaje hal, karty realizacji, mapa Google). Celowo zostają „#”: Blog, Polityka prywatności, Polityka cookies, Facebook, Instagram (brak adresów, do uzupełnienia).
- [x] Etap 1.5: filtr kategorii na stronie Realizacje (`js/realizacje.js`), adres `realizacje.html#magazynowe` otwiera z filtrem; podstrony rodzajów linkują z filtrem.
- [x] Etap 1.6: konfigurator działa (`konfigurator.html`): logika 1:1 z projektu (`js/konfigurator-logika.js`), silnik szablonu `js/dc-lite.js`, start `js/konfigurator.js`. Wysyłka tylko symulowana. Adresy: `#wariant-1..3`, `#magazyn`, `#warsztat`, `#produkcja`, `#rolnicza`, `#wynajem` (linkowane ze strony głównej i podstron rodzajów).
- [x] Etap 1.7: przegląd 390 / 820 / 1440 px: brak poziomego przewijania i błędów JS na wszystkich 14 stronach.

- [x] Etap 1.8: front zmergowany, podgląd na GitHub Pages.
- [x] Etap 1.9: domknięcie przed pokazaniem klientowi:
  - 13 podstron realizacji z jednego szablonu (`realizacja-<slug>.html`: galeria, lokalizacja, powierzchnia, typ, rok, opis, CTA do konfiguratora z właściwym przeznaczeniem, „Zobacz też”, poprzednia/następna). Karty na liście, głównej i podstronach rodzajów linkują do nich. Braki oznaczone żółtą etykietą „do uzupełnienia” (klasa `.tbd`).
  - Generator: `python3 _zrodla/generuj-podstrony.py` (dane realizacji w liście `REALIZACJE`, po zmianie danych uruchomić ponownie). Buduje też `kariera.html`, `blog.html`, `polityka-prywatnosci.html`, `dziekujemy.html`, `404.html`.
  - Formularze (13 stron): walidacja (imię, telefon lub e-mail, zgoda) i przejście na `dziekujemy.html` (`js/formularz.js`). Nic nie jest wysyłane.
  - Zgoda RODO linkuje do `polityka-prywatnosci.html` (szablon, treść od klienta). Linki w stopce do polityk i social zostają „#”.
  - Kariera: kotwica `o-nas.html#kariera`, strona `kariera.html` z ofertą (obowiązki, wymagania, oferta do uzupełnienia), „Oferty pracy” w stopce prowadzą tam.
  - Strona główna: kafelki „Czego potrzebujesz?” klikalne, „Dalej” przenosi wybór (`konfigurator.html#standard | #pod-klucz | #nie-wiem`).
  - Konfigurator na telefonie: rysunek i szacunek nad krokiem.
  - Przegląd działów: na głównej kafelek „Hale produkcyjne” prowadził do kariery, a „Hale rolnicze” do wiat (poprawione); gotowe warianty na ofercie i podstronach rodzajów otwierają konfigurator z wariantem; przyciski konfiguratora na podstronach rodzajów z przeznaczeniem; stopka „Oferta” z kotwicami sekcji; „Blog” prowadzi do szablonu `blog.html`; poziome przewijanie tabeli na `hale-stalowe.html` (telefon) usunięte; tekst w polu „Wiadomość” zamieniony na podpowiedź.
  - Arkusz dla klienta: `_zrodla/generuj-excel.py` (stawki konfiguratora, przeznaczenia, warianty, test wyceny liczący jak strona, dane realizacji). Gotowy plik w plikach projektu: `solid-hale/Solid Hale - dane konfiguratora i realizacji.xlsx`.

- [x] Etap 1.10: social media i polityka (gałąź `claude/project-thread-o0kwkk`):
  - Facebook (`facebook.com/SolidHaleStalowe/`) i Instagram (`instagram.com/solid_hale/`) podpięte na wszystkich stronach (pasek górny, stopka, Kontakt), otwierają się w nowej karcie.
  - Jedna strona „Polityka prywatności i cookies” (`polityka-prywatnosci.html`, treść w `_zrodla/polityka-tresc.html`) scalona z obu obecnych polityk ze solidhale.pl. Osobny link „Polityka cookies” usunięty ze stopek, zgody w formularzach linkują do nowej strony. Wersja robocza, do zatwierdzenia przez klienta lub prawnika.
  - `POLITYKA-DO-AKTUALIZACJI.md`: co zmienić w polityce pod narzędzia nowej strony. `STARA-STRONA-POROWNANIE.md`: różnice w danych i treści do wzięcia ze starej strony (bez zmian na froncie).
  - Podstrony realizacji: góra bez tabelki z danymi (tytuł, krótki opis, rodzaj hali i miejscowość w jednej linii). Dane zostają w liście pod opisem.
- [x] Etap 1.11: blog (gałąź `claude/project-thread-d4zvcj`):
  - „Blog” tylko w pasku górnym i stopce (z menu głównego usunięty na prośbę Marcina: blog jest pod SEO i leady, nie do czytania).
  - Lista `blog.html` (wyróżniony pierwszy wpis, karty z kategorią i czasem czytania) i szablon wpisu `blog-<slug>.html` (hero, zdjęcie, spis treści, boczna karta konfiguratora, CTA w treści i na końcu, „Czytaj też”).
  - Trzy przykładowe wpisy (do zatwierdzenia przez klienta, na stronie bez oznaczenia na prośbę Marcina), bez cen: „Od czego zależy koszt hali stalowej” (Poradnik, CTA `#standard`), „Pozwolenie na budowę hali: od czego zacząć” (Formalności, CTA `#pod-klucz`), „Hala ciepła czy zimna: jak wybrać obudowę” (Technologia, CTA `#nie-wiem`).
  - Generator: `python3 _zrodla/generuj-blog.py` (treść w liście `WPISY`, twarde spacje automatycznie), style w `css/blog.css`. `generuj-podstrony.py` już nie buduje bloga.
  - Poprawki: wyróżniony wpis ze zdjęciem na szerokość kolumny siatki, lista na białym tle, margines nad zdjęciem we wpisie.
  - Wpisy pod SEO i wyszukiwarki AI: krótka odpowiedź na początku z przyciskiem do konfiguratora, nagłówki jako pytania, FAQ na końcu, meta title i description, dane strukturalne Article, FAQPage, BreadcrumbList (lista: Blog). Cel docelowy całej strony: sekcja „Strona przyjazna AI i SEO” w `PLAN.md`.
  - Kolejne tematy (do ustalenia): realizacje od kuchni, pytania klientów, zgodnie z cyklami social media.

- [x] Etap 1.11: archiwum starej strony solidhale.pl (`archiwum-stara-strona/`, stan na 2.12.2026): pełna mapa 94 adresów z title, meta description, H1 i propozycją 301 (`mapa-url-seo.md`), treści oferty, realizacji (z adresami 386 zdjęć), bloga (29 wpisów), FAQ, opinie, oferta pracy, dane firmy i teksty prawne. Zdjęcia nie są pobrane, tylko adresy.
- [x] Etap 1.12: kafle realizacji i lekkie animacje (gałąź `claude/project-thread-77uh27`):
  - Kafle realizacji: tekst pod zdjęciem ma margines 20/22 px (lista Realizacje i „Zobacz też”, generator `generuj-podstrony.py`), w hover biały box z cieniem nie jest już przyklejony do krawędzi.
  - Animacje (`css/front.css` na końcu, `js/front.js`): pojawianie się kart, nagłówków i zdjęć przy przewijaniu (IntersectionObserver, tylko poniżej pierwszego ekranu), liczniki w pasku liczb (główna, O nas, klasa `.stats`), rysowane linie kroków realizacji, żółta linia u dołu kart przy hover, przesunięcie strzałek w przyciskach, karty po zmianie filtra realizacji, płynne przejście między krokami konfiguratora (`js/konfigurator.js`, Web Animations API). Wszystko wyłączone przy prefers-reduced-motion.
  - Lighthouse przed i po bez zmian (różnice w granicach szumu). Do zrobienia przy WordPressie: zdjęcia w WebP i mniejszych rozmiarach (LCP na telefonie ok. 11-15 s na lokalnym serwerze, zdjęcia 400-500 KB) oraz fonty hostowane lokalnie (CLS 0,05-0,18 na desktopie od podmiany fontów Google).

- [x] Faza 2, etap 1: motyw WordPress, szkielet (gałąź `claude/project-thread-0us7nx`):
  - Folder `wordpress/solid-hale/` (motyw) i `wordpress/playground/blueprint.json` (podgląd w WordPress Playground). Podgląd HTML bez zmian.
  - Nagłówek z paskiem górnym, menu mobilnym (bez JS) i przyciskiem „Wyceń halę”, stopka z trzema kolumnami. Wymiary i kolory jak w podglądzie (sprawdzone pomiarem na 1440 i 390 px).
  - Dane firmy i teksty przycisków w Wygląd > Dostosuj > Dane firmy, menu w Wygląd > Menu (z linkami zapasowymi jak w podglądzie).
  - Fonty lokalnie, filtr twardych spacji, szablony: strona, wpis, lista, 404 (jak `404.html`).
  - Opis w `wordpress/README.md`, decyzje w `CONTEXT.md`.

- [x] Faza 2, etap 2: strona główna i podstrony w motywie WP (gałąź `claude/project-thread-0us7nx`):
  - Narzędzie `wordpress/narzedzia/html-na-szablon.py`: układ strony z podglądu do `template-parts/strony/<slug>.php`, teksty i zdjęcia do `tresci/<slug>.php`, style do `assets/css/strony/<slug>.css`.
  - Ramka „Treści strony” w panelu: każde pole można nadpisać, zdjęcia z biblioteki mediów, puste = domyślne.
  - 2a strona główna, 2b oferta, hale stalowe, 7 rodzajów hal, 2c o nas, kontakt, kariera, dziękujemy, polityka (edytor). Wysokości wszystkich sekcji na 1440 px identyczne z podglądem, na 390 px różnica 4 px (pasek górny jak na stronie głównej).
  - Formularze: na razie walidacja i przejście na „Dziękujemy”, jak w podglądzie.

- [x] Poprawki po przeglądzie na telefonie (4.12.2026, podgląd i motyw WP 0.6.4):
  - O nas: zamiast żółtego paska pod zdjęciem grupowym lekkie tagi na zdjęciu (Polska stal, Własna prefabrykacja, Własne ekipy). W WP pole „kim_jestesmy_03”, tagi oddzielone przecinkami.
  - Strona główna, Jak pracujemy: żółta linia etapu ładuje się po najechaniu, na telefonie przy przewijaniu.
  - Formularze: pole wiadomości wypełnia wolne miejsce pod przyciskiem.
  - Telefon: skrócone nagłówki w porównaniu zakresu (Standard, Pod klucz), pasek rodzajów hal przewijany w poziomie, poprawione prawe marginesy (siatki z minmax), statystyki na O nas (2 x 2) i w Realizacjach (wiersze), odstępy w bocznej kolumnie Kontaktu (brakujące domknięcie znacznika).

- [x] Awatary handlowców: żółty obrys biegnie też wzdłuż ściętego rogu (4.12.2026, WP 0.6.5).

- [x] Dane z arkusza klienta (9.12.2026, gałąź `claude/project-thread-9sqfrb`):
  - Konfigurator (podgląd i WP): bramy 3 × 3,5 / 4 × 4,5 / 5 × 5 m, drzwi 3000 zł, okno PCV 2 × 1 m 2000 zł, świetliki 50 zł/m², zaplecze socjalne 1000 zł/m² (30-60 m², bez instalacji), dach jednospadowy +7,5%, limity: szerokość 10-30 m, długość 20-70 m, wysokość 4-10 m, drzwi 1-12, wycena indywidualna poniżej 300 m². Bez wyboru posadzki (w standardzie poza ceną, w „Zaprojektuj i wybuduj” w cenie). Lokalizacja bez wpływu na cenę (kod pocztowy tylko dla doradcy). Bez stawek na kafelkach obudowy. Puste pola obowiązkowe podświetlane. Nowe przeznaczenia i kolejność, warianty: Hala rolnicza 20 × 40, Warsztat 15 × 30, Magazyn pod wynajem 20 × 50. Stawki w obiektach `LIM` i `RATE` w `konfigurator-logika.js`.
  - Strony: tabela na Hale stalowe (bez kolumny Posadzka), bloki ustawień startowych i karty wariantów na podstronach rodzajów, linki wariantów na głównej i Ofercie.
  - Realizacje: lokalizacja, powierzchnia, rok, obudowa, wyposażenie, zakres prac dla 13 realizacji (podstrony, `generuj-podstrony.py`, `wordpress/solid-hale/dane-startowe/realizacje.json` z polem `zakres`). Gama: „Hala magazynowo-usługowa z biurem”.
  - Teksty: „Opiekun klienta” zamiast „Handlowiec”, „Wybrane realizacje”, 200+ hal.
  - Czeka na klienta: stawki bazowe 880/680 i mnożnik metrażu (10.12), zdjęcia i opisy realizacji, dwie nowe realizacje (wiata Mszczonów, przechowalnia owoców Lasotka).
  - Uwaga: `_zrodla/generuj-podstrony.py` na `main` nie działa (błąd formatowania `%` w szablonie realizacji), dlatego strony realizacji poprawione bezpośrednio.

## Następny krok

- [ ] Pokazanie klientowi, zebranie danych (arkusz xlsx), akceptacja frontu.
- [x] Faza 2, etap 3: realizacje i blog w motywie WP:
  - Typ treści „Realizacje” (`inc/realizacje.php`): rodzaj hali, dane (lokalizacja, powierzchnia, rok, obudowa, wyposażenie, zakres prac, opinia), galeria z biblioteki mediów, wyróżniona na liście. Lista `/realizacje/` z filtrem i licznikami liczonymi z bazy, strona realizacji `/realizacje/<slug>/` jak w podglądzie (puste dane pokazują „do uzupełnienia”).
  - Blog (`inc/blog.php`, `home.php`, `single.php`): lista z kategoriami, wpis z krótką odpowiedzią, spisem treści z nagłówków H2, FAQ, ramką konfiguratora, „Czytaj też” i CTA. Ramka „Wpis: krótka odpowiedź, FAQ, wezwanie do działania, SEO”. Tytuł SEO, opis i dane strukturalne (Article, FAQPage, BreadcrumbList), wyłączane, gdy działa wtyczka SEO.
  - Import treści startowych (`inc/import.php`, Narzędzia > Solid Hale: treści startowe): 13 realizacji i 3 wpisy ze zdjęciami, dane w `dane-startowe/*.json` (z podglądu przez `narzedzia/eksport-danych.py`).
  - Test w Playground: lista realizacji, realizacje i blog o tej samej wysokości sekcji co podgląd na 1440 px (lista wpisów i wpis różnią się o 5 px, bo zamiast żółtego „data” jest prawdziwa data), brak błędów PHP i JS.

- [x] Faza 2, etap 5: integracje w motywie WP (`inc/integracje.php`, `assets/js/zgody.js`, opis w `wordpress/INTEGRACJE.md`):
  - Baner zgód w stylu strony (niezbędne, funkcjonalne, analityczne, marketingowe), „Tylko niezbędne” i „Akceptuję wszystkie” na pierwszym ekranie, ustawienia szczegółowe, zmiana zgody w stopce („Ustawienia cookies”). Google Consent Mode v2.
  - Google Tag Manager, a bez GTM: GA4, Google Ads (z konwersją po wysłaniu zapytania), Meta Pixel (Lead po wysłaniu). Pixel i czat ładują się dopiero po zgodzie.
  - Chatbase: czat po zgodzie na funkcjonalne. Instrukcja dla asystenta (prowadzi do konfiguratora, zapytania przez formularz) w `wordpress/INTEGRACJE.md`.
  - Wszystko wpisuje się w Wygląd > Dostosuj > Integracje i zgody. Puste pole = wyłączone, baner pokazuje się sam po wpisaniu identyfikatora.
  - Test w Playground z testowymi identyfikatorami (1440 i 390 px): przed zgodą nie ładuje się Pixel ani czat, po akceptacji ładują się, zgoda trafia do Consent Mode i `dataLayer`, wybór pamiętany po przeładowaniu, brak błędów JS.

- [x] Zdjęcia zespołu od klienta (4.12.2026, gałąź `claude/project-thread-28p5dg`):
  - 7 portretów (WebP + JPG, 600x800 i awatary 320x320) w `img/zespol/` i `wordpress/solid-hale/assets/img/zespol/`, alt po polsku. Źródła: `Solid Hale/zdjecia_solid` na dysku Marcina.
  - Blok „Porozmawiaj z handlowcem” (Rafał Prasuła, Sebastian Jaskuła) przy formularzu na 30 stronach podglądu, na Kontakcie karta w bocznej kolumnie. Styl w `css/front.css` (klasy `.hdl`, `.zsp-*`).
  - O nas: nowa sekcja „Zespół” (7 osób, handlowcy z linkiem do formularza), tło sekcji „Jak pracujemy” zmienione na białe dla przeplotu.
  - Motyw WP: `inc/zespol.php` (Dostosuj > Zespół i handlowcy), blok handlowców we wszystkich sekcjach kontaktu, sekcja zespołu na O nas, wersja motywu 0.6.0.
  - Poprawki po uwagach Marcina: nagłówek bloku „Zapytanie trafi do naszych handlowców” (formularz jest ogólny), ścięty tylko prawy górny róg awatara, bez linku „Zapraszam do kontaktu” na O nas. W WP pola „telefon bezpośredni” i „e-mail” przy każdej osobie: gdy są wpisane, pokazują się jako linki przy handlowcu i na karcie O nas.
  - Zdjęcie grupowe (retusz Marcina, `zdjecia_solid/retusz/GRUPOWE1.png`) w sekcji „Kim jesteśmy” na O nas: WebP + JPG 1600 i 960 px ze srcset, żółty pasek z hasłem pod zdjęciem zamiast na nim. W WP domyślne zdjęcie pola `kim_jestesmy_01` (podmiana w ramce „Treści strony”), wersja motywu 0.6.2.

## Brakujące dane do motywu WP (placeholdery)

- ID kontenera GTM, ID GA4, Google Ads (ID konta i etykieta konwersji), Meta Pixel, ID agenta Chatbase: tabela w `wordpress/INTEGRACJE.md`. Do czasu wpisania narzędzia są wyłączone.
- Chatbase: założenie agenta, wklejenie instrukcji z `wordpress/INTEGRACJE.md`, porównanie kodu osadzenia z panelu z loaderem w motywie.
- Zespół: bezpośrednie telefony i e-maile handlowców (na razie przy handlowcach jest numer i e-mail firmy).
- Polityka prywatności: dopisać włączone narzędzia (GTM, GA4, Google Ads, Meta Pixel, Chatbase) wg `POLITYKA-DO-AKTUALIZACJI.md`.
- Tryb Consent Mode: zaawansowany (GTM ładuje się przed zgodą, bez plików cookie). Do potwierdzenia z klientem lub prawnikiem, czy wolą tryb podstawowy.
- Hosting i domena: brak danych, potrzebne do etapu 6 (wdrożenie).

- Adres e-mail Anety (odbiorca zapytań): wpisać w Wygląd > Dostosuj > Formularze. Do tego czasu zapytania idą na biuro@solidhale.pl.
- Poczta na hostingu: wtyczka SMTP (np. WP Mail SMTP) ze skrzynką solidhale.pl, inaczej e-maile mogą trafiać do spamu. Test dostarczenia po wdrożeniu.

## Do zrobienia przy serwerze testowym / wdrożeniu

- [ ] PDF z wyceną dla klienta (decyzja Marcina 9.12.2026: wstrzymane do etapu serwera testowego). Po wysłaniu konfiguratora („Wyślij zestawienie” i „Umów rozmowę”) klient dostaje e-mail z podziękowaniem i PDF-em: logo, dane klienta, parametry, rysunek, widełki, w cenie i poza ceną, dopisek „szacunek, nie oferta”, kontakt do opiekuna. Kopia do biura. Generowanie w motywie (Dompdf, fonty Barlow z polskimi znakami), bez wtyczki. Teksty do edycji w panelu. Dziś klient dostaje zestawienie zwykłym tekstem (`inc/formularze.php`, przełącznik `sh_form_klient`). Wymaga SMTP ze skrzynką solidhale.pl.

## Drobne poprawki na później

- Polityka: aktualizacja pod nowe narzędzia wg `POLITYKA-DO-AKTUALIZACJI.md`.
- Adres: na razie bez zmian (siedziba Młochowska 88, Rozalin w całym serwisie; polityka jak w oryginale Młochowska 88/1; blok danych firmy na Kontakcie z adresem rejestrowym Szkolna 7, Mroków i KRS). Do potwierdzenia z klientem, który adres jest rejestrowy i co wpisać w polityce.
- Docelowe narzędzia: baner zgód, GA4 przez GTM, Google Ads, Meta Pixel, asystent AI Chatbase (obecny dostawca WeNet kończy współpracę). Polityka do przepisania wg `POLITYKA-DO-AKTUALIZACJI.md`.
- `404.html` w podfolderze GitHub Pages nie działa automatycznie (tylko w katalogu głównym repo); w WordPressie to szablon `404.php`.
- Do potwierdzenia z klientem: czy zdjęcie `magazyn.jpg` (żółty pas) to Fimm Logistick i czy dwie karty „Gospodarstwo rolne” na podstronie hal rolniczych to ta sama realizacja (obie prowadzą do jednej podstrony).

## Jak wznowić

1. `git checkout solid-hale/front-klikalny`
2. Przeczytaj ten plik i `PLAN.md`, zrób pierwszy niezaznaczony punkt.
3. Paczka źródłowa (designy, spec konfiguratora) jest w uploadach projektu jako `solid-hale-wp-2026-11-27.zip`.
