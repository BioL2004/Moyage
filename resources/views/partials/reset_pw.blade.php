@if ($mode === 'reset_pw')
    <div class="div-login">
        <section class="login-box">
            <h2>Passwort zurücksetzen</h2>

            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form id="form" method="POST" action="{{ route('password.update') }}" novalidate>
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <input type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="username" placeholder=" " @error('email') aria-invalid="true" @enderror>
                    <label>E-Mail</label>

                    @error('email')
                        <div class="alert alert-danger" role="alert">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <input type="password" name="password" required autocomplete="new-password" placeholder=" " @error('password') aria-invalid="true" @enderror>
                    <label>Neues Passwort</label>

                    @error('password')
                        <div class="alert alert-danger" role="alert">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder=" " @error('password_confirmation') aria-invalid="true" @enderror>
                    <label>Passwort bestätigen</label>

                    @error('password_confirmation')
                        <div class="alert alert-danger" role="alert">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="form_button_In">Passwort zurücksetzen</button>
            </form>
        </section>
    </div>
@endif
