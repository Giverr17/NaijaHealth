<div>
    @section('topbar')
        <x-topbar title="My Lab Results" breadcrumb="Dashboard / Lab Results" />
    @endsection

    <div class="mb-6">
        <h2 class="font-heading text-2xl font-bold text-brand-dark">My Lab Results</h2>
        <p class="text-sm text-brand-mid mt-1">Tests ordered for you and their results.</p>
    </div>

    <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Test</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Ordered By</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Date</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Status</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border text-right">Result</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-brand-border">
                    @forelse($orders as $order)
                        <tr class="hover:bg-brand-bg/30 transition-colors">
                            <td class="px-5 py-4 font-bold text-brand-dark">{{ $order->test->name }}</td>
                            <td class="px-5 py-4 text-brand-mid">Dr. {{ $order->doctor->name }}</td>
                            <td class="px-5 py-4 text-brand-mid">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="px-5 py-4"><x-lab-status-badge :status="$order->status" /></td>
                            <td class="px-5 py-4 text-right">
                                @if($order->result)
                                    <a href="{{ route('lab.results.show', $order) }}" class="bg-primary hover:bg-primary-light text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">View Result</a>
                                @else
                                    <span class="text-xs text-brand-mid italic">Awaiting result</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-brand-mid">
                                <div class="text-4xl mb-3 opacity-30">🧪</div>
                                <p class="font-semibold">No lab tests have been ordered for you yet.</p>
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
</div>
