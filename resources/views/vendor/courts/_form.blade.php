@props([
    'court' => null,
    'submitLabel',
    'cancelHref',
])

@php
    $isActiveChecked = (bool) old('is_active', $court?->is_active ?? true);
@endphp

<div class="space-y-5">
    <x-ui.input
        name="name"
        :label="__('vendor.court_form.name_label')"
        :value="$court?->name"
        :placeholder="__('vendor.court_form.name_placeholder')"
        required
    />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <x-ui.input
            name="surface_type"
            :label="__('vendor.court_form.surface_label')"
            :value="$court?->surface_type"
            :placeholder="__('vendor.court_form.surface_placeholder')"
            optional
        />

        <x-ui.input
            type="number"
            name="price_per_hour"
            min="1000"
            step="1000"
            :label="__('vendor.court_form.price_label')"
            :value="$court?->price_per_hour"
            :placeholder="__('vendor.court_form.price_placeholder')"
            input-class="tabular-nums"
            required
        />
    </div>

    <div>
        <input type="hidden" name="is_active" value="0" />
        <x-ui.checkbox
            name="is_active"
            :checked="$isActiveChecked"
            :label="__('vendor.court_form.is_active_label')"
        />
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
