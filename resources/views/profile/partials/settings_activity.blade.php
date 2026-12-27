<div class="wrapper">
    <div class="div-general">
        <b>Upgraden zu Business</b>
        <label class="switch">
            <!-- checked-Attribut gehört auf die Checkbox -->
            <input type="checkbox" id="toggleSwitchBusiness" {{ ($user->profile?->is_business ?? false) ? 'checked' : '' }}>
            <span class="slider"></span>

            <!-- Hidden Input für Formular-Submit (optional) -->
            <input type="hidden" name="is_business" id="input-business" value="{{ ($user->profile?->is_business ?? false) ? '1' : '0' }}">
        </label>
    </div>
</div>
