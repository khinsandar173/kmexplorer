@props(['category' => null])

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="category_name" class="form-label fw-semibold small">Category Name</label>
        <input type="text" id="category_name" name="category_name"
               class="form-control @error('category_name') is-invalid @enderror"
               value="{{ old('category_name', $category?->category_name) }}" required>
        @error('category_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="category_slug" class="form-label fw-semibold small">Slug</label>
        <input type="text" id="category_slug" name="category_slug"
               class="form-control @error('category_slug') is-invalid @enderror"
               value="{{ old('category_slug', $category?->category_slug) }}" required>
        @error('category_slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="icon" class="form-label fw-semibold small">Icon Class</label>
        <input type="text" id="icon" name="icon"
               class="form-control @error('icon') is-invalid @enderror"
               value="{{ old('icon', $category?->icon) }}"
               placeholder="bi-bank">
        @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Category Translations --}}
    <div class="col-12">
        <div class="card border shadow-none bg-light p-3 rounded-3">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-translate dashboard-translate-icon"></i>
                <h4 class="h6 fw-bold mb-0">Category Translations (အမျိုးအစား အမည် ဘာသာပြန်များ)</h4>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="trans_cat_my" class="form-label small fw-semibold">🇲🇲 အမျိုးအစား အမည် (Myanmar - MY)</label>
                    <input type="text" id="trans_cat_my" name="translations[my][category_name]"
                           class="form-control"
                           value="{{ old('translations.my.category_name', $category?->getTranslationInput('category_name', 'my', 'catalog.categories.' . ($category?->category_slug ?? ''))) }}"
                           placeholder="ဥပမာ - သမိုင်းနှင့် ရှေးဟောင်းအမွေအနှစ်">
                </div>
                <div class="col-12 col-md-6">
                    <label for="trans_cat_ko" class="form-label small fw-semibold">🇰🇷 카테고리 이름 (Korean - KO)</label>
                    <input type="text" id="trans_cat_ko" name="translations[ko][category_name]"
                           class="form-control"
                           value="{{ old('translations.ko.category_name', $category?->getTranslationInput('category_name', 'ko', 'catalog.categories.' . ($category?->category_slug ?? ''))) }}"
                           placeholder="예: 역사 및 왕실 유산">
                </div>
            </div>
        </div>
    </div>
</div>
