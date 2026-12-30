
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StayEase | Find Your Perfect Stay</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fs-3 text-primary" href="/">
            <i class="bi bi-buildings"></i> StayEase
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link active" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#hotels">Hotels</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-outline-primary px-4" href="#">Login</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary px-4" href="#">Register</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-8 py-5">
                <span class="badge bg-light text-primary px-3 py-2 mb-3">
                    Your Journey Starts Here
                </span>

                <h1 class="display-3 fw-bold text-white mb-4">
                    Find Your Perfect<br>
                    Place to Stay.
                </h1>

                <p class="text-white fs-5 mb-4">
                    Discover comfortable hotels, amazing destinations
                    and unforgettable experiences.
                </p>

                <a href="#hotels" class="btn btn-light btn-lg px-4">
                    Explore Hotels
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="container search-wrapper">
    <div class="search-card bg-white shadow-lg p-4">
        <h4 class="fw-bold mb-4">Find Your Accommodation</h4>

        <div class="row g-3 align-items-end">
            <div class="col-lg-3">
                <label class="form-label fw-semibold">Destination</label>
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-geo-alt text-primary"></i>
                    </span>
                    <input type="text" class="form-control"
                        placeholder="Where are you going?">
                </div>
            </div>

            <div class="col-lg-3">
                <label class="form-label fw-semibold">Check-in</label>
                <input type="date" class="form-control">
            </div>

            <div class="col-lg-3">
                <label class="form-label fw-semibold">Check-out</label>
                <input type="date" class="form-control">
            </div>

            <div class="col-lg-2">
                <label class="form-label fw-semibold">Guests</label>
                <select class="form-select">
                    <option>1 Guest</option>
                    <option>2 Guests</option>
                    <option>3 Guests</option>
                    <option>4 Guests</option>
                </select>
            </div>

            <div class="col-lg-1">
                <button type="button" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Featured Hotels -->
<section class="container py-5" id="hotels">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="text-primary fw-semibold">OUR COLLECTION</span>
            <h2 class="fw-bold mt-2">Featured Hotels</h2>
            <p class="text-secondary">
                Explore some of our popular accommodation choices.
            </p>
        </div>
        <a href="#" class="text-primary text-decoration-none fw-semibold">
            View All <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card hotel-card h-100 shadow-sm">
                <div class="hotel-image hotel-one"></div>
                <div class="card-body p-4">
                    <span class="badge bg-primary-subtle text-primary">
                        Popular
                    </span>
                    <h5 class="fw-bold mt-3">Grand Luxury Hotel</h5>
                    <p class="text-secondary">
                        <i class="bi bi-geo-alt"></i> Yangon, Myanmar
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-primary fw-bold fs-5">
                            $85 <small class="text-secondary fw-normal fs-6">/ night</small>
                        </span>
                        <span class="text-warning">
                            <i class="bi bi-star-fill"></i> 4.8
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card hotel-card h-100 shadow-sm">
                <div class="hotel-image hotel-two"></div>
                <div class="card-body p-4">
                    <span class="badge bg-success-subtle text-success">
                        Recommended
                    </span>
                    <h5 class="fw-bold mt-3">Ocean View Resort</h5>
                    <p class="text-secondary">
                        <i class="bi bi-geo-alt"></i> Ngapali, Myanmar
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-primary fw-bold fs-5">
                            $120 <small class="text-secondary fw-normal fs-6">/ night</small>
                        </span>
                        <span class="text-warning">
                            <i class="bi bi-star-fill"></i> 4.9
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card hotel-card h-100 shadow-sm">
                <div class="hotel-image hotel-three"></div>
                <div class="card-body p-4">
                    <span class="badge bg-info-subtle text-info">
                        Best Value
                    </span>
                    <h5 class="fw-bold mt-3">Mountain Escape Hotel</h5>
                    <p class="text-secondary">
                        <i class="bi bi-geo-alt"></i> Taunggyi, Myanmar
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-primary fw-bold fs-5">
                            $65 <small class="text-secondary fw-normal fs-6">/ night</small>
                        </span>
                        <span class="text-warning">
                            <i class="bi bi-star-fill"></i> 4.7
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="bg-white py-5" id="about">
    <div class="container text-center">
        <span class="text-primary fw-semibold">WHY STAYEASE</span>
        <h2 class="fw-bold mt-2 mb-5">Why Choose Us?</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <i class="bi bi-shield-check fs-1 text-primary"></i>
                <h5 class="fw-bold mt-3">Secure Booking</h5>
                <p class="text-secondary">
                    Your booking information is protected.
                </p>
            </div>

            <div class="col-md-4">
                <i class="bi bi-currency-dollar fs-1 text-primary"></i>
                <h5 class="fw-bold mt-3">Best Prices</h5>
                <p class="text-secondary">
                    Find comfortable accommodation at great prices.
                </p>
            </div>

            <div class="col-md-4">
                <i class="bi bi-headset fs-1 text-primary"></i>
                <h5 class="fw-bold mt-3">Customer Support</h5>
                <p class="text-secondary">
                    We are here to help throughout your journey.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-4">
    <div class="container text-center">
        <h4 class="fw-bold">StayEase</h4>
        <p class="text-white-50 mb-2">
            Your comfort is our priority.
        </p>
        <small class="text-white-50">
            © {{ date('Y') }} StayEase. All rights reserved.
        </small>
    </div>
</footer>

</body>
</html>
