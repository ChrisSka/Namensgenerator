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