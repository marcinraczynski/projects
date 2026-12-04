# Integracje: co wpisać i gdzie

Wszystko w panelu: **Wygląd > Dostosuj > Integracje i zgody**. Puste pole = narzędzie wyłączone. Baner zgód pojawia się sam, gdy wpisany jest którykolwiek identyfikator.

## Czego brakuje (od klienta lub z kont)

| Co | Skąd | Gdzie wpisać |
|---|---|---|
| ID kontenera GTM (`GTM-…`) | tagmanager.google.com, nowy kontener „solidhale.pl” | Dostosuj > Integracje i zgody |
| ID pomiaru GA4 (`G-…`) | analytics.google.com | w GTM (tag Google), nie w motywie |
| Google Ads: ID konta (`AW-…`) i etykieta konwersji | ads.google.com, Cele > Konwersje | w GTM albo w motywie (bez GTM) |
| Meta Pixel: ID | business.facebook.com, Menedżer zdarzeń | w GTM albo w motywie (bez GTM) |
| Chatbase: ID agenta | chatbase.co, Deploy > Website widget (wartość `id` w kodzie) | Dostosuj > Integracje i zgody |
| E-mail Anety | klient | Dostosuj > Formularze |

## Zgody (Google Consent Mode v2)

- Domyślnie wszystko odmówione (`denied`), oprócz niezbędnych. Wybór zapisuje ciasteczko `sh_zgody` na 180 dni, zmiana w stopce: „Ustawienia cookies”.
- Kategorie: funkcjonalne (czat), analityczne (GA4), marketingowe (Google Ads, Meta).
- GTM i gtag ładują się od razu, ale bez zgody nie zapisują plików cookie (tryb zaawansowany Consent Mode, Google modeluje brakujące dane). Jeśli prawnik klienta woli tryb podstawowy (nic przed zgodą), to zmiana w `inc/integracje.php`.
- Meta Pixel i Chatbase ładują się dopiero po zgodzie.
- Do GTM trafia zdarzenie `sh_zgody` z polami `zgoda_funkcjonalne`, `zgoda_analityczne`, `zgoda_marketingowe` (wyzwalacze dla tagów spoza Google, np. Meta Pixel w GTM).

## Konwersja „zapytanie”

Po udanej wysyłce formularza albo konfiguratora:
- do `dataLayer` trafia zdarzenie `zapytanie_wyslane` z polem `formularz` (`kontakt` albo `konfigurator`). W GTM: wyzwalacz „Zdarzenie niestandardowe” `zapytanie_wyslane` dla konwersji Google Ads, zdarzenia GA4 `generate_lead` i Meta `Lead`;
- bez GTM motyw sam wysyła konwersję Google Ads (gdy jest etykieta) i Meta `Lead`, po zgodzie marketingowej.

## Chatbase: instrukcja dla asystenta (do wklejenia w panelu Chatbase)

Asystent ma doradzać i kierować do konfiguratora, a zapytania mają trafiać do Anety formularzem na stronie (wtedy lądują w panelu WordPress i na e-mailu z Dostosuj > Formularze).

Propozycja instrukcji (Settings > AI > Instructions):

```
Jesteś asystentem Solid Hale, producenta hal stalowych na zamówienie (projekt, konstrukcja, montaż, wyposażenie).
Odpowiadaj po polsku, krótko i konkretnie.
Gdy ktoś pyta o cenę, wymiary albo rodzaj hali, zaproponuj konfigurator: https://solidhale.pl/konfigurator/
Konfigurator pokazuje szacunek netto od razu, bez podawania danych. Do przeznaczeń prowadź od razu:
magazyn https://solidhale.pl/konfigurator/#magazyn, produkcja #produkcja, warsztat #warsztat, hala rolnicza #rolnicza, na wynajem #wynajem.
Nie podawaj własnych cen ani terminów. Kwoty podaje tylko konfigurator albo doradca.
Gdy ktoś chce rozmawiać z doradcą, poproś o wysłanie zestawienia z konfiguratora albo formularza na https://solidhale.pl/kontakt/
albo podaj telefon +48 507 444 570 i e-mail biuro@solidhale.pl (Pn.-Pt. 8:00-16:00).
Nie zbieraj w czacie danych osobowych.
```

Źródła wiedzy dla Chatbase: adresy stron oferta, hale stalowe, rodzaje hal, realizacje, blog (po wdrożeniu).

Uwaga: kod ładowania czatu w motywie (`assets/js/zgody.js`, funkcja `czat`) odwzorowuje kod osadzenia Chatbase. Po założeniu agenta porównaj go z kodem z panelu (Deploy > Website widget). Gdy się różni, podmień adres skryptu albo atrybuty.
