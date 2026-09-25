import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import API from '../services/api';
import Navbar from '../components/Navbar';
import { useAuth } from '../context/AuthContext';

const UserDashboardPage = () => {
  const { user } = useAuth();
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);

  // Filters & Search
  const [searchTerm, setSearchTerm] = useState('');
  const [statusFilter, setStatusFilter] = useState('all');
  const [typeFilter, setTypeFilter] = useState('all');

  // Selected complaint for modals
  const [selectedComplaint, setSelectedComplaint] = useState(null);
  const [feedbackRating, setFeedbackRating] = useState(5);
  const [feedbackComment, setFeedbackComment] = useState('');
  const [feedbackMsg, setFeedbackMsg] = useState('');

  const fetchDashboardData = async () => {
    try {
      const res = await API.get('/complaints/user/dashboard');
      setData(res.data);
    } catch (err) {
      console.error('Failed to load dashboard:', err);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchDashboardData();
  }, []);

  const getImageUrl = (path) => {
    if (!path) return '';
    if (path.startsWith('http://') || path.startsWith('https://')) return path;
    const cleanPath = path.replace(/^public[\\/]/, '').replace(/^storage[\\/]/, '').replace(/^uploads[\\/]/, '');
    const apiUrl = import.meta.env.VITE_API_URL || '';
    const baseUrl = apiUrl ? apiUrl.replace(/\/api\/?$/, '') : 'http://localhost:5000';
    return `${baseUrl}/uploads/${cleanPath}`;
  };

  const handleCancelComplaint = async (id) => {
    if (window.confirm('Are you sure you want to cancel this complaint?')) {
      try {
        await API.delete(`/complaints/${id}/cancel`);
        fetchDashboardData();
      } catch (err) {
        alert(err.response?.data?.message || 'Failed to cancel complaint.');
      }
    }
  };

  const handleFeedbackSubmit = async (e) => {
    e.preventDefault();
    if (!selectedComplaint) return;
    try {
      await API.post(`/complaints/${selectedComplaint.id || selectedComplaint._id}/feedback`, {
        rating: feedbackRating,
        comment: feedbackComment,
      });
      setFeedbackMsg('Feedback submitted! You earned +5 points.');
      fetchDashboardData();
      const modalEl = document.getElementById(`feedback-${selectedComplaint.id || selectedComplaint._id}`);
      if (modalEl && window.bootstrap) {
        const modal = window.bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
      }
    } catch (err) {
      alert(err.response?.data?.message || 'Failed to submit feedback.');
    }
  };

  if (loading) {
    return (
      <>
        <Navbar />
        <div className="container text-center py-5">
          <div className="spinner-border text-success" role="status">
            <span className="visually-hidden">Loading...</span>
          </div>
        </div>
      </>
    );
  }

  const { myComplaints = [], totalCount = 0, pendingCount = 0, inProgressCount = 0, completedCount = 0, engagementPoints = 0, notifications = [] } = data || {};

  const filteredComplaints = myComplaints.filter((complaint) => {
    const title = (complaint.location || '').toLowerCase();
    const desc = (complaint.description || '').toLowerCase();
    const text = title + ' ' + desc;

    const matchesSearch = text.includes(searchTerm.toLowerCase());
    const matchesStatus = statusFilter === 'all' || complaint.status === statusFilter;
    const matchesType = typeFilter === 'all' || complaint.type === typeFilter;

    return matchesSearch && matchesStatus && matchesType;
  });

  const navbarNotificationsSlot = (
    <div className="dropdown me-3">
      <button
        className="btn btn-link nav-link position-relative text-c-lightest p-0"
        id="userNotificationDropdown"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        style={{ fontSize: '1.3rem' }}
      >
        <i className="bi bi-bell-fill"></i>
        {notifications.length > 0 && (
          <span
            className="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"
            style={{ width: '10px', height: '10px', marginTop: '5px' }}
          >
            <span className="visually-hidden">New alerts</span>
          </span>
        )}
      </button>
      <div
        className="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2"
        aria-labelledby="userNotificationDropdown"
        style={{ width: '350px', maxHeight: '400px', overflowY: 'auto', borderRadius: '12px', zIndex: 1050 }}
      >
        <div className="dropdown-header bg-light border-bottom fw-bold py-2" style={{ color: 'var(--c-darkest)' }}>
          <i className="bi bi-bell text-primary me-2"></i>My Timeline Activity
        </div>
        <div className="p-0">
          <ul className="list-group list-group-flush mb-0">
            {notifications.length > 0 ? (
              notifications.map((note, idx) => (
                <li key={idx} className="list-group-item border-0 py-3 border-bottom dropdown-name-text" style={{ background: 'transparent' }}>
                  <div className="d-flex align-items-start px-2">
                    <div
                      className="bg-primary bg-opacity-10 text-primary rounded-circle me-3 mt-1 d-flex align-items-center justify-content-center flex-shrink-0"
                      style={{ fontSize: '1rem', width: '36px', height: '36px' }}
                    >
                      <i className="bi bi-info-circle"></i>
                    </div>
                    <div>
                      <p className="mb-1 text-wrap fw-semibold dropdown-name-text" style={{ fontSize: '0.85rem', whiteSpace: 'normal' }}>
                        {note.message}
                      </p>
                      <span className="small text-muted" style={{ fontSize: '0.7rem' }}>
                        <i className="bi bi-clock me-1"></i>
                        {new Date(note.time).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' })}
                      </span>
                    </div>
                  </div>
                </li>
              ))
            ) : (
              <li className="list-group-item py-4 text-center border-0 text-muted small dropdown-name-text">
                No recent activity.
              </li>
            )}
          </ul>
        </div>
      </div>
    </div>
  );

  return (
    <>
      <Navbar navbarIcons={navbarNotificationsSlot} />
      <div className="container pb-5">
        <div className="d-flex justify-content-between align-items-center mb-4 mt-2">
          <div>
            <h3 className="fw-bold mb-1" style={{ color: 'var(--c-darkest)' }}>My Dashboard</h3>
            <p className="text-muted small mb-0">Welcome back, {user?.name}</p>
          </div>
          <div className="text-end">
            <div className="px-3 py-2 bg-warning rounded shadow-sm text-dark d-inline-block me-2 mb-2 mb-md-0">
              <span className="fw-bold"><i className="bi bi-star-fill me-1"></i> {engagementPoints}</span> <span className="small font-monospace">PTS</span>
            </div>
            <Link to="/awareness" className="btn btn-outline-success fw-bold shadow-sm me-2 mb-2 mb-md-0" style={{ borderWidth: '2px' }}>
              <i className="bi bi-lightbulb-fill me-1"></i> Waste Awareness
            </Link>
            <Link to="/complaints/create" className="btn btn-theme fw-bold shadow-sm mb-2 mb-md-0">
              <i className="bi bi-plus-circle me-1"></i> New Complaint
            </Link>
          </div>
        </div>

        {/* Top Stat Cards */}
        <div className="row g-3 mb-4">
          <div className="col-6 col-md-3">
            <div className="card metric-card card-dark-blue shadow-sm h-100">
              <div className="card-body p-3 d-flex align-items-center">
                <div className="bg-white bg-opacity-25 p-3 rounded-circle me-3 d-flex align-items-center justify-content-center" style={{ width: '56px', height: '56px' }}>
                  <i className="bi bi-journal-text text-white fs-3"></i>
                </div>
                <div>
                  <h5 className="fw-bold text-white mb-0">{totalCount}</h5>
                  <span className="small text-white text-opacity-75 text-uppercase fw-bold" style={{ fontSize: '0.7rem' }}>Total Active</span>
                </div>
              </div>
            </div>
          </div>
          <div className="col-6 col-md-3">
            <div className="card metric-card card-yellow shadow-sm h-100">
              <div className="card-body p-3 d-flex align-items-center">
                <div className="bg-white bg-opacity-25 p-3 rounded-circle me-3 d-flex align-items-center justify-content-center" style={{ width: '56px', height: '56px' }}>
                  <i className="bi bi-hourglass-split text-white fs-3"></i>
                </div>
                <div>
                  <h5 className="fw-bold text-white mb-0">{pendingCount}</h5>
                  <span className="small text-white text-opacity-75 text-uppercase fw-bold" style={{ fontSize: '0.7rem' }}>Pending</span>
                </div>
              </div>
            </div>
          </div>
          <div className="col-6 col-md-3">
            <div className="card metric-card card-orange shadow-sm h-100">
              <div className="card-body p-3 d-flex align-items-center">
                <div className="bg-white bg-opacity-25 p-3 rounded-circle me-3 d-flex align-items-center justify-content-center" style={{ width: '56px', height: '56px' }}>
                  <i className="bi bi-tools text-white fs-3"></i>
                </div>
                <div>
                  <h5 className="fw-bold text-white mb-0">{inProgressCount}</h5>
                  <span className="small text-white text-opacity-75 text-uppercase fw-bold" style={{ fontSize: '0.7rem' }}>In Progress</span>
                </div>
              </div>
            </div>
          </div>
          <div className="col-6 col-md-3">
            <div className="card metric-card card-green shadow-sm h-100">
              <div className="card-body p-3 d-flex align-items-center">
                <div className="bg-white bg-opacity-25 p-3 rounded-circle me-3 d-flex align-items-center justify-content-center" style={{ width: '56px', height: '56px' }}>
                  <i className="bi bi-check2-circle text-white fs-3"></i>
                </div>
                <div>
                  <h5 className="fw-bold text-white mb-0">{completedCount}</h5>
                  <span className="small text-white text-opacity-75 text-uppercase fw-bold" style={{ fontSize: '0.7rem' }}>Completed</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div className="row g-4 mb-4">
          <div className="col-lg-12">
            {/* Filters */}
            <div className="card shadow-sm border-0 mb-3" style={{ backgroundColor: 'var(--c-lightest)' }}>
              <div className="card-body p-2 d-flex flex-wrap gap-2">
                <input
                  type="text"
                  className="form-control form-control-sm border-0 shadow-sm flex-grow-1"
                  placeholder="Search location or description..."
                  value={searchTerm}
                  onChange={(e) => setSearchTerm(e.target.value)}
                  style={{ minWidth: '200px' }}
                />
                <select className="form-select form-select-sm border-0 shadow-sm" style={{ width: 'auto' }} value={statusFilter} onChange={(e) => setStatusFilter(e.target.value)}>
                  <option value="all">All Statuses</option>
                  <option value="Pending">Pending</option>
                  <option value="In Progress">In Progress</option>
                  <option value="Completed">Completed</option>
                </select>
                <select className="form-select form-select-sm border-0 shadow-sm" style={{ width: 'auto' }} value={typeFilter} onChange={(e) => setTypeFilter(e.target.value)}>
                  <option value="all">All Types</option>
                  <option value="wet">Wet Waste</option>
                  <option value="dry">Dry Waste</option>
                  <option value="hazardous">Hazardous</option>
                  <option value="e-waste">E-Waste</option>
                  <option value="medical">Medical</option>
                </select>
              </div>
            </div>

            {/* Complaint Cards */}
            <div>
              {filteredComplaints.length > 0 ? (
                filteredComplaints.map((complaint) => {
                  const id = complaint.id || complaint._id;
                  const priority = complaint.priority || 'Medium';
                  const priorityClass = 'priority-' + priority.toLowerCase();
                  const created = complaint.createdAt ? new Date(complaint.createdAt).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '';
                  const resolved = complaint.resolved_at ? new Date(complaint.resolved_at).toLocaleString('en-IN', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }) : null;

                  return (
                    <React.Fragment key={id}>
                      <div className={`card task-card mb-4 shadow-sm bg-white border-0 ${priorityClass}`}>
                        {/* Card Header */}
                        <div className="card-header bg-transparent border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                          <div className="d-flex gap-2 align-items-center">
                            {priority === 'High' ? (
                              <span className="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1"><i className="bi bi-exclamation-triangle-fill me-1"></i> High Priority</span>
                            ) : priority === 'Medium' ? (
                              <span className="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-50 px-2 py-1"><i className="bi bi-circle-fill text-warning me-1" style={{ fontSize: '0.5rem' }}></i> Medium</span>
                            ) : (
                              <span className="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i className="bi bi-arrow-down-circle me-1"></i> Low</span>
                            )}

                            {complaint.type === 'wet' ? (
                              <span className="badge rounded-pill" style={{ backgroundColor: 'var(--c-medium)', color: 'white', padding: '0.35rem 0.65rem' }}>Wet Waste</span>
                            ) : complaint.type === 'dry' ? (
                              <span className="badge bg-light text-dark border rounded-pill px-2 py-1">Dry Waste</span>
                            ) : complaint.type === 'hazardous' ? (
                              <span className="badge bg-danger shadow-sm rounded-pill px-2 py-1">Hazardous</span>
                            ) : complaint.type === 'e-waste' ? (
                              <span className="badge bg-secondary shadow-sm rounded-pill px-2 py-1">E-Waste</span>
                            ) : (
                              <span className="badge bg-dark shadow-sm text-uppercase rounded-pill px-2 py-1">{complaint.type}</span>
                            )}
                          </div>
                          <div className="text-muted small d-none d-md-block">
                            <i className="bi bi-clock me-1 text-primary"></i> {created}
                          </div>
                        </div>

                        {/* Card Body */}
                        <div className="card-body p-0 mt-2">
                          <div className="complaint-card">
                            {/* Image */}
                            <div className="flex-shrink-0">
                              {complaint.image ? (
                                <div className="position-relative d-inline-block cursor-pointer" data-bs-toggle="modal" data-bs-target={`#modal-${id}`}>
                                  <img src={getImageUrl(complaint.image)} alt="Location" className="rounded-3 shadow-sm" style={{ border: '1px solid #e5e7eb' }} />
                                  <div className="position-absolute bottom-0 end-0 bg-dark text-white rounded-circle d-flex align-items-center justify-content-center border border-white" style={{ width: '20px', height: '20px', fontSize: '0.6rem', transform: 'translate(25%, 25%)' }}>
                                    <i className="bi bi-arrows-angle-expand"></i>
                                  </div>
                                </div>
                              ) : (
                                <div className="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center text-muted border shadow-sm cursor-pointer" style={{ width: '90px', height: '90px' }} data-bs-toggle="modal" data-bs-target={`#modal-${id}`}>
                                  <i className="bi bi-camera text-secondary fs-3 mb-1"></i>
                                  <span style={{ fontSize: '0.65rem' }}>Details</span>
                                </div>
                              )}
                            </div>

                            {/* Content */}
                            <div className="complaint-content">
                              <h5 className="complaint-title search-target mb-1">
                                <a href="#" onClick={(e) => e.preventDefault()} data-bs-toggle="modal" data-bs-target={`#modal-${id}`} className="text-decoration-none text-dark hover-primary">
                                  {complaint.location}
                                </a>
                              </h5>
                              <p className="complaint-desc text-muted mb-2 search-target">{complaint.description}</p>

                              <div className="card-meta d-flex align-items-center mt-auto text-muted">
                                {complaint.status === 'Pending' ? (
                                  <span className="badge text-dark" style={{ backgroundColor: '#fef3c7', border: '1px solid #fcd34d' }}><i className="bi bi-hourglass-top text-warning me-1"></i> Pending</span>
                                ) : complaint.status === 'In Progress' ? (
                                  <span className="badge text-dark" style={{ backgroundColor: '#dbeafe', border: '1px solid #bfdbfe' }}><i className="bi bi-tools text-primary me-1"></i> In Progress</span>
                                ) : (
                                  <>
                                    <span className="badge text-dark" style={{ backgroundColor: '#d1fae5', border: '1px solid #a7f3d0' }}><i className="bi bi-check2-all text-success me-1"></i> Completed</span>
                                    {resolved && <span>{resolved}</span>}
                                  </>
                                )}
                              </div>
                            </div>

                            {/* Actions */}
                            <div className="user-action-wrapper">
                              {complaint.status === 'Pending' ? (
                                <div className="d-flex gap-2 w-100 justify-content-lg-end">
                                  <Link to={`/complaints/edit/${id}`} className="btn btn-outline-primary shadow-sm btn-sm px-3 fw-bold rounded-pill" title="Edit">
                                    <i className="bi bi-pencil me-1"></i> Edit
                                  </Link>
                                  <button onClick={() => handleCancelComplaint(id)} className="btn btn-outline-danger shadow-sm btn-sm px-3 fw-bold rounded-pill" title="Cancel">
                                    <i className="bi bi-trash"></i>
                                  </button>
                                </div>
                              ) : complaint.status === 'Completed' ? (
                                <>
                                  {complaint.proof_image && (
                                    <button className="user-action-btn shadow-sm" data-bs-toggle="modal" data-bs-target={`#proofModal-${id}`}>
                                      <i className="bi bi-image"></i> View Proof
                                    </button>
                                  )}
                                  {!complaint.feedback && (
                                    <button className="btn btn-warning btn-sm fw-bold text-dark px-4 py-2 shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target={`#feedback-${id}`} onClick={() => setSelectedComplaint(complaint)}>
                                      <i className="bi bi-star-fill me-1"></i> Rate Worker
                                    </button>
                                  )}
                                </>
                              ) : null}
                              <button className="user-action-btn shadow-sm" data-bs-toggle="modal" data-bs-target={`#modal-${id}`}>
                                <i className="bi bi-clock"></i> View Timeline
                              </button>
                            </div>
                          </div>

                          {/* Feedback Section Embedded */}
                          {complaint.status === 'Completed' && complaint.feedback && (
                            <div className={`feedback-box mt-3 rounded bg-light border-start border-4 ${complaint.feedback.rating >= 4 ? 'border-success' : complaint.feedback.rating === 3 ? 'border-warning' : 'border-danger'}`}>
                              <div className="d-flex justify-content-between align-items-center mb-1">
                                <span className="fw-bold text-dark" style={{ fontSize: '0.85rem' }}><i className="bi bi-chat-quote-fill me-1 text-primary"></i> Your Feedback</span>
                                <div className={`${complaint.feedback.rating >= 4 ? 'text-success' : complaint.feedback.rating === 3 ? 'text-warning' : 'text-danger'} fw-bold fs-6`}>
                                  {complaint.feedback.rating} <i className="bi bi-star-fill"></i>
                                </div>
                              </div>
                              <p className="text-muted small mb-0 fst-italic">"{complaint.feedback.comment || 'No comment provided'}"</p>
                            </div>
                          )}
                        </div>
                      </div>

                      {/* Complaint Details Modal */}
                      <div className="modal fade" id={`modal-${id}`} tabIndex="-1" aria-hidden="true">
                        <div className="modal-dialog modal-lg">
                          <div className="modal-content border-0 shadow">
                            <div className="modal-header bg-light border-0">
                              <h5 className="modal-title fw-bold" style={{ color: 'var(--c-darkest)' }}><i className="bi bi-receipt me-2"></i>Complaint Details</h5>
                              <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div className="modal-body p-4">
                              {/* Timeline Stepper */}
                              <div className="timeline-steps mt-2 mb-5">
                                <div className="timeline-step active">
                                  <div className="timeline-icon"><i className="bi bi-file-earmark-text"></i></div>
                                  <div className="timeline-label">Submitted</div>
                                  <div className="timeline-time">{complaint.createdAt ? new Date(complaint.createdAt).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' }) : '--'}</div>
                                </div>
                                <div className={`timeline-step ${complaint.assigned_at ? 'active' : ''}`}>
                                  <div className="timeline-icon"><i className="bi bi-person-badge"></i></div>
                                  <div className="timeline-label">Assigned</div>
                                  <div className="timeline-time">{complaint.assigned_at ? new Date(complaint.assigned_at).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' }) : '--'}</div>
                                </div>
                                <div className={`timeline-step ${complaint.started_at ? 'active' : ''}`}>
                                  <div className="timeline-icon"><i className="bi bi-tools"></i></div>
                                  <div className="timeline-label">In Progress</div>
                                  <div className="timeline-time">{complaint.started_at ? new Date(complaint.started_at).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' }) : '--'}</div>
                                </div>
                                <div className={`timeline-step ${complaint.resolved_at ? 'active' : ''}`}>
                                  <div className="timeline-icon"><i className="bi bi-check-lg"></i></div>
                                  <div className="timeline-label">Resolved</div>
                                  <div className="timeline-time">{complaint.resolved_at ? new Date(complaint.resolved_at).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' }) : '--'}</div>
                                </div>
                              </div>

                              <div className="row">
                                <div className="col-md-7">
                                  <h6 className="fw-bold mb-3 text-muted border-bottom pb-2">Description</h6>
                                  <p className="mb-4" style={{ color: 'var(--c-darkest)' }}>{complaint.description}</p>

                                  <h6 className="fw-bold mb-3 text-muted border-bottom pb-2">Information</h6>
                                  <ul className="list-unstyled mb-0 text-dark">
                                    <li className="mb-2"><i className="bi bi-geo-alt text-danger me-2"></i><strong>Location:</strong> {complaint.location}</li>
                                    <li className="mb-2"><i className="bi bi-exclamation-triangle text-warning me-2"></i><strong>Priority:</strong> {complaint.priority}</li>
                                    <li className="mb-2"><i className="bi bi-person text-primary me-2"></i><strong>Worker Assigned:</strong> {complaint.assignedWorker ? complaint.assignedWorker.email : (complaint.worker || 'Pending Assignment')}</li>
                                    {complaint.started_at && complaint.resolved_at && (
                                      <li className="mb-2">
                                        <i className="bi bi-stopwatch text-info me-2"></i>
                                        <strong>Resolution Time:</strong> {Math.round((new Date(complaint.resolved_at) - new Date(complaint.started_at)) / (1000 * 60))} mins
                                      </li>
                                    )}
                                  </ul>
                                </div>
                                <div className="col-md-5">
                                  <h6 className="fw-bold mb-3 text-muted border-bottom pb-2">Provided Image</h6>
                                  {complaint.image ? (
                                    <a href={getImageUrl(complaint.image)} target="_blank" rel="noopener noreferrer">
                                      <img src={getImageUrl(complaint.image)} alt="Complaint Image" className="img-fluid rounded shadow-sm border w-100" />
                                    </a>
                                  ) : (
                                    <div className="bg-light rounded d-flex flex-column align-items-center justify-content-center text-muted border py-5">
                                      <i className="bi bi-card-image" style={{ fontSize: '3rem' }}></i>
                                      <span className="mt-2">No Image Provided</span>
                                    </div>
                                  )}
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      {/* Feedback Modal */}
                      {complaint.status === 'Completed' && !complaint.feedback && (
                        <div className="modal fade" id={`feedback-${id}`} tabIndex="-1" aria-hidden="true">
                          <div className="modal-dialog">
                            <div className="modal-content border-0 shadow">
                              <div className="modal-header bg-warning border-0">
                                <h5 className="modal-title fw-bold text-dark"><i className="bi bi-star-fill me-2"></i>Rate Service</h5>
                                <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <form onSubmit={handleFeedbackSubmit}>
                                <div className="modal-body p-4 text-center">
                                  <p className="text-muted mb-3">How satisfied are you with the resolution at <strong>{complaint.location}</strong>?</p>

                                  <div className="star-rating mb-3 fs-2 d-inline-flex">
                                    {[5, 4, 3, 2, 1].map((star) => (
                                      <React.Fragment key={star}>
                                        <input
                                          type="radio"
                                          id={`star${star}-${id}`}
                                          name="rating"
                                          value={star}
                                          checked={feedbackRating === star}
                                          onChange={() => setFeedbackRating(star)}
                                        />
                                        <label htmlFor={`star${star}-${id}`} title={`${star} stars`}>
                                          <i className="bi bi-star-fill"></i>
                                        </label>
                                      </React.Fragment>
                                    ))}
                                  </div>

                                  <div className="form-floating mb-3">
                                    <textarea
                                      className="form-control bg-light border-0"
                                      value={feedbackComment}
                                      onChange={(e) => setFeedbackComment(e.target.value)}
                                      id={`comment-${id}`}
                                      style={{ height: '100px' }}
                                      placeholder="Leave a comment"
                                    ></textarea>
                                    <label htmlFor={`comment-${id}`} className="text-muted">Optional comments...</label>
                                  </div>
                                  <div className="alert alert-success py-2 small mb-0"><i className="bi bi-gift-fill me-1"></i>Earn +5 points for feedback!</div>
                                </div>
                                <div className="modal-footer border-0">
                                  <button type="button" className="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                  <button type="submit" className="btn btn-warning fw-bold text-dark">Submit Feedback</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>
                      )}

                      {/* Proof Modal */}
                      {complaint.status === 'Completed' && complaint.proof_image && (
                        <div className="modal fade" id={`proofModal-${id}`} tabIndex="-1" aria-hidden="true">
                          <div className="modal-dialog modal-dialog-centered">
                            <div className="modal-content border-0 shadow">
                              <div className="modal-header bg-light border-0">
                                <h5 className="modal-title fw-bold text-success"><i className="bi bi-check-circle-fill me-2"></i>Task Completed - Proof</h5>
                                <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div className="modal-body p-4 text-center">
                                <a href={getImageUrl(complaint.proof_image)} target="_blank" rel="noopener noreferrer">
                                  <img src={getImageUrl(complaint.proof_image)} alt="Proof Image" className="img-fluid rounded shadow-sm border" style={{ maxHeight: '400px' }} />
                                </a>
                                <p className="text-muted small mt-3 mb-0">Click the image to view the full resolution in a new tab.</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      )}
                    </React.Fragment>
                  );
                })
              ) : (
                <div className="text-center py-5">
                  <div className="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style={{ width: '80px', height: '80px' }}>
                    <i className="bi bi-journal-x text-muted fs-1"></i>
                  </div>
                  <h5 className="fw-bold text-muted">No complaints found</h5>
                  <p className="text-muted small">You haven't submitted any complaints yet.</p>
                  <Link to="/complaints/create" className="btn btn-theme px-4 mt-2">Create One Now</Link>
                </div>
              )}
            </div>
          </div>
        </div>
      </div>
    </>
  );
};

export default UserDashboardPage;
