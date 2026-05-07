@props([
    'name',
    'id' => null,
    'value' => '',
    'placeholder' => '0',
    'required' => false,
    'class' => ''
])

<div x-data="{ 
    raw: '{{ old($name, $value) }}',
    display: '',
    format(val) {
        if (!val) return '';
        let num = val.toString().replace(/\D/g, '');
        return num.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    },
    updateDisplay(val) {
        this.display = this.format(val);
        this.raw = val.toString().replace(/\D/g, '');
    },
    init() {
        this.updateDisplay(this.raw);
    }
}" 
x-modelable="raw"
class="relative w-full"
{{ $attributes->whereStartsWith('x-') }}
>
    <input 
        type="text" 
        x-model="display"
        @input="updateDisplay($event.target.value)"
        id="{{ $id ?? $name }}_display"
        class="{{ $class }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
    >
    <input type="hidden" name="{{ $name }}" x-model="raw" id="{{ $id ?? $name }}">
</div>
