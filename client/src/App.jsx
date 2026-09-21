import React from 'react';
import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom';

import { AuthProvider } from './context/AuthContext';
import { ThemeProvider } from './context/ThemeContext';
import ProtectedRoute from './components/ProtectedRoute';

import LandingPage from './pages/LandingPage';
import LoginPage from './pages/LoginPage';
import StaffLoginPage from './pages/StaffLoginPage';
import UserDashboardPage from './pages/UserDashboardPage';
import AwarenessPage from './pages/AwarenessPage';
import CreateComplaintPage from './pages/CreateComplaintPage';
import EditComplaintPage from './pages/EditComplaintPage';
import AdminDashboardPage from './pages/AdminDashboardPage';
import CreateWorkerPage from './pages/CreateWorkerPage';
import WorkerDashboardPage from './pages/WorkerDashboardPage';

function App() {
  return (
    <AuthProvider>
      <ThemeProvider>
        <Router>
          <Routes>
            {/* Public Routes */}
            <Route path="/" element={<LandingPage />} />
            <Route path="/login" element={<LoginPage />} />
            <Route path="/staff-login" element={<StaffLoginPage />} />

            {/* User Protected Routes */}
            <Route
              path="/user/dashboard"
              element={
                <ProtectedRoute allowedRoles={['user']}>
                  <UserDashboardPage />
                </ProtectedRoute>
              }
            />
            <Route
              path="/awareness"
              element={
                <ProtectedRoute allowedRoles={['user']}>
                  <AwarenessPage />
                </ProtectedRoute>
              }
            />
            <Route
              path="/complaints/create"
              element={
                <ProtectedRoute allowedRoles={['user']}>
                  <CreateComplaintPage />
                </ProtectedRoute>
              }
            />
            <Route
              path="/complaints/edit/:id"
              element={
                <ProtectedRoute allowedRoles={['user']}>
                  <EditComplaintPage />
                </ProtectedRoute>
              }
            />

            {/* Admin Protected Routes */}
            <Route
              path="/admin/dashboard"
              element={
                <ProtectedRoute allowedRoles={['admin']}>
                  <AdminDashboardPage />
                </ProtectedRoute>
              }
            />
            <Route
              path="/admin/workers/create"
              element={
                <ProtectedRoute allowedRoles={['admin']}>
                  <CreateWorkerPage />
                </ProtectedRoute>
              }
            />

            {/* Worker Protected Routes */}
            <Route
              path="/worker/dashboard"
              element={
                <ProtectedRoute allowedRoles={['worker']}>
                  <WorkerDashboardPage />
                </ProtectedRoute>
              }
            />

            {/* Catch All */}
            <Route path="*" element={<Navigate to="/" replace />} />
          </Routes>
        </Router>
      </ThemeProvider>
    </AuthProvider>
  );
}

export default App;
