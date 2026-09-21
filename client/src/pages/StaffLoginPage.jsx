import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import Navbar from '../components/Navbar';

const StaffLoginPage = () => {
  const [activeTab, setActiveTab] = useState('admin'); // 'admin' or 'worker'
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [errorMsg, setErrorMsg] = useState('');

  const { staffLogin } = useAuth();
  const navigate = useNavigate();

  const handleTabSwitch = (tab) => {
    setActiveTab(tab);
    setErrorMsg('');
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setErrorMsg('');
    try {
      const u = await staffLogin(email, password, activeTab);
      if (u.role === 'admin') navigate('/admin/dashboard');
      else if (u.role === 'worker') navigate('/worker/dashboard');
      else navigate('/user/dashboard');
    } catch (err) {
      setErrorMsg(err.response?.data?.message || 'Invalid login credentials.');
    }
  };

  return (
    <>
      <Navbar />
      <div className="container login-wrapper">
        <div className="text-center mb-4">
          <h1 className="brand-title">Smart Waste Management</h1>
          <div className="badge-working">WORKING DASHBOARD</div>
        </div>

        <div className="login-card">
          {/* Custom Toggles */}
          <div className="pt-3 pb-2 px-3">
            <div className="role-toggles row gx-2">
              <div className="col-6">
                <div
                  className={`role-btn ${activeTab === 'admin' ? 'active' : ''}`}
                  id="btn-admin"
                  onClick={() => handleTabSwitch('admin')}
                >
                  <span>🔐</span> Admin
                </div>
              </div>
              <div className="col-6">
                <div
                  className={`role-btn ${activeTab === 'worker' ? 'active' : ''}`}
                  id="btn-worker"
                  onClick={() => handleTabSwitch('worker')}
                >
                  <span>👤</span> Worker
                </div>
              </div>
            </div>
          </div>

          <div className="card-padding">
            {errorMsg && (
              <div className="alert alert-danger p-2 text-center small fw-bold mb-3">{errorMsg}</div>
            )}

            {/* Admin Form */}
            {activeTab === 'admin' && (
              <div id="form-admin" className="tab-content-custom active">
                <h2 className="form-title">Admin Portal</h2>
                <p className="form-subtitle">Welcome back, Administrator</p>

                <form onSubmit={handleSubmit}>
                  <div className="mb-4">
                    <label className="custom-label">EMAIL ADDRESS</label>
                    <input
                      type="email"
                      className="form-control custom-input"
                      placeholder="admin@admin.com"
                      value={email}
                      onChange={(e) => setEmail(e.target.value)}
                      required
                    />
                  </div>

                  <div className="mb-4">
                    <label className="custom-label">PASSWORD</label>
                    <input
                      type="password"
                      className="form-control custom-input"
                      placeholder="••••••••"
                      value={password}
                      onChange={(e) => setPassword(e.target.value)}
                      required
                    />
                  </div>

                  <button type="submit" className="btn btn-access">Access Dashboard</button>
                </form>

                <div className="secure-footer">
                  <span>🔒</span> Secure Admin Environment
                </div>
              </div>
            )}

            {/* Worker Form */}
            {activeTab === 'worker' && (
              <div id="form-worker" className="tab-content-custom active">
                <h2 className="form-title">Worker Portal</h2>
                <p className="form-subtitle">Welcome back, Worker</p>

                <form onSubmit={handleSubmit}>
                  <div className="mb-4">
                    <label className="custom-label">EMAIL ADDRESS</label>
                    <input
                      type="email"
                      className="form-control custom-input"
                      placeholder="worker@worker.com"
                      value={email}
                      onChange={(e) => setEmail(e.target.value)}
                      required
                    />
                  </div>

                  <div className="mb-4">
                    <label className="custom-label">PASSWORD</label>
                    <input
                      type="password"
                      className="form-control custom-input"
                      placeholder="••••••••"
                      value={password}
                      onChange={(e) => setPassword(e.target.value)}
                      required
                    />
                  </div>

                  <button type="submit" className="btn btn-access">Access Dashboard</button>
                </form>

                <div className="secure-footer">
                  <span>🔒</span> Secure Worker Environment
                </div>
              </div>
            )}

          </div>
        </div>
      </div>
    </>
  );
};

export default StaffLoginPage;
