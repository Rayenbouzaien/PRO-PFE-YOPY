/* ═══════════════════════════════════════════════════════════
   SEARCH-INTEGRATION.JS — Indexation Search Module
   Integrates search functionality from parent folder into Sentiment Hub
═══════════════════════════════════════════════════════════ */

class SearchIntegration {
  constructor(options = {}) {
    this.apiBase = options.apiBase || 'search-api.php';
    this.searchInput = document.getElementById(options.searchInputId || 'searchInput');
    this.resultsContainer = document.getElementById(options.resultsContainerId || 'newsGrid');
    this.resultsInfoContainer = document.getElementById(options.resultsInfoId || 'resultsContainer');
    this.loading = false;
    this.currentQuery = '';
    this.currentResults = [];
    
    // Category color mapping (consistent with app.js)
    this.catColors = {
      'Psychology': 'chip-cyan',
      'Health': 'chip-violet',
      'Education': 'chip-gold',
      'Research': 'chip-mint',
      'Psychology': 'chip-cyan',
      'UNICEF': 'chip-mint',
      'News': 'chip-cyan',
      'Technology': 'chip-violet'
    };
    
    this.init();
  }

  init() {
    if (!this.searchInput) {
      console.warn('SearchIntegration: searchInput element not found');
      return;
    }

    // Debounce search as user types
    let searchTimeout;
    this.searchInput.addEventListener('input', (e) => {
      clearTimeout(searchTimeout);
      const query = e.target.value.trim();
      
      if (query.length > 0) {
        searchTimeout = setTimeout(() => {
          this.search(query);
        }, 400);
      } else if (query.length === 0 && this.currentQuery !== '') {
        // Clear results when search is emptied
        this.clearResults();
      }
    });

    // Allow Enter key to trigger search
    this.searchInput.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        clearTimeout(searchTimeout);
        const query = e.target.value.trim();
        if (query) {
          this.search(query);
        }
      }
    });
  }

  /**
   * Perform search
   * @param {string} query - Search query
   */
  async search(query) {
    if (!query || query.trim() === '') {
      this.clearResults();
      return;
    }

    this.loading = true;
    this.currentQuery = query;
    this.showLoading(true);

    try {
      const formData = new FormData();
      formData.append('query', query);

      const response = await fetch(
        `${this.apiBase}?action=search`,
        {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: formData
        }
      );

      if (!response.ok) {
        let errorMessage = `HTTP ${response.status}: ${response.statusText}`;
        try {
          const errorBody = await response.json();
          if (errorBody && errorBody.error) {
            errorMessage = errorBody.error;
          }
        } catch (e) {
          // Ignore JSON parse errors and use the default message.
        }
        throw new Error(errorMessage);
      }

      const result = await response.json();

      // Check for API errors
      if (result.error) {
        this.showError(result.error);
        this.showNoResults();
        return;
      }

      if (result.success && result.results && result.results.length > 0) {
        this.currentResults = result.results;
        this.displayResults(result);
      } else if (!result.success) {
        // API returned success: false
        this.showError(result.error || 'No results found');
        this.showNoResults();
      } else {
        // No results but no error
        this.showNoResults();
      }
    } catch (error) {
      console.error('Search error:', error);
      this.showError(`Error performing search: ${error.message}`);
    } finally {
      this.loading = false;
      this.showLoading(false);
    }
  }

  /**
   * Display search results
   * @param {Object} data - Result data
   */
  displayResults(data) {
    if (!this.resultsContainer) return;

    // Display results info if container exists
    if (this.resultsInfoContainer) {
      const totalMatches = data.total_matches || data.results.length;
      const html = `
        <div style="padding: 16px 0; margin-bottom: 12px; border-bottom: 1px solid var(--border);">
          <p style="font-size: 13px; color: var(--muted);">
            Found <strong style="color: var(--cyan)">${totalMatches}</strong> results for "<strong>${this.escapeHtml(data.query || this.currentQuery)}</strong>"
            ${data.indexed_count ? `(Indexed: <strong>${data.indexed_count}</strong> new)` : ''}
          </p>
        </div>
      `;
      this.resultsInfoContainer.innerHTML = html;
    }

    // Display results as news cards
    if (data.results && data.results.length > 0) {
      const cardsHtml = data.results.map((article, index) => {
        const category = article.category || article.cat || 'News';
        const catClass = this.catColors[category] || 'chip-cyan';
        
        // Use article image or placeholder
        const imgUrl = article.image || article.img || 'https://via.placeholder.com/260x160?text=No+Image';
        
        // Format date
        const date = article.date || article.publish_date || 'Unknown';
        
        // Create readable title
        const title = this.escapeHtml(article.title || '');
        
        // Create excerpt
        const desc = this.escapeHtml((article.description || article.content || '').substring(0, 90));
        
        // Estimate read time
        const readTime = article.readTime || Math.ceil((article.content || '').split(/\s+/).length / 200) + ' min';

        return `
          <div class="news-card" onclick="window.searchIntegration.openArticle(${index})">
            <img class="news-card-img" src="${imgUrl}" alt="${title}" width="260" height="160" loading="lazy" onerror="this.src='https://via.placeholder.com/260x160?text=No+Image'"/>
            <div class="news-card-body">
              <span class="chip ${catClass}">${this.escapeHtml(category)}</span>
              <div class="news-card-title">${title}</div>
              <div class="news-card-desc">${desc}${desc.length >= 90 ? '…' : ''}</div>
              <div class="news-card-meta">
                <span>${date}</span>
                <span style="color:var(--cyan)">${readTime} read</span>
              </div>
            </div>
          </div>
        `;
      }).join('');

      this.resultsContainer.innerHTML = cardsHtml;
    } else {
      this.showNoResults();
    }
  }

  /**
   * Show no results message
   */
  showNoResults() {
    if (!this.resultsContainer) return;
    
    if (this.resultsInfoContainer) {
      this.resultsInfoContainer.innerHTML = `
        <div style="padding: 16px 0; margin-bottom: 12px; border-bottom: 1px solid var(--border);">
          <p style="font-size: 13px; color: var(--coral);">
            ❌ No results found for "<strong>${this.escapeHtml(this.currentQuery)}</strong>"
          </p>
        </div>
      `;
    }

    this.resultsContainer.innerHTML = `
      <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; color: var(--muted);">
        <div style="font-size: 48px; margin-bottom: 16px;">🔍</div>
        <p style="font-size: 14px;">No articles found matching your search.</p>
        <p style="font-size: 12px; margin-top: 8px;">Try different keywords or browse by category.</p>
      </div>
    `;
  }

  /**
   * Show error message
   * @param {string} message - Error message
   */
  showError(message) {
    if (this.resultsInfoContainer) {
      this.resultsInfoContainer.innerHTML = `
        <div style="padding: 12px 16px; margin-bottom: 12px; background: rgba(255,107,107,0.1); border: 1px solid var(--coral); border-radius: 8px; color: var(--coral); font-size: 12px;">
          ❌ ${this.escapeHtml(message)}
        </div>
      `;
    }
    console.error(message);
  }

  /**
   * Show/hide loading state
   * @param {boolean} show - Show or hide
   */
  showLoading(show) {
    if (show && this.resultsContainer) {
      this.resultsContainer.innerHTML = `
        <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px;">
          <div class="spinner-border" style="color: var(--cyan); margin-bottom: 16px; width: 40px; height: 40px; border: 3px solid var(--glass); border-top-color: var(--cyan); animation: spin 0.8s linear infinite;"></div>
          <p style="color: var(--muted); font-size: 13px;">Searching articles...</p>
        </div>
      `;
    }
  }

  /**
   * Clear search results
   */
  clearResults() {
    this.currentQuery = '';
    this.currentResults = [];
    
    if (this.resultsContainer) {
      this.resultsContainer.innerHTML = '';
    }
    
    if (this.resultsInfoContainer) {
      this.resultsInfoContainer.innerHTML = '';
    }

    if (this.searchInput) {
      this.searchInput.value = '';
    }

    // Re-render default news
    if (window.renderNews) {
      renderNews('All');
    }
  }

  /**
   * Open article modal
   * @param {number} index - Result index
   */
  openArticle(index) {
    const article = this.currentResults[index];
    if (!article) return;

    const category = article.category || article.cat || 'News';
    const catClass = this.catColors[category] || 'chip-cyan';
    
    const title = this.escapeHtml(article.title || '');
    const imgUrl = article.image || article.img || 'https://via.placeholder.com/600x300?text=No+Image';
    const date = article.date || article.publish_date || 'Unknown';
    const readTime = article.readTime || Math.ceil((article.content || '').split(/\s+/).length / 200) + ' min';
    const content = this.escapeHtml(article.description || article.content || '');
    const url = article.url || '#';

    // Check if article modal exists, if not create it
    let modal = document.getElementById('articleModal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'articleModal';
      modal.className = 'modal';
      modal.innerHTML = `
        <div class="modal-content">
          <button class="modal-close" id="closeArticleModal" aria-label="Close">
            <span class="material-symbols-outlined">close</span>
          </button>
          <div id="articleModalBody"></div>
        </div>
      `;
      document.body.appendChild(modal);
      
      modal.addEventListener('click', e => {
        if (e.target.id === 'articleModal') {
          modal.classList.remove('active');
        }
      });
      
      document.getElementById('closeArticleModal').addEventListener('click', () => {
        modal.classList.remove('active');
      });
    }

    const body = document.getElementById('articleModalBody');
    body.innerHTML = `
      <img src="${imgUrl}" alt="${title}" style="width:100%;height:200px;object-fit:cover;border-radius:14px;margin-bottom:16px;" loading="lazy" onerror="this.src='https://via.placeholder.com/600x300?text=No+Image'"/>
      <span class="chip ${catClass}" style="margin-bottom:12px">${this.escapeHtml(category)}</span>
      <h2 style="font-family:var(--fh);font-size:20px;font-weight:800;margin:10px 0 8px;line-height:1.35">${title}</h2>
      <div style="font-size:12px;color:var(--muted);margin-bottom:16px">📅 ${date} · ⏱ ${readTime} read</div>
      <p style="font-size:14px;color:var(--muted);line-height:1.75">${content}</p>
      ${url && url !== '#' ? `<a href="${url}" target="_blank" class="btn btn-primary mt-3" style="margin-top:16px;">Read Full Article →</a>` : ''}
    `;

    if (modal) {
      modal.classList.add('active');
    }
  }

  /**
   * Escape HTML special characters
   * @param {string} text - Text to escape
   * @returns {string} Escaped text
   */
  escapeHtml(text) {
    const map = {
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, m => map[m]);
  }
}

// Add CSS for spinner animation if not already present
if (!document.getElementById('spinner-style')) {
  const style = document.createElement('style');
  style.id = 'spinner-style';
  style.textContent = `
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    .spinner-border {
      display: inline-block;
      border-radius: 50%;
    }
  `;
  document.head.appendChild(style);
}

// Initialize search integration when DOM is ready
function initSearchIntegration() {
  window.searchIntegration = new SearchIntegration({
    searchInputId: 'searchInput',
    resultsContainerId: 'newsGrid',
    resultsInfoId: 'resultsContainer'
  });
}

// Auto-init if DOM is ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initSearchIntegration);
} else {
  initSearchIntegration();
}
