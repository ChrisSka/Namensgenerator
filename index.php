<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Namensgenerator – aus Elternnamen</title>
  <style>
    :root {
      --bg: #0f172a; /* slate-900 */
      --card: #111827ee; /* gray-900 */
      --ink: #e5e7eb; /* gray-200 */
      --muted: #9ca3af; /* gray-400 */
      --accent: #22d3ee; /* cyan-400 */
      --accent-2: #a78bfa; /* violet-400 */
      --good: #34d399;
    }
    * { box-sizing: border-box; }
    html, body { height: 100%; }
    body {
      margin: 0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial;
      background: radial-gradient(1200px 600px at 80% -10%, #1e293b 0%, #0b1223 40%, var(--bg) 100%);
      color: var(--ink);
    }
    .wrap { max-width: 980px; margin: 40px auto; padding: 16px; }
    .card {
      background: linear-gradient(180deg, #0b1223cc, var(--card));
      border: 1px solid #1f2937; border-radius: 18px; padding: 20px; backdrop-filter: blur(4px);
      box-shadow: 0 12px 40px rgba(0,0,0,.35);
    }
    h1 { font-size: clamp(24px, 3.8vw, 36px); margin: 0 0 6px; letter-spacing: .3px; }
    p.sub { margin-top: 0; color: var(--muted); }
    label { display:block; font-weight:600; margin: 14px 0 6px; }
    input[type="text"], select, input[type="number"]{
      width: 100%; padding: 12px 14px; border-radius: 12px; border: 1px solid #374151; background:#0b1223; color:var(--ink);
      outline: none; transition: border .15s;
    }
    input:focus, select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(34,211,238,.15); }
    .row { display:grid; grid-template-columns: 1fr; gap: 14px; }
    @media (min-width:720px){ .row { grid-template-columns: repeat(2, 1fr);} }
    .controls { display:grid; grid-template-columns: repeat(3,1fr); gap:12px; }
    @media (max-width:680px){ .controls{ grid-template-columns:1fr; } }
    .btn { display:inline-flex; align-items:center; gap:10px; padding:12px 16px; border-radius: 14px; border:1px solid #334155; cursor:pointer; background:#0b1223; color:var(--ink); font-weight:600; }
    .btn:hover{ border-color: var(--accent); box-shadow: 0 0 0 3px rgba(34,211,238,.12); }
    .btn.primary{ background: linear-gradient(135deg, var(--accent), var(--accent-2)); color:#0b1223; border:0; }
    .btn.primary:hover{ filter: brightness(1.06); }
    .grid{ display:grid; grid-template-columns: repeat(auto-fill, minmax(180px,1fr)); gap:12px; margin-top:14px; }
    .name{ padding:14px 12px; border:1px solid #334155; border-radius:12px; background:#0b1223; display:flex; align-items:center; justify-content:space-between; gap:10px; }
    .muted{ color: var(--muted); font-size: 12px; }
    .footer{ margin-top: 18px; color: var(--muted); font-size: 13px; display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; }
    .range { width:100%; }
    .fav-section { margin-top: 20px; }
    .fav-title { font-weight: bold; margin-bottom: 6px; }
    .hidden { display:none; }
    #toast {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(135, 245, 121, 1);
    color: #000000ff;
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 14px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.4s;
    z-index: 9999;
    }
    #toast.show {
    opacity: 1;
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1>Namensgenerator</h1>
      <p class="sub">Gib die Elternnamen ein – wir schlagen passende Kindernamen vor (klassisch, modern oder kreative Mischformen).</p>

      <div class="row">
        <div>
          <label for="father">Name des Vaters</label>
          <input id="father" type="text" placeholder="z. B. Christian" autocomplete="off" />
        </div>
        <div>
          <label for="mother">Name der Mutter</label>
          <input id="mother" type="text" placeholder="z. B. Daniela" autocomplete="off" />
        </div>
      </div>

      <div class="row" style="margin-top:8px;">
        <div>
          <label for="gender">Geschlecht</label>
          <select id="gender">
            <option value="m">männlich</option>
            <option value="f">weiblich</option>
            <option value="u">unisex</option>
          </select>
        </div>
        <div>
          <label for="style">Stil</label>
          <select id="style">
            <option value="mix">Mischung (empfohlen)</option>
            <option value="classic">Klassisch (echte Namen)</option>
            <option value="modern">Modern/kurz</option>
            <option value="blend">Kreative Mischung aus Elternnamen</option>
          </select>
        </div>
      </div>

      <div class="controls" style="margin: 14px 0 4px;">
        <div>
          <label for="maxLen">Max. Länge <span class="muted" id="maxLenOut">(12)</span></label>
          <input id="maxLen" class="range" type="range" min="3" max="14" value="12" />
        </div>
        <div>
          <label for="similarity">Eltern-Ähnlichkeit <span class="muted" id="simOut">(mittel)</span></label>
          <input id="similarity" class="range" type="range" min="0" max="2" step="1" value="1" />
        </div>
        <div>
          <label for="count">Anzahl Vorschläge</label>
          <input id="count" type="number" min="3" max="36" value="12" />
        </div>
      </div>

      <div style="margin-top: 8px; display:flex; gap:10px; flex-wrap:wrap;">
        <button id="btnGen" class="btn primary" disabled>⚡ Vorschläge generieren</button>
        <button id="btnShuffle" class="btn" disabled>🔁 Neue Runde</button>
        <button id="btnCopy" class="btn" disabled>📋 Liste kopieren</button>
        <button id="btnFavs" class="btn">⭐ Favoriten anzeigen</button>
        <button id="btnFavsCopy" class="btn">📋 Favoriten kopieren</button>
      </div>

      <div id="out" class="grid" aria-live="polite" style="min-height: 48px; margin-top:12px;"></div>

      <div id="favSection" class="fav-section hidden">
        <div class="fav-title">Favoriten</div>
        <div id="favList" class="grid"></div>
      </div>

      <div class="footer">
        <span id="loadState" class="muted">Lade Namenslisten…</span>
        <span class="muted">Umlaute werden korrekt behandelt. Y gilt als Konsonant.</span>
      </div>
    </div>
  </div>

<script>
document.addEventListener('DOMContentLoaded', () => {
// ====== CSV-Loader mit Fallback ======
let namesMale = [];
let namesFemale = [];
let namesUnisex = [];
let namesReady = false;

async function loadNames(file) {
  const res = await fetch(file);
  if (!res.ok) throw new Error('HTTP '+res.status);
  const text = await res.text();
  return text.split(/[\r\n]+/).map(n => n.trim()).filter(Boolean);
}

function toast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2500);
}

async function initNames() {
  const elState = document.getElementById('loadState');
  try {
    [namesMale, namesFemale, namesUnisex] = await Promise.all([
      loadNames('names_male.csv'),
      loadNames('names_female.csv'),
      loadNames('names_unisex.csv')
    ]);
    namesReady = (namesMale.length + namesFemale.length + namesUnisex.length) > 0;
    elState.textContent = `Listen geladen: m=${namesMale.length}, f=${namesFemale.length}, u=${namesUnisex.length}`;
  } catch (e) {
    // Fallback auf kleine, eingebaute Liste – damit funktioniert es auch ohne Server
    namesMale   = ["Ben","Paul","Finn","Elias","Noah","Leon","Luca","Jonas","Emil","Milan","Theo","Max","Liam","Mats","Henry","Felix","Anton","Jakob","Oskar","Karl","Moritz"];
    namesFemale = ["Mia","Emma","Hannah","Sophia","Lina","Lea","Marie","Emilia","Lena","Ella","Clara","Lotta","Amelie","Frieda","Nora","Luna","Luisa","Lara","Greta","Mila","Ida"];
    namesUnisex = ["Alex","Ari","Charlie","Kim","Robin","Sascha","Sam","Toni","Jule","Lou","Jamie","Mika"];
    namesReady = true;
    elState.textContent = "CSV konnte nicht geladen werden – Fallback-Listen aktiv. Tipp: Seite über http://localhost/ ausliefern.";
  } finally {
    // Buttons freigeben
    ['btnGen','btnShuffle','btnCopy'].forEach(id => {
      const b = document.getElementById(id);
      if (b) b.disabled = false;
    });
  }
}
initNames();

// ====== Utils ======
const norm = s => s.toLowerCase()
  .normalize('NFD')
  .replace(/[\u0300-\u036f]/g,'')
  .replace(/[^a-zäöüß\-\s]/g,'')
  .replace(/\s+/g,'')
  .replace(/y/g,'j');

function shuffleArray(arr){
  const a = arr.slice();
  for (let i=a.length-1; i>0; i--) {
    const j = Math.floor(Math.random()*(i+1));
    [a[i], a[j]] = [a[j], a[i]];
  }
  return a;
}

function splitSyllables(name){
  const s = norm(name);
  const parts = s.match(/[^aeiouäöü]*[aeiouäöü]+[^aeiouäöü]*/g) || [s];
  return parts.map(p => p.replace(/[^a-zäöüß]/g,''));
}

function title(s){ return s ? s[0].toUpperCase() + s.slice(1) : s; }

function uniqueDedup(arr, father, mother){
  const seen = new Set();
  const parents = new Set([norm(father), norm(mother)]);
  return arr.filter(x=>{
    const nx = norm(x);
    if (parents.has(nx)) return false;
    if (seen.has(nx)) return false;
    seen.add(nx);
    return true;
  });
}

// ====== Generatoren ======
function blendParents(father, mother, maxLen, similarityLevel){
  const fa = splitSyllables(father);
  const mo = splitSyllables(mother);
  const candidates = new Set();
  const cap = s => s ? s[0].toUpperCase()+s.slice(1) : s;

  for (let i=0;i<fa.length;i++){
    for (let j=0;j<mo.length;j++){
      const a = cap((fa.slice(0, i+1).join('') + mo.slice(j).join('')).slice(0, maxLen));
      const b = cap((mo.slice(0, j+1).join('') + fa.slice(i).join('')).slice(0, maxLen));
      if (a.length>=3) candidates.add(a);
      if (b.length>=3) candidates.add(b);
    }
  }
  const f = norm(father), m = norm(mother);
  for (let i=2;i<=Math.min(4,f.length);i++){
    for (let j=2;j<=Math.min(4,m.length);j++){
      const a = (f.slice(0,i)+m.slice(-j)).slice(0,maxLen);
      const b = (m.slice(0,j)+f.slice(-i)).slice(0,maxLen);
      if (a.length>=3) candidates.add(a[0].toUpperCase()+a.slice(1));
      if (b.length>=3) candidates.add(b[0].toUpperCase()+b.slice(1));
    }
  }
  const nF = norm(father), nM = norm(mother);
  const keepBySim = (s) => {
    const nS = norm(s);
    const shared = new Set([...nS].filter(ch => nF.includes(ch) || nM.includes(ch))).size;
    const ratio = shared / Math.max(1, new Set(nS).size);
    if (similarityLevel===2) return ratio >= 0.6;
    if (similarityLevel===1) return ratio >= 0.35;
    return ratio >= 0.15;
  };
  return shuffleArray([...candidates].filter(keepBySim));
}

function pickFromRealLists(gender, father, mother, maxLen, modern=false){
  let pool = [];
  if (gender==='m') pool = namesMale;
  else if (gender==='f') pool = namesFemale;
  else pool = namesUnisex.concat(namesMale, namesFemale);

  pool = pool.filter(n => n.length <= (modern ? Math.min(maxLen,6) : maxLen));
  pool = shuffleArray(pool);

  const nF = norm(father), nM = norm(mother);
  const score = (name)=>{
    const n = norm(name);
    const shared = new Set([...n].filter(ch => nF.includes(ch) || nM.includes(ch))).size;
    return shared + (modern ? (6 - Math.min(n.length,6))*0.2 : 0);
  };

  pool = pool.sort((a,b)=>score(b)-score(a)).slice(0, 300);
  return shuffleArray(pool);
}

// ====== Render & Favoriten ======
function render(list){
  const box = document.getElementById('out');
  box.innerHTML = '';
  if (!list.length){
    box.innerHTML = '<div class="muted" style="grid-column:auto / span 3">Bitte beide Elternnamen eingeben und auf „Vorschläge generieren“ klicken.</div>';
    return;
  }
  const frag = document.createDocumentFragment();
  list.forEach((name)=>{
    const el = document.createElement('div');
    el.className = 'name';
    const span = document.createElement('span');
    span.textContent = name;
    const btn = document.createElement('button');
    btn.className = 'btn';
    btn.title = 'Favorisieren';
    btn.setAttribute('aria-label', 'Favorisieren');
    btn.textContent = '★';
    btn.addEventListener('click', () => saveFav(name));
    el.appendChild(span);
    el.appendChild(btn);
    frag.appendChild(el);
  });
  box.appendChild(frag);
}

const FAV_KEY = 'fav-names';
function getFavs(){
  try { return JSON.parse(localStorage.getItem(FAV_KEY) || '[]'); } catch { return []; }
}
function setFavs(arr){
  try { localStorage.setItem(FAV_KEY, JSON.stringify(arr)); } catch {}
}
function saveFav(name){
  const favs = getFavs();
  if (!favs.includes(name)) favs.push(name);
  setFavs(favs);
  showFavorites();
}
function removeFav(name){
  const favs = getFavs().filter(n => n !== name);
  setFavs(favs);
  showFavorites();
}
function showFavorites(){
  const sec = document.getElementById('favSection');
  const list = document.getElementById('favList');
  const favs = getFavs();
  list.innerHTML = '';
  if (!favs.length){
    list.innerHTML = '<div class="muted">Keine Favoriten gespeichert.</div>';
  } else {
    favs.forEach(name => {
      const el = document.createElement('div');
      el.className = 'name';
      const span = document.createElement('span');
      span.textContent = name;
      const btn = document.createElement('button');
      btn.className = 'btn';
      btn.title = 'Entfernen';
      btn.textContent = '✕';
      btn.addEventListener('click', () => removeFav(name));
      el.appendChild(span);
      el.appendChild(btn);
      list.appendChild(el);
    });
  }
  sec.classList.remove('hidden');
}

// ====== Generate-Flow ======
function generate(){
  if (!namesReady){
    toast('Namenslisten noch nicht geladen.');
    return;
  }
  const father = document.getElementById('father').value.trim();
  const mother = document.getElementById('mother').value.trim();
  const gender = document.getElementById('gender').value;
  const style = document.getElementById('style').value;
  const maxLen = +document.getElementById('maxLen').value;
  const similarity = +document.getElementById('similarity').value;
  const count = +document.getElementById('count').value;

  if (!father || !mother){ render([]); return; }

  let out = [];
  if (style === 'classic'){
    out = pickFromRealLists(gender, father, mother, maxLen, false);
  } else if (style === 'modern'){
    out = pickFromRealLists(gender, father, mother, maxLen, true);
  } else if (style === 'blend'){
    out = blendParents(father, mother, maxLen, similarity);
  } else { // mix
    const classic = pickFromRealLists(gender, father, mother, maxLen, false).slice(0, Math.ceil(count*1.5));
    const blended = blendParents(father, mother, maxLen, similarity).slice(0, Math.ceil(count*3));
    out = classic.concat(blended);
  }

  out = out.map(title);
  out = uniqueDedup(out, father, mother).filter(n => /^[A-ZÄÖÜ][a-zäöüß\-]{1,}$/.test(n));
  out = shuffleArray(out).slice(0, Math.max(3, count));
  render(out);
}

// Live-UI labels
['maxLen','similarity'].forEach(id=>{
  document.getElementById(id).addEventListener('change', () => {
    if (id==='maxLen') document.getElementById('maxLenOut').textContent = `(${document.getElementById('maxLen').value})`;
    if (id==='similarity') document.getElementById('simOut').textContent = ['(gering)','(mittel)','(hoch)'][+document.getElementById('similarity').value];
  });
});

// Buttons (sauber referenziert)
document.getElementById('btnGen').addEventListener('click', generate);
document.getElementById('btnShuffle').addEventListener('click', generate);
document.getElementById('btnCopy').addEventListener('click', () => {
  const names = [...document.querySelectorAll('#out .name span')].map(n=>n.textContent);
  if (!names.length) return;
  navigator.clipboard.writeText(names.join(', '));
  toast('Liste kopiert');
});
document.getElementById('btnFavs').addEventListener('click', showFavorites);
document.getElementById('btnFavsCopy').addEventListener('click', () => {
  const favs = getFavs();
  if (!favs.length){ toast('Keine Favoriten vorhanden.'); return; }
  navigator.clipboard.writeText(favs.join(', '));
  toast('Favoriten kopiert');
});

}); // DOMContentLoaded
</script>
<div id="toast"></div>
</body>
</html>
