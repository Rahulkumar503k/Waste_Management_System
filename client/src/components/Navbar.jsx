import React from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { useTheme } from '../context/ThemeContext';

const Navbar = ({ navbarIcons }) => {
  const { user, logout } = useAuth();
  const { darkMode, toggleDarkMode } = useTheme();
  const navigate = useNavigate();

  const handleLogout = () => {
    logout();
    navigate('/login');
  };

  const initial = user && user.name ? user.name.charAt(0).toUpperCase() : 'U';

  return (
    <nav className="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 shadow-sm">
      <div className="container">
        <Link className="navbar-brand" to={user ? (user.role === 'admin' ? '/admin/dashboard' : user.role === 'worker' ? '/worker/dashboard' : '/user/dashboard') : '/'}>
          <i className="bi bi-tree-fill me-2" style={{ color: 'var(--c-light)' }}></i> Smart Waste Management
        </Link>
        <div className="d-flex align-items-center">
          {user ? (
            <>
              {/* Dark Mode Toggle */}
              <div className="form-check form-switch me-3 d-flex align-items-center" title="Toggle Dark Mode">
                <input
                  className="form-check-input"
                  type="checkbox"
                  role="switch"
                  id="darkModeToggle"
                  checked={darkMode}
                  onChange={toggleDarkMode}
                  style={{ cursor: 'pointer', width: '2.5rem', height: '1.25rem' }}
                />
                <label className="form-check-label ms-2 text-c-lightest" htmlFor="darkModeToggle">
                  <i className="bi bi-moon-stars-fill"></i>
                </label>
              </div>

              {/* Custom Navbar Icons Stack */}
              {navbarIcons}

              {/* Profile Dropdown */}
              <div className="dropdown">
                <a
                  href="#"
                  className="d-flex align-items-center text-decoration-none dropdown-toggle rounded-circle profile-avatar-btn shadow-sm"
                  id="profileDropdown"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  style={{
                    width: '40px',
                    height: '40px',
                    backgroundColor: 'var(--c-light)',
                    color: 'var(--c-darkest)',
                    justifyContent: 'center',
                    fontWeight: 'bold',
                    fontSize: '1.2rem',
                    transition: 'transform 0.2s, box-shadow 0.2s',
                  }}
                >
                  {initial}
                </a>
                <ul className="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" aria-labelledby="profileDropdown" style={{ borderRadius: '12px', minWidth: '220px' }}>
                  <li className="px-3 py-3 text-center border-bottom">
                    <div className="fw-bold fs-5 dropdown-name-text" style={{ color: 'var(--c-dark)' }}>
                      {user.name ? user.name.charAt(0).toUpperCase() + user.name.slice(1) : ''}
                    </div>
                    <div className="text-muted small mt-1">{user.email}</div>
                    <div className="mt-2">
                      <span className="badge bg-c-medium text-white text-uppercase px-3 py-2" style={{ borderRadius: '20px' }}>
                        {user.role}
                      </span>
                    </div>
                  </li>
                  <li>
                    <hr className="dropdown-divider mb-1" />
                  </li>
                  <li>
                    <button onClick={handleLogout} className="dropdown-item py-2 text-danger fw-bold d-flex align-items-center border-0 bg-transparent w-100">
                      <i className="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                  </li>
                </ul>
              </div>
            </>
          ) : (
            <Link to="/staff-login" className="btn btn-custom btn-sm shadow-sm">
              Admin / Worker Login
            </Link>
          )}
        </div>
      </div>
    </nav>
  );
};

export default Navbar;
