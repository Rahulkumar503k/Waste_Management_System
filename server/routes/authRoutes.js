const express = require('express');
const router = express.Router();
const { signup, login, staffLogin, getMe } = require('../controllers/authController');
const { verifyToken } = require('../middleware/auth');

router.post('/signup', signup);
router.post('/login', login);
router.post('/staff-login', staffLogin);
router.get('/me', verifyToken, getMe);

module.exports = router;
