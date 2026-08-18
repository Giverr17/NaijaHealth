@extends('layouts.app')
@section('title', 'Lab Result – NaijaHealth')

@section('topbar')
    <x-topbar title="Lab Result" breadcrumb="Dashboard / Lab Results / Detail" />
@endsection

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h2 class="font-heading text-2xl font-bold text-brand-dark">{{ $order->test->name }}</h2>
            <p class="text-sm text-brand-mid mt-1">Ordered by Dr. {{ $order->doctor->name }} on {{ $order->created_at->format('M d, Y') }}</p>
        </div>
        <a href="{{ route('lab.results') }}" class="text-sm text-brand-mid hover:text-brand-dark transition-colors">← Back to Results</a>
    </div>

    <div class="max-w-3xl bg-white rounded-[14px] border border-brand-border shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between">
            <h3 class="font-heading text-lg font-bold text-brand-dark">Result</h3>
            <x-lab-status-badge :status="$order->status" />
        </div>

        @if($order->result)
            <div class="p-5 space-y-5">
                @if($order->clinical_notes)
                    <div>
                        <div class="text-xs font-semibold text-brand-mid uppercase tracking-wider mb-1">Clinical Notes</div>
                        <p class="text-sm text-brand-mid">{{ $order->clinical_notes }}</p>
                    </div>
                @endif

                <div>
                    <div class="text-xs font-semibold text-brand-mid uppercase tracking-wider mb-1">Findings</div>
                    <p class="text-sm text-brand-dark whitespace-pre-line">{{ $order->result->findings }}</p>
                </div>

                @if($order->result->result_file)
                    <div>
                        <div class="text-xs font-semibold text-brand-mid uppercase tracking-wider mb-1">Attachment</div>
                        <a href="{{ Storage::disk('public')->url(str_replace('public/', '', $order->result->result_file)) }}" target="_blank"
                            class="inline-flex items-center gap-2 bg-brand-bg3 hover:bg-brand-bg2 text-primary px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                            📄 Download Result File
                        </a>
                    </div>
                @endif

                <div class="pt-4 border-t border-brand-border text-xs text-brand-mid">
                    Result recorded by {{ $order->result->technician->name }} on {{ $order->result->created_at->format('M d, Y • h:i A') }}
                </div>
            </div>
        @else
            <div class="p-12 text-center text-brand-mid">
                <div class="text-4xl mb-3 opacity-30">⏳</div>
                <p class="font-semibold">The result for this test is not ready yet.</p>
            </div>
        @endif
    </div>
@endsection
