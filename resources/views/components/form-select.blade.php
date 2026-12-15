@props([
    'name',
    'label',
    'options' => [],
    'selected' => '',
    'placeholder' => null,
])

@php
    $selectId = $attributes->get('id', $name);
    $currentValue = old($name, $selected);
@endphp

<div>
    <label for="{{ $selectId }}" class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
    </label>

    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        {{ $attributes->except('id')->merge([
            'class' => 'block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500'
        ]) }}
    >
        @if (!is_null($placeholder))
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $currentValue === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach

        {{ $slot }}
    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>