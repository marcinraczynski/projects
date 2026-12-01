"""Składa koncepcje hero z src/*.part.html + src/shell.html.
Wynik: hero-lab/<nazwa>.html (do repo, korzysta z ../assets) oraz dist/<nazwa>.html (samowystarczalny, do podglądu)."""
import base64, pathlib, re, sys
here = pathlib.Path(__file__).parent
assets = here.parent / 'assets'
shell = (here / 'src/shell.html').read_text()

def part(src, name):
    m = re.search(r'<!--\s*' + name + r'\s*-->(.*?)<!--\s*/' + name + r'\s*-->', src, re.S)
    return m.group(1).strip() if m else ''

def inline(html):
    css = (assets / 'css/main.css').read_text()
    css = re.sub(r'url\(\.\./fonts/([^)]+)\)', lambda m: 'url(data:font/woff2;base64,' + base64.b64encode((assets/'fonts'/m.group(1)).read_bytes()).decode() + ')', css)
    html = re.sub(r'<link rel="preload"[^>]+>\n', '', html)
    html = html.replace('<link rel="stylesheet" href="../assets/css/main.css">', '<style>' + css + '</style>')
    html = html.replace('<link rel="stylesheet" href="lab.css">', '<style>' + (here/'lab.css').read_text() + '</style>')
    html = html.replace('<script src="lab.js"></script>', '<script>' + (here/'lab.js').read_text() + '</script>')
    logo = base64.b64encode((assets/'img/logo-kplus.svg').read_bytes()).decode()
    html = html.replace('../assets/img/logo-kplus.svg', 'data:image/svg+xml;base64,' + logo)
    return html

(here/'dist').mkdir(exist_ok=True)
for f in sorted((here/'src').glob('*.part.html')):
    src = f.read_text(); name = f.name.replace('.part.html', '')
    out = shell
    for k in ('title', 'tag', 'css', 'hero', 'js'):
        out = out.replace('{' + k + '}', part(src, k))
    (here / (name + '.html')).write_text(out)
    (here / 'dist' / (name + '.html')).write_text(inline(out))
    print('ok', name)
