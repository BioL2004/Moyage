<!DOCTYPE html>
<html lang="de">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Main1</title>
        <link rel="icon" type="image/png" href="{{ asset('images/pic/Moyage.png') }}">

        <!-- GSAP global -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js"></script>
        <!--Fonts-->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <!--Permantent Marker-->
            <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&display=swap" rel="stylesheet">

            <!--Roboto Mono-->
            <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
            <!--Outfit-->
            <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
        <!--CSS/JS-->
        @vite('resources/css/mainStyle.scss', 'resources/js/ujs/cs.js', 'resources/js/ujs/scene.js', 'resources/js/ujs/txt.js', 'resources/js/ujs/profile.js')
    </head>
    <body>
        @include('partials.navbar')
        <main>
            <!--Start-->
            <div id ="Con">
                <div id="Con1">
                    <p id="t1">Explore</p>
                    <p id="t2">Your</p>
                    <div id="Con1-Txt">
                        <p id="ct1">Life</p>
                        <p id="ct2">World</p>
                        <p id="ct3">Future</p>
                    </div>
                </div>
                <div id="divider"></div>
            </div>

            <!--Content1-->
            <div id="Con2">
                <div id="Scene"></div>
                <div id="div-Txt">
                    <section class="txt">
                        <p id="c2t1">
                            Hier siehst du eine unserer Karten. Sie hilft dir dabei, zu erkennen, welche Aufträge aktuell verfügbar sind.
                        </p>
                    </section>
                    <section class="txt">
                        <p id="c2t1-0">
                            In dieser vereinfachten Ansicht kannst du die Regionen direkt auf der Karte auswählen.
                        </p>
                    </section>
                    <section class="txt">
                        <p id ="c2t1-1">
                            Normalerweise lässt sich die Region links neben der Karte bestimmen, während rechts die verfügbaren Aufträge angezeigt werden.
                            Wenn du mit der Maus über die Karte fährst, werden dir die verfügbaren Bereiche angezeigt, die du anschließend genauer auswählen kannst.
                        </p>
                    </section>
                    <section class="txt">
                        <p id="c2t2">
                            In unserem Beispiel wählen wir den Bereich <strong>Bayern</strong>.
                        </p>
                    </section>
                    <section class="txt">
                        <p id="c2t2-1">
                            Anschließend kannst du dir die einzelnen Bezirke ansehen, um deinen gewünschten Standort zu finden.
                            Klicke einfach auf den Bereich, und rechts erscheinen die passenden Aufträge.
                        </p>
                    <section class="txt">
                        <p id="c2t3">
                            Nun kannst du die Aufträge durchsehen und den auswählen, der am besten zu dir passt.
                            Sobald du einen Auftrag annimmst, kannst du direkt starten – viel Erfolg dabei!
                        </p>
                    </section>
                    <section class="txt">
                        <p id="c2t4">
                            Beachte: Je genauer du deinen Bereich eingrenzt, desto weniger allgemeine (remote) Aufträge werden angezeigt.
                            Das ist besonders dann hilfreich, wenn du gezielt vor Ort arbeiten möchtest – so findest du schneller passende Jobs und hast weniger Konkurrenz.
                        </p>
                    </section>
                </div>
            </div>

            <!--Slide Show-->
            <div id="Con4">
                <div id="carousel">
                    <div id="filter-left"></div>
                    <div class="group">
                        <a href="#"><img class="card" src="{{ asset('images/pic/berliner_dom.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/cheese.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/dresden.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/ship.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/warschau.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/winterpalast.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/Berlin.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/bahn_hamburg.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/Prag.jpg') }}"></a>
                    </div>
                    <div aria-hidden class="group">
                        <a href="#"><img class="card" src="{{ asset('images/pic/berliner_dom.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/cheese.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/dresden.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/ship.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/warschau.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/winterpalast.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/Berlin.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/bahn_hamburg.jpg') }}"></a>
                        <a href="#"><img class="card" src="{{ asset('images/pic/Prag.jpg') }}"></a>
                    </div>
                    <div id="filter-right"></div>
                </div>
            </div>

            <div id="div-sceneAnm">
                <a id="wrapper" href="{{ route('registration') }}">
                    <div id="scene-container"></div>
                    @vite('resources/js/ujs/scene-Anm.js')
                    <div id="hide-div">
                        <p id="hide-div-txt">Hier kannst du dich anmelden</p>
                    </div>
                </a>
            </div>
        </main>
        @include('partials.footer')
    </body>
</html>
