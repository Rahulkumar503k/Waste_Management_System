import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import Navbar from '../components/Navbar';

const LoginPage = () => {
  const [isLoginView, setIsLoginView] = useState(false); // Default to signup view matching Blade template
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [errorMsg, setErrorMsg] = useState('');

  const { login, signup } = useAuth();
  const navigate = useNavigate();

  const handleRoleRedirect = (userRole) => {
    if (userRole === 'admin') navigate('/admin/dashboard');
    else if (userRole === 'worker') navigate('/worker/dashboard');
    else navigate('/user/dashboard');
  };

  const handleSignupSubmit = async (e) => {
    e.preventDefault();
    setErrorMsg('');
    try {
      const u = await signup(name, email, password);
      handleRoleRedirect(u.role);
    } catch (err) {
      setErrorMsg(err.response?.data?.message || 'Signup failed!');
    }
  };

  const handleLoginSubmit = async (e) => {
    e.preventDefault();
    setErrorMsg('');
    try {
      const u = await login(email, password);
      handleRoleRedirect(u.role);
    } catch (err) {
      setErrorMsg(err.response?.data?.message || 'Invalid credentials! Please check your email and password.');
    }
  };

  return (
    <>
      <Navbar />
      <div className="container pb-5" style={{ paddingBottom: 0, maxWidth: '1200px' }}>
        <div className="auth-wrapper" style={{ minHeight: '85vh', display: 'flex', alignItems: 'center', justifyContent: 'center', padding: '20px 0' }}>
          <div className="auth-card" style={{ backgroundColor: 'white', borderRadius: '20px', boxShadow: '0 30px 60px rgba(5, 31, 32, 0.1)', display: 'flex', width: '100%', maxWidth: '1050px', minHeight: '650px', overflow: 'hidden' }}>
            
            {/* Left Image Panel */}
            <div className="auth-image-panel d-none d-md-flex">
              <div className="image-content">
                <div className="image-header">
                  <div className="brand-logo">SMARTWASTE</div>
                  <Link to="/" className="back-btn">Back to website →</Link>
                </div>
                
                <div className="image-footer">
                  <h2>Save Planet,<br />Go Green</h2>
                  <div className="carousel-indicators-custom">
                    <div className="indicator"></div>
                    <div className="indicator"></div>
                    <div className="indicator active"></div>
                  </div>
                </div>
              </div>
            </div>

            {/* Right Form Panel */}
            <div className="auth-form-panel">
              {errorMsg && (
                <div className="alert alert-danger p-2 mb-4" style={{ background: '#ff4d4d20', color: '#ff4d4d', border: 'none', fontSize: '0.9rem' }}>
                  {errorMsg}
                </div>
              )}

              {/* Sign Up Form View */}
              {!isLoginView ? (
                <div id="signup-view">
                  <h1 className="auth-title">Create an account</h1>
                  <p className="auth-subtitle">Already have an account? <span className="auth-link" onClick={() => { setIsLoginView(true); setErrorMsg(''); }}>Log in</span></p>

                  <form onSubmit={handleSignupSubmit}>
                    <div className="custom-input-group mb-3">
                      <input
                        type="text"
                        className="custom-input"
                        placeholder="Full name"
                        value={name}
                        onChange={(e) => setName(e.target.value)}
                        required
                      />
                    </div>
                    
                    <div className="mb-3">
                      <input
                        type="email"
                        className="custom-input"
                        placeholder="Email"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        required
                      />
                    </div>
                    
                    <div className="mb-3 input-with-icon">
                      <input
                        type={showPassword ? 'text' : 'password'}
                        className="custom-input"
                        placeholder="Enter your password"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        required
                        minLength={6}
                      />
                      <i className={`bi ${showPassword ? 'bi-eye-slash' : 'bi-eye'} eye-icon`} onClick={() => setShowPassword(!showPassword)}></i>
                    </div>

                    <div className="checkbox-container">
                      <input type="checkbox" className="custom-checkbox" id="terms" required />
                      <label htmlFor="terms" className="checkbox-label">I agree to the <span className="auth-link">Terms & Conditions</span></label>
                    </div>

                    <button type="submit" className="btn-submit">Create account</button>
                  </form>
                </div>
              ) : (
                /* Log In Form View */
                <div id="login-view">
                  <h1 className="auth-title">Welcome back</h1>
                  <p className="auth-subtitle">Don't have an account? <span className="auth-link" onClick={() => { setIsLoginView(false); setErrorMsg(''); }}>Sign up</span></p>

                  <form onSubmit={handleLoginSubmit}>
                    <div className="mb-3">
                      <input
                        type="email"
                        className="custom-input"
                        placeholder="Email"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        required
                      />
                    </div>
                    
                    <div className="mb-3 input-with-icon">
                      <input
                        type={showPassword ? 'text' : 'password'}
                        className="custom-input"
                        placeholder="Enter your password"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        required
                      />
                      <i className={`bi ${showPassword ? 'bi-eye-slash' : 'bi-eye'} eye-icon`} onClick={() => setShowPassword(!showPassword)}></i>
                    </div>

                    <div className="checkbox-container">
                      <input type="checkbox" className="custom-checkbox" id="remember" />
                      <label htmlFor="remember" className="checkbox-label">Remember me for 30 days</label>
                    </div>

                    <button type="submit" className="btn-submit">Log in</button>
                  </form>
                </div>
              )}

            </div>
          </div>
        </div>
      </div>
    </>
  );
};

export default LoginPage;
