<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pet Categories - Browse by Type</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css" />
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🐾</text></svg>" />
</head>

<body>
    <!-- Navbar Section -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a href="index.php" class="navbar-brand d-flex align-items-center">
                <i class="fas fa-paw text-primary me-2"></i>
                <span class="fw-bold text-primary">Bark and Chew Cabsy</span>
            </a>
            
            <!-- Mobile Menu Button -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link fw-medium">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="categories.php" class="nav-link active fw-medium">
                            <i class="fas fa-tags me-1"></i>Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="pets.php" class="nav-link fw-medium">
                            <i class="fas fa-paw me-1"></i>Pets
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="vet-community.php" class="nav-link fw-medium">
                            <i class="fas fa-stethoscope me-1"></i>Vet Community
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header py-5 bg-light">
        <div class="container">
            <div class="text-center">
                <h1 class="display-5 fw-bold text-dark mb-3">
                    <i class="fas fa-tags text-primary me-2"></i>
                    Pet Categories
                </h1>
                <p class="lead text-muted">Browse pets by category to find your perfect companion</p>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Dogs Category -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-lg h-100 hover-lift category-card">
                        <div class="row g-0 h-100">
                            <div class="col-md-6">
                                <div class="card-img-wrapper position-relative overflow-hidden h-100">
                                    <img src="https://images.pexels.com/photos/5112626/pexels-photo-5112626.jpeg" 
                                         alt="Dogs" class="card-img h-100" style="object-fit: cover;">
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <span class="badge bg-primary fs-6">
                                            <i class="fas fa-dog me-1"></i>9 Available
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 d-flex">
                                <div class="card-body d-flex flex-column justify-content-center">
                                    <div class="category-icon text-primary mb-3">
                                        <i class="fas fa-dog fa-3x"></i>
                                    </div>
                                    <h3 class="card-title fw-bold mb-3">Dogs</h3>
                                    <p class="card-text text-muted mb-4">
                                        Loyal, friendly, and loving companions ready to join your family. 
                                        Our dogs come in various sizes and temperaments.
                                    </p>
                                    <div class="mb-3">
                                        <small class="text-muted">Popular breeds:</small>
                                        <div class="d-flex gap-1 flex-wrap mt-1">
                                            <span class="badge bg-light text-dark">Mixed Breed</span>
                                            <span class="badge bg-light text-dark">Labrador</span>
                                            <span class="badge bg-light text-dark">Golden Retriever</span>
                                        </div>
                                    </div>
                                    <a href="category-pet.php" class="btn btn-primary mt-auto">
                                        <i class="fas fa-search me-2"></i>
                                        Browse Dogs
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cats Category -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-lg h-100 hover-lift category-card">
                        <div class="row g-0 h-100">
                            <div class="col-md-6">
                                <div class="card-img-wrapper position-relative overflow-hidden h-100">
                                    <img src="https://images.pexels.com/photos/1754909/pexels-photo-1754909.jpeg" 
                                         alt="Cats" class="card-img h-100" style="object-fit: cover;">
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <span class="badge bg-secondary fs-6">
                                            <i class="fas fa-cat me-1"></i>6 Available
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 d-flex">
                                <div class="card-body d-flex flex-column justify-content-center">
                                    <div class="category-icon text-secondary mb-3">
                                        <i class="fas fa-cat fa-3x"></i>
                                    </div>
                                    <h3 class="card-title fw-bold mb-3">Cats</h3>
                                    <p class="card-text text-muted mb-4">
                                        Independent, affectionate, and graceful pets that make wonderful indoor companions. 
                                        Perfect for apartment living.
                                    </p>
                                    <div class="mb-3">
                                        <small class="text-muted">Popular breeds:</small>
                                        <div class="d-flex gap-1 flex-wrap mt-1">
                                            <span class="badge bg-light text-dark">Mixed Breed</span>
                                            <span class="badge bg-light text-dark">Persian</span>
                                            <span class="badge bg-light text-dark">Siamese</span>
                                        </div>
                                    </div>
                                    <a href="category-cat.php?category=cat" class="btn btn-secondary mt-auto">
                                        <i class="fas fa-search me-2"></i>
                                        Browse Cats
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category Stats -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card border-0 bg-primary text-white">
                        <div class="card-body py-4">
                            <div class="row text-center">
                                <div class="col-md-3 col-6 mb-3 mb-md-0">
                                    <div class="stat-item">
                                        <h3 class="fw-bold mb-1">15</h3>
                                        <p class="mb-0">Total Pets</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3 mb-md-0">
                                    <div class="stat-item">
                                        <h3 class="fw-bold mb-1">9</h3>
                                        <p class="mb-0">Dogs Available</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3 mb-md-0">
                                    <div class="stat-item">
                                        <h3 class="fw-bold mb-1">6</h3>
                                        <p class="mb-0">Cats Available</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="stat-item">
                                        <h3 class="fw-bold mb-1">100%</h3>
                                        <p class="mb-0">Health Checked</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="text-center">
                        <h3 class="fw-bold mb-4">Why Choose Category Browsing?</h3>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="feature-item">
                                    <div class="feature-icon text-primary mb-3">
                                        <i class="fas fa-filter fa-2x"></i>
                                    </div>
                                    <h5 class="fw-bold">Easy Filtering</h5>
                                    <p class="text-muted mb-0">Quickly find pets that match your lifestyle and preferences</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="feature-item">
                                    <div class="feature-icon text-success mb-3">
                                        <i class="fas fa-heart fa-2x"></i>
                                    </div>
                                    <h5 class="fw-bold">Perfect Matches</h5>
                                    <p class="text-muted mb-0">Find companions that suit your living situation</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="feature-item">
                                    <div class="feature-icon text-info mb-3">
                                        <i class="fas fa-clock fa-2x"></i>
                                    </div>
                                    <h5 class="fw-bold">Save Time</h5>
                                    <p class="text-muted mb-0">Browse efficiently with organized categories</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-light">
        <div class="container">
            <div class="text-center">
                <h2 class="display-6 fw-bold text-dark mb-3">Ready to Find Your Perfect Pet?</h2>
                <p class="lead text-muted mb-4">Browse our available pets or get expert advice from our veterinary community</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="pets.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-search me-2"></i>
                        Browse All Pets
                    </a>
                    <a href="vet-community.php" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-stethoscope me-2"></i>
                        Get Vet Advice
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="footer bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-paw text-primary me-2 fa-2x"></i>
                        <span class="h4 fw-bold mb-0">Bark and Chew Cabsy</span>
                    </div>
                    <p class="text-white">
            Connecting loving families with pets in need of homes. Every adoption saves a life.
          </p>
          </div>
        
          <div class="col-lg-2 col-md-6">
          <h5 class="fw-bold mb-3 text-white">Quick Links</h5>
          <ul class="list-unstyled">
            <li><a href="index.php" class="text-white text-decoration-none">Home</a></li>
            <li><a href="categories.php" class="text-white text-decoration-none">Categories</a></li>
            <li><a href="pets.php" class="text-white text-decoration-none">All Pets</a></li>
            <li><a href="vet-community.php" class="text-white text-decoration-none">Vet Community</a></li>
          </ul>
        </div>

        
        <div class="col-lg-2 col-md-6">
          <h5 class="fw-bold mb-3 text-white">Support</h5>
          <ul class="list-unstyled">
            <li><a href="#terms" class="text-white text-decoration-none">Terms & Conditions</a></li>
            <li><a href="vet-community.php" class="text-white text-decoration-none">Get Help</a></li>
            <li><a href="https://www.facebook.com/barkandchewCabsy" target="_blank" class="text-white text-decoration-none">Contact Us</a></li>
          </ul>
        </div>

        
        <div class="col-lg-4">
  <h5 class="fw-bold mb-3 text-white">Stay Updated</h5>
  <p class="text-white mb-3">Get the latest updates about new pets available for adoption.</p>
  <div class="d-flex gap-2">
    <a href="https://www.facebook.com/barkandchewCabsy" class="btn btn-outline-light btn-sm" target="_blank">
      <i class="fab fa-facebook-f"></i>
    </a>
    <a href="https://api.whatsapp.com/send?phone=%2B639260624712" class="btn btn-outline-light btn-sm" target="_blank">
      <i class="fab fa-whatsapp"></i>
    </a>
  </div>
</div>
  
      
<hr class="my-4 border-secondary">

<div class="text-center">
  <p class="mb-0 text-white">
    &copy; 2025 Pet Adoption System. All rights reserved. Designed with 
    <i class="fas fa-paw" style="color: #007BFF;"></i> by CAPSTONE
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    
    <!-- Custom JS -->
    <script src="js/main.js"></script>
</body>

</html>
