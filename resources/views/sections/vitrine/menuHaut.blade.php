<header>

    <div class="logo">
        <a href="#accueil">{{ $superUser->description }}</a>
    </div>

    <!-- checkbox caché -->
    <input type="checkbox" id="check">

    <!-- bouton hamburger -->
    <div class="checkbtn" id="menu-btn">
        <i class="fas fa-bars"></i>
    </div>

    <!-- menu links -->
    <nav class="menu-links" id="menu">
        <ul>
            <li><a href="#accueil" class="active">Accueil</a></li>
            <li><a href="#apropos">A propos</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#processus">Réalisation</a></li>
            <li><a href="#equipe">Equipe</a></li>
            <li><a href="#tmoignages">Temoignages</a></li>
            <li><a href="#contact">Contact</a></li>

            <li>
                <a class="btn-start" href="{{ route('login') }}">
                    Se Connecter
                </a>
            </li>
        </ul>
    </nav>

</header>

{{-- <header>

    <div class="logo">
        <a href="#">LOGO</a>
    </div>

    <!-- bouton hamburger -->
    <div class="checkbtn" id="menu-btn">
        <i class="fas fa-bars"></i>
    </div>

    <!-- menu -->
    <nav class="menu-links" id="menu">
        <ul>
            <li><a href="#" class="active">Accueil</a></li>
            <li><a href="#">A propos</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
    </nav>

</header> --}}
