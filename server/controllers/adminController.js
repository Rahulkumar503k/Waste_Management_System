const Complaint = require('../models/Complaint');
const User = require('../models/User');
const Feedback = require('../models/Feedback');
const bcrypt = require('bcryptjs');

// GET /api/admin/dashboard
const getDashboard = async (req, res) => {
  try {
    const complaints = await Complaint.find()
      .populate('user', 'name email')
      .populate('assignedWorker', 'name email role')
      .populate('feedback')
      .sort({ createdAt: -1 });

    const pendingCount = complaints.filter((c) => c.status === 'Pending').length;
    const inProgressCount = complaints.filter((c) => c.status === 'In Progress').length;
    const completedCount = complaints.filter((c) => c.status === 'Completed').length;
    const totalCount = complaints.length;

    const statusData = [pendingCount, inProgressCount, completedCount];

    // Chart Data: Complaints by Date
    const datesMap = {};
    complaints.forEach((c) => {
      const d = c.createdAt ? new Date(c.createdAt).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) : 'Unknown';
      datesMap[d] = (datesMap[d] || 0) + 1;
    });

    const chartDates = Object.keys(datesMap);
    const chartCounts = Object.values(datesMap);

    // Top Worker & Worker Performance
    const workerCompletedCounts = {};
    const workerPerformanceMap = {};

    complaints.forEach((c) => {
      const workerEmail = c.assignedWorker ? c.assignedWorker.email : null;
      if (workerEmail) {
        if (!workerPerformanceMap[workerEmail]) {
          workerPerformanceMap[workerEmail] = { completed: 0, pending: 0 };
        }
        if (c.status === 'Completed') {
          workerPerformanceMap[workerEmail].completed += 1;
          workerCompletedCounts[workerEmail] = (workerCompletedCounts[workerEmail] || 0) + 1;
        } else {
          workerPerformanceMap[workerEmail].pending += 1;
        }
      }
    });

    let topWorker = null;
    let topWorkerCount = 0;
    Object.keys(workerCompletedCounts).forEach((wEmail) => {
      if (workerCompletedCounts[wEmail] > topWorkerCount) {
        topWorkerCount = workerCompletedCounts[wEmail];
        topWorker = wEmail;
      }
    });

    // Admin Insights: Ratings
    const feedbackComplaints = complaints.filter((c) => c.feedback != null);
    const totalFeedbackCount = feedbackComplaints.length;
    let averageRating = 0;
    if (totalFeedbackCount > 0) {
      const sumRatings = feedbackComplaints.reduce((sum, c) => sum + (c.feedback.rating || 0), 0);
      averageRating = sumRatings / totalFeedbackCount;
    }

    // Recent Activity Notifications
    let notifications = [];
    const recentComplaints = await Complaint.find().sort({ updatedAt: -1 }).limit(15);
    recentComplaints.forEach((c) => {
      if (c.createdAt) {
        notifications.push({
          message: `New complaint submitted at ${c.location}`,
          time: c.createdAt,
        });
      }
      if (c.assigned_at) {
        notifications.push({
          message: `Worker assigned to complaint at ${c.location}`,
          time: c.assigned_at,
        });
      }
      if (c.started_at) {
        notifications.push({
          message: `Worker started working at ${c.location}`,
          time: c.started_at,
        });
      }
      if (c.resolved_at) {
        notifications.push({
          message: `Task completed by worker at ${c.location}`,
          time: c.resolved_at,
        });
      }
    });

    notifications.sort((a, b) => new Date(b.time) - new Date(a.time));
    notifications = notifications.slice(0, 7);

    return res.status(200).json({
      complaints,
      pendingCount,
      inProgressCount,
      completedCount,
      totalCount,
      statusData,
      chartDates,
      chartCounts,
      topWorker,
      topWorkerCount,
      workerPerformance: workerPerformanceMap,
      totalFeedbackCount,
      averageRating,
      notifications,
    });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

// POST /api/admin/assign/:id
const assignWorker = async (req, res) => {
  try {
    const { worker_email } = req.body;

    if (!worker_email) {
      return res.status(400).json({ message: 'Worker email is required.' });
    }

    const worker = await User.findOne({ email: worker_email.toLowerCase(), role: 'worker' });
    if (!worker) {
      return res.status(404).json({ message: 'Worker not found with this email.' });
    }

    const complaint = await Complaint.findById(req.params.id);
    if (!complaint) {
      return res.status(404).json({ message: 'Complaint not found.' });
    }

    complaint.assigned_worker_id = worker._id;
    complaint.assigned_at = new Date();
    await complaint.save();

    return res.status(200).json({
      message: 'Worker assigned successfully!',
      complaint,
    });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

// DELETE /api/admin/complaints/:id
const deleteComplaint = async (req, res) => {
  try {
    const complaint = await Complaint.findByIdAndDelete(req.params.id);
    if (!complaint) {
      return res.status(404).json({ message: 'Complaint not found.' });
    }

    // Optionally delete feedback
    await Feedback.deleteMany({ complaint_id: req.params.id });

    return res.status(200).json({ message: 'Complaint deleted successfully.' });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

// POST /api/admin/workers
const storeWorker = async (req, res) => {
  try {
    const { name, email, password } = req.body;

    if (!name || !email || !password) {
      return res.status(400).json({ message: 'Name, email, and password are required.' });
    }

    if (password.length < 6) {
      return res.status(400).json({ message: 'Password must be at least 6 characters.' });
    }

    const existingUser = await User.findOne({ email: email.toLowerCase() });
    if (existingUser) {
      return res.status(400).json({ message: 'Email already exists!' });
    }

    const salt = await bcrypt.genSalt(10);
    const hashedPassword = await bcrypt.hash(password, salt);

    const worker = await User.create({
      name,
      email: email.toLowerCase(),
      password: hashedPassword,
      role: 'worker',
    });

    return res.status(201).json({
      message: 'Worker created successfully',
      worker: {
        id: worker._id,
        name: worker.name,
        email: worker.email,
        role: worker.role,
      },
    });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

module.exports = {
  getDashboard,
  assignWorker,
  deleteComplaint,
  storeWorker,
};
