<main class="flex-grow-1">
    <section id="collections" class="container my-4 my-lg-5">
        <div class="row g-3 g-lg-4 justify-content-center">

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm overflow-hidden">
                    <div class="ratio ratio-16x9">
                        <img src="./images/desk.jpg" class="card-img-top object-fit-cover" alt="Desk for studying"
                            loading="lazy">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Welcome to the Metro</h5>
                        <p class="card-text text-secondary flex-grow-1">Quiet individual desks, high-speed Wi-Fi, and
                            collaborative research spaces.</p>
                        <a href="#hours" class="btn btn-primary btn-responsive">Plan Your Visit</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm overflow-hidden">
                    <div class="ratio ratio-16x9">
                        <img src="./images/bookcase.jpg" class="card-img-top object-fit-cover"
                            alt="Floor with bookcases" loading="lazy">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Books for Every Reader</h5>
                        <p class="card-text text-secondary flex-grow-1">Discover thousands of books across a wide
                            variety of genres
                            and topics.</p>
                        <a href="/books" class="btn btn-primary btn-responsive">Browse Catalog</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm overflow-hidden">
                    <div class="ratio ratio-16x9">
                        <img src="./images/book.jpg" class="card-img-top object-fit-cover" alt="Picking a book"
                            loading="lazy">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Borrow Books</h5>
                        <p class="card-text text-secondary flex-grow-1">Are you interested in a book that's not
                            available? Reserve
                            it online!</p>
                        <a href="/signin" class="btn btn-primary btn-responsive">Sign In / Register</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="container my-4 my-lg-5">
        <div class="card shadow-sm overflow-hidden border-0">
            <div class="row g-0">
                <!-- Map Column -->
                <div class="col-12 col-lg-8 position-relative">
                    <div id="map" class="library-map"></div>
                    <button id="locate-btn" type="button" class="btn btn-light btn-sm shadow-sm map-locate-btn">
                        Show My Location
                    </button>
                </div>

                <!-- Hours & Contact Column -->
                <div id="hours" class="col-12 col-lg-4 bg-light p-4 p-md-5 d-flex flex-column justify-content-center">
                    <h4 class="fw-bold mb-2">Visit Metro Library</h4>
                    <p class="text-body-secondary mb-1">Sorou 74, Marousi</p>
                    <p class="text-body-secondary mb-1">Tel: +302101234567</p>
                    <p class="text-body-secondary mb-4">Open Mon – Sat: 9:00 – 20:00</p>
                    
                    <div>
                        <a href="tel:+302101234567" class="btn btn-primary btn-sm">Call Front Desk</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>