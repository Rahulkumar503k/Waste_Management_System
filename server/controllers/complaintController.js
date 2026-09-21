const Complaint = require('../models/Complaint');
const Feedback = require('../models/Feedback');
const crypto = require('crypto');

// GET /api/complaints/user/dashboard
const getDashboard = async (req, res) => {
  try {
    const userId = req.user._id;

    const myComplaints = await Complaint.find({ user_id: userId })
      .populate('assignedWorker', 'name email role')
      .populate('feedback')
      .sort({ createdAt: -1 });

    const totalCount = myComplaints.length;
    const pendingCount = myComplaints.filter((c) => c.status === 'Pending').length;
    const inProgressCount = myComplaints.filter((c) => c.status === 'In Progress').length;
    const completedCount = myComplaints.filter((c) => c.status === 'Completed').length;

    const feedbackCount = myComplaints.filter((c) => c.feedback != null).length;
    const engagementPoints = totalCount * 10 + feedbackCount * 5;

    // Generate dynamic notifications
    let notifications = [];
    myComplaints.forEach((c) => {
      if (c.createdAt) {
        notifications.push({
          message: `Complaint submitted: ${c.location}`,
          time: c.createdAt,
        });
      }
      if (c.assigned_at) {
        notifications.push({
          message: `Complaint assigned to worker: ${c.location}`,
          time: c.assigned_at,
        });
      }
      if (c.started_at) {
        notifications.push({
          message: `Worker started resolving: ${c.location}`,
          time: c.started_at,
        });
      }
      if (c.resolved_at) {
        notifications.push({
          message: `Complaint resolved: ${c.location}`,
          time: c.resolved_at,
        });
      }
    });

    notifications.sort((a, b) => new Date(b.time) - new Date(a.time));
    notifications = notifications.slice(0, 7);

    return res.status(200).json({
      myComplaints,
      user: {
        id: req.user._id,
        name: req.user.name,
        email: req.user.email,
        role: req.user.role,
      },
      totalCount,
      pendingCount,
      inProgressCount,
      completedCount,
      engagementPoints,
      notifications,
    });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

// POST /api/complaints
const storeComplaint = async (req, res) => {
  try {
    const { location, type, description, time_slot, phone, anonymous } = req.body;

    if (!location || !type || !description) {
      return res.status(400).json({ message: 'Location, type, and description are required.' });
    }

    const validTypes = ['dry', 'wet', 'hazardous', 'e-waste', 'medical'];
    if (!validTypes.includes(type)) {
      return res.status(400).json({ message: 'Invalid waste category.' });
    }

    let imagePath = null;
    let videoPath = null;

    if (req.files) {
      if (req.files.image && req.files.image[0]) {
        imagePath = 'complaints/' + req.files.image[0].filename;
      }
      if (req.files.video && req.files.video[0]) {
        videoPath = 'complaints_video/' + req.files.video[0].filename;
      }
    }

    let priority = 'Medium';
    const keywords = ['urgent', 'smell', 'overflow', 'emergency', 'hazardous', 'medical'];
    for (const word of keywords) {
      if (description.toLowerCase().includes(word)) {
        priority = 'High';
        break;
      }
    }

    const isAnonymous = anonymous === 'true' || anonymous === true || anonymous === '1';
    const uuid = crypto.randomUUID().replace(/-/g, '');
    const shortId = uuid.substring(0, 8).toUpperCase();

    const complaint = await Complaint.create({
      short_id: shortId,
      user_id: req.user._id,
      anonymous: isAnonymous,
      location,
      type,
      description,
      image: imagePath,
      video: videoPath,
      status: 'Pending',
      priority,
      time_slot: time_slot || null,
      phone: phone || null,
    });

    return res.status(201).json({
      message: `Complaint #${shortId} submitted successfully! You earned +10 points.`,
      complaint,
    });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

// GET /api/complaints/:id
const getComplaintById = async (req, res) => {
  try {
    const complaint = await Complaint.findOne({
      _id: req.params.id,
      user_id: req.user._id,
    }).populate('assignedWorker', 'name email').populate('feedback');

    if (!complaint) {
      return res.status(404).json({ message: 'Complaint not found.' });
    }

    return res.status(200).json({ complaint });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

// PUT /api/complaints/:id
const updateComplaint = async (req, res) => {
  try {
    const { location, type, description } = req.body;

    const complaint = await Complaint.findOne({
      _id: req.params.id,
      user_id: req.user._id,
      status: 'Pending',
    });

    if (!complaint) {
      return res.status(400).json({ message: 'Cannot edit this complaint.' });
    }

    if (location) complaint.location = location;
    if (type) complaint.type = type;
    if (description) complaint.description = description;

    if (req.files && req.files.image && req.files.image[0]) {
      complaint.image = 'complaints/' + req.files.image[0].filename;
    }

    await complaint.save();

    return res.status(200).json({
      message: 'Complaint updated successfully!',
      complaint,
    });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

// DELETE /api/complaints/:id/cancel
const cancelComplaint = async (req, res) => {
  try {
    const complaint = await Complaint.findOneAndDelete({
      _id: req.params.id,
      user_id: req.user._id,
      status: 'Pending',
    });

    if (!complaint) {
      return res.status(400).json({ message: 'Cannot cancel this complaint.' });
    }

    return res.status(200).json({ message: 'Complaint cancelled successfully.' });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

// POST /api/complaints/:id/feedback
const submitFeedback = async (req, res) => {
  try {
    const { rating, comment } = req.body;

    if (!rating || rating < 1 || rating > 5) {
      return res.status(400).json({ message: 'Rating must be an integer between 1 and 5.' });
    }

    const complaint = await Complaint.findOne({
      _id: req.params.id,
      user_id: req.user._id,
      status: 'Completed',
    });

    if (!complaint) {
      return res.status(400).json({ message: 'Cannot submit feedback for this complaint.' });
    }

    const existingFeedback = await Feedback.findOne({ complaint_id: complaint._id });
    if (existingFeedback) {
      return res.status(400).json({ message: 'Feedback already submitted for this complaint.' });
    }

    const feedback = await Feedback.create({
      complaint_id: complaint._id,
      user_id: req.user._id,
      rating: Number(rating),
      comment: comment || '',
    });

    return res.status(201).json({
      message: 'Feedback submitted! You earned +5 points.',
      feedback,
    });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

module.exports = {
  getDashboard,
  storeComplaint,
  getComplaintById,
  updateComplaint,
  cancelComplaint,
  submitFeedback,
};
