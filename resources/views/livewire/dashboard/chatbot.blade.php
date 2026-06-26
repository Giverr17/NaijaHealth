<div
    x-data="{
        isStreaming: false,

        init() {
            this.scrollBottom();

            // Restore chatbot draft from localStorage if it exists
            const savedMessage = localStorage.getItem('chatbot_draft');
            if (savedMessage) {
                $wire.set('message', savedMessage);
                this.$nextTick(() => {
                    const textarea = this.$el.querySelector('textarea');
                    if (textarea) {
                        textarea.style.height = 'auto';
                        textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
                    }
                });
            }

            // Watch for changes in Livewire's message property to clear localStorage if it's cleared
            this.$watch('$wire.message', value => {
                if (!value) {
                    localStorage.removeItem('chatbot_draft');
                }
            });

            // Listen for Livewire stream-done event
            $wire.on('stream-done', () => {
                this.isStreaming = false;
                this.scrollBottom();
            });

            // Listen for scroll-bottom event
            $wire.on('scroll-bottom', () => {
                this.scrollBottom();
            });
        },

        scrollBottom() {
            this.$nextTick(() => {
                const el = this.$refs.messages;
                if (el) el.scrollTop = el.scrollHeight;
            });
        }
    }"
    class="flex flex-col"
>

    {{-- ── DISCLAIMER ───────────────────────────────────────────── --}}
    <div class="bg-orange-50 border-l-4 border-orange-400 px-4 py-3
                text-xs text-orange-800 rounded-r-lg mb-4 flex items-start gap-2">
        <span class="text-base flex-shrink-0">⚠️</span>
        <span>
            <strong>Medical Disclaimer:</strong>
            NaijaHealth AI provides general health information only.
            It is <strong>not</strong> a substitute for professional medical advice,
            diagnosis, or treatment. For emergencies, go to your nearest hospital immediately.
        </span>
    </div>

    {{-- ── CHAT CARD ────────────────────────────────────────────── --}}
    <div class="bg-white rounded-[16px] border border-brand-border
                overflow-hidden shadow-sm flex flex-col"
         style="height: 620px;">

        {{-- ── HEADER ──────────────────────────────────────────── --}}
        <div class="bg-gradient-to-r from-primary to-primary-light
                    px-5 py-3.5 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-3">
                {{-- AI Avatar --}}
                <div class="relative">
                    <div class="w-10 h-10 rounded-full bg-white/20
                                flex items-center justify-center text-xl">
                        🤖
                    </div>
                    {{-- Online pulse dot --}}
                    <span class="absolute bottom-0 right-0 w-3 h-3
                                 bg-green-400 rounded-full border-2 border-primary
                                 animate-pulse"></span>
                </div>
                <div>
                    <h3 class="font-heading text-white font-semibold text-sm">
                        NaijaHealth AI
                    </h3>
                    <p class="text-green-300 text-[11px] flex items-center gap-1">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full
                                     inline-block"></span>
                        Always available for support
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                {{-- Clear history button --}}
                @if(count($history) > 0)
                    <button
                        wire:click="clearHistory"
                        wire:confirm="Clear all chat history?"
                        class="text-white/60 hover:text-white text-[11px]
                               font-medium px-2.5 py-1.5 rounded-lg
                               hover:bg-white/10 transition-colors">
                        Clear
                    </button>
                @endif

                {{-- Language select --}}
                <select
                    onchange="switchLanguage(this.value)"
                    class="px-3 py-1.5 bg-white/15 text-white text-[11px]
                           border border-white/20 rounded-lg focus:outline-none
                           focus:ring-1 focus:ring-white/40 backdrop-blur-sm
                           cursor-pointer">
                    <option value="en"  class="text-brand-dark"
                        {{ session('language','en') === 'en'  ? 'selected' : '' }}>
                        🇬🇧 English
                    </option>
                    <option value="pcm" class="text-brand-dark"
                        {{ session('language') === 'pcm' ? 'selected' : '' }}>
                        🇳🇬 Pidgin
                    </option>
                    <option value="yo"  class="text-brand-dark"
                        {{ session('language') === 'yo'  ? 'selected' : '' }}>
                        Yorùbá
                    </option>
                    <option value="ha"  class="text-brand-dark"
                        {{ session('language') === 'ha'  ? 'selected' : '' }}>
                        Hausa
                    </option>
                    <option value="ig"  class="text-brand-dark"
                        {{ session('language') === 'ig'  ? 'selected' : '' }}>
                        Igbo
                    </option>
                </select>
            </div>
        </div>

        {{-- ── MESSAGES AREA ────────────────────────────────────── --}}
        <div
            x-ref="messages"
            class="flex-1 overflow-y-auto flex flex-col gap-4 p-5
                   bg-brand-bg scroll-smooth"
        >

            {{-- Empty state --}}
            @if(count($history) === 0)
                <div class="flex flex-col items-center justify-center
                            h-full text-center px-8">
                    <div class="w-16 h-16 rounded-2xl bg-primary/10
                                flex items-center justify-center text-3xl mb-4">
                        🩺
                    </div>
                    <h3 class="font-heading text-lg text-brand-dark mb-2">
                        How are you feeling today?
                    </h3>
                    <p class="text-sm text-brand-mid leading-relaxed max-w-xs">
                        Describe your symptoms and I will help you understand
                        what might be going on and whether you need to see a doctor.
                    </p>
                </div>
            @endif

            {{-- Message history --}}
            @foreach($history as $index => $msg)
                @php $isMine = $msg['role'] === 'user'; @endphp

                <div class="flex flex-col {{ $isMine ? 'items-end' : 'items-start' }}
                            animate-[fadeSlideIn_0.2s_ease_forwards]">

                    {{-- AI label --}}
                    @unless($isMine)
                        <div class="flex items-center gap-1.5 mb-1.5 ml-1">
                            <div class="w-5 h-5 rounded-full bg-primary/10
                                        flex items-center justify-center text-[10px]">
                                🤖
                            </div>
                            <span class="text-[11px] font-semibold text-brand-mid">
                                NaijaHealth AI
                            </span>
                        </div>
                    @endunless

                    {{-- Message bubble --}}
                    <div class="max-w-[78%]">
                        <div class="px-4 py-3 text-sm leading-relaxed break-words
                            {{ $isMine
                                ? 'bg-primary text-white rounded-2xl rounded-br-sm shadow-sm'
                                : 'bg-white border border-brand-border text-brand-dark rounded-2xl rounded-bl-sm shadow-sm' }}">

                            {{-- Streamed message gets special treatment --}}
                            @if(!$isMine && $loop->last && $thinking === false)
                                {{-- Last AI message — show with streaming target --}}
                                <span>{{ $msg['message'] }}</span>
                            @else
                                {!! nl2br(e($msg['message'])) !!}
                            @endif

                        </div>

                        {{-- Timestamp --}}
                        <div class="text-[10px] text-brand-mid mt-1 px-1
                            {{ $isMine ? 'text-right' : 'text-left' }}">
                            {{ \Carbon\Carbon::parse($msg['created_at'])->format('g:i A') }}
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- ── STREAMING BUBBLE ─────────────────────────────── --}}
            {{-- This is the live typing bubble during streaming --}}
            @if($thinking)
                <div class="flex flex-col items-start
                            animate-[fadeSlideIn_0.2s_ease_forwards]">
                    <div class="flex items-center gap-1.5 mb-1.5 ml-1">
                        <div class="w-5 h-5 rounded-full bg-primary/10
                                    flex items-center justify-center text-[10px]">
                            🤖
                        </div>
                        <span class="text-[11px] font-semibold text-brand-mid">
                            NaijaHealth AI
                        </span>
                    </div>

                    <div class="max-w-[78%]">
                        <div class="bg-white border border-brand-border
                                    rounded-2xl rounded-bl-sm shadow-sm
                                    px-4 py-3 text-sm text-brand-dark
                                    leading-relaxed min-w-[120px]">

                            {{-- Streaming target — Livewire stream() appends here --}}
                            <span wire:stream="streaming-response"></span>

                            {{-- Blinking cursor at end of stream --}}
                            <span class="inline-block w-0.5 h-4 bg-primary
                                         ml-0.5 align-middle
                                         animate-[blink_0.8s_ease_infinite]">
                            </span>
                        </div>
                    </div>
                </div>
            @endif

        </div>

        {{-- ── QUICK PROMPTS ────────────────────────────────────── --}}
        @if(count($history) === 0)
            <div class="px-5 py-3 border-t border-brand-border
                        bg-brand-bg flex gap-2 flex-wrap flex-shrink-0">
                <span class="text-[11px] text-brand-mid font-medium
                             self-center mr-1">
                    Try asking:
                </span>
                @foreach([
                    'I have fever and headache',
                    'My chest is paining me',
                    'How do I prevent malaria?',
                    'I am pregnant — what should I eat?',
                    'My child is not eating well',
                ] as $prompt)
                    <button
                        wire:click="usePrompt('{{ $prompt }}')"
                        class="bg-white border border-brand-border text-primary
                               text-[11px] font-semibold px-3 py-1.5 rounded-full
                               hover:bg-brand-bg3 hover:border-primary
                               transition-all duration-150">
                        {{ $prompt }}
                    </button>
                @endforeach
            </div>
        @endif

        {{-- ── INPUT AREA ──────────────────────────────────────── --}}
        <div class="border-t border-brand-border bg-white flex-shrink-0">
            <form wire:submit="sendMessage" x-on:submit="localStorage.removeItem('chatbot_draft')" class="p-4 flex gap-3 items-end">

                {{-- Input wrapper --}}
                <div class="flex-1 relative">
                    <textarea
                        wire:model="message"
                        x-on:keydown.enter.prevent="
                            if (!event.shiftKey) {
                                localStorage.removeItem('chatbot_draft');
                                $wire.sendMessage();
                            }
                        "
                        placeholder="Describe your symptoms… (Enter to send)"
                        rows="1"
                        x-on:input="
                            localStorage.setItem('chatbot_draft', $el.value);
                            $el.style.height = 'auto';
                            $el.style.height = Math.min($el.scrollHeight, 120) + 'px'
                        "
                        class="w-full px-4 py-3 border border-brand-border
                               rounded-xl text-sm bg-brand-bg resize-none
                               focus:outline-none focus:ring-2 focus:ring-primary/20
                               focus:border-primary transition-colors font-sans
                               leading-relaxed max-h-[120px] overflow-y-auto"
                        style="height: 46px;"
                        :disabled="$wire.thinking"
                    ></textarea>
                </div>

                {{-- Send button --}}
                <button
                    type="submit"
                    :disabled="$wire.thinking || $wire.message.trim() === ''"
                    class="w-11 h-11 rounded-xl flex items-center justify-center
                           flex-shrink-0 transition-all duration-150 shadow-sm
                           bg-accent hover:bg-accent-dark text-white
                           disabled:opacity-40 disabled:cursor-not-allowed
                           disabled:shadow-none">

                    {{-- Loading spinner during stream --}}
                    <span wire:loading wire:target="sendMessage">
                        <svg class="w-5 h-5 animate-spin" fill="none"
                             viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor"
                                  d="M4 12a8 8 0 018-8v8H4z"/>
                        </svg>
                    </span>

                    {{-- Send icon --}}
                    <span wire:loading.remove wire:target="sendMessage">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </span>
                </button>

            </form>

            {{-- Shift+Enter hint --}}
            <div class="px-5 pb-3 text-[10px] text-brand-mid">
                Press <kbd class="px-1.5 py-0.5 bg-brand-bg border border-brand-border
                rounded text-[10px] font-mono">Enter</kbd> to send ·
                <kbd class="px-1.5 py-0.5 bg-brand-bg border border-brand-border
                rounded text-[10px] font-mono">Shift+Enter</kbd> for new line
            </div>
        </div>

    </div>

    {{-- ── ANIMATIONS ──────────────────────────────────────────── --}}
    <style>
        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0; }
        }
    </style>

</div>