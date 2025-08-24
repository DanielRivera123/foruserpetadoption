<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pet Adoption - Find Your Perfect Companion</title>
  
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
            <a href="index.php" class="nav-link active fw-medium">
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

  <!-- Hero Section -->
  <section class="hero bg-gradient py-5">
    <div class="container">
      <div class="row align-items-center min-vh-75">
        <div class="col-lg-6">
          <div class="hero-content">
          <h1 class="display-4 fw-bold text-white mb-4">
              Find Your Perfect <span class="text-white">Companion</span>
            </h1>
            <p class="lead text-white mb-4">
              Give a loving home to pets in need of adoption. Every adoption saves a life and brings joy to families.
            </p>

            <div class="d-flex flex-wrap gap-3">
            <a href="pets.php" class="btn btn-primary btn-lg px-4 py-2 text-white">
                  <i class="fas fa-search me-2"></i>
                  Browse Pets
                </a>

              <a href="categories.php" class="btn btn-primary btn-lg px-4 py-2 text-white">
                <i class="fas fa-tags me-2"></i>
                View Categories
              </a>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="hero-image text-center">
            <div class="hero-pet-card position-relative">
              <div class="bg-white rounded-4 shadow-lg p-5 position-relative overflow-hidden">
                <div class="hero-pets d-flex justify-content-center gap-4 mb-3">
                  <div class="pet-icon bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="fas fa-dog text-white fa-2x"></i>
                  </div>
                  <div class="pet-icon bg-secondary bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="fas fa-cat text-white fa-2x"></i>
                  </div>
                </div>
                <div class="hero-heart position-absolute top-0 end-0 m-3">
                <i class="fas fa-heart fa-2x" style="color: #007BFF;"></i>
                </div>
                <p class="text-muted mb-0">Loving pets waiting for homes</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Quick Actions Section -->
  <section class="quick-actions py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="display-6 fw-bold text-dark mb-3">
          <i class="fas fa-bolt text-warning me-2"></i>
          Quick Actions
        </h2>
        <p class="lead text-muted">Get started with finding your perfect companion</p>
      </div>
      
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body text-center p-4">
              <div class="action-icon bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="fas fa-search text-white fa-2x"></i>
              </div>
              <h4 class="card-title fw-bold mb-3">Browse All Pets</h4>
              <p class="card-text text-muted mb-4">Explore all available pets waiting for adoption</p>
              <a href="pets.php" class="btn btn-outline-primary">
                <span>View All Pets</span>
                <i class="fas fa-arrow-right ms-2"></i>
              </a>
            </div>
          </div>
        </div>
        
        <div class="col-lg-4 col-md-6">
          <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body text-center p-4">
              <div class="action-icon bg-secondary bg-gradient rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="fas fa-tags text-white fa-2x"></i>
              </div>
              <h4 class="card-title fw-bold mb-3">By Category</h4>
              <p class="card-text text-muted mb-4">Find pets by specific categories like dogs or cats</p>
              <a href="categories.php" class="btn btn-outline-secondary">
                <span>Browse Categories</span>
                <i class="fas fa-arrow-right ms-2"></i>
              </a>
            </div>
          </div>
        </div>
        
        <div class="col-lg-4 col-md-6">
          <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body text-center p-4">
              <div class="action-icon bg-success bg-gradient rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="fas fa-stethoscope text-white fa-2x"></i>
              </div>
              <h4 class="card-title fw-bold mb-3">Vet Community</h4>
              <p class="card-text text-muted mb-4">Get free veterinary consultation for your pets</p>
              <a href="vet-community.php" class="btn btn-outline-success">
                <span>Chat with Vet</span>
                <i class="fas fa-arrow-right ms-2"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Terms and Conditions Section -->
  <section class="terms-section py-5" id="terms">
    <style>
      .terms-section .card { border-radius: 1rem; overflow: hidden; }
      .terms-hero {
        background: linear-gradient(135deg, #e9f2ff 0%, #f7f9ff 60%, #ffffff 100%);
        border-bottom: 1px solid rgba(0,0,0,.06);
      }
      .terms-hero .badge-soft {
        background: rgba(13,110,253,.1);
        color: #0d6efd;
        font-size: 1.05rem;
        display: inline-flex;
        align-items: center;
        gap: .25rem;
      }
      .terms-hero .badge-soft i { font-size: 1.2rem; }
      .sparkles {
        position: absolute; inset: 0; pointer-events: none; opacity:.8;
        background-image:
          radial-gradient(ellipse at 10% 10%, rgba(13,110,253,.12), transparent 35%),
          radial-gradient(ellipse at 90% 20%, rgba(111,66,193,.09), transparent 40%),
          radial-gradient(ellipse at 20% 90%, rgba(25,135,84,.10), transparent 40%);
        filter: blur(.5px);
      }

      .terms-list .list-group-item {
        border: 1px solid rgba(0,0,0,.06) !important;
        border-radius: .75rem;
        margin-bottom: .75rem;
        background: #fff;
        padding: 1rem 1.25rem;
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease, background .18s ease;
      }
      .terms-list .list-group-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 .75rem 1.25rem rgba(0,0,0,.08);
        border-color: rgba(13,110,253,.25);
        background: linear-gradient(0deg, rgba(13,110,253,.02), rgba(13,110,253,.02)), #fff;
      }

      .icon-bubble {
        width: 44px; height: 44px; min-width: 44px;
        border-radius: .75rem;
        display: inline-flex; align-items: center; justify-content: center;
        background: rgba(13,110,253,.1);
        color: #0d6efd;
        box-shadow: inset 0 0 0 1px rgba(13,110,253,.15);
        transition: transform .18s ease, background .18s ease;
      }
      .terms-list .list-group-item:hover .icon-bubble { transform: scale(1.06) rotate(-2deg); }

      .terms-list .item-text { font-size: 1.1rem; line-height: 1.6; }
      @media (min-width: 992px) { .terms-list .item-text { font-size: 1.18rem; } }

      .hover-arrow {
        opacity: 0; transform: translateX(-4px);
        transition: transform .18s ease, opacity .18s ease;
        color: #0d6efd;
      }
      .terms-list .list-group-item:hover .hover-arrow { opacity: 1; transform: translateX(0); }

      .alert .alert-heading { font-size: 1.2rem; }
      .alert p { font-size: 1.05rem; }

      .divider-dot {
        width: 6px; height: 6px; border-radius: 50%; background: #0d6efd;
        opacity:.35; display:inline-block; margin: 0 .25rem;
      }
    </style>

    <div class="container">
      <div class="card border-0 shadow-lg">
        <div class="terms-hero position-relative p-4 p-md-5">
          <div class="sparkles"></div>
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
              <div class="icon-bubble" style="background: rgba(13,110,253,.12); color:#0d6efd;">
                <i class="fas fa-clipboard-list"></i>
              </div>
              <div>
                <h2 class="fw-bold text-dark mb-1" style="font-size: clamp(1.6rem, 2.2vw + 1rem, 2.3rem);">
                  Terms and Conditions for Adoption
                </h2>
                <p class="text-muted mb-0" style="font-size: 1.05rem;">
                  Please read and understand these important requirements before adopting
                </p>
              </div>
            </div>
            <span class="badge badge-soft rounded-pill px-3 py-2">
              <i class="fas fa-shield-heart me-2"></i> Responsible Adoption
            </span>
          </div>
        </div>

        <div class="card-body p-4 p-md-5">
          <div class="row">
            <div class="col-lg-10 mx-auto">
              <ol class="list-group list-group-flush terms-list">
                <li class="list-group-item">
                  <div class="d-flex align-items-start gap-3">
                    <div class="icon-bubble"><i class="fas fa-home"></i></div>
                    <span class="item-text flex-grow-1">The pet will be staying inside your house.</span>
                
                  </div>
                </li>

                <li class="list-group-item">
                  <div class="d-flex align-items-start gap-3">
                    <div class="icon-bubble" style="background: rgba(25,135,84,.12); color:#198754;">
                      <i class="fas fa-syringe"></i>
                    </div>
                    <span class="item-text flex-grow-1">You are responsible for completing their vaccines (3X plus ARV shot), yearly booster, and deworming every 3 months. We will ask for a copy of their Pet Card.</span>
                 
                  </div>
                </li>

                <li class="list-group-item">
                  <div class="d-flex align-items-start gap-3">
                    <div class="icon-bubble" style="background: rgba(255,193,7,.15); color:#ffc107;">
                      <i class="fas fa-camera"></i>
                    </div>
                    <span class="item-text flex-grow-1">Willing to provide updates, pictures, and videos of the pet.</span>
                 
                  </div>
                </li>

                <li class="list-group-item">
                  <div class="d-flex align-items-start gap-3">
                    <div class="icon-bubble" style="background: rgba(13,202,240,.15); color:#0dcaf0;">
                      <i class="fas fa-eye"></i>
                    </div>
                    <span class="item-text flex-grow-1">Willing to allow visits for checking the pet's condition at your location.</span>
                   
                  </div>
                </li>

                <li class="list-group-item">
                  <div class="d-flex align-items-start gap-3">
                    <div class="icon-bubble" style="background: rgba(25,135,84,.12); color:#198754;">
                      <i class="fas fa-dollar-sign"></i>
                    </div>
                    <span class="item-text flex-grow-1">Willing to support the pet financially, especially in case of illness and veterinary needs.</span>
                  
                  </div>
                </li>

                <li class="list-group-item">
                  <div class="d-flex align-items-start gap-3">
                    <div class="icon-bubble" style="background: rgba(220,53,69,.12); color:#dc3545;">
                      <i class="fas fa-ban"></i>
                    </div>
                    <span class="item-text flex-grow-1">The pet will not be tied or kept in a cage.</span>
                   
                  </div>
                </li>

                <li class="list-group-item">
                  <div class="d-flex align-items-start gap-3">
                    <div class="icon-bubble" style="background: rgba(7, 75, 176, 0.12); color:#0d6efd;">
                      <i class="fas fa-shield-alt"></i>
                    </div>
                    <span class="item-text flex-grow-1">The pet will not be allowed outside the house without a leash or supervision.</span>
                 
                  </div>
                </li>
              </ol>
            </div>
          </div>

            <div class="row mt-4 mt-md-5 align-items-stretch">
            <div class="col-lg-6 mb-4 d-flex">
              <div class="alert alert-warning border-0 shadow-sm rounded-3 h-100 w-100 mb-0">
              <div class="d-flex align-items-start">
                <div class="icon-bubble" style="background: rgba(255,193,7,.2); color:#ffc107;">
                <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="ms-3">
                <h5 class="alert-heading fw-bold mb-1">Important Reminder</h5>
                <p class="mb-0">The pets we put up for adoption are rescued animals. They have experienced hardship. We are strict with the process because they deserve loving, permanent homes. Adoption is a lifelong commitment.</p>
                </div>
              </div>
              </div>
            </div>

            <div class="col-lg-6 mb-4 d-flex">
              <div class="alert alert-danger border-0 shadow-sm rounded-3 h-100 w-100 mb-0">
              <div class="d-flex align-items-start">
                <div class="icon-bubble" style="background: rgba(220,53,69,.18); color:#dc3545;">
                <i class="fas fa-heart"></i>
                </div>
                <div class="ms-3">
                <h5 class="alert-heading fw-bold mb-1">Your Commitment</h5>
                <p class="mb-0">If you decide to adopt, you must be fully responsible for the pet. They become part of your familya lifetime commitment to love, care, and protect.</p>
                </div>
              </div>
              </div>
            </div>
            </div>

          <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-2">
            <div class="text-muted small">
              Updated <span class="divider-dot"></span>
              <i class="far fa-calendar-alt me-1"></i> 2025
            </div>
            <div class="d-flex align-items-center gap-2">
              <div class="form-check me-2">
                <input class="form-check-input" type="checkbox" value="" id="agreeTerms">
                <label class="form-check-label" for="agreeTerms">I have read and agree</label>
              </div>
              <button class="btn btn-primary btn-lg px-4" id="continueBtn" disabled>
                <i class="fas fa-check-circle me-2"></i> Continue
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
      (function () {
        const cb = document.getElementById('agreeTerms');
        const btn = document.getElementById('continueBtn');
        if (cb && btn) {
          cb.addEventListener('change', () => { btn.disabled = !cb.checked; });

          btn.addEventListener('click', (e) => {
            e.preventDefault();
            if (!cb.checked) return;

            Swal.fire({
              title: 'Ready to continue?',
              text: 'You confirm that you have read and agree to the terms.',
              icon: 'question',
              showCancelButton: true,
              confirmButtonText: 'Yes, continue',
              cancelButtonText: 'Cancel',
              confirmButtonColor: '#0d6efd'
            }).then((result) => {
              if (result.isConfirmed) {
                Swal.fire({
                  title: 'Thank you!',
                  text: 'You may proceed.',
                  icon: 'success',
                  confirmButtonColor: '#0d6efd'
                });
                // TODO: navigate or perform next action if needed
                // window.location.href = 'pets.php';
              }
            });
          });
        }
      })();
    </script>
  </section>

  <!-- Social Section -->
  <section class="social-section py-5 bg-primary text-white">
    <div class="container">
      <div class="text-center">
        <h3 class="display-6 fw-bold mb-3">
          <i class="fas fa-share-alt me-2"></i>
          Connect With Us
        </h3>
        <p class="lead mb-4">Follow our journey and stay updated</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
          <a href="https://www.facebook.com/barkandchewCabsy" class="btn btn-light btn-lg" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-facebook-f text-primary me-2"></i>
            <span>Facebook</span>
          </a>
          <a href="https://api.whatsapp.com/send?phone=%2B639260624712" class="btn btn-success btn-lg" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-whatsapp me-2"></i>
            <span>WhatsApp</span>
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

  </p>
</div>
</div>
</footer>


  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  
  <!-- Custom JS -->
  <script src="js/main.js"></script>
</body>

</html>
