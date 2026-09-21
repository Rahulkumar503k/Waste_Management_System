const express = require('express');
const router = express.Router();
const {
  getDashboard,
  storeComplaint,
  getComplaintById,
  updateComplaint,
  cancelComplaint,
  submitFeedback,
} = require('../controllers/complaintController');
const { verifyToken, authorizeRoles } = require('../middleware/auth');
const upload = require('../middleware/upload');

router.use(verifyToken);
router.use(authorizeRoles('user'));

router.get('/user/dashboard', getDashboard);
router.post(
  '/',
  upload.fields([
    { name: 'image', maxCount: 1 },
    { name: 'video', maxCount: 1 },
  ]),
  storeComplaint
);
router.get('/:id', getComplaintById);
router.put('/:id', upload.fields([{ name: 'image', maxCount: 1 }]), updateComplaint);
router.delete('/:id/cancel', cancelComplaint);
router.post('/:id/feedback', submitFeedback);

module.exports = router;
