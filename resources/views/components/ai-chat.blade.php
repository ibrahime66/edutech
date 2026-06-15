@auth
{{-- Passage de la route au JS via data-attribute (évite Blade dans app.js) --}}
<span id="edubot-route" data-url="{{ route('ai.chat') }}" class="hidden" aria-hidden="true"></span>

<div
    x-data="eduBot()"
    x-init="init()"
    class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-3"
    role="region"
    aria-label="Assistant IA EduBot"
>
    {{-- ── Fenêtre de chat ── --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        style="display:none; height:520px;"
        class="w-80 sm:w-96 bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 flex flex-col overflow-hidden"
    >
        {{-- Header --}}
        <div class="flex items-center gap-3 px-4 py-3 bg-gradient-to-r from-indigo-600 to-violet-600 text-white flex-shrink-0">
            <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-2"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-semibold text-sm">EduBot</div>
                <div class="text-xs text-white/75 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span>
                    Assistant IA · EduTech
                </div>
            </div>
            <button @click="clearChat()" title="Nouvelle conversation"
                    class="w-7 h-7 rounded-lg hover:bg-white/20 transition-colors flex items-center justify-center"
                    aria-label="Effacer la conversation">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
            <button @click="toggleOpen()"
                    class="w-7 h-7 rounded-lg hover:bg-white/20 transition-colors flex items-center justify-center"
                    aria-label="Fermer">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Messages --}}
        <div x-ref="messages"
             class="flex-1 overflow-y-auto px-4 py-3 space-y-3 scroll-smooth"
             style="min-height:0;"
             aria-live="polite">

            {{-- Écran d'accueil --}}
            <template x-if="messages.length === 0">
                <div class="flex flex-col items-center text-center py-6 px-2">
                    <div class="w-14 h-14 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl flex items-center justify-center mb-3">
                        <svg class="h-7 w-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-2"/></svg>
                    </div>
                    <p class="font-semibold text-slate-800 dark:text-slate-100 text-sm">Bonjour, je suis EduBot !</p>
                    <p class="text-xs text-slate-400 mt-1 leading-relaxed">Votre assistant IA personnel.<br>Posez-moi n'importe quelle question.</p>
                    <div class="mt-4 w-full space-y-2">
                        <template x-for="s in suggestions" :key="s">
                            <button @click="sendSuggestion(s)"
                                    class="w-full text-xs text-left px-3 py-2 rounded-xl border border-indigo-100 dark:border-indigo-800 text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-900/20 hover:bg-indigo-100 dark:hover:bg-indigo-900/40 transition-colors"
                                    x-text="s"></button>
                        </template>
                    </div>
                </div>
            </template>

            {{-- Messages --}}
            <template x-for="(msg, idx) in messages" :key="idx">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div :class="msg.role === 'user'
                            ? 'max-w-[80%] bg-indigo-600 text-white rounded-2xl rounded-tr-sm px-3.5 py-2.5 text-sm'
                            : 'max-w-[85%] bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-sm'">
                        <div class="prose-chat" x-html="renderMarkdown(msg.content)"></div>
                        <div class="text-[10px] mt-1 opacity-50 text-right" x-text="msg.time"></div>
                    </div>
                </div>
            </template>

            {{-- Typing indicator --}}
            <template x-if="loading">
                <div class="flex justify-start">
                    <div class="bg-slate-100 dark:bg-slate-800 rounded-2xl rounded-tl-sm px-4 py-3">
                        <div class="flex gap-1 items-center">
                            <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay:0ms"></span>
                            <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay:150ms"></span>
                            <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay:300ms"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Input --}}
        <div class="border-t border-slate-100 dark:border-slate-800 px-3 py-3 flex-shrink-0">
            <form @submit.prevent="sendMessage()" class="flex gap-2 items-end">
                <textarea
                    x-ref="input"
                    x-model="inputText"
                    @keydown.enter.exact.prevent="sendMessage()"
                    @keydown.enter.shift.exact="inputText += '\n'"
                    @input="autoResize($event)"
                    placeholder="Posez votre question…"
                    rows="1"
                    maxlength="1000"
                    :disabled="loading"
                    class="flex-1 resize-none rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all disabled:opacity-50"
                    style="max-height:120px; overflow-y:auto;"
                    aria-label="Message pour EduBot"
                ></textarea>
                <button type="submit"
                        :disabled="loading || inputText.trim().length === 0"
                        class="flex-shrink-0 w-9 h-9 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-40 disabled:cursor-not-allowed text-white rounded-xl flex items-center justify-center transition-all"
                        aria-label="Envoyer">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </button>
            </form>
            <p class="text-[10px] text-slate-400 text-center mt-1.5">Propulsé par Groq · L'IA peut faire des erreurs</p>
        </div>
    </div>

    {{-- ── Bouton flottant ── --}}
    <button
        @click="toggleOpen()"
        class="w-14 h-14 bg-gradient-to-br from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-105 flex items-center justify-center relative"
        :aria-expanded="open.toString()"
        aria-label="Ouvrir l'assistant IA EduBot"
    >
        <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-2"/></svg>
        <svg x-show="open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        <template x-if="unread > 0">
            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center" x-text="unread > 9 ? '9+' : unread"></span>
        </template>
    </button>
</div>

<style>
.prose-chat { line-height: 1.55; }
.prose-chat p { margin: 0 0 0.35em; }
.prose-chat p:last-child { margin-bottom: 0; }
.prose-chat ul, .prose-chat ol { margin: 0.25em 0 0.35em 1.1em; padding: 0; }
.prose-chat li { margin-bottom: 0.15em; }
.prose-chat strong { font-weight: 600; }
.prose-chat code { background: rgba(0,0,0,0.08); padding: 0.1em 0.35em; border-radius: 4px; font-size: 0.85em; font-family: monospace; }
.prose-chat pre { background: rgba(0,0,0,0.08); border-radius: 8px; padding: 0.6em 0.8em; overflow-x: auto; margin: 0.4em 0; }
.prose-chat pre code { background: none; padding: 0; }
.prose-chat h1, .prose-chat h2, .prose-chat h3 { font-weight: 600; margin: 0.5em 0 0.25em; }
.prose-chat a { color: #6366f1; text-decoration: underline; }
</style>
@endauth
