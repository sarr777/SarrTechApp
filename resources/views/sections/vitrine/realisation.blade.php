<section class="process">
    <!-- titre section -->
    <div class="titre-section">
        <h2>Réalisation</h2>
        <span id="span1"><span id="span2"></span></span>
        <p>De l’analyse à la mise en ligne, je vous accompagne à chaque étape du projet.</p>
    </div>

    @if ($realisations->count() > 0)
    <div class="process-container">
        @foreach ($realisations as $realisation)
        <div class="process-card">
            <div class="step">{{ $loop->iteration }}</div>
            @if ($photo = $realisation->photo1 ?? $realisation->photo2)
                <img src="{{ asset($photo) }}" alt="{{ $realisation->nom }}">
            @else
                <span class="badge badge-secondary badge-pill">
                    <i class="fa fa-image"></i>Aucune photo
                </span>
            @endif

            <h3>{{ $realisation->nom }}</h3>

            <p>{{ $realisation->description }}</p>

            <button type="button" >Read More</button>
        </div>
        @endforeach
    </div>
    @else
        <div class="row">
            <div class="col-lg-12 text-center btn btn-danger" >
                <p>Il n y a aucune realisation present</p>
            </div>
        </div>
    @endif


    @if ($realisations->count() > 0)
    <div class="skills-grid">
        @foreach ($realisations->chunk(ceil($realisations->count() / 2)) as $chunk)
        <div class="skills-column">
            @foreach ($chunk as $realisation)
            <div class="skill">
                <div class="skill-title">
                    <span>{{$realisation->technologie}}</span>
                    <span>{{$realisation->niveau}}%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width:{{$realisation->niveau}}%"></div>
                </div>
            </div>
            @endforeach
        </div>
        @endforeach
    </div>
    @else
        <div class="row">
            <div class="col-lg-12 text-center btn btn-danger" >
                <p>Il n y a aucune skills present</p>
            </div>
        </div>
    @endif

    <span id="equipe"></span>
</section>
