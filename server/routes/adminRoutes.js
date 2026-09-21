const express = require('express');
const router = express.Router();
const {
  getDashboard,
  assignWorker,
  deleteComplaint,
  storeWorker,
} = require('../controllers/adminController');
const { verifyToken, authorizeRoles } = require('../middleware/auth');

router.use(verifyToken);
router.use(authorizeRoles('admin'));

router.get('/dashboard', getDashboard);
router.post('/assign/:id', assignWorker);
router.delete('/complaints/:id', deleteComplaint);
router.post('/workers', storeWorker);

module.exports = router;
