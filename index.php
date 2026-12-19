<?php
?>
<!DOCTYPE html>
<html lang="hu">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kézikonzol Gyakorló – 10 Játék</title>
  <style>
    :root {
      --bg: #121418;
      --card: #1d2129;
      --border: #313846;
      --text: #f3f4f6;
      --muted: #9ca3af;
      --accent: #f59e0b;
      --green: #10b981;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background: var(--bg);
      color: var(--text);
      padding: 16px;
      max-width: 1080px;
      margin: 0 auto;
    }
    header {
      background: linear-gradient(135deg, #1f242d, #161920);
      border: 2px solid var(--border);
      border-radius: 18px;
      padding: 18px 20px;
      margin-bottom: 16px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
    }
    h1 { font-size: 1.45rem; color: var(--accent); }
    .subtitle { font-size: 0.92rem; color: var(--muted); margin-top: 4px; }
    .toolbar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
    .btn {
      border: none;
      border-radius: 12px;
      padding: 10px 16px;
      font-size: 0.95rem;
      font-weight: 800;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: var(--accent);
      color: #181a1f;
    }
    .btn-ghost {
      background: #282d37;
      color: var(--text);
      border: 1px solid var(--border);
    }
    .btn-ghost.active {
      border-color: var(--accent);
      color: var(--accent);
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 14px;
    }
    .card {
      background: var(--card);
      border: 2px solid var(--border);
      border-radius: 18px;
      padding: 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 12px;
    }
    .card-title { font-size: 1.12rem; font-weight: 800; }
    .card-desc { font-size: 0.9rem; color: #cbd5e1; line-height: 1.45; }
    .card-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 8px;
      border-top: 1px solid var(--border);
      padding-top: 10px;
    }
    .tag {
      font-size: 0.78rem;
      color: var(--green);
      font-weight: 700;
    }
    .links { display: flex; gap: 8px; }
    .btn-sm { padding: 8px 13px; font-size: 0.88rem; border-radius: 10px; }

    /* Beépített gyakorló nézet (opcionális) */
    .viewer-wrap {
      display: none;
      background: var(--card);
      border: 2px solid var(--accent);
      border-radius: 18px;
      overflow: hidden;
      margin-bottom: 16px;
    }
    .viewer-wrap.open { display: block; }
    .viewer-bar {
      background: #161920;
      padding: 10px 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      border-bottom: 1px solid var(--border);
    }
    iframe {
      width: 100%;
      height: 76vh;
      min-height: 540px;
      border: 0;
      display: block;
      background: #121418;
    }
  </style>
</head>
<body>
  <header>
    <div>
      <h1>🕹️ Kézikonzol Gyakorló</h1>
      <div class="subtitle">Szabad gyakorlás pontozás és korlát nélkül – válassz egy játékot.</div>
    </div>
    <div class="toolbar">
      <button class="btn btn-ghost active" id="mode-link" type="button" onclick="setMode('link')">Külön lapon nyit</button>
      <button class="btn btn-ghost" id="mode-embed" type="button" onclick="setMode('embed')">Oldalon belül nyit</button>
    </div>
  </header>

  <section class="viewer-wrap" id="viewer-wrap">
    <div class="viewer-bar">
      <strong id="viewer-title">Játék</strong>
      <div style="display:flex; gap:8px;">
        <a class="btn btn-sm btn-ghost" id="viewer-external" href="#" target="_blank" rel="noopener">Új lapon ↗</a>
        <button class="btn btn-sm" type="button" onclick="closeViewer()">Bezár ✕</button>
      </div>
    </div>
    <iframe id="game-frame" title="Játék"></iframe>
  </section>

  <main class="grid" id="games-grid"></main>

  <script>
    const JATEKOK = [
      { ikon: "🔐", nev: "1. Retro Számzár (Kódtörő)", fajl: "jatekok/szamzar.html", leiras: "Törd fel a titkos számkombinációt a legkevesebb próbálkozással." },
      { ikon: "🃏", nev: "2. Szín-párosító Memória", fajl: "jatekok/memoria.html", leiras: "Keresd meg az összes azonos színpárt." },
      { ikon: "⚡", nev: "3. Villámreakció (LED-vadász)", fajl: "jatekok/villamreakcio.html", leiras: "Nyomd meg a felvillanó gombokat minél gyorsabban." },
      { ikon: "🎵", nev: "4. Simon Says", fajl: "jatekok/simon.html", leiras: "Figyeld a színek és hangok sorrendjét, majd ismételd meg." },
      { ikon: "💡", nev: "5. Lámpakapcsoló (Lights Out)", fajl: "jatekok/lampakapcsolo.html", leiras: "Kapcsold le az összes világító lámpát a táblán." },
      { ikon: "🎯", nev: "6. Színkód Feltörő", fajl: "jatekok/szinkod.html", leiras: "Találd ki a 4 különböző színből álló rejtett kódot." },
      { ikon: "🧩", nev: "7. Színes Tologatós", fajl: "jatekok/tologatojatek.html", leiras: "Rendezd sorba a lapkákat a legkevesebb lépésből." },
      { ikon: "🔢", nev: "8. Retro 2048", fajl: "jatekok/2048.html", leiras: "Csúsztasd és egyesítsd a számokat gyakorlásképp." },
      { ikon: "🎨", nev: "9. Mintamátrix", fajl: "jatekok/mintakoveto.html", leiras: "Másold le a megjelenített mintát." },
      { ikon: "🔷", nev: "10. Színkirakó", fajl: "jatekok/szinkirako.html", leiras: "Forgasd és illeszd össze a színeket." }
    ];

    let openMode = "link";

    function setMode(mode) {
      openMode = mode;
      document.getElementById("mode-link").classList.toggle("active", mode === "link");
      document.getElementById("mode-embed").classList.toggle("active", mode === "embed");
      if (mode === "link") closeViewer();
    }

    function openInViewer(nev, fajl) {
      document.getElementById("viewer-title").textContent = nev;
      document.getElementById("viewer-external").href = fajl;
      document.getElementById("game-frame").src = fajl;
      document.getElementById("viewer-wrap").classList.add("open");
      window.scrollTo({ top: 0, behavior: "smooth" });
    }

    function closeViewer() {
      document.getElementById("viewer-wrap").classList.remove("open");
      document.getElementById("game-frame").src = "about:blank";
    }

    const grid = document.getElementById("games-grid");
    JATEKOK.forEach(j => {
      const card = document.createElement("article");
      card.className = "card";
      card.innerHTML = `
        <div>
          <div class="card-title">${j.ikon} ${j.nev}</div>
          <p class="card-desc" style="margin-top:8px;">${j.leiras}</p>
        </div>
        <div class="card-footer">
          <span class="tag">Gyakorló mód</span>
          <div class="links">
            <a class="btn btn-sm" href="${j.fajl}">Indítás ▶</a>
          </div>
        </div>
      `;
      const linkEl = card.querySelector("a");
      linkEl.addEventListener("click", (e) => {
        if (openMode === "embed") {
          e.preventDefault();
          openInViewer(j.nev, j.fajl);
        }
      });
      grid.appendChild(card);
    });
  </script>
</body>
</html>
