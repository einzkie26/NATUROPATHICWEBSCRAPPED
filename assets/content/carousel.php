<?php include './database/db.php'; ?>

<div class="container my-5">
    <h2 class="text-center text-white mb-4">Our Best-Selling Products</h2>
    
    <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <div class="card text-center bg-dark text-bg-success shadow-lg">
                            <img src="./img/content/alaska-capsule.png" class="card-img-top" alt="Product 1">
                            <div class="card-body">
                                <h5 class="card-title">Alaska Capsule</h5>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 d-none d-md-block">
                        <div class="card text-center bg-dark text-bg-success shadow-lg">
                            <img src="./img/content/ascorbic-capsule.png" class="card-img-top" alt="Product 2">
                            <div class="card-body">
                                <h5 class="card-title">Ascorbic Acid</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <div class="card text-center bg-dark text-bg-success shadow-lg">
                            <img src="./img/content/clinica-boxed-dtxcapsule.png" class="card-img-top" alt="Product 3">
                            <div class="card-body">
                                <h5 class="card-title">DTX Clinica Coffee Mix</h5>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 d-none d-md-block">
                        <div class="card text-center bg-dark text-bg-success shadow-lg">
                            <img src="./img/content/xantone-boxed-capsule.png" class="card-img-top" alt="Product 4">
                            <div class="card-body">
                                <h5 class="card-title">Xanthone Plus Gold</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>
</div>