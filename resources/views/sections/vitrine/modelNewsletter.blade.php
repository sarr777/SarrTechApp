<div class="modal fade" id="newsletterModal" tabindex="-1" aria-labelledby="newsletterModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="newsletterModalLabel">Inscription Newsletter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body mb-3">
                <form action="{{ route('newsletters.store') }}" method="post">

                    <!-- Laravel CSRF -->
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Adresse Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Entrer votre email" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        S'abonner
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>
