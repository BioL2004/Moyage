<!DOCTYPE html>
<html lang="de">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Main1</title>
        <link rel="icon" type="image/png" href="{{ asset('images/pic/Moyage.png') }}">

        <!--GSAP-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js"></script>

        <!--Style-->

        @php
            /** @var \App\Models\User*/
            $user = auth()->user();

            if ($user) {
                $fontDetails = $user->profile->getFontDetails();
                $isDark = (bool) $user->profile->darkmode;
            } else {
                $fontDetails = ['name' => 'Outfit', 'url' => 'https://fonts.googleapis.com/css2?family=Outfit:wght@400;700'];
                $isDark = false;
            }
        @endphp

        @if($fontDetails['url'])
            <link rel="stylesheet" href="{{ $fontDetails['url'] }}&display=swap">
        @endif

        <style id="moyage-dynamic-styles">
            :root {
                --selected-font: '{{ $fontDetails['name'] }}', sans-serif;
            }
            body, html, * {
                font-family: var(--selected-font);
            }
        </style>
        <script>
            (function() {
                const isDark = {{ $isDark ? 'true' : 'false' }};
                if (isDark) document.documentElement.classList.add('dark-theme');
                window.MoyageConfig = {
                    background: "{{ $user?->profile?->getBackgroundUrl() ?? asset('user_data/defaults/default-background.webp') }}",
                    fontName: "{{ $fontDetails['name'] }}",
                    darkmode: isDark
                };
            })();
        </script>

        @vite(['resources/css/calendar.scss', 'resources/js/calendar-site.js'])
    </head>
    <body>
        @include('partials.navbar')
        <div id="calendar">
            @include('partials.calandar', ['entries' => $entries, 'type' => 'entries'])

            <div id="add-button">
                <img src="{{ asset('images/icon/add.svg') }}" alt="Termin hinzufügen">
            </div>
        </div>
        <div id="add-event">
            <div id="header">
                <img id="back-btn" src="{{ asset('images/icon/expand.svg') }}">
                <div><img id="close-btn" src="{{ asset('images/icon/close.svg') }}"></div>
            </div>
            <form method="POST" id="form" action="{{ route('add-event.attempt') }}" enctype="multipart/form-data">
            @csrf
                <div id="modes">
                    <div id="event-modes">
                        <div id="0-type" class="add-event-type">
                            <img src="{{ asset('images/icon/mann.svg') }}">
                            <p>Privat</p>
                        </div>
                        <div id="1-type" class="add-event-type">
                            <img src="{{ asset('images/icon/group.svg') }}">
                            <p>Treffen</p>
                        </div>
                        @if($user?->profile?->is_business)
                            <div id="2-type" class="add-event-type">
                                <img src="{{ asset('images/icon/event.svg') }}">
                                <p>Veranstaltung</p>
                            </div>
                        @endif
                        <input type="hidden" id="input-type" name="type">
                    </div>

                    <div id="mode-details">
                        <div id="f11-details" class="f1-details">
                            <div class="form-group">
                                <input type="text" name="name" required placeholder=" ">
                                <label>Name*</label>
                            </div>
                            <div id="event-pic-div">
                                <input id="event-pic-input" name="event-pic" type="file">
                                <img id="event-pic" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200'%3E%3Crect width='200' height='200' fill='%23e0e0e0'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23999'%3E Kein Bild%3C/text%3E%3C/svg%3E">
                            </div>
                        </div>
                        <div style="width: 50%; padding: 1rem;">
                            <div class="f1-details">
                                <div class="form-group">
                                    <input type="text" name="city" placeholder="">
                                    <label>Stadt</label>
                                </div>
                                <div class="form-group">
                                    <input type="number" name="plz" placeholder="">
                                    <label>Postleitzahl</label>
                                </div>
                            </div>
                            <div class="f1-details">
                                <div class="form-group">
                                    <input type="text" name="street" placeholder="">
                                    <label>Straße</label>
                                </div>
                                <div class="form-group">
                                    <input type="number" name="nr" placeholder="">
                                    <label>Nr.</label>
                                </div>
                            </div>
                            <div class="f1-details">
                                <div class="form-group">
                                    <input type="date" name="from-d" required placeholder="">
                                </div>
                                <p>-</p>
                                <div class="form-group">
                                    <input type="date" name="to-d" required placeholder="">
                                </div>
                            </div>
                            <input type="hidden" id="hidden-lat" name="lat">
                            <input type="hidden" id="hidden-lng" name="lng">
                            <input type="hidden" id="hidden-bundesland" name="bundesland">
                            <input type="hidden" id="hidden-landkreis" name="landkreis">
                        </div>
                        <div class="next"><img src="{{ asset('images/icon/Go.svg') }}"></div>
                    </div>

                    <div id="theme-dis">
                        <div style="width: 50%; display: flex; justify-content: space-evenly; height: 100%; flex-direction: column; padding: 1rem">
                            <div class="f1-details">
                                <p class="form-p">Link:</p>
                                <div class="form-group">
                                    <input type="text" id="href" name="link" placeholder="">
                                    <label>Verlinkung</label>
                                </div>
                            </div>
                            <div class="f1-details">
                                <p class="form-p">Gästelimit:</p>
                                <div class="form-group">
                                    <input type="number" id="min-size" name="min-s" placeholder="">
                                    <label>min</label>
                                </div>
                                <p>-</p>
                                <div class="form-group">
                                    <input type="number" id="max-size" name="max-s" placeholder="">
                                    <label>max.</label>
                                </div>
                            </div>
                            <div class="f1-details">
                                <p class="form-p">Preis:</p>
                                <div class="form-group">
                                    <input type="number" step="0.01" id="min-price" name="min-price" placeholder="">
                                    <label>min.</label>
                                </div>
                                <p>-</p>
                                <div class="form-group">
                                    <input type="number" step="0.01" id="max-price" name="max-price" placeholder="">
                                    <label>max.</label>
                                </div>
                            </div>
                            <div class="f1-details">
                                <p class="form-p">Tag:</p>
                                <div class="form-group">
                                    <input type="text" id="other-tags" name="other-tags" placeholder="">
                                    <label>Andere Tags</label>
                                </div>
                            </div>
                        </div>
                        <div style="width: 50%; display: flex; flex-direction: column; padding: 1rem">
                            <div id="specs">
                                <ul id="event-types">
                                    <li><label><p class="animated-underline">Konzerte</p><input type="checkbox" data-filter="Konzerte"></label></li>
                                    <li><label><p class="animated-underline">Partys & Clubs</p><input type="checkbox" data-filter="Partys & Clubs"></label></li>
                                    <li><label><p class="animated-underline">Feste</p><input type="checkbox" data-filter="Feste"></label></li>
                                    <li><label><p class="animated-underline">Ausstellungen</p><input type="checkbox" data-filter="Ausstellungen"></label></li>
                                    <li><label><p class="animated-underline">Messen</p><input type="checkbox" data-filter="Messen"></label></li>
                                    <li><label><p class="animated-underline">Flohmärkte</p><input type="checkbox" data-filter="Flohmärkte"></label></li>
                                    <li><label><p class="animated-underline">Workshops</p><input type="checkbox" data-filter="Workshops"></label></li>
                                    <li><label><p class="animated-underline">Comedy</p><input type="checkbox" data-filter="Comedy"></label></li>
                                    <li><label><p class="animated-underline">Tech</p><input type="checkbox" data-filter="Tech"></label></li>
                                    <li><label><p class="animated-underline">Networking</p><input type="checkbox" data-filter="Networking"></label></li>
                                    <li><label><p class="animated-underline">Gaming</p><input type="checkbox" data-filter="Gaming"></label></li>
                                    <li><label><p class="animated-underline">Musik</p><input type="checkbox" data-filter="Musik"></label></li>
                                    <li><label><p class="animated-underline">Kultur</p><input type="checkbox" data-filter="Kultur"></label></li>
                                    <li><label><p class="animated-underline">Essen & Trinken</p><input type="checkbox" data-filter="Essen & Trinken"></label></li>
                                    <li><label><p class="animated-underline">Familie & Kinder</p><input type="checkbox" data-filter="Familie & Kinder"></label></li>
                                </ul>
                            </div>
                        </div>
                        <div class="next"><img src="{{ asset('images/icon/Go.svg') }}"></div>
                        <input id="hidden-types" name="hidden-types" type="hidden">
                    </div>

                    <div id="discriptions">
                        <div class="dis-txt">
                            <textarea class="text-box" name="description" rows="20" maxlength="400"></textarea>
                            <label>Beschreibung</label>
                            <span id="dis-count">0/400</span>
                        </div>
                        <div class="dis-txt">
                            <textarea class="text-box" name="hashtags" rows="5" maxlength="100"></textarea>
                            <label>Hashtags</label>
                            <span id="hash-count">0/100</span>
                        </div>
                        <div id="submit"><button type="submit"><img src="{{ asset('images/icon/Go.svg') }}"></button></div>
                    </div>
                </div>
                @if ($errors->any())
                    <div style="background:red; color:white; padding:1rem; margin-bottom:1rem;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </form>
        </div>
        <div id="day-drawer">
            <div class="day-drawer-content">
                <aside class="calendar-day-panel">
                    <h3 class="calendar-day-title">Einträge</h3>
                    <div class="calendar-day-list">Wähle einen Tag aus.</div>
                </aside>

        <div id="event-discription" style="display: none">
            <div id="event-dis-close">
                <img src="{{ asset('images/icon/expand.svg') }}" style="rotate: 90deg" alt="Schließen">
            </div>
            <div id="event-dis">
                <h1 id="dis-name"></h1>

                <div id="ev-dis-1">
                    <div id="ev-dis-1-pic">
                        <img id="dis-image" src="" alt="Marker Bild">
                    </div>
                    <div id="ev-dis-1-right">
                        <div id="ev-dis-1-but-sub">
                            <div class="ev-dis-1">
                                <div><p id="dis-saved">0 Gespeichert</p></div>
                                <div><p id="dis-views">0 Views</p></div>
                            </div>
                            <div class="ev-dis-1">
                                <div id="dis-share-btn"><p>Teilen</p></div>
                                @auth
                                    <div id="dis-save-remember"><p>Merken</p></div>
                                @else
                                    <div><a style="color: black; text-decoration: none" href="{{ route('login') }}">Merken</a></div>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>

                <div id="ev-dis-2col">
                    <div class="dis-col">
                        <ul id="dis-themes"></ul>
                        <div id="dis-info-box">
                            <div class="ev-dis-2-profile"><p id="dis-event-loc"></p></div>
                            <div class="ev-dis-2-profile"><p id="dis-event-price"></p></div>
                            <div class="ev-dis-2-profile">
                                <p>Link:</p>
                                <a href="#" id="dis-event-link" target="_blank" rel="noopener noreferrer"></a>
                            </div>
                            <div class="ev-dis-2-profile">
                                <p>Ersteller:</p>
                                <a href="#" id="dis-creator-link"></a>
                            </div>
                        </div>
                    </div>
                    <div class="dis-col">
                        <ul id="dis-hashtags"></ul>
                        <div id="dis-box">
                            <p id="dis-description"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            </div>
            <button type="button" class="day-drawer-toggle" aria-label="Einträge ein- oder ausblenden" aria-expanded="false"></button>
        </div>

        @include('partials.footer')
    </body>
</html>
