    <style>
        #carouselExampleCaptions .carousel-item img {
            height: 550px;
            object-fit: cover;
        }
    </style>

    <div class="carousel container mb-3">
        <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3" aria-label="Slide 4"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="4" aria-label="Slide 5"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="5" aria-label="Slide 6"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="<?= base_url('assets/carousel/god-of-war-ragnarok.jpg') ?>" class="d-block w-100" alt="God of War Ragnarok">
                </div>
                <div class="carousel-item">
                    <img src="<?= base_url('assets/carousel/gta-vi.jpg') ?>" class="d-block w-100" alt="Grand Theft Auto VI">
                </div>
                <div class="carousel-item">
                    <img src="<?= base_url('assets/carousel/red-dead-redemption-2.jpg') ?>" class="d-block w-100" alt="Red Dead Redemption II">
                </div>
                <div class="carousel-item">
                    <img src="<?= base_url('assets/carousel/resident-evil-2.jpg') ?>" class="d-block w-100" alt="Resident Evil 2">
                </div>
                <div class="carousel-item">
                    <img src="<?= base_url('assets/carousel/slime-rancher-2.jpg') ?>" class="d-block w-100" alt="Slime Rancher 2">
                </div>
                <div class="carousel-item">
                    <img src="<?= base_url('assets/carousel/slime-rancher.jpg') ?>" class="d-block w-100" alt="Slime Rancher">
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
