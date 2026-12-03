# Solid Hale: CONTEXT

Stan, decyzje i zasady całego folderu `solid-hale/`. Szczegóły: `PLAN.md` (plan), `STATUS.md` (co zrobione), `wordpress/README.md` (motyw).

## Stan (3.12.2026)

- Front klikalny HTML gotowy i opublikowany: https://marcinraczynski.github.io/projects/solid-hale/ (stały wgląd klienta, noindex). Czeka na akceptację i dane od klienta.
- Motyw WordPress: **etap 1 z 6 gotowy** (szkielet, nagłówek, stopka, style). Następny: etap 2 (strona główna i podstrony), dopiero po decyzji Marcina.

## Decyzje

- Motyw WP w `solid-hale/wordpress/solid-hale/`, osobno od podglądu. Pliki podglądu HTML nie są zmieniane przy pracy nad motywem.
- Własny lekki motyw klasyczny (PHP), bez page buildera i bez wymaganych wtyczek.
- Teksty i zdjęcia w panelu (Dostosuj, Menu, edytor, biblioteka mediów), nie w kodzie, bo będą podmieniane po feedbacku klienta.
- Fonty lokalnie (RODO), bez Google Fonts.
- Adresy stron w WP: `/oferta/`, `/hale-stalowe/`, `/hale-magazynowe/`, `/realizacje/`, `/konfigurator/`, `/o-nas/`, `/kontakt/`, `/kariera/`, `/blog/`, `/polityka-prywatnosci/`.
- Test bez serwera: WordPress Playground (`wordpress/playground/blueprint.json`).
- Każdy etap to osobny PR, merge od razu po skończeniu (stała zgoda Marcina).

## Style

- Kolory: żółty #FFDA00, grafit #1F2124 / #1A1C1E, tło #F3F3F1, ciemne sekcje #17191B z siatką blueprint, pasek górny #141517, stopka #121315.
- Fonty: Barlow Condensed (nagłówki, 800, wersaliki), Barlow (tekst), JetBrains Mono (wymiary, oznaczenia).
- Ścięte rogi przycisków i kart (`.cut`, `.cut-s`), jasne sekcje przeplatane ciemnymi.
- Zmienne CSS na górze `wordpress/solid-hale/assets/css/main.css`.

## Zasady treści

- Po polsku, krótko i rzeczowo, pierwsza osoba, bez „my” i „Państwo”, zwykłe myślniki, twarde spacje po krótkich słowach (w WP automatycznie, `inc/sieroty.php`).
- Nie wymyślać faktów, dane do potwierdzenia oznaczać.
