<?php
// Get pet details from URL parameters
$petImage = $_GET['img'] ?? 'default-pet.jpg';
$petTitle = $_GET['title'] ?? 'Unknown Pet';
$petLocation = $_GET['location'] ?? 'Unknown Location';
$petDescription = $_GET['desc'] ?? 'No description available';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Adopt <?php echo htmlspecialchars($petTitle); ?> - Pet Adoption</title>
    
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

    <!-- Pet Details Section -->
    <section class="pet-details py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="pet-image-container">
                        <div class="card border-0 shadow-lg">
                            <img src="<?php echo htmlspecialchars($petImage); ?>" 
                                 alt="<?php echo htmlspecialchars($petTitle); ?>" 
                                 class="card-img-top" style="height: 400px; object-fit: cover;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-heart me-1"></i>Available for Adoption
                                    </span>
                                    <button class="btn btn-outline-danger favorite-btn">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="pet-info">
                        <div class="mb-3">
                            <a href="pets.php" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left me-2"></i>Back to Pets
                            </a>
                        </div>
                        
                        <h1 class="display-6 fw-bold text-dark mb-3"><?php echo htmlspecialchars($petTitle); ?></h1>
                        
                        <div class="pet-meta mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                <span class="text-muted"><?php echo htmlspecialchars($petLocation); ?></span>
                            </div>
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="badge bg-primary">Dog</span>
                                <span class="badge bg-secondary">Friendly</span>
                                <span class="badge bg-success">Vaccinated</span>
                                <span class="badge bg-info">Health Checked</span>
                            </div>
                        </div>
                        
                        <div class="pet-description mb-4">
                            <h4 class="fw-bold mb-3">About <?php echo htmlspecialchars($petTitle); ?></h4>
                            <p class="lead text-muted"><?php echo htmlspecialchars($petDescription); ?></p>
                            <p class="text-muted">
                                This wonderful pet is looking for a loving forever home. They have been health-checked, 
                                vaccinated, and are ready to become part of your family. Our adoption process ensures 
                                the best match between pets and families.
                            </p>
                        </div>
                        
                        <div class="pet-features mb-4">
                            <h5 class="fw-bold mb-3">Features & Care</h5>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span>Fully Vaccinated</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span>Health Checked</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span>Spayed/Neutered</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span>Microchipped</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Adoption Form Section -->
    <section class="adoption-form py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-5">
                            <div class="text-center mb-5">
                                <h2 class="display-6 fw-bold text-dark mb-3">
                               

                                    Adoption Application
                                </h2>
                                <p class="lead text-muted">Fill out this form to start the adoption process for <?php echo htmlspecialchars($petTitle); ?></p>
                            </div>
                            
                            <form class="adoption-form" action="#" method="POST" id="adoptionForm">
                                <input type="hidden" name="pet_name" value="<?php echo htmlspecialchars($petTitle); ?>">
                                <input type="hidden" name="pet_location" value="<?php echo htmlspecialchars($petLocation); ?>">
                                
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="full-name" class="form-label fw-medium">
                                            <i class="fas fa-user text-primary me-1"></i>
                                            Full Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="full-name" id="full-name" placeholder="Enter your full name" class="form-control form-control-lg" required>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-medium">
                                            <i class="fas fa-envelope text-primary me-1"></i>
                                            Email Address <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" name="email" id="email" placeholder="Enter your email" class="form-control form-control-lg" required>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="contact" class="form-label fw-medium">
                                            <i class="fas fa-phone text-primary me-1"></i>
                                            Phone Number <span class="text-danger">*</span>
                                        </label>
                                        <input type="tel" name="contact" id="contact" placeholder="Enter your phone number" class="form-control form-control-lg" required>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="age" class="form-label fw-medium">
                                            <i class="fas fa-calendar-alt text-primary me-1"></i>
                                            Age <span class="text-danger">*</span>
                                        </label>
                                        <select name="age" id="age" class="form-select form-select-lg" required>
                                            <option value="">Select your age range</option>
                                            <option value="18-25">18-25 years</option>
                                            <option value="26-35">26-35 years</option>
                                            <option value="36-45">36-45 years</option>
                                            <option value="46-55">46-55 years</option>
                                            <option value="56+">56+ years</option>
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-12">
                                        <label for="address" class="form-label fw-medium">
                                            <i class="fas fa-home text-primary me-1"></i>
                                            Home Address <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="address" id="address" rows="3" placeholder="Enter your complete address" class="form-control" required></textarea>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="housing-type" class="form-label fw-medium">
                                            <i class="fas fa-building text-primary me-1"></i>
                                            Housing Type <span class="text-danger">*</span>
                                        </label>
                                        <select name="housing-type" id="housing-type" class="form-select form-select-lg" required>
                                            <option value="">Select housing type</option>
                                            <option value="apartment">Apartment</option>
                                            <option value="house">House</option>
                                            <option value="condo">Condominium</option>
                                            <option value="townhouse">Townhouse</option>
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="have-pets" class="form-label fw-medium">
                                            <i class="fas fa-paw text-primary me-1"></i>
                                            Do you currently have pets? <span class="text-danger">*</span>
                                        </label>
                                        <select name="have-pets" id="have-pets" class="form-select form-select-lg" required>
                                            <option value="">Please select</option>
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-12">
                                        <label for="experience" class="form-label fw-medium">
                                            <i class="fas fa-heart text-primary me-1"></i>
                                            Pet Care Experience
                                        </label>
                                        <textarea name="experience" id="experience" rows="4" 
                                                  placeholder="Tell us about your experience with pets, including any previous pet ownership, training, or care experience..." 
                                                  class="form-control"></textarea>
                                    </div>

                                    <div class="col-12">
                                        <label for="why-adopt" class="form-label fw-medium">
                                            <i class="fas fa-question-circle text-primary me-1"></i>
                                            Why do you want to adopt this pet? <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="why-adopt" id="why-adopt" rows="4" 
                                                  placeholder="Tell us why you're interested in adopting this specific pet and what you can offer as a loving home..." 
                                                  class="form-control" required></textarea>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-12">
                                        <div class="card bg-light border-0">
                                            <div class="card-body">
                                                <h5 class="fw-bold mb-3">
                                                    <i class="fas fa-handshake text-primary me-2"></i>
                                                    Adoption Agreement
                                                </h5>
                                                <p class="text-muted mb-3">By submitting this application, you agree to:</p>
                                                <ul class="text-muted mb-3">
                                                    <li>Provide a safe and loving home for the pet</li>
                                                    <li>Ensure regular veterinary care and proper nutrition</li>
                                                    <li>Never abandon or surrender the pet to a shelter</li>
                                                    <li>Return the pet to us if unable to care for them</li>
                                                    <li>Allow home visits for welfare checks</li>
                                                    <li>Provide regular updates with photos and videos</li>
                                                    <li>Never abandon, rehome, or mistreat the pet</li>
                                                </ul>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="agree-terms" name="agree-terms" required>
                                                    <label class="form-check-label" for="agree-terms">
                                                        I agree to the <a href="index.php#terms" target="_blank">adoption terms and conditions</a> <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="text-center mt-4">
                                    <button type="submit" name="submit" class="btn btn-primary btn-lg px-5 py-3" id="submitBtn">
                                        <i class="fas fa-heart me-2"></i>
                                        <span>Submit Adoption Application</span>
                                        <div class="spinner-border spinner-border-sm ms-2" role="status" style="display: none;">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </button>
                                    <p class="text-muted mt-3 mb-0">
                                        <i class="fas fa-clock me-1"></i>
                                        We'll review your application and contact you within 24-48 hours
                                    </p>
                                </div>
                            </form>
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
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    
    <!-- Custom JS -->
    <script src="js/main.js"></script>

    <?php if (isset($_POST['submit'])): ?>
    <script>
        // Show success message after form submission
        document.addEventListener('DOMContentLoaded', function() {
            showToast('Adoption application submitted successfully! We\'ll contact you soon.', 'success');
        });
    </script>
    <?php endif; ?>

</body>

</html>