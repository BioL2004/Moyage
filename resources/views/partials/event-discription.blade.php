<div id="event-discription" style="display: none">
    <div id="event-dis-close">
        <img src="{{ asset('images/icon/expand.svg')}}" style="rotate: 90deg">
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

        <!-- NEU: Themen + Hashtags in EINER gemeinsamen Box -->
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

