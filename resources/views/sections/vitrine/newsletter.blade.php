<span id="newsletters"></span>
<section class="newsletters">

    <div class="section-newsletter">
        <!-- text -->
        <div class="text-newsletter">
            <h2>S'inscrire à notre Newsletter</h2>

            <p>Abonnez-vous à notre newsletter et recevez nos dernières actualités,
            conseils et offres exclusives directement dans votre boîte mail.
            </p>

            <form action="{{ route('newsletters.store') }}" method="post" class="input-button-newsletter">
                <!-- Laravel CSRF -->
                @csrf

                <input type="email" name="email" id="email" placeholder="Adresse Email">
                <button type="submit">S'inscrire</button>
            </form>
        </div>

        <!-- Image -->
        <div class="image-newsletter">
            <img src="{{ asset('templates/templateVitrine/public/images/image-newsletter.png') }}" alt="image newsletter" >
        </div>
    </div>

</section>
