@props(['city' => null])

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="city_name" class="form-label fw-semibold small">City Name</label>
        <input type="text" id="city_name" name="city_name"
               class="form-control @error('city_name') is-invalid @enderror"
               value="{{ old('city_name', $city?->city_name) }}" required>
        @error('city_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="country" class="form-label fw-semibold small">Country</label>
        <select id="country" name="country" class="form-select @error('country') is-invalid @enderror" required>
            <option value="">Select country</option>
            @foreach (\App\Enums\Country::cases() as $countryOption)
                <option value="{{ $countryOption->value }}" @selected(old('country', $city?->country?->value) === $countryOption->value)>
                    {{ $countryOption->label() }}
                </option>
            @endforeach
        </select>
        @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="has_airport" name="has_airport" value="1"
                   @checked(old('has_airport', $city?->has_airport))>
            <label class="form-check-label" for="has_airport">Has airport</label>
        </div>
    </div>

    {{-- City Translations --}}
    <div class="col-12">
        <div class="card border shadow-none bg-light p-3 rounded-3">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-translate dashboard-translate-icon"></i>
                <h4 class="h6 fw-bold mb-0">City Translations (မြို့အမည် ဘာသာပြန်များ)</h4>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="trans_city_my" class="form-label small fw-semibold">🇲🇲 မြို့အမည် (Myanmar - MY)</label>
                    <input type="text" id="trans_city_my" name="translations[my][city_name]"
                           class="form-control"
                           value="{{ old('translations.my.city_name', $city?->getTranslationInput('city_name', 'my', 'catalog.cities.' . \Illuminate\Support\Str::slug($city?->city_name ?? ''))) }}"
                           placeholder="ဥပမာ - ရန်ကုန်">
                </div>
                <div class="col-12 col-md-6">
                    <label for="trans_city_ko" class="form-label small fw-semibold">🇰🇷 도시 이름 (Korean - KO)</label>
                    <input type="text" id="trans_city_ko" name="translations[ko][city_name]"
                           class="form-control"
                           value="{{ old('translations.ko.city_name', $city?->getTranslationInput('city_name', 'ko', 'catalog.cities.' . \Illuminate\Support\Str::slug($city?->city_name ?? ''))) }}"
                           placeholder="예: 양곤">
                </div>
            </div>
        </div>
    </div>
</div>
