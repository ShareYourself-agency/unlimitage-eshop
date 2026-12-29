# Unlimitage – nasazení nové šablony

Balíček obsahuje dva soubory:

- `unlimitage.zip` – šablona (vzhled celého e-shopu včetně košíku a pokladny)
- `unlimitage-tools.zip` – plugin (okamžitý převod s QR kódem, přidání kousku s úpravou fotek, hlídání slevy, newsletter)

Šablona funguje i bez pluginu, jen bez uvedených funkcí. Vyžaduje WooCommerce, PHP 7.4 a novější (vyvíjeno na 8.3).

## Stav k 29. 12. 2026

Šablona i plugin už na webu jsou, nic se nenahrává.

- Plugin **Unlimitage Tools 1.0.3** je aktivní. Platební metoda „Okamžitý převod“ je vypnutá.
- Šablona **Unlimitage** je nainstalovaná a neaktivní, web běží na Astra Child.
- Model pro úpravu fotek je stažený v `wp-content/uploads/unlimitage-tools/`.
- Nastavení → Unlimitage: číslo seznamu Ecomailu je vyplněné (1), klíč API chybí.
- WooCommerce → Platby → Bankovní převod: jsou vyplněné tři účty (CZK, EUR, PLN). QR platba vybere účet podle měny objednávky; u korunového účtu bez IBAN si ho dopočítá z čísla účtu.

### Zbývá ke spuštění

1. Zkontrolovat, že název každého účtu u metody Bankovní převod obsahuje kód měny (CZK, EUR, PLN).
2. Vložit klíč API Ecomailu do Nastavení → Unlimitage.
3. Ráno po noční záloze (3–5 h) aktivovat šablonu Unlimitage.
4. Hummingbird → Clear all cache.
5. Zapnout „Okamžitý převod“ ve WooCommerce → Nastavení → Platby.
6. Zkušební objednávka kartou (Comgate) a převodem, zkontrolovat oba e-maily, objednávky zrušit.
7. Apple Pay a Google Pay jsou zapnuté v Comgate i ve WooPayments. Nechat jen jednu cestu, jinak se v pokladně nabízejí dvakrát.

Vrácení zpět: Vzhled → Šablony → aktivovat Astra Child a vymazat mezipaměť. Šablona nic nemaže ani nepřepisuje.

E-maily k objednávce mají s novou šablonou barvy a logo webu. Řeší to filtry v `functions.php`, nastavení WooCommerce v databázi se nemění.

## Co šablona na webu nemění

- Produkty, kategorie, objednávky, zákazníci ani nastavení WooCommerce.
- Obsah stávajících stránek. Košík a pokladnu vykresluje šablona sama, obsah těchto stránek v administraci nepoužívá a nepřepisuje.
- Stávající šablona zůstává nainstalovaná. Návrat je přepnutí šablony zpět ve Vzhled → Šablony.

Při aktivaci šablona založí prázdné stránky, pokud na webu chybí: `na-zakazku`, `prodat`, `oblibene`, `kontrola-autenticity`, `kontakt`. Existující stránky se stejnou adresou nechává být a jen jim dá nový vzhled.

## Postup

1. **Záloha** databáze a složky `wp-content/themes`.
2. **Plugin:** Pluginy → Přidat → Nahrát `unlimitage-tools.zip` → Aktivovat. ZIP má zhruba 5 MB.
3. **Šablona:** Vzhled → Šablony → Přidat → Nahrát `unlimitage.zip`. Zatím neaktivovat, nejdřív Živý náhled.
4. **Kontrola v náhledu** (viz seznam níže), potom Aktivovat.
5. **Platby:** WooCommerce → Nastavení → Platby → zapnout „Okamžitý převod (QR platba)“. Číslo účtu a IBAN se berou z metody Bankovní převod, tam musí být vyplněný IBAN, jinak se QR kód nezobrazí.
6. **Newsletter:** Nastavení → Unlimitage → klíč API a ID seznamu z Ecomailu. Dokud nejsou vyplněné, formulář se na webu neukazuje.
7. **Úprava fotek:** Produkty → Přidat kousek → tlačítko „Připravit úpravu fotek“. Stáhne se model (179 MB) do `wp-content/uploads/unlimitage-tools/`. Kdyby stažení na hostingu nedoběhlo, stačí soubor `isnet-general-use.onnx` nahrát do té složky přes FTP (odkaz je v `inc/add-piece.php`, konstanta `UNLT_MODEL_SRC`).
8. **Mezipaměť:** po aktivaci vyprázdnit cache (Hummingbird) a případně CDN.

## Co šablona čeká od struktury webu

Odpovídá tomu, jak je web postavený dnes:

- Značky jsou podkategorie kategorie s adresou `znacky`.
- Dámské a pánské zboží jsou kategorie `damska-moda` a `panska-moda`.
- Název produktu začíná značkou velkými písmeny (např. „ROLEX Datejust 41“). Šablona značku z názvu na kartě odděluje.

Nová pole produktu: `_unl_stav` (stav) a `_unl_soucasti` (součásti balení). U starších produktů nejsou vyplněná a příslušné řádky se na detailu jednoduše nezobrazí.

Fotky nahrané před nasazením nemají nové velikosti obrázků (`unl-card`, `unl-large`). Šablona si u nich vezme nejbližší existující velikost, takže přegenerování náhledů není nutné.

## Soužití s pluginy webu (ověřeno v náhledu na ostrém webu 26. 12. 2026)

- **Elementor Pro (Theme Builder):** šablona si hlavičku, patičku, výpis a detail produktu kreslí sama. Šablony Elementoru pro patičku a detail produktu se s ní nepoužijí, v Elementoru ale zůstávají beze změny.
- **Top Bar:** horní lišta z pluginu se skrývá, šablona má vlastní.
- **CURCY a GTranslate:** plovoucí přepínače se na počítači skrývají, přepínání je v hlavičce. Na telefonu zůstávají.
- **Pokladna:** pole IČO a DIČ z Flexible Checkout Fields, doprava i platby Comgate se v nové pokladně zobrazují.

## Co je potřeba ověřit přímo na webu

Tyhle věci jsme na kopii webu ověřit nemohli, protože závisí na pluginech a nastavení ostrého webu:

- **Comgate (Toret):** že se platba kartou nabízí v pokladně a projde testovací objednávka.
- **Měny (CURCY):** přepínač CZK/EUR v hlavičce používá adresu s parametrem `wmc-currency`. Zkontrolovat ceny na kartě, detailu, v košíku a v pokladně.
- **Překlady (GTranslate):** přepínač CZ/EN/PL v hlavičce volá funkci `doGTranslate`. Pokud je GTranslate nastavený jinak (podsložky, vlastní widget), přepínač je potřeba upravit.
- **Flexible Checkout Fields:** vlastní pole v pokladně by se měla vykreslit, vzhled může chtít doladit.
- **Úryvek na řazení produktů (Code Snippets):** šablona nabízí řazení Nejnovější, Od nejlevnějšího, Od nejdražšího a výchozí je Nejnovější. Pokud úryvek řazení přepisuje, zkontrolovat výpis.
- **Formuláře (Forminator):** stránky Prodat a Na zakázku vedou poptávky na WhatsApp a Instagram, stávající formuláře se do nich nevkládají.
- **Mergado a měřicí kódy:** šablona volá standardní `wp_head` a `wp_footer`, feedy ani měření by se měnit neměly.
- **E-maily:** hlídání slevy a potvrzení objednávky se posílají přes WooCommerce, tedy stejnou cestou jako dosud.

## Kontrolní seznam po aktivaci

- [ ] Úvod, výpis kategorie, detail produktu
- [ ] Přidání do košíku (otevře se boční panel), stránka Košík
- [ ] Pokladna: doprava, všechny platební metody, odeslání testovací objednávky
- [ ] Stránka s potvrzením: QR kód u převodu, e-mail s platebními údaji
- [ ] Oblíbené (srdíčko), Hlídat slevu
- [ ] Přepnutí měny a jazyka
- [ ] Telefon: úvod, detail, košík, pokladna
- [ ] Produkty → Přidat kousek: nahrát fotku, zkontrolovat úpravu, uložit jako koncept

## Kontakt

Share Yourself, Tomáš Nygrýn, tomas@shareyourself.cz
