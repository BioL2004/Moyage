<!doctype html>
<html lang="de">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login & Registrieren</title>
        <link rel="icon" type="image/png" href="{{ asset('images/pic/Moyage.png') }}">
        <!--Fonts-->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <!--Permantent Marker-->
            <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&display=swap" rel="stylesheet">

            <!--Roboto Mono-->
            <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">

        <!--Scss-->
            @vite(['resources/css/authenty_style.scss'])
        <!--JS-->

    </head>
    <body>
        @include('partials.navbar')

        <main>
            @if (($mode ?? '') === 'login')
                @include('partials.login')
            @elseif (($mode ?? '') === 'pw_reset')
                @include('partials.pw_reset')
            @elseif (($mode ?? '') === 'reset_pw')
                @include('partials.reset_pw')
            @elseif (($mode ?? '') === 'regist')
                @include('partials.registration')
            @endif
        </main>

        @include('partials.footer')
    </body>
</html>
