<!DOCTYPE html>
<html lang="de">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $user->name }} | Moyage</title>
        <link rel="icon" type="image/png" href="{{ asset('images/pic/Moyage.png') }}">

        <!-- Externe Ressourcen -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        @php
            /** @var \App\Models\User|null $visitor */
            $visitor = auth()->user();

            // 1. STYLING (Vom BESUCHER)
            if ($visitor && $visitor->profile) {
                $fontDetails = $visitor->profile->getFontDetails();
                $isDark = (bool) $visitor->profile->darkmode;
            } else {
                // ABSOLUTER FALLBACK (Für Gäste oder User ohne Profil)
                $fontDetails = ['name' => 'Outfit', 'url' => 'https://fonts.googleapis.com/css2?family=Outfit:wght@400;700'];
                $isDark = false; // Standard: White Mode
            }

            // 2. INHALT (Vom PROFIL-INHABER)
            $bgUrl = $user->profile?->getBackgroundUrl() ?? asset('user_data/defaults/default-background.webp');
        @endphp

        <!-- 1. Fonts & CSS Variablen -->
        @if($fontDetails['url'])
            <link rel="stylesheet" href="{{ $fontDetails['url'] }}&display=swap">
        @endif

        <style id="moyage-dynamic-styles">
            :root {
                --selected-font: '{{ $fontDetails['name'] }}', sans-serif;
                --dynamic-bg: url('{{ $bgUrl }}');
            }

            /* Globaler Override für Konsistenz */
            body, html, * {
                font-family: var(--selected-font);
            }
        </style>

        <!-- 2. Darkmode & Config (Sofort ausführen gegen Flackern) -->
        <script>
            (function() {
                const isDark = {{ $isDark ? 'true' : 'false' }};
                if (isDark) document.documentElement.classList.add('dark-theme');

                window.MoyageConfig = {
                    fontName: "{{ $fontDetails['name'] }}",
                    background: "{{ $bgUrl }}",
                    darkmode: isDark
                };
            })();
        </script>

        @vite(['resources/css/profile_style.scss', 'resources/js/profile_style.js'])
    </head>
    <body class="{{ ($user->settings?->darkmode ?? 0) ? 'dark-theme' : '' }}">
        @include ('partials.navbar')

        <main>
            <!--Profile-->
            <div id="profile">
                <!--Profile-Pic-->
                <div id="profile-pic">
                    <h1>{{ $user->name }}</h1>
                        <img id="avatar" src="{{ asset('user_data/avatars/user_' . $user->id . '.webp') }}" alt="Profilbild von {{ $user->name }}">
                    <div id="container">
                        <div id="box">
                            Bio
                        </div>
                        <button id="more">
                            <span id="more-text">mehr</span>
                            <img class="rotate-anm" src="{{ asset('images/icon/expand.svg') }}">
                        </button>
                    </div>
                </div>

                <!--User-Info-->
                <div id="profile-info">
                    <div id="info">
                        <b>Follower</b>
                        <b>Folgt</b>
                        <b>Beiträge</b>
                    </div>
                    @guest
                        <div class="profile-function">
                            <a href="{{ route('login') }}">Folgen</a>
                            <a href="{{ route('login') }}">Nachricht</a>
                        </div>
                    @endguest
                    @auth
                        @if(auth()->id() === $user->id)
                            <div class="profile-function">
                                <a class="fun-button" href="{{ route('profile.settings') }}">Bearbeiten</a>
                                <button class="fun-button" type="button" id="openBtn">Posten</button>
                            </div>
                        @else
                            <div class="profile-function">
                                <form action="{{ route('relationship.update') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="target_id" value="{{ $user->id }}">

                                    @if($isFollowing)
                                        <input class="fun-button" type="hidden" name="type" value="none">
                                        <button class="profile-btn" type="submit" class="fun-button">Entfolgen</button>
                                    @else
                                        <input class="fun-button" type="hidden" name="type" value="subscriber">
                                        <button class="profile-btn" type="submit" class="fun-button">Folgen</button>
                                    @endif
                                </form>
                                <button class="fun-button">Nachricht</a>
                            </div>
                        @endif
                    @endauth
                    <div id="profile-message">
                        <div>
                            <p>Wenn ich posten will werd ich Briefträger</p>
                        </div>
                    </div>
                </div>
            </div>

            <!--Content-->
            <div id="profile-content">
                <div class="post-grid">
                    @forelse($posts as $post)
                        <div class="post-item">
                            <a href="{{ $post->url }}">
                                {{-- Hier nutzen wir deinen Thumbnail-Accessor --}}
                                <img src="{{ $post->thumbnail_url }}" alt="Post von {{ $user->name }}" loading="lazy">
                            </a>
                        </div>
                    @empty
                        <div class="no-posts">
                            <p>Noch keine Beiträge vorhanden.</p>
                        </div>
                    @endforelse
                </div>
            </div>
            <div id="banner-div">
                <div id="up-header"><button style="cursor: pointer;" type="button" id="banner-close"><svg width="2.5rem" height="2.5rem" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"><path fill="#000000" d="M195.2 195.2a64 64 0 0 1 90.496 0L512 421.504 738.304 195.2a64 64 0 0 1 90.496 90.496L602.496 512 828.8 738.304a64 64 0 0 1-90.496 90.496L512 602.496 285.696 828.8a64 64 0 0 1-90.496-90.496L421.504 512 195.2 285.696a64 64 0 0 1 0-90.496z"/></svg></button></div>
                <div id="up-buttons">
                    <button id="public" class="up-select">Öffentlich</button>
                    <button id="abo" class="up-select">Abonnenten</button>
                    <button id="friends" class="up-select">Freunde</button>
                    <button id="familie" class="up-select">Familie</button>
                    <button id="private" class="up-select">Privat</button>
                </div>
            </div>
        </main>

        @include ('partials.footer')
    </body>
</html>

