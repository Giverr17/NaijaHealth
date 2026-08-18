{{-- resources/views/livewire/consultations/consultation-thread.blade.php --}}

{{-- wire:poll.3s: re-queries the DB every 3 seconds as a guaranteed fallback.
     Echo listener (below) triggers an immediate $refresh() when Reverb is running,
     so users with WebSockets get instant updates; everyone else gets updates within 3s. --}}
<div wire:poll.3s>
    {{-- Include emoji-picker-element web component --}}
    <script type="module" src="https://cdn.jsdelivr.net/npm/emoji-picker-element@^1/index.js"></script>

    {{-- Chat messages area --}}
    <div class="flex flex-col gap-3 p-3 md:p-5 h-[60vh] md:h-[420px] overflow-y-auto bg-brand-bg"
         id="chat-messages">

        @foreach($messages as $msg)
            @php $isMine = $msg->sender_id === auth()->id(); @endphp
            <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[85%] md:max-w-[70%]">

                    {{-- Sender name on received messages --}}
                    @unless($isMine)
                        <div class="text-xs font-semibold text-brand-mid mb-1 ml-1">
                            {{ $msg->sender->name }}
                        </div>
                    @endunless

                    <div class="px-4 py-2.5 rounded-xl text-sm leading-relaxed
                        {{ $isMine
                            ? 'bg-primary text-white rounded-br-sm'
                            : 'bg-white border border-brand-border text-brand-dark rounded-bl-sm' }}">
                        @if($msg->attachment_path)
                            <div class="mb-2">
                                <a href="{{ Storage::url($msg->attachment_path) }}" target="_blank">
                                    <img src="{{ Storage::url($msg->attachment_path) }}" alt="Attachment" class="rounded-lg max-w-full h-auto max-h-48 object-cover">
                                </a>
                            </div>
                        @endif
                        {{ $msg->message }}
                    </div>

                    <div class="text-[10px] text-brand-mid mt-1
                        {{ $isMine ? 'text-right' : 'text-left' }} px-1 flex items-center {{ $isMine ? 'justify-end' : '' }} gap-1">
                        {{ $msg->created_at->format('g:i A') }}
                        @if($isMine)
                            <span class="{{ $msg->is_read ? 'text-blue-500 font-bold' : 'text-gray-400 font-bold' }} tracking-tighter">
                                {{ $msg->is_read ? '✓✓' : '✓' }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Doctor: Request access to full history if not yet granted --}}
    @if($canAccess === false)
        <div class="border-t border-amber-200 bg-amber-50 px-4 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-amber-800 text-xs">
                <span>🔒</span>
                <span>You do not have access to this patient's full medical history outside this consultation.</span>
            </div>
            <a href="{{ route('records.request', $consultation->patient) }}" wire:navigate
               class="shrink-0 border border-amber-400 text-amber-800 hover:bg-amber-100 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors whitespace-nowrap">
                Request Full Access
            </a>
        </div>
    @elseif($canAccess === true)
        <div class="border-t border-green-200 bg-green-50 px-4 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-green-800 text-xs">
                <span>✅</span>
                <span>You have access to this patient's full medical history.</span>
            </div>
            <a href="{{ route('records.view', $consultation->patient) }}" wire:navigate
               class="shrink-0 border border-green-400 text-green-800 hover:bg-green-100 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors whitespace-nowrap">
                View Full History
            </a>
        </div>
    @endif

    {{-- Message input --}}

    <div class="border-t border-brand-border bg-white p-4">
        {{-- Attachment Preview --}}
        @if ($attachment)
            <div class="mb-3 relative inline-block">
                <img src="{{ $attachment->temporaryUrl() }}" class="h-16 w-auto rounded-lg border border-brand-border shadow-sm">
                <button wire:click="$set('attachment', null)" class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs shadow transition-colors">✕</button>
            </div>
        @endif
        @error('attachment') <span class="text-red-500 text-xs block mb-2">{{ $message }}</span> @enderror

        <div class="flex flex-wrap sm:flex-nowrap gap-3 items-center"
             x-data="{
                 showEmojis: false,
                 init() {
                     // Restore draft from localStorage if it exists
                     const savedMessage = localStorage.getItem('consultation_draft_{{ $consultation->id }}');
                     if (savedMessage) {
                         $wire.set('newMessage', savedMessage);
                     }

                     // Watch for changes in Livewire's newMessage property to clear or sync draft
                     this.$watch('$wire.newMessage', value => {
                         if (!value) {
                             localStorage.removeItem('consultation_draft_{{ $consultation->id }}');
                         } else {
                             localStorage.setItem('consultation_draft_{{ $consultation->id }}', value);
                         }
                     });
                 }
             }">
            <div class="flex items-center gap-3">
                {{-- File Attachment Button --}}
                <input type="file" wire:model="attachment" id="attachment-input" class="hidden" accept="image/*">
                <button onclick="document.getElementById('attachment-input').click()" type="button" class="text-brand-mid hover:text-primary transition-colors text-xl" title="Attach Image">
                    📎
                </button>
                <div wire:loading wire:target="attachment" class="text-xs text-brand-mid absolute -top-4">Uploading...</div>

                {{-- Emoji Button --}}
                <div class="relative">
                    <button @click="showEmojis = !showEmojis" type="button" class="text-brand-mid hover:text-primary transition-colors text-xl" title="Add Emoji">
                        😀
                    </button>
                    <div x-show="showEmojis" @click.away="showEmojis = false" style="display: none;" class="absolute bottom-12 left-0 sm:-top-80 sm:left-0 z-50 shadow-xl rounded-lg">
                        <emoji-picker @emoji-click="$wire.set('newMessage', $wire.newMessage + $event.detail.unicode); showEmojis = false"></emoji-picker>
                    </div>
                </div>
            </div>

            <div class="flex flex-1 w-full sm:w-auto gap-2">
                {{-- Text Input --}}
                <input
                    wire:model="newMessage"
                    wire:keydown.enter="sendMessage"
                    x-on:keydown.enter="localStorage.removeItem('consultation_draft_{{ $consultation->id }}')"
                    x-on:input="localStorage.setItem('consultation_draft_{{ $consultation->id }}', $el.value)"
                    type="text"
                    placeholder="Type your message…"
                    class="flex-1 px-3.5 py-2.5 border border-brand-border rounded-lg
                           text-sm focus:outline-none focus:ring-2 focus:ring-primary/20
                           focus:border-primary transition-colors font-sans w-full"/>

                {{-- Send Button --}}
                <button
                    wire:click="sendMessage"
                    x-on:click="localStorage.removeItem('consultation_draft_{{ $consultation->id }}')"
                    wire:loading.attr="disabled"
                    class="bg-primary hover:bg-primary-light text-white px-4 py-2.5
                           rounded-lg text-sm font-semibold transition-colors
                           flex items-center gap-2 whitespace-nowrap">
                    <span wire:loading.remove wire:target="sendMessage" class="hidden sm:inline">Send</span>
                    <span wire:loading.remove wire:target="sendMessage" class="sm:hidden">➤</span>
                    <span wire:loading wire:target="sendMessage">...</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            const chatEl = document.getElementById('chat-messages');

            // Scroll to the very bottom
            function scrollToBottom() {
                if (chatEl) {
                    chatEl.scrollTop = chatEl.scrollHeight;
                }
            }

            // Scroll on initial page load
            scrollToBottom();

            // When YOU send a message (triggered by Livewire's dispatch('messageSent'))
            window.addEventListener('messageSent', () => {
                setTimeout(scrollToBottom, 50);
            });

            // Reliable auto-scroll for incoming messages (via polling or Echo).
            // Watches the chat container for new elements being added.
            if (chatEl) {
                const observer = new MutationObserver((mutations) => {
                    for (let mutation of mutations) {
                        if (mutation.addedNodes.length > 0) {
                            scrollToBottom();
                            break;
                        }
                    }
                });
                // Only observe direct children additions to avoid triggering on minor text changes
                observer.observe(chatEl, { childList: true });
            }

            // Echo: if Reverb is running, trigger an immediate Livewire refresh
            if (typeof window.Echo !== 'undefined') {
                window.Echo.private('consultation.{{ $consultation->id }}')
                    .listen('.message.sent', () => {
                        var wireEl = document.querySelector('[wire\\:id]');
                        if (wireEl) {
                            var component = Livewire.find(wireEl.getAttribute('wire:id'));
                            if (component) component.$refresh();
                        }
                    });
            }
        });
    </script>
</div>