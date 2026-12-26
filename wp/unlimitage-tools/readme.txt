Unlimitage Tools
================

Doplněk k šabloně Unlimitage pro WooCommerce.

Co dělá
- Okamžitý převod: platební metoda s QR kódem na stránce s potvrzením objednávky. Účet se bere z nastavení WooCommerce → Platby → Bankovní převod.
- Přidat kousek (Produkty → Přidat kousek): nahrání fotek, úprava hlavní fotky na krémové pozadí, údaje přes zaškrtávátka, založení produktu.
- Hlídání slevy: zájemce dostane jeden e-mail, když cena kousku klesne.
- Newsletter: formulář v patičce napojený na Ecomail (Nastavení → Unlimitage).
- Stav a součásti kousku jako zaškrtávátka v úpravě produktu.

Úprava fotek
Pozadí se odstraňuje přímo v prohlížeči, fotky se nikam jinam neposílají. Při prvním použití se na web jednorázově stáhne model (179 MB) do wp-content/uploads/unlimitage-tools/.

Použité knihovny
- ONNX Runtime Web 1.31.1, licence MIT (assets/ort/)
- Model IS-Net General Use, licence Apache 2.0, stahuje se z vydání projektu rembg na GitHubu
- QR Code Generator, Kazuhiko Arase, licence MIT (v šabloně)
