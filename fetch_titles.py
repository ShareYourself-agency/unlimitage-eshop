import json, os, urllib.parse, urllib.request, time
UA = {'User-Agent': 'ShareYourselfLogoFetch/1.0 (tomas@shareyourself.cz)'}
API = 'https://commons.wikimedia.org/w/api.php?'
def get(url):
    return urllib.request.urlopen(urllib.request.Request(url, headers=UA), timeout=60).read()
log = []
for line in open('titles.txt', encoding='utf-8'):
    line = line.strip()
    if '|' not in line: continue
    slug, titles = line.split('|', 1)
    d = 'raw/logos/' + slug; os.makedirs(d, exist_ok=True)
    q = urllib.parse.urlencode({'action': 'query', 'format': 'json', 'titles': '|'.join('File:' + t for t in titles.split(';')), 'prop': 'imageinfo', 'iiprop': 'url|size|mime|extmetadata', 'iiurlwidth': 500})
    try:
        pages = json.loads(get(API + q)).get('query', {}).get('pages', {})
    except Exception as e:
        log.append({'slug': slug, 'error': str(e)}); continue
    i = 0
    for p in pages.values():
        ii = (p.get('imageinfo') or [None])[0]
        if not ii: continue
        meta = ii.get('extmetadata', {})
        e = {'slug': slug, 'n': 't%d' % i, 'title': p['title'], 'mime': ii.get('mime'), 'license': (meta.get('LicenseShortName') or {}).get('value'), 'w': ii.get('width'), 'h': ii.get('height'), 'page': ii.get('descriptionurl')}
        try:
            ext = 'svg' if ii.get('mime') == 'image/svg+xml' else 'bin'
            open('%s/t%d.%s' % (d, i, ext), 'wb').write(get(ii['url'])); open('%s/t%d.png' % (d, i), 'wb').write(get(ii['thumburl']))
        except Exception as ex:
            e['error'] = str(ex)
        log.append(e); i += 1; time.sleep(0.5)
    time.sleep(1)
json.dump(log, open('raw/logos/log3.json', 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
