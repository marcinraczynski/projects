# Solid Hale: motyw WordPress

Motyw docelowej strony solidhale.pl. Powstaje etapami (plan w `../PLAN.md`, faza 2), obecnie **etapy 1-5 gotowe** (szkielet, strona główna i podstrony, realizacje i blog, konfigurator i formularze, integracje). Został etap 6: SEO i wdrożenie.

Podgląd HTML dla klienta (`solid-hale/*.html`, GitHub Pages) zostaje bez zmian. Ten folder nie jest z nim powiązany.

## Struktura

```
wordpress/
  solid-hale/              motyw (ten folder wgrywa się do wp-content/themes/)
    style.css              tylko nagłówek motywu
    functions.php          ładuje pliki z inc/
    header.php, footer.php nagłówek z paskiem górnym i menu mobilnym, stopka
    front-page.php         strona główna (układ z template-parts/strony/strona-glowna.php)
    page.php               strona: gdy jest template-parts/strony/<slug>.php, używa go, w innym razie tytuł + treść z edytora
    single.php, index.php, 404.php
    template-parts/strony/ układy stron z podglądu HTML (13 stron)
    tresci/                domyślne teksty i zdjęcia tych stron, plik na stronę
    inc/pola.php           pola treści i ramka „Treści strony” w panelu
    template-parts/hero-strony.php   ciemny nagłówek podstrony (ścieżka, H1, wstęp)
    inc/setup.php          wsparcie motywu, miejsca menu, porządki w <head>
    inc/assets.php         style, fonty, skrypt
    inc/dane-firmy.php     telefon, e-mail, godziny, social media, teksty przycisków
    inc/menu.php           menu z panelu + linki zapasowe jak w podglądzie
    inc/sieroty.php        twarde spacje po krótkich słowach
    inc/ikony.php          ikony SVG
    assets/css/main.css    style bazowe (zmienne kolorów na górze pliku)
    assets/css/fonty.css   Barlow, Barlow Condensed, JetBrains Mono hostowane lokalnie
    assets/js/main.js      tło nagłówka po przewinięciu, zamykanie menu
    assets/css/sekcje.css, assets/js/animacje.js   wspólne style i animacje sekcji z podglądu
    assets/css/strony/, assets/js/strony/          style i skrypty konkretnych stron
    assets/js/formularz.js tymczasowa walidacja formularzy i przejście na „Dziękujemy” (wysyłka w etapie 4)
  narzedzia/html-na-szablon.py   przenosi stronę z podglądu HTML do motywu (szablon + treści + style)
  playground/blueprint.json   podgląd w WordPress Playground z danymi testowymi
```

## Co edytuje się w panelu (bez kodu)

- **Wygląd > Dostosuj > Dane firmy**: telefon, e-mail, godziny, Facebook, Instagram, nazwa firmy i opis w stopce, tekst i adres przycisku „Wyceń halę”.
- **Wygląd > Dostosuj > Tożsamość witryny**: logo (domyślnie `assets/img/logo.png`) i ikona strony.
- **Wygląd > Menu**: menu główne, trzy kolumny stopki, dolny pasek stopki. Nagłówek kolumny = nazwa menu. Gdy menu nie jest przypisane, motyw pokazuje linki jak w podglądzie HTML.
- **Strony z układem z motywu** (główna, oferta, hale stalowe, 7 rodzajów hal, o nas, kontakt, kariera, dziękujemy): przy edycji strony ramka **„Treści strony”**, podzielona na sekcje. Puste pole = tekst domyślny z `tresci/<slug>.php` (widoczny szarym). Zdjęcie: przycisk „Wybierz zdjęcie” (biblioteka mediów), „Przywróć domyślne” wraca do pliku z motywu.
- **Realizacje** (menu Realizacje): tytuł, krótki opis (pole „Wypis”), opis inwestycji (edytor), zdjęcie wyróżniające (główne), rodzaj hali (z prawej), ramka „Dane realizacji” (dane, opinia, galeria, wyróżnienie na liście). Kolejność na liście: „Kolejność” w atrybutach. Puste dane na stronie mają żółte „do uzupełnienia”.
- **Wpisy bloga**: edytor bloków, kategoria, zdjęcie wyróżniające, wypis (wstęp pod tytułem) i ramka „Wpis: krótka odpowiedź, FAQ, wezwanie do działania, SEO”. Nagłówki H2 tworzą spis treści.
- **Strona „Blog”**: ramka „Treści strony” (nagłówek, wstęp, CTA). Teksty sekcji kontaktu na liście realizacji, realizacjach i blogu: ramka przy stronie „Realizacje”.
- **Wygląd > Dostosuj > Integracje i zgody**: GTM, GA4, Google Ads, Meta Pixel, Chatbase. Opis i lista brakujących danych: `INTEGRACJE.md`.
- **Wygląd > Dostosuj > Formularze**: e-mail odbiorcy zapytań (np. Aneta), ukryta kopia, wysyłka zestawienia z konfiguratora do klienta.
- **Wygląd > Dostosuj > Zespół i handlowcy**: zdjęcie grupowe na O nas, do 10 osób (imię, funkcja, zdjęcie, zaznaczenie „handlowiec”) i teksty bloku „Porozmawiaj z handlowcem”. Handlowcy pokazują się przy każdym formularzu kontaktu (główna, oferta, rodzaje hal, o nas, kontakt, realizacje, blog). Puste pola = skład domyślny ze zdjęciami z `assets/img/zespol/` (`inc/zespol.php`).
- **Zapytania** (menu w panelu): każde zapytanie z formularzy i konfiguratora, z informacją, czy e-mail do firmy wyszedł.
- **Konfigurator**: stawki i logika w `assets/js/konfigurator-logika.js` (te same co w podglądzie i arkuszu klienta). Zmiana stawek: w tym pliku.
- Treści startowe (13 realizacji, 3 wpisy): Narzędzia > Solid Hale: treści startowe (pomija to, co już jest).
- Pozostałe strony (np. polityka prywatności): edytor bloków.
- Twarde spacje dodają się same.

## Podmiana tekstów i zdjęć po feedbacku klienta

- Pojedyncze zmiany: w panelu, ramka „Treści strony”.
- Większe zmiany przed wdrożeniem: w pliku `tresci/<slug>.php` (klucz => typ, tekst). Nowe zdjęcie: plik do `assets/img/` i jego nazwa w polu typu `obraz`.
- Nowa strona z podglądu: `python3 narzedzia/html-na-szablon.py ../<plik>.html <slug>`, potem strona o tym adresie w WordPressie.

## Podgląd w przeglądarce (bez serwera)

Link (motyw z gałęzi `main`, strony, 13 realizacji i 3 wpisy, zalogowany admin):

https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/marcinraczynski/projects/main/solid-hale/wordpress/playground/blueprint.json

Lokalnie, z Node.js: `npx @wp-playground/cli server --mount=./solid-hale:/wordpress/wp-content/themes/solid-hale --blueprint=./playground/blueprint.json --blueprint-may-read-adjacent-files --login` (w blueprincie krok `installTheme` można wtedy zamienić na `activateTheme` z `themeFolderName: solid-hale`).

## Etapy

1. Szkielet, nagłówek, stopka, style: **gotowe**.
2. Strona główna i podstrony: **gotowe**.
3. Realizacje i blog: **gotowe**.
4. Konfigurator i formularze: **gotowe** (odbiorca do wpisania w Dostosuj > Formularze).
5. Integracje: zgody, GTM/GA4, Google Ads, Meta Pixel, Chatbase: **gotowe** (identyfikatory do wpisania, `INTEGRACJE.md`).
6. SEO i wdrożenie.
