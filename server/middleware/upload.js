const multer = require('multer');
const path = require('path');
const fs = require('fs');

const uploadsBaseDir = path.join(__dirname, '../uploads');

// Ensure destination directories exist
const dirs = ['complaints', 'complaints_video', 'proofs'];
dirs.forEach((dir) => {
  const fullPath = path.join(uploadsBaseDir, dir);
  if (!fs.existsSync(fullPath)) {
    fs.mkdirSync(fullPath, { recursive: true });
  }
});

const storage = multer.diskStorage({
  destination: (req, file, cb) => {
    let folder = 'complaints';
    if (file.fieldname === 'video') {
      folder = 'complaints_video';
    } else if (file.fieldname === 'proof_image') {
      folder = 'proofs';
    }
    cb(null, path.join(uploadsBaseDir, folder));
  },
  filename: (req, file, cb) => {
    const uniqueSuffix = Date.now() + '-' + Math.round(Math.random() * 1e9);
    const ext = path.extname(file.originalname);
    cb(null, `${file.fieldname}-${uniqueSuffix}${ext}`);
  },
});

const upload = multer({
  storage,
  limits: { fileSize: 10 * 1024 * 1024 }, // 10MB limit
});

module.exports = upload;
