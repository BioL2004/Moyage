<!DOCTYPE html>
<html lang="de">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Events</title>
        <link rel="icon" type="image/png" href="{{ asset('images/pic/Moyage.png') }}">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

        <!--GSAP-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js"></script>
        <!--Fonts-->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Oxanium:wght@200..800&display=swap" rel="stylesheet">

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
                    fontName: "{{ $fontDetails['name'] }}",
                    darkmode: isDark
                };
                window.MoyageUserCity = @json($user?->profile?->city ?? null);
            })();
        </script>
        @vite(['resources/css/eventsStyle.scss', 'resources/js/events.js'])
    </head>
    <body>
        @include('partials.navbar')
        <main>
            <div id="map-wraper" style="position: relative; width: 100%;">
                <div id="svg-germany" style="height:100%; max-width: 30vw; position: relative; margin: 10vh auto;">
                    <p style="text-align: center; color: #666; padding: 2rem;">Karte wird geladen...</p>
                </div>
                <div id="map-tooltip" style="display: none; position: absolute; background: #333; color: #fff; padding: 5px 10px; border-radius: 4px; pointer-events: none; z-index: 10;"></div>
                <div id="map"></div>
            </div>

            <div id="input-fields">
                <div id="search-map">
                    <input type="text">
                    <button type="button"><img src="{{ asset('images/icon/search.svg') }}"></button>
                </div>

                <div id="event-search">
                    <div id="search"></div>
                    <div id="search-field">
                        <div id="search-Field" class="div-diver div-first">
                            <img class="search-anm" src="{{ asset('images/icon/expand.svg') }}">
                            <p>Event-Suche</p>
                            <img class="search-anm" src="{{ asset('images/icon/expand.svg') }}">
                        </div>
                        <div id="search-event" class="div-con"><input type="text"></div>

                        <div id="filter-Field" class="div-diver">
                            <img class="filter-anm" src="{{ asset('images/icon/expand.svg') }}">
                            <p>Filter</p>
                            <img class="filter-anm" src="{{ asset('images/icon/expand.svg') }}">
                        </div>
                        <div id="table" class="div-con">
                            <h3>Arten</h3>
                            <ul id="event-types">
                                <li><label><p class="animated-underline">Konzerte</p><input type="checkbox" data-filter="Konzerte"></label></li>
                                <li><label><p class="animated-underline">Partys & Clubs</p><input type="checkbox" data-filter="Partys & Clubs"></label></li>
                                <li><label><p class="animated-underline">Feste</p><input type="checkbox" data-filter="Feste"></label></li>
                                <li><label><p class="animated-underline">Ausstellungen</p><input type="checkbox" data-filter="Ausstellungen"></label></li>
                                <li><label><p class="animated-underline">Messen</p><input type="checkbox" data-filter="Messen"></label></li>
                                <li><label><p class="animated-underline">Flohmärkte</p><input type="checkbox" data-filter="Flohmärkte"></label></li>
                                <li><label><p class="animated-underline">Workshops</p><input type="checkbox" data-filter="Workshops"></label></li>
                            </ul>
                            <h3>Themen</h3>
                            <ul id="event-theme">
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

                        <ul id="other-div">
                            <li>Preis:<input name="min-price" type="number"> - <input name="max-price" type="number"></li>
                            <li>Besucher:<input name="min-visitors" type="number"> - <input name="max-visitors" type="number"></li>
                            <li style="flex-grow: 1; justify-content: center">Zeitraum:<img id="calendar-open" src="{{asset ('images/icon/calendar.svg')}}"><div id="date"><p id="s-d"></p><p id="e-d"></p></div></li>
                            <li style="flex-grow: 0; min-width: 15vw">
                                <p style="display: flex; justify-content: center; width: 50%">Umkreis: <span id="radius-km-value"></span></p>
                                <input type="range" id="radius-km" style="width: 5vw" min="1" max="50" value="50" step="1">
                            </li>
                        </ul>
                        <div id="event-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Event-Logo</th>
                                        <th>Name</th>
                                        <th>Standort</th>
                                        <th>Themen</th>
                                        <th>Von</th>
                                        <th>Bis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($markers as $marker)
                                        @php
                                            $themesArray = collect($marker->event_types ?? [])
                                                ->push($marker->other_tags)
                                                ->filter()
                                                ->values();

                                            $hashtagsArray = collect(explode(',', $marker->hashtags ?? ''))
                                                ->map(fn($h) => trim($h))
                                                ->filter()
                                                ->values();
                                        @endphp

                                        <tr
                                            data-id="{{ $marker->id }}"
                                            data-name="{{ strtolower($marker->name) }}"
                                            data-display-name="{{ $marker->name }}"
                                            data-city="{{ strtolower($marker->city ?? '') }}"
                                            data-lat="{{ $marker->lat }}"
                                            data-lng="{{ $marker->lng }}"
                                            data-themes='@json($themesArray)'
                                            data-hashtags='@json($hashtagsArray)'
                                            data-min-price="{{ $marker->min_price ?? '' }}"
                                            data-max-price="{{ $marker->max_price ?? '' }}"
                                            data-min-visitors="{{ $marker->min_s ?? '' }}"
                                            data-max-visitors="{{ $marker->max_s ?? '' }}"
                                            data-from="{{ $marker->from_d->format('Y-m-d') }}"
                                            data-to="{{ $marker->to_d->format('Y-m-d') }}"
                                            data-image="{{ $marker->getImageUrl() ?? asset('storage/placeholder.png') }}"
                                            data-description="{{ $marker->description }}"
                                            data-creator-url="{{ route('profile.show', $marker->user_id) }}"
                                            data-creator-name="{{ $marker->user->name }}"
                                            data-event-url="{{ $marker->link ?? '' }}"
                                            data-event-city="{{ $marker->city ?? '' }}"
                                            data-event-street="{{ $marker->street ?? '' }}"
                                            data-event-plz="{{ $marker->plz ?? '' }}"
                                            data-event-nr="{{ $marker->nr ?? '' }}"
                                            data-is-saved="{{ auth()->check() && $marker->savedBy->contains(auth()->id()) ? '1' : '0' }}"
                                            data-save-count="{{ $marker->savedBy->count() }}"
                                        >
                                            <!-- Event-Logo -->
                                            <td>
                                                @if($marker->getImageUrl())
                                                    <img src="{{ $marker->getImageUrl() }}" alt="Marker Bild" width="80" height="80" style="object-fit: cover; border-radius: 50%;">
                                                @else
                                                    <img src="{{ asset('storage/placeholder.png') }}" alt="Platzhalter" width="80" height="80" style="object-fit: cover; border-radius: 4px;">
                                                @endif
                                            </td>
                                            <!-- Name -->
                                            <td>{{ $marker->name }}</td>
                                            <!-- Standort -->
                                            <td>
                                                @if($marker->city)
                                                    {{ $marker->city }}
                                                @else
                                                    Keine Adresse angegeben
                                                @endif
                                            </td>
                                            <!-- Themen -->
                                            <td>
                                                @if($themesArray->isNotEmpty())
                                                    {{ $themesArray->implode(', ') }}
                                                @else
                                                    <span style="color: gray;">Keine Themen</span>
                                                @endif
                                            </td>
                                            <!-- Von -->
                                            <td>{{ $marker->from_d->format('d.m.Y') }}</td>
                                            <!-- Bis -->
                                            <td>{{ $marker->to_d->format('d.m.Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" style="text-align: center; color: gray; padding: 20px;">
                                                Aktuell sind keine Termine oder Marker verfügbar.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- EVENT DETAIL MODAL -->
                    @include('partials.event-discription')
                </div>

                <div id="calendar-div">
                    <div id="calendar-header"><div><p>Kalendar</p></div><img id="calendar-close" src="{{ asset('images/icon/close.svg') }}"></div>
                    @include('partials.calandar')
                    <button type="button" id="calendar-apply" class="div-diver" style="border-radius: 0 0 1rem 1rem; margin-top: -0.25rem;">Übernehmen</button>
                </div>
            </div>
        </main>
        @include('partials.footer')
    </body>
</html>
