{{-- Section Head --}}
@include('sections.auth.head')

<div class="login-box">
    <!-- Button retour -->
    <div class="back-icon mb-4">
        <a class="text-white" href="{{ route('login') }}">
        <i class="bi bi-arrow-left-circle"></i>
        Retour
        </a>
    </div>


    <!-- Titre -->
    <div class="mb-4 text-sm text-white">
        Mot de passe oublié ? Pas de souci. Indiquez-nous simplement votre adresse e-mail et nous vous enverrons un lien de réinitialisation de mot de passe qui vous permettra d’en choisir un nouveau.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Formulaire -->
    <form method="POST" action="{{ route('password.email') }}">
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

        <!-- Bouton -->
        <button type="submit" class="btn btn-login">
            Lien de réinitialisation par e-mail
        </button>

    </form>

</div>
