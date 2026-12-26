# Unlimitage – šablona pro WooCommerce

- `unlimitage/` – šablona (nahrává se do `wp-content/themes/`).
- `build-theme.py` – převede schválené statické stránky návrhu (`../*.html`) na části šablony (`parts/`, `assets/css`, `assets/js`). Spouští se po každé změně návrhu.
- `theme-extra.css` – styly navíc pro WordPress a WooCommerce, připojují se k `maison.css`.
- `seed/` – zkušební produkty pro lokální vývoj (`wp eval-file seed/seed.php`). Na ostrém webu se nespouští.
- `dev-sync.sh` – zkopíruje šablonu do lokálního WordPressu.

Značky jsou podkategorie kategorie se slugem `znacky`, dámské a pánské zboží kategorie `damska-moda` a `panska-moda` (stejně jako na současném webu).
Stav kousku je v poli `_unl_stav`, součásti balení v poli `_unl_soucasti`.

## Plugin a balení

- `unlimitage-tools/` – plugin (okamžitý převod s QR, přidání kousku s úpravou fotek, hlídání slevy, newsletter přes Ecomail).
- `package.sh` – zabalí šablonu a plugin do `dist/*.zip` pro nahrání do WordPressu.
- `NASAZENI.md` – postup nasazení na stávající web a seznam věcí k ověření.
