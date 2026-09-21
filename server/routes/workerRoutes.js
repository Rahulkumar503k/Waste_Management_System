const express = require('express');
const router = express.Router();
const {
  getDashboard,
  acceptTask,
  startTask,
  markCompleted,
} = require('../controllers/workerController');
const { verifyToken, authorizeRoles } = require('../middleware/auth');
const upload = require('../middleware/upload');

router.use(verifyToken);
router.use(authorizeRoles('worker'));

router.get('/dashboard', getDashboard);
router.post('/accept/:id', acceptTask);
router.post('/start/:id', startTask);
router.post('/complete/:id', upload.single('proof_image'), markCompleted);

module.exports = router;
