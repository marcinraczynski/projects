# Zadanie: nowe hero „Warstwy” (wersja docelowa)

Klient (K+, Ania i Agata) zaakceptował kierunek „Warstwy”. Zastępuje on obecne hero z bryłami w WebGL.

- Wzorzec, który odtwarzamy 1:1: `../kplus-pa-hero-warstwy/index.html` (podgląd: https://marcinraczynski.github.io/projects/kplus-pa-hero-warstwy/)
- Backup, którego **nie wdrażamy**: `../kplus-pa-hero-mapa/`

Prototyp to jeden plik z inline CSS/JS i GSAP z CDN. Przenieś go do struktury landingu zgodnie z zasadami z `README.md`: pliki lokalne, BEM, tokeny z `main.css`, twarde spacje.

## 1. Co się zmienia w stronie

1. **Hero** (`index.html`, sekcja `<!-- 2. Hero -->`): cała zawartość do wymiany na strukturę z prototypu:
   - przypięta scena na cały ekran,
   - zdjęcie wejściowe (estakady z góry, drogi na kilku poziomach), 4 warstwy zdjęć i finałowy kadr,
   - duże słowa,
   - zdanie wejściowe wyrównane do lewej ze wskaźnikiem „Przewiń w dół” pod spodem,
   - H1, lead i przyciski w finale,
   - pasek 4 tematów na dole,
2. **Zdanie „Wierzymy, że rolą Public Affairs…”** wychodzi z hero do osobnej sekcji tuż pod nim (`.statement`), przed „Podejściem”. Słowa zapalają się na granatowo razem z przewijaniem.
3. **Usuń starą bryłę:**
   - z `index.html` i `en/index.html` wypada `<script src="assets/vendor/three/three.min.js">` oraz obecny `hero.js`,
   - kasujesz `assets/vendor/three/` i `assets/img/bryla-siec.png`,
   - logikę nowego hero piszesz od zera w `assets/js/hero.js`.
4. **Nawigacja:** nad hero jest przezroczysta z białym logo i linkami. Po zjechaniu z hero dostaje białe tło jak teraz. Wykorzystaj istniejącą klasę albo dodaj modyfikator.
5. **Usuń z prototypu** etykietę „Prototyp hero K+ PA” (`.concept`). Nie przenoś jej.

## 2. Treść

| Element | PL | EN |
|---|---|---|
| Zdanie wejściowe [DO AKCEPTACJI] | Biznes działa w otoczeniu, które składa się z wielu warstw. | Business operates in an environment made of many layers. |
| Warstwa 1 | Regulacje. | Regulation. |
| Warstwa 2 | Społeczności. | Communities. |
| Warstwa 3 | Inwestycje. | Investment. |
| Warstwa 4 | Debata. | Public debate. |
| H1 | Biznes nie działa w próżni. | bez zmian względem obecnej wersji EN |
| Lead | Decyzje polityczne, zmiany regulacyjne, geopolityka i nastroje społeczne kształtują warunki prowadzenia biznesu. Pomagamy organizacjom rozumieć te procesy, przewidywać zmiany, budować strategiczne relacje i skutecznie reprezentować swoje interesy. | przetłumacz w tym samym tonie co reszta EN |
| Zdanie pod hero | Wierzymy, że rolą Public Affairs jest nie tylko reagowanie na zmiany w otoczeniu biznesowym, ale przede wszystkim jego aktywne kształtowanie. | jak wyżej |
| Pasek tematów | 01 Regulacje, 02 Społeczności, 03 Inwestycje, 04 Debata | 01 Regulation, 02 Communities, 03 Investment, 04 Public debate |
| Wskazówka | Przewiń w dół | Scroll down |
| Przyciski | Porozmawiajmy (#kontakt), Nasze usługi (#uslugi) | jak obecnie w EN |

Kropka po słowie warstwy ma kolor `--blue` (#86A3DB). Po zmianach w tekstach uruchom `python3 tools/sieroty.py index.html`.

## 3. Zdjęcia

Pliki źródłowe są w `../kplus-pa-hero-warstwy/img/`. Wszystkie pochodzą z Adobe Stock (darmowa licencja na koncie Marcina). Przekonwertuj je do WebP w dwóch szerokościach, 1920 i 1200 px, i zapisz w `assets/img/hero/`:

| Plik | Warstwa | Adobe Stock ID |
|---|---|---|
| `wezel.jpg` | wejście (pod zdaniem) | 218784008 |
| `regulacje.jpg` | 1 | 394781421 |
| `spolecznosci.jpg` | 2 | 238886031 (plik w prototypie ma już dodatkowe rozmycie i obniżone nasycenie, użyj go zamiast oryginału) |
| `inwestycje.jpg` | 3 | 450366183 |
| `debata.jpg` | 4 | 474357143 |
| `energia.jpg` | finał | 454196112 |

- Pierwsze zdjęcie dostaje `<link rel="preload" as="image" imagesrcset=…>` i `fetchpriority="high"`. Pozostałe `decoding="async"`, ładowane od razu po pierwszym, żeby nie migały przy scrollu.
- Wszystkie mają `alt=""`, bo są dekoracyjne. Słowa i pasek niosą treść.
- Dopisz ID licencji do sekcji „Assety” w README.
- Finałowy kadr (farma wiatrowa) może jeszcze zostać zmieniony, więc trzymaj go jako osobny plik łatwy do podmiany.

## 4. Animacja (GSAP + ScrollTrigger, lokalnie)

Odtwórz zachowanie prototypu:

1. **Wejście bez przewijania:** zdjęcie wejściowe `wezel.jpg` pojawia się (opacity 0→1, ok. 1,1 s) z lekkim zbliżeniem (scale 1.12→1.05) pod gradientem od lewej (`rgba(11,18,34,.62)` → `.15`).
   - Po 0,4 s wchodzi zdanie wejściowe: **wyrównane do lewej**, na tej samej linii co H1 i słowa warstw (`left: clamp(16px, 6.6vw, 96px)`), wyśrodkowane w pionie. Rozmiar `clamp(40px, 5.6vw, 88px)`, waga 600, interlinia 1.02, tracking −0.03em, `max-width: 15ch`.
   - 40 px pod nim jest subtelny wskaźnik: tekst „Przewiń w dół” (14 px, waga 500, biały 75%) z małą strzałką 10×14 px po lewej, która delikatnie pulsuje góra-dół (2,2 s; przy reduced motion stoi). Bez kółka i bez ramki.
   - Słowo „Regulacje.” jeszcze się nie pokazuje, a żaden segment paska nie jest aktywny.
   - **Uwaga techniczna:** animację wejścia rób na dzieciach (`.intro p`, wskaźnik), a znikanie przy scrollu na kontenerze `.intro` przez `fromTo({opacity:1},{opacity:0, immediateRender:false})`. Jeśli oba tweeny działają na tym samym elemencie, `ScrollTrigger.refresh()` (resize, doładowanie obrazków) cofa zdanie do opacity 0 i znika ono z ekranu startowego.
2. **Dalej tylko scroll:** sekcja ma ok. 600vh, scena jest `sticky` na 100vh, timeline ze `scrub: .7`, **bez snapowania**.
   - Na starcie scrolla zdanie wejściowe razem ze wskaźnikiem odpływa w górę i znika. Zdjęcie sali obrad (warstwa 1) robi crossfade nad węzłem, wjeżdża „Regulacje.” i aktywuje się pierwszy segment paska. Ten sam schemat mają kolejne warstwy.
   - Każda kolejna warstwa: poprzednie słowo blednie do opacity .16, ale zostaje na ekranie. Nowe zdjęcie robi crossfade z Ken Burns (scale 1.14→1), a nowe słowo wjeżdża od dołu.
   - Segment paska wypełnia się w czasie trwania warstwy, a aktywne etykiety robią się białe.
   - Finał: słowa odpływają w górę (stagger), wchodzi kadr finałowy. H1 i lead z przyciskami wchodzą kolejno, a cień przechodzi w gradient od lewej.
   - Na końcu cała ramka zmniejsza się do `inset(24px round 16px)`, czyli do zaokrąglonego kontenera jak reszta sekcji. Pasek tematów znika.
3. **Pozycje słów** (procenty ekranu, left/top): Regulacje 7/20, Społeczności 38/52, Inwestycje 12/40, Debata 54/24. Rozmiar `clamp(52px, 9vw, 144px)`, waga 600, tracking −0.035em. Na EN sprawdź, czy dłuższe słowa nie wychodzą poza ekran, i w razie potrzeby przesuń left.
4. **Pasek tematów:** to przyciski. Klik przewija płynnie do początku danej warstwy. Działa z klawiatury i ma widoczny focus.
6. **Zdanie pod hero:** słowa zmieniają kolor z `#C9CDD3` na `--navy` razem ze scrollem (ScrollTrigger, scrub).

## 5. Mobile, dostępność, wydajność

- **Mobile (do 700 px):**
  - używaj `100svh` zamiast 100vh,
  - sekcja ok. 450vh,
  - słowa `clamp(44px, 13vw, 64px)` przy left 6%,
  - pasek tematów 2×2, wskaźnik „Przewiń w dół” zostaje pod zdaniem,
  - H1 i lead nie mogą nachodzić na pasek.
- **`prefers-reduced-motion: reduce`:** bez przypinania i bez animacji. Widać kadr finałowy z H1, leadem i przyciskami, słowa jako statyczna, wyblakła warstwa w tle, wszystkie segmenty wypełnione, a zdanie pod hero w kolorze granatowym.
- **Bez JS:** ten sam stan co przy reduced motion, ustawiony w CSS jako domyślny. JS dopiero przełącza go w tryb animacji, np. klasą na `<html>`.
- **Semantyka:**
  - H1 zostaje jedynym H1 na stronie,
  - słowa warstw są `aria-hidden`, a ich treść czyta się z paska tematów,
  - pasek ma `aria-label` „Warstwy otoczenia” (EN: „Layers of the environment”).
- **Animacje:** tylko `opacity`, `transform` i `clip-path`. Żadnych animacji `top` ani `left`.
- **Wydajność:** LCP poniżej 2,5 s na throttlingu mobile, CLS 0.

## 6. Sprawdzenie i publikacja

1. Playwright (Chrome) na 1440×900 i 390×844. Zrzuty z wejścia, z każdej z 4 warstw, z finału, ze zmniejszonej ramki i ze zdania pod hero. Konsola bez błędów.
2. To samo z `reducedMotion: 'reduce'`.
3. Porównaj zrzuty z prototypem `../kplus-pa-hero-warstwy/`. Układ, tempo i proporcje mają się zgadzać.
4. Zaktualizuj w `README.md` sekcję „Hero (krok 4)”: opis nowego hero, licencje zdjęć, usunięcie three.js.
5. `noindex` zostaje. Commit, a potem push na `main` (GitHub Pages). Sprawdź podgląd: https://marcinraczynski.github.io/projects/kplus-pa/
