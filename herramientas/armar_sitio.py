import re, sys, shutil, os
src = open('/home/user/fr-maqueta/project/Main.dc.html', encoding='utf-8').read()
out = sys.argv[1]
helmet = re.search(r'<helmet>(.*?)</helmet>', src, re.S).group(1)
body = re.search(r'</helmet>(.*?)</x-dc>', src, re.S).group(1)
logic = re.search(r'<script type="text/x-dc"[^>]*>(.*?)</script>', src, re.S).group(1)
logic = logic.replace("'/_blob/edf01d3dfa544ea7ec9a5004035bfb44'", "'img/ritual-ix-frost-es.png'")
logic = logic.replace("'/_blob/8615f1838c2b23376817d52ce893c6d3'", "'img/ritual-ix-frost-en.png'")
body = body.replace("/_blob/edf01d3dfa544ea7ec9a5004035bfb44", "img/ritual-ix-frost-es.png")
assert "_blob" not in logic and "_blob" not in body
runtime = r'''
class DCLogic {
  constructor(props) { this.props = props || {}; this.state = {}; }
  setState(patch) {
    const prevTab = this.state.tab;
    this.state = Object.assign({}, this.state, typeof patch === 'function' ? patch(this.state) : patch);
    renderApp(this.state.tab !== prevTab);
  }
}
''' + logic + r'''
const TPL = document.getElementById('tpl');
const ROOT = document.getElementById('root');
const app = new Component({});
const HOLE = /\{\{\s*([^}]*?)\s*\}\}/g;
function look(expr, scope) {
  if (expr === 'true') return true;
  if (expr === 'false') return false;
  let v = scope;
  for (const k of expr.split('.')) { if (v == null) return undefined; v = v[k]; }
  return v;
}
function whole(val, scope) {
  const m = /^\s*\{\{\s*([^}]*?)\s*\}\}\s*$/.exec(val);
  return m ? look(m[1], scope) : undefined;
}
function fill(str, scope) {
  return str.replace(HOLE, (_, e) => { const v = look(e, scope); return v == null ? '' : String(v); });
}
function build(node, scope, parent) {
  if (node.nodeType === 3) { parent.appendChild(document.createTextNode(fill(node.nodeValue, scope))); return; }
  if (node.nodeType !== 1) return;
  const tag = node.localName;
  if (tag === 'sc-if') {
    if (whole(node.getAttribute('value'), scope)) for (const c of node.childNodes) build(c, scope, parent);
    return;
  }
  if (tag === 'sc-for') {
    const list = whole(node.getAttribute('list'), scope) || [];
    const as = node.getAttribute('as');
    list.forEach((item, i) => {
      const s = Object.assign(Object.create(scope), { [as]: item, index: i });
      for (const c of node.childNodes) build(c, s, parent);
    });
    return;
  }
  const el = node.cloneNode(false);
  for (const a of Array.from(el.attributes)) {
    if (/^on[a-z]+$/.test(a.name) && a.value.includes('{{')) {
      el.removeAttribute(a.name);
      const fn = whole(a.value, scope);
      if (typeof fn === 'function') el.addEventListener(a.name.slice(2), (ev) => { fn(ev); });
    } else if (a.value.includes('{{')) {
      el.setAttribute(a.name, fill(a.value, scope));
    }
  }
  const kids = node.localName === 'template' ? node.content.childNodes : node.childNodes;
  for (const c of kids) build(c, scope, el);
  parent.appendChild(el);
}
function renderApp(tabChanged) {
  const saved = {};
  ROOT.querySelectorAll('input[id],select[id],textarea[id]').forEach((f) => { saved[f.id] = f.value; });
  const scope = app.renderVals();
  const frag = document.createDocumentFragment();
  for (const c of TPL.content.childNodes) build(c, scope, frag);
  ROOT.replaceChildren(frag);
  ROOT.querySelectorAll('input[id],select[id],textarea[id]').forEach((f) => { if (f.id in saved) f.value = saved[f.id]; });
  if (tabChanged) window.scrollTo(0, 0);
}
renderApp(false);
'''
html = f'''<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Frozen Rites</title>
<meta name="description" content="Frozen Rites: Ritual diario de metal, conciertos en Chile y comunidad de tiendas de la escena.">
{helmet.strip()}
</head>
<body>
<template id="tpl">{body}</template>
<div id="root"></div>
<script>
{runtime}
</script>
</body>
</html>
'''
os.makedirs(out + '/img', exist_ok=True)
open(out + '/index.html', 'w', encoding='utf-8').write(html)
shutil.copy('/mnt/project-files/frozen-rites/ritual-ix/ritual-ix-frost-fanzine.png', out + '/img/ritual-ix-frost-es.png')
shutil.copy('/mnt/project-files/frozen-rites/ritual-ix/ritual-ix-frost-fanzine-en.png', out + '/img/ritual-ix-frost-en.png')
print('ok', len(html))
