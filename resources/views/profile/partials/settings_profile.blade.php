<div class="wrapper">
    @if ($errors->any())
    <div style="background: red; color: white; padding: 10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Profil Daten --}}
    <div class="divider-con">
        <div class="divider"></div>
        <h2 class="divider-h2">Profil-Daten</h2>
        <div class="divider"></div>
    </div>
    <div style="display: flex; justify-content: center">
        <div id="profile-name">
            <div id="inp-name">
                <div class="form-group">
                    <div class="dis-n"><b>Username:</b></div>
                    <input type="text" value="{{ $user->name }}" readonly>
                </div>
                <div class="form-group">
                    <div class="dis-n"><b>Vorname:</b></div>
                    <input type="text" name="first_name"
                           value="{{ old('first_name', $user->profile->first_name ?? '') }}"
                           placeholder="Vorname">
                </div>
                <div class="form-group">
                    <div class="dis-n"><b>Nachname:</b></div>
                    <input type="text" name="last_name"
                           value="{{ old('last_name', $user->profile->last_name ?? '') }}"
                           placeholder="Nachname">
                </div>
            </div>
        </div>
    </div>

    {{-- Gegend --}}
    <div class="divider-con">
        <div class="divider"></div>
        <h2 class="divider-h2">Deine Gegend</h2>
        <div class="divider"></div>
    </div>

    <div class="controls">
        <div class="form-group">
            <div class="dis-n"><b>Stadt:</b></div>
            <input type="text" id="city"
                   name="city"
                   value="{{ old('city', $user->profile->city ?? '') }}"
                   placeholder=" ">
        </div>
    </div>

    <div id="profile-city-map"
         style="width: 60%; height: 400px; margin-top: 1rem; border-radius: 1rem; margin-bottom: 4rem; z-index: 0">
    </div>
</div>
