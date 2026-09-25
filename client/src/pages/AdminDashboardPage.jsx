import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import API from '../services/api';
import Navbar from '../components/Navbar';

const AdminDashboardPage = () => {
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);

  // Filters & Search
  const [filterStatus, setFilterStatus] = useState('');
  const [filterType, setFilterType] = useState('');
  const [searchTable, setSearchTable] = useState('');

  // Worker Assign form state
  const [assignWorkerEmails, setAssignWorkerEmails] = useState({});

  // Modal State
  const [modalComplaint, setModalComplaint] = useState(null);
  const [proofModalImg, setProofModalImg] = useState('');

  const getImageUrl = (path) => {
    if (!path) return '';
    if (path.startsWith('http://') || path.startsWith('https://')) return path;
    const cleanPath = path.replace(/^public[\\/]/, '').replace(/^storage[\\/]/, '').replace(/^uploads[\\/]/, '');
    const apiUrl = import.meta.env.VITE_API_URL || '';
    const baseUrl = apiUrl ? apiUrl.replace(/\/api\/?$/, '') : 'http://localhost:5000';
    return `${baseUrl}/uploads/${cleanPath}`;
  };

  const fetchAdminDashboard = async () => {
    try {
      const res = await API.get('/admin/dashboard');
      setData(res.data);
      const emailsMap = {};
      (res.data.complaints || []).forEach((c) => {
        const id = c.id || c._id;
        const wEmail = c.assignedWorker ? c.assignedWorker.email : (c.worker || '');
        emailsMap[id] = wEmail;
      });
      setAssignWorkerEmails(emailsMap);
    } catch (err) {
      console.error('Failed to load admin dashboard:', err);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchAdminDashboard();
  }, []);

  const handleAssignWorker = async (e, complaintId) => {
    e.preventDefault();
    const email = assignWorkerEmails[complaintId];
    if (!email) {
      alert('Please enter a worker email.');
      return;
    }
    try {
      await API.post(`/admin/assign/${complaintId}`, { worker_email: email });
      alert('Worker assigned successfully!');
      fetchAdminDashboard();
    } catch (err) {
      alert(err.response?.data?.message || 'Failed to assign worker.');
    }
  };

  const handleDeleteComplaint = async (complaintId) => {
    if (window.confirm('Ensure you want to permanently delete this system record?')) {
      try {
        await API.delete(`/admin/complaints/${complaintId}`);
        fetchAdminDashboard();
      } catch (err) {
        alert(err.response?.data?.message || 'Failed to delete complaint.');
      }
    }
  };

  if (loading) {
    return (
      <>
        <Navbar />
        <div className="container text-center py-5">
          <div className="spinner-border text-dark" role="status">
            <span className="visually-hidden">Loading...</span>
          </div>
        </div>
      </>
    );
  }

  const {
    complaints = [],
    pendingCount = 0,
    inProgressCount = 0,
    completedCount = 0,
    totalCount = 0,
    topWorker = null,
    workerPerformance = {},
    totalFeedbackCount = 0,
    averageRating = 0,
    notifications = [],
  } = data || {};

  const filteredComplaints = complaints.filter((c) => {
    const statusVal = filterStatus.toLowerCase();
    const typeVal = filterType.toLowerCase();
    const searchVal = searchTable.toLowerCase();

    const cStatus = (c.status || '').toLowerCase();
    const cType = (c.type || '').toLowerCase();
    const loc = (c.location || '').toLowerCase();
    const desc = (c.description || '').toLowerCase();
    const userName = (c.user?.name || '').toLowerCase();
    const userEmail = (c.user?.email || '').toLowerCase();
    const textContent = `${loc} ${desc} ${userName} ${userEmail}`;

    const matchStatus = !statusVal || cStatus === statusVal;
    const matchType = !typeVal || cType === typeVal;
    const matchSearch = !searchVal || textContent.includes(searchVal);

    return matchStatus && matchType && matchSearch;
  });

  const navbarNotificationsSlot = (
    <div className="dropdown me-3">
      <button
        className="btn btn-link nav-link position-relative text-c-lightest p-0"
        id="notificationDropdown"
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
        aria-labelledby="notificationDropdown"
        style={{ width: '350px', maxHeight: '400px', overflowY: 'auto', borderRadius: '12px', zIndex: 1050 }}
      >
        <div className="dropdown-header bg-light border-bottom fw-bold py-2" style={{ color: 'var(--c-darkest)' }}>
          <i className="bi bi-bell text-primary me-2"></i>Recent Activity
        </div>
        <div className="p-3">
          <ul className="list-group list-group-flush list-unstyled m-0 ps-2" style={{ borderLeft: '2px solid #e2e8f0' }}>
            {notifications.length > 0 ? (
              notifications.map((note, idx) => (
                <li key={idx} className="position-relative mb-3 ps-3">
                  <span className="position-absolute bg-primary rounded-circle" style={{ width: '10px', height: '10px', left: '-6px', top: '4px' }}></span>
                  <div className="small fw-semibold text-wrap dropdown-name-text" style={{ whiteSpace: 'normal' }}>
                    {note.message}
                  </div>
                  <div className="text-muted" style={{ fontSize: '0.75rem' }}>
                    {new Date(note.time).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' })}
                  </div>
                </li>
              ))
            ) : (
              <li className="text-muted small">No recent activity.</li>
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
            <h3 className="fw-bold mb-0">Analytics Overview</h3>
            <p className="text-muted mb-0">Professional Dashboard Overview</p>
          </div>
          <div className="d-flex align-items-center gap-2">
            <button type="button" className="btn btn-light shadow-sm text-dark fw-bold border" data-bs-toggle="modal" data-bs-target="#workerPerformanceModal">
              <i className="bi bi-trophy text-warning me-1"></i> Worker Performance
            </button>
            <Link to="/admin/workers/create" className="btn text-white fw-bold shadow-sm" style={{ backgroundColor: 'var(--c-dark)' }}>
              <i className="bi bi-person-plus-fill me-1"></i> Add Worker
            </Link>
          </div>
        </div>

        {/* 4 Top Cards */}
        <div className="row mb-4 g-3">
          <div className="col-md-3">
            <div className="card metric-card card-dark-blue shadow-sm">
              <div className="card-body d-flex justify-content-between align-items-center">
                <div>
                  <h6 className="card-title text-opacity-75 text-white mb-1">Total Complaints</h6>
                  <h2 className="fw-bold mb-0">{totalCount}</h2>
                </div>
                <div className="icon-box bg-white bg-opacity-25"><i className="bi bi-collection"></i></div>
              </div>
            </div>
          </div>
          <div className="col-md-3">
            <div className="card metric-card card-yellow shadow-sm">
              <div className="card-body d-flex justify-content-between align-items-center">
                <div>
                  <h6 className="card-title text-opacity-75 text-white mb-1">Pending</h6>
                  <h2 className="fw-bold mb-0">{pendingCount}</h2>
                </div>
                <div className="icon-box bg-white bg-opacity-25"><i className="bi bi-hourglass-split"></i></div>
              </div>
            </div>
          </div>
          <div className="col-md-3">
            <div className="card metric-card card-orange shadow-sm">
              <div className="card-body d-flex justify-content-between align-items-center">
                <div>
                  <h6 className="card-title text-opacity-75 text-white mb-1">In Progress</h6>
                  <h2 className="fw-bold mb-0">{inProgressCount}</h2>
                </div>
                <div className="icon-box bg-white bg-opacity-25"><i className="bi bi-tools"></i></div>
              </div>
            </div>
          </div>
          <div className="col-md-3">
            <div className="card metric-card card-green shadow-sm">
              <div className="card-body d-flex justify-content-between align-items-center">
                <div>
                  <h6 className="card-title text-opacity-75 text-white mb-1">Completed</h6>
                  <h2 className="fw-bold mb-0">{completedCount}</h2>
                </div>
                <div className="icon-box bg-white bg-opacity-25"><i className="bi bi-check-circle"></i></div>
              </div>
            </div>
          </div>
        </div>

        {/* Enhanced System Records List */}
        <div className="card shadow-sm border-0 mb-4">
          <div className="card-header bg-white border-0 py-3 d-flex flex-column flex-md-row justify-content-between align-items-center border-bottom">
            <h5 className="mb-3 mb-md-0 fw-bold">System Record Details</h5>

            {/* Live Filters */}
            <div className="d-flex gap-2">
              <select className="form-select form-select-sm" style={{ width: '140px' }} value={filterStatus} onChange={(e) => setFilterStatus(e.target.value)}>
                <option value="">All Statuses</option>
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Completed">Completed</option>
              </select>
              <select className="form-select form-select-sm" style={{ width: '130px' }} value={filterType} onChange={(e) => setFilterType(e.target.value)}>
                <option value="">All Types</option>
                <option value="dry">Dry</option>
                <option value="wet">Wet</option>
                <option value="hazardous">Hazardous</option>
                <option value="e-waste">E-Waste</option>
                <option value="medical">Medical</option>
              </select>
              <input
                type="text"
                className="form-control form-control-sm"
                placeholder="Search Location / Desc..."
                style={{ width: '200px' }}
                value={searchTable}
                onChange={(e) => setSearchTable(e.target.value)}
              />
            </div>
          </div>

          <div className="card-body p-0">
            <div className="px-2">
              {filteredComplaints.length > 0 ? (
                filteredComplaints.map((complaint) => {
                  const id = complaint.id || complaint._id;
                  const priority = complaint.priority || 'Medium';
                  const priorityClass = 'priority-' + priority.toLowerCase();
                  const created = complaint.createdAt ? new Date(complaint.createdAt).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }) : '';
                  const workerEmail = complaint.assignedWorker ? complaint.assignedWorker.email : (complaint.worker || null);

                  return (
                    <div key={id} className={`card task-card mb-4 shadow-sm bg-white border-0 ${priorityClass}`}>
                      {/* Card Header */}
                      <div className="card-header bg-transparent border-bottom-0 pt-3 pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div className="d-flex flex-wrap gap-2 align-items-center">
                          {priority === 'High' ? (
                            <span className="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1"><i className="bi bi-exclamation-triangle-fill me-1"></i> High Priority</span>
                          ) : priority === 'Medium' ? (
                            <span className="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-50 px-2 py-1"><i className="bi bi-circle-fill text-warning me-1" style={{ fontSize: '0.5rem' }}></i> Medium</span>
                          ) : (
                            <span className="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i className="bi bi-arrow-down-circle me-1"></i> Low</span>
                          )}

                          {complaint.status === 'Pending' ? (
                            <span className="badge" style={{ backgroundColor: '#fef3c7', color: '#b45309', border: '1px solid #f59e0b' }}><i className="bi bi-hourglass-top me-1"></i>Pending</span>
                          ) : complaint.status === 'In Progress' ? (
                            <span className="badge" style={{ backgroundColor: '#dbeafe', color: '#1d4ed8', border: '1px solid #3b82f6' }}><i className="bi bi-tools me-1"></i>In Progress</span>
                          ) : (
                            <span className="badge" style={{ backgroundColor: '#d1fae5', color: '#047857', border: '1px solid #10b981' }}><i className="bi bi-check2-all me-1"></i>Completed</span>
                          )}
                        </div>
                        <div className="text-muted small">
                          User: <span className="text-dark fw-bold me-2">{complaint.user?.name} ({complaint.user?.email})</span>
                          <i className="bi bi-clock me-1 text-primary"></i> {created}
                        </div>
                      </div>

                      {/* Card Body */}
                      <div className="card-body p-4 p-md-5">
                        <div className="d-flex flex-column flex-lg-row gap-5 align-items-lg-center justify-content-between">
                          {/* Left: Content Container */}
                          <div className="d-flex flex-column flex-sm-row gap-4 flex-grow-1 w-100">
                            {/* Info Image */}
                            <div className="flex-shrink-0">
                              <div className="text-center mb-2">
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
                              <a
                                href="#"
                                onClick={(e) => {
                                  e.preventDefault();
                                  setModalComplaint(complaint);
                                }}
                                data-bs-toggle="modal"
                                data-bs-target="#descModal"
                                className="text-decoration-none"
                              >
                                {complaint.image ? (
                                  <div className="position-relative d-inline-block">
                                    <img src={getImageUrl(complaint.image)} alt="Location" className="rounded-3 shadow-sm border" style={{ width: '120px', height: '120px', objectFit: 'cover' }} />
                                    <div className="position-absolute bottom-0 end-0 bg-dark text-white rounded-circle d-flex align-items-center justify-content-center border border-white" style={{ width: '24px', height: '24px', fontSize: '0.7rem', transform: 'translate(25%, 25%)' }}>
                                      <i className="bi bi-arrows-angle-expand"></i>
                                    </div>
                                  </div>
                                ) : (
                                  <div className="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center text-muted border shadow-sm" style={{ width: '120px', height: '120px' }}>
                                    <i className="bi bi-camera text-secondary fs-3 mb-1"></i>
                                    <span style={{ fontSize: '0.70rem' }}>Details</span>
                                  </div>
                                )}
                              </a>
                            </div>

                            {/* Text Data */}
                            <div className="w-100">
                              <h5 className="fw-bold mb-1 search-target" style={{ color: 'var(--c-darkest)' }}>{complaint.location}</h5>
                              <p className="text-muted small mb-3 search-target" style={{ lineHeight: 1.5 }}>
                                {complaint.description && complaint.description.length > 150 ? complaint.description.substring(0, 150) + '...' : complaint.description}
                              </p>

                              {complaint.status === 'Completed' && complaint.feedback && (
                                <div className="bg-light p-3 border rounded shadow-sm d-inline-block w-100 mb-2">
                                  <div className={`small fw-bold ${complaint.feedback.rating >= 4 ? 'text-success' : complaint.feedback.rating === 3 ? 'text-warning' : 'text-danger'} mb-1 d-flex align-items-center justify-content-between`}>
                                    <span><i className="bi bi-star-fill me-1"></i>Feedback Received ({complaint.feedback.rating}/5)</span>
                                  </div>
                                  <p className="text-muted small fst-italic mb-0 pb-0">"{complaint.feedback.comment || 'No additional comment provided.'}"</p>
                                </div>
                              )}
                            </div>
                          </div>

                          {/* Right: Assignment & Actions */}
                          <div className="d-flex flex-column align-items-lg-end justify-content-center gap-3 flex-shrink-0" style={{ minWidth: '200px', maxWidth: '280px', width: '100%' }}>
                            <div className="text-start text-lg-end w-100 border p-3 rounded bg-light">
                              <div className="text-muted small mb-1 fw-bold text-uppercase">Assigned Worker</div>
                              {workerEmail ? (
                                <div className="fw-bold fs-6 mb-2 text-dark">{workerEmail}</div>
                              ) : (
                                <div className="text-danger fw-bold mb-2"><i className="bi bi-exclamation-circle"></i> Unassigned</div>
                              )}

                              {complaint.status !== 'Completed' ? (
                                <form onSubmit={(e) => handleAssignWorker(e, id)} className="d-flex flex-column gap-2 mt-2">
                                  <div className="d-flex gap-2 w-100">
                                    <input
                                      type="email"
                                      className="form-control form-control-sm border shadow-sm w-100"
                                      required
                                      placeholder="worker@email.com"
                                      value={assignWorkerEmails[id] || ''}
                                      onChange={(e) => setAssignWorkerEmails({ ...assignWorkerEmails, [id]: e.target.value })}
                                    />
                                    <button type="submit" className="btn btn-sm text-white fw-bold shadow-sm px-3 flex-shrink-0" style={{ backgroundColor: 'var(--c-dark)' }}>Set</button>
                                  </div>
                                </form>
                              ) : (
                                <>
                                  <div className="text-success small fw-bold mt-2 pt-2 border-top">
                                    <i className="bi bi-check-all"></i> Verified Completed
                                  </div>
                                  {complaint.proof_image && (
                                    <button
                                      className="btn btn-outline-success btn-sm w-100 mt-2"
                                      onClick={() => setProofModalImg(getImageUrl(complaint.proof_image))}
                                      data-bs-toggle="modal"
                                      data-bs-target="#adminProofModal"
                                    >
                                      <i className="bi bi-image me-1"></i> View Worker Proof
                                    </button>
                                  )}
                                </>
                              )}
                            </div>

                            <button onClick={() => handleDeleteComplaint(id)} className="btn btn-light btn-sm text-danger border shadow-sm fw-bold w-100">
                              <i className="bi bi-trash"></i> Delete Record
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  );
                })
              ) : (
                <div className="text-center py-5 text-muted">
                  <i className="bi bi-folder-x fs-1 opacity-50 d-block mb-3"></i>
                  System has no records currently.
                </div>
              )}
            </div>
          </div>
        </div>
      </div>

      {/* Description Modal */}
      <div className="modal fade" id="descModal" tabIndex="-1" aria-hidden="true">
        <div className="modal-dialog modal-dialog-centered">
          <div className="modal-content shadow">
            <div className="modal-header bg-light">
              <h6 className="modal-title fw-bold"><i className="bi bi-file-text me-2 text-primary"></i> Complaint Details</h6>
              <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div className="modal-body">
              {modalComplaint && (
                <>
                  <div className="mb-3">
                    <span className="text-muted small text-uppercase fw-bold">Location</span>
                    <div className="fw-bold fs-5 mt-1">{modalComplaint.location}</div>
                  </div>
                  <div className="mb-3">
                    <span className="text-muted small text-uppercase fw-bold">Description</span>
                    <p className="mb-0 mt-2 p-3 bg-light rounded" style={{ fontSize: '0.95rem' }}>{modalComplaint.description}</p>
                  </div>
                  {modalComplaint.image && (
                    <div className="mt-3 text-center">
                      <span className="text-muted small text-uppercase fw-bold d-block text-start mb-2">Attached Image</span>
                      <a href={getImageUrl(modalComplaint.image)} target="_blank" rel="noopener noreferrer">
                        <img src={getImageUrl(modalComplaint.image)} alt="Complaint Image" className="img-fluid rounded shadow-sm" style={{ maxHeight: '250px' }} />
                      </a>
                    </div>
                  )}
                </>
              )}
            </div>
            <div className="modal-footer border-0">
              <button type="button" className="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      {/* Worker Performance Modal */}
      <div className="modal fade" id="workerPerformanceModal" tabIndex="-1" aria-hidden="true">
        <div className="modal-dialog modal-dialog-centered modal-lg">
          <div className="modal-content shadow">
            <div className="modal-header bg-light">
              <h6 className="modal-title fw-bold text-muted"><i className="bi bi-trophy text-warning me-2"></i>Worker Performance</h6>
              <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div className="modal-body p-0">
              <div className="worker-performance-card p-4">
                {topWorker && (
                  <div className="row g-2 mb-3">
                    <div className="col-sm-6">
                      <div className="d-flex align-items-center p-3 bg-light rounded border border-warning h-100">
                        <div className="me-3 fs-2">🥇</div>
                        <div>
                          <span className="d-block text-muted text-uppercase fw-bold" style={{ fontSize: '0.75rem' }}>Top Performer</span>
                          <span className="fw-bold fs-5">{topWorker.split('@')[0]}</span>
                        </div>
                      </div>
                    </div>
                    <div className="col-sm-6">
                      <div className="d-flex align-items-center p-3 bg-light rounded border h-100 text-center justify-content-center">
                        <div className="me-3 fs-3 text-warning"><i className="bi bi-star-fill"></i></div>
                        <div className="text-start">
                          <span className="d-block text-muted text-uppercase fw-bold" style={{ fontSize: '0.75rem' }}>Global Avg Rating</span>
                          <span className="fw-bold fs-5">{averageRating.toFixed(1)} / 5 <span className="fs-6 text-muted">({totalFeedbackCount} views)</span></span>
                        </div>
                      </div>
                    </div>
                  </div>
                )}
                <ul className="list-group list-group-flush fs-6">
                  {Object.keys(workerPerformance).length > 0 ? (
                    Object.keys(workerPerformance).map((wEmail, idx) => (
                      <li key={idx} className="list-group-item d-flex justify-content-between align-items-center px-2 py-3 border-bottom">
                        <span className="fw-semibold">{wEmail}</span>
                        <div>
                          <span className="text-success fw-bold p-1 px-2 bg-success bg-opacity-10 shadow-sm border border-success border-opacity-25 rounded me-2">
                            {workerPerformance[wEmail].completed} ✓<span className="d-none d-sm-inline"> Completed</span>
                          </span>
                          <span className="text-warning fw-bold p-1 px-2 bg-warning bg-opacity-10 text-dark shadow-sm border border-warning border-opacity-50 rounded">
                            {workerPerformance[wEmail].pending} ⏳<span className="d-none d-sm-inline"> Pending</span>
                          </span>
                        </div>
                      </li>
                    ))
                  ) : (
                    <li className="list-group-item text-muted px-2 py-3">No assigned workers.</li>
                  )}
                </ul>
              </div>
            </div>
            <div className="modal-footer border-0 bg-light">
              <button type="button" className="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      {/* Admin Proof Image Modal */}
      <div className="modal fade" id="adminProofModal" tabIndex="-1" aria-hidden="true">
        <div className="modal-dialog modal-dialog-centered">
          <div className="modal-content shadow">
            <div className="modal-header bg-light">
              <h6 className="modal-title fw-bold text-success"><i className="bi bi-card-image me-2"></i> Worker Proof Image</h6>
              <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div className="modal-body text-center p-4">
              {proofModalImg && (
                <a href={proofModalImg} target="_blank" rel="noopener noreferrer">
                  <img src={proofModalImg} alt="Proof Image" className="img-fluid rounded shadow-sm border" style={{ maxHeight: '400px' }} />
                </a>
              )}
              <p className="small text-muted mt-3 mb-0">Click the image to expand and view in a new tab.</p>
            </div>
          </div>
        </div>
      </div>
    </>
  );
};

export default AdminDashboardPage;
