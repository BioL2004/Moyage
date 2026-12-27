<div class="div-login">
    <section class="login-box">
        <h2>Registrierung</h2>

        <form method="POST" action="{{ route('register.attempt') }}">
            @csrf
            <div class="form-group" style="margin-bottom: 0.5vh;">
                <input type="text" name="user" required placeholder=" ">
                <label>User</label>
            </div>

            <div class="form-group" style="margin-bottom: 0.5vh;">
                <input type="text" name="email" required placeholder=" ">
                <label>E-Mail</label>
            </div>

            <div class="form-group" style="margin-bottom: 0.5vh;">
                <input type="password" name="password" required placeholder=" ">
                <label>Passwort</label>
            </div>

            <div class="form-group">
                <input type="password" name="whd_password" required placeholder=" ">
                <label>Passwort wiederholen</label>
            </div>

            <button type="submit" class="form_button_In">
                Weiter
            </button>
        </form>
        <button id="Login" class="form_button_In">
            Login
            <script>
                document.getElementById("Login").onclick = function() {
                    location.href = "{{ route('login') }}"
                }
            </script>
        </button>
    </section>
</div>

