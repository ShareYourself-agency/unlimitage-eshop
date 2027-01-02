import json, os, sys, urllib.parse, urllib.request, time
UA = {'User-Agent': 'ShareYourselfLogoFetch/1.0 (tomas@shareyourself.cz)'}
API = 'https://commons.wikimedia.org/w/api.php?'
def get(url):
    return urllib.request.urlopen(urllib.request.Request(url, headers=UA), timeout=60).read()
log = []
for line in open('logos.txt', encoding='utf-8'):
    line = line.strip()
    if not line or '|' not in line: continue
    slug, query = line.split('|', 1)
    d = 'raw/logos/' + slug; os.makedirs(d, exist_ok=True)
    if os.path.exists(d + '/0.svg') or os.path.exists(d + '/1.svg'): continue
    q = urllib.parse.urlencode({'action': 'query', 'format': 'json', 'generator': 'search', 'gsrnamespace': 6, 'gsrlimit': 20, 'gsrsearch': query, 'prop': 'imageinfo', 'iiprop': 'url|size|mime|extmetadata', 'iiurlwidth': 500})
    pages = {}
    for attempt in range(3):
        try:
            r = json.loads(get(API + q)); pages = r.get('query', {}).get('pages', {})
            if pages: break
            log.append({'slug': slug, 'note': json.dumps(r)[:300]})
        except Exception as e:
            log.append({'slug': slug, 'error': str(e)})
        time.sleep(3)
    svgs = [p for p in sorted(pages.values(), key=lambda x: x.get('index', 99)) if (p.get('imageinfo') or [{}])[0].get('mime') == 'image/svg+xml'][:6]
    for i, p in enumerate(svgs):
        ii = (p.get('imageinfo') or [{}])[0]
        meta = ii.get('extmetadata', {})
        entry = {'slug': slug, 'n': i, 'title': p['title'], 'url': ii['url'], 'page': ii.get('descriptionurl'), 'license': (meta.get('LicenseShortName') or {}).get('value'), 'w': ii.get('width'), 'h': ii.get('height')}
        try:
            open('%s/%d.svg' % (d, i), 'wb').write(get(ii['url']))
            open('%s/%d.png' % (d, i), 'wb').write(get(ii['thumburl']))
        except Exception as e:
            entry['error'] = str(e)
        log.append(entry); time.sleep(0.4)
json.dump(log, open('raw/logos/log2.json', 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print(len(log))
