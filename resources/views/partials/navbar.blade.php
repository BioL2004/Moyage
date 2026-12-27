@php
    $authUser = auth()->user();
    $avatarUrl = $authUser
        ?route('media.user', ['user' => $authUser->id, 'file' => "avatar.png"])
        : null;
@endphp
<!-- Navbar -->
<div id="Navbar">
    <div id="Nav-l">
        @auth
            @if($user->profile?->darkmode)
                <a class="hover" href="{{ route('moyage')}}"><img src="{{ asset('images/svg/Moyage_l.svg')}}" alt="Moyage Logo" id="Logo-nav"></a>
            @else
                <a class="hover" href="{{ route('moyage')}}"><img src="{{ asset('images/svg/Moyage.svg')}}" alt="Moyage Logo" id="Logo-nav"></a>
            @endif
        @else
            <a class="hover" href="{{ route('moyage')}}"><img src="{{ asset('images/svg/Moyage.svg')}}" alt="Moyage Logo" id="Logo-nav"></a>
        @endauth
    </div>

    <div id="Nav-c">
        <a href="#" id="news" class="hover" alt="News">News</a>
        <a href="#" id="support" class="hover" alt="Support">Support</a>
        <a href="#" id="about_Us" class="hover" alt="Über uns">Über uns</a>
        <a href="#" id="impressum" class="hover" alt="Impressum">Impressum</a>
    </div>

    @guest
        <div id="Nav-r">
            <a href="{{ route('login') }}" id="login" class="hover" alt="Login">Login</a>
            <a href="{{ route('registration') }}" id="register" class="hover" alt="Registrieren">Registrieren</a>
        </div>
    @endguest

    @auth
        <div id="Nav-r">
            <a id="Logo" class="hover" href="{{ route('profile.show', ['user' => $authUser->id]) }}">
                <img id="profile-nav"
                    src="{{ file_exists(public_path('user_data/avatars/user_' . $authUser->id . '.webp'))
                            ? asset('user_data/avatars/user_' . $authUser->id . '.webp') . '?v=' . ($authUser->profile->updated_at->timestamp ?? time())
                            : asset('user_data/defaults/default-avatar.webp') }}"
                    alt="Profilbild">
            </a>
        </div>
    @endauth
</div>

@auth
    <div class="profile-log">
        <div class="profile"></div>
        <ul class="sideboard">
            <li>
                <a href="{{ route('profile.show', ['user' => $authUser->id]) }}">
                    <img id="Logo-side"
                        src="{{ file_exists(public_path('user_data/avatars/user_' . $authUser->id . '.webp'))
                            ? asset('user_data/avatars/user_' . $authUser->id . '.webp') . '?v=' . ($authUser->profile->updated_at->timestamp ?? time())
                            : asset('user_data/defaults/default-avatar.webp') }}"
                        alt="Profilbild">
                </a>
            </li>
            <li><a class="clipboard" href="{{ route('markers.list') }}"><img src="{{ asset('images/icon/M_oyage.svg') }}" alt="events"></a></li>
            <li><a class="chats" href="#"><img src="{{ asset('images/icon/chat.svg') }}" alt="chats"></a></li>
            <li><a class="calendar" href="{{route ('calendar')}}"><img src="{{ asset('images/icon/calendar.svg') }}" alt="calendar"></a></li>
            <li><a class="settings" href="{{ route('profile.settings') }}"><img src="{{ asset('images/icon/settings.svg') }}" alt="settings"></a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <img src="{{ asset('images/icon/logout.svg') }}" alt="logout">
                    </button>
                </form>
            </li>
        </ul>
    </div>
@endauth
