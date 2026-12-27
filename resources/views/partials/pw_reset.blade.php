<div class="div-login">
    <section class="login-box">
        <h2>Passwort zurücksetzen</h2>

        <form id="form" action="{{ route('password.email') }}" method="POST">
            @csrf

            <div class="form-group">
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder=" "
                >
                <label>E-Mail</label>
            </div>

            @error('email')
                <div>{{ $message }}</div>
            @enderror

            @if (session('status'))
                <div>{{ session('status') }}</div>
            @endif

            <button type="submit" class="form_button_In">
                Weiter
            </button>
        </form>
    </section>
</div>
