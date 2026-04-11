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
  
  // Update icon
  const icon = document.getElementById('themeIcon');
  if (icon) icon.textContent = isDark ? 'light_mode' : 'dark_mode';

  // Save preference
  const themeVal = isDark ? 'dark' : 'light';
  localStorage.setItem('sh_theme', themeVal);
  localStorage.setItem('sh-theme', themeVal);
  
  // Update toggle buttons
  document.getElementById('darkModeBtn')?.classList.toggle('active', isDark);
  document.getElementById('lightModeBtn')?.classList.toggle('active', !isDark);

  // Force browser to repaint (fixes some stubborn cases)
  document.documentElement.style.display = 'none';
  void document.documentElement.offsetHeight; // trigger reflow
  document.documentElement.style.display = '';
}
const savedTheme = DB.getSettings().theme
  || localStorage.getItem('sh-theme')
  || localStorage.getItem('sh_theme')
  || 'dark';
applyTheme(savedTheme === 'dark');

document.getElementById('themeToggleBtn').addEventListener('click', () => {
  const isDark = document.documentElement.getAttribute('data-theme') !== 'dark';
  applyTheme(isDark);
  DB.updateSetting('theme', isDark ? 'dark' : 'light');
});

/* ─── TOPBAR BUTTONS ─── */
// notifTopBtn is handled by the UX improvements script (opens the drawer).
// Fallback: if the drawer isn't present, navigate to notifications page.
document.getElementById('notifTopBtn').addEventListener('click', () => {
  if (!document.getElementById('notifDrawer')) showPage('notifications');
});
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
const analysisState = { data: null };
let rangeBound = false;

function initDashboard() {
  updateNotifBadge();
  renderDashNews();
  setupRangeControls();
  loadAnalysisRange();
  document.getElementById('viewLibraryBtn')?.addEventListener('click', openLibraryModal);
}

function setupRangeControls() {
  if (rangeBound) return;
  rangeBound = true;

  const startInput = document.getElementById('rangeStart');
  const endInput = document.getElementById('rangeEnd');
  const applyBtn = document.getElementById('applyRange');
  if (!startInput || !endInput || !applyBtn) return;

  const today = new Date();
  const start = new Date();
  start.setDate(today.getDate() - 14);
  if (!startInput.value) startInput.value = formatDateInput(start);
  if (!endInput.value) endInput.value = formatDateInput(today);

  applyBtn.addEventListener('click', e => {
    e.preventDefault();
    loadAnalysisRange();
  });
}

function formatDateInput(date) {
  const yyyy = date.getFullYear();
  const mm = String(date.getMonth() + 1).padStart(2, '0');
  const dd = String(date.getDate()).padStart(2, '0');
  return `${yyyy}-${mm}-${dd}`;
}

function parseDateTime(value) {
  if (!value) return null;
  const normalized = value.replace(' ', 'T');
  const parsed = new Date(normalized);
  return isNaN(parsed.getTime()) ? null : parsed;
}

function formatLabel(date) {
  if (!date) return '';
  const options = { month: 'short', day: '2-digit', hour: '2-digit', minute: '2-digit' };
  return date.toLocaleString(undefined, options).replace(',', '');
}

async function loadAnalysisRange() {
  const startInput = document.getElementById('rangeStart');
  const endInput = document.getElementById('rangeEnd');
  if (!startInput || !endInput) return;

  const start = startInput.value;
  const end = endInput.value;
  const basePath = window.SH_BASE_PATH || '';
  const url = `${basePath}/api/parent_analysis_api.php?start=${encodeURIComponent(start)}&end=${encodeURIComponent(end)}`;

  try {
    const res = await fetch(url, { credentials: 'same-origin' });
    const payload = await res.json();
    if (!res.ok || payload.status !== 'success') {
      throw new Error(payload.message || 'Failed to load analysis');
    }
    analysisState.data = payload;
    renderAnalysisDashboard(payload);
  } catch (err) {
    showToast('Unable to load analysis data.', 'error');
    renderEmptyAnalysis();
  }
}

function renderEmptyAnalysis() {
  document.getElementById('statBalance').textContent = '--';
  document.getElementById('statBalanceTrend').textContent = '--';
  document.getElementById('statGrowth').textContent = '--';
  document.getElementById('statGrowthNote').textContent = '--';
  document.getElementById('scoreNum').textContent = '--';
  document.getElementById('scoreChip').textContent = '--';
  document.getElementById('statChildren').textContent = '0';
  document.getElementById('statNotifs').textContent = '0';
  const summary = document.getElementById('summaryGrid');
  if (summary) summary.innerHTML = '<div class="col-12" style="color:var(--muted)">No data available.</div>';
  const insights = document.getElementById('insightsList');
  if (insights) insights.innerHTML = '<div class="insight-item"><div class="insight-icon">ℹ️</div><div><div class="insight-title">No analysis</div><div class="insight-desc">Run sessions to see trends.</div></div></div>';
  const tableBody = document.getElementById('analysisTableBody');
  if (tableBody) tableBody.innerHTML = '<tr><td colspan="5" class="muted">No analysis yet.</td></tr>';
  document.getElementById('historyCount').textContent = '0 entries';
  destroyChart('pulse');
}

function renderAnalysisDashboard(payload) {
  const sessions = payload.sessions || [];
  const children = payload.children || [];
  const childMap = new Map(children.map(c => [c.id, c]));

  const sortedSessions = sessions.slice().sort((a, b) => {
    const aTime = parseDateTime(a.start_time)?.getTime() || 0;
    const bTime = parseDateTime(b.start_time)?.getTime() || 0;
    return aTime - bTime;
  });

  const balanceScores = [];
  const sessionByChild = {};
  const labelTimes = [];
  const timeIndex = new Map();

  sortedSessions.forEach(session => {
    const time = parseDateTime(session.start_time);
    if (!time) return;
    const ts = time.getTime();
    if (!timeIndex.has(ts)) {
      timeIndex.set(ts, labelTimes.length);
      labelTimes.push(time);
    }
    if (!sessionByChild[session.child_id]) {
      sessionByChild[session.child_id] = [];
    }
    const balance = computeBalance(session.scores);
    if (balance !== null) {
      balanceScores.push(balance);
    }
    sessionByChild[session.child_id].push({
      time,
      balance,
      state: session.state,
      confidence: session.confidence,
      scores: session.scores,
      game: session.game_slug,
    });
  });

  const avgBalance = balanceScores.length ? average(balanceScores) : 0;
  const trend = computeTrend(balanceScores);
  const alerts = sortedSessions.filter(s => s.state === 'Agitated / Angry' && s.confidence >= 40).length;

  document.getElementById('statChildren').textContent = children.length.toString();
  document.getElementById('statBalance').textContent = `${avgBalance.toFixed(0)}%`;
  document.getElementById('statBalanceTrend').textContent = trend.label;
  document.getElementById('statGrowth').textContent = trend.deltaLabel;
  document.getElementById('statGrowthNote').textContent = trend.note;
  document.getElementById('statNotifs').textContent = alerts.toString();

  const scoreNum = document.getElementById('scoreNum');
  if (scoreNum) scoreNum.textContent = `${avgBalance.toFixed(0)}`;
  const scoreChip = document.getElementById('scoreChip');
  if (scoreChip) scoreChip.textContent = trend.deltaLabel;

  const sc = document.querySelector('.score-progress');
  if (sc) {
    const circ = 2 * Math.PI * 86;
    sc.setAttribute('stroke-dasharray', circ);
    sc.setAttribute('stroke-dashoffset', circ - (avgBalance / 100) * circ);
  }

  renderSummaryGrid(sortedSessions);
  renderAnalysisChart(labelTimes, sessionByChild, childMap);
  renderInsightsPanel(sortedSessions, sessionByChild, childMap);
  renderHistoryTable(sortedSessions, childMap);

  const rangeLabel = document.getElementById('timeRangeLabel');
  if (rangeLabel) rangeLabel.textContent = `${payload.range.start} → ${payload.range.end}`;
  const row = document.getElementById('timeLabelRow');
  if (row) {
    const samples = labelTimes.slice(0, 5).map(time => `<span>${formatLabel(time)}</span>`).join('');
    row.innerHTML = samples || '<span>No sessions</span>';
  }
}

function computeBalance(scores) {
  if (!scores) return null;
  const total = (scores.focus || 0) + (scores.joy || 0) + (scores.frustration || 0) + (scores.boredom || 0);
  if (total <= 0) return null;
  return ((scores.focus || 0) + (scores.joy || 0)) / total * 100;
}

function average(values) {
  if (!values.length) return 0;
  return values.reduce((sum, v) => sum + v, 0) / values.length;
}

function computeTrend(values) {
  if (values.length < 2) {
    return { deltaLabel: '0%', label: 'No change', note: 'Stable range' };
  }
  const mid = Math.floor(values.length / 2);
  const first = average(values.slice(0, mid));
  const second = average(values.slice(mid));
  const delta = first === 0 ? 0 : ((second - first) / first) * 100;
  const sign = delta >= 0 ? '+' : '';
  const deltaLabel = `${sign}${delta.toFixed(0)}%`;
  const label = delta >= 0 ? `↑ ${deltaLabel} vs early range` : `↓ ${Math.abs(delta).toFixed(0)}% vs early range`;
  const note = delta >= 0 ? 'Trending upward' : 'Trending downward';
  return { deltaLabel, label, note };
}

function renderSummaryGrid(sessions) {
  const summary = document.getElementById('summaryGrid');
  if (!summary) return;

  if (!sessions.length) {
    summary.innerHTML = '<div class="col-12" style="color:var(--muted)">No sessions in range.</div>';
    return;
  }

  const stateMap = {
    'Happy / Confident': { label: 'Happy', emoji: '✨', color: 'var(--gold)' },
    'High Engagement': { label: 'Focused', emoji: '🎯', color: 'var(--violet)' },
    'Agitated / Angry': { label: 'Angry', emoji: '🔥', color: 'var(--coral)' },
    'Disengaged / Sad': { label: 'Sad', emoji: '💜', color: 'var(--violet)' },
    'Neutral / Evaluating': { label: 'Neutral', emoji: '🌀', color: 'var(--cyan)' },
  };

  const counts = {};
  sessions.forEach(s => {
    const key = stateMap[s.state] ? s.state : 'Neutral / Evaluating';
    counts[key] = (counts[key] || 0) + 1;
  });

  const total = sessions.length;
  const items = Object.keys(counts)
    .map(key => ({ key, count: counts[key], pct: Math.round((counts[key] / total) * 100) }))
    .sort((a, b) => b.pct - a.pct)
    .slice(0, 4);

  summary.innerHTML = items.map(item => {
    const meta = stateMap[item.key];
    return `
      <div class="col-6 col-sm-3">
        <div class="char-card" style="border-color:${meta.color}">
          <span class="char-emoji">${meta.emoji}</span>
          <div class="char-name" style="color:${meta.color}">${meta.label}</div>
          <div class="char-trait">${item.count} sessions</div>
          <div class="char-pct" style="color:${meta.color}">${item.pct}%</div>
          <div class="prog-track mt-2"><div class="prog-fill" style="width:${item.pct}%;background:${meta.color}"></div></div>
        </div>
      </div>
    `;
  }).join('');
}

function renderAnalysisChart(labelTimes, sessionByChild, childMap) {
  const labels = labelTimes.map(formatLabel);
  const datasets = [];
  const palette = ['#69DAFF', '#A68CFF', '#FFD166', '#4ECDC4', '#FF6B6B', '#5FCEFF', '#C49BFF'];
  let colorIndex = 0;

  Object.keys(sessionByChild).forEach(childId => {
    const child = childMap.get(parseInt(childId, 10));
    const color = palette[colorIndex % palette.length];
    colorIndex++;
    const data = new Array(labelTimes.length).fill(null);
    sessionByChild[childId].forEach(entry => {
      const idx = labelTimes.findIndex(t => t.getTime() === entry.time.getTime());
      if (idx >= 0 && entry.balance !== null) {
        data[idx] = Math.round(entry.balance);
      }
    });
    datasets.push({
      label: child ? child.name : `Child ${childId}`,
      data,
      borderColor: color,
      backgroundColor: color + '33',
      tension: 0.45,
      fill: false,
      spanGaps: true,
      pointRadius: 3,
      pointHoverRadius: 6,
    });
  });

  destroyChart('pulse');
  const ctx = document.getElementById('pulseChart')?.getContext('2d');
  if (!ctx) return;
  Charts.pulse = new Chart(ctx, {
    type: 'line',
    data: { labels, datasets },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: true, labels: { color: 'rgba(240,238,248,0.7)', font: { size: 11 } } },
        tooltip: {
          backgroundColor: 'rgba(19,16,30,0.95)',
          borderColor: 'rgba(105,218,255,0.3)',
          borderWidth: 1,
          titleColor: '#69DAFF',
          bodyColor: '#F0EEF8',
          callbacks: {
            label: ctx2 => `${ctx2.dataset.label}: ${ctx2.raw ?? '—'}%`
          }
        }
      },
      scales: {
        x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: 'rgba(240,238,248,0.4)', font: { size: 10 }, maxTicksLimit: 6 } },
        y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: 'rgba(240,238,248,0.4)', font: { size: 11 } }, min: 0, max: 100 }
      }
    }
  });
}

function renderInsightsPanel(sessions, sessionByChild, childMap) {
  const insights = document.getElementById('insightsList');
  if (!insights) return;

  if (!sessions.length) {
    insights.innerHTML = '<div class="insight-item"><div class="insight-icon">ℹ️</div><div><div class="insight-title">No sessions</div><div class="insight-desc">Play sessions will unlock insights.</div></div></div>';
    return;
  }

  const volatility = [];
  Object.keys(sessionByChild).forEach(childId => {
    const values = sessionByChild[childId].map(entry => entry.balance).filter(v => v !== null);
    if (!values.length) return;
    const avg = average(values);
    const variance = average(values.map(v => Math.pow(v - avg, 2)));
    volatility.push({
      childId,
      std: Math.sqrt(variance),
      avg,
    });
  });

  const mostVolatile = volatility.sort((a, b) => b.std - a.std)[0];
  const mostEngaged = volatility.sort((a, b) => b.avg - a.avg)[0];
  const peakFrustration = sessions.slice().sort((a, b) => (b.scores.frustration || 0) - (a.scores.frustration || 0))[0];

  const items = [];
  if (mostVolatile) {
    const child = childMap.get(parseInt(mostVolatile.childId, 10));
    items.push({
      icon: '📈',
      title: 'Most volatile curve',
      desc: `${child ? child.name : 'A child'} shows the widest mood swings in this range.`
    });
  }
  if (mostEngaged) {
    const child = childMap.get(parseInt(mostEngaged.childId, 10));
    items.push({
      icon: '🌟',
      title: 'Best engagement',
      desc: `${child ? child.name : 'A child'} has the strongest average balance score.`
    });
  }
  if (peakFrustration) {
    const child = childMap.get(Number(peakFrustration.child_id));
    items.push({
      icon: '⚠️',
      title: 'Peak frustration',
      desc: `${child ? child.name : 'A child'} had the highest frustration during ${formatLabel(parseDateTime(peakFrustration.start_time))}.`
    });
  }

  insights.innerHTML = items.map(item => `
    <div class="insight-item">
      <div class="insight-icon">${item.icon}</div>
      <div>
        <div class="insight-title">${item.title}</div>
        <div class="insight-desc">${item.desc}</div>
      </div>
    </div>
  `).join('');
}

function renderHistoryTable(sessions, childMap) {
  const body = document.getElementById('analysisTableBody');
  const count = document.getElementById('historyCount');
  if (!body || !count) return;

  if (!sessions.length) {
    body.innerHTML = '<tr><td colspan="5" class="muted">No analysis data in this range.</td></tr>';
    count.textContent = '0 entries';
    return;
  }

  count.textContent = `${sessions.length} entries`;
  body.innerHTML = sessions.map(session => {
    const child = childMap.get(Number(session.child_id));
    const time = formatLabel(parseDateTime(session.start_time));
    return `
      <tr>
        <td>${child ? child.name : 'Unknown'}</td>
        <td>${time}</td>
        <td>${session.state}</td>
        <td>${session.confidence.toFixed(1)}%</td>
        <td>${session.game_slug || '—'}</td>
      </tr>
    `;
  }).join('');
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

// Legacy period buttons removed in favor of custom range selector.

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

function ensureAnalysisData(callback) {
  if (analysisState.data) {
    callback(analysisState.data);
    return;
  }
  loadAnalysisRange().then(() => callback(analysisState.data)).catch(() => callback(null));
}

function initMoodMap() {
  ensureAnalysisData(data => {
    const moodData = buildMoodMapData(data);
    selectedDayIdx = 0;
    renderWeekGrid(moodData);
    renderDayDetail(moodData, selectedDayIdx);
    renderWeeklyChart(moodData);
  });
}

function buildMoodMapData(payload) {
  const sessions = payload?.sessions || [];
  const endDate = payload?.range?.end ? new Date(payload.range.end) : new Date();
  const days = [];
  const dayMap = new Map();

  for (let i = 6; i >= 0; i--) {
    const date = new Date(endDate);
    date.setDate(endDate.getDate() - i);
    const key = date.toISOString().slice(0, 10);
    dayMap.set(key, []);
    days.push({ key, date });
  }

  sessions.forEach(session => {
    const time = parseDateTime(session.start_time);
    if (!time) return;
    const key = time.toISOString().slice(0, 10);
    if (dayMap.has(key)) {
      dayMap.get(key).push(session);
    }
  });

  const stateMeta = {
    'Happy / Confident': { name: 'Happy', emoji: '✨', color: '#FFD166' },
    'High Engagement': { name: 'Focused', emoji: '🎯', color: '#A68CFF' },
    'Agitated / Angry': { name: 'Agitated', emoji: '🔥', color: '#FF6B6B' },
    'Disengaged / Sad': { name: 'Sad', emoji: '💜', color: '#A68CFF' },
    'Neutral / Evaluating': { name: 'Neutral', emoji: '🌀', color: '#69DAFF' }
  };

  const dayData = days.map(({ key, date }) => {
    const sessionsForDay = dayMap.get(key) || [];
    if (!sessionsForDay.length) {
      return {
        key,
        day: date.toLocaleDateString(undefined, { weekday: 'short' }),
        name: 'Quiet',
        emoji: '🌙',
        score: 0,
        color: '#69DAFF',
        emotions: { Joy: 0, Calm: 0, Frustration: 0 },
        summary: 'No sessions recorded for this day.'
      };
    }

    const totals = { Joy: 0, Calm: 0, Frustration: 0 };
    const balances = [];
    const stateCounts = {};
    sessionsForDay.forEach(session => {
      const scores = session.scores || {};
      const total = (scores.joy || 0) + (scores.focus || 0) + (scores.frustration || 0) + (scores.boredom || 0);
      if (total > 0) {
        totals.Joy += (scores.joy || 0) / total * 100;
        totals.Calm += (scores.focus || 0) / total * 100;
        totals.Frustration += (scores.frustration || 0) / total * 100;
        balances.push(((scores.joy || 0) + (scores.focus || 0)) / total * 100);
      }
      stateCounts[session.state] = (stateCounts[session.state] || 0) + 1;
    });

    const count = sessionsForDay.length;
    const joy = totals.Joy / count;
    const calm = totals.Calm / count;
    const frustration = totals.Frustration / count;
    const score = balances.length ? average(balances) : 0;
    const dominantState = Object.keys(stateCounts).sort((a, b) => stateCounts[b] - stateCounts[a])[0] || 'Neutral / Evaluating';
    const meta = stateMeta[dominantState] || stateMeta['Neutral / Evaluating'];

    return {
      key,
      day: date.toLocaleDateString(undefined, { weekday: 'short' }),
      name: meta.name,
      emoji: meta.emoji,
      score: Math.round(score),
      color: meta.color,
      emotions: {
        Joy: Math.round(joy),
        Calm: Math.round(calm),
        Frustration: Math.round(frustration)
      },
      summary: `${count} sessions recorded. Dominant state: ${meta.name}.`
    };
  });

  return { days: dayData };
}

function renderWeekGrid(moodData) {
  const grid = document.getElementById('weekMapGrid');
  if (!grid) return;
  grid.innerHTML = moodData.days.map((d, i) => `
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
  const moodData = buildMoodMapData(analysisState.data);
  renderWeekGrid(moodData);
  renderDayDetail(moodData, i);
};

function renderDayDetail(moodData, i) {
  const d = moodData.days[i];
  const el = document.getElementById('dayDetailPanel');
  if (!el) return;
  const emoColors = { Joy:'#FFD166', Calm:'#69DAFF', Frustration:'#FF6B6B' };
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

function renderWeeklyChart(moodData) {
  destroyChart('weekly');
  const ctx = document.getElementById('weeklyChart')?.getContext('2d');
  if (!ctx) return;
  Charts.weekly = new Chart(ctx, {
    type: 'line',
    data: {
      labels: moodData.days.map(d => d.day),
      datasets: [
        { label:'Joy',         data:moodData.days.map(d=>d.emotions.Joy),         borderColor:'#FFD166',fill:true,backgroundColor:'rgba(255,209,102,0.08)',tension:0.4,borderWidth:2,pointRadius:4 },
        { label:'Calm',        data:moodData.days.map(d=>d.emotions.Calm),        borderColor:'#69DAFF',fill:true,backgroundColor:'rgba(105,218,255,0.05)',tension:0.4,borderWidth:2,pointRadius:4 },
        { label:'Frustration', data:moodData.days.map(d=>d.emotions.Frustration), borderColor:'#FF6B6B',fill:false,tension:0.4,borderWidth:2,borderDash:[4,4],pointRadius:3 }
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
  ensureAnalysisData(data => {
    renderInsightsOverview(data);
    if (!insightsInited) {
      animateCounters();
      insightsInited = true;
    }
    renderGrowthChart(data);
  });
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

function renderGrowthChart(payload) {
  destroyChart('growth');
  const ctx = document.getElementById('growthChart')?.getContext('2d');
  if (!ctx) return;

  const sessions = payload?.sessions || [];
  const { labels, maturity, social } = buildWeeklySeries(sessions);

  Charts.growth = new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [
        { label:'Emotional Maturity', data:maturity, borderColor:'#69DAFF', backgroundColor:'rgba(105,218,255,0.1)', tension:0.4, fill:true, borderWidth:2 },
        { label:'Social Interaction',  data:social, borderColor:'#A68CFF', backgroundColor:'rgba(166,140,255,0.05)', tension:0.4, borderWidth:2 }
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

function buildWeeklySeries(sessions) {
  if (!sessions.length) {
    return { labels: ['WK 1','WK 2','WK 3','WK 4'], maturity: [0,0,0,0], social: [0,0,0,0] };
  }
  const weekMap = new Map();
  sessions.forEach(session => {
    const time = parseDateTime(session.start_time);
    if (!time) return;
    const weekKey = `${time.getFullYear()}-W${Math.ceil((time.getDate() + 6 - time.getDay()) / 7)}`;
    if (!weekMap.has(weekKey)) {
      weekMap.set(weekKey, []);
    }
    weekMap.get(weekKey).push(session);
  });

  const entries = Array.from(weekMap.entries()).slice(-6);
  const labels = [];
  const maturity = [];
  const social = [];

  entries.forEach(([key, sessionsForWeek]) => {
    const balances = [];
    const joyValues = [];
    sessionsForWeek.forEach(session => {
      const scores = session.scores || {};
      const total = (scores.joy || 0) + (scores.focus || 0) + (scores.frustration || 0) + (scores.boredom || 0);
      if (total > 0) {
        balances.push(((scores.joy || 0) + (scores.focus || 0)) / total * 100);
        joyValues.push((scores.joy || 0) / total * 100);
      }
    });
    labels.push(key.replace('-', ' '));
    maturity.push(Math.round(average(balances)) || 0);
    social.push(Math.round(average(joyValues)) || 0);
  });

  return { labels, maturity, social };
}

function renderInsightsOverview(payload) {
  const sessions = payload?.sessions || [];
  const children = payload?.children || [];
  const childMap = new Map(children.map(c => [c.id, c]));
  const story = document.getElementById('insightsStory');
  const chips = document.getElementById('insightsChips');

  if (!sessions.length) {
    if (story) story.textContent = 'No sessions are available yet. Encourage play to unlock richer insights.';
    if (chips) chips.innerHTML = '<span class="chip chip-cyan">No insights yet</span>';
    return;
  }

  const balances = sessions.map(s => computeBalance(s.scores)).filter(v => v !== null);
  const avgBalance = balances.length ? average(balances) : 0;
  const frustrationPeak = sessions.reduce((max, s) => (s.scores.frustration || 0) > (max.scores?.frustration || 0) ? s : max, sessions[0]);
  const bestSession = sessions.reduce((max, s) => (computeBalance(s.scores) || 0) > (computeBalance(max.scores) || 0) ? s : max, sessions[0]);

  const bestChild = childMap.get(Number(bestSession.child_id));
  const peakChild = childMap.get(Number(frustrationPeak.child_id));

  if (story) {
    story.innerHTML = `Across the selected range, overall balance sits around <strong style="color:var(--cyan)">${avgBalance.toFixed(0)}%</strong>. ` +
      `${bestChild ? bestChild.name : 'One child'} reached the strongest engagement session, ` +
      `while ${peakChild ? peakChild.name : 'another child'} showed the highest frustration spike.`;
  }

  if (chips) {
    chips.innerHTML = `
      <span class="chip chip-cyan">📈 Balance ${avgBalance.toFixed(0)}%</span>
      <span class="chip chip-coral">⚠️ Peak frustration</span>
      <span class="chip chip-violet">🎯 Best engagement</span>
    `;
  }

  setTrendCard('trendWellness', 'trendWellnessDiff', avgBalance, 'Wellness');
  const focusAvg = average(sessions.map(s => scorePercent(s.scores, 'focus')));
  setTrendCard('trendFocus', 'trendFocusDiff', focusAvg, 'Focus');
  const stressAvg = average(sessions.map(s => scorePercent(s.scores, 'frustration')));
  setTrendCard('trendStress', 'trendStressDiff', stressAvg, 'Stress');
  const socialAvg = average(sessions.map(s => scorePercent(s.scores, 'joy')));
  setTrendCard('trendSocial', 'trendSocialDiff', socialAvg, 'Social');
}

function scorePercent(scores, key) {
  if (!scores) return 0;
  const total = (scores.joy || 0) + (scores.focus || 0) + (scores.frustration || 0) + (scores.boredom || 0);
  if (total <= 0) return 0;
  return (scores[key] || 0) / total * 100;
}

function setTrendCard(valueId, diffId, value, label) {
  const valEl = document.getElementById(valueId);
  const diffEl = document.getElementById(diffId);
  if (valEl) {
    const target = Math.round(value || 0);
    valEl.dataset.target = target;
    valEl.textContent = insightsInited ? String(target) : '0';
  }
  if (diffEl) {
    diffEl.textContent = `${label} avg ${Math.round(value || 0)} pts`;
  }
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
  document.querySelectorAll('.form-input.error, .form-input.invalid').forEach(i => {
    i.classList.remove('error'); i.classList.remove('invalid');
  });
  document.querySelectorAll('.form-error.show, .form-error.visible').forEach(e => {
    e.classList.remove('show'); e.classList.remove('visible');
  });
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
window.activeNewsFilter = 'All'; // expose for search-integration.js

function renderNews(filter) {
  activeNewsFilter = filter;
  window.activeNewsFilter = filter;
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

    // ====================== THEME TOGGLE BUTTON (TOP BAR) ======================
    const themeBtn = document.getElementById('themeToggleBtn');
    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const currentIsDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const newIsDark = !currentIsDark;

            applyTheme(newIsDark);
            DB.updateSetting('theme', newIsDark ? 'dark' : 'light');

            console.log('🌗 Theme toggled via top button →', newIsDark ? 'dark' : 'light');
        });
    }
});
