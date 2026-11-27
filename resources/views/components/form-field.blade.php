@props(['label', 'name', 'type' => 'text', 'required' => false, 'value' => null, 'hint' => null])

@php
    $inputId = $name;
    $hasError = $errors->has($name);
@endphp

<div {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    <label for="{{ $inputId }}" class="block text-sm font-medium text-slate-800">
        {{ $label }}
        @if ($required)
            <span class="text-red-600" aria-hidden="true">*</span>
        @endif
    </label>

    @if (isset($control))
        {{ $control }}
    @else
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $inputId }}"
            value="{{ old($name, $value) }}"
            @class([
                'block min-h-11 w-full rounded-lg border bg-white px-3 py-2.5 text-base text-slate-900 shadow-sm transition focus:outline-none focus:ring-2 sm:text-sm',
                'border-red-400 focus:border-red-500 focus:ring-red-100' => $hasError,
                'border-slate-300 focus:border-indigo-500 focus:ring-indigo-100' => ! $hasError,
            ])
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if ($hasError) aria-describedby="{{ $inputId }}-error" @endif
            @if ($required) required @endif
        />
    @endif

    @if ($hasError)
        <p class="text-sm font-medium text-red-600" id="{{ $inputId }}-error">{{ $errors->first($name) }}</p>
    @elseif ($hint)
        <p class="text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>