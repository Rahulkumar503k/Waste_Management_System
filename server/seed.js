require('dotenv').config();
const mongoose = require('mongoose');
const bcrypt = require('bcryptjs');
const User = require('./models/User');

const seedDB = async () => {
  try {
    const mongoURI = process.env.MONGODB_URI;
    if (!mongoURI) {
      throw new Error('MONGODB_URI is not defined in environment variables.');
    }
    await mongoose.connect(mongoURI);
    console.log('MongoDB connected for seeding...');

    // Clear existing users if desired, or check if exist
    const defaultUsers = [
      {
        name: 'Admin User',
        email: 'admin@admin.com',
        password: 'admin123',
        role: 'admin',
      },
      {
        name: 'Rahul Admin',
        email: 'rahul@admin.com',
        password: 'admin',
        role: 'admin',
      },
      {
        name: 'Worker User',
        email: 'worker@worker.com',
        password: 'worker123',
        role: 'worker',
      },
      {
        name: 'General User',
        email: 'user@user.com',
        password: 'password',
        role: 'user',
      },
    ];

    for (const u of defaultUsers) {
      const existing = await User.findOne({ email: u.email });
      if (!existing) {
        const hashedPassword = await bcrypt.hash(u.password, 10);
        await User.create({
          name: u.name,
          email: u.email,
          password: hashedPassword,
          role: u.role,
        });
        console.log(`Created user: ${u.email} (${u.role})`);
      } else {
        console.log(`User already exists: ${u.email}`);
      }
    }

    console.log('Seeding completed successfully!');
    process.exit(0);
  } catch (err) {
    console.error('Seeding error:', err);
    process.exit(1);
  }
};

seedDB();
