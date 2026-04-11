/* ═══════════════════════════════════════════════════════════
   SEARCH-INTEGRATION.JS — Sentiment Hub v2
   Direct-to-PHP search. Python TF-IDF is optional enhancement.
═══════════════════════════════════════════════════════════ */

class SearchIntegration {
  constructor(options = {}) {
    /*
     * URL RESOLUTION — derive search-api.php URL from this very
     * script tag's src attribute. This is always correct regardless
     * of how many subdirectory levels the PHP app lives at, because
     * search-api.php sits in the same folder as search-integration.js.
     *
     * e.g. <script src="/app/js/search-integration.js"> 
     *       → apiUrl = "/app/js/search-api.php"
     *
     * Fallback: same-origin relative, works for flat layouts.
     */
    const tag = document.querySelector('script[src*="search-integration"]');
    if (tag) {
      const src = tag.src; // absolute URL from browser
      this.apiUrl = src.replace(/search-integration\.js(\?.*)?$/, 'search-api.php');
    } else {
      // Flat layout fallback: same directory as index.php
      const loc  = window.location.href.replace(/[?#].*$/, '');
      const dir  = loc.endsWith('/') ? loc : loc.substring(0, loc.lastIndexOf('/') + 1);
      this.apiUrl = dir + 'search-api.php';
    }

    this.searchInput   = document.getElementById(options.searchInputId || 'searchInput');
    this.newsGrid      = document.getElementById(options.newsGridId    || 'newsGrid');
    this.resultsInfoEl = document.getElementById(options.resultsInfoId || 'resultsContainer');
    this.filterRow     = document.querySelector('.filter-row');
    this.newsHero      = document.getElementById('newsHero');

    this.loading        = false;
    this.currentQuery   = '';
    this.currentResults = [];
    this._debounceTimer = null;

    this.catColors = {
      'Psychology':            'chip-cyan',
      'Health':                'chip-violet',
      'Health & Safety':       'chip-violet',
      'Education':             'chip-gold',
      'Research':              'chip-mint',
      'Child Development':     'chip-cyan',
      'Emotional Development': 'chip-gold',
      'Play & Learning':       'chip-mint',
      'Milestones':            'chip-violet',
      'UNICEF':                'chip-mint',
      'News':                  'chip-cyan',
    };

    this._init();
  }

  /* ── Boot ─────────────────────────────────────────────── */
  _init() {
    if (!this.searchInput) {
      console.warn('[Search] #searchInput not found');
      return;
    }

    this.searchInput.addEventListener('input', (e) => {
      clearTimeout(this._debounceTimer);
      const q = e.target.value.trim();
      if (q.length >= 2) {
        this._debounceTimer = setTimeout(() => this.search(q), 400);
      } else if (q.length === 0) {
        this.clearResults();
      }
    });

    this.searchInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        clearTimeout(this._debounceTimer);
        const q = this.searchInput.value.trim();
        if (q) this.search(q);
      }
      if (e.key === 'Escape') this.clearResults();
    });
  }

  /* ── Public: run search ───────────────────────────────── */
  async search(query) {
    if (!query || this.loading) return;
    this.loading      = true;
    this.currentQuery = query;

    this._showHero(false);
    this._setFilterRowVisible(false);
    this._showLoading();

    try {
      const body = new FormData();
      body.append('query', query);

      const res = await fetch(this.apiUrl + '?action=search', {
        method:      'POST',
        headers:     { 'X-Requested-With': 'XMLHttpRequest' },
        body,
        credentials: 'same-origin',
      });

      let data;
      try { data = await res.json(); }
      catch (_) { throw new Error(`Server error (HTTP ${res.status}). Check search-api.php is reachable at: ${this.apiUrl}`); }

      if (!res.ok || !data.success) {
        throw new Error(data.error || `HTTP ${res.status}`);
      }

      this.currentResults = data.results || [];
      if (this.currentResults.length > 0) {
        this._renderInfo(data);
        this._renderCards(this.currentResults);
      } else {
        this._renderNoResults(query);
      }

    } catch (err) {
      console.error('[Search]', err);
      this._renderError(err.message);
      this._renderNoResults(query);
    } finally {
      this.loading = false;
      this._clearSpinner();
    }
  }

  /* ── Public: restore default state ───────────────────── */
  clearResults() {
    clearTimeout(this._debounceTimer);
    this.currentQuery   = '';
    this.currentResults = [];
    this.loading        = false;

    if (this.resultsInfoEl) this.resultsInfoEl.innerHTML = '';
    if (this.searchInput)   this.searchInput.value       = '';

    this._showHero(true);
    this._setFilterRowVisible(true);

    if (typeof renderNews === 'function') {
      renderNews(window.activeNewsFilter || 'All');
    }
  }

  /* ── Private: render helpers ──────────────────────────── */

  _showHero(show) {
    if (this.newsHero) this.newsHero.classList.toggle('hidden', !show);
  }

  _setFilterRowVisible(show) {
    if (this.filterRow) this.filterRow.style.display = show ? '' : 'none';
  }

  _showLoading() {
    if (!this.newsGrid) return;
    this.newsGrid.innerHTML = `
      <div class="si-loader" style="grid-column:1/-1;text-align:center;padding:60px 20px">
        <div class="si-spinner"></div>
        <p style="color:var(--muted,#888);font-size:13px;margin-top:16px">Searching articles…</p>
      </div>`;
  }

  _clearSpinner() {
    // Remove only if the grid still shows the loader (not replaced by results)
    const loader = this.newsGrid?.querySelector('.si-loader');
    if (loader) loader.remove();
  }

  _renderInfo(data) {
    if (!this.resultsInfoEl) return;
    const n   = data.total_matches ?? this.currentResults.length;
    const via = data.engine === 'mysql' ? ' <span style="font-size:10px;opacity:.6">(MySQL)</span>'
              : data.engine === 'python' ? ' <span style="font-size:10px;opacity:.6">(TF-IDF)</span>'
              : '';
    this.resultsInfoEl.innerHTML = `
      <div class="si-results-bar">
        <p class="si-results-text">
          <strong style="color:var(--cyan,#69daff)">${n}</strong> result${n !== 1 ? 's' : ''}
          for "<strong>${this._esc(data.query || this.currentQuery)}</strong>"${via}
        </p>
        <button class="btn btn-ghost btn-sm" onclick="window.searchIntegration.clearResults()">
          ✕ Clear
        </button>
      </div>`;
  }

  _renderError(msg) {
    if (!this.resultsInfoEl) return;
    this.resultsInfoEl.innerHTML =
      `<div class="si-error-bar">⚠️ ${this._esc(msg)}</div>`;
  }

  _renderCards(articles) {
    if (!this.newsGrid) return;
    this.newsGrid.innerHTML = articles.map((a, i) => {
      const cat     = a.category || a.cat || 'News';
      const cls     = this.catColors[cat] || 'chip-cyan';
      const imgSrc  = a.image || a.img || '';
      const date    = a.publish_date || a.date || '';
      const wc      = String(a.content || '').split(/\s+/).length;
      const rt      = a.readTime || (Math.max(1, Math.round(wc / 200)) + ' min');
      const snippet = this._esc(String(a.content || a.description || '').slice(0, 90));

      return `
        <div class="news-card" onclick="window.searchIntegration.openArticle(${i})">
          ${imgSrc
            ? `<img class="news-card-img" src="${this._esc(imgSrc)}" alt="" width="260" height="160" loading="lazy" onerror="this.style.display='none'">`
            : `<div class="news-card-img" style="background:rgba(255,255,255,.04)"></div>`}
          <div class="news-card-body">
            <span class="chip ${cls}">${this._esc(cat)}</span>
            <div class="news-card-title">${this._esc(a.title || '')}</div>
            <div class="news-card-desc">${snippet}${snippet.length >= 90 ? '…' : ''}</div>
            <div class="news-card-meta">
              <span>${this._esc(date)}</span>
              <span style="color:var(--cyan,#69daff)">${rt} read</span>
            </div>
          </div>
        </div>`;
    }).join('');
  }

  _renderNoResults(query) {
    if (this.resultsInfoEl) {
      this.resultsInfoEl.innerHTML =
        `<div class="si-error-bar">No results for "<strong>${this._esc(query)}</strong>".</div>`;
    }
    if (this.newsGrid) {
      this.newsGrid.innerHTML = `
        <div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:var(--muted,#888)">
          <div style="font-size:48px;margin-bottom:16px">🔍</div>
          <p style="font-size:14px">No articles match "<strong>${this._esc(query)}</strong>".</p>
          <p style="font-size:12px;margin-top:8px">
            <button class="btn btn-ghost btn-sm" onclick="window.searchIntegration.clearResults()">
              Browse all articles
            </button>
          </p>
        </div>`;
    }
  }

  /* ── Public: open article modal ──────────────────────── */
  openArticle(index) {
    const a     = this.currentResults[index];
    const modal = document.getElementById('articleModal');
    const body  = document.getElementById('articleModalBody');
    const title = document.getElementById('articleModalTitle');
    if (!a || !modal || !body) return;

    const cat  = a.category || a.cat || 'News';
    const cls  = this.catColors[cat] || 'chip-cyan';
    const img  = a.image || a.img || '';
    const date = a.publish_date || a.date || '';
    const wc   = String(a.content || '').split(/\s+/).length;
    const rt   = a.readTime || (Math.max(1, Math.round(wc / 200)) + ' min');
    const url  = a.url || '';

    if (title) title.textContent = a.title || 'Article';
    body.innerHTML = `
      ${img ? `<img src="${this._esc(img)}" alt="" style="width:100%;height:200px;object-fit:cover;border-radius:14px;margin-bottom:16px" loading="lazy" onerror="this.style.display='none'">` : ''}
      <span class="chip ${cls}" style="margin-bottom:12px">${this._esc(cat)}</span>
      <h2 style="font-family:var(--fh,sans-serif);font-size:20px;font-weight:800;margin:10px 0 8px;line-height:1.35">${this._esc(a.title || '')}</h2>
      <div style="display:flex;gap:12px;flex-wrap:wrap;font-size:12px;color:var(--muted,#888);margin-bottom:16px">
        ${date ? `<span>📅 ${this._esc(date)}</span>` : ''}
        <span>⏱ ${rt} read</span>
        ${a.source ? `<span>📰 ${this._esc(a.source)}</span>` : ''}
      </div>
      <p style="font-size:14px;color:var(--muted,#888);line-height:1.75">${this._esc(a.content || a.description || '')}</p>
      ${url ? `<a href="${this._esc(url)}" target="_blank" rel="noopener" class="btn btn-primary" style="margin-top:18px;display:inline-flex">Read Full Article →</a>` : ''}`;

    modal.classList.add('active');
  }

  /* ── Utils ───────────────────────────────────────────── */
  _esc(str) {
    return String(str ?? '').replace(/[&<>"']/g, c =>
      ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;' }[c]));
  }
}

/* ── Injected CSS ────────────────────────────────────────── */
(function() {
  if (document.getElementById('si-css')) return;
  const s = document.createElement('style');
  s.id = 'si-css';
  s.textContent = `
    @keyframes si-spin { to { transform: rotate(360deg); } }
    .si-spinner {
      display: inline-block;
      width: 36px; height: 36px;
      border: 3px solid rgba(255,255,255,.08);
      border-top-color: var(--cyan, #69daff);
      border-radius: 50%;
      animation: si-spin .75s linear infinite;
    }
    .si-results-bar {
      display: flex; align-items: center; justify-content: space-between;
      padding: 12px 16px; margin-bottom: 16px; gap: 12px;
      background: rgba(99,226,255,.06);
      border: 1px solid rgba(99,226,255,.2);
      border-radius: 12px;
    }
    .si-results-text { font-size: 13px; color: var(--fg2, #c0b8da); margin: 0; }
    .si-error-bar {
      padding: 10px 14px; margin-bottom: 12px;
      background: rgba(255,123,123,.07);
      border: 1px solid rgba(255,123,123,.22);
      border-radius: 10px;
      font-size: 12.5px; color: var(--coral, #ff7b7b);
    }
  `;
  document.head.appendChild(s);
})();

/* ── Auto-init ───────────────────────────────────────────── */
function _initSearchIntegration() {
  window.searchIntegration = new SearchIntegration({
    searchInputId: 'searchInput',
    newsGridId:    'newsGrid',
    resultsInfoId: 'resultsContainer',
  });
}
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', _initSearchIntegration);
} else {
  _initSearchIntegration();
}