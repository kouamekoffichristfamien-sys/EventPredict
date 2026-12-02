@props([
    'name',
    'id' => null,
    'type' => 'text',
    'placeholder' => '',
    'icon' => 'user',
    'autocomplete' => 'off',
    'value' => '',
    'error' => null,
    'password' => false,
])

@php $id = $id ?? $name; @endphp

<div class="ep-sw-field">
    <div class="ep-sw-control {{ $error ? 'has-error' : '' }}" @if ($password) x-data="{ show: false }" @endif>
        <svg class="ep-sw-ico ep-sw-ico--lead" aria-hidden="true"><use href="#i-{{ $icon }}"/></svg>

        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if ($password) :type="show ? 'text' : 'password'" @endif
            value="{{ $password ? '' : $value }}"
            placeholder="{{ $placeholder }}"
            aria-label="{{ $placeholder }}"
            autocomplete="{{ $autocomplete }}"
            @if ($error) aria-invalid="true" @endif
            {{ $attributes->merge(['class' => 'ep-sw-input']) }}
        >

        @if ($password)
            <button type="button" class="ep-sw-eye" @click="show = !show"
                    :aria-label="show ? 'Masquer le mot de passe' : 'Afficher le mot de passe'">
                <svg class="ep-sw-ico" x-show="!show" aria-hidden="true"><use href="#i-eye-off"/></svg>
                <svg class="ep-sw-ico" x-show="show" x-cloak aria-hidden="true"><use href="#i-eye"/></svg>
            </button>
        @endif
    </div>

    @if ($error)
        <span class="ep-sw-error">{{ $error }}</span>
    @endif
</div>
