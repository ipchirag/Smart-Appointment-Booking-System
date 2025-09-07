<template>
  <div style="min-height: 100vh; background-image: linear-gradient(to bottom right, #eff6ff, #e0e7ff);">
    <!-- Navigation -->
    <nav style="background-color: #ffffff; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
      <div style="max-width: 80rem; margin-left: auto; margin-right: auto; padding-left: 1rem; padding-right: 1rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; } @media (min-width: 1024px) { padding-left: 2rem; padding-right: 2rem; };">
        <div style="display: flex; justify-content: space-between; height: 4rem;">
          <div style="display: flex; align-items: center;">
            <h1 style="font-size: 1.5rem; line-height: 2rem; font-weight: 700; color: #1f2937;">Appointment Booking System</h1>
          </div>
          <div style="display: flex; align-items: center; gap: 1rem;">
            <Link
              :href="route('login')"
              style="color: #4b5563; text-decoration: none; padding-left: 0.75rem; padding-right: 0.75rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-radius: 0.375rem; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500;"
            >
              Login
            </Link>
            <Link
              :href="route('register')"
              style="background-color: #2563eb; color: #ffffff; padding-left: 1rem; padding-right: 1rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-radius: 0.375rem; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500;"
            >
              Register
            </Link>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <div style="max-width: 80rem; margin-left: auto; margin-right: auto; padding-left: 1rem; padding-right: 1rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; } @media (min-width: 1024px) { padding-left: 2rem; padding-right: 2rem; }; padding-top: 5rem; padding-bottom: 5rem;">
      <div style="text-align: center;">
        <h1 style="font-size: 2.25rem; line-height: 2.5rem; @media (min-width: 768px) { font-size: 3.75rem; line-height: 1; }; font-weight: 700; color: #1f2937; margin-bottom: 1.5rem;">
          Smart Appointment Booking
        </h1>
        <p style="font-size: 1.25rem; line-height: 1.75rem; color: #4b5563; margin-bottom: 2rem; max-width: 42rem; margin-left: auto; margin-right: auto;">
          Streamline your business with our comprehensive appointment booking system. 
          Manage schedules, staff, and customers all in one place.
        </p>
        <div style="display: flex; flex-direction: column; @media (min-width: 640px) { flex-direction: row; }; gap: 1rem; justify-content: center;">
          <Link
            :href="route('register')"
            style="background-color: #2563eb; color: #ffffff; padding-left: 2rem; padding-right: 2rem; padding-top: 0.75rem; padding-bottom: 0.75rem; border-radius: 0.5rem; font-size: 1.125rem; line-height: 1.75rem; font-weight: 500;"
          >
            Get Started
          </Link>
          <Link
            :href="route('login')"
            style="border: 1px solid #2563eb; color: #2563eb; padding-left: 2rem; padding-right: 2rem; padding-top: 0.75rem; padding-bottom: 0.75rem; border-radius: 0.5rem; font-size: 1.125rem; line-height: 1.75rem; font-weight: 500;"
          >
            Sign In
          </Link>
        </div>
      </div>
    </div>

    <!-- Features Section -->
    <div style="background-color: #ffffff; padding-top: 5rem; padding-bottom: 5rem;">
      <div style="max-width: 80rem; margin-left: auto; margin-right: auto; padding-left: 1rem; padding-right: 1rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; } @media (min-width: 1024px) { padding-left: 2rem; padding-right: 2rem; };">
        <div style="text-align: center; margin-bottom: 4rem;">
          <h2 style="font-size: 1.875rem; line-height: 2.25rem; font-weight: 700; color: #1f2937; margin-bottom: 1rem;">Key Features</h2>
          <p style="font-size: 1.125rem; line-height: 1.75rem; color: #4b5563;">Everything you need to manage appointments efficiently</p>
        </div>
        
        <div style="display: grid; @media (min-width: 768px) { grid-template-columns: repeat(2, minmax(0, 1fr)); }; @media (min-width: 1024px) { grid-template-columns: repeat(3, minmax(0, 1fr)); }; gap: 2rem;">
          <div style="text-align: center; padding: 1.5rem;">
            <div style="background-color: #dbeafe; width: 4rem; height: 4rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin-left: auto; margin-right: auto; margin-bottom: 1rem;">
              <svg style="width: 2rem; height: 2rem; color: #2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <h3 style="font-size: 1.25rem; line-height: 1.75rem; font-weight: 600; color: #1f2937; margin-bottom: 0.5rem;">Smart Scheduling</h3>
            <p style="color: #4b5563;">Automated availability management with real-time slot updates</p>
          </div>

          <div style="text-align: center; padding: 1.5rem;">
            <div style="background-color: #dcfce7; width: 4rem; height: 4rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin-left: auto; margin-right: auto; margin-bottom: 1rem;">
              <svg style="width: 2rem; height: 2rem; color: #16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
            <h3 style="font-size: 1.25rem; line-height: 1.75rem; font-weight: 600; color: #1f2937; margin-bottom: 0.5rem;">Role-Based Access</h3>
            <p style="color: #4b5563;">Separate dashboards for admins, staff, and customers</p>
          </div>

          <div style="text-align: center; padding: 1.5rem;">
            <div style="background-color: #ede9fe; width: 4rem; height: 4rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin-left: auto; margin-right: auto; margin-bottom: 1rem;">
              <svg style="width: 2rem; height: 2rem; color: #7c3aed;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </div>
            <h3 style="font-size: 1.25rem; line-height: 1.75rem; font-weight: 600; color: #1f2937; margin-bottom: 0.5rem;">Email Notifications</h3>
            <p style="color: #4b5563;">Automatic confirmations and reminders for all parties</p>
          </div>

          <div style="text-align: center; padding: 1.5rem;">
            <div style="background-color: #fef3c7; width: 4rem; height: 4rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin-left: auto; margin-right: auto; margin-bottom: 1rem;">
              <svg style="width: 2rem; height: 2rem; color: #d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
              </svg>
            </div>
            <h3 style="font-size: 1.25rem; line-height: 1.75rem; font-weight: 600; color: #1f2937; margin-bottom: 0.5rem;">Analytics Dashboard</h3>
            <p style="color: #4b5563;">Comprehensive insights into your appointment data</p>
          </div>

          <div style="text-align: center; padding: 1.5rem;">
            <div style="background-color: #fee2e2; width: 4rem; height: 4rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin-left: auto; margin-right: auto; margin-bottom: 1rem;">
              <svg style="width: 2rem; height: 2rem; color: #ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 style="font-size: 1.25rem; line-height: 1.75rem; font-weight: 600; color: #1f2937; margin-bottom: 0.5rem;">Holiday Management</h3>
            <p style="color: #4b5563;">Block off dates and manage recurring holidays</p>
          </div>

          <div style="text-align: center; padding: 1.5rem;">
            <div style="background-color: #e0e7ff; width: 4rem; height: 4rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin-left: auto; margin-right: auto; margin-bottom: 1rem;">
              <svg style="width: 2rem; height: 2rem; color: #4f46e5;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
            </div>
            <h3 style="font-size: 1.25rem; line-height: 1.75rem; font-weight: 600; color: #1f2937; margin-bottom: 0.5rem;">Easy to Use</h3>
            <p style="color: #4b5563;">Intuitive interface designed for all skill levels</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer style="background-color: #1f2937; color: #ffffff; padding-top: 3rem; padding-bottom: 3rem;">
      <div style="max-width: 80rem; margin-left: auto; margin-right: auto; padding-left: 1rem; padding-right: 1rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; } @media (min-width: 1024px) { padding-left: 2rem; padding-right: 2rem; }; text-align: center;">
        <p>&copy; 2024 Appointment Booking System. Built with Laravel, Vue 3, and Inertia.js</p>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
</script>