# Laboratorium hero (K+ PA)

Cztery koncepcje nowego hero, osobno od strony głównej (`../index.html` się nie zmienia).
Obecna wersja hero (sieć powiązań) jest zachowana na gałęzi `kplus-pa-hero-v1-backup`.

- `a-pole-sil.html`: pole sił, strumień linii skręcany przez cztery siły otoczenia; w finale organizacja wytycza własny nurt.
- `b-topografia.html`: mapa poziomicowa otoczenia, wzniesienia rosną i maleją; w finale trasa przez doliny od „Dziś” do „Celu”.
- `c-scenariusze.html`: oś czasu ze zdarzeniami i drzewem scenariuszy; w finale wybrana ścieżka strategii.
- `d-film.html`: film typograficzny bez podziału tekst/grafika: siły przelatują wielkim krojem, układają się z odpowiedziami K+, kadr końcowy z deklaracją.

Źródła w `src/*.part.html` (+ `src/shell.html`, `lab.css`, `lab.js`). `python3 build.py` składa strony
oraz samowystarczalne kopie w `dist/` (do podglądu offline, nie w repo).
Wszystkie: pauza, stop poza ekranem, `prefers-reduced-motion` pokazuje kadr końcowy. Wersje mobilne są robocze.
