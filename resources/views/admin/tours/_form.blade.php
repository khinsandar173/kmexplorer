@props(['tour' => null, 'places'])

@php
    $stopRows = old('stops');

    if ($stopRows === null && $tour) {
        $stopRows = $tour->stops->map(fn ($stop) => [
            'day_number' => $stop->day_number,
            'place_id' => $stop->place_id,
        ])->all();
    }

    if (empty($stopRows)) {
        $stopRows = [['day_number' => 1, 'place_id' => '']];
    }
@endphp

<div class="row g-3">
    <div class="col-12 col-md-8">
        <label for="title" class="form-label fw-semibold small">Package title</label>
        <input type="text" id="title" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $tour?->title) }}" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
        <label for="slug" class="form-label fw-semibold small">Slug</label>
        <input type="text" id="slug" name="slug"
               class="form-control @error('slug') is-invalid @enderror"
               value="{{ old('slug', $tour?->slug) }}"
               placeholder="auto from title">
        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label fw-semibold small">Description</label>
        <textarea id="description" name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $tour?->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
        <label for="duration_days" class="form-label fw-semibold small">Duration (days)</label>
        <input type="number" id="duration_days" name="duration_days" min="1" max="30"
               class="form-control @error('duration_days') is-invalid @enderror"
               value="{{ old('duration_days', $tour?->duration_days ?? 1) }}" required>
        @error('duration_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
        <label for="price" class="form-label fw-semibold small">Price</label>
        <input type="number" id="price" name="price" min="0" step="0.01"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $tour?->price) }}" required>
        <div class="form-text">Currency follows the first stop’s country (MMK or KRW).</div>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
        <label for="max_guests" class="form-label fw-semibold small">Max guests</label>
        <input type="number" id="max_guests" name="max_guests" min="1" max="30"
               class="form-control @error('max_guests') is-invalid @enderror"
               value="{{ old('max_guests', $tour?->max_guests ?? 8) }}" required>
        @error('max_guests')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-2">
            <div>
                <label class="form-label fw-semibold small mb-0">Itinerary</label>
                <div class="form-text mb-0">Add one or more destinations. First row is the lead photo and currency. Same country only.</div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary align-self-start" id="add-tour-stop">
                <i class="bi bi-plus-lg me-1"></i>Add stop
            </button>
        </div>
        @error('stops')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
        <div id="tour-stops" class="tour-stops">
            @foreach ($stopRows as $index => $stop)
                <div class="tour-stop-row">
                    <div>
                        <label class="form-label fw-semibold small" for="stop-day-{{ $index }}">Day</label>
                        <input type="number" id="stop-day-{{ $index }}" name="stops[{{ $index }}][day_number]" min="1" max="30"
                               class="form-control @error('stops.'.$index.'.day_number') is-invalid @enderror"
                               value="{{ $stop['day_number'] ?? 1 }}" required>
                        @error('stops.'.$index.'.day_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label fw-semibold small" for="stop-place-{{ $index }}">Place</label>
                        <select id="stop-place-{{ $index }}" name="stops[{{ $index }}][place_id]"
                                class="form-select @error('stops.'.$index.'.place_id') is-invalid @enderror" required>
                            <option value="">Select a destination</option>
                            @foreach ($places as $place)
                                <option value="{{ $place->id }}" @selected((string) ($stop['place_id'] ?? '') === (string) $place->id)>
                                    {{ $place->place_name }} · {{ $place->country->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('stops.'.$index.'.place_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="button" class="btn btn-outline-danger tour-stop-remove" aria-label="Remove stop">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            @endforeach
        </div>
        <template id="tour-stop-template">
            <div class="tour-stop-row">
                <div>
                    <label class="form-label fw-semibold small">Day</label>
                    <input type="number" name="stops[__INDEX__][day_number]" min="1" max="30" class="form-control" value="1" required>
                </div>
                <div>
                    <label class="form-label fw-semibold small">Place</label>
                    <select name="stops[__INDEX__][place_id]" class="form-select" required>
                        <option value="">Select a destination</option>
                        @foreach ($places as $place)
                            <option value="{{ $place->id }}">{{ $place->place_name }} · {{ $place->country->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="button" class="btn btn-outline-danger tour-stop-remove" aria-label="Remove stop">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </template>
    </div>

    {{-- Multilingual Translations Card --}}
    <div class="col-12">
        <div class="card border shadow-none bg-light p-3 rounded-3">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-translate dashboard-translate-icon fs-5"></i>
                <div>
                    <h4 class="h6 fw-bold mb-0">Multilingual Translations (ဘာသာစကားများ)</h4>
                    <span class="text-muted small">Optional: Provide Myanmar and Korean translations for package title and description.</span>
                </div>
            </div>

            <ul class="nav nav-pills dashboard-lang-pills mb-3" id="tourLangPills" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tour-pill-my-tab" data-bs-toggle="pill" data-bs-target="#tour-pill-my" type="button" role="tab">
                        🇲🇲 မြန်မာဘာသာ (Myanmar)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tour-pill-ko-tab" data-bs-toggle="pill" data-bs-target="#tour-pill-ko" type="button" role="tab">
                        🇰🇷 한국어 (Korean)
                    </button>
                </li>
            </ul>

            <div class="tab-content bg-white p-3 border rounded-3">
                <div class="tab-pane fade show active" id="tour-pill-my" role="tabpanel">
                    <div class="mb-3">
                        <label for="trans_tour_my_title" class="form-label fw-semibold small">ခရီးစဉ်အမည် (Tour Title - MY)</label>
                        <input type="text" id="trans_tour_my_title" name="translations[my][title]"
                               class="form-control"
                               value="{{ old('translations.my.title', $tour?->getTranslationInput('title', 'my', "catalog.tours.{$tour?->slug}.title")) }}"
                               placeholder="ဥပမာ - ရန်ကုန်နှင့် ပုဂံ ရှေးဟောင်းအမွေအနှစ် ခရီးစဉ်">
                    </div>
                    <div class="mb-0">
                        <label for="trans_tour_my_desc" class="form-label fw-semibold small">ခရီးစဉ် ဖော်ပြချက် (Description - MY)</label>
                        <textarea id="trans_tour_my_desc" name="translations[my][description]" rows="3"
                                  class="form-control">{{ old('translations.my.description', $tour?->getTranslationInput('description', 'my', "catalog.tours.{$tour?->slug}.description")) }}</textarea>
                    </div>
                </div>

                <div class="tab-pane fade" id="tour-pill-ko" role="tabpanel">
                    <div class="mb-3">
                        <label for="trans_tour_ko_title" class="form-label fw-semibold small">투어 패키지 제목 (Tour Title - KO)</label>
                        <input type="text" id="trans_tour_ko_title" name="translations[ko][title]"
                               class="form-control"
                               value="{{ old('translations.ko.title', $tour?->getTranslationInput('title', 'ko', "catalog.tours.{$tour?->slug}.title")) }}"
                               placeholder="예: 양곤 & 바간 역사 유적 투어">
                    </div>
                    <div class="mb-0">
                        <label for="trans_tour_ko_desc" class="form-label fw-semibold small">투어 패키지 설명 (Description - KO)</label>
                        <textarea id="trans_tour_ko_desc" name="translations[ko][description]" rows="3"
                                  class="form-control">{{ old('translations.ko.description', $tour?->getTranslationInput('description', 'ko', "catalog.tours.{$tour?->slug}.description")) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1"
                   @checked(old('is_published', $tour?->is_published ?? true))>
            <label class="form-check-label" for="is_published">Published on the public site</label>
        </div>
    </div>
</div>

<script>
    (function () {
        const list = document.getElementById('tour-stops');
        const addButton = document.getElementById('add-tour-stop');
        const template = document.getElementById('tour-stop-template');
        if (!list || !addButton || !template) return;

        const nextIndex = () => list.querySelectorAll('.tour-stop-row').length;

        addButton.addEventListener('click', function () {
            const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex()));
            list.insertAdjacentHTML('beforeend', html);
        });

        list.addEventListener('click', function (event) {
            const button = event.target.closest('.tour-stop-remove');
            if (!button) return;
            if (list.querySelectorAll('.tour-stop-row').length < 2) return;
            button.closest('.tour-stop-row')?.remove();
        });
    })();
</script>
