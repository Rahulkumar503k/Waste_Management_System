import React, { useEffect, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import API from '../services/api';
import Navbar from '../components/Navbar';

const EditComplaintPage = () => {
  const { id } = useParams();
  const navigate = useNavigate();

  const [type, setType] = useState('');
  const [location, setLocation] = useState('');
  const [description, setDescription] = useState('');
  const [currentImage, setCurrentImage] = useState(null);
  const [newImageFile, setNewImageFile] = useState(null);

  const [suggestion, setSuggestion] = useState('');
  const [loading, setLoading] = useState(true);
  const [errorMsg, setErrorMsg] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const wetKeywords = ['food', 'wet', 'organic', 'vegetable', 'fruit', 'peel', 'meat', 'spilled'];
  const dryKeywords = ['plastic', 'paper', 'glass', 'metal', 'box', 'cardboard', 'wrapper', 'dry', 'bottle'];

  const getImageUrl = (path) => {
    if (!path) return '';
    if (path.startsWith('http://') || path.startsWith('https://')) return path;
    const cleanPath = path.replace(/^public[\\/]/, '').replace(/^storage[\\/]/, '').replace(/^uploads[\\/]/, '');
    const apiUrl = import.meta.env.VITE_API_URL || '';
    const baseUrl = apiUrl ? apiUrl.replace(/\/api\/?$/, '') : 'http://localhost:5000';
    return `${baseUrl}/uploads/${cleanPath}`;
  };

  useEffect(() => {
    const fetchComplaint = async () => {
      try {
        const res = await API.get(`/complaints/${id}`);
        const c = res.data.complaint;
        if (c.status !== 'Pending') {
          alert('Cannot edit this complaint.');
          navigate('/user/dashboard');
          return;
        }
        setType(c.type || '');
        setLocation(c.location || '');
        setDescription(c.description || '');
        setCurrentImage(c.image);
      } catch (err) {
        alert(err.response?.data?.message || 'Failed to load complaint.');
        navigate('/user/dashboard');
      } finally {
        setLoading(false);
      }
    };

    fetchComplaint();
  }, [id, navigate]);

  const handleDescriptionChange = (e) => {
    const val = e.target.value;
    setDescription(val);

    const lower = val.toLowerCase();
    const isWet = wetKeywords.some((kw) => lower.includes(kw));
    const isDry = dryKeywords.some((kw) => lower.includes(kw));

    if (isWet && !isDry) {
      setSuggestion('Wet Waste');
    } else if (isDry && !isWet) {
      setSuggestion('Dry Waste');
    } else {
      setSuggestion('');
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
      if (newImageFile) {
        formData.append('image', newImageFile);
      }

      await API.put(`/complaints/${id}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });

      navigate('/user/dashboard');
    } catch (err) {
      setErrorMsg(err.response?.data?.message || 'Failed to update complaint.');
    } finally {
      setSubmitting(false);
    }
  };

  if (loading) {
    return (
      <>
        <Navbar />
        <div className="container text-center py-5">
          <div className="spinner-border text-primary" role="status">
            <span className="visually-hidden">Loading...</span>
          </div>
        </div>
      </>
    );
  }

  return (
    <>
      <Navbar />
      <div className="container pb-5">
        <div className="row justify-content-center">
          <div className="col-md-8 mt-3">
            <div className="card shadow-sm border-0">
              <div className="card-header bg-white border-bottom-0 pt-3">
                <h5 className="mb-0 fw-bold" style={{ color: 'var(--c-darkest)' }}>
                  <i className="bi bi-pencil-square me-2 text-primary"></i> Edit Complaint
                </h5>
              </div>
              <div className="card-body">
                {errorMsg && <div className="alert alert-danger mb-3">{errorMsg}</div>}

                <form onSubmit={handleSubmit}>
                  <div className="mb-3">
                    <label htmlFor="type" className="form-label fw-bold" style={{ color: 'var(--c-dark)' }}>
                      Type of Waste <span className="text-danger">*</span>
                    </label>
                    <select
                      name="type"
                      id="type"
                      className="form-select"
                      style={{ backgroundColor: 'var(--c-lightest)', borderColor: 'var(--c-light)' }}
                      value={type}
                      onChange={(e) => setType(e.target.value)}
                      required
                    >
                      <option value="">-- Select Type --</option>
                      <option value="dry">Dry Waste</option>
                      <option value="wet">Wet Waste</option>
                      <option value="hazardous">Hazardous Waste</option>
                      <option value="e-waste">E-Waste</option>
                      <option value="medical">Medical Waste</option>
                    </select>
                  </div>

                  <div className="mb-3">
                    <label htmlFor="location" className="form-label fw-bold" style={{ color: 'var(--c-dark)' }}>
                      Location <span className="text-danger">*</span>
                    </label>
                    <input
                      type="text"
                      name="location"
                      id="location"
                      className="form-control"
                      style={{ backgroundColor: 'var(--c-lightest)', borderColor: 'var(--c-light)' }}
                      placeholder="E.g., Block A, Near Main Gate"
                      value={location}
                      onChange={(e) => setLocation(e.target.value)}
                      required
                    />
                  </div>

                  <div className="mb-3">
                    <label htmlFor="description" className="form-label fw-bold" style={{ color: 'var(--c-dark)' }}>
                      Description <span className="text-danger">*</span>
                    </label>
                    <textarea
                      name="description"
                      id="description"
                      rows="3"
                      className="form-control"
                      style={{ backgroundColor: 'var(--c-lightest)', borderColor: 'var(--c-light)' }}
                      placeholder="Describe the issue..."
                      value={description}
                      onChange={handleDescriptionChange}
                      required
                    ></textarea>
                    {suggestion && (
                      <div id="waste-suggestion" className="mt-2 small fw-bold text-success">
                        <i className="bi bi-lightbulb me-1"></i> Suggested Type: <span>{suggestion}</span>
                      </div>
                    )}
                  </div>

                  <div className="mb-4">
                    <label htmlFor="image" className="form-label fw-bold" style={{ color: 'var(--c-dark)' }}>
                      Update Image (Optional)
                    </label>
                    {currentImage && (
                      <div className="mb-2">
                        <span className="small text-muted d-block mb-1">Current Image:</span>
                        <a href={getImageUrl(currentImage)} target="_blank" rel="noopener noreferrer">
                          <img src={getImageUrl(currentImage)} alt="Current Image" className="rounded border shadow-sm" style={{ maxHeight: '100px' }} />
                        </a>
                      </div>
                    )}
                    <input
                      type="file"
                      name="image"
                      id="image"
                      className="form-control"
                      style={{ backgroundColor: 'var(--c-lightest)', borderColor: 'var(--c-light)' }}
                      accept="image/*"
                      onChange={(e) => setNewImageFile(e.target.files[0] || null)}
                    />
                  </div>

                  <div className="d-flex justify-content-between align-items-center mt-3">
                    <Link to="/user/dashboard" className="text-muted text-decoration-none fw-bold">Cancel</Link>
                    <button type="submit" className="btn btn-theme fw-bold px-4 py-2" disabled={submitting}>
                      {submitting ? 'Saving...' : 'Save Changes'}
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

export default EditComplaintPage;
