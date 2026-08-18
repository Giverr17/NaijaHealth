@props(['status'])

@php
    use App\Enums\LabOrderStatus;

    $classes = match ($status) {
        LabOrderStatus::Pending    => 'bg-orange-100 text-orange-700',
        LabOrderStatus::Processing => 'bg-blue-100 text-blue-700',
        LabOrderStatus::Completed  => 'bg-green-100 text-green-700',
        LabOrderStatus::Cancelled  => 'bg-red-100 text-red-700',
    };
@endphp

<span {{ $attributes->merge(['class' => "px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {$classes}"]) }}>
    {{ $status->label() }}
</span>
