# K+Group | Public Affairs – landing

Statyczna strona (HTML, CSS, JS) + `send.php` dla formularza. Wersja PL: `index.html`, EN: `en/index.html` (krok 6).

Podgląd: https://marcinraczynski.github.io/projects/kplus-pa/ (noindex).
Produkcja: `kplus.agency/public-affairs/` – wgrać zawartość folderu przez FTP do `/public-affairs/` i **usunąć** `<meta name="robots" content="noindex, nofollow">`.

## Twarde spacje
Po każdej zmianie tekstów: `python3 tools/sieroty.py index.html` (idempotentne).

## Stan
- [x] 1. Szkielet PL, tokeny, wszystkie sekcje, desktop
- [x] 2. Mobile  - [x] 3. GSAP, panel bio  - [x] 4. Hero „Warstwy”  - [x] 5. PHP  - [x] 6. EN  - [ ] 7. Akceptacja i FTP

## Assety tymczasowe
- `tomasz-alberski.webp`: zdjęcie z sesji (1.1), bo w Figmie jest tylko 590 px. Podmienić na oryginał.
- `capchem.webp`, `slonie-na-balkonie.webp`, logotypy Effie i Złote Spinacze: eksport 1x z Figmy. Potrzebne oryginały / wektory.

## Animacje (krok 3)
- GSAP 3.12.5 + ScrollTrigger jako pliki lokalne w `assets/vendor/gsap/` (bez CDN), logika w `assets/js/scroll.js`.
- Desktop (od 1024 px): przypięte „Kiedy warto” i „Jak pracujemy”, karty projektów nakładają się (sticky, tylko gdy okno ma min. 760 px wysokości).
- Mobile: bez przypinania i nakładania, stany zmieniają się przy zwykłym przewijaniu.
- `prefers-reduced-motion: reduce`: brak animacji, widoczny statyczny stan z HTML.
- Panel bio zespołu: `assets/js/main.js` (focus trap, Esc, klik w tło, powrót fokusu na kartę).

## Hero (krok 4)
Hero „Warstwy” według `HERO-WARSTWY.md`, wzorzec 1:1 to `../kplus-pa-hero-warstwy/`. Logika w `assets/js/hero.js` (GSAP + ScrollTrigger z `assets/vendor/gsap/`), style w bloku „Hero Warstwy” na końcu `assets/css/main.css`.
- Wejście bez przewijania: zdjęcie węzła drogowego, zdanie „Biznes działa w otoczeniu, które składa się z wielu warstw.” i wskaźnik „Przewiń w dół”.
- Dalej tylko scroll: sekcja 600vh (mobile 450vh), scena sticky 100svh, scrub, bez snapowania. Cztery warstwy zdjęć ze słowami (Regulacje, Społeczności, Inwestycje, Debata), pasek warstw na dole pokazuje postęp, klik przewija do warstwy.
- Finał: kadr z wiatrakami, H1, lead i dwa przyciski, potem cała ramka zwęża się do zaokrąglonego kontenera (24 px, promień 16 px).
- Pod hero zdanie „Wierzymy, że rolą Public Affairs…”, którego słowa przy przewijaniu przechodzą z szarego w granat.
- Nawigacja nad hero jest przezroczysta z białym logo. Białe tło dostaje po lekkim scrollu (100 px) za zwężoną ramką finału (bez animacji: po 40 px scrolla), żeby H1 nie wchodziło pod menu.
- Animowane są tylko `opacity`, `transform` i `clip-path`. Tryb animacji włącza klasa `hero-anim` na `<html>` (skrypt w `<head>`).
- Bez JS i przy `prefers-reduced-motion`: bez przypinania, widać kadr finałowy z H1 i przyciskami, wyblakłe słowa, pełny pasek, zdanie w granacie.
- Zdjęcia: `assets/img/hero/*-1920.webp` i `*-1200.webp` (srcset), `og.jpg` 1200×630 do podglądu linku. Źródło: darmowa kolekcja Adobe Stock (pricing „free”, licencja standardowa przez konto Adobe Marcina, sprawdzone 2026-12-01). Pliki w prototypie są bez znaku wodnego, 2200 px. ID: węzeł 218784008, regulacje 394781421, społeczności 238886031, inwestycje 450366183, debata 474357143, wiatraki 454196112. Kadr finałowy to osobny plik, łatwy do podmiany.
- Poprzednia wersja z bryłą w three.js usunięta razem z `assets/vendor/three/` i `bryla-siec.png` (zostaje w historii gita i na gałęzi `kplus-pa-v1-przed-uwagami`).

## Formularz (krok 5)
- `send.php` wysyła zapytanie przez SMTP (PHPMailer 6.12 w `lib/PHPMailer/`, licencja LGPL w `LICENSE.txt`) i odpowiada w JSON. Bez JS wraca na stronę z `?form=ok|error#kontakt`.
- Konfiguracja: skopiuj `config.example.php` jako `config.php` obok `send.php` i wpisz dane SMTP oraz adres odbiorcy. `config.php` jest w `.gitignore`, a `.htaccess` blokuje dostęp do niego i do `lib/`.
- Antyspam: honeypot `website` (bot dostaje udawany sukces), minimalny czas wypełnienia (pole `ts` z JS, domyślnie 3 s), limit 5 wysyłek z IP na godzinę (plik w katalogu tymczasowym PHP).
- Walidacja w przeglądarce i na serwerze; błędy przy polach, komunikat sukcesu w miejscu formularza.
- `dry_run => true` w `config.php` zapisuje maila do pliku zamiast wysyłać (do testów na serwerze).
- Na GitHub Pages PHP nie działa, więc formularz pokazuje tam komunikat błędu. Działa dopiero na serwerze K+.
- Wymagania: PHP 7.4+ z `mbstring` i `openssl`.

## Wersja EN (krok 6)
- `en/index.html` (ścieżki do zasobów przez `../`), formularz wysyła do `../send.php` z `lang=en`, komunikaty serwera po angielsku.
- Kotwice EN: `#services`, `#how-we-work`, `#experience`, `#team`, `#contact`.
- Skrypty rozpoznają język po `<html lang>` (menu, „Stage”, separator tysięcy w licznikach).
- Tłumaczenie przygotował Claude; nazwy usług i etapów bez zmian. Do akceptacji przez K+.
