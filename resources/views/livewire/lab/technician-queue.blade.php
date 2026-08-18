<div>
    @section('topbar')
        <x-topbar title="Test Queue" breadcrumb="Laboratory / Queue" />
    @endsection

    @if($isPending)
        <div class="max-w-md mx-auto my-16 text-center bg-white p-8 rounded-[14px] border border-brand-border shadow-sm">
            <div class="w-16 h-16 bg-amber-50 rounded-full flex items-center justify-center text-3xl mx-auto mb-4 border border-amber-200">
                ⏳
            </div>
            <h2 class="font-heading text-xl font-bold text-brand-dark">Account Pending Verification</h2>
            <p class="text-sm text-brand-mid mt-2 leading-relaxed">
                Your lab technician account is awaiting review and verification by an administrator or verified doctor.
            </p>
            <div class="my-5 bg-brand-bg3/50 px-4 py-3 rounded-lg border border-brand-border text-xs text-brand-dark flex flex-col gap-1.5">
                <span class="block font-semibold text-brand-mid">State of Practice:</span>
                <span class="font-bold text-sm text-primary">📍 {{ auth()->user()->labTechnicianProfile->state }}</span>
            </div>
            <p class="text-xs text-brand-mid">You will have access to the active lab queue once verified.</p>
            <div class="mt-6 pt-4 border-t border-brand-border">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full bg-brand-bg3 hover:bg-brand-border text-brand-dark px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                        🚪 Sign Out
                    </button>
                </form>
            </div>
        </div>
    @else
        <div class="mb-6">
            <h2 class="font-heading text-2xl font-bold text-brand-dark">Laboratory Queue</h2>
            <p class="text-sm text-brand-mid mt-1">Process incoming test orders and upload results.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">{{ session('success') }}</div>
        @endif

        @if(session('warning'))
            <div class="bg-amber-50 border border-amber-300 text-amber-800 px-4 py-4 rounded-lg mb-6 flex items-start gap-3">
                <span class="text-xl shrink-0">⚠️</span>
                <div>
                    <p class="font-semibold text-sm">Account Pending Verification</p>
                    <p class="text-xs mt-0.5">{{ session('warning') }}</p>
                </div>
            </div>
        @endif


        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-sm border-l-4 border-l-orange-500">
                <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Pending</div>
                <div class="font-heading text-3xl font-bold text-brand-dark">{{ $stats['pending'] }}</div>
            </div>
            <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-sm border-l-4 border-l-blue-500">
                <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Processing</div>
                <div class="font-heading text-3xl font-bold text-brand-dark">{{ $stats['processing'] }}</div>
            </div>
            <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-sm border-l-4 border-l-green-500">
                <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Completed</div>
                <div class="font-heading text-3xl font-bold text-brand-dark">{{ $stats['completed'] }}</div>
            </div>
        </div>

        {{-- Filter --}}
        <div class="bg-white p-4 rounded-[14px] border border-brand-border mb-5 shadow-sm flex flex-col md:flex-row gap-4">
            <select wire:model.live="statusFilter" class="w-full md:w-56 px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                <option value="">Active Queue (Pending & Processing)</option>
                @foreach(\App\Enums\LabOrderStatus::options() as $opt)
                    <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                @endforeach
            </select>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Test</th>
                            <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Patient</th>
                            <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Ordered By</th>
                            <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Status</th>
                            <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-brand-border">
                        @forelse($orders as $order)
                            <tr class="hover:bg-brand-bg/30 transition-colors">
                                <td class="px-5 py-4">
                                    <span class="font-bold text-brand-dark block">{{ $order->test->name }}</span>
                                    <span class="text-xs text-brand-mid">{{ $order->created_at->format('M d, Y') }}</span>
                                </td>
                                <td class="px-5 py-4 font-medium text-brand-dark">{{ $order->patient->name }}</td>
                                <td class="px-5 py-4 text-brand-mid">{{ $order->doctor->name }}</td>
                                <td class="px-5 py-4"><x-lab-status-badge :status="$order->status" /></td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        @if($order->status === \App\Enums\LabOrderStatus::Pending)
                                            <button wire:click="startProcessing({{ $order->id }})" class="border border-brand-border text-brand-dark hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Start</button>
                                            <a href="{{ route('lab.upload', $order) }}" class="bg-primary hover:bg-primary-light text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Upload Result</a>
                                        @elseif($order->status === \App\Enums\LabOrderStatus::Processing)
                                            <a href="{{ route('lab.upload', $order) }}" class="bg-primary hover:bg-primary-light text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Upload Result</a>
                                        @else
                                            <span class="text-xs text-brand-mid italic">{{ $order->status->label() }}</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-brand-mid">
                                    <div class="text-4xl mb-3 opacity-30">🧪</div>
                                    <p class="font-semibold">No orders in this view.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())
                <div class="px-5 py-4 border-t border-brand-border bg-brand-bg/20">{{ $orders->links() }}</div>
            @endif
        </div>
    @endif
</div>

