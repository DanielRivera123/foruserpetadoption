<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dogs Available for Adoption</title>
    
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
                        <i class="fas fa-dog text-primary me-2"></i>
                        Dogs Available for Adoption
                    </h1>
                    <p class="lead text-muted">Find your loyal companion among these wonderful dogs</p>
                </div>
                <div class="col-lg-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h3 fw-bold mb-1 text-primary">
                                    <i class="fas fa-paw me-2"></i>9
                                </div>
                                <div class="small text-muted">Dogs Available</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h3 fw-bold mb-1 text-success">
                                    <i class="fas fa-heart me-2"></i>100%
                                </div>
                                <div class="small text-muted">Healthy & Vaccinated</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dogs Grid Section -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 fw-bold text-dark mb-0">Available Dogs</h2>
                <div class="dogs-count">
                    <span class="badge bg-primary fs-6">9 dogs available</span>
                </div>
            </div>
            
            <div class="row g-4" id="dogsGrid">
                <!-- Withy -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=400&h=300&fit=crop&crop=face" alt="Withy" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Withy</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A friendly and energetic dog looking for an active family.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Friendly</span>
                                <span class="badge bg-light text-dark">Active</span>
                                <span class="badge bg-light text-dark">Medium Size</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=400&h=300&fit=crop&crop=face&title=Withy&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Rocky -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.pexels.com/photos/128817/pexels-photo-128817.jpeg" alt="Rocky" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Rocky</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A playful and loyal companion who loves children.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Playful</span>
                                <span class="badge bg-light text-dark">Good with Kids</span>
                                <span class="badge bg-light text-dark">Large Size</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/128817/pexels-photo-128817.jpeg&title=Rocky&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Purgas -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=400&h=300&fit=crop&crop=face" alt="Purgas" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Purgas</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A calm and protective dog, perfect for families.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Calm</span>
                                <span class="badge bg-light text-dark">Protective</span>
                                <span class="badge bg-light text-dark">Medium Size</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=400&h=300&fit=crop&crop=face&title=Purgas&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!--Browny-->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.pexels.com/photos/1189673/pexels-photo-1189673.jpeg" alt="Browny" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Browny</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A gentle and loving dog who enjoys quiet companionship.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Gentle</span>
                                <span class="badge bg-light text-dark">Quiet</span>
                                <span class="badge bg-light text-dark">Small Size</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/1189673/pexels-photo-1189673.jpeg&title=Browny&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>


                <!-- Buddy -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1561037404-61cd46aa615b?w=400&h=300&fit=crop&crop=face" alt="Buddy" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Buddy</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A loyal and affectionate companion who loves everyone.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Loyal</span>
                                <span class="badge bg-light text-dark">Affectionate</span>
                                <span class="badge bg-light text-dark">Large Size</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1561037404-61cd46aa615b?w=400&h=300&fit=crop&crop=face&title=Buddy&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Lucky -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?w=400&h=300&fit=crop&crop=face" alt="Lucky" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Lucky</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. An energetic and intelligent dog who loves to learn tricks.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Energetic</span>
                                <span class="badge bg-light text-dark">Smart</span>
                                <span class="badge bg-light text-dark">Medium Size</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?w=400&h=300&fit=crop&crop=face&title=Lucky&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>


                <!-- Max -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.pexels.com/photos/686094/pexels-photo-686094.jpeg" alt="Max" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Max</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A playful and sociable dog who gets along with other pets.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Playful</span>
                                <span class="badge bg-light text-dark">Sociable</span>
                                <span class="badge bg-light text-dark">Large Size</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/686094/pexels-photo-686094.jpeg&title=Max&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>
                

                <!-- Ace -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.pexels.com/photos/612813/pexels-photo-612813.jpeg" alt="Ace" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Ace</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A brave and adventurous dog who loves outdoor activities.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Brave</span>
                                <span class="badge bg-light text-dark">Adventurous</span>
                                <span class="badge bg-light text-dark">Medium Size</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/612813/pexels-photo-612813.jpeg&title=Ace&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Cooper -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.pexels.com/photos/16937944/pexels-photo-16937944.jpeg" alt="Cooper" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Cooper</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. A calm and protective dog, perfect for families.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Calm</span>
                                <span class="badge bg-light text-dark">Protective</span>
                                <span class="badge bg-light text-dark">Medium Size</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/16937944/pexels-photo-16937944.jpeg&title=Cooper&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Dog Care Tips -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold text-dark mb-3">
                    <i class="fas fa-lightbulb text-warning me-2"></i>
                    Dog Care Tips
                </h2>
                <p class="lead text-muted">Essential tips for caring for your new canine companion</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-walking text-primary fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-bold text-center mb-3">Daily Exercise</h5>
                            <p class="card-text text-muted text-center">Ensure your dog gets adequate daily exercise through walks, play, and activities suited to their energy level.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-graduation-cap text-success fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-bold text-center mb-3">Training & Socialization</h5>
                            <p class="card-text text-muted text-center">Start training early and socialize your dog with people, other animals, and new environments.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-heart text-danger fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-bold text-center mb-3">Health Monitoring</h5>
                            <p class="card-text text-muted text-center">Regular vet checkups, vaccinations, and monitoring for any changes in behavior or health.</p>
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