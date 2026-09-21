import React from 'react';
import { Link } from 'react-router-dom';
import Footer from '../components/Footer';

const LandingPage = () => {
  return (
    <div style={{ backgroundColor: 'var(--cream-bg)', color: 'var(--dark-green)' }}>
      {/* Navbar */}
      <nav className="navbar navbar-expand-lg">
        <div className="container">
          <Link className="navbar-brand" to="#">
            <i className="bi bi-tree-fill me-2" style={{ color: '#215132' }}></i> SmartWaste
          </Link>
          <button className="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span className="navbar-toggler-icon"></span>
          </button>
          <div className="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul className="navbar-nav">
              <li className="nav-item"><a className="nav-link" href="#">Home</a></li>
              <li className="nav-item"><a className="nav-link" href="#services">Services</a></li>
              <li className="nav-item"><a className="nav-link" href="#vision">About</a></li>
              <li className="nav-item"><a className="nav-link" href="#footer">Contact</a></li>
            </ul>
          </div>
          <div className="d-none d-lg-block">
            <Link to="/login" className="btn btn-portal">Access Portal</Link>
          </div>
        </div>
      </nav>

      {/* Hero Section */}
      <section className="hero container">
        <div className="row align-items-center">
          <div className="col-lg-6 pe-lg-5 position-relative z-1 mb-5 mb-lg-0">
            <h1 className="hero-title">Smart Waste Management for a Cleaner Tomorrow</h1>
            <p className="hero-text">Our platform connects citizens, administrators, and sanitation workers to ensure efficient waste management through real-time complaint tracking and smart coordination.</p>
            <div className="d-flex gap-3">
              <Link to="/login" className="btn btn-primary-dark">Report Complaint</Link>
              <a href="#services" className="btn btn-outline-dark">Read More</a>
            </div>
          </div>
          <div className="col-lg-6 position-relative z-1">
            <div className="hero-image-wrapper">
              <img src="https://i.pinimg.com/736x/a3/ff/c3/a3ffc3a1a6ef2b30c0ecc37ec7773cf7.jpg" className="hero-image" alt="Sprouting Plant in Soil" />
            </div>
          </div>
        </div>
      </section>

      {/* Dark Feature Section */}
      <section className="feature-dark px-3">
        <div className="feature-dark-bg-image"></div>
        <div className="container feature-dark-content">
          <div className="row align-items-center g-5">
            <div className="col-lg-5">
              <img src="https://i.pinimg.com/1200x/e5/43/93/e5439382d0783d187a21e9dc3c0dc619.jpg" className="left-tall-image shadow-lg" alt="Recycling worker in nature" />
            </div>
            <div className="col-lg-7 ps-lg-5">
              <h2 className="dark-section-title">Towards A Cleaner And Smarter City</h2>

              <div className="bullet-item mt-5">
                <i className="bi bi-briefcase-fill bullet-icon"></i>
                <div>
                  <h4 className="bullet-title">Efficient Waste Management:</h4>
                  <p className="bullet-text">Our system ensures timely reporting and resolution of waste issues by connecting citizens, administrators, and workers on a single platform, reducing delays and improving cleanliness across the city.</p>
                </div>
              </div>

              <div className="bullet-item">
                <i className="bi bi-droplet-half bullet-icon"></i>
                <div>
                  <h4 className="bullet-title">Community Participation:</h4>
                  <p className="bullet-text">By empowering citizens to actively report and monitor waste issues, we encourage community involvement in maintaining a clean and healthy environment.</p>
                </div>
              </div>

              <a href="#" className="btn-outline-white">More About Us</a>
            </div>
          </div>
        </div>
      </section>

      {/* Services Grid */}
      <section id="services" className="services">
        <div className="container">
          <div className="section-header">
            <h2>Our Service</h2>
            <p>At Smart Waste Management System, our services are designed to simplify waste reporting, improve coordination, and ensure efficient resolution of sanitation issues in real time.</p>
          </div>

          <div className="row g-4">
            <div className="col-md-4">
              <div className="service-card shadow-sm">
                <img src="https://i.pinimg.com/1200x/04/b3/ac/04b3acede57bb4ebf5609dfa45e6571e.jpg" className="service-img" alt="Waste Bin" />
                <h4>Smart Complaint Reporting</h4>
                <p>Easily report waste-related issues by providing location, description, and images, enabling quick identification and action by authorities.</p>
              </div>
            </div>
            <div className="col-md-4">
              <div className="service-card shadow-sm">
                <img src="https://i.pinimg.com/1200x/0d/c6/24/0dc624db86706e0d6e8f07d93363efd8.jpg" className="service-img" alt="Community Sorting" />
                <h4>Real-Time Tracking & Management</h4>
                <p>Track your complaints in real-time and monitor their progress from submission to completion, ensuring transparency and accountability.</p>
              </div>
            </div>
            <div className="col-md-4">
              <div className="service-card shadow-sm">
                <img src="https://i.pinimg.com/1200x/0d/90/54/0d9054474a9e5f1e3a5bbfd9ff1410da.jpg" className="service-img" alt="Farming" />
                <h4>Efficient Task Execution</h4>
                <p>Workers can accept tasks, update status, and upload proof of completion, ensuring proper resolution and maintaining service quality.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Vision Gallery */}
      <section id="vision" className="vision">
        <div className="container text-center">
          <h2 style={{ fontSize: '2.8rem', fontWeight: 800, maxWidth: '800px', margin: '0 auto 30px' }}>Building a Cleaner Future with Smart Waste Management</h2>
          <p style={{ color: 'var(--muted-green)', maxWidth: '800px', margin: '0 auto 40px', lineHeight: 1.6 }}>
            A cleaner and healthier future depends on efficient waste management and active community participation. By using our system, citizens can report issues, authorities can take timely action, and workers can ensure proper resolution—creating a cleaner, safer, and more sustainable environment for everyone.
          </p>

          <div className="vision-tags mb-5">
            <span className="vision-tag"><i className="bi bi-check-circle-fill text-success"></i> Safe Environment</span>
            <span className="vision-tag"><i className="bi bi-check-circle-fill text-success"></i> Waste Recycling</span>
          </div>
        </div>
      </section>

      {/* Footer */}
      <Footer />
    </div>
  );
};

export default LandingPage;
