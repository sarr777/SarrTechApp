<section class="equipe">
    <!-- titre section -->
    <div class="titre-section">
        <h2>Notre equipe</h2>
        <span id="span1"><span id="span2"></span></span>
        <p>Une équipe créative et engagée, dédiée à la réussite de vos projets numériques.</p>
    </div>

    @if ($equipes->count() > 0)
    <div class="equipe-grid">
        @foreach ($equipes as $equipe)
        <div class="equipe-card">
            {{--
                class="w-100 h-100 object-fit-cover"
                width="70px" height="70px"
            --}}
            @if ($photo = $equipe->photo1 ?? $equipe->photo2)
                <img class="w-100 h-90 object-fit-cover" src="{{ asset($photo) }}" alt="{{ $equipe->nom }}">
            @else
                <span class="badge badge-secondary badge-pill">
                    <i class="fa fa-image"></i>Aucune photo
                </span>
            @endif

            <div class="equipe-info">
                <h3>{{ $equipe->nom }}</h3>
                <p>{{ $equipe->poste }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @else
        <div class="row">
            <div class="col-lg-12 text-center btn btn-danger" >
                <p>Il n y a aucune equipe present</p>
            </div>
        </div>
    @endif

    <span id="tmoignages"></span>
</section>
