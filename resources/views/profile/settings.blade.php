<!DOCTYPE html>
<html lang="de">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Settings {{ $user->name }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/pic/Moyage.png') }}">

        <!--GSAP-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js"></script>

        <!--CopperJS-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

        <!--Karte-->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

        <!--Fonts-->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <!--Permantent Marker-->
        <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&display=swap" rel="stylesheet">

        <!--Scss/JS-->
        @vite(['resources/css/settings_style.scss', 'resources/js/settings.js'])

        <script>
            window.MoyageConfig = {
                background: "{{ $user->profile?->getBackgroundUrl() ?? asset('user_data/defaults/default-background.webp') }}",
                font: "{{ $user->profile?->font ?? 'Outfit' }}",
                darkmode: {{ ($user->profile?->darkmode ?? false) ? 'true' : 'false' }}
            };
        </script>
    </head>
    <body class="{{ ($user->settings?->darkmode ?? 0) ? 'dark-theme' : '' }}">
        @include ('partials.navbar')

        <main>
            <div id="list">
                <div class="category">
                    <div class="header" id="h-1">
                        <button class="header-dropdown" id="header-1">
                            <img id="img-1" src="{{ asset('images/icon/expand.svg') }}">
                            <h1>General</h1>
                        </button>
                    </div>
                    <div class="content-dropdown" id="menu-1">
                        <div>
                            <button type="button" onclick="switchTab('profile')">Profil</button>
                            <button type="button" onclick="switchTab('avatar')">Avatar</button>
                            <button type="button" onclick="switchTab('presentation')">Darstellung</button>
                        </div>
                    </div>
                </div>

                <div class="category">
                    <div class="header" id="h-2">
                        <button class="header-dropdown" id="header-2">
                            <img id="img-2" src="{{ asset('images/icon/expand.svg') }}">
                            <h1>Privatsphäre</h1>
                        </button>
                    </div>
                    <div class="content-dropdown" id="menu-2">
                        <div>
                            <button type="button" onclick="switchTab('blocklist')">Blockliste</button>
                            <button type="button" onclick="switchTab('visibility')">Sichbarkeit</button>
                            <button type="button" onclick="switchTab('messages')">Messages</button>
                        </div>
                    </div>
                </div>

                <div class="category">
                    <div class="header" id="h-3">
                        <button class="header-dropdown" id="header-3">
                            <img id="img-3" src="{{ asset('images/icon/expand.svg') }}">
                            <h1>Sicherheit</h1>
                        </button>
                    </div>
                    <div class="content-dropdown" id="menu-3">
                        <div>
                            <button type="button" onclick="switchTab('data')">Datenverwaltung</button>
                            <button type="button" onclick="switchTab('activity')">Aktivitäten</button>
                            <button type="button" onclick="switchTab('login')">Login</button>
                            <button type="button" onclick="switchTab('delete')">Account löschen</button>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" id="profile-data-form" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="content-div tab" id="profile">
                    <h1 class="cont-name">{{ $user->name }}</h1>
                    @include('profile.partials.settings_profile')
                </div>
                <div class="content-div tab" id="avatar">
                    <h1 class="cont-name">{{ $user->name }}</h1>
                    @include('profile.partials.settings_avatar')
                </div>
                <div class="content-div tab" id="presentation">
                    <h1 class="cont-name">{{ $user->name }}</h1>
                    @include('profile.partials.settings_presentation')
                </div>
                <div class="content-div tab" id="activity">
                    <h1 class="cont-name">{{ $user->name }}</h1>
                    @include('profile.partials.settings_activity')
                </div>

                <button id="openBtn" type="button"><img src="{{ asset('images/icon/save.svg')}}"></button>

                {{-- Korrektur des style-Attributs (Blade Syntax innerhalb von HTML) --}}
                <div id="banner-div" style="{{ $errors->any() ? 'display: flex !important;' : 'display: none;' }}">
                    <div id="save-div">
                        <div id="close-div">
                            @error('current_password')
                                <div style="display: flex; justify-content: center; flex-grow: 1">
                                    <p style="color: red; align-self: center; font-size: 0.85rem">{{ $message }}</p>
                                </div>
                            @enderror
                            <button id="banner-close" type="button"><svg width="2.5rem" height="2.5rem" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"><path fill="#000000" d="M195.2 195.2a64 64 0 0 1 90.496 0L512 421.504 738.304 195.2a64 64 0 0 1 90.496 90.496L602.496 512 828.8 738.304a64 64 0 0 1-90.496 90.496L512 602.496 285.696 828.8a64 64 0 0 1-90.496-90.496L421.504 512 195.2 285.696a64 64 0 0 1 0-90.496z"/></svg></button>
                        </div>
                        <div id="fun-div">
                            <div>
                                <label for="current_password">Passwort</label>
                                <input type="password" name="current_password" id="current_password" class="{{ $errors->has('current_password') ? 'is-invalid' : '' }}">
                            </div>
                            <a href="{{ route('password.request') }}">Passwort vergessen</a>
                            <button id="save-Btn" type="submit">Save</button>
                        </div>
                    </div>
                </div>
            </form>

            <script>
                function switchTab(tabId) {
                    document.querySelectorAll(".tab").forEach(el => el.style.display = 'none');
                    const target = document.getElementById(tabId);
                    if(target) target.style.display = 'block';
                }
            </script>
        </main>
        @include ('partials.footer')
    </body>
</html>
