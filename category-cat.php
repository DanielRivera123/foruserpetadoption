<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cats Available for Adoption</title>
    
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
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="categories.php" class="text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Categories
                                </a>
                            </li>
                        </ol>
                    </nav>
                    <h1 class="display-5 fw-bold text-dark mb-3">
                        <i class="fas fa-cat text-primary me-2"></i>
                        Cats Available for Adoption
                    </h1>
                    <p class="lead text-muted">Find your independent and loving feline companion</p>
                </div>
                <div class="col-lg-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h3 fw-bold mb-1 text-primary">
                                    <i class="fas fa-paw me-2"></i>6
                                </div>
                                <div class="small text-muted">Cats Available</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h3 fw-bold mb-1 text-success">
                                    <i class="fas fa-heart me-2"></i>100%
                                </div>
                                <div class="small text-muted">Healthy & Spayed/Neutered</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cats Grid Section -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 fw-bold text-dark mb-0">Available Cats</h2>
                <div class="cats-count">
                    <span class="badge bg-primary fs-6">6 cats available</span>
                </div>
            </div>
            
            <div class="row g-4" id="catsGrid">
                <!-- Catty -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.pexels.com/photos/1056251/pexels-photo-1056251.jpeg" alt="Catty" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Catty</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A gentle and loving cat who enjoys quiet companionship.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Gentle</span>
                                <span class="badge bg-light text-dark">Quiet</span>
                                <span class="badge bg-light text-dark">Indoor Cat</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/1056251/pexels-photo-1056251.jpeg&title=Catty&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Luna -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.pexels.com/photos/2558605/pexels-photo-2558605.jpeg" alt="Luna" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Luna</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A playful and curious cat who loves exploring and playing with toys.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Playful</span>
                                <span class="badge bg-light text-dark">Curious</span>
                                <span class="badge bg-light text-dark">Young Adult</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/2558605/pexels-photo-2558605.jpeg&title=Luna&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Angel -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1596854407944-bf87f6fdd49e?w=400&h=300&fit=crop&crop=face" alt="Angel" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Angel</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. An affectionate and social cat who loves human attention.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Affectionate</span>
                                <span class="badge bg-light text-dark">Social</span>
                                <span class="badge bg-light text-dark">Lap Cat</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1596854407944-bf87f6fdd49e?w=400&h=300&fit=crop&crop=face&title=Angel&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Bailey -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1592194996308-7b43878e84a6?w=400&h=300&fit=crop&crop=face" alt="Bailey " class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Bailey </h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A curious and intelligent cat who loves puzzles and interactive toys.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Curious</span>
                                <span class="badge bg-light text-dark">Intelligent</span>
                                <span class="badge bg-light text-dark">Active</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1592194996308-7b43878e84a6?w=400&h=300&fit=crop&crop=face&title=Bailey &location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Catsuu -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=400&h=300&fit=crop&crop=face" alt="Catsuu" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Catsuu</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A curious and intelligent cat who loves puzzles and interactive toys.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Curious</span>
                                <span class="badge bg-light text-dark">Intelligent</span>
                                <span class="badge bg-light text-dark">Active</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=400&h=300&fit=crop&crop=face&title=Catsuu&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Charlie -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.pexels.com/photos/747795/pexels-photo-747795.jpeg" alt="Charlie" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Charlie</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A curious and intelligent cat who loves puzzles and interactive toys.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Curious</span>
                                <span class="badge bg-light text-dark">Intelligent</span>
                                <span class="badge bg-light text-dark">Active</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/747795/pexels-photo-747795.jpeg&title=Charlie&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cat Care Tips -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold text-dark mb-3">
                    <i class="fas fa-lightbulb text-warning me-2"></i>
                    Cat Care Tips
                </h2>
                <p class="lead text-muted">Essential tips for caring for your new feline friend</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-utensils text-primary fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-bold text-center mb-3">Proper Nutrition</h5>
                            <p class="card-text text-muted text-center">Feed your cat high-quality food appropriate for their age, weight, and health condition.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-home text-success fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-bold text-center mb-3">Safe Environment</h5>
                            <p class="card-text text-muted text-center">Create a safe, comfortable space with hiding spots, scratching posts, and toys.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-heart text-danger fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-bold text-center mb-3">Regular Checkups</h5>
                            <p class="card-text text-muted text-center">Schedule regular vet visits for vaccinations, health screenings, and preventive care.</p>
                        </div>
                    </div>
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

  </p>
</div>
</div>
</footer>


    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>

</html>