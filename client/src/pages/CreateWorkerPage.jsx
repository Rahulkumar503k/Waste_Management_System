import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import API from '../services/api';
import Navbar from '../components/Navbar';

const CreateWorkerPage = () => {
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');

  const [errorMsg, setErrorMsg] = useState('');
  const [successMsg, setSuccessMsg] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const navigate = useNavigate();

  const handleSubmit = async (e) => {
    e.preventDefault();
    setErrorMsg('');
    setSuccessMsg('');
    setSubmitting(true);

    try {
      await API.post('/admin/workers', { name, email, password });
      setSuccessMsg('Worker created successfully');
      setTimeout(() => {
        navigate('/admin/dashboard');
      }, 1500);
    } catch (err) {
      setErrorMsg(err.response?.data?.message || 'Failed to create worker account.');
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <>
      <Navbar />
      <div className="container pb-5">
        <div className="row justify-content-center mt-5">
          <div className="col-md-6">
            <div className="card shadow-sm border-0 rounded-4">
              <div className="card-header bg-white border-0 pt-4 pb-0 text-center">
                <h4 className="fw-bold mb-0 text-dark">
                  <i className="bi bi-person-plus-fill me-2" style={{ color: 'var(--c-dark)' }}></i>Add New Worker
                </h4>
                <p className="text-muted small mt-1">Create a new worker account for the system.</p>
              </div>
              <div className="card-body p-4">
                {successMsg && (
                  <div className="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                    <i className="bi bi-check-circle-fill me-2"></i>{successMsg}
                  </div>
                )}

                {errorMsg && (
                  <div className="alert alert-danger bg-danger bg-opacity-10 text-danger border-0 shadow-sm" style={{ borderLeft: '4px solid #dc3545' }}>
                    {errorMsg}
                  </div>
                )}

                <form onSubmit={handleSubmit}>
                  <div className="mb-3">
                    <label className="form-label fw-bold text-muted small text-uppercase">Worker Name</label>
                    <div className="input-group text-dark shadow-sm">
                      <span className="input-group-text bg-white border-end-0"><i className="bi bi-person text-muted"></i></span>
                      <input
                        type="text"
                        className="form-control border-start-0 ps-0"
                        placeholder="e.g. John Doe"
                        value={name}
                        onChange={(e) => setName(e.target.value)}
                        required
                      />
                    </div>
                  </div>

                  <div className="mb-3">
                    <label className="form-label fw-bold text-muted small text-uppercase">Email Address</label>
                    <div className="input-group text-dark shadow-sm">
                      <span className="input-group-text bg-white border-end-0"><i className="bi bi-envelope text-muted"></i></span>
                      <input
                        type="email"
                        className="form-control border-start-0 ps-0"
                        placeholder="worker@example.com"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        required
                      />
                    </div>
                  </div>

                  <div className="mb-4">
                    <label className="form-label fw-bold text-muted small text-uppercase">Password</label>
                    <div className="input-group text-dark shadow-sm">
                      <span className="input-group-text bg-white border-end-0"><i className="bi bi-key text-muted"></i></span>
                      <input
                        type="password"
                        className="form-control border-start-0 ps-0"
                        placeholder="Enter secure password"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        required
                        minLength={6}
                      />
                    </div>
                    <div className="form-text mt-2"><i className="bi bi-shield-lock text-success me-1"></i>Password must be at least 6 characters.</div>
                  </div>

                  <div className="d-grid gap-2 d-md-flex justify-content-md-between align-items-center mt-4">
                    <Link to="/admin/dashboard" className="btn btn-light border shadow-sm fw-bold px-4">
                      <i className="bi bi-arrow-left me-1"></i> Cancel
                    </Link>
                    <button type="submit" className="btn text-white fw-bold shadow-sm px-4" style={{ backgroundColor: 'var(--c-dark)' }} disabled={submitting}>
                      {submitting ? 'Creating...' : 'Create Worker '}
                      <i className="bi bi-arrow-right ms-1"></i>
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
};

export default CreateWorkerPage;
