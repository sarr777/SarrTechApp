<header>

    <div class="logo">
    <a href="#accueil">{{ $superUser->description}}</a>
    </div>
    <!-- boutton menu hamburger -->
    <input type="checkbox" id="check">
    <label for="check" class="checkbtn">
        <i class="fas fa-bars"></i>
    </label>
    <nav class="menu-links">
    <ul>
        <li><a href="#accueil" class="active">Accueil</a></li>
        <li><a href="#apropos">A propos</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#processus">Réalisation</a></li>
        <li><a href="#equipe">Equipe</a></li>
        <li><a href="#tmoignages">Temoignages</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a class="btn-start" href="{{ route('login')}}">Se Connecter</a></li>
    </ul>
    </nav>

</header>
