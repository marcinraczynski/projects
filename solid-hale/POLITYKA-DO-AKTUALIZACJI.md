# Polityka prywatności i cookies: co zaktualizować pod nową stronę

Strona `polityka-prywatnosci.html` ma treść obu obecnych dokumentów ze solidhale.pl, połączoną w jeden
(źródło: `_zrodla/polityka-tresc.html`, generator dokleja twarde spacje). Dane administratora przepisane 1:1 z oryginału.

**Status: wersja robocza. Teksty prawne do zatwierdzenia przez klienta lub jego prawnika.** Poniższa lista to zakres zmian
wynikający z narzędzi nowej strony, a nie gotowe brzmienie zapisów.

Źródła (stan na 2.12.2026):
- https://solidhale.pl/polityka-prywatnosci (ostatnia aktualizacja 25.05.2026)
- https://solidhale.pl/polityka-cookies
- https://solidhale.pl/tabela-cookies
- https://solidhale.pl/obowiazek-informacyjny (podlinkowany pod formularzem kontaktowym, nie przenoszony, do przejrzenia razem z polityką)

## Co zmieniłem przy scalaniu (bez zmiany sensu)

- Jeden dokument „Polityka prywatności i cookies” z numerowanymi sekcjami i spisem treści; dane administratora w osobnej ramce.
- Usunięte powtórzenia: dwa wstępy, dwa opisy cookies, dwa bloki kontaktowe.
- Drobne poprawki językowe i literówki (np. „Analitycs”, „rozwiązaniu problemów”, „umieszczane są w fragmenty”).
- Z listy celów cookies technicznych wypadło „logowanie do konta klienta” (strona nie ma kont), z instrukcji przeglądarek Internet Explorer (jest Edge).
- Instrukcje wyłączania cookies skrócone do jednej linii na przeglądarkę, z tymi samymi linkami.
- Tabela cookies przeniesiona bez zmian treści (na telefonie jako karty).

## Docelowe narzędzia (decyzja Marcina, 2.12.2026)

Na nowej stronie będą: baner zgód na cookies, Google Analytics 4 przez Google Tag Manager, Google Ads, Meta Pixel
oraz asystent AI **Chatbase**. Obecny asystent AI działa u dostawcy, z którym klient kończy współpracę (WeNet),
więc obecnego asystenta i jego dostawcy nie przenosimy: zapisy o chatbocie trzeba przepisać pod Chatbase.

## Do aktualizacji pod narzędzia nowej strony

| Narzędzie / funkcja | Co dopisać lub zmienić w polityce |
|---|---|
| **Formularze kontaktowe (13 stron)** | Zakres danych jak w nowych formularzach: imię, telefon lub e-mail, wiadomość, zgoda. Nowe formularze nie przyjmują załączników (punkt „załączniki” do usunięcia, chyba że dojdzie upload). Podstawa: art. 6 ust. 1 lit. b (oferta na żądanie) i lit. f (kontakt). |
| **Konfigurator i zapisywanie zapytań** | Nowa kategoria danych: parametry hali (wymiary, przeznaczenie, lokalizacja inwestycji, strefa śniegowa, dojazd, szacunkowa cena, termin). Cel: przygotowanie wyceny. Zapytania zapisywane w bazie WordPressa: wskazać, kto ma dostęp (handlowcy) i jak długo są trzymane. |
| **Wysyłka zapytań mailem (SMTP)** | Dostawca poczty / usługi SMTP jako odbiorca danych (podmiot przetwarzający). Wpisać nazwę po wyborze dostawcy. |
| **Okres przechowywania** | Obecny zapis „przez okres prowadzenia działalności” jest bardzo ogólny. Do ustalenia konkretne okresy lub kryteria: zapytania bez umowy (np. X miesięcy), dane klientów (okres umowy + przedawnienie roszczeń, obowiązki podatkowe), logi serwera, zgody na cookies. |
| **Google Analytics 4 przez Google Tag Manager** (będzie) | Tabela cookies: `_ga` i `_ga_<ID>` (GA4). Pliki `_gid`, `_gat`, `_gac` pochodzą ze starego Universal Analytics: usunąć. Analityka tylko po zgodzie (Prawo komunikacji elektronicznej), Google Consent Mode v2. Przekazanie danych do USA: Google LLC, EU-US Data Privacy Framework. Sam GTM nie ustawia cookies. |
| **Google Ads i Meta Pixel** (będą) | Zostają akapity o reklamach i profilowaniu (Google, Meta). Tabela: `_gcl_au` i pliki konwersji Google Ads, `_fbp` i `fr` (Meta); listę potwierdzić skanem po wdrożeniu. Tagi tylko po zgodzie marketingowej (Consent Mode v2, zgoda dla Meta). Odbiorcy: Google Ireland / Google LLC, Meta Platforms Ireland; przekazanie do USA (Data Privacy Framework). Wspomnieć remarketing i pomiar konwersji z formularzy. |
| **Google Search Console** | Nie ustawia cookies ani nie zbiera danych z formularzy. Wpis w polityce zbędny. |
| **Baner zgód (wtyczka WP)** | Pliki `cookiesDirective`, `cpnb_*` pochodzą z banera obecnej strony. Zastąpić plikami nowej wtyczki (np. Complianz, CookieYes, Cookiebot). Dopisać, że zgodę można zmienić w każdej chwili przez link „Ustawienia cookies” w stopce. Najlepiej, żeby tabelę generowała wtyczka po skanie strony. |
| **reCAPTCHA albo Turnstile** | Jeśli zostaje reCAPTCHA: bez zmian (opisana). Jeśli Cloudflare Turnstile: zamienić Google reCAPTCHA na Cloudflare, Inc. w celach, odbiorcach i tabeli, usunąć `_GRECAPTCHA`. |
| **Asystent AI: Chatbase** (będzie) | Zapisy o chatbocie zostają, ale pod nowego dostawcę: Chatbase jako podmiot przetwarzający (dostawca z USA: przekazanie poza EOG, podstawa transferu wg umowy DPA Chatbase), modele językowe, z których korzysta, okres przechowywania rozmów, pliki cookies i Local Storage widżetu (do tabeli po wdrożeniu), informacja przed rozmową, żeby nie podawać danych wrażliwych. Obecny asystent (WeNet) i jego dane wypadają z polityki. Do ustalenia, czy rozmowy z asystentem trafiają mailem do handlowców (wtedy dopisać ten cel). |
| **Hosting WordPressa** | Firma hostingowa jako podmiot przetwarzający (umowa powierzenia), logi serwera z adresem IP i ich retencja. |
| **Google Fonts** | Front ładuje fonty z fonts.googleapis.com (przekazanie IP do Google). W WordPressie hostować fonty lokalnie, wtedy wpis zbędny. |
| **Mapa Google** | Obecnie tylko link do Map Google (nic nie jest osadzone, brak cookies). Jeśli dojdzie osadzona mapa: wpis o Google Maps i ładowanie po zgodzie. |
| **Kariera / rekrutacja** | Jeśli CV będą przychodzić przez stronę lub mail: osobna informacja o przetwarzaniu danych kandydatów (podstawa, okres, zgoda na przyszłe rekrutacje). |
| **Zgoda w formularzach** | Obecna strona ma długą zgodę i osobny obowiązek informacyjny. Na nowej: krótka zgoda z linkiem do polityki i skrót obowiązku informacyjnego przy formularzu. Do przejrzenia razem z /obowiazek-informacyjny. |

## Zapisy do przeglądu przez prawnika (z obecnej treści)

- „Korzystanie z Serwisu oznacza akceptację” oraz „dalsze korzystanie po zmianie Polityki poczytuje się za zgodę”: zgoda RODO musi być wyraźna, polityka ma charakter informacyjny.
- Cookies analityczne opisane jako „niezbędne do rozliczeń z partnerami”: według obecnych przepisów analityka i marketing wymagają zgody.
- Komunikacja „o aktualizacjach sieci” i „sugerowanych ofertach partnerów” wygląda na pozostałość szablonu.
- Podstawy prawne profilowania w chatbocie i przekazywania danych poza EOG: wskazać konkretnych dostawców.

## Dane do potwierdzenia przed publikacją

- Adres administratora: polityka podaje **Młochowska 88/1, 05-831 Rozalin**, a strona Kontakt na nowym froncie podaje adres rejestrowy **ul. Szkolna 7, 05-552 Mroków** i KRS 0000646211 (stara strona nigdzie tego nie pokazuje). Do potwierdzenia, który adres jest w KRS i czy dopisać KRS do polityki.
- Data ostatniej aktualizacji: wpisać po zatwierdzeniu.
