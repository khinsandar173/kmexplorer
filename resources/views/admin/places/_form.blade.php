@props(['place' => null, 'cities'])

@php
    $isEdit = ! is_null($place);
@endphp

<ul class="nav nav-tabs flex-nowrap overflow-auto mb-4" id="placeFormTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general-pane" type="button" role="tab">General</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="location-tab" data-bs-toggle="tab" data-bs-target="#location-pane" type="button" role="tab">Location</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="content-tab" data-bs-toggle="tab" data-bs-target="#content-pane" type="button" role="tab">Content</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="media-tab" data-bs-toggle="tab" data-bs-target="#media-pane" type="button" role="tab">Media</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="translations-tab" data-bs-toggle="tab" data-bs-target="#translations-pane" type="button" role="tab">
            <i class="bi bi-translate me-1 dashboard-translate-icon"></i>Multilingual (ဘာသာစကားများ)
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="general-pane" role="tabpanel">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="place_name" class="form-label fw-semibold small">Place Name</label>
                <input type="text" id="place_name" name="place_name"
                       class="form-control @error('place_name') is-invalid @enderror"
                       value="{{ old('place_name', $place?->place_name) }}" required>
                @error('place_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
                <label for="slug" class="form-label fw-semibold small">Slug</label>
                <input type="text" id="slug" name="slug"
                       class="form-control @error('slug') is-invalid @enderror"
                       value="{{ old('slug', $place?->slug) }}"
                       placeholder="Auto-generated if empty">
                @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
                <label for="country" class="form-label fw-semibold small">Country</label>
                <select id="country" name="country" class="form-select @error('country') is-invalid @enderror" required>
                    <option value="">Select country</option>
                    @foreach (\App\Enums\Country::cases() as $countryOption)
                        <option value="{{ $countryOption->value }}" @selected(old('country', $place?->country?->value) === $countryOption->value)>
                            {{ $countryOption->label() }}
                        </option>
                    @endforeach
                </select>
                @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
                <label for="city_id" class="form-label fw-semibold small">City</label>
                <select id="city_id" name="city_id" class="form-select @error('city_id') is-invalid @enderror" required>
                    <option value="">Select city</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city->id }}"
                                data-country="{{ $city->country->value }}"
                                @selected(old('city_id', $place?->city_id) == $city->id)>
                            {{ $city->city_name }} ({{ $city->country->label() }})
                        </option>
                    @endforeach
                </select>
                @error('city_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="location-pane" role="tabpanel">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="latitude" class="form-label fw-semibold small">Latitude</label>
                <input type="number" step="any" id="latitude" name="latitude"
                       class="form-control @error('latitude') is-invalid @enderror"
                       value="{{ old('latitude', $place?->latitude) }}">
                @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
                <label for="longitude" class="form-label fw-semibold small">Longitude</label>
                <input type="number" step="any" id="longitude" name="longitude"
                       class="form-control @error('longitude') is-invalid @enderror"
                       value="{{ old('longitude', $place?->longitude) }}">
                @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <p class="text-muted small mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Optional coordinates for map display on the public details page.
                </p>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="content-pane" role="tabpanel">
        <div class="row g-3">
            <div class="col-12">
                <label for="description" class="form-label fw-semibold small">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $place?->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="featured_food" class="form-label fw-semibold small">Signature dish</label>
                <input type="text" id="featured_food" name="featured_food"
                       class="form-control @error('featured_food') is-invalid @enderror"
                       value="{{ old('featured_food', $place?->featured_food) }}"
                       maxlength="120"
                       placeholder="e.g. Mohinga">
                <div class="form-text">The one dish highlighted on the public destination and comparison pages. Food notes below can list more.</div>
                @error('featured_food')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="food_info" class="form-label fw-semibold small">Food notes</label>
                <textarea id="food_info" name="food_info" rows="3"
                          class="form-control @error('food_info') is-invalid @enderror">{{ old('food_info', $place?->food_info) }}</textarea>
                @error('food_info')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="weather_info" class="form-label fw-semibold small">Weather Information</label>
                <textarea id="weather_info" name="weather_info" rows="3"
                          class="form-control @error('weather_info') is-invalid @enderror">{{ old('weather_info', $place?->weather_info) }}</textarea>
                @error('weather_info')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="culture_info" class="form-label fw-semibold small">Culture Information</label>
                <textarea id="culture_info" name="culture_info" rows="3"
                          class="form-control @error('culture_info') is-invalid @enderror">{{ old('culture_info', $place?->culture_info) }}</textarea>
                @error('culture_info')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="media-pane" role="tabpanel">
        <div class="row g-3">
            <div class="col-12">
                <label for="thumbnail" class="form-label fw-semibold small">Main visual (MV)</label>
                <p class="text-muted small mb-2">
                    This photo is the destination page hero. Upload a Myanmar photo for Myanmar places and a Korea photo for Korea places.
                </p>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                       class="form-control @error('thumbnail') is-invalid @enderror">
                @error('thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if ($isEdit && $place->thumbnailUrl())
                    <div class="mt-3">
                        <img src="{{ $place->thumbnailUrl() }}" alt="Current main visual" class="rounded-3 border" style="max-width:220px;height:auto;">
                    </div>
                @endif
            </div>
            <div class="col-12">
                <label for="photo_credit" class="form-label fw-semibold small">Photo credit</label>
                <p class="text-muted small mb-2">
                    Shown under the hero. Required when the photo is licensed (for example
                    "Photo: kallerna / Wikimedia Commons (CC BY-SA 4.0)").
                </p>
                <input type="text" id="photo_credit" name="photo_credit" maxlength="255"
                       value="{{ old('photo_credit', $isEdit ? $place->photo_credit : '') }}"
                       class="form-control @error('photo_credit') is-invalid @enderror">
                @error('photo_credit')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="gallery" class="form-label fw-semibold small">Gallery Images</label>
                <input type="file" id="gallery" name="gallery[]" accept="image/*" multiple
                       class="form-control @error('gallery') is-invalid @enderror @error('gallery.*') is-invalid @enderror">
                @error('gallery')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                @error('gallery.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            @if ($isEdit && $place->images->isNotEmpty())
                <div class="col-12">
                    <p class="fw-semibold small mb-2">Existing Gallery</p>
                    <div class="row g-2">
                        @foreach ($place->images as $image)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="border rounded-3 p-2 h-100">
                                    <img src="{{ $image->url() }}" alt="Gallery image" class="img-fluid rounded mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_gallery[]" value="{{ $image->id }}" id="remove-{{ $image->id }}">
                                        <label class="form-check-label small" for="remove-{{ $image->id }}">Remove</label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Multilingual Translations Pane --}}
    <div class="tab-pane fade" id="translations-pane" role="tabpanel">
        <div class="alert alert-light border d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-info-circle-fill dashboard-translate-icon fs-5"></i>
            <div>
                <strong>Dashboard Translation Management:</strong> Enter localized text for visitors viewing the site in <strong>Myanmar (မြန်မာ)</strong> and <strong>Korean (한국어)</strong>. If left blank, the system automatically falls back to default catalog entries or the canonical English text.
            </div>
        </div>

        <ul class="nav nav-pills dashboard-lang-pills mb-3" id="translationLangPills" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pill-my-tab" data-bs-toggle="pill" data-bs-target="#pill-my" type="button" role="tab">
                    🇲🇲 မြန်မာဘာသာ (Myanmar)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pill-ko-tab" data-bs-toggle="pill" data-bs-target="#pill-ko" type="button" role="tab">
                    🇰🇷 한국어 (Korean)
                </button>
            </li>
        </ul>

        <div class="tab-content pt-2">
            {{-- Myanmar (my) Tab --}}
            <div class="tab-pane fade show active" id="pill-my" role="tabpanel">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="trans_my_place_name" class="form-label fw-semibold small">နေရာအမည် (Place Name - MY)</label>
                        <input type="text" id="trans_my_place_name" name="translations[my][place_name]"
                               class="form-control"
                               value="{{ old('translations.my.place_name', $place?->getTranslationInput('place_name', 'my', "catalog.places.{$place?->slug}.place_name")) }}"
                               placeholder="ဥပမာ - ရွှေတိဂုံစေတီတော်">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="trans_my_featured_food" class="form-label fw-semibold small">ထင်ရှားသော အစားအစာ (Signature Dish - MY)</label>
                        <input type="text" id="trans_my_featured_food" name="translations[my][featured_food]"
                               class="form-control"
                               value="{{ old('translations.my.featured_food', $place?->getTranslationInput('featured_food', 'my', "catalog.places.{$place?->slug}.featured_food")) }}"
                               placeholder="ဥပမာ - ရန်ကုန် မုန့်ဟင်းခါး">
                    </div>
                    <div class="col-12">
                        <label for="trans_my_description" class="form-label fw-semibold small">အသေးစိတ် ဖော်ပြချက် (Description - MY)</label>
                        <textarea id="trans_my_description" name="translations[my][description]" rows="4"
                                  class="form-control"
                                  placeholder="နေရာနှင့် ပတ်သက်သည့် အသေးစိတ် ဖော်ပြချက်...">{{ old('translations.my.description', $place?->getTranslationInput('description', 'my', "catalog.places.{$place?->slug}.description")) }}</textarea>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="trans_my_food_info" class="form-label fw-semibold small">အစားအသောက် အချက်အလက် (Food & Dining - MY)</label>
                        <textarea id="trans_my_food_info" name="translations[my][food_info]" rows="3"
                                  class="form-control">{{ old('translations.my.food_info', $place?->getTranslationInput('food_info', 'my', "catalog.places.{$place?->slug}.food_info")) }}</textarea>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="trans_my_weather_info" class="form-label fw-semibold small">ရာသီဥတု အချက်အလက် (Weather & Seasons - MY)</label>
                        <textarea id="trans_my_weather_info" name="translations[my][weather_info]" rows="3"
                                  class="form-control">{{ old('translations.my.weather_info', $place?->getTranslationInput('weather_info', 'my', "catalog.places.{$place?->slug}.weather_info")) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label for="trans_my_culture_info" class="form-label fw-semibold small">ယဉ်ကျေးမှုနှင့် ဓလေ့ထုံးတမ်း (Culture & Etiquette - MY)</label>
                        <textarea id="trans_my_culture_info" name="translations[my][culture_info]" rows="3"
                                  class="form-control">{{ old('translations.my.culture_info', $place?->getTranslationInput('culture_info', 'my', "catalog.places.{$place?->slug}.culture_info")) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Korean (ko) Tab --}}
            <div class="tab-pane fade" id="pill-ko" role="tabpanel">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="trans_ko_place_name" class="form-label fw-semibold small">여행지 이름 (Place Name - KO)</label>
                        <input type="text" id="trans_ko_place_name" name="translations[ko][place_name]"
                               class="form-control"
                               value="{{ old('translations.ko.place_name', $place?->getTranslationInput('place_name', 'ko', "catalog.places.{$place?->slug}.place_name")) }}"
                               placeholder="예: 쉐다곤 파고다">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="trans_ko_featured_food" class="form-label fw-semibold small">대표 음식 (Signature Dish - KO)</label>
                        <input type="text" id="trans_ko_featured_food" name="translations[ko][featured_food]"
                               class="form-control"
                               value="{{ old('translations.ko.featured_food', $place?->getTranslationInput('featured_food', 'ko', "catalog.places.{$place?->slug}.featured_food")) }}"
                               placeholder="예: 양곤 모힝가">
                    </div>
                    <div class="col-12">
                        <label for="trans_ko_description" class="form-label fw-semibold small">상세 설명 (Description - KO)</label>
                        <textarea id="trans_ko_description" name="translations[ko][description]" rows="4"
                                  class="form-control"
                                  placeholder="여행지에 대한 상세 설명...">{{ old('translations.ko.description', $place?->getTranslationInput('description', 'ko', "catalog.places.{$place?->slug}.description")) }}</textarea>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="trans_ko_food_info" class="form-label fw-semibold small">음식 및 미식 정보 (Food & Dining - KO)</label>
                        <textarea id="trans_ko_food_info" name="translations[ko][food_info]" rows="3"
                                  class="form-control">{{ old('translations.ko.food_info', $place?->getTranslationInput('food_info', 'ko', "catalog.places.{$place?->slug}.food_info")) }}</textarea>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="trans_ko_weather_info" class="form-label fw-semibold small">날씨 및 여행 시기 (Weather & Seasons - KO)</label>
                        <textarea id="trans_ko_weather_info" name="translations[ko][weather_info]" rows="3"
                                  class="form-control">{{ old('translations.ko.weather_info', $place?->getTranslationInput('weather_info', 'ko', "catalog.places.{$place?->slug}.weather_info")) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label for="trans_ko_culture_info" class="form-label fw-semibold small">문화 및 에티켓 (Culture & Etiquette - KO)</label>
                        <textarea id="trans_ko_culture_info" name="translations[ko][culture_info]" rows="3"
                                  class="form-control">{{ old('translations.ko.culture_info', $place?->getTranslationInput('culture_info', 'ko', "catalog.places.{$place?->slug}.culture_info")) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const countrySelect = document.getElementById('country');
        const citySelect = document.getElementById('city_id');

        function filterCities() {
            const country = countrySelect.value;
            const selected = citySelect.value;

            Array.from(citySelect.options).forEach(option => {
                if (!option.value) return;
                const matches = !country || option.dataset.country === country;
                option.hidden = !matches;
                option.disabled = !matches;
            });

            const visibleSelected = Array.from(citySelect.options).find(
                option => option.value === selected && !option.hidden
            );

            if (!visibleSelected) {
                citySelect.value = '';
            }
        }

        countrySelect.addEventListener('change', filterCities);
        filterCities();
    });
</script>
@endpush
