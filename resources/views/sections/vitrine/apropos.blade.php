<span id="apropos"></span>
<section class="apropos">
    <!-- titre section -->
    <div class="titre-section">
    <h2>À propos</h2>
    <span id="span1"><span id="span2"></span></span>
    <p>Développeur web passionné, je transforme vos idées en solutions digitales efficaces.</p>
    </div>

    @if ($apropos->count() > 0)
    <div class="content-apropos">
        @foreach ($apropos as $apropo)
        <!-- Text apropos -->
        <div class="text-apropos">
            <p>{{ $apropo->description1 }}</p>
            <p>{{ $apropo->description2 }}</p>
        </div>

        <!-- Image apropos -->
        <div class="image-apropos">
            @if ($photo = $apropo->photo1 ?? $apropo->photo2)
                <img src="{{ asset($photo) }}" alt="{{ $apropo->nom }}">
            @else
                <span class="badge badge-secondary badge-pill">
                    <i class="fa fa-image"></i>Aucune photo
                </span>
            @endif
        </div>
        @endforeach
    </div>
    @else
        <div class="row">
            <div class="col-lg-12 text-center btn btn-danger" >
                <p>Il n y a aucune apropos present</p>
            </div>
        </div>
    @endif

    <span id="services"></span>
</section>
