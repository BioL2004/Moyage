<!-- Footer -->
<div id="div-footer-div">
    <div id="footer-divider"></div>
        <div id="div-footer">
            <div id="footer">
                <div id ="Logo-footer">
                    @auth
                        @if($user->profile?->darkmode)
                            <img src="{{ asset('images/svg/Moyage_l.svg') }}" alt="Moyage Logo" id="logo-foo">
                        @else
                            <img src="{{ asset('images/svg/Moyage.svg') }}" alt="Moyage Logo" id="logo-foo">
                        @endif
                    @else
                        <img src="{{ asset('images/svg/Moyage.svg') }}" alt="Moyage Logo" id="logo-foo">
                    @endauth
                    <div style="display: flex">
                        <a href="#"><img class="icon" src="{{ asset('images/icon/Facebook_Logo_Primary.png') }}" alt="facebook"></a>
                        <a href="https://www.instagram.com/moyage_official?igsh=MzlpNzdxNXA1cXF6"><img class="icon" src="{{ asset('images/icon/Instagram_Glyph_Gradient.png') }}" alt="instagram"></a>
                    </div>
                </div>
                <div id="Kontakt-footer">
                    <p style="font-weight: bold; font-size: clamp(1.5em, 2vw, 3em); margin-bottom: .75vh;" alt="Moyage">Moyage</p>
                    <p alt="Straße">Straße</p>
                    <p alt="PLZ Stadt">PLZ Stadt</p>
                    <p alt="Telefon">Tel.</p>
                </div>
                <div id="Others-footer">
                    <a href="#" alt="Impressum">Impressum</a>
                    <a href="#" alt="Datenschutz">Datenschutz</a>
                    <a href="#" alt="Kontakt">Kontakt</a>
                    <p></p>
                    <a href="#" alt="Cookies">Cookies</a>
                </div>
            </div>
        </div>
    </div>
</div>
