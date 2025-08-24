<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vet Community - Free Veterinary Consultation</title>
    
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
                        <a href="vet-community.php" class="nav-link active fw-medium">
                            <i class="fas fa-stethoscope me-1"></i>Vet Community
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header py-5 bg-gradient text-white">
        <div class="container">
            <div class="text-center">
                <h1 class="display-5 fw-bold mb-3">
                    <i class="fas fa-stethoscope me-2"></i>
                    Free Veterinary Consultation
                </h1>
                <p class="lead mb-4">Get expert advice from qualified veterinarians for free</p>
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-user-md me-2"></i>
                            <span>Licensed Veterinarians</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-clock me-2"></i>
                            <span>24-48 Hour Response</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-dollar-sign me-2"></i>
                            <span>Completely Free</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vet Info Section -->
    <section class="vet-info-section py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-user-md text-primary fa-3x"></i>
                            </div>
                            <h4 class="card-title fw-bold mb-3">Expert Veterinarians</h4>
                            <p class="card-text text-muted">Our qualified vets are here to help with your pet's health concerns and provide professional guidance</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-clock text-success fa-3x"></i>
                            </div>
                            <h4 class="card-title fw-bold mb-3">Quick Response</h4>
                            <p class="card-text text-muted">Get answers to your pet health questions within 24-48 hours from our team of experts</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-heart text-danger fa-3x"></i>
                            </div>
                            <h4 class="card-title fw-bold mb-3">Completely Free</h4>
                            <p class="card-text text-muted">Our veterinary consultation service is completely free of charge - we're here to help</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vet Form Section -->
    <section class="vet-form-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-5">
                            <div class="text-center mb-5">
                                <h2 class="display-6 fw-bold text-dark mb-3">
                                    <i class="fas fa-clipboard-list text-primary me-2"></i>
                                    Consultation Request Form
                                </h2>
                                <p class="lead text-muted">Fill out the details below and our veterinarians will get back to you</p>
                            </div>
                            
                            <form class="vet-form" action="#" method="POST" id="vetForm">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="full-name" class="form-label fw-medium">
                                            <i class="fas fa-user text-primary me-1"></i>
                                            Your Full Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="full-name" id="full-name" placeholder="E.g. Danyel Rivera" class="form-control form-control-lg" required>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="contact" class="form-label fw-medium">
                                            <i class="fas fa-phone text-primary me-1"></i>
                                            Phone Number <span class="text-danger">*</span>
                                        </label>
                                        <input type="tel" name="contact" id="contact" placeholder="E.g. +63 9192153748" class="form-control form-control-lg" required>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-medium">
                                            <i class="fas fa-envelope text-primary me-1"></i>
                                            Email Address <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" name="email" id="email" placeholder="E.g. danyel@gmail.com" class="form-control form-control-lg" required>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="pet-type" class="form-label fw-medium">
                                            <i class="fas fa-paw text-primary me-1"></i>
                                            Pet Type <span class="text-danger">*</span>
                                        </label>
                                        <select name="pet-type" id="pet-type" class="form-select form-select-lg" required>
                                            <option value="">Select pet type</option>
                                            <option value="Dog">Dog</option>
                                            <option value="Cat">Cat</option>
                                            <option value="Other">Other</option>
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="pet-age" class="form-label fw-medium">
                                            <i class="fas fa-calendar-alt text-primary me-1"></i>
                                            Pet Age (approximate)
                                        </label>
                                        <select name="pet-age" id="pet-age" class="form-select form-select-lg">
                                            <option value="">Select age range</option>
                                            <option value="Puppy/Kitten (0-1 year)">Puppy/Kitten (0-1 year)</option>
                                            <option value="Young (1-3 years)">Young (1-3 years)</option>
                                            <option value="Adult (3-7 years)">Adult (3-7 years)</option>
                                            <option value="Senior (7+ years)">Senior (7+ years)</option>
                                            <option value="Unknown">Unknown</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="urgency" class="form-label fw-medium">
                                            <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                                            Urgency Level <span class="text-danger">*</span>
                                        </label>
                                        <select name="urgency" id="urgency" class="form-select form-select-lg" required>
                                            <option value="">Select urgency level</option>
                                            <option value="Low">Low - General question</option>
                                            <option value="Medium">Medium - Concerning symptom</option>
                                            <option value="High">High - Urgent but not emergency</option>
                                            <option value="Emergency">Emergency - Need immediate attention</option>
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="col-12">
                                        <label for="pet-details" class="form-label fw-medium">
                                            <i class="fas fa-notes-medical text-primary me-1"></i>
                                            Pet Health Concern <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="pet-details" id="pet-details" rows="6" 
                                                  placeholder="Please describe your pet's symptoms, problems, duration, and any other relevant details. The more information you provide, the better we can help..." 
                                                  class="form-control" required></textarea>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>

                                <!-- Emergency Notice -->
                                <div class="alert alert-warning border-0 mt-4">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-exclamation-circle text-warning me-3 mt-1"></i>
                                        <div>
                                            <h5 class="alert-heading fw-bold">Emergency Notice</h5>
                                            <p class="mb-0">If this is a life-threatening emergency, please contact your nearest veterinary clinic immediately or call an emergency vet hotline. This consultation service is not for emergencies requiring immediate attention.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="text-center mt-4">
                                    <button type="submit" name="submit" class="btn btn-primary btn-lg px-5 py-3" id="submitBtn">
                                        <i class="fas fa-paper-plane me-2"></i>
                                        <span>Submit Consultation Request</span>
                                        <div class="spinner-border spinner-border-sm ms-2" role="status" style="display: none;">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </button>
                                    <p class="text-muted mt-3 mb-0">
                                        <i class="fas fa-info-circle me-1"></i>
                                        You'll receive a response within 24-48 hours via email or phone
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold text-dark mb-3">
                    <i class="fas fa-question-circle text-info me-2"></i>
                    Frequently Asked Questions
                </h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h3 class="accordion-header">
                                <button class="accordion-button fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                                    How quickly will I get a response?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Our veterinarians typically respond within 24-48 hours. For urgent cases, we prioritize faster responses.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                    Is this service really free?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes! Our consultation service is completely free. We believe every pet deserves access to quality veterinary advice.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                    Can I submit photos of my pet?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Currently, we accept detailed descriptions. If photos are needed, our veterinarians will contact you directly for additional information.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                    What if my pet needs emergency care?
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    For life-threatening emergencies, please contact your nearest veterinary clinic immediately. Our consultation service is for non-emergency health concerns and general advice.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item border-0 shadow-sm">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                    What types of questions can I ask?
                                </button>
                            </h3>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    You can ask about symptoms, behavior changes, diet concerns, vaccination schedules, preventive care, and general pet health questions. Our vets are here to help with a wide range of concerns.
                                </div>
                            </div>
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
</body>

</html>
