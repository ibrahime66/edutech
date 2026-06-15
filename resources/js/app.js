import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// ── EduBot AI Chatbot ────────────────────────────────────────────────────────
Alpine.data('eduBot', () => ({
    open: false,
    loading: false,
    inputText: '',
    messages: [],
    history: [],
    unread: 0,
    suggestions: [
        '💡 Explique-moi un concept difficile',
        '📝 Comment mieux mémoriser mes cours ?',
        '🎯 Aide-moi à préparer un quiz',
        '❓ Comment fonctionne la plateforme ?',
    ],

    init() {
        const saved        = sessionStorage.getItem('edubot_messages');
        const savedHistory = sessionStorage.getItem('edubot_history');
        if (saved)        this.messages = JSON.parse(saved);
        if (savedHistory) this.history  = JSON.parse(savedHistory);
    },

    async sendMessage() {
        const text = this.inputText.trim();
        if (!text || this.loading) return;

        this.inputText = '';
        this.$nextTick(() => {
            if (this.$refs.input) this.$refs.input.style.height = 'auto';
        });

        this.messages.push({ role: 'user', content: text, time: this.now() });
        this.saveToSession();
        this.scrollToBottom();
        this.loading = true;

        try {
            const res = await fetch(document.getElementById('edubot-route').dataset.url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message: text, history: this.history }),
            });

            const data = await res.json();

            if (data.error) {
                this.messages.push({ role: 'model', content: '⚠️ ' + data.error, time: this.now() });
            } else {
                const reply = data.reply || 'Désolé, je n\'ai pas pu répondre.';
                this.messages.push({ role: 'model', content: reply, time: this.now() });
                this.history.push({ role: 'user',      content: text  });
                this.history.push({ role: 'assistant', content: reply });
                if (this.history.length > 40) this.history = this.history.slice(-40);
                if (!this.open) this.unread++;
            }
        } catch (e) {
            this.messages.push({ role: 'model', content: '❌ Erreur de connexion. Réessayez.', time: this.now() });
        } finally {
            this.loading = false;
            this.saveToSession();
            this.scrollToBottom();
        }
    },

    sendSuggestion(text) {
        this.inputText = text;
        this.sendMessage();
    },

    clearChat() {
        this.messages = [];
        this.history  = [];
        this.unread   = 0;
        sessionStorage.removeItem('edubot_messages');
        sessionStorage.removeItem('edubot_history');
    },

    toggleOpen() {
        this.open = !this.open;
        if (this.open) {
            this.unread = 0;
            this.$nextTick(() => this.scrollToBottom());
        }
    },

    scrollToBottom() {
        this.$nextTick(() => {
            const el = this.$refs.messages;
            if (el) el.scrollTop = el.scrollHeight;
        });
    },

    saveToSession() {
        sessionStorage.setItem('edubot_messages', JSON.stringify(this.messages));
        sessionStorage.setItem('edubot_history',  JSON.stringify(this.history));
    },

    autoResize(e) {
        const el = e.target;
        el.style.height = 'auto';
        el.style.height = Math.min(el.scrollHeight, 120) + 'px';
    },

    now() {
        return new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
    },

    renderMarkdown(text) {
        if (!text) return '';
        let h = text
            .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        h = h.replace(/```([\s\S]*?)```/g, '<pre><code>$1</code></pre>');
        h = h.replace(/`([^`]+)`/g, '<code>$1</code>');
        h = h.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        h = h.replace(/\*(.+?)\*/g, '<em>$1</em>');
        h = h.replace(/^### (.+)$/gm, '<h3>$1</h3>');
        h = h.replace(/^## (.+)$/gm,  '<h2>$1</h2>');
        h = h.replace(/^# (.+)$/gm,   '<h1>$1</h1>');
        h = h.replace(/^\s*[-•]\s+(.+)$/gm, '<li>$1</li>');
        h = h.replace(/(<li>[\s\S]*?<\/li>)/g, '<ul>$1</ul>');
        h = h.replace(/\[([^\]]+)\]\((https?:\/\/[^\)]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>');
        h = h.replace(/\n{2,}/g, '</p><p>').replace(/\n/g, '<br>');
        if (!h.startsWith('<h') && !h.startsWith('<ul') && !h.startsWith('<pre')) {
            h = '<p>' + h + '</p>';
        }
        return h;
    },
}));

Alpine.start();

/**
 * Loading States & UX Enhancements
 */
document.addEventListener('DOMContentLoaded', function() {
    // Auto-add loading states to forms
    const forms = document.querySelectorAll('form:not(.no-auto-loading)');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.classList.add('btn-loading');
                
                // Add spinner if not present
                const originalText = submitBtn.innerHTML;
                const spinner = `
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                `;
                
                if (!originalText.includes('animate-spin')) {
                    submitBtn.innerHTML = spinner + originalText;
                }
            }
        });
    });

    // Auto-fade animations for new elements
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (node.nodeType === 1 && node.classList.contains('auto-fade')) {
                    node.style.opacity = '0';
                    requestAnimationFrame(() => {
                        node.style.transition = 'opacity 0.3s ease-in';
                        node.style.opacity = '1';
                    });
                }
            });
        });
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

    // Smooth scroll to anchors
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });

    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.auto-dismiss');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.3s ease-out';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('.confirm-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                e.preventDefault();
                return false;
            }
        });
    });

    // Copy to clipboard functionality
    window.copyToClipboard = function(text, successMessage = 'Copié !') {
        navigator.clipboard.writeText(text).then(() => {
            // Show toast
            const toast = document.createElement('div');
            toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50 animate-slide-in-right';
            toast.textContent = successMessage;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 2000);
        });
    };

    // Debounce function for search inputs
    window.debounce = function(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    };

    // Loading overlay utility
    window.showLoading = function(message = 'Chargement...') {
        const isDark = document.documentElement.classList.contains('dark');
        const overlay = document.createElement('div');
        overlay.id = 'loading-overlay';
        overlay.className = 'fixed inset-0 bg-black/60 flex items-center justify-center z-50';
        overlay.innerHTML = `
            <div class="${isDark ? 'bg-slate-800 border border-slate-700' : 'bg-white'} rounded-2xl p-6 flex flex-col items-center space-y-3 shadow-card-xl">
                <svg class="animate-spin h-10 w-10 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="${isDark ? 'text-slate-200' : 'text-slate-700'} text-sm font-medium">${message}</p>
            </div>
        `;
        document.body.appendChild(overlay);
    };

    window.hideLoading = function() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.remove();
        }
    };

    // Auto-resize textareas
    const textareas = document.querySelectorAll('textarea.auto-resize');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
        // Trigger on load
        textarea.dispatchEvent(new Event('input'));
    });
});

/**
 * Global error handler
 */
window.addEventListener('error', function(e) {
    console.error('Global error:', e);
});

/**
 * Service Worker pour améliorer les performances (optionnel)
 */
if ('serviceWorker' in navigator && import.meta.env.PROD) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {
            // Silent fail
        });
    });
}
