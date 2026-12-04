# Solid Hale: CONTEXT

Stan, decyzje i zasady całego folderu `solid-hale/`. Szczegóły: `PLAN.md` (plan), `STATUS.md` (co zrobione), `wordpress/README.md` (motyw).

## Stan (4.12.2026, noc)

- Front klikalny HTML gotowy i opublikowany: https://marcinraczynski.github.io/projects/solid-hale/ (stały wgląd klienta, noindex). Czeka na akceptację i dane od klienta.
- Motyw WordPress: **etapy 1-5 z 6 gotowe** (szkielet; główna i 12 podstron; realizacje i blog; konfigurator i formularze; integracje). Został etap 6 (SEO i wdrożenie), czeka na Marcina. Brakujące dane: `STATUS.md`, sekcja „Brakujące dane”. Marcin zgodził się (4.12 w nocy) na pracę ciągiem przez etapy 4 i 5 bez akceptacji między etapami; etap 6 (SEO i wdrożenie) później.

## Decyzje

- Zespół (4.12.2026): handlowcy z awatarem przy każdym formularzu kontaktu, pełny zespół i zdjęcie grupowe na O nas. W WP edycja w Dostosuj > Zespół i handlowcy. Imiona i funkcje z nazw plików od Anety, bez zgadywania.

- Motyw WP w `solid-hale/wordpress/solid-hale/`, osobno od podglądu. Pliki podglądu HTML nie są zmieniane przy pracy nad motywem.
- Własny lekki motyw klasyczny (PHP), bez page buildera i bez wymaganych wtyczek.
- Teksty i zdjęcia stron jako pola: domyślne w `tresci/<slug>.php`, nadpisywane w panelu (ramka „Treści strony”). Dane firmy w Dostosuj, menu w Wygląd > Menu. Powód: podmiana po feedbacku klienta bez grzebania w szablonach.
- Układy stron przeniesione 1:1 z podglądu (style w atrybutach zostają, jak w podglądzie), żeby wygląd był identyczny. Porządkowanie styli do klas: przy okazji kolejnych etapów, nie jako osobna praca.
- Fonty lokalnie (RODO), bez Google Fonts.
- Adresy stron w WP: `/oferta/`, `/hale-stalowe/`, `/hale-magazynowe/` (i pozostałe rodzaje hal), `/realizacje/<slug>/`, `/konfigurator/`, `/o-nas/`, `/kontakt/`, `/kariera/`, `/dziekujemy/`, `/polityka-prywatnosci/`. Wpisy bloga: `/blog/<slug>/` (jak na starej stronie, ważne dla SEO).
- Test bez serwera: WordPress Playground (`wordpress/playground/blueprint.json`).
- Realizacje to typ treści `realizacja` (adres `/realizacje/<slug>/`), rodzaj hali to taksonomia `rodzaj_hali` (magazynowe, produkcyjne, uslugowe, komercyjne, rolnicze). Lista realizacji to strona `/realizacje/` z polami, nie archiwum.
- Wpisy: ramka z krótką odpowiedzią, FAQ (do 8), CTA i SEO w meta `_sh_*`. Motyw sam dodaje tytuł SEO, opis i JSON-LD tylko wtedy, gdy nie ma wtyczki SEO.
- Treści startowe: `dane-startowe/*.json` generowane z podglądu (`narzedzia/eksport-danych.py`), import z panelu lub w blueprincie.
- Formularze: REST `solid-hale/v1/zapytanie` + `wp_mail`, zapis w typie `sh_zapytanie` (menu Zapytania). Bez wtyczek formularzy. Konfigurator zostaje na silniku `dc-lite.js` z podglądu (logika 1:1, bez przepisywania).
- Integracje bez wtyczek: własny baner zgód z Consent Mode v2 (tryb zaawansowany), identyfikatory w Dostosuj > Integracje i zgody, zalecane tagi w GTM. Pixel i Chatbase dopiero po zgodzie.
- Każdy etap to osobny PR, merge od razu po skończeniu (stała zgoda Marcina).

## Style

- Kolory: żółty #FFDA00, grafit #1F2124 / #1A1C1E, tło #F3F3F1, ciemne sekcje #17191B z siatką blueprint, pasek górny #141517, stopka #121315.
- Fonty: Barlow Condensed (nagłówki, 800, wersaliki), Barlow (tekst), JetBrains Mono (wymiary, oznaczenia).
- Ścięte rogi przycisków i kart (`.cut`, `.cut-s`), jasne sekcje przeplatane ciemnymi.
- Zmienne CSS na górze `wordpress/solid-hale/assets/css/main.css`.

## Zasady treści

- Po polsku, krótko i rzeczowo, pierwsza osoba, bez „my” i „Państwo”, zwykłe myślniki, twarde spacje po krótkich słowach (w WP automatycznie, `inc/sieroty.php`).
- Nie wymyślać faktów, dane do potwierdzenia oznaczać.
