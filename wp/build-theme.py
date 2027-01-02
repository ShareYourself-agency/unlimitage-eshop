#!/usr/bin/env python3
"""Převede schválené statické stránky návrhu (../*.html) na části šablony:
   assets/css/<klíč>.css, assets/js/<klíč>.js a parts/<klíč>.php.
   Spouští se z adresáře wp/:  python3 build-theme.py"""
import re, shutil, os, glob
SRC = '..'; T = 'unlimitage'
PAGES = {'navrh-6': 'home', 'maison-kategorie': 'kategorie', 'maison-produkt': 'produkt', 'maison-zakazka': 'zakazka',
         'maison-prodat': 'prodat', 'maison-butik': 'butik', 'maison-autenticita': 'autenticita', 'maison-oblibene': 'oblibene',
         'maison-kosik': 'kosik', 'maison-pokladna': 'pokladna', 'maison-dekujeme': 'dekujeme'}
STATIC_PARTS = ['home', 'zakazka', 'prodat', 'butik', 'autenticita', 'oblibene']   # ostatní šablony jsou psané ručně v PHP
PAGE_JS = ['home', 'zakazka']  # produkt.js je psaný ručně pro šablonu
def php(expr): return '<?php echo esc_url(%s); ?>' % expr
LINKS = [('maison-kategorie.html?g=d', "unl_url('damske')"), ('maison-kategorie.html?g=p', "unl_url('panske')"),
         ('maison-kategorie.html', "unl_url('shop')"), ('maison-produkt.html', "unl_url('shop')"), ('navrh-6.html', "unl_url('home')"),
         ('maison-zakazka.html', "unl_url('zakazka')"), ('maison-prodat.html', "unl_url('prodat')"), ('maison-butik.html', "unl_url('butik')"),
         ('maison-autenticita.html', "unl_url('autenticita')"), ('maison-oblibene.html', "unl_url('oblibene')"),
         ('maison-kosik.html', "unl_url('kosik')"), ('maison-pokladna.html', "unl_url('pokladna')")]
BRANDS = {'Hermès': 'hermes', 'Chanel': 'chanel', 'Dior': 'christian-dior', 'Louis Vuitton': 'louis-vuitton', 'Rolex': 'rolex',
          'Cartier': 'cartier', 'Gucci': 'gucci', 'Celine': 'celine'}
def body(html):
    m = re.search(r'<main>(.*?)</main>', html, re.S).group(1)
    for a, b in LINKS:
        m = m.replace('href="%s#' % a, 'href="%s#' % php(b)).replace('href="%s"' % a, 'href="%s"' % php(b))
    m = m.replace('src="img/', 'src="<?php echo UNL_IMG; ?>')
    m = m.replace('poster="img/', 'poster="<?php echo UNL_IMG; ?>')
    return m
os.makedirs(T + '/parts', exist_ok=True)
for src, key in PAGES.items():
    html = open('%s/%s.html' % (SRC, src), encoding='utf-8').read()
    css = re.search(r'<style>\n(.*?)\n</style>', html, re.S).group(1).replace('url(img/', 'url(../img/')
    open('%s/assets/css/%s.css' % (T, key), 'w', encoding='utf-8').write(css + '\n')
    if key in PAGE_JS:
        js = re.search(r'<script src="maison.js"></script>\s*<script>\n?(.*?)</script>', html, re.S).group(1)
        js = js.replace('''"img/'+''', '''"'+UNL.img+''').replace("url(img/'+", "url('+UNL.img+")
        open('%s/assets/js/%s.js' % (T, key), 'w', encoding='utf-8').write(js)
    if key in STATIC_PARTS:
        b = body(html)
        if key == 'home':
            b = re.sub(r'<div class="sel" data-products="8"[^>]*></div>', '<div class="sel"><?php echo unl_products([\'limit\' => 8]); ?></div>', b)
            def brand(m):
                slug = BRANDS.get(m.group(3))
                href = "<?php echo esc_url(unl_cat_url('%s')); ?>" % slug if slug else m.group(1)
                return '<a class="br" href="%s">%s<h3>%s</h3>' % (href, m.group(2), m.group(3))
            b = re.sub(r'<a class="br" href="([^"]*)">(.*?)<h3>([^<]*)</h3>', brand, b)
            b = re.sub(r'<div class="bwall rv" id="bwall">.*?\n</div>', '<?php unl_brand_wall(); ?>', b, flags=re.S)
            b = b.replace('href="#vyber"', 'href="#vyber"')
        if key == 'oblibene':
            b = re.sub(r'<div class="sel" data-products="4"[^>]*></div>', '<div class="sel"><?php echo unl_products([\'limit\' => 4, \'orderby\' => \'rand\']); ?></div>', b)
        assert 'data-products' not in b and '.html' not in b, (key, re.findall(r'[\w-]+\.html', b))
        open('%s/parts/%s.php' % (T, key), 'w', encoding='utf-8').write("<?php defined('ABSPATH') || exit; ?>\n" + b.strip() + '\n')
# společné styly
css = open(SRC + '/maison.css', encoding='utf-8').read().replace('url(img/', 'url(../img/')
css += open('theme-extra.css', encoding='utf-8').read()
open(T + '/assets/css/maison.css', 'w', encoding='utf-8').write(css)
# obrázky použité v šabloně
used = set()
for f in glob.glob(T + '/parts/*.php') + glob.glob(T + '/assets/js/*.js') + glob.glob(T + '/assets/css/*.css') + glob.glob(T + '/*.php'):
    s = open(f, encoding='utf-8').read()
    used |= set(re.findall(r"(?:UNL_IMG; \?>|\.\./img/)([\w.-]+\.(?:webp|png|jpg|mp4))", s))
    used |= {x + '.webp' for x in re.findall(r"\['((?:k|c)-\d+)'", s)}
for n in sorted(used):
    if os.path.exists(SRC + '/img/' + n): shutil.copy(SRC + '/img/' + n, T + '/assets/img/' + n)
    else: print('chybí obrázek', n)
import glob as _g, shutil as _s
for _f in _g.glob('../img/logo-*.svg') + ['../img/logos.json']:
    _s.copy(_f, T + '/assets/img/')
print('hotovo:', len(used), 'obrázků')
