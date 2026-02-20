<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VACB | Software Development Division</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.05);
            pointer-events: none;
        }

        /* Navbar */
        .navbar-custom {
            background: linear-gradient(135deg, #8b9ef1ff, #764ba2);
            backdrop-filter: blur(10px);
        }

        /* Glass Cards */
        .feature-card {
            border: none;
            background: #ffffff;
            border-radius: 16px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 5px;
            background: linear-gradient(90deg, #3b82f6, #06b6d4);
            transition: height 0.3s ease;
            z-index: -1;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .feature-card:hover::before {
            height: 100%;
            opacity: 0.05;
        }

        /* Contact Cards */
        .contact-card {
            border: none;
            border-radius: 16px;
            transition: transform 0.3s ease;
        }
        .contact-card:hover {
            transform: translateY(-5px);
        }
        .icon-box-lg {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 2rem;
            margin: 0 auto;
        }

        /* Footer */
        footer {
            background: #0f172a;
            color: #94a3b8;
        }
    </style>
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <div class="bg-primary text-white icon-box-sm rounded p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <div class="d-flex flex-column">
                <span class="fw-bold lh-1">VACB</span>
                <span class="small text-white" style="font-size: 0.75rem;">Software Division</span>
            </div>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link fw-medium px-3" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link fw-medium px-3" href="#contact">Contact</a></li>
                <li class="nav-item"><a class="nav-link fw-medium px-3" href="{{ route('employee.check') }}">Check</a></li>
                <li class="nav-item ms-lg-2">
                    <a class="nav-link btn btn-primary text-white rounded-pill px-4 shadow-sm" href="{{ route('login') }}">
                        Login <i class="bi bi-arrow-right-short"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- CAROUSEL -->
<div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000" style="margin-top: 76px;">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
    </div>
    
    <div class="carousel-inner">
        <div class="carousel-item active">
            <div style="height: 500px; background: linear-gradient(rgba(15,23,42,0.6), rgba(15,23,42,0.9)), url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat; position: relative;">
                <div class="carousel-caption d-none d-md-block pb-5 mb-5">
                    <h2 class="display-4 fw-bold text-white">Secure Software Solutions</h2>
                    <p class="lead text-light opacity-75">Built for governance and accountability</p>
                </div>
            </div>
        </div>
        
        <div class="carousel-item">
             <div style="height: 500px; background: linear-gradient(rgba(15,23,42,0.6), rgba(15,23,42,0.9)), url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat; position: relative;">
                <div class="carousel-caption d-none d-md-block pb-5 mb-5">
                    <h2 class="display-4 fw-bold text-white">Digital Governance</h2>
                    <p class="lead text-light opacity-75">Efficient systems for public service</p>
                </div>
            </div>
        </div>
        
        <div class="carousel-item">
             <div style="height: 500px; background: linear-gradient(rgba(15,23,42,0.6), rgba(15,23,42,0.9)), url('https://images.unsplash.com/photo-1558494949-ef010cbdcc51?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat; position: relative;">
                <div class="carousel-caption d-none d-md-block pb-5 mb-5">
                    <h2 class="display-4 fw-bold text-white">Transparency & Integrity</h2>
                    <p class="lead text-light opacity-75">Technology supporting vigilance operations</p>
                </div>
            </div>
        </div>
    </div>
    
    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- HERO -->
<section class="hero-section text-center">
    <div class="container position-relative z-1">
        <span class="badge bg-primary bg-opacity-25 text-primary-emphasis border border-primary-subtle rounded-pill px-3 py-2 mb-3">
             <i class="bi bi-shield-check me-2"></i>Official Portal
        </span>
        <h1 class="display-3 fw-bold mb-3 text-white">Software Development Division</h1>
        <p class="lead text-secondary-emphasis mb-4 opacity-75">Vigilance & Anti-Corruption Bureau Directorate, Kerala</p>
        <p class="mb-0 text-white-50">Designing, developing, and maintaining secure digital solutions</p>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="py-5" style="margin-top: -50px; position: relative; z-index: 2;">
    <div class="container">
        <div class="row g-4">
            
            <div class="col-md-4">
                <div class="card feature-card h-100 shadow p-3">
                    <div class="card-body text-center">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex p-3 mb-4">
                            <i class="bi bi-bullseye fs-2"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Mission</h4>
                        <ul class="list-unstyled text-secondary mb-0 d-flex flex-column gap-2 text-start mx-auto" style="max-width: 250px;">
                            <li><i class="bi bi-check2-circle text-primary me-2"></i>Secure software solutions</li>
                            <li><i class="bi bi-check2-circle text-primary me-2"></i>Operational efficiency</li>
                            <li><i class="bi bi-check2-circle text-primary me-2"></i>Transparency</li>
                            <li><i class="bi bi-check2-circle text-primary me-2"></i>Digital governance</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                 <div class="card feature-card h-100 shadow p-3">
                    <div class="card-body text-center">
                        <div class="bg-info bg-opacity-10 text-info rounded-circle d-inline-flex p-3 mb-4">
                            <i class="bi bi-cpu fs-2"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Technologies</h4>
                         <ul class="list-unstyled text-secondary mb-0 d-flex flex-column gap-2 text-start mx-auto" style="max-width: 250px;">
                            <li><i class="bi bi-code-slash text-info me-2"></i>PHP & MySQL</li>
                            <li><i class="bi bi-layout-text-window-reverse text-info me-2"></i>Bootstrap UI</li>
                            <li><i class="bi bi-cloud-arrow-up text-info me-2"></i>REST APIs</li>
                            <li><i class="bi bi-shield-lock text-info me-2"></i>Secure Authentication</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                 <div class="card feature-card h-100 shadow p-3">
                    <div class="card-body text-center">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex p-3 mb-4">
                            <i class="bi bi-briefcase fs-2"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Services</h4>
                        <ul class="list-unstyled text-secondary mb-0 d-flex flex-column gap-2 text-start mx-auto" style="max-width: 250px;">
                            <li><i class="bi bi-check-lg text-success me-2"></i>Case Management</li>
                            <li><i class="bi bi-check-lg text-success me-2"></i>Internal Portals</li>
                            <li><i class="bi bi-check-lg text-success me-2"></i>Workflow Automation</li>
                            <li><i class="bi bi-check-lg text-success me-2"></i>Analytics</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section id="contact" class="py-5 bg-white">
    <div class="container py-4">

        <div class="text-center mb-5">
            <span class="text-uppercase text-primary fw-bold small tracking-wide">Connect With Us</span>
            <h2 class="fw-bold display-6 mt-2">Get in Touch</h2>
            <p class="text-muted lead">
                Software Development Division,<br>
                Vigilance & Anti-Corruption Bureau, Kerala
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            
            <div class="col-md-4">
                <div class="card contact-card shadow-sm h-100 p-4 border-0 bg-light">
                    <div class="card-body text-center">
                        <div class="icon-box-lg bg-white text-primary shadow-sm mb-4">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h5 class="fw-bold">Office Address</h5>
                        <p class="text-secondary mt-3 mb-0">
                            Vigilance & Anti-Corruption Bureau<br>
                            Thiruvananthapuram, Kerala
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card contact-card shadow-sm h-100 p-4 border-0 bg-light">
                     <div class="card-body text-center">
                        <div class="icon-box-lg bg-white text-success shadow-sm mb-4">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <h5 class="fw-bold">Email Us</h5>
                        <p class="text-secondary mt-3 mb-0">
                            software.vacb@kerala.gov.in
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card contact-card shadow-sm h-100 p-4 border-0 bg-light">
                     <div class="card-body text-center">
                        <div class="icon-box-lg bg-white text-warning shadow-sm mb-4">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <h5 class="fw-bold">Call Us</h5>
                        <p class="text-secondary mt-3 mb-0">
                            0471 2305033<br>
                            <span class="small text-muted">10:00 AM – 5:00 PM</span>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="py-4 text-center border-top">
    <div class="container">
        <p class="mb-0 text-secondary small text-white">
            &copy; <?php echo date("Y"); ?> Vigilance & Anti-Corruption Bureau, Kerala<br>
            <span class="text-white-50">Software Development Division</span>
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
