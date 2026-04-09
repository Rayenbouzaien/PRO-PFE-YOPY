/* ═══════════════════════════════════════════════════════════
   APP.JS — Sentiment Hub v2 | Responsive SPA Logic
═══════════════════════════════════════════════════════════ */

const Charts = {};
function destroyChart(key) {
  if (Charts[key]) { try { Charts[key].destroy(); } catch(e){} Charts[key] = null; }
}

/* ─── TOAST ─── */
function showToast(msg, type = 'success') {
  const icons  = { success:'✅', error:'❌', info:'ℹ️', warning:'⚠️' };
  const colors = { success:'var(--mint)', error:'var(--coral)', info:'var(--cyan)', warning:'var(--gold)' };
  const t = document.createElement('div');
  t.className = 'toast';
  t.style.borderColor = colors[type];
  t.innerHTML = `<span class="toast-icon">${icons[type]}</span><span>${msg}</span>`;
  document.body.appendChild(t);
  setTimeout(() => { t.classList.add('hide'); setTimeout(() => t.remove(), 350); }, 3200);
}

/* ─── CONFIRM ─── */
function showConfirm(title, desc, onConfirm) {
  const overlay = document.getElementById('confirmOverlay');
  document.getElementById('confirmTitle').textContent = title;
  document.getElementById('confirmDesc').textContent = desc;
  overlay.classList.add('active');
  const close = () => overlay.classList.remove('active');
  document.getElementById('confirmOk').onclick  = () => { close(); onConfirm(); };
  document.getElementById('confirmCancel').onclick = close;
  overlay.onclick = e => { if (e.target === overlay) close(); };
}

/* ─── NAVIGATION ─── */
const PAGE_MAP = {
  dashboard:'dashboardPage', moodmap:'moodmapPage', insights:'insightsPage',
  'manage-children':'manageChildrenPage', 'add-child':'addChildPage',
  news:'newsPage', reports:'reportsPage', notifications:'notificationsPage',
  profile:'profilePage', settings:'settingsPage'
};
const PAGE_TITLES = {
  dashboard:'Dashboard', moodmap:'Mood Map', insights:'Deep Insights',
  'manage-children':'Manage Children', 'add-child':'Add Child Profile',
  news:'News & Insights', reports:'PDF Reports', notifications:'Notifications',
  profile:'Profile', settings:'Settings'
};

let currentPage = 'dashboard';
let insightsInited = false;

function showPage(id) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  const elId = PAGE_MAP[id] || (id + 'Page');
  const el = document.getElementById(elId);
  if (el) el.classList.add('active');
  document.querySelectorAll('.nav-item[data-page]').forEach(l => {
    l.classList.toggle('active', l.dataset.page === id);
  });
  document.getElementById('pageTitle').textContent = PAGE_TITLES[id] || 'Dashboard';
  window.scrollTo(0, 0);
  currentPage = id;
  if (window.innerWidth < 768) closeSidebar();
  switch(id) {
    case 'dashboard':       initDashboard();      break;
    case 'moodmap':         initMoodMap();        break;
    case 'insights':        initInsights();       break;
    case 'manage-children': renderChildren();     break;
    case 'add-child':       resetAddChildForm();  break;
    case 'news':            renderNews('All');    break;
    case 'reports':         renderReports();      break;
    case 'notifications':   renderNotifications();break;
    case 'profile':         renderProfile();      break;
    case 'settings':        renderSettings();     break;
  }
}

/* ─── SIDEBAR ─── */
const sidebar = document.getElementById('sidebar');
const backdrop = document.getElementById('sidebarBackdrop');

function toggleSidebar() {
  if (window.innerWidth < 768) {
    // Mobile: offcanvas open/close
    sidebar.classList.toggle('mobile-open');
    backdrop.classList.toggle('active');
    document.body.style.overflow = sidebar.classList.contains('mobile-open') ? 'hidden' : '';
  } else {
    // Desktop: collapse/expand
    sidebar.classList.toggle('expanded');
  }
}

function closeSidebar() {
  sidebar.classList.remove('mobile-open');
  backdrop.classList.remove('active');
  document.body.style.overflow = '';
}

document.getElementById('sidebarToggle').addEventListener('click', toggleSidebar);
document.getElementById('sidebarLogo').addEventListener('click', () => {
  if (window.innerWidth >= 768) sidebar.classList.toggle('expanded');
});

// Close on backdrop click
backdrop?.addEventListener('click', closeSidebar);

// Wire nav items
document.querySelectorAll('.nav-item[data-page]').forEach(el => {
  el.addEventListener('click', e => { e.preventDefault(); showPage(el.dataset.page); });
});

// Handle resize
window.addEventListener('resize', () => {
  if (window.innerWidth >= 768) {
    sidebar.classList.remove('mobile-open');
    backdrop.classList.remove('active');
    document.body.style.overflow = '';
  }
});

/* ─── THEME ─── */
function applyTheme(isDark) {
  document.documentElement.setAttribute('data-theme', isDark ? 'dark' : 'light');
  document.getElementById('themeIcon').textContent = isDark ? 'light_mode' : 'dark_mode';
  localStorage.setItem('sh_theme', isDark ? 'dark' : 'light');
  document.getElementById('darkModeBtn')?.classList.toggle('active', isDark);
  document.getElementById('lightModeBtn')?.classList.toggle('active', !isDark);
}
const savedTheme = DB.getSettings().theme || 'dark';
applyTheme(savedTheme === 'dark');

document.getElementById('themeToggleBtn').addEventListener('click', () => {
  const isDark = document.documentElement.getAttribute('data-theme') !== 'dark';
  applyTheme(isDark);
  DB.updateSetting('theme', isDark ? 'dark' : 'light');
});

/* ─── TOPBAR BUTTONS ─── */
document.getElementById('notifTopBtn').addEventListener('click', () => showPage('notifications'));
document.getElementById('profileTopBtn').addEventListener('click', () => showPage('profile'));

function updateNotifBadge() {
  const count = DB.getUnreadCount();
  const badge = document.getElementById('navNotifBadge');
  const dot   = document.getElementById('notifDot');
  if (badge) badge.textContent = count > 0 ? count : '';
  if (dot)   dot.style.display = count > 0 ? 'block' : 'none';
}

/* ════════════════════════════════════════════════
   DASHBOARD
════════════════════════════════════════════════ */
const pulseData = {
  day:   { labels:['08:00','10:00','12:00','14:00','16:00','18:00','20:00'], data:[45,72,60,88,75,92,55], range:'today' },
  week:  { labels:['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],               data:[70,65,80,75,88,92,78], range:'this week' },
  month: { labels:['W1','W2','W3','W4','W5','W6','W7','W8'],                data:[60,65,72,68,80,84,88,86], range:'last 8 weeks' }
};
let activePeriod = 'day';

function initDashboard() {
  document.getElementById('statChildren').textContent = DB.getChildren().length;
  updateNotifBadge();
  const sc = document.querySelector('.score-progress');
  if (sc) {
    const circ = 2 * Math.PI * 86;
    sc.setAttribute('stroke-dasharray', circ);
    sc.setAttribute('stroke-dashoffset', circ - (0.84 * circ));
  }
  renderPulseChart(activePeriod);
  renderDashNews();
  document.getElementById('viewLibraryBtn')?.addEventListener('click', openLibraryModal);
}

function renderPulseChart(period) {
  activePeriod = period;
  const d = pulseData[period];
  document.getElementById('timeRangeLabel').textContent = d.range;
  const row = document.getElementById('timeLabelRow');
  if (row) row.innerHTML = d.labels.slice(0,5).map(l => `<span>${l}</span>`).join('');
  destroyChart('pulse');
  const ctx = document.getElementById('pulseChart')?.getContext('2d');
  if (!ctx) return;
  Charts.pulse = new Chart(ctx, {
    type: 'line',
    data: {
      labels: d.labels,
      datasets: [{ data: d.data, fill: true, tension: 0.45,
        borderColor: '#69DAFF', borderWidth: 3,
        backgroundColor: ctx2 => {
          const g = ctx2.chart.ctx.createLinearGradient(0,0,0,200);
          g.addColorStop(0,'rgba(105,218,255,0.28)'); g.addColorStop(1,'rgba(105,218,255,0)'); return g;
        },
        pointBackgroundColor: '#69DAFF', pointRadius: 4, pointHoverRadius: 7
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend:{display:false}, tooltip:{backgroundColor:'rgba(19,16,30,0.95)',borderColor:'rgba(105,218,255,0.3)',borderWidth:1,titleColor:'#69DAFF',bodyColor:'#F0EEF8',callbacks:{label:c=>` Wellness: ${c.raw}%`}} },
      scales: {
        x: { grid:{color:'rgba(255,255,255,0.04)'}, ticks:{color:'rgba(240,238,248,0.4)',font:{size:11}} },
        y: { grid:{color:'rgba(255,255,255,0.04)'}, ticks:{color:'rgba(240,238,248,0.4)',font:{size:11}}, min:0, max:100 }
      }
    }
  });
  ['Day','Week','Month'].forEach(p => {
    const btn = document.getElementById('btn'+p);
    if (btn) btn.classList.toggle('active', p.toLowerCase() === period);
  });
}

function renderDashNews() {
  const container = document.getElementById('dashNewsRow');
  if (!container) return;
  const catColors = { Psychology:'chip-cyan', Health:'chip-violet', Education:'chip-gold', Research:'chip-mint' };
  container.innerHTML = CONTENT.news.slice(0,4).map(n => `
    <div class="news-card" onclick="showPage('news')">
      <img class="news-card-img" src="${n.img}" alt="${n.title}" width="280" height="160" loading="lazy"/>
      <div class="news-card-body">
        <span class="chip ${catColors[n.cat]||'chip-cyan'}">${n.cat}</span>
        <div class="news-card-title">${n.title}</div>
        <div class="news-card-desc">${n.desc.substring(0,80)}…</div>
      </div>
    </div>`).join('');
}

document.getElementById('btnDay')?.addEventListener('click',   () => renderPulseChart('day'));
document.getElementById('btnWeek')?.addEventListener('click',  () => renderPulseChart('week'));
document.getElementById('btnMonth')?.addEventListener('click', () => renderPulseChart('month'));

function openLibraryModal() {
  const body = document.getElementById('libraryModalBody');
  const catColors = { Psychology:'chip-cyan', Health:'chip-violet', Education:'chip-gold', Research:'chip-mint' };
  body.innerHTML = CONTENT.news.map(n => `
    <div style="display:flex;gap:14px;padding:14px;border-radius:13px;cursor:pointer;transition:all .2s;border:1px solid transparent;"
      onmouseover="this.style.background='var(--glass)';this.style.borderColor='var(--border)'"
      onmouseout="this.style.background='';this.style.borderColor='transparent'">
      <img src="${n.img}" alt="${n.title}" width="90" height="60" style="width:80px;min-width:80px;height:60px;border-radius:9px;object-fit:cover;" loading="lazy"/>
      <div>
        <span class="chip ${catColors[n.cat]||'chip-cyan'}" style="margin-bottom:6px">${n.cat}</span>
        <h4 style="font-size:13px;font-weight:700;margin-bottom:3px;margin-top:6px">${n.title}</h4>
        <p style="font-size:12px;color:var(--muted)">${n.desc}</p>
        <div style="font-size:10px;color:var(--cyan);margin-top:5px">📅 ${n.date} · ${n.readTime} read</div>
      </div>
    </div>`).join('');
  document.getElementById('libraryModal').classList.add('active');
}
document.getElementById('libraryModal')?.addEventListener('click', e => { if(e.target.id==='libraryModal') e.target.classList.remove('active'); });
document.getElementById('closeLibraryModal')?.addEventListener('click', () => document.getElementById('libraryModal').classList.remove('active'));

/* ════════════════════════════════════════════════
   MOOD MAP
════════════════════════════════════════════════ */
let selectedDayIdx = 0;

function initMoodMap() {
  renderWeekGrid();
  renderDayDetail(selectedDayIdx);
  renderWeeklyChart();
}

function renderWeekGrid() {
  const grid = document.getElementById('weekMapGrid');
  if (!grid) return;
  grid.innerHTML = CONTENT.weekDays.map((d, i) => `
    <div class="day-tile ${i===selectedDayIdx?'sel':''}" style="--day-color:${d.color}" onclick="selectDay(${i})" role="listitem">
      <div class="day-lbl">${d.day}</div>
      <div class="day-emoji">${d.emoji}</div>
      <div class="day-name" style="color:${d.color}">${d.name}</div>
      <div class="day-score gradient-text">${d.score}</div>
      <div class="day-bar mt-1"><div class="prog-track"><div class="prog-fill" style="width:${d.score}%;background:${d.color}"></div></div></div>
    </div>`).join('');
}

window.selectDay = function(i) {
  selectedDayIdx = i;
  renderWeekGrid();
  renderDayDetail(i);
};

function renderDayDetail(i) {
  const d = CONTENT.weekDays[i];
  const el = document.getElementById('dayDetailPanel');
  if (!el) return;
  const emoColors = { Joy:'#FFD166', Calm:'#69DAFF', Curiosity:'#A68CFF', Frustration:'#FF6B6B', Anxiety:'#FF9F43' };
  el.innerHTML = `
    <div class="detail-top">
      <div>
        <div class="label">Selected Day</div>
        <h3 style="font-family:var(--fh);font-size:20px;font-weight:800;margin-top:4px">${d.day} — <span style="color:${d.color}">${d.name}</span></h3>
        <p style="font-size:13px;color:var(--muted);margin-top:5px;max-width:500px">${d.summary}</p>
      </div>
      <div class="detail-day-emoji">${d.emoji}</div>
    </div>
    <div class="emo-bars">
      ${Object.entries(d.emotions).map(([name,val]) => `
        <div class="emo-bar-row">
          <div class="emo-bar-lbl">${name}</div>
          <div class="emo-bar-track"><div class="emo-bar-fill" style="width:${val}%;background:${emoColors[name]||'var(--cyan)'}"></div></div>
          <div class="emo-bar-pct" style="color:${emoColors[name]||'var(--cyan)'}">${val}%</div>
        </div>`).join('')}
    </div>`;
}

function renderWeeklyChart() {
  destroyChart('weekly');
  const ctx = document.getElementById('weeklyChart')?.getContext('2d');
  if (!ctx) return;
  Charts.weekly = new Chart(ctx, {
    type: 'line',
    data: {
      labels: CONTENT.weekDays.map(d => d.day),
      datasets: [
        { label:'Joy',         data:CONTENT.weekDays.map(d=>d.emotions.Joy),         borderColor:'#FFD166',fill:true,backgroundColor:'rgba(255,209,102,0.08)',tension:0.4,borderWidth:2,pointRadius:4 },
        { label:'Calm',        data:CONTENT.weekDays.map(d=>d.emotions.Calm),        borderColor:'#69DAFF',fill:true,backgroundColor:'rgba(105,218,255,0.05)',tension:0.4,borderWidth:2,pointRadius:4 },
        { label:'Frustration', data:CONTENT.weekDays.map(d=>d.emotions.Frustration), borderColor:'#FF6B6B',fill:false,tension:0.4,borderWidth:2,borderDash:[4,4],pointRadius:3 }
      ]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{labels:{color:'rgba(240,238,248,0.6)',font:{size:11},boxWidth:12}}, tooltip:{backgroundColor:'rgba(19,16,30,0.95)'} },
      scales:{
        x:{grid:{color:'rgba(255,255,255,0.04)'},ticks:{color:'rgba(240,238,248,0.4)',font:{size:11}}},
        y:{grid:{color:'rgba(255,255,255,0.04)'},ticks:{color:'rgba(240,238,248,0.4)',font:{size:11}},min:0,max:100}
      }
    }
  });
}

/* ════════════════════════════════════════════════
   DEEP INSIGHTS
════════════════════════════════════════════════ */
function initInsights() {
  if (!insightsInited) { animateCounters(); insightsInited = true; }
  renderGrowthChart();
}

function animateCounters() {
  document.querySelectorAll('.trend-val[data-target]').forEach(el => {
    const target = parseInt(el.dataset.target);
    let cur = 0;
    const step = Math.ceil(target / 38);
    const timer = setInterval(() => {
      cur = Math.min(cur + step, target);
      el.textContent = cur;
      if (cur >= target) clearInterval(timer);
    }, 28);
  });
}

function renderGrowthChart() {
  destroyChart('growth');
  const ctx = document.getElementById('growthChart')?.getContext('2d');
  if (!ctx) return;
  Charts.growth = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['WK 31','WK 32','WK 33','WK 34','WK 35'],
      datasets: [
        { label:'Emotional Maturity', data:[60,68,72,78,84], borderColor:'#69DAFF', backgroundColor:'rgba(105,218,255,0.1)', tension:0.4, fill:true, borderWidth:2 },
        { label:'Social Interaction',  data:[55,58,65,70,76], borderColor:'#A68CFF', backgroundColor:'rgba(166,140,255,0.05)', tension:0.4, borderWidth:2 }
      ]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{labels:{color:'rgba(240,238,248,0.6)',font:{size:11},boxWidth:12}}, tooltip:{backgroundColor:'rgba(19,16,30,0.95)'} },
      scales:{
        x:{grid:{color:'rgba(255,255,255,0.04)'},ticks:{color:'rgba(240,238,248,0.4)',font:{size:11}}},
        y:{grid:{color:'rgba(255,255,255,0.04)'},ticks:{color:'rgba(240,238,248,0.4)',font:{size:11}}}
      }
    }
  });
}

/* ════════════════════════════════════════════════
   MANAGE CHILDREN
════════════════════════════════════════════════ */
function ageFromBirthdate(bd) {
  if (!bd) return '?';
  return Math.floor((Date.now() - new Date(bd).getTime()) / (1000*60*60*24*365.25));
}

function renderChildren() {
  const children = DB.getChildren();
  const grid = document.getElementById('childrenGrid');
  if (!grid) return;
  const statusMap = {
    active:    { label:'Active Now',   cls:'chip-cyan' },
    offline:   { label:'Offline',      cls:'' },
    attention: { label:'⚠ Attention', cls:'chip-coral' }
  };
  const moodColors = { Energetic:'var(--gold)', Calm:'var(--violet)', Withdrawn:'var(--muted)' };
  grid.innerHTML = children.map(c => {
    const s = statusMap[c.status] || statusMap.offline;
    const age = ageFromBirthdate(c.birthdate);
    return `
    <div class="child-card" data-id="${c.id}">
      <span class="chip ${s.cls} child-status-badge">${s.label}</span>
      <div class="child-avatar-wrap">
        <div class="child-avatar">${c.avatar||'🧒'}</div>
        <div class="child-avatar-ring" style="border-color:${c.color}"></div>
      </div>
      <div class="child-name">${c.name}</div>
      <div class="child-age">${age} Years Old</div>
      <div class="child-stats">
        <div class="child-stat"><span>Screen Time</span><span style="color:${c.color};font-weight:700">${c.screenTime}</span></div>
        <div class="child-stat"><span>Mood</span><span style="color:${moodColors[c.mood]||'var(--text)'}">${c.moodEmoji||''} ${c.mood}</span></div>
        <div class="child-stat"><span>Wellness</span><span style="font-weight:700;color:${c.wellnessScore>70?'var(--mint)':'var(--coral)'}">${c.wellnessScore}%</span></div>
      </div>
      <div class="child-actions">
        <button class="btn btn-ghost btn-sm" style="flex:1" onclick="openEditModal('${c.id}')">
          <span class="material-symbols-outlined" style="font-size:15px">edit</span> Edit
        </button>
        <button class="btn btn-danger btn-sm" onclick="deleteChild('${c.id}','${c.name}')">
          <span class="material-symbols-outlined" style="font-size:15px">delete</span>
        </button>
      </div>
    </div>`;
  }).join('') + `
    <div class="add-child-tile" onclick="showPage('add-child')">
      <div class="add-child-icon"><span class="material-symbols-outlined">add</span></div>
      <h3 style="font-family:var(--fh);font-size:15px;font-weight:700">Add Child Profile</h3>
      <p style="font-size:12px;color:var(--muted)">Manage another household member</p>
    </div>`;
  renderActivityLog();
  document.getElementById('statChildren').textContent = children.length;
}

function renderActivityLog() {
  const log = document.getElementById('activityLog');
  if (!log) return;
  const items = [
    { color:'var(--cyan)',   text:'Sophia requested 30m extra for <strong>Educational Apps</strong>', time:'2m ago' },
    { color:'var(--violet)', text:'Leo completed his <strong>Mindfulness Session</strong>', time:'1h ago' },
    { color:'var(--gold)',   text:'Ava reached daily limit for <strong>Social Media</strong>', time:'3h ago' },
    { color:'var(--mint)',   text:'Weekly report for all children <strong>generated</strong>', time:'Yesterday' }
  ];
  log.innerHTML = items.map(i => `
    <div class="activity-item">
      <div class="activity-dot" style="background:${i.color}"></div>
      <div class="activity-text">${i.text}</div>
      <div class="activity-time">${i.time}</div>
    </div>`).join('');
}

window.deleteChild = function(id, name) {
  showConfirm(`Remove ${name}?`, `This will permanently delete ${name}'s profile and all associated data.`, () => {
    DB.removeChild(id);
    renderChildren();
    showToast(`${name}'s profile removed`, 'info');
  });
};

window.openEditModal = function(id) {
  const child = DB.getChildren().find(c => c.id === id);
  if (!child) return;
  document.getElementById('editChildId').value = id;
  document.getElementById('editChildName').value = child.name;
  document.getElementById('editChildBirthdate').value = child.birthdate || '';
  document.getElementById('editChildMood').value = child.mood || 'Calm';
  document.getElementById('editChildModal').classList.add('active');
};
document.getElementById('editChildModal')?.addEventListener('click', e => { if(e.target.id==='editChildModal') e.target.classList.remove('active'); });
document.getElementById('closeEditModal')?.addEventListener('click', () => document.getElementById('editChildModal').classList.remove('active'));
document.getElementById('saveEditChild')?.addEventListener('click', () => {
  const id   = document.getElementById('editChildId').value;
  const name = document.getElementById('editChildName').value.trim();
  if (!name) { showToast('Name cannot be empty', 'error'); return; }
  const mood = document.getElementById('editChildMood').value;
  const moodEmojis = { Energetic:'⚡', Calm:'😌', Withdrawn:'😶', Happy:'😊', Focused:'🎯' };
  DB.updateChild(id, { name, birthdate: document.getElementById('editChildBirthdate').value, mood, moodEmoji: moodEmojis[mood]||'😊' });
  document.getElementById('editChildModal').classList.remove('active');
  renderChildren();
  showToast(`${name}'s profile updated`, 'success');
});

/* ════════════════════════════════════════════════
   ADD CHILD
════════════════════════════════════════════════ */
let selectedAvatar  = '🧒';
let selectedGender  = 'girl';
let selectedInterests = new Set(['sports']);

function resetAddChildForm() {
  selectedAvatar = '🧒';
  selectedGender = 'girl';
  selectedInterests = new Set(['sports']);
  const nameEl = document.getElementById('childName');
  const dateEl = document.getElementById('childBirthdate');
  if (nameEl) nameEl.value = '';
  if (dateEl) dateEl.value = '';
  document.getElementById('avatarPreview').textContent = '🧒';
  document.querySelectorAll('.avatar-opt').forEach(o => o.classList.toggle('sel', o.dataset.emoji === '🧒'));
  document.querySelectorAll('.gender-btn').forEach(b => b.classList.toggle('sel', b.dataset.gender === 'girl'));
  document.querySelectorAll('.interest-btn').forEach(b => b.classList.toggle('sel', selectedInterests.has(b.dataset.interest)));
  clearErrors();
}

function clearErrors() {
  document.querySelectorAll('.form-input.error').forEach(i => i.classList.remove('error'));
  document.querySelectorAll('.form-error.show').forEach(e => e.classList.remove('show'));
}

document.querySelectorAll('.avatar-opt').forEach(o => {
  o.addEventListener('click', () => {
    selectedAvatar = o.dataset.emoji;
    document.getElementById('avatarPreview').textContent = selectedAvatar;
    document.querySelectorAll('.avatar-opt').forEach(a => a.classList.remove('sel'));
    o.classList.add('sel');
  });
});
document.querySelectorAll('.gender-btn').forEach(b => {
  b.addEventListener('click', () => {
    selectedGender = b.dataset.gender;
    document.querySelectorAll('.gender-btn').forEach(x => x.classList.remove('sel'));
    b.classList.add('sel');
  });
});
document.querySelectorAll('.interest-btn').forEach(b => {
  b.addEventListener('click', () => {
    if (selectedInterests.has(b.dataset.interest)) selectedInterests.delete(b.dataset.interest);
    else selectedInterests.add(b.dataset.interest);
    b.classList.toggle('sel', selectedInterests.has(b.dataset.interest));
  });
});

document.getElementById('addChildSubmit')?.addEventListener('click', () => {
  clearErrors();
  const nameEl = document.getElementById('childName');
  const dateEl = document.getElementById('childBirthdate');
  let valid = true;
  if (!nameEl.value.trim()) { nameEl.classList.add('error'); document.getElementById('nameError').classList.add('show'); valid = false; }
  if (!dateEl.value) { dateEl.classList.add('error'); document.getElementById('dateError').classList.add('show'); valid = false; }
  if (!valid) return;
  const child = DB.addChild({
    name: nameEl.value.trim(), birthdate: dateEl.value, gender: selectedGender,
    avatar: selectedAvatar, interests: Array.from(selectedInterests),
    sharing: document.getElementById('sharingToggle').checked,
    alerts: document.getElementById('alertsToggle').checked,
    mood: 'Calm', moodEmoji: '😌'
  });
  showToast(`${child.name}'s profile created! 🎉`, 'success');
  showPage('manage-children');
});

/* ════════════════════════════════════════════════
   NEWS
════════════════════════════════════════════════ */
let activeNewsFilter = 'All';

function renderNews(filter) {
  activeNewsFilter = filter;
  const catColors = { Psychology:'chip-cyan', Health:'chip-violet', Education:'chip-gold', Research:'chip-mint' };
  const filtered = filter === 'All' ? CONTENT.news : CONTENT.news.filter(n => n.cat === filter);
  document.querySelectorAll('.filter-pill').forEach(p => p.classList.toggle('active', p.dataset.cat === filter));
  const grid = document.getElementById('newsGrid');
  if (!grid) return;
  if (!filtered.length) { grid.innerHTML = '<p style="color:var(--muted);grid-column:1/-1;text-align:center;padding:30px">No articles in this category yet.</p>'; return; }
  grid.innerHTML = filtered.map(n => `
    <div class="news-card" onclick="openArticleModal(${n.id})">
      <img class="news-card-img" src="${n.img}" alt="${n.title}" width="260" height="160" loading="lazy"/>
      <div class="news-card-body">
        <span class="chip ${catColors[n.cat]||'chip-cyan'}">${n.cat}</span>
        <div class="news-card-title">${n.title}</div>
        <div class="news-card-desc">${n.desc.substring(0,90)}…</div>
        <div class="news-card-meta"><span>${n.date}</span><span style="color:var(--cyan)">${n.readTime} read</span></div>
      </div>
    </div>`).join('');
}

window.openArticleModal = function(id) {
  const n = CONTENT.news.find(x => x.id === id);
  if (!n) return;
  const catColors = { Psychology:'chip-cyan', Health:'chip-violet', Education:'chip-gold', Research:'chip-mint' };
  document.getElementById('articleModal').classList.add('active');
  document.getElementById('articleModalBody').innerHTML = `
    <img src="${n.img}" alt="${n.title}" style="width:100%;height:200px;object-fit:cover;border-radius:14px;margin-bottom:16px;" loading="lazy"/>
    <span class="chip ${catColors[n.cat]||'chip-cyan'}" style="margin-bottom:12px">${n.cat}</span>
    <h2 style="font-family:var(--fh);font-size:20px;font-weight:800;margin:10px 0 8px;line-height:1.35">${n.title}</h2>
    <div style="font-size:12px;color:var(--muted);margin-bottom:16px">📅 ${n.date} · ⏱ ${n.readTime} read</div>
    <p style="font-size:14px;color:var(--muted);line-height:1.75">${n.desc}</p>
    <p style="font-size:14px;color:var(--muted);line-height:1.75;margin-top:12px">Research in child developmental psychology continues to uncover how early experiences shape emotional regulation. Parents who engage actively with their children's emotional signals tend to see significantly better outcomes in social development and academic performance.</p>`;
};
document.getElementById('articleModal')?.addEventListener('click', e => { if(e.target.id==='articleModal') e.target.classList.remove('active'); });
document.getElementById('closeArticleModal')?.addEventListener('click', () => document.getElementById('articleModal').classList.remove('active'));

// Update filter pills to clear search when clicked
document.querySelectorAll('.filter-pill').forEach(p => {
  p.addEventListener('click', () => {
    // Clear search when filter is clicked
    const searchInput = document.getElementById('searchInput');
    if (searchInput) searchInput.value = '';
    
    // Render filtered news
    renderNews(p.dataset.cat);
    
    // If search integration exists, clear it
    if (window.searchIntegration) {
      window.searchIntegration.clearResults();
    }
  });
});

// Search integration - Auto-navigate to news page when typing
document.getElementById('searchInput')?.addEventListener('focus', function() {
  if (currentPage !== 'news') showPage('news');
});

/* ════════════════════════════════════════════════
   REPORTS
════════════════════════════════════════════════ */
function renderReports() {
  const reports = DB.getReports();
  const list = document.getElementById('reportList');
  if (!list) return;
  list.innerHTML = reports.map(r => `
    <div class="report-item">
      <div class="report-file-icon"><span class="material-symbols-outlined">description</span></div>
      <div class="report-info">
        <div class="report-name">${r.name}</div>
        <div class="report-meta">Generated ${r.date} · ${r.size}</div>
      </div>
      <div class="report-actions">
        <button class="btn btn-ghost btn-sm" onclick="previewReport('${r.id}')">Preview</button>
        <button class="btn btn-primary btn-sm" onclick="downloadReport('${r.id}','${r.name}')">
          <span class="material-symbols-outlined" style="font-size:15px">download</span>
        </button>
      </div>
    </div>`).join('');
}

window.previewReport  = id => showToast(`Previewing: ${DB.getReports().find(x=>x.id===id)?.name}`, 'info');
window.downloadReport = function(id, name) {
  const content = `SENTIMENT HUB — REPORT\n${'─'.repeat(40)}\n${name}\nGenerated: ${new Date().toLocaleDateString()}\n\nBalance Score: 84/100\nJoy Index: 92%\nStress Level: 18%\nWeekly Change: +12%`;
  const blob = new Blob([content], { type:'text/plain' });
  const url  = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url; a.download = name.replace(/[^a-z0-9]/gi,'_') + '.txt';
  document.body.appendChild(a); a.click();
  document.body.removeChild(a); URL.revokeObjectURL(url);
  showToast('Report downloaded!', 'success');
};

document.getElementById('generateReportBtn')?.addEventListener('click', () => {
  const prog = document.getElementById('genProgress');
  const fill = document.getElementById('genBarFill');
  const status = document.getElementById('genStatus');
  const btn  = document.getElementById('generateReportBtn');
  prog.classList.add('active');
  btn.disabled = true;
  const steps = ['Analyzing emotional data…','Building visualizations…','Compiling insights…','Finalizing PDF…'];
  let pct = 0, step = 0;
  fill.style.width = '0%';
  const timer = setInterval(() => {
    pct = Math.min(pct + 2.5, 100);
    fill.style.width = pct + '%';
    if (step < steps.length && pct > step*25) { if(status) status.textContent = steps[step]; step++; }
    if (pct >= 100) {
      clearInterval(timer);
      setTimeout(() => {
        prog.classList.remove('active');
        btn.disabled = false;
        const children = DB.getChildren();
        const childName = children.length ? children[0].name : 'All Children';
        DB.addReport({ name:`Weekly Sentiment — ${childName} (${new Date().toLocaleDateString('en-US',{month:'short',day:'numeric'})})`, date:new Date().toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}), size:`${(Math.random()*4+1).toFixed(1)} MB`, childId:children.length?children[0].id:null });
        renderReports();
        DB.addNotification({ type:'report', title:'New Report Ready', desc:'Your report has been generated.', time:'Just now', action:'Download' });
        updateNotifBadge();
        showToast('Report generated successfully! 📄', 'success');
      }, 400);
    }
  }, 60);
});

/* ════════════════════════════════════════════════
   NOTIFICATIONS
════════════════════════════════════════════════ */
function renderNotifications() {
  const notifs = DB.getNotifications();
  const list   = document.getElementById('notifList');
  if (!list) return;
  const typeMap = {
    alert:   { icon:'warning',   color:'var(--coral)',  bg:'rgba(255,107,107,0.1)',  action:'Analyze Now' },
    insight: { icon:'insights',  color:'var(--cyan)',   bg:'rgba(105,218,255,0.1)',  action:'View Pattern' },
    report:  { icon:'summarize', color:'var(--violet)', bg:'rgba(166,140,255,0.1)', action:'Download' },
    article: { icon:'menu_book', color:'var(--gold)',   bg:'rgba(255,209,102,0.1)', action:'Read' },
    map:     { icon:'map',       color:'var(--mint)',   bg:'rgba(78,205,196,0.1)',  action:'View Map' }
  };
  const critical = notifs.filter(n => n.type==='alert' || (!n.read && n.type==='insight'));
  const recent   = notifs.filter(n => n.type!=='alert' && !(n.type==='insight' && !n.read));
  list.innerHTML = `
    <div class="notif-sect">🔴 Critical Alerts</div>
    ${critical.length ? critical.map(n=>notifCard(n,typeMap)).join('') : '<p style="color:var(--muted);font-size:13px;padding:8px">No critical alerts 🎉</p>'}
    <div class="notif-sect">💬 Recent Updates</div>
    ${recent.map(n=>notifCard(n,typeMap)).join('')}
    <div class="notif-sect">⚙️ Notification Preferences</div>
    <div class="pref-grid" id="prefGrid"></div>`;
  renderPrefGrid();
  updateNotifBadge();
}

function notifCard(n, typeMap) {
  const t = typeMap[n.type] || typeMap.insight;
  return `
  <div class="notif-item ${n.read?'':'unread'}" style="--nc:${t.color}" onclick="markNotifRead('${n.id}')">
    <div class="notif-icon-wrap" style="background:${t.bg}">
      <span class="material-symbols-outlined" style="color:${t.color}">${t.icon}</span>
    </div>
    <div class="notif-content">
      <div class="notif-title">${n.title}</div>
      <div class="notif-desc">${n.desc}</div>
      <div class="notif-meta">
        <span class="notif-time">${n.time}</span>
        <button class="btn btn-ghost btn-sm" style="padding:4px 10px;font-size:11px" onclick="event.stopPropagation()">${n.action||'View'}</button>
      </div>
    </div>
  </div>`;
}

window.markNotifRead = id => { DB.markRead(id); renderNotifications(); };
document.getElementById('markAllReadBtn')?.addEventListener('click', () => {
  DB.markAllRead(); renderNotifications(); showToast('All notifications marked as read', 'info');
});

function renderPrefGrid() {
  const s  = DB.getSettings();
  const pg = document.getElementById('prefGrid');
  if (!pg) return;
  const prefs = [
    { key:'pushAlerts',  emoji:'🔔', name:'Push Alerts',  desc:'Real-time spikes' },
    { key:'emailDigest', emoji:'📧', name:'Email Digest', desc:'Weekly summaries' },
    { key:'quietHours',  emoji:'🌙', name:'Quiet Hours',  desc:'Mute 22:00–07:00' }
  ];
  pg.innerHTML = prefs.map(p => `
    <div class="pref-card">
      <div class="pref-top">
        <span class="pref-emoji">${p.emoji}</span>
        <label class="toggle"><input type="checkbox" ${s[p.key]?'checked':''} onchange="DB.updateSetting('${p.key}',this.checked);showToast('Preference saved','success')"/>
        <div class="toggle-track"></div><div class="toggle-thumb"></div></label>
      </div>
      <div class="pref-name">${p.name}</div><div class="pref-desc">${p.desc}</div>
    </div>`).join('');
}

/* ════════════════════════════════════════════════
   PROFILE
════════════════════════════════════════════════ */
function renderProfile() {
  const profile  = DB.getProfile();
  const children = DB.getChildren();
  const av = document.getElementById('profileAvatar');
  if (av) av.src = profile.avatar;
  [['profileName',profile.name],['profileEmail',profile.email],['profilePhone',profile.phone],['profileLocation',profile.location],['profileMemberSince',profile.joined],['profilePlan',profile.plan],['profileChildCount',children.length],['profileName2',profile.name],['profileEmail2',profile.email]].forEach(([id,val])=>{
    const el=document.getElementById(id); if(el&&val!==undefined) el.textContent=val;
  });
  const profKids = document.getElementById('profileKidsList');
  if (profKids) {
    profKids.innerHTML = children.map(c => `
      <div class="editable-field" onclick="showPage('manage-children')">
        <div class="d-flex align-items-center gap-3">
          <div style="width:40px;height:40px;border-radius:12px;background:var(--bg3);display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0">${c.avatar||'🧒'}</div>
          <div><div class="editable-lbl">${c.name}</div><div class="editable-val" style="font-size:12px">${ageFromBirthdate(c.birthdate)} years old · ${c.status==='active'?'Active':'Offline'}</div></div>
        </div>
        <span class="material-symbols-outlined edit-icon">chevron_right</span>
      </div>`).join('');
  }
}

document.getElementById('editProfileBtn')?.addEventListener('click', () => {
  const p = DB.getProfile();
  document.getElementById('editName').value     = p.name     || '';
  document.getElementById('editEmail').value    = p.email    || '';
  document.getElementById('editPhone').value    = p.phone    || '';
  document.getElementById('editLocation').value = p.location || '';
  document.getElementById('editProfileModal').classList.add('active');
});
document.getElementById('editProfileModal')?.addEventListener('click', e => { if(e.target.id==='editProfileModal') e.target.classList.remove('active'); });
document.getElementById('closeEditProfile')?.addEventListener('click', () => document.getElementById('editProfileModal').classList.remove('active'));
document.getElementById('saveEditProfile')?.addEventListener('click', () => {
  const name = document.getElementById('editName').value.trim();
  if (!name) { showToast('Name cannot be empty','error'); return; }
  DB.updateProfile({ name, email:document.getElementById('editEmail').value, phone:document.getElementById('editPhone').value, location:document.getElementById('editLocation').value });
  document.getElementById('editProfileModal').classList.remove('active');
  renderProfile();
  showToast('Profile updated!','success');
});

/* ════════════════════════════════════════════════
   SETTINGS
════════════════════════════════════════════════ */
function renderSettings() {
  const s = DB.getSettings();
  document.getElementById('darkModeBtn')?.classList.toggle('active',  s.theme==='dark');
  document.getElementById('lightModeBtn')?.classList.toggle('active', s.theme==='light');
  const toggleMap = {
    'settingPush':'pushAlerts','settingEmail':'emailDigest','settingQuiet':'quietHours',
    'settingShare':'shareTeachers','settingAnaly':'analytics','setting2FA':'twoFactor','settingLoginN':'loginNotifications'
  };
  Object.entries(toggleMap).forEach(([id,key]) => { const el=document.getElementById(id); if(el) el.checked=!!s[key]; });
  const ret = document.getElementById('settingRetention');
  if (ret) ret.value = s.dataRetention||'12 months';
}

document.getElementById('darkModeBtn')?.addEventListener('click',  () => { applyTheme(true);  DB.updateSetting('theme','dark'); });
document.getElementById('lightModeBtn')?.addEventListener('click', () => { applyTheme(false); DB.updateSetting('theme','light'); });

const settingToggles = {
  'settingPush':'pushAlerts','settingEmail':'emailDigest','settingQuiet':'quietHours',
  'settingShare':'shareTeachers','settingAnaly':'analytics','setting2FA':'twoFactor','settingLoginN':'loginNotifications'
};
Object.entries(settingToggles).forEach(([id,key]) => {
  document.getElementById(id)?.addEventListener('change', function() { DB.updateSetting(key,this.checked); showToast('Setting saved','success'); });
});
document.getElementById('settingRetention')?.addEventListener('change', function() { DB.updateSetting('dataRetention',this.value); showToast('Setting saved','success'); });
document.getElementById('changePasswordBtn')?.addEventListener('click', () => showToast('Password reset email sent','info'));
document.querySelectorAll('.sign-out-btn').forEach(btn => {
  btn.addEventListener('click', () => showConfirm('Sign Out?','You will be signed out. Your data will be saved.',() => showToast('Signed out. Goodbye! 👋','info')));
});

/* ════════════════════════════════════════════════
   INIT
════════════════════════════════════════════════ */
const _oldGuide = document.getElementById('guideOverlay');
if (_oldGuide) _oldGuide.remove();
window.nextGuide  = () => window.Tour?.start?.();
window.closeGuide = () => {};

document.addEventListener('DOMContentLoaded', () => {
  DB.init();
  updateNotifBadge();
  showPage('dashboard');
  setTimeout(() => { if (window.Tour) window.Tour.initIfFirstVisit(); }, 1400);
});