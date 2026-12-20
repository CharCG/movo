@props([
    'venue' => null,
    'sportCategories',
    'submitLabel',
    'cancelHref',
])

@php
    $openValue = old('open_time', $venue ? substr($venue->open_time, 0, 5) : '08:00');
    $closeValue = old('close_time', $venue ? substr($venue->close_time, 0, 5) : '23:00');
    $coverUrl = $venue?->coverUrl();
@endphp

<div class="space-y-5">
    <x-ui.input
        name="name"
        :label="__('vendor.venue_form.name_label')"
        :value="$venue?->name"
        :placeholder="__('vendor.venue_form.name_placeholder')"
        required
    />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="flex flex-col gap-2 w-full">
            <label for="sport_category_id" class="text-label text-ink">
                {{ __('vendor.venue_form.sport_label') }}
            </label>
            <div class="relative flex items-center">
                <select
                    id="sport_category_id"
                    name="sport_category_id"
                    required
                    class="appearance-none bg-none h-11 w-full border pl-4 pr-10 text-body-m bg-canvas text-ink focus:ring-0 transition-colors duration-150 {{ $errors->has('sport_category_id') ? 'border-danger focus:border-danger focus:outline focus:outline-1 focus:outline-danger' : 'border-border-strong hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent' }}"
                >
                    <option value="">{{ __('vendor.venue_form.sport_placeholder') }}</option>
                    @foreach ($sportCategories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('sport_category_id', $venue?->sport_category_id) === $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <span class="pointer-events-none absolute right-4 text-muted flex items-center">
                    <x-icons.chevron-down class="w-3.5 h-3.5" />
                </span>
            </div>
            @error('sport_category_id')
                <p class="flex items-center gap-1.5 text-body-s text-danger">
                    <x-icons.circle-exclamation class="w-3.5 h-3.5 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <x-ui.input
            name="city"
            :label="__('vendor.venue_form.city_label')"
            :value="$venue?->city"
            :placeholder="__('vendor.venue_form.city_placeholder')"
            required
        />
    </div>

    <div class="flex flex-col gap-2 w-full">
        <label for="address" class="text-label text-ink">
            {{ __('vendor.venue_form.address_label') }}
        </label>
        <textarea
            id="address"
            name="address"
            rows="2"
            required
            placeholder="{{ __('vendor.venue_form.address_placeholder') }}"
            class="w-full border px-4 py-3 text-body-m bg-canvas text-ink placeholder:text-subtle focus:ring-0 transition-colors duration-150 {{ $errors->has('address') ? 'border-danger focus:border-danger focus:outline focus:outline-1 focus:outline-danger' : 'border-border-strong hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent' }}"
        >{{ old('address', $venue?->address) }}</textarea>
        @error('address')
            <p class="flex items-center gap-1.5 text-body-s text-danger">
                <x-icons.circle-exclamation class="w-3.5 h-3.5 shrink-0" />
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="flex flex-col gap-2 w-full">
        <label for="description" class="text-label text-ink">
            {{ __('vendor.venue_form.description_label') }}
            <span class="font-normal text-muted">({{ __('nav.common.optional') }})</span>
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="{{ __('vendor.venue_form.description_placeholder') }}"
            class="w-full border px-4 py-3 text-body-m bg-canvas text-ink placeholder:text-subtle focus:ring-0 transition-colors duration-150 {{ $errors->has('description') ? 'border-danger focus:border-danger focus:outline focus:outline-1 focus:outline-danger' : 'border-border-strong hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent' }}"
        >{{ old('description', $venue?->description) }}</textarea>
        @error('description')
            <p class="flex items-center gap-1.5 text-body-s text-danger">
                <x-icons.circle-exclamation class="w-3.5 h-3.5 shrink-0" />
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <x-ui.input
            type="time"
            name="open_time"
            :label="__('vendor.venue_form.open_time_label')"
            :value="$openValue"
            input-class="tabular-nums"
            required
        />

        <x-ui.input
            type="time"
            name="close_time"
            :label="__('vendor.venue_form.close_time_label')"
            :value="$closeValue"
            input-class="tabular-nums"
            required
        />
    </div>

    <div class="flex flex-col gap-2 w-full">
        <label for="cover_image" class="text-label text-ink">
            {{ __('vendor.venue_form.cover_image_label') }}
            <span class="font-normal text-muted">({{ __('nav.common.optional') }})</span>
        </label>

        @if ($coverUrl)
            <div class="w-48 aspect-[3/2] border border-border bg-surface overflow-hidden">
                <img src="{{ $coverUrl }}" alt="{{ $venue->name }}" class="w-full h-full object-cover" />
            </div>
        @endif

        <input
            id="cover_image"
            name="cover_image"
            type="file"
            accept="image/*"
            class="block w-full border border-border-strong bg-canvas px-4 py-2.5 text-body-s text-ink file:mr-4 file:border-0 file:bg-surface file:px-3 file:py-1.5 file:text-label file:text-ink hover:border-ink focus:border-accent focus:outline focus:outline-1 focus:outline-accent transition-colors duration-150"
        />
        <p class="text-caption text-muted">{{ __('vendor.venue_form.cover_image_helper') }}</p>
        @error('cover_image')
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
