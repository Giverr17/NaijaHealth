<div>
    @section('topbar')
        <x-topbar title="Pending Lab Technicians" breadcrumb="Laboratory / Verify Technicians" />
    @endsection

    <div class="mb-6">
        <h2 class="font-heading text-2xl font-bold text-brand-dark">Pending Lab Technician Verifications</h2>
        <p class="text-sm text-brand-mid mt-1">Review and verify lab technicians awaiting approval.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Technician</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Email</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">State</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Registered</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-brand-border">
                    @forelse($pending as $profile)
                        <tr class="hover:bg-brand-bg/30 transition-colors">
                            <td class="px-5 py-4">
                                <span class="font-bold text-brand-dark block">{{ $profile->user->name }}</span>
                                <span class="text-xs text-brand-mid">Lab Technician</span>
                            </td>
                            <td class="px-5 py-4 text-brand-mid">{{ $profile->user->email }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-xs font-semibold">
                                    📍 {{ $profile->state }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-brand-mid text-xs">{{ $profile->created_at->format('M d, Y') }}</td>
                            <td class="px-5 py-4 text-right">
                                <button wire:click="verify({{ $profile->id }})"
                                        wire:confirm="Verify {{ $profile->user->name }} as a lab technician?"
                                        class="bg-primary hover:bg-primary-light text-white px-4 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                                    <span wire:loading.remove wire:target="verify({{ $profile->id }})">✓ Verify</span>
                                    <span wire:loading wire:target="verify({{ $profile->id }})">Verifying...</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-brand-mid">
                                <div class="text-4xl mb-3 opacity-30">🧪</div>
                                <p class="font-semibold">No pending technician verifications.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
