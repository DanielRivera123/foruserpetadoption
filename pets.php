<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>All Pets Available for Adoption</title>
    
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
                        <a href="categories.php" class="nav-link fw-medium">
                            <i class="fas fa-tags me-1"></i>Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="pets.php" class="nav-link active fw-medium">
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

    <!-- Search Section -->
    <section class="search-section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-dark mb-3">
                    <i class="fas fa-paw text-primary me-2"></i>
                    Find Your Perfect Pet
                </h1>
                <p class="lead text-muted">Discover loving companions waiting for their forever homes</p>
            </div>
            
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="input-group input-group-lg shadow-sm">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="search" id="searchInput" placeholder="Search by name, type, or location..." class="form-control border-start-0" />
                        <button type="button" onclick="searchPets()" class="btn btn-primary px-4">
                            <i class="fas fa-search me-2"></i>
                            <span>Search</span>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Filter Options -->
            <div class="d-flex justify-content-center">
                <div class="btn-group shadow-sm" role="group" aria-label="Pet type filters">
                    <input type="radio" class="btn-check" name="filter" id="filter-all" checked>
                    <label class="btn btn-outline-primary" for="filter-all" onclick="filterPets('all')">
                        <i class="fas fa-th me-2"></i>All Pets
                    </label>
                    
                    <input type="radio" class="btn-check" name="filter" id="filter-dog">
                    <label class="btn btn-outline-primary" for="filter-dog" onclick="filterPets('dog')">
                        <i class="fas fa-dog me-2"></i>Dogs
                    </label>
                    
                    <input type="radio" class="btn-check" name="filter" id="filter-cat">
                    <label class="btn btn-outline-primary" for="filter-cat" onclick="filterPets('cat')">
                        <i class="fas fa-cat me-2"></i>Cats
                    </label>
                </div>
            </div>
        </div>
    </section>

    <!-- Pet Menu Section -->
    <section class="pets-grid-section py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 fw-bold text-dark mb-0">All Available Pets</h2>
                <div class="pets-count">
                    <span class="badge bg-primary fs-6">
                        <span id="petsCount">15</span> pets available
                    </span>
                </div>
            </div>
            
            <div class="row g-4" id="petsGrid">
                <!-- Dog: Withy -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="withy" data-type="dog" data-location="
                        Villaluz Subdivision, Cabanatuan City">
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
                                <span class="badge bg-light text-dark">Dog</span>
                                <span class="badge bg-light text-dark">Friendly</span>
                                <span class="badge bg-light text-dark">Active</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=600&h=500&fit=crop&crop=face&title=Withy&location=
                        Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Cat: Catty -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="catty" data-type="cat" data-location="
                        Villaluz Subdivision, Cabanatuan City">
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
                                <span class="badge bg-light text-dark">Cat</span>
                                <span class="badge bg-light text-dark">Gentle</span>
                                <span class="badge bg-light text-dark">Quiet</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/1056251/pexels-photo-1056251.jpeg&title=Catty&location=
                                    Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Dog: Rocky -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="rocky" data-type="dog" data-location="Villaluz Subdivision, Cabanatuan City">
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
                                <span class="badge bg-light text-dark">Dog</span>
                                <span class="badge bg-light text-dark">Playful</span>
                                <span class="badge bg-light text-dark">Good with Kids</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/128817/pexels-photo-128817.jpeg&title=Rocky&location=
                                        Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Dog: Purgas -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="purgas" data-type="dog" data-location="Villaluz Subdivision, Cabanatuan City">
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
                                <span class="badge bg-light text-dark">Dog</span>
                                <span class="badge bg-light text-dark">Calm</span>
                                <span class="badge bg-light text-dark">Protective</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=400&h=300&fit=crop&crop=face&title=Purgas&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Dog: Browny -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="Browny" data-type="dog" data-location="Villaluz Subdivision, Cabanatuan City">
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
                                <span class="badge bg-light text-dark">Dog</span>
                                <span class="badge bg-light text-dark">Gentle</span>
                                <span class="badge bg-light text-dark">Quiet</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/1189673/pexels-photo-1189673.jpeg&title=Browny&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Cat: Luna -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="luna" data-type="cat" data-location="Villaluz Subdivision, Cabanatuan City">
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
                                <span class="badge bg-light text-dark">Cat</span>
                                <span class="badge bg-light text-dark">Playful</span>
                                <span class="badge bg-light text-dark">Curious</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/2558605/pexels-photo-2558605.jpeg&title=Luna&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Cat: Angel -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="angel" data-type="cat" data-location="Villaluz Subdivision, Cabanatuan City">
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
                                <span class="badge bg-light text-dark">Cat</span>
                                <span class="badge bg-light text-dark">Affectionate</span>
                                <span class="badge bg-light text-dark">Social</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1596854407944-bf87f6fdd49e?w=400&h=300&fit=crop&crop=face&title=Angel&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Dog: Buddy -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="buddy" data-type="dog" data-location="Villaluz Subdivision, Cabanatuan City">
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
                            <p class="card-text mb-3">Health condition is perfect. A loyal and protective companion who loves outdoor activities.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Dog</span>
                                <span class="badge bg-light text-dark">Loyal</span>
                                <span class="badge bg-light text-dark">Active</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1561037404-61cd46aa615b?w=400&h=300&fit=crop&crop=face&title=Buddy&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Cat: Bailey -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="bailey" data-type="cat" data-location="Villaluz Subdivision, Cabanatuan City">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1592194996308-7b43878e84a6?w=400&h=300&fit=crop&crop=face" alt="Bailey" class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">
                                    <i class="fas fa-heart me-1"></i>Available
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Bailey</h5>
                            <p class="card-text text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <b>Villaluz Subdivision, Cabanatuan City</b>
                            </p>
                            <p class="card-text mb-3">Health condition is perfect. An independent and calm cat who enjoys peaceful environments.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Cat</span>
                                <span class="badge bg-light text-dark">Independent</span>
                                <span class="badge bg-light text-dark">Calm</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1592194996308-7b43878e84a6?w=400&h=300&fit=crop&crop=face&title=Bailey&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Dog: Lucky -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="lucky" data-type="dog" data-location="Villaluz Subdivision, Cabanatuan City">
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
                                <span class="badge bg-light text-dark">Dog</span>
                                <span class="badge bg-light text-dark">Energetic</span>
                                <span class="badge bg-light text-dark">Smart</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?w=400&h=300&fit=crop&crop=face&title=Lucky&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Dog: Max -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="max" data-type="dog" data-location="Villaluz Subdivision, Cabanatuan City">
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
                            <p class="card-text mb-3">Health condition is perfect. A strong and confident dog looking for an experienced owner.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Dog</span>
                                <span class="badge bg-light text-dark">Strong</span>
                                <span class="badge bg-light text-dark">Confident</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/686094/pexels-photo-686094.jpeg&title=Max&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Cat: Catsuu -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="catsuu" data-type="cat" data-location="Villaluz Subdivision, Cabanatuan City">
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
                                <span class="badge bg-light text-dark">Cat</span>
                                <span class="badge bg-light text-dark">Curious</span>
                                <span class="badge bg-light text-dark">Intelligent</span>
                            </div>
                            <a href="adopt.php?img=https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=400&h=300&fit=crop&crop=face&title=Catsuu&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Cat: Ace -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="Ace" data-type="dog" data-location="Villaluz Subdivision, Cabanatuan City">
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
                            <p class="card-text mb-3">Health condition is perfect. A graceful and elegant cat who enjoys sunbathing and quiet moments.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Dog</span>
                                <span class="badge bg-light text-dark">Elegant</span>
                                <span class="badge bg-light text-dark">Independent</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/612813/pexels-photo-612813.jpeg&title=Ace&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                 <!-- Cat:Cooper  -->
                 <div class="col-lg-4 col-md-6 pet-card" data-name="Cooper" data-type="dog" data-location="Villaluz Subdivision, Cabanatuan City">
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
                            <p class="card-text mb-3">Health condition is perfect. A curious and intelligent cat who loves puzzles and interactive toys.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Dog</span>
                                <span class="badge bg-light text-dark">Curious</span>
                                <span class="badge bg-light text-dark">Intelligent</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/16937944/pexels-photo-16937944.jpeg&title=Cooper&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Cat: Charlie -->
                <div class="col-lg-4 col-md-6 pet-card" data-name="charlie" data-type="cat" data-location="Villaluz Subdivision, Cabanatuan City">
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
                            <p class="card-text mb-3">Health condition is perfect. A peaceful and serene cat who brings tranquility to any home.</p>
                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <span class="badge bg-light text-dark">Cat</span>
                                <span class="badge bg-light text-dark">Peaceful</span>
                                <span class="badge bg-light text-dark">Serene</span>
                            </div>
                            <a href="adopt.php?img=https://images.pexels.com/photos/747795/pexels-photo-747795.jpeg&title=Charlie&location=Villaluz Subdivision, Cabanatuan City&desc=Health condition is perfect" class="btn btn-primary w-100">
                                <i class="fas fa-heart me-2"></i>
                                Adopt Me
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            

            <!-- No Results Message -->
            <div id="noResults" class="text-center py-5" style="display: none;">
                <div class="mb-4">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h3 class="text-muted">No pets found</h3>
                    <p class="text-muted">Try adjusting your search or filter options</p>
                </div>
                <button class="btn btn-primary" onclick="clearFilters()">
                    <i class="fas fa-refresh me-2"></i>Show All Pets
                </button>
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



    <!-- Custom JavaScript for Filtering and Search -->
    <script>
        // Global variables
        let allPets = [];
        let currentFilter = 'all';

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            allPets = document.querySelectorAll('.pet-card');
            updatePetCount();
        });

        // Filter pets by type
        function filterPets(type) {
            currentFilter = type;
            const pets = document.querySelectorAll('.pet-card');
            const noResults = document.getElementById('noResults');
            let visibleCount = 0;

            pets.forEach(pet => {
                const petType = pet.getAttribute('data-type');
                
                if (type === 'all' || petType === type) {
                    pet.style.display = 'block';
                    visibleCount++;
                } else {
                    pet.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }

            updatePetCount(visibleCount);
            updateFilterText(type);
        }

        // Search pets by name, type, or location
        function searchPets() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
            const pets = document.querySelectorAll('.pet-card');
            const noResults = document.getElementById('noResults');
            let visibleCount = 0;

            pets.forEach(pet => {
                const petName = pet.getAttribute('data-name').toLowerCase();
                const petType = pet.getAttribute('data-type').toLowerCase();
                const petLocation = pet.getAttribute('data-location').toLowerCase();
                
                const matchesSearch = searchTerm === '' || 
                    petName.includes(searchTerm) || 
                    petType.includes(searchTerm) || 
                    petLocation.includes(searchTerm);

                const matchesFilter = currentFilter === 'all' || pet.getAttribute('data-type') === currentFilter;

                if (matchesSearch && matchesFilter) {
                    pet.style.display = 'block';
                    visibleCount++;
                } else {
                    pet.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }

            updatePetCount(visibleCount);
        }

        // Clear all filters and search
        function clearFilters() {
            // Clear search input
            document.getElementById('searchInput').value = '';
            
            // Reset filter to 'all'
            document.getElementById('filter-all').checked = true;
            currentFilter = 'all';
            
            // Show all pets
            const pets = document.querySelectorAll('.pet-card');
            pets.forEach(pet => {
                pet.style.display = 'block';
            });
            
            // Hide no results message
            document.getElementById('noResults').style.display = 'none';
            
            // Update count and text
            updatePetCount(pets.length);
            updateFilterText('all');
        }

        // Update pet count display
        function updatePetCount(count = null) {
            const countElement = document.getElementById('petsCount');
            if (count === null) {
                count = document.querySelectorAll('.pet-card').length;
            }
            countElement.textContent = count;
        }

        // Update filter text in header
        function updateFilterText(type) {
            const header = document.querySelector('.pets-grid-section h2');
            switch(type) {
                case 'dog':
                    header.textContent = 'Available Dogs';
                    break;
                case 'cat':
                    header.textContent = 'Available Cats';
                    break;
                default:
                    header.textContent = 'All Available Pets';
            }
        }

        // Add event listener for Enter key on search input
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchPets();
                }
            });
        });
    </script>
</body>

</html>