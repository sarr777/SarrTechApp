<section class="services">
    <!-- titre section -->
    <div class="titre-section">
        <h2>Services</h2>
        <span id="span1"><span id="span2"></span></span>
        <p>Création de sites web performants, responsives et optimisés pour tous les écrans.</p>
    </div>

    @if ($services->count() > 0)
    <div class="content-services">

        @foreach ($services as $service)
        <div class="service-box">
            <div class="service-icon">
                @if ($photo = $service->photo1 ?? $service->photo2)
                    <img width="70px" height="70px" src="{{ asset($photo) }}" alt="{{ $service->nom }}">
                @else
                    <span class="badge badge-secondary badge-pill">
                        <i class="fa fa-image"></i>Aucune photo
                    </span>
                @endif  
            </div>

            <h3>{{ $service->nom }}</h3>

            <p>{{ $service->description }}</p>
        </div>
        @endforeach
    </div>
    @else
        <div class="row">
            <div class="col-lg-12 text-center btn btn-danger" >
                <p>Il n y a aucune service present</p>
            </div>
        </div>
    @endif

    <span id="processus"></span>
</section>
