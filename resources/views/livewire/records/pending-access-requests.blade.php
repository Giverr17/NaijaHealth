<div>
    @section('topbar')
        <x-topbar title="Access Requests" breadcrumb="Records / Access Requests" />
    @endsection

    <div class="mb-6">
        <h2 class="font-heading text-2xl font-bold text-brand-dark">Medical Record Access Requests</h2>
        <p class="text-sm text-brand-mid mt-1">Review and respond to doctors requesting access to your medical history.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pending Requests --}}
    <div class="mb-8">
        <h3 class="text-sm font-bold text-brand-dark uppercase tracking-wide mb-3">
            Pending Requests
            @if($pending->isNotEmpty())
                <span class="ml-2 inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white text-[10px] font-bold">{{ $pending->count() }}</span>
            @endif
        </h3>

        @if($pending->isEmpty())
            <div class="bg-white rounded-[14px] border border-brand-border p-8 text-center shadow-sm">
                <div class="text-4xl mb-3 opacity-30">✅</div>
                <p class="font-semibold text-brand-dark">No pending access requests.</p>
                <p class="text-sm text-brand-mid mt-1">You're all caught up.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($pending as $request)
                    <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-xl shrink-0">👨‍⚕️</div>
                                <div>
                                    <p class="font-bold text-brand-dark">Dr. {{ $request->requester->name }}</p>
                                    <p class="text-xs text-brand-mid mt-0.5">
                                        📍 {{ $request->doctor_state ?? $request->requester->state ?? 'State not specified' }}
                                        &nbsp;·&nbsp; Requested {{ $request->created_at->diffForHumans() }}
                                    </p>
                                    @if($request->reason)
                                        <div class="mt-3 bg-brand-bg3/50 rounded-lg p-3 text-xs text-brand-dark leading-relaxed border border-brand-border">
                                            <span class="font-semibold text-brand-mid block mb-1">Reason:</span>
                                            {{ $request->reason }}
                                        </div>
                                    @endif
                                    <p class="text-[11px] text-amber-700 mt-2 flex items-center gap-1">
                                        <span>⏱</span> Access will expire automatically 48 hours after approval.
                                    </p>
                                </div>
                            </div>
                            <div class="flex gap-2 shrink-0">
                                <button wire:click="approve({{ $request->id }})"
                                        wire:confirm="Grant Dr. {{ $request->requester->name }} access to your records for 48 hours?"
                                        class="bg-primary hover:bg-primary-light text-white px-4 py-2 rounded-lg text-xs font-semibold transition-colors">
                                    <span wire:loading.remove wire:target="approve({{ $request->id }})">✓ Approve</span>
                                    <span wire:loading wire:target="approve({{ $request->id }})">…</span>
                                </button>
                                <button wire:click="deny({{ $request->id }})"
                                        wire:confirm="Deny Dr. {{ $request->requester->name }}'s request?"
                                        class="border border-brand-border hover:bg-brand-bg3 text-brand-dark px-4 py-2 rounded-lg text-xs font-semibold transition-colors">
                                    <span wire:loading.remove wire:target="deny({{ $request->id }})">✕ Deny</span>
                                    <span wire:loading wire:target="deny({{ $request->id }})">…</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Recent History --}}
    @if($history->isNotEmpty())
        <div>
            <h3 class="text-sm font-bold text-brand-dark uppercase tracking-wide mb-3">Recent History</h3>
            <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
                <ul class="divide-y divide-brand-border">
                    @foreach($history as $request)
                        <li class="px-5 py-3.5 flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-brand-dark">Dr. {{ $request->requester->name }}</p>
                                <p class="text-xs text-brand-mid mt-0.5">{{ $request->responded_at?->format('M d, Y') ?? '—' }}</p>
                            </div>
                            <div>
                                @if($request->status->value === 'approved')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-green-50 text-green-700 border border-green-200 rounded-full text-xs font-semibold">✅ Approved</span>
                                @elseif($request->status->value === 'denied')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-50 text-red-700 border border-red-200 rounded-full text-xs font-semibold">❌ Denied</span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 text-gray-600 border border-gray-200 rounded-full text-xs font-semibold">⏰ Expired</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
