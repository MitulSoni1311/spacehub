@props(['except' => ['conflict']])

@php
    $messages = collect($errors->getMessages())
        ->except($except)
        ->flatten()
        ->unique()
        ->values();
@endphp

@if ($messages->isNotEmpty())
    <div
        {{ $attributes->merge(['class' => 'rounded-lg border border-red-200 bg-red-50/80 px-4 py-3 text-sm text-red-900']) }}
        role="alert"
        aria-live="polite"
    >
        <p class="font-semibold text-red-950">Please fix the following:</p>
        <ul class="mt-2 space-y-1 pl-5 text-red-800 marker:text-red-400">
            @foreach ($messages as $message)
                <li class="list-disc">{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif