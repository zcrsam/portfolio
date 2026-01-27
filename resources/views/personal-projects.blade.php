<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Personal Projects</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#070707;
      --card:#0f0f10;
      --text:#e7e6e6;
      --muted:#9a98a0;
      --accent:#d4af37;
      --accent-2:#b789f2;
      --glass: rgba(255,255,255,0.03);
    }

    *{box-sizing:border-box}
    body{background:linear-gradient(180deg,#060606 0%, #4a4a9fff 100%);color:var(--text);font-family:Inter,Arial;margin:0;padding:40px}
    .container{max-width:1200px;margin:0 auto}

    h1{font-family:Cinzel,serif;font-size:44px;margin:6px 0 6px}
    p.lead{color:var(--muted);max-width:900px}

    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:40px;margin-top:28px}

    .card{
      background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border:1px solid var(--glass);
      padding:20px;border-radius:14px;position:relative;overflow:hidden;min-height:180px;
      transition:transform .36s cubic-bezier(.2,.9,.2,1), box-shadow .36s, filter .24s, border-color .24s;
      box-shadow: 0 8px 30px rgba(0,0,0,0.6);
      will-change: transform, box-shadow, filter;
    }

    .card::after{content:'';position:absolute;right:-40px;top:-40px;width:200px;height:200px;border-radius:50%;background:linear-gradient(135deg, rgba(212,175,55,0.06), rgba(183,137,242,0.04));transform:rotate(20deg);pointer-events:none;transition:transform .36s ease, opacity .36s ease;opacity:0.9}

    .card:hover{transform:translateY(-10px);box-shadow:0 30px 80px rgba(0,0,0,0.75), 0 0 28px rgba(212,175,55,0.06);filter:brightness(1.03);border-color: rgba(212,175,55,0.14)}
    .card:hover::after{opacity:1;transform:rotate(20deg) scale(1.06);right:-20px;top:-20px}

    .card h3{font-family:Cinzel,serif;margin:0 0 8px;font-size:1.25rem}
    .muted{color:var(--muted);margin:0 0 12px}

    details summary{cursor:pointer;list-style:none;font-weight:600;color:var(--muted);margin-bottom:8px}
    details p, details ul{color:var(--muted);margin:0 0 10px 0}

    .meta{margin-top:10px}
    .chip{display:inline-block;background:rgba(212,175,55,0.06);color:var(--accent);padding:6px 10px;border-radius:999px;margin-right:8px;font-size:0.82rem}

    .more-btn{margin-top:12px;padding:8px 12px;border-radius:10px;border:none;background:linear-gradient(90deg,var(--accent),var(--accent-2));color:#0b0b0c;font-weight:700;cursor:pointer}

    .back{display:inline-block;margin-top:6px;padding:8px 12px;border-radius:10px;border:1px solid rgba(255,255,255,0.06);color:var(--text);text-decoration:none}

    /* Modal */
    .modal{display:none;position:fixed;inset:0;background:linear-gradient(180deg, rgba(0,0,0,0.6), rgba(0,0,0,0.8));align-items:center;justify-content:center;z-index:9999;padding:30px}
    .modal.show{display:flex}
    .modal-card{background:var(--card);border-radius:12px;max-width:980px;width:100%;display:grid;grid-template-columns:1fr 420px;overflow:hidden;border:1px solid rgba(255,255,255,0.03)}
    .modal-left{min-height:300px;background-size:cover;background-position:center}
    .modal-right{padding:28px;color:var(--text)}
    .modal-right h2{font-family:Cinzel,serif;margin:0 0 8px}
    .modal-actions{margin-top:18px;display:flex;gap:12px}
    .btn-outline{padding:10px 14px;border-radius:10px;border:1px solid var(--glass);background:transparent;color:var(--text);text-decoration:none}
    .btn-primary{padding:10px 14px;border-radius:10px;border:none;background:linear-gradient(90deg,var(--accent-2),var(--accent));color:#0b0b0c;text-decoration:none}

    @media (max-width:900px){
      .modal-card{grid-template-columns:1fr}
      .modal-left{min-height:180px}
    }

    @media (max-width: 768px) {
      body { padding: 20px; }
      h1 { font-size: 32px; }
      p.lead { font-size: 0.95rem; }
      .grid { gap: 20px; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); }
      .card { padding: 16px; min-height: 160px; }
      .card h3 { font-size: 1.1rem; }
      .muted { font-size: 0.9rem; }
      .chip { font-size: 0.75rem; padding: 4px 8px; }
      .more-btn { padding: 6px 10px; font-size: 0.9rem; }
      .back { padding: 6px 10px; font-size: 0.9rem; }
      .modal-right { padding: 20px; }
      .modal-right h2 { font-size: 1.8rem; }
      .btn-outline, .btn-primary { padding: 8px 12px; font-size: 0.9rem; }
    }

    @media (max-width: 480px) {
      body { padding: 16px; }
      h1 { font-size: 28px; }
      .grid { gap: 16px; grid-template-columns: 1fr; }
      .card { padding: 14px; }
      .modal-card { max-width: 95%; }
      .modal-right { padding: 16px; }
    }
  </style>
</head>
<body>
  <div class="container">
    <a class="back" href="/">← Back</a>
    <h1>Personal Projects</h1>
    <p style="color:var(--muted);max-width:900px">A curated list of personal projects focused on practical problems, thoughtful UX, and experimentation. Click a card to reveal features and tech.</p>

    <div class="grid">
      <div class="card" tabindex="0" data-index="0">
        <h3>Personal Finance &amp; Budget Tracker</h3>
        <p class="muted">Use case: Individual users — Track income, expenses and budgets.</p>
        <details>
          <summary>Features</summary>
          <ul>
            <li>Income/expense tracking</li>
            <li>Monthly summaries</li>
            <li>Category charts</li>
            <li>Budget warnings</li>
          </ul>
        </details>
        <div class="meta">Tech: <span class="chip">Laravel</span> <span class="chip">Chart.js</span></div>
        <button class="more-btn" data-index="0">More Details</button>
      </div>

      <div class="card" tabindex="0" data-index="1">
        <h3>Task &amp; Productivity Management App</h3>
        <p class="muted">Use case: Freelancers &amp; small teams — lightweight task tracking and dashboards.</p>
        <details>
          <summary>Features</summary>
          <ul>
            <li>Task creation & deadlines</li>
            <li>Status & priority tracking</li>
            <li>Progress dashboard</li>
          </ul>
        </details>
        <div class="meta">Tech: <span class="chip">Laravel</span></div>
        <button class="more-btn" data-index="1">More Details</button>
      </div>

      <div class="card" tabindex="0" data-index="2">
        <h3>Messaging / Chat App Interface</h3>
        <p class="muted">UX focus: Smooth conversation flow, read receipts, typing indicators.</p>
        <details>
          <summary>UX Highlights</summary>
          <ul>
            <li>Message bubbles & read receipts</li>
            <li>Typing indicators & empty states</li>
            <li>Smooth auto-scroll</li>
          </ul>
        </details>
        <div class="meta">Tech: <span class="chip">Frontend UI</span></div>
        <button class="more-btn" data-index="2">More Details</button>
      </div>

      <div class="card" tabindex="0" data-index="3">
        <h3>Sari-Sari Store Smart Inventory</h3>
        <p class="muted">Why unique: Local, simple UI for non-tech users with fast-add flows.</p>
        <details>
          <summary>UI / UX</summary>
          <ul>
            <li>Big buttons, color-coded low-stock alerts</li>
            <li>Daily sales summary, offline-first concept</li>
            <li>"Add item fast" flow</li>
          </ul>
        </details>
        <div class="meta">Tech: <span class="chip">PWA</span> <span class="chip">IndexedDB</span></div>
        <button class="more-btn" data-index="3">More Details</button>
      </div>

      <div class="card" tabindex="0" data-index="4">
        <h3>Pill / Medicine Reminder App</h3>
        <p class="muted">Why unique: Health-focused, elder-friendly UI and gentle reminders.</p>
        <details>
          <summary>UX Features</summary>
          <ul>
            <li>Gentle reminder animations</li>
            <li>Color-coded pills & simple confirmation</li>
            <li>Missed dose alerts</li>
          </ul>
        </details>
        <div class="meta">Tech: <span class="chip">Mobile UI</span></div>
        <button class="more-btn" data-index="4">More Details</button>
      </div>

      <div class="card" tabindex="0" data-index="5">
        <h3>Allowance &amp; Baon Tracker (Students)</h3>
        <p class="muted">Why unique: Student-focused visuals and friendly warnings.</p>
        <details>
          <summary>UX</summary>
          <ul>
            <li>Daily allowance card</li>
            <li>Visual spending meter</li>
            <li>Friendly warnings ("Slow down 😅")</li>
          </ul>
        </details>
        <div class="meta">Tech: <span class="chip">Laravel</span> <span class="chip">Vue</span></div>
        <button class="more-btn" data-index="5">More Details</button>
      </div>

      <div class="card" tabindex="0" data-index="6">
        <h3>Pet Care Routine Manager</h3>
        <p class="muted">Why unique: Emotional UX — pet profiles, feeding & vet reminders.</p>
        <details>
          <summary>Features</summary>
          <ul>
            <li>Feeding & vet reminders</li>
            <li>Pet profile cards</li>
            <li>Timeline view</li>
          </ul>
        </details>
        <div class="meta">Tech: <span class="chip">React</span></div>
        <button class="more-btn" data-index="6">More Details</button>
      </div>

      <div class="card" tabindex="0" data-index="7">
        <h3>Grief-Friendly Reminder App</h3>
        <p class="muted">For people dealing with loss — soft UX that avoids guilt language.</p>
        <details>
          <summary>UX ideas</summary>
          <ul>
            <li>No streaks, soft colors & slow animations</li>
            <li>"It’s okay to skip today" messaging</li>
          </ul>
        </details>
        <div class="meta">Tech: <span class="chip">Careful UX</span></div>
        <button class="more-btn" data-index="7">More Details</button>
      </div>

      <div class="card" tabindex="0" data-index="8">
        <h3>Micro-Wins Tracker (For Burnout)</h3>
        <p class="muted">Tracks small achievements with celebration micro-animations.</p>
        <details>
          <summary>UX ideas</summary>
          <ul>
            <li>No numbers or charts — focus on small wins</li>
            <li>Daily reflection cards & micro-animations</li>
          </ul>
        </details>
        <div class="meta">Tech: <span class="chip">Frontend UX</span></div>
        <button class="more-btn" data-index="8">More Details</button>
      </div>
    </div>
  </div>

  <!-- Modal -->
  <div id="projectModal" class="modal" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true">
      <div class="modal-left" id="modalImage" style="background-image:url('https://images.unsplash.com/photo-1508057198894-247b23fe5ade?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder')"></div>
      <div class="modal-right">
        <button class="back" id="modalClose">Close</button>
        <h2 id="modalTitle">Title</h2>
        <p id="modalDesc" class="muted">Description</p>
        <div id="modalFeatures" style="margin-top:12px"></div>
        <div style="margin-top:12px">Tech: <span id="modalTech"></span></div>
        <div class="modal-actions">
          <a id="modalGithub" class="btn-outline" href="#" target="_blank" rel="noopener">View on GitHub</a>
          <a id="modalDemo" class="btn-primary" href="#" target="_blank" rel="noopener">Live Demo</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    const projects = [
      {
        title: 'Personal Finance & Budget Tracker',
        desc: 'Track income, expenses and budgets with monthly summaries and charts.',
        features: ['Income/expense tracking','Monthly summaries','Category charts','Budget warnings'],
        tech: ['Laravel','Chart.js'],
        github: '#', demo: '#', image: 'https://images.unsplash.com/photo-1545865286-6d4e5f1a2b4b?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder'
      },
      { title: 'Task & Productivity Management App', desc: 'Task creation, deadlines, status and dashboard for freelancers/teams.', features: ['Task creation','Deadlines','Status tracking','Progress dashboard'], tech:['Laravel'], github:'#', demo:'#', image:'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder' },
      { title: 'Messaging / Chat App Interface', desc: 'UX-focused chat interface with read receipts and typing indicators.', features:['Message bubbles','Read receipts','Typing indicators','Auto-scroll'], tech:['Frontend UI'], github:'#', demo:'#', image:'https://images.unsplash.com/photo-1520975912191-3f6f9f8f0c6b?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder' },
      { title: 'Sari-Sari Store Smart Inventory', desc: 'Inventory and sales UI for small local stores with offline-first ideas.', features:['Big buttons','Low-stock alerts','Daily sales summary','Fast add flow'], tech:['PWA','IndexedDB'], github:'#', demo:'#', image:'https://images.unsplash.com/photo-1519389950473-47ba0277781c?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder' },
      { title: 'Pill / Medicine Reminder App', desc: 'Gentle reminders for medication with elder-friendly UI.', features:['Reminder animations','Color-coded pills','Missed dose alerts'], tech:['Mobile UI'], github:'#', demo:'#', image:'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder' },
      { title: 'Allowance & Baon Tracker', desc: 'Student-focused allowance tracker with friendly warnings and visuals.', features:['Daily allowance card','Expense categories','Visual spending meter'], tech:['Laravel','Vue'], github:'#', demo:'#', image:'https://images.unsplash.com/photo-1496307042754-b4aa456c4a2d?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder' },
      { title: 'Pet Care Routine Manager', desc: 'Pet-centered reminders, profiles, and timelines with cute but clean UI.', features:['Feeding reminders','Pet profiles','Timeline view'], tech:['React'], github:'#', demo:'#', image:'https://images.unsplash.com/photo-1517423440428-a5a00ad493e8?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder' },
      { title: 'Grief-Friendly Reminder App', desc: 'Soft UX for users coping with loss without guilt or pressure.', features:['No streaks','Soft colors','Skip-friendly messages'], tech:['Careful UX'], github:'#', demo:'#', image:'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder' },
      { title: 'Micro-Wins Tracker', desc: 'Celebrate small daily wins with micro-animations and reflection cards.', features:['No numbers','Micro-animations','Daily reflection'], tech:['Frontend UX'], github:'#', demo:'#', image:'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder' }
    ];

    function openModal(i){
      const p = projects[i];
      document.getElementById('modalTitle').textContent = p.title;
      document.getElementById('modalDesc').textContent = p.desc;
      document.getElementById('modalImage').style.backgroundImage = `url('${p.image}')`;
      document.getElementById('modalGithub').href = p.github;
      document.getElementById('modalDemo').href = p.demo;
      const feat = document.getElementById('modalFeatures'); feat.innerHTML = '<small style="color:var(--muted);text-transform:uppercase;font-size:0.72rem;">Key Features</small><ul style="color:var(--muted);margin-top:8px">'+p.features.map(f=>`<li style="margin-bottom:6px">${f}</li>`).join('')+'</ul>';
      document.getElementById('modalTech').innerHTML = p.tech.map(t=>`<span class="chip" style="margin-right:6px">${t}</span>`).join('');
      document.getElementById('projectModal').classList.add('show');
      document.getElementById('projectModal').setAttribute('aria-hidden','false');
    }

    function closeModal(){
      document.getElementById('projectModal').classList.remove('show');
      document.getElementById('projectModal').setAttribute('aria-hidden','true');
    }

    document.addEventListener('click', e=>{
      if(e.target.matches('.more-btn')){
        const i = e.target.getAttribute('data-index'); openModal(i);
      }
      if(e.target.id==='modalClose') closeModal();
      if(e.target.id==='projectModal') closeModal();
    });

    // keyboard: Escape to close
    document.addEventListener('keydown', e=>{ if(e.key==='Escape') closeModal(); });
  </script>
</body>
</html>