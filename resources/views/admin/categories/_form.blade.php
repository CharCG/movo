@props([
    'category' => null,
    'iconOptions',
    'submitLabel',
    'cancelHref',
])

@php
    $normalizedIcon = match ($category?->icon) {
        'futsal', 'mini-soccer', 'soccer', 'sepak-bola' => 'futbol',
        'basket' => 'basketball',
        'bulutangkis', 'bulu-tangkis' => 'badminton',
        'bowling' => 'bowling-ball',
        'padel' => 'padel-ball',
        'tennis', 'tenis' => 'tennis-ball',
        'table-tennis', 'ping-pong', 'pingpong', 'tenis-meja', 'pickleball', 'tennis-paddle' => 'table-tennis-paddle-ball',
        'volley', 'voli' => 'volleyball',
        default => $category?->icon ?: 'court-sport',
    };
    $selectedIcon = old('icon', $normalizedIcon);
@endphp

<div class="space-y-5">
    <x-ui.input
        name="name"
        :label="__('admin.category_form.name_label')"
        :value="$category?->name"
        :placeholder="__('admin.category_form.name_placeholder')"
        required
    />

    <div class="flex flex-col gap-2 w-full">
        <span class="text-label text-ink">{{ __('admin.category_form.icon_label') }}</span>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
            @foreach ($iconOptions as $iconOption)
                <label class="cursor-pointer select-none">
                    <input
                        type="radio"
                        name="icon"
                        value="{{ $iconOption }}"
                        @checked($selectedIcon === $iconOption)
                        class="sr-only peer"
                    />
                    <span class="flex items-center gap-2.5 h-11 px-3 border border-border-strong bg-canvas text-body-s text-muted transition-colors duration-150 peer-hover:border-ink peer-checked:border-accent peer-checked:bg-surface peer-checked:text-ink peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">
                        <x-icons.sport :icon="$iconOption" class="w-4 h-4 shrink-0" />
                        <span class="truncate">{{ __('admin.category_form.icons.'.$iconOption) }}</span>
                    </span>
                </label>
            @endforeach
        </div>

        @error('icon')
            <p class="flex items-center gap-1.5 text-body-s text-danger">
                <x-icons.circle-exclamation class="w-3.5 h-3.5 shrink-0" />
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="flex items-center gap-3">
        <x-ui.button type="submit">
            {{ $submitLabel }}
        </x-ui.button>
        <x-ui.button variant="secondary" :href="$cancelHref">
            {{ __('nav.common.cancel') }}
        </x-ui.button>
    </div>
</div>
