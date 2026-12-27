<div class="div-login">
    <section class="login-box">
        <h2>Login</h2>

        <form method="POST" id="form" action="{{ route('login.attempt') }}">
            @csrf
            <div class="form-group">
                <input type="text" name="user" required placeholder=" ">
                <label>User</label>
            </div>

            <div class="form-group">
                <input type="password" name="password" required placeholder=" ">
                <label>Password</label>
            </div>

            <div class="form_check">
                <label>
                    <input type="checkbox" name="remember" id="remember">
                    Remember me
                </label>
                <a href="{{ route('password.request') }}">Password vergessen?</a>
            </div>

            <button type="submit" class="form_button_In">
                Weiter
            </button>
        </form>

        <button id="Registrieren" class="form_button_In">
            Registrieren
            <script>
                document.getElementById("Registrieren").onclick = function() {
                    location.href = "{{ route('registration') }}";
                }
            </script>
        </button>
    </section>
</div>
