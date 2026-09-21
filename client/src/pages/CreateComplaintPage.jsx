import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import API from '../services/api';
import Navbar from '../components/Navbar';

const CreateComplaintPage = () => {
  const [type, setType] = useState('');
  const [location, setLocation] = useState('');
  const [description, setDescription] = useState('');
  const [imageFile, setImageFile] = useState(null);
  const [imagePreview, setImagePreview] = useState(null);
  const [videoFile, setVideoFile] = useState(null);
  const [videoName, setVideoName] = useState('');
  const [timeSlot, setTimeSlot] = useState('');
  const [phone, setPhone] = useState('');
  const [anonymous, setAnonymous] = useState(false);

  const [validated, setValidated] = useState(false);
  const [errorMsg, setErrorMsg] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const navigate = useNavigate();

  const handleImageChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      if (file.size > 2 * 1024 * 1024) {
        alert('Image too large. Max 2MB allowed.');
        e.target.value = '';
        setImageFile(null);
        setImagePreview(null);
        return;
      }
      setImageFile(file);
      const reader = new FileReader();
      reader.onload = (uploadEvent) => {
        setImagePreview(uploadEvent.target.result);
      };
      reader.readAsDataURL(file);
    } else {
      setImageFile(null);
      setImagePreview(null);
    }
  };

  const handleVideoChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      if (file.size > 10 * 1024 * 1024) {
        alert('Video too large. Max 10MB allowed.');
        e.target.value = '';
        setVideoFile(null);
        setVideoName('');
        return;
      }
      setVideoFile(file);
      setVideoName(`${file.name} (${(file.size / (1024 * 1024)).toFixed(1)} MB)`);
    } else {
      setVideoFile(null);
      setVideoName('');
    }
  };

  const handleReviewClick = () => {
    if (!type || !location || !description) {
      setValidated(true);
      return;
    }

    const modalEl = document.getElementById('previewModal');
    if (modalEl && window.bootstrap) {
      const modal = new window.bootstrap.Modal(modalEl);
      modal.show();
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setErrorMsg('');
    setSubmitting(true);

    try {
      const formData = new FormData();
      formData.append('type', type);
      formData.append('location', location);
      formData.append('description', description);
      if (imageFile) formData.append('image', imageFile);
      if (videoFile) formData.append('video', videoFile);
      if (timeSlot) formData.append('time_slot', timeSlot);
      if (phone) formData.append('phone', phone);
      formData.append('anonymous', anonymous);

      await API.post('/complaints', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });

      const modalEl = document.getElementById('previewModal');
      if (modalEl && window.bootstrap) {
        const modal = window.bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
      }

      navigate('/user/dashboard');
    } catch (err) {
      setErrorMsg(err.response?.data?.message || 'Failed to submit complaint.');
    } finally {
      setSubmitting(false);
    }
  };

  const typeLabels = {
    dry: 'Dry Waste',
    wet: 'Wet Waste',
    hazardous: 'Hazardous Waste',
    'e-waste': 'E-Waste',
    medical: 'Medical Waste',
  };

  return (
    <>
      <Navbar />
      <div className="row justify-content-center">
        <div className="col-lg-8 col-xl-7 mt-4 mb-5">
          <div className="d-flex align-items-center mb-4">
            <Link
              to="/user/dashboard"
              className="btn btn-sm btn-light border me-3 rounded-circle shadow-sm"
              style={{ width: '36px', height: '36px', display: 'flex', alignItems: 'center', justifyContent: 'center' }}
            >
              <i className="bi bi-arrow-left"></i>
            </Link>
            <div>
              <h4 className="mb-0 fw-bold" style={{ color: 'var(--c-darkest)' }}>New Complaint</h4>
              <p className="text-muted small mb-0">Fill out the details below to report an issue.</p>
            </div>
          </div>

          {errorMsg && <div className="alert alert-danger mb-4">{errorMsg}</div>}

          <form id="complaintForm" className={`needs-validation ${validated ? 'was-validated' : ''}`} noValidate onSubmit={handleSubmit}>
            {/* Basic Info Section */}
            <div className="card modern-card shadow-sm mb-4">
              <div className="card-body p-4 p-md-5">
                <h6 className="section-title border-bottom pb-2 mb-4">
                  <i className="bi bi-info-circle-fill me-2 text-primary"></i>1. Basic Information
                </h6>

                <div className="row g-3">
                  <div className="col-md-6">
                    <div className="form-floating position-relative">
                      <i className="bi bi-tag-fill input-icon"></i>
                      <select
                        name="type"
                        id="type"
                        className="form-select shadow-sm"
                        value={type}
                        onChange={(e) => setType(e.target.value)}
                        required
                      >
                        <option value="" disabled>Select Category</option>
                        <option value="dry">Dry Waste</option>
                        <option value="wet">Wet Waste</option>
                        <option value="hazardous">Hazardous Waste</option>
                        <option value="e-waste">E-Waste</option>
                        <option value="medical">Medical Waste</option>
                      </select>
                      <label htmlFor="type">Waste Category <span className="text-danger">*</span></label>
                      <div className="invalid-feedback">Please select a waste category.</div>
                    </div>
                  </div>

                  <div className="col-md-6">
                    <div className="form-floating position-relative">
                      <i className="bi bi-geo-alt-fill input-icon"></i>
                      <input
                        type="text"
                        name="location"
                        id="location"
                        className="form-control shadow-sm"
                        required
                        placeholder="E.g., Block A, Near Main Gate"
                        value={location}
                        onChange={(e) => setLocation(e.target.value)}
                      />
                      <label htmlFor="location">Exact Location <span className="text-danger">*</span></label>
                      <div className="invalid-feedback">Please provide an exact location.</div>
                    </div>
                  </div>

                  <div className="col-12 mt-4">
                    <div className="form-floating position-relative">
                      <i className="bi bi-card-text input-icon" style={{ top: '1.5rem' }}></i>
                      <textarea
                        name="description"
                        id="description"
                        className="form-control shadow-sm"
                        style={{ height: '120px' }}
                        required
                        placeholder="Describe the issue clearly..."
                        value={description}
                        onChange={(e) => setDescription(e.target.value)}
                      ></textarea>
                      <label htmlFor="description">Issue Description <span className="text-danger">*</span></label>
                      <div className="invalid-feedback">Please describe the issue.</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {/* Media Upload Section */}
            <div className="card modern-card shadow-sm mb-4">
              <div className="card-body p-4 p-md-5">
                <h6 className="section-title border-bottom pb-2 mb-4">
                  <i className="bi bi-cloud-arrow-up-fill me-2 text-success"></i>2. Media Upload (Optional)
                </h6>

                <div className="row g-4">
                  <div className="col-md-6">
                    <label htmlFor="image" className="form-label fw-bold small text-muted"><i className="bi bi-camera me-1"></i> Upload Image</label>
                    <input type="file" name="image" id="image" className="form-control form-control-lg shadow-sm" accept="image/*" onChange={handleImageChange} />
                    <div className="form-text small">Accepted: JPG, PNG, GIF (Max 2MB)</div>
                    {imagePreview && (
                      <div id="imagePreviewContainer" className="mt-2">
                        <img id="imagePreview" src={imagePreview} alt="Preview" className="img-thumbnail border-0 shadow-sm" style={{ maxHeight: '100px', borderRadius: '8px' }} />
                      </div>
                    )}
                  </div>
                  <div className="col-md-6">
                    <label htmlFor="video" className="form-label fw-bold small text-muted"><i className="bi bi-camera-video me-1"></i> Upload Video</label>
                    <input type="file" name="video" id="video" className="form-control form-control-lg shadow-sm" accept="video/mp4,video/quicktime" onChange={handleVideoChange} />
                    <div className="form-text small">Accepted: MP4, MOV (Max 10MB)</div>
                    {videoName && (
                      <div id="videoNameDisplay" className="mt-2 small text-primary fw-bold">
                        <i className="bi bi-check-circle-fill text-success me-1"></i> {videoName}
                      </div>
                    )}
                  </div>
                </div>
              </div>
            </div>

            {/* Additional Info Section */}
            <div className="card modern-card shadow-sm mb-4">
              <div className="card-body p-4 p-md-5">
                <h6 className="section-title border-bottom pb-2 mb-4">
                  <i className="bi bi-sliders me-2 text-warning"></i>3. Additional Information
                </h6>

                <div className="row g-3">
                  <div className="col-md-6">
                    <div className="form-floating position-relative">
                      <i className="bi bi-clock-fill input-icon"></i>
                      <select name="time_slot" id="time_slot" className="form-select shadow-sm" value={timeSlot} onChange={(e) => setTimeSlot(e.target.value)}>
                        <option value="">Anytime</option>
                        <option value="Morning">Morning (8 AM - 12 PM)</option>
                        <option value="Afternoon">Afternoon (12 PM - 4 PM)</option>
                        <option value="Evening">Evening (4 PM - 8 PM)</option>
                      </select>
                      <label htmlFor="time_slot">Preferred Time Slot</label>
                    </div>
                  </div>

                  <div className="col-md-6">
                    <div className="form-floating position-relative">
                      <i className="bi bi-telephone-fill input-icon"></i>
                      <input
                        type="tel"
                        name="phone"
                        id="phone"
                        className="form-control shadow-sm"
                        placeholder="10-digit number"
                        pattern="[0-9]{10}"
                        value={phone}
                        onChange={(e) => setPhone(e.target.value)}
                      />
                      <label htmlFor="phone">Contact Number (Optional)</label>
                      <div className="invalid-feedback">Please enter a valid 10-digit number.</div>
                    </div>
                  </div>
                </div>

                <div className="form-check form-switch mt-4">
                  <input
                    className="form-check-input"
                    type="checkbox"
                    role="switch"
                    id="anonymous"
                    checked={anonymous}
                    onChange={(e) => setAnonymous(e.target.checked)}
                  />
                  <label className="form-check-label fw-bold text-muted" htmlFor="anonymous">
                    <i className="bi bi-incognito me-1"></i> Submit Anonymously
                  </label>
                  <div className="form-text small">Your identity will be completely hidden from workers and admins.</div>
                </div>
              </div>
            </div>

            {/* Actions */}
            <div className="d-flex justify-content-between align-items-center mt-3 mb-5">
              <Link to="/user/dashboard" className="btn btn-light border px-4 fw-bold shadow-sm">Cancel</Link>
              <button type="button" className="btn btn-theme px-5 fw-bold shadow-sm btn-lg rounded-pill" onClick={handleReviewClick}>
                Review & Submit <i className="bi bi-arrow-right ms-2"></i>
              </button>
            </div>
          </form>

          {/* Preview Modal */}
          <div className="modal fade" id="previewModal" tabIndex="-1" aria-hidden="true">
            <div className="modal-dialog modal-dialog-centered">
              <div className="modal-content modern-card shadow-lg border-0">
                <div className="modal-header bg-light border-0">
                  <h5 className="modal-title fw-bold" style={{ color: 'var(--c-darkest)' }}>
                    <i className="bi bi-check2-circle text-success me-2"></i> Confirm Your Complaint
                  </h5>
                  <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div className="modal-body p-4">
                  <div className="bg-light p-3 rounded mb-3 border">
                    <div className="row mb-2">
                      <div className="col-5 text-muted small fw-bold text-uppercase">Waste Type</div>
                      <div className="col-7 fw-bold">{typeLabels[type] || ''}</div>
                    </div>
                    <div className="row mb-2">
                      <div className="col-5 text-muted small fw-bold text-uppercase">Location</div>
                      <div className="col-7 fw-bold">{location}</div>
                    </div>
                    <div className="row">
                      <div className="col-5 text-muted small fw-bold text-uppercase">Description</div>
                      <div className="col-7" style={{ fontSize: '0.9rem' }}>{description}</div>
                    </div>
                    <hr className="text-muted" />
                    <div className="row mb-2">
                      <div className="col-5 text-muted small fw-bold text-uppercase">Time Slot</div>
                      <div className="col-7">{timeSlot || 'Anytime'}</div>
                    </div>
                    <div className="row mb-2">
                      <div className="col-5 text-muted small fw-bold text-uppercase">Phone</div>
                      <div className="col-7">{phone || 'Not provided'}</div>
                    </div>
                    <div className="row">
                      <div className="col-5 text-muted small fw-bold text-uppercase">Anonymous</div>
                      <div className="col-7">
                        {anonymous ? <span className="text-success fw-bold">Yes</span> : <span className="text-danger fw-bold">No</span>}
                      </div>
                    </div>
                  </div>

                  <div className="d-flex gap-2">
                    {imageFile && <div className="badge bg-primary"><i className="bi bi-image me-1"></i> Image Attached</div>}
                    {videoFile && <div className="badge bg-danger"><i className="bi bi-camera-video me-1"></i> Video Attached</div>}
                  </div>
                </div>
                <div className="modal-footer border-0">
                  <button type="button" className="btn btn-light px-4" data-bs-dismiss="modal">Edit Details</button>
                  <button type="button" onClick={handleSubmit} className="btn btn-success px-4 fw-bold shadow-sm" disabled={submitting}>
                    {submitting ? 'Submitting...' : 'Confirm & Submit'}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
};

export default CreateComplaintPage;
