const mongoose = require('mongoose');

const complaintSchema = new mongoose.Schema(
  {
    short_id: {
      type: String,
      required: true,
      unique: true,
      trim: true,
    },
    user_id: {
      type: mongoose.Schema.Types.ObjectId,
      ref: 'User',
      required: true,
    },
    assigned_worker_id: {
      type: mongoose.Schema.Types.ObjectId,
      ref: 'User',
      default: null,
    },
    type: {
      type: String,
      enum: ['dry', 'wet', 'hazardous', 'e-waste', 'medical'],
      required: true,
    },
    location: {
      type: String,
      required: true,
    },
    description: {
      type: String,
      required: true,
    },
    image: {
      type: String,
      default: null,
    },
    video: {
      type: String,
      default: null,
    },
    time_slot: {
      type: String,
      default: null,
    },
    phone: {
      type: String,
      default: null,
    },
    anonymous: {
      type: Boolean,
      default: false,
    },
    priority: {
      type: String,
      enum: ['High', 'Medium', 'Low'],
      default: 'Medium',
    },
    status: {
      type: String,
      enum: ['Pending', 'In Progress', 'Completed'],
      default: 'Pending',
    },
    proof_image: {
      type: String,
      default: null,
    },
    assigned_at: {
      type: Date,
      default: null,
    },
    started_at: {
      type: Date,
      default: null,
    },
    resolved_at: {
      type: Date,
      default: null,
    },
  },
  {
    timestamps: true,
    toJSON: {
      virtuals: true,
      transform: function (doc, ret) {
        ret.id = ret._id.toString();
        delete ret._id;
        delete ret.__v;
        return ret;
      },
    },
    toObject: { virtuals: true },
  }
);

complaintSchema.virtual('user', {
  ref: 'User',
  localField: 'user_id',
  foreignField: '_id',
  justOne: true,
});

complaintSchema.virtual('assignedWorker', {
  ref: 'User',
  localField: 'assigned_worker_id',
  foreignField: '_id',
  justOne: true,
});

complaintSchema.virtual('feedback', {
  ref: 'Feedback',
  localField: '_id',
  foreignField: 'complaint_id',
  justOne: true,
});

// Getter for worker email string (matches Eloquent's getWorkerAttribute)
complaintSchema.virtual('worker').get(function () {
  return this.assignedWorker ? this.assignedWorker.email : null;
});

module.exports = mongoose.model('Complaint', complaintSchema);
