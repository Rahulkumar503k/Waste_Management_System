import React from 'react';
import { Link } from 'react-router-dom';

const Footer = () => {
  return (
    <footer id="footer">
      <div className="container">
        <div className="row">
          <div className="col-lg-4 pe-lg-5 mb-5 mb-lg-0">
            <div className="footer-logo">
              <i className="bi bi-tree-fill me-2 text-success"></i> SmartWaste
            </div>
            <p className="footer-text">
              We offer resources, tips, and solutions for eco-friendly practices, empowering individuals to create a greener, healthier planet.
            </p>
            <div className="social-icons">
              <a href="#"><i className="bi bi-facebook"></i></a>
              <a href="#"><i className="bi bi-twitter"></i></a>
              <a href="#"><i className="bi bi-instagram"></i></a>
              <a href="#"><i className="bi bi-linkedin"></i></a>
            </div>
          </div>

          <div className="col-lg-3 col-md-6 footer-links mb-4 mb-lg-0 offset-lg-1">
            <h5>Quick Links</h5>
            <ul>
              <li><a href="#">Home</a></li>
              <li><a href="#vision">About</a></li>
              <li><a href="#services">Service</a></li>
              <li><Link to="/login">Member Portal</Link></li>
            </ul>
          </div>

          <div className="col-lg-4 col-md-6 footer-links">
            <h5>Get In Touch</h5>
            <ul>
              <li><a href="#">Contact us</a></li>
              <li><Link to="/login">Access Dashboards</Link></li>
            </ul>
          </div>
        </div>
      </div>
      <div className="footer-bottom-logo">
        SmartWaste
      </div>
    </footer>
  );
};

export default Footer;
