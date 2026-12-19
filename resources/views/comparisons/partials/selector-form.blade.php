@php
    $selectedPlaceAId = $selectedPlaceAId ?? null;
    $selectedPlaceBId = $selectedPlaceBId ?? null;
@endphp

<form method="GET" action="{{ route('compare.index') }}" class="compare-form mb-4" id="compareForm">
    <div class="compare-selector-group">
        <div class="compare-selector">
            <label for="place_a_id" class="compare-selector__label">
                <span class="compare-selector__step">{{ __('pages.compare.step1') }}</span>
                {{ __('pages.compare.place_a_label') }}
            </label>
            <select id="place_a_id" name="place_a_id" class="compare-selector__input" required>
                <option value="">{{ __('pages.compare.choose_place') }}</option>
                @foreach ($places as $place)
                    <option value="{{ $place->id }}" @selected((int) $place->id === (int) $selectedPlaceAId)>
                        {{ $place->place_name }} — {{ $place->country->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="compare-selector">
            <label for="place_b_id" class="compare-selector__label">
                <span class="compare-selector__step">{{ __('pages.compare.step2') }}</span>
                {{ __('pages.compare.place_b_label') }}
            </label>
            <select id="place_b_id" name="place_b_id" class="compare-selector__input" required>
                <option value="">{{ __('pages.compare.choose_place') }}</option>
                @foreach ($places as $place)
                    <option value="{{ $place->id }}" @selected((int) $place->id === (int) $selectedPlaceBId)>
                        {{ $place->place_name }} — {{ $place->country->label() }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="compare-form__actions">
        <button type="submit" class="sv-btn sv-btn--primary compare-form__submit" id="compareSubmitBtn">
            {{ __('pages.compare.submit') }} <i class="bi bi-arrow-right"></i>
        </button>
    </div>
</form>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const firstSelect = document.getElementById('place_a_id');
            const secondSelect = document.getElementById('place_b_id');
            const submitBtn = document.getElementById('compareSubmitBtn');

            if (!firstSelect || !secondSelect || !submitBtn) {
                return;
            }

            function updateSubmitButton() {
                const ready = firstSelect.value.trim() && secondSelect.value.trim() && firstSelect.value !== secondSelect.value;
                submitBtn.disabled = !ready;
                submitBtn.classList.toggle('compare-form__submit--enabled', Boolean(ready));
            }

            firstSelect.addEventListener('change', updateSubmitButton);
            secondSelect.addEventListener('change', updateSubmitButton);
            updateSubmitButton();
        });
    </script>
@endpush
