<span id="contact"></span>
<section class="contact">
    <!-- titre section -->
    <div class="titre-section">
        <h2>Contact</h2>
        <span id="span1"><span id="span2"></span></span>
        <p>Parlons de votre projet et donnons vie à vos idées dès aujourd’hui.</p>
    </div>

    <div class="container">
        <!-- Envoyez-nous un message -->
        <div class="content-infos">
            <div class="contact-items">
                <div class="icons-contact">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <div class="text-contact">
                    <h3>Adresse</h3>
                    <p>{{ $superUser->adresse}}</p>
                </div>
            </div>
            <div class="contact-items">
                <div class="icons-contact">
                    <i class="bi bi-phone"></i>
                </div>
                <div class="text-contact">
                    <h3>Téléphone</h3>
                    <p>{{ $superUser->tel1}} | {{ $superUser->tel2}}</p>
                </div>
            </div>
            <div class="contact-items">
                <div class="icons-contact">
                    <i class="bi bi-envelope"></i>
                </div>
                <div class="text-contact">
                    <h3>Email</h3>
                    <p id="text-email">{{ $superUser->email}}</p>
                </div>
            </div>
        </div>

        <!-- mes infos -->
        <div class="content-send-message">
            <h2>Envoyez-nous un message</h2>

            <form action="{{ route('contacts.store') }}" method="post">
                <!-- Laravel CSRF -->
                @csrf

                <input type="text" name="nom" placeholder="Nom complet" required>
                <input type="email" name="email" placeholder="Adresse email" required>
                <input type="tel" name="tel" placeholder="Numéro de téléphone" required>
                <textarea name="message" placeholder="Votre message" required></textarea>

                <button type="submit">Envoyer</button>
            </form>
        </div>
    </div>

</section>
