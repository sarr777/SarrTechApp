{{-- Section Head --}}
@include('sections.auth.head')

<div class="login-box">
    <!-- Button retour -->
    <div class="back-icon mb-3">
        <a class="text-white" href="{{ route('login') }}">
        <i class="bi bi-arrow-left-circle"></i>
        Retour
        </a>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email -->
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-envelope-fill"></i>
            </span>

            <input type="email" name="email" :value="old('email', $request->email)" required
            class="form-control" placeholder="Entrez votre email">

            <x-input-error :messages="$errors->get('email')" class="text-white mt-2" />
        </div>

        <!-- Password -->
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-lock-fill"></i>
            </span>

            <input type="password" name="password" required
            class="form-control" placeholder="Nouveaux password">
            <x-input-error :messages="$errors->get('password')" class="text-white mt-2" />
        </div>   

        <!-- Confirm Password -->
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-lock-fill"></i>
            </span>

            <input type="password" name="password_confirmation" required
            class="form-control" placeholder="Nouveaux password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="text-white mt-2" />
        </div>

        <!-- Bouton -->
        <button type="submit" class="btn btn-login">
            Reset Password
        </button>

    </form>

</div>
