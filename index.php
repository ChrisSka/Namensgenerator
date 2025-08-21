<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="./style.css?v=<?= filemtime('./style.css') ?>">
  <title>Namensgenerator – aus Elternnamen</title>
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

<script src="./script.js"></script>
<div id="toast"></div>
</body>
</html>