@props(['comparison' => null])

@php
    $climate = $comparison?->climate_info ?? [];
    $climateA = $climate['a'] ?? [];
    $climateB = $climate['b'] ?? [];
@endphp

<div class="row g-4">
    <div class="col-12 col-lg-6">
        <label for="category_id" class="form-label fw-semibold small">Category</label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Select category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $comparison?->category_id) == $category->id)>
                    {{ $category->category_name }}
                </option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-lg-6">
        <label for="comparison_title" class="form-label fw-semibold small">Comparison Title</label>
        <input type="text" id="comparison_title" name="comparison_title"
               class="form-control @error('comparison_title') is-invalid @enderror"
               value="{{ old('comparison_title', $comparison?->comparison_title) }}"
               placeholder="e.g. Bagan vs Gyeongju" required>
        @error('comparison_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-lg-6">
        <label for="place_a_id" class="form-label fw-semibold small">First Place</label>
        <select id="place_a_id" name="place_a_id" class="form-select @error('place_a_id') is-invalid @enderror" required>
            <option value="">Select a destination</option>
            @foreach ($places as $place)
                <option value="{{ $place->id }}" @selected(old('place_a_id', $comparison?->place_a_id) == $place->id)>
                    {{ $place->place_name }} ({{ $place->city?->city_name }}, {{ $place->country->label() }})
                </option>
            @endforeach
        </select>
        @error('place_a_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-lg-6">
        <label for="place_b_id" class="form-label fw-semibold small">Second Place</label>
        <select id="place_b_id" name="place_b_id" class="form-select @error('place_b_id') is-invalid @enderror" required>
            <option value="">Select a destination</option>
            @foreach ($places as $place)
                <option value="{{ $place->id }}" @selected(old('place_b_id', $comparison?->place_b_id) == $place->id)>
                    {{ $place->place_name }} ({{ $place->city?->city_name }}, {{ $place->country->label() }})
                </option>
            @endforeach
        </select>
        @error('place_b_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="similarity_reason" class="form-label fw-semibold small">Similarity Reason</label>
        <textarea id="similarity_reason" name="similarity_reason" rows="4"
                  class="form-control @error('similarity_reason') is-invalid @enderror" required>{{ old('similarity_reason', $comparison?->similarity_reason) }}</textarea>
        @error('similarity_reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="historical_context" class="form-label fw-semibold small">Historical Context</label>
        <textarea id="historical_context" name="historical_context" rows="3"
                  class="form-control @error('historical_context') is-invalid @enderror">{{ old('historical_context', $comparison?->historical_context) }}</textarea>
        @error('historical_context')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <p class="fw-semibold small mb-3" style="color:var(--color-primary);">Climate Comparison</p>
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label for="climate_a_summary" class="form-label fw-semibold small">First Place Climate Summary</label>
                <textarea id="climate_a_summary" name="climate_a_summary" rows="2"
                          class="form-control @error('climate_a_summary') is-invalid @enderror">{{ old('climate_a_summary', $climateA['summary'] ?? '') }}</textarea>
                @error('climate_a_summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-lg-6">
                <label for="climate_b_summary" class="form-label fw-semibold small">Second Place Climate Summary</label>
                <textarea id="climate_b_summary" name="climate_b_summary" rows="2"
                          class="form-control @error('climate_b_summary') is-invalid @enderror">{{ old('climate_b_summary', $climateB['summary'] ?? '') }}</textarea>
                @error('climate_b_summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-lg-6">
                <label for="climate_a_season" class="form-label fw-semibold small">First Place Best Season</label>
                <input type="text" id="climate_a_season" name="climate_a_season"
                       class="form-control @error('climate_a_season') is-invalid @enderror"
                       value="{{ old('climate_a_season', $climateA['best_season'] ?? '') }}"
                       placeholder="e.g. November to February">
                @error('climate_a_season')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-lg-6">
                <label for="climate_b_season" class="form-label fw-semibold small">Second Place Best Season</label>
                <input type="text" id="climate_b_season" name="climate_b_season"
                       class="form-control @error('climate_b_season') is-invalid @enderror"
                       value="{{ old('climate_b_season', $climateB['best_season'] ?? '') }}"
                       placeholder="e.g. April to June">
                @error('climate_b_season')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    {{-- Multilingual Translations Card --}}
    <div class="col-12">
        <div class="card border shadow-none bg-light p-3 rounded-3">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-translate dashboard-translate-icon fs-5"></i>
                <div>
                    <h4 class="h6 fw-bold mb-0">Comparison Translations (နှိုင်းယှဉ်ချက် ဘာသာပြန်များ)</h4>
                    <span class="text-muted small">Optional: Provide Myanmar and Korean translations for title, similarity notes, historical context, and climate details.</span>
                </div>
            </div>

            <ul class="nav nav-pills dashboard-lang-pills mb-3" id="compLangPills" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="comp-pill-my-tab" data-bs-toggle="pill" data-bs-target="#comp-pill-my" type="button" role="tab">
                        🇲🇲 မြန်မာဘာသာ (Myanmar)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="comp-pill-ko-tab" data-bs-toggle="pill" data-bs-target="#comp-pill-ko" type="button" role="tab">
                        🇰🇷 한국어 (Korean)
                    </button>
                </li>
            </ul>

            <div class="tab-content bg-white p-3 border rounded-3">
                <div class="tab-pane fade show active" id="comp-pill-my" role="tabpanel">
                    <div class="mb-3">
                        <label for="trans_comp_my_title" class="form-label fw-semibold small">ခေါင်းစဉ် (Comparison Title - MY)</label>
                        <input type="text" id="trans_comp_my_title" name="translations[my][comparison_title]"
                               class="form-control"
                               value="{{ old('translations.my.comparison_title', $comparison?->getTranslationInput('comparison_title', 'my', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.comparison_title')) }}"
                               placeholder="ဥပမာ - ပုဂံ နှင့် ဂယောင်းဂျူး (ရှေးဟောင်း မင်းနေပြည်တော်များ)">
                    </div>
                    <div class="mb-3">
                        <label for="trans_comp_my_sim" class="form-label fw-semibold small">တူညီချက် အကြောင်းပြချက် (Similarity Reason - MY)</label>
                        <textarea id="trans_comp_my_sim" name="translations[my][similarity_reason]" rows="3"
                                  class="form-control">{{ old('translations.my.similarity_reason', $comparison?->getTranslationInput('similarity_reason', 'my', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.similarity_reason')) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="trans_comp_my_hist" class="form-label fw-semibold small">သမိုင်းဆိုင်ရာ နောက်ခံ (Historical Context - MY)</label>
                        <textarea id="trans_comp_my_hist" name="translations[my][historical_context]" rows="3"
                                  class="form-control">{{ old('translations.my.historical_context', $comparison?->getTranslationInput('historical_context', 'my', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.historical_context')) }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <label for="trans_comp_my_climate_mm_sum" class="form-label fw-semibold small">ပထမနေရာ ရာသီဥတု အကျဉ်းချုပ် (MY)</label>
                            <textarea id="trans_comp_my_climate_mm_sum" name="translations[my][climate_a_summary]" rows="2"
                                      class="form-control">{{ old('translations.my.climate_a_summary', $comparison?->getTranslationInput('climate_a_summary', 'my', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.climate_info.myanmar.summary')) }}</textarea>
                        </div>
                        <div class="col-12 col-lg-6">
                            <label for="trans_comp_my_climate_kr_sum" class="form-label fw-semibold small">ဒုတိယနေရာ ရာသီဥတု အကျဉ်းချုပ် (MY)</label>
                            <textarea id="trans_comp_my_climate_kr_sum" name="translations[my][climate_b_summary]" rows="2"
                                      class="form-control">{{ old('translations.my.climate_b_summary', $comparison?->getTranslationInput('climate_b_summary', 'my', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.climate_info.korea.summary')) }}</textarea>
                        </div>
                        <div class="col-12 col-lg-6">
                            <label for="trans_comp_my_climate_mm_season" class="form-label fw-semibold small">ပထမနေရာ အကောင်းဆုံးရာသီ (MY)</label>
                            <input type="text" id="trans_comp_my_climate_mm_season" name="translations[my][climate_a_season]"
                                   class="form-control"
                                   value="{{ old('translations.my.climate_a_season', $comparison?->getTranslationInput('climate_a_season', 'my', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.climate_info.myanmar.best_season')) }}">
                        </div>
                        <div class="col-12 col-lg-6">
                            <label for="trans_comp_my_climate_kr_season" class="form-label fw-semibold small">ဒုတိယနေရာ အကောင်းဆုံးရာသီ (MY)</label>
                            <input type="text" id="trans_comp_my_climate_kr_season" name="translations[my][climate_b_season]"
                                   class="form-control"
                                   value="{{ old('translations.my.climate_b_season', $comparison?->getTranslationInput('climate_b_season', 'my', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.climate_info.korea.best_season')) }}">
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="comp-pill-ko" role="tabpanel">
                    <div class="mb-3">
                        <label for="trans_comp_ko_title" class="form-label fw-semibold small">비교 제목 (Comparison Title - KO)</label>
                        <input type="text" id="trans_comp_ko_title" name="translations[ko][comparison_title]"
                               class="form-control"
                               value="{{ old('translations.ko.comparison_title', $comparison?->getTranslationInput('comparison_title', 'ko', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.comparison_title')) }}"
                               placeholder="예: 바간 & 경주 (천년 고도의 문화 유산)">
                    </div>
                    <div class="mb-3">
                        <label for="trans_comp_ko_sim" class="form-label fw-semibold small">유사점 및 비교 (Similarity Reason - KO)</label>
                        <textarea id="trans_comp_ko_sim" name="translations[ko][similarity_reason]" rows="3"
                                  class="form-control">{{ old('translations.ko.similarity_reason', $comparison?->getTranslationInput('similarity_reason', 'ko', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.similarity_reason')) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="trans_comp_ko_hist" class="form-label fw-semibold small">역사적 배경 (Historical Context - KO)</label>
                        <textarea id="trans_comp_ko_hist" name="translations[ko][historical_context]" rows="3"
                                  class="form-control">{{ old('translations.ko.historical_context', $comparison?->getTranslationInput('historical_context', 'ko', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.historical_context')) }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <label for="trans_comp_ko_climate_mm_sum" class="form-label fw-semibold small">첫 번째 장소 기후 요약 (KO)</label>
                            <textarea id="trans_comp_ko_climate_mm_sum" name="translations[ko][climate_a_summary]" rows="2"
                                      class="form-control">{{ old('translations.ko.climate_a_summary', $comparison?->getTranslationInput('climate_a_summary', 'ko', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.climate_info.myanmar.summary')) }}</textarea>
                        </div>
                        <div class="col-12 col-lg-6">
                            <label for="trans_comp_ko_climate_kr_sum" class="form-label fw-semibold small">두 번째 장소 기후 요약 (KO)</label>
                            <textarea id="trans_comp_ko_climate_kr_sum" name="translations[ko][climate_b_summary]" rows="2"
                                      class="form-control">{{ old('translations.ko.climate_b_summary', $comparison?->getTranslationInput('climate_b_summary', 'ko', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.climate_info.korea.summary')) }}</textarea>
                        </div>
                        <div class="col-12 col-lg-6">
                            <label for="trans_comp_ko_climate_mm_season" class="form-label fw-semibold small">첫 번째 장소 추천 계절 (KO)</label>
                            <input type="text" id="trans_comp_ko_climate_mm_season" name="translations[ko][climate_a_season]"
                                   class="form-control"
                                   value="{{ old('translations.ko.climate_a_season', $comparison?->getTranslationInput('climate_a_season', 'ko', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.climate_info.myanmar.best_season')) }}">
                        </div>
                        <div class="col-12 col-lg-6">
                            <label for="trans_comp_ko_climate_kr_season" class="form-label fw-semibold small">두 번째 장소 추천 계절 (KO)</label>
                            <input type="text" id="trans_comp_ko_climate_kr_season" name="translations[ko][climate_b_season]"
                                   class="form-control"
                                   value="{{ old('translations.ko.climate_b_season', $comparison?->getTranslationInput('climate_b_season', 'ko', 'catalog.comparisons.' . \Illuminate\Support\Str::slug($comparison?->comparison_title ?? '') . '.climate_info.korea.best_season')) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"
                   @checked(old('is_featured', $comparison?->is_featured))>
            <label class="form-check-label" for="is_featured">Feature this comparison on place detail pages</label>
        </div>
    </div>
</div>
