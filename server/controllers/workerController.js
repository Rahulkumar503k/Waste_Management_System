const Complaint = require('../models/Complaint');
const User = require('../models/User');

// GET /api/worker/dashboard
const getDashboard = async (req, res) => {
  try {
    const workerId = req.user._id;
    const workerEmail = req.user.email;

    // Worker can see unassigned or complaints assigned to them
    const assignedComplaints = await Complaint.find({
      $or: [{ assigned_worker_id: null }, { assigned_worker_id: workerId }],
    })
      .populate('user', 'name email')
      .populate('assignedWorker', 'name email role')
      .populate('feedback')
      .sort({ createdAt: -1 });

    const myAssigned = assignedComplaints.filter(
      (c) => c.assigned_worker_id && c.assigned_worker_id.toString() === workerId.toString()
    );

    const totalCount = myAssigned.length;
    const pendingCount = myAssigned.filter((c) => c.status === 'Pending').length;
    const inProgressCount = myAssigned.filter((c) => c.status === 'In Progress').length;
    const completedCount = myAssigned.filter((c) => c.status === 'Completed').length;
    const completionRate = totalCount > 0 ? Math.round((completedCount / totalCount) * 100) : 0;

    // Leaderboard
    const allCompleted = await Complaint.find({
      status: 'Completed',
      assigned_worker_id: { $ne: null },
    }).populate('assignedWorker', 'email');

    const leaderboardMap = {};
    allCompleted.forEach((c) => {
      if (c.assignedWorker && c.assignedWorker.email) {
        const em = c.assignedWorker.email;
        leaderboardMap[em] = (leaderboardMap[em] || 0) + 1;
      }
    });

    const leaderboard = Object.keys(leaderboardMap)
      .map((em) => ({
        email: em,
        completed: leaderboardMap[em],
      }))
      .sort((a, b) => b.completed - a.completed);

    const topWorker = leaderboard.length > 0 ? leaderboard[0].email : null;
    const isTopPerformer = topWorker === workerEmail && completedCount > 0;

    // Notifications
    let notifications = [];
    const recentMyComplaints = await Complaint.find({ assigned_worker_id: workerId })
      .sort({ updatedAt: -1 })
      .limit(15);

    recentMyComplaints.forEach((c) => {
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
      assignedComplaints,
      totalCount,
      pendingCount,
      inProgressCount,
      completedCount,
      completionRate,
      isTopPerformer,
      leaderboard,
      notifications,
    });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

// POST /api/worker/accept/:id
const acceptTask = async (req, res) => {
  try {
    const complaint = await Complaint.findById(req.params.id);

    if (!complaint) {
      return res.status(404).json({ message: 'Task not found.' });
    }

    if (complaint.assigned_worker_id != null) {
      return res.status(400).json({ message: 'Task is already assigned.' });
    }

    complaint.assigned_worker_id = req.user._id;
    complaint.assigned_at = new Date();
    await complaint.save();

    return res.status(200).json({
      message: 'Task successfully accepted!',
      complaint,
    });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

// POST /api/worker/start/:id
const startTask = async (req, res) => {
  try {
    const complaint = await Complaint.findOne({
      _id: req.params.id,
      assigned_worker_id: req.user._id,
      status: 'Pending',
    });

    if (!complaint) {
      return res.status(400).json({ message: 'Task cannot be started or is not assigned to you.' });
    }

    complaint.status = 'In Progress';
    complaint.started_at = new Date();
    await complaint.save();

    return res.status(200).json({
      message: 'Task progress started!',
      complaint,
    });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

// POST /api/worker/complete/:id
const markCompleted = async (req, res) => {
  try {
    const complaint = await Complaint.findOne({
      _id: req.params.id,
      assigned_worker_id: req.user._id,
    });

    if (!complaint) {
      return res.status(400).json({ message: 'Task not found or not assigned to you.' });
    }

    let proofPath = null;
    if (req.file) {
      proofPath = 'proofs/' + req.file.filename;
    }

    complaint.status = 'Completed';
    complaint.resolved_at = new Date();
    if (proofPath) {
      complaint.proof_image = proofPath;
    }

    await complaint.save();

    return res.status(200).json({
      message: 'Task marked as completed!',
      complaint,
    });
  } catch (error) {
    return res.status(500).json({ message: error.message });
  }
};

module.exports = {
  getDashboard,
  acceptTask,
  startTask,
  markCompleted,
};
