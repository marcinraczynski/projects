# Obecna strona solidhale.pl a nowy front: różnice i treści do wzięcia

Przegląd z 2.12.2026: strona główna, O Solid Hale, Dlaczego warto, Kontakt, Standardowe rozwiązania, Kalkulator,
Realizacje (lista i hale magazynowe), Oferty pracy, stopka. **Nic z tego nie jest jeszcze wprowadzone na front.**
Każdy punkt wymaga decyzji Marcina lub potwierdzenia klienta.

## Różnice w danych (do wyjaśnienia)

| Co | Obecna strona | Nowy front |
|---|---|---|
| Facebook | link w stopce do `facebook.com/people/SOLID-HALE-Hale-stalowe/100063670896202/` | `facebook.com/SolidHaleStalowe/` (adres od Marcina). Sprawdzić, czy to ten sam profil. |
| Instagram | `instagram.com/solid_hale/` | to samo |
| Adres | Młochowska 88/1 (polityka), Młochowska 88 (Kontakt, stopka) | ul. Młochowska 88; na Kontakcie adres rejestrowy ul. Szkolna 7, 05-552 Mroków i KRS (tego na starej stronie nie ma) |
| NIP, REGON | 7343543956, 365876867 | zgodne |
| Liczby | „wieloletnie doświadczenie”, „setki obiektów, które powstały przy naszym udziale” | 10+ lat, 250+ hal, 150 tys. m², działamy od 2016. Na starej stronie tych liczb nie ma: do potwierdzenia u klienta. |
| Miasta | Warszawa, Łódź, Kraków, Lublin, Częstochowa | to samo + Kielce |
| Godziny, telefon, e-mail | Pn-Pt 8:00-16:00, +48 507 444 570, biuro@solidhale.pl | zgodne |
| Kontakty imienne | Dział handlowy, Realizacje (2 osoby), Księgowość (osobny e-mail), mapa województw z handlowcami | tylko biuro@ i jeden telefon. Do decyzji, czy pokazywać osoby (zmiany kadrowe = aktualizacja strony). |
| Chatbot | działa asystent AI („Twój AI asystent w SOLID HALE”, szybkie pytania: wstępna wycena, typy hal, czas budowy) | brak (planowany po starcie). Ważne przy decyzji o chatbocie: klient już go ma i opisuje w polityce. Ustalić dostawcę. |
| Analityka i reklama | baner cookies, GA, Google Ads (`_gcl`), Meta Pixel (`_fbp`) wg tabeli cookies | brak. Ustalić, czy klient prowadzi kampanie (wpływa na GTM i baner). |
| Formularz | imię i nazwisko, e-mail, telefon, wiadomość, długa zgoda, captcha, link do obowiązku informacyjnego | imię, telefon lub e-mail, wiadomość, krótka zgoda |

## Treści, które warto wziąć

- **Opinie klientów** (strona główna, Google i Oferteo). Na froncie jest tylko SSG Performance. Nadają się: Przemysław Wysocki (odbiory bez uwag, terminy), Aneta Górska (dokumentacja i budowa), Steel Car haki holownicze Galia (porządek na budowie, terminowość), Konrad (współpraca od kilku lat), Olimpia, Piotr (Oferteo). Dwa wpisy z Oferteo to zapytania, a nie opinie: pominąć.
- **Oferta pracy „Monter konstrukcji stalowych”**: pełne obowiązki, wymagania, „mile widziane” i możliwość przyuczenia. Na `kariera.html` te pola są „do uzupełnienia”, można je wypełnić tą treścią.
- **Zakres prac i typy obiektów**: hale sportowe, handlowe, stacje obsługi samochodów, przechowalnie i sortownie owoców i warzyw, obory wolnostanowiskowe, kurniki, magazyny zbożowe, centra logistyczne.
- **Argumenty o jakości**: polska stal konstrukcyjna (profile walcowane i gięte), prefabrykaty i fasady Wiśniowski, własny dział kontroli jakości, dokumentacja 2D i 3D, obliczenia i rysunki montażowe od projektantów z uprawnieniami, montaż hal standardowych bez spawania i nawiercania na budowie.
- **Wyposażenie obiektów** (osobne podstrony): bramy segmentowe, systemy przeładunkowe, drzwi, okna, fasady aluminiowe.
- **Realizacje z opisami powierzchni** w galeriach (np. „Hala magazynowa 1723 m²”, „Budynek magazynowy z zapleczem biurowo-socjalnym 450 m²”): źródło brakujących powierzchni do podstron realizacji, jeśli klient wskaże, które to obiekty.

## Adresy do przekierowań 301 przy wdrożeniu WordPressa

Stara strona ma rozbudowaną strukturę (m.in. `/oferta/indywidualne-rozwiazania/hale-rolnicze/obory`, `/kurniki`, `/magazyny-do-zboza`,
`/hale-logistyczne`, `/hale-systemowe`, `/hale-przemyslowe`, `/oferta/kalkulator-ceny-i-koszty-budowy-hal`, `/o-nas/oferty-pracy`,
`/realizacje/hale-magazynowe`, `/blog`, `/polityka-cookies`, `/tabela-cookies`, `/obowiazek-informacyjny`). Przed startem zrobić pełną listę
adresów (mapa strony lub Search Console) i przypisać każdy do nowej podstrony, żeby nie stracić pozycji w Google.
`/polityka-cookies` i `/tabela-cookies` kierować na nową politykę (`#cookies`, `#tabela-cookies`).
