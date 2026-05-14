<div class="login-box">
    <!-- Button retour -->
    <div class="back-icon">
        <a class="text-white" href="{{ route('vitrine') }}">
        <i class="bi bi-arrow-left-circle"></i>
        Retour
        </a>
    </div>

    <!-- Icon -->
    <div class="logo-icon">
        <i class="bi bi-person-circle"></i>
    </div>

    <!-- Titre -->
    <h1 class="login-title">
        Connexion
    </h1>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Formulaire -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-envelope-fill"></i>
            </span>

            <input type="email" name="email" :value="old('email')" required
            class="form-control" placeholder="Entrez votre email">

            <x-input-error :messages="$errors->get('email')" class="text-white mt-2" />
        </div>

        <!-- Password -->
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-lock-fill"></i>
            </span>

            <input type="password" name="password" required
            class="form-control" placeholder="Mot de passe">
            <x-input-error :messages="$errors->get('password')" class="text-white mt-2" />
        </div>

        <!-- Options -->
        <div class="options">

            <!-- Remember Me & Mot de passe oublié -->
            <div class="form-check">
                <input class="form-check-input"
                type="checkbox" name="remember" id="remember">

                <label class="form-check-label"
                    for="remember">
                    Remember me
                </label>
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-password">
                    Mot de passe oublié ?
                </a>
            @endif
        </div>

        <!-- Bouton -->
        <button type="submit" class="btn btn-login">
            Se connecter
        </button>

        <!-- Inscription -->
        <div class="back-text mt-4 ">

            <a class="underline fw-bold text-white" href="{{ route('vitrine') }}"> Retour vers accueil </a>
            {{-- <a href="#">
                Inscrivez-vous
            </a> --}}
        </div>

    </form>

</div>
