@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'flash-alert font-medium text-sm text-green-600']) }}>
        {{ $status }}
    </div>
@endif
