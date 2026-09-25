import React, { useEffect, useState } from 'react';
import API from '../services/api';
import Navbar from '../components/Navbar';
import { useAuth } from '../context/AuthContext';

const WorkerDashboardPage = () => {
  const { user } = useAuth();
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);

  // Filters & Search
  const [filterStatus, setFilterStatus] = useState('');
  const [filterPriority, setFilterPriority] = useState('');
  const [searchTable, setSearchTable] = useState('');

  // Complete modal state
  const [activeCompleteTask, setActiveCompleteTask] = useState(null);
  const [proofFile, setProofFile] = useState(null);
  const [submittingProof, setSubmittingProof] = useState(false);

  const getImageUrl = (path) => {
    if (!path) return '';
    if (path.startsWith('http://') || path.startsWith('https://')) return path;
    const cleanPath = path.replace(/^public[\\/]/, '').replace(/^storage[\\/]/, '').replace(/^uploads[\\/]/, '');
    const apiUrl = import.meta.env.VITE_API_URL || '';
    const baseUrl = apiUrl ? apiUrl.replace(/\/api\/?$/, '') : 'http://localhost:5000';
    return `${baseUrl}/uploads/${cleanPath}`;
  };

  const fetchWorkerDashboard = async () => {
    try {
      const res = await API.get('/worker/dashboard');
      setData(res.data);
    } catch (err) {
      console.error('Failed to load worker dashboard:', err);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchWorkerDashboard();
  }, []);

  const handleAcceptTask = async (id) => {
    try {
      await API.post(`/worker/accept/${id}`);
      fetchWorkerDashboard();
    } catch (err) {
      alert(err.response?.data?.message || 'Failed to accept task.');
    }
  };

  const handleStartTask = async (id) => {
    try {
      await API.post(`/worker/start/${id}`);
      fetchWorkerDashboard();
    } catch (err) {
      alert(err.response?.data?.message || 'Failed to start task.');
    }
  };

  const handleCompleteSubmit = async (e) => {
    e.preventDefault();
    if (!activeCompleteTask) return;
    setSubmittingProof(true);

    try {
      const formData = new FormData();
      if (proofFile) {
        formData.append('proof_image', proofFile);
      }

      const taskId = activeCompleteTask.id || activeCompleteTask._id;
      await API.post(`/worker/complete/${taskId}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });

      const modalEl = document.getElementById('completeModal');
      if (modalEl && window.bootstrap) {
        const modal = window.bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
      }

      setProofFile(null);
      setActiveCompleteTask(null);
      fetchWorkerDashboard();
    } catch (err) {
      alert(err.response?.data?.message || 'Failed to mark task complete.');
    } finally {
      setSubmittingProof(false);
    }
  };

  if (loading) {
    return (
      <>
        <Navbar />
        <div className="container text-center py-5">
          <div className="spinner-border text-warning" role="status">
            <span className="visually-hidden">Loading...</span>
          </div>
        </div>
      </>
    );
  }

  const {
    assignedComplaints = [],
    totalCount = 0,
    pendingCount = 0,
    inProgressCount = 0,
    completedCount = 0,
    leaderboard = [],
    notifications = [],
  } = data || {};

  const filteredComplaints = assignedComplaints.filter((c) => {
    const statusVal = filterStatus.toLowerCase();
    const priorityVal = filterPriority.toLowerCase();
    const searchVal = searchTable.toLowerCase();

    const cStatus = (c.status || '').toLowerCase();
    const cPriority = (c.priority || 'Medium').toLowerCase();
    const loc = (c.location || '').toLowerCase();
    const desc = (c.description || '').toLowerCase();
    const textContent = `${loc} ${desc}`;

    const matchStatus = !statusVal || cStatus === statusVal;
    const matchPriority = !priorityVal || cPriority === priorityVal;
    const matchSearch = !searchVal || textContent.includes(searchVal);

    return matchStatus && matchPriority && matchSearch;
  });

  return (
    <>
      <Navbar />
      <div className="container pb-5">
        <div className="d-flex justify-content-between align-items-center mb-4 mt-2">
          <div>
            <h3 className="fw-bold mb-0">Worker Tasks Portal</h3>
            <p className="text-muted mb-0">Manage your assigned duties efficiently.</p>
          </div>
        </div>

        {/* 4 Top Cards */}
        <div className="row mb-5 g-4">
          <div className="col-12 col-md-6 col-lg-3">
            <div className="card metric-card card-dark-blue shadow-sm h-100">
              <div className="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                  <h6 className="card-title text-opacity-75 text-white mb-2 fw-medium">Total Assigned</h6>
                  <h2 className="fw-bold mb-0">{totalCount}</h2>
                </div>
                <div className="icon-box bg-white bg-opacity-25 shadow-sm">
                  <i className="bi bi-list-task text-white"></i>
                </div>
              </div>
            </div>
          </div>
          <div className="col-12 col-md-6 col-lg-3">
            <div className="card metric-card card-yellow shadow-sm h-100">
              <div className="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                  <h6 className="card-title text-opacity-75 text-white mb-2 fw-medium">Pending</h6>
                  <h2 className="fw-bold mb-0">{pendingCount}</h2>
                </div>
                <div className="icon-box bg-white bg-opacity-25 shadow-sm">
                  <i className="bi bi-hourglass-top text-white"></i>
                </div>
              </div>
            </div>
          </div>
          <div className="col-12 col-md-6 col-lg-3">
            <div className="card metric-card card-orange shadow-sm h-100">
              <div className="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                  <h6 className="card-title text-opacity-75 text-white mb-2 fw-medium">In Progress</h6>
                  <h2 className="fw-bold mb-0">{inProgressCount}</h2>
                </div>
                <div className="icon-box bg-white bg-opacity-25 shadow-sm">
                  <i className="bi bi-tools text-white"></i>
                </div>
              </div>
            </div>
          </div>
          <div className="col-12 col-md-6 col-lg-3">
            <div className="card metric-card card-green shadow-sm h-100">
              <div className="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                  <h6 className="card-title text-opacity-75 text-white mb-2 fw-medium">Completed</h6>
                  <h2 className="fw-bold mb-0">{completedCount}</h2>
                </div>
                <div className="icon-box bg-white bg-opacity-25 shadow-sm">
                  <i className="bi bi-check-circle text-white"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div className="row g-5">
          <div className="col-lg-8 mb-4">
            {/* Filters */}
            <div className="card filter-card shadow-sm border-0 mb-4 pb-2">
              <div className="card-body">
                <div className="d-flex align-items-center mb-3">
                  <i className="bi bi-funnel-fill text-primary me-2 fs-5"></i>
                  <h6 className="mb-0 fw-bold text-dark">Filter Tasks</h6>
                </div>
                <div className="row g-3">
                  <div className="col-md-3">
                    <select className="form-select border-0 shadow-sm bg-white" value={filterStatus} onChange={(e) => setFilterStatus(e.target.value)}>
                      <option value="">All Statuses</option>
                      <option value="Pending">Pending</option>
                      <option value="In Progress">In Progress</option>
                      <option value="Completed">Completed</option>
                    </select>
                  </div>
                  <div className="col-md-3">
                    <select className="form-select border-0 shadow-sm bg-white" value={filterPriority} onChange={(e) => setFilterPriority(e.target.value)}>
                      <option value="">All Priorities</option>
                      <option value="High">High</option>
                      <option value="Medium">Medium</option>
                      <option value="Low">Low</option>
                    </select>
                  </div>
                  <div className="col-md-6">
                    <div className="input-group shadow-sm rounded">
                      <span className="input-group-text bg-white border-0"><i className="bi bi-search text-muted"></i></span>
                      <input
                        type="text"
                        className="form-control border-0"
                        placeholder="Search location or description..."
                        value={searchTable}
                        onChange={(e) => setSearchTable(e.target.value)}
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {/* Task List */}
            <div>
              {filteredComplaints.length > 0 ? (
                filteredComplaints.map((complaint) => {
                  const id = complaint.id || complaint._id;
                  const priority = complaint.priority || 'Medium';
                  const priorityClass = 'priority-' + priority.toLowerCase();
                  const assignedTime = complaint.assigned_at
                    ? new Date(complaint.assigned_at).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' })
                    : new Date(complaint.createdAt).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
                  const resolved = complaint.resolved_at ? new Date(complaint.resolved_at).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }) : null;

                  return (
                    <div key={id} className={`card task-card mb-4 shadow-sm bg-white border-0 ${priorityClass}`}>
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
                          <i className="bi bi-clock me-1 text-primary"></i> {assignedTime}
                        </div>
                      </div>

                      {/* Card Body */}
                      <div className="card-body p-0 mt-2">
                        <div className="complaint-card">
                          {/* Image */}
                          <div className="flex-shrink-0">
                            {complaint.image ? (
                              <a href={getImageUrl(complaint.image)} target="_blank" rel="noopener noreferrer">
                                <img src={getImageUrl(complaint.image)} alt="Location" className="rounded-3 shadow-sm" style={{ border: '1px solid #e5e7eb' }} />
                              </a>
                            ) : (
                              <div className="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center text-muted border shadow-sm" style={{ width: '90px', height: '90px' }}>
                                <i className="bi bi-camera text-secondary fs-3 mb-1"></i>
                                <span style={{ fontSize: '0.65rem' }}>No Image</span>
                              </div>
                            )}
                          </div>

                          {/* Content */}
                          <div className="complaint-content">
                            <h5 className="complaint-title search-target mb-1 text-dark">
                              <a href={`https://maps.google.com/?q=${encodeURIComponent(complaint.location)}`} target="_blank" rel="noreferrer" className="text-decoration-none text-dark hover-primary">
                                <i className="bi bi-geo-alt-fill text-danger me-1"></i>{complaint.location}
                              </a>
                            </h5>
                            <p className="complaint-desc text-muted mb-2 search-target">{complaint.description}</p>

                            <div className="card-meta d-flex align-items-center mt-auto text-muted">
                              {resolved && (
                                <div className="mt-1 text-success fw-semibold bg-success bg-opacity-10 d-inline-block px-2 py-1 rounded">
                                  <i className="bi bi-check2-circle me-1"></i> Resolved at {resolved}
                                </div>
                              )}
                            </div>
                          </div>

                          {/* Right: Actions */}
                          <div className="card-actions">
                            {!complaint.assigned_worker_id ? (
                              <>
                                <span className="badge bg-light text-dark shadow-sm border px-3 py-2 mb-2 w-100 text-center"><i className="bi bi-person-slash text-danger me-1"></i> Unassigned</span>
                                <button onClick={() => handleAcceptTask(id)} className="btn btn-primary btn-sm px-4 py-2 fw-bold shadow-sm rounded-pill w-100">
                                  <i className="bi bi-plus-circle me-1"></i> Accept Task
                                </button>
                              </>
                            ) : complaint.status === 'Pending' ? (
                              <>
                                <span className="badge px-3 py-2 text-dark shadow-sm mb-2 w-100 text-center" style={{ backgroundColor: '#fef3c7', border: '1px solid #fcd34d' }}>
                                  <i className="bi bi-hourglass-top text-warning me-1"></i> Pending
                                </span>
                                <button onClick={() => handleStartTask(id)} className="btn btn-warning btn-sm px-4 py-2 fw-bold shadow-sm rounded-pill text-dark w-100">
                                  <i className="bi bi-play-fill me-1"></i> Start Task
                                </button>
                              </>
                            ) : complaint.status === 'In Progress' ? (
                              <>
                                <span className="badge px-3 py-2 text-dark shadow-sm mb-2 w-100 text-center" style={{ backgroundColor: '#dbeafe', border: '1px solid #bfdbfe' }}>
                                  <i className="bi bi-tools text-primary me-1"></i> In Progress
                                </span>
                                <button
                                  className="btn btn-success btn-sm px-4 py-2 fw-bold shadow-sm rounded-pill w-100"
                                  onClick={() => {
                                    setActiveCompleteTask(complaint);
                                    const modalEl = document.getElementById('completeModal');
                                    if (modalEl && window.bootstrap) {
                                      const modal = new window.bootstrap.Modal(modalEl);
                                      modal.show();
                                    }
                                  }}
                                >
                                  <i className="bi bi-check-circle-fill me-1"></i> Complete
                                </button>
                              </>
                            ) : (
                              <>
                                <span className="badge px-3 py-2 text-dark shadow-sm mb-2 w-100 text-center" style={{ backgroundColor: '#d1fae5', border: '1px solid #a7f3d0' }}>
                                  <i className="bi bi-check2-all text-success me-1"></i> Completed
                                </span>
                                {complaint.proof_image && (
                                  <a href={getImageUrl(complaint.proof_image)} target="_blank" rel="noopener noreferrer" className="btn btn-outline-primary btn-sm px-4 py-2 fw-bold rounded-pill shadow-sm bg-white w-100">
                                    <i className="bi bi-image me-1"></i> View Proof
                                  </a>
                                )}
                              </>
                            )}
                          </div>
                        </div>

                        {/* Feedback Section Embedded */}
                        {complaint.status === 'Completed' && complaint.feedback && (
                          <div className={`feedback-box mt-3 rounded bg-light border-start border-4 ${complaint.feedback.rating >= 4 ? 'border-success' : complaint.feedback.rating === 3 ? 'border-warning' : 'border-danger'}`}>
                            <div className="d-flex justify-content-between align-items-center mb-1">
                              <span className="fw-bold text-dark" style={{ fontSize: '0.85rem' }}><i className="bi bi-chat-quote-fill me-1 text-primary"></i> User Feedback</span>
                              <div className={`${complaint.feedback.rating >= 4 ? 'text-success' : complaint.feedback.rating === 3 ? 'text-warning' : 'text-danger'} fw-bold fs-6`}>
                                {complaint.feedback.rating} <i className="bi bi-star-fill"></i>
                              </div>
                            </div>
                            <p className="text-muted small mb-0 fst-italic">"{complaint.feedback.comment || 'No comment provided'}"</p>
                          </div>
                        )}
                      </div>
                    </div>
                  );
                })
              ) : (
                <div className="text-center p-5 bg-white rounded shadow-sm border text-muted">
                  <i className="bi bi-inbox fs-1"></i>
                  <p className="mt-3 mb-0">You have no tasks assigned at the moment.</p>
                </div>
              )}
            </div>
          </div>

          <div className="col-lg-4">
            {/* Leaderboard */}
            <div className="card sidebar-card shadow-sm border-0 mb-4">
              <div className="card-header bg-white border-bottom pt-3 pb-3 d-flex justify-content-between align-items-center">
                <h6 className="fw-bold text-dark mb-0"><i className="bi bi-trophy-fill text-warning me-2 fs-5"></i>Top Performers</h6>
                <span className="badge bg-light text-muted border">This Week</span>
              </div>
              <div className="card-body p-0">
                <div className="worker-performance-card p-3">
                  <ul className="list-group list-group-flush mb-0">
                    {leaderboard.length > 0 ? (
                      leaderboard.map((item, index) => {
                        const isYou = item.email === user?.email;
                        return (
                          <li key={index} className={`list-group-item d-flex justify-content-between align-items-center border-0 py-3 ${isYou ? 'bg-primary bg-opacity-10' : ''}`}>
                            <div className="d-flex align-items-center">
                              {index === 0 ? (
                                <div className="bg-warning text-dark me-3 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style={{ width: '36px', height: '36px' }}><i className="bi bi-star-fill"></i></div>
                              ) : index === 1 ? (
                                <div className="bg-secondary text-white me-3 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style={{ width: '36px', height: '36px' }}><i className="bi bi-award-fill"></i></div>
                              ) : index === 2 ? (
                                <div className="text-white me-3 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style={{ width: '36px', height: '36px', backgroundColor: '#cd7f32' }}><i className="bi bi-award-fill"></i></div>
                              ) : (
                                <div className="bg-light text-muted border me-3 rounded-circle d-flex align-items-center justify-content-center" style={{ width: '36px', height: '36px', fontWeight: 600 }}>{index + 1}</div>
                              )}
                              <div>
                                <span className={`fw-bold d-block ${isYou ? 'text-primary' : 'text-dark'}`} style={{ fontSize: '0.95rem' }}>{item.email.split('@')[0]}</span>
                                {isYou && <span className="badge bg-primary mt-1" style={{ fontSize: '0.6rem', letterSpacing: '0.5px' }}>YOU</span>}
                              </div>
                            </div>
                            <div className="text-end bg-light px-3 py-1 rounded">
                              <h5 className="fw-bold text-success mb-0" style={{ fontSize: '1.1rem' }}>{item.completed}</h5>
                              <span className="small text-muted fw-bold" style={{ fontSize: '0.6rem', textTransform: 'uppercase' }}>Tasks</span>
                            </div>
                          </li>
                        );
                      })
                    ) : (
                      <li className="list-group-item text-center text-muted py-5 border-0">
                        <i className="bi bi-stars fs-1 text-light mb-2 d-block"></i>
                        No active workers yet.
                      </li>
                    )}
                  </ul>
                </div>
              </div>
            </div>

            {/* System Notifications */}
            <div className="card sidebar-card shadow-sm border-0 mb-4">
              <div className="card-header bg-white border-bottom pt-3 pb-3 d-flex justify-content-between align-items-center">
                <h6 className="fw-bold text-dark mb-0"><i className="bi bi-bell-fill text-info me-2 fs-5"></i>Recent Activity</h6>
              </div>
              <div className="card-body p-0">
                <div className="recent-activity-card p-3">
                  <ul className="list-group list-group-flush list-unstyled m-0 position-relative">
                    <div className="position-absolute h-100" style={{ left: '6px', top: 0, width: '2px', backgroundColor: '#e2e8f0', zIndex: 1 }}></div>
                    {notifications.length > 0 ? (
                      notifications.map((note, idx) => (
                        <li key={idx} className="position-relative mb-4 ps-4 border-0">
                          <div className="position-absolute bg-primary rounded-circle border border-white border-2" style={{ width: '14px', height: '14px', left: 0, top: '3px', zIndex: 2, boxShadow: '0 0 0 2px #e2e8f0' }}></div>
                          <div className="small fw-bold text-dark mb-1" style={{ lineHeight: 1.3 }}>{note.message}</div>
                          <div className="text-muted d-flex align-items-center" style={{ fontSize: '0.70rem' }}>
                            <i className="bi bi-clock me-1"></i>
                            {new Date(note.time).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' })}
                          </div>
                        </li>
                      ))
                    ) : (
                      <li className="text-muted small ps-4">No recent activity.</li>
                    )}
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Proof of Completion Modal */}
      <div className="modal fade" id="completeModal" tabIndex="-1" aria-hidden="true">
        <div className="modal-dialog modal-dialog-centered">
          <div className="modal-content shadow border-0">
            <div className="modal-header bg-light">
              <h6 className="modal-title fw-bold"><i className="bi bi-check-circle me-2 text-success"></i> Mark Task Completed</h6>
              <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form onSubmit={handleCompleteSubmit}>
              <div className="modal-body p-4">
                <div className="alert alert-info border-0 shadow-sm small">
                  Please upload a clear photo of the resolved issue as proof of completion. This will be visible to administrators.
                </div>
                <div className="mb-3 mt-4">
                  <label htmlFor="proof_image" className="form-label fw-bold small text-uppercase"><i className="bi bi-camera me-1"></i> Upload Image Evidence</label>
                  <input className="form-control" type="file" id="proof_image" name="proof_image" accept="image/*" required onChange={(e) => setProofFile(e.target.files[0] || null)} />
                </div>
              </div>
              <div className="modal-footer border-0 bg-light">
                <button type="button" className="btn btn-secondary btn-sm fw-bold px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" className="btn btn-success btn-sm fw-bold px-4" disabled={submittingProof}>
                  <i className="bi bi-cloud-upload me-1"></i> {submittingProof ? 'Submitting...' : 'Submit Proof'}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </>
  );
};

export default WorkerDashboardPage;
