<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Waste Management System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --c-darkest: #051F20;
            --c-darker: #0B2B26;
            --c-dark: #163832;
            --c-medium: #235347;
            --c-light: #8EB69B;
            --c-lightest: #DAF1DE;

            --cream-bg: var(--c-lightest);
            --dark-green: var(--c-darkest);
            --accent-green: var(--c-medium);
            --muted-green: var(--c-dark);
        }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--cream-bg);
            color: var(--dark-green);
        }
        
        /* Navbar */
        .navbar { padding: 20px 0; }
        .navbar-brand { font-weight: 800; font-size: 1.5rem; color: var(--dark-green) !important; display: flex; align-items: center; }
        .nav-link { color: var(--dark-green) !important; font-weight: 600; font-size: 0.95rem; margin: 0 10px; }
        
        .btn-portal {
            background-color: white;
            color: var(--dark-green);
            border: 2px solid transparent;
            border-radius: 50px;
            padding: 8px 24px;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .btn-portal:hover {
            border-color: var(--dark-green);
            background-color: transparent;
        }

        /* Hero Section */
        .hero { padding: 80px 0 100px; position: relative; }
        .hero-title {
            font-size: 4rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 25px;
            letter-spacing: -1px;
        }
        .hero-text {
            color: var(--c-dark);
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 40px;
            max-width: 90%;
        }
        .btn-primary-dark {
            background-color: var(--c-medium);
            color: white;
            border-radius: 50px;
            padding: 12px 35px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            border: 2px solid var(--c-medium);
        }
        .btn-primary-dark:hover { background-color: transparent; color: var(--c-medium); }
        
        .btn-outline-dark {
            background-color: transparent;
            color: var(--c-medium);
            border-radius: 50px;
            padding: 12px 35px;
            font-weight: 600;
            text-decoration: none;
            border: 2px solid var(--c-medium);
            transition: 0.3s;
        }
        .btn-outline-dark:hover { background-color: var(--c-medium); color: white; }

        .hero-image-wrapper {
            position: relative;
            z-index: 1;
        }
        .hero-image {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(5,31,32,0.1);
            object-fit: cover;
            height: 500px;
        }

        /* Feature Dark Section */
        .feature-dark {
            background-color: var(--c-darker);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        .feature-dark-bg-image {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: url('https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&q=80') center/cover;
            opacity: 0.15;
            z-index: 0;
        }
        .feature-dark-content { position: relative; z-index: 1; }
        
        .left-tall-image {
            border-radius: 20px;
            border: 2px solid rgba(255,255,255,0.2);
            width: 100%;
            height: 550px;
            object-fit: cover;
        }

        .dark-section-title { font-size: 3rem; font-weight: 800; line-height: 1.2; margin-bottom: 40px; }
        
        .bullet-item { display: flex; align-items: flex-start; margin-bottom: 30px; }
        .bullet-icon { color: var(--c-light); font-size: 1.5rem; margin-right: 15px; margin-top: 5px; }
        .bullet-title { font-weight: 700; font-size: 1.25rem; margin-bottom: 8px; }
        .bullet-text { color: rgba(218,241,222,0.8); font-size: 0.95rem; line-height: 1.6; }

        .btn-outline-white {
            display: inline-block;
            color: white;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50px;
            padding: 10px 30px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            margin-top: 20px;
        }
        .btn-outline-white:hover { border-color: white; background: rgba(255,255,255,0.1); }

        /* Services Grid Section */
        .services { padding: 100px 0; background-color: white; }
        .section-header { text-align: center; margin-bottom: 60px; }
        .section-header h2 { font-size: 3rem; font-weight: 900; color: var(--c-darkest); }
        .section-header p { color: var(--c-dark); max-width: 700px; margin: 20px auto 0; font-size: 1.05rem; line-height: 1.6;}
        
        .service-card {
            background: var(--cream-bg);
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            height: 100%;
            transition: transform 0.3s;
        }
        .service-card:hover { transform: translateY(-10px); }
        .service-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 25px;
        }
        .service-card h4 { font-weight: 800; font-size: 1.2rem; margin-bottom: 15px; color: var(--c-darkest); }
        .service-card p { color: var(--c-dark); font-size: 0.9rem; line-height: 1.6; margin-bottom: 0;}

        /* Vision Gallery Section */
        .vision { padding: 100px 0; background-color: var(--cream-bg); position: relative; }
        .vision-tags { display: flex; justify-content: center; gap: 15px; margin-bottom: 40px; }
        .vision-tag { 
            background: white; 
            color: var(--c-darkest); 
            padding: 8px 20px; 
            border-radius: 50px; 
            font-size: 0.9rem; 
            font-weight: 600; 
            box-shadow: 0 4px 10px rgba(5,31,32,0.05);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .vision-tag i {
            color: var(--c-medium) !important;
        }

        .gallery-img {
            width: 100%;
            border-radius: 20px;
            object-fit: cover;
            height: 300px;
        }
        .gallery-img.tall {
            height: 350px;
        }

        /* Footer */
        footer {
            background-color: var(--c-darkest);
            color: white;
            padding: 80px 0 40px;
        }
        .footer-logo {
            font-weight: 800; font-size: 1.5rem; display: flex; align-items: center; margin-bottom: 20px;
        }
        .footer-logo i { color: var(--c-light) !important; }
        .footer-text {
            color: rgba(218,241,222,0.7);
            line-height: 1.6;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }
        .footer-links h5 { font-weight: 700; margin-bottom: 25px; font-size: 1.1rem; }
        .footer-links ul { list-style: none; padding: 0; }
        .footer-links li { margin-bottom: 15px; }
        .footer-links a { 
            color: rgba(218,241,222,0.7); 
            text-decoration: none; 
            transition: color 0.3s;
        }
        .footer-links a:hover { color: white; }
        
        .social-icons a {
            color: white;
            margin-right: 15px;
            font-size: 1.2rem;
            opacity: 0.7;
            transition: 0.3s;
        }
        .social-icons a:hover { opacity: 1; }

        .footer-bottom-logo {
            font-size: 15vw;
            font-weight: 900;
            color: rgba(218,241,222,0.03);
            text-align: center;
            line-height: 0.8;
            overflow: hidden;
            margin-top: 50px;
            user-select: none;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-tree-fill me-2" style="color:#215132"></i> SmartWaste</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#vision">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#footer">Contact</a></li>
                </ul>
            </div>
            <div class="d-none d-lg-block">
                <a href="{{ route('login') }}" class="btn btn-portal">Access Portal</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero container">
        <div class="row align-items-center">
            <div class="col-lg-6 pe-lg-5 position-relative z-1 mb-5 mb-lg-0">
                <h1 class="hero-title">Smart Waste Management for a Cleaner Tomorrow</h1>
                <p class="hero-text">Our platform connects citizens, administrators, and sanitation workers to ensure efficient waste management through real-time complaint tracking and smart coordination.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('login') }}" class="btn btn-primary-dark">Report Complaint</a>
                    <a href="#services" class="btn btn-outline-dark">Read More</a>
                </div>
            </div>
            <div class="col-lg-6 position-relative z-1">
                <div class="hero-image-wrapper">
                    <img src="https://i.pinimg.com/736x/a3/ff/c3/a3ffc3a1a6ef2b30c0ecc37ec7773cf7.jpg" class="hero-image" alt="Sprouting Plant in Soil">
                </div>
            </div>
        </div>
    </section>

    <!-- Dark Feature Section -->
    <section class="feature-dark px-3">
        <div class="feature-dark-bg-image"></div>
        <div class="container feature-dark-content">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <img src="https://i.pinimg.com/1200x/e5/43/93/e5439382d0783d187a21e9dc3c0dc619.jpg" class="left-tall-image shadow-lg" alt="Recycling worker in nature">
                </div>
                <div class="col-lg-7 ps-lg-5">
                    <h2 class="dark-section-title">Towards A Cleaner And Smarter City</h2>
                    
                    <div class="bullet-item mt-5">
                        <i class="bi bi-briefcase-fill bullet-icon"></i>
                        <div>
                            <h4 class="bullet-title">Efficient Waste Management:</h4>
                            <p class="bullet-text">Our system ensures timely reporting and resolution of waste issues by connecting citizens, administrators, and workers on a single platform, reducing delays and improving cleanliness across the city.</p>
                        </div>
                    </div>
                    
                    <div class="bullet-item">
                        <i class="bi bi-droplet-half bullet-icon"></i>
                        <div>
                            <h4 class="bullet-title">Community Participation:</h4>
                            <p class="bullet-text">By empowering citizens to actively report and monitor waste issues, we encourage community involvement in maintaining a clean and healthy environment.</p>
                        </div>
                    </div>

                    <a href="#" class="btn-outline-white">More About Us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section id="services" class="services">
        <div class="container">
            <div class="section-header">
                <h2>Our Service</h2>
                <p>At Smart Waste Management System, our services are designed to simplify waste reporting, improve coordination, and ensure efficient resolution of sanitation issues in real time.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="service-card shadow-sm">
                        <img src="https://i.pinimg.com/1200x/04/b3/ac/04b3acede57bb4ebf5609dfa45e6571e.jpg" class="service-img" alt="Waste Bin">
                        <h4>Smart Complaint Reporting</h4>
                        <p>Easily report waste-related issues by providing location, description, and images, enabling quick identification and action by authorities.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card shadow-sm">
                        <img src="https://i.pinimg.com/1200x/0d/c6/24/0dc624db86706e0d6e8f07d93363efd8.jpg" class="service-img" alt="Community Sorting">
                        <h4>Real-Time Tracking & Management</h4>
                        <p>Track your complaints in real-time and monitor their progress from submission to completion, ensuring transparency and accountability.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card shadow-sm">
                        <img src="https://i.pinimg.com/1200x/0d/90/54/0d9054474a9e5f1e3a5bbfd9ff1410da.jpg" class="service-img" alt="Farming">
                        <h4>Efficient Task Execution</h4>
                        <p>Workers can accept tasks, update status, and upload proof of completion, ensuring proper resolution and maintaining service quality.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision Gallery -->
    <section id="vision" class="vision">
        <div class="container text-center">
            <h2 style="font-size: 2.8rem; font-weight: 800; max-width: 800px; margin: 0 auto 30px;">Building a Cleaner Future with Smart Waste Management</h2>
            <p style="color: var(--muted-green); max-width: 800px; margin: 0 auto 40px; line-height: 1.6;">
               A cleaner and healthier future depends on efficient waste management and active community participation. By using our system, citizens can report issues, authorities can take timely action, and workers can ensure proper resolution—creating a cleaner, safer, and more sustainable environment for everyone.
            </p>
            
            <div class="vision-tags mb-5">
                <span class="vision-tag"><i class="bi bi-check-circle-fill text-success"></i> Safe Environment</span>
                <span class="vision-tag"><i class="bi bi-check-circle-fill text-success"></i> Waste Recycling</span>
            </div>

            <!-- <div class="row g-3 align-items-center">
                <div class="col-md-3">
                    <img src="https://images.unsplash.com/photo-1416879598555-d41c9b609c18?auto=format&fit=crop&q=80&w=400" class="gallery-img tall" alt="Leaf Pattern">
                </div>
                <div class="col-md-3">
                    <img src="https://images.unsplash.com/photo-1622322646399-6e3e11d08e5c?auto=format&fit=crop&q=80&w=400" class="gallery-img mt-4" alt="Hands holding soil">
                </div>
                <div class="col-md-3">
                    <img src="https://images.unsplash.com/photo-1502427848202-ce4d081f26e5?auto=format&fit=crop&q=80&w=400" class="gallery-img mb-4" alt="Plant Sprout">
                </div>
                <div class="col-md-3">
                    <img src="https://images.unsplash.com/photo-1528659556358-18e385203fb7?auto=format&fit=crop&q=80&w=400" class="gallery-img tall" alt="Greenery Texture">
                </div>
            </div> -->
        </div>
    </section>

    <!-- Footer -->
    <footer id="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 pe-lg-5 mb-5 mb-lg-0">
                    <div class="footer-logo">
                        <i class="bi bi-tree-fill me-2 text-success"></i> SmartWaste
                    </div>
                    <p class="footer-text">We offer resources, tips, and solutions for eco-friendly practices, empowering individuals to create a greener, healthier planet.</p>
                    <div class="social-icons">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 footer-links mb-4 mb-lg-0 offset-lg-1">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#vision">About</a></li>
                        <li><a href="#services">Service</a></li>
                        <li><a href="{{ route('login') }}">Member Portal</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4 col-md-6 footer-links">
                    <h5>Get In Touch</h5>
                    <ul>
                        <li><a href="#">Contact us</a></li>
                        <li><a href="{{ route('login') }}">Access Dashboards</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom-logo">
            SmartWaste
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
