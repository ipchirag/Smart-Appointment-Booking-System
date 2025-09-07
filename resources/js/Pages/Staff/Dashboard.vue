<template>
  <div style="min-height: 100vh; background-color: #f9fafb;">
    <!-- Navigation -->
    <nav style="background-color: #ffffff; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
      <div style="max-width: 80rem; margin-left: auto; margin-right: auto; padding-left: 1rem; padding-right: 1rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; } @media (min-width: 1024px) { padding-left: 2rem; padding-right: 2rem; };">
        <div style="display: flex; justify-content: space-between; height: 4rem;">
          <div style="display: flex; align-items: center;">
            <h1 style="font-size: 1.5rem; line-height: 2rem; font-weight: 700; color: #1f2937;">Staff Dashboard</h1>
          </div>
          <div style="display: flex; align-items: center; gap: 1rem;">
            <span style="color: #4b5563;">Welcome, Staff</span>
            <form @submit.prevent="logout" method="post">
              <button
                type="submit"
                style="background-color: #dc2626; color: #ffffff; padding-left: 1rem; padding-right: 1rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-radius: 0.375rem; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500;"
              >
                Logout
              </button>
            </form>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <div style="max-width: 80rem; margin-left: auto; margin-right: auto; padding-top: 1.5rem; padding-bottom: 1.5rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; } @media (min-width: 1024px) { padding-left: 2rem; padding-right: 2rem; };">
      <!-- Today's Appointments -->
      <div style="margin-bottom: 2rem;">
        <div style="background-color: #ffffff; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); border-radius: 0.5rem;">
          <div style="padding-left: 1rem; padding-right: 1rem; padding-top: 1.25rem; padding-bottom: 1.25rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; };">
            <h3 style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937; margin-bottom: 1rem;">Today's Appointments</h3>
            <div v-if="today_appointments.length === 0" style="text-align: center; padding-top: 2rem; padding-bottom: 2rem;">
              <svg style="margin-left: auto; margin-right: auto; height: 3rem; width: 3rem; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <h3 style="margin-top: 0.5rem; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #1f2937;">No appointments today</h3>
              <p style="margin-top: 0.25rem; font-size: 0.875rem; line-height: 1.25rem; color: #6b7280;">You have a free day!</p>
            </div>
            <div v-else style="gap: 1rem; display: flex; flex-direction: column;">
              <div v-for="appointment in today_appointments" :key="appointment.id" 
                   style="border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 1rem; background-color: #ffffff;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                  <div style="flex: 1 1 0%;">
                    <h4 style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937;">{{ appointment.customer_name }}</h4>
                    <p style="font-size: 0.875rem; line-height: 1.25rem; color: #4b5563;">{{ appointment.customer_email }}</p>
                    <p v-if="appointment.customer_phone" style="font-size: 0.875rem; line-height: 1.25rem; color: #4b5563;">{{ appointment.customer_phone }}</p>
                  </div>
                  <div style="text-align: right;">
                    <p style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 600; color: #1f2937;">
                      {{ formatTime(appointment.start_time) }} - {{ formatTime(appointment.end_time) }}
                    </p>
                    <span style="display: inline-flex; padding-left: 0.5rem; padding-right: 0.5rem; padding-top: 0.25rem; padding-bottom: 0.25rem; font-size: 0.75rem; line-height: 1rem; font-weight: 600; border-radius: 9999px;"
                          :style="getStatusClass(appointment.status)">
                      {{ appointment.status }}
                    </span>
                  </div>
                </div>
                <div v-if="appointment.notes" style="margin-top: 0.5rem;">
                  <p style="font-size: 0.875rem; line-height: 1.25rem; color: #4b5563;">{{ appointment.notes }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Upcoming Appointments -->
      <div style="background-color: #ffffff; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); border-radius: 0.5rem;">
        <div style="padding-left: 1rem; padding-right: 1rem; padding-top: 1.25rem; padding-bottom: 1.25rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; };">
          <h3 style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937; margin-bottom: 1rem;">Upcoming Appointments</h3>
          <div v-if="upcoming_appointments.length === 0" style="text-align: center; padding-top: 2rem; padding-bottom: 2rem;">
            <svg style="margin-left: auto; margin-right: auto; height: 3rem; width: 3rem; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <h3 style="margin-top: 0.5rem; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #1f2937;">No upcoming appointments</h3>
            <p style="margin-top: 0.25rem; font-size: 0.875rem; line-height: 1.25rem; color: #6b7280;">Check back later for new bookings.</p>
          </div>
          <div v-else style="overflow-x: auto;">
            <table style="min-width: 100%; divide-y: 1px solid #e5e7eb;">
              <thead style="background-color: #f9fafb;">
                <tr>
                  <th style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 0.75rem; padding-bottom: 0.75rem; text-align: left; font-size: 0.75rem; line-height: 1rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Customer</th>
                  <th style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 0.75rem; padding-bottom: 0.75rem; text-align: left; font-size: 0.75rem; line-height: 1rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Date</th>
                  <th style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 0.75rem; padding-bottom: 0.75rem; text-align: left; font-size: 0.75rem; line-height: 1rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Time</th>
                  <th style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 0.75rem; padding-bottom: 0.75rem; text-align: left; font-size: 0.75rem; line-height: 1rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                </tr>
              </thead>
              <tbody style="background-color: #ffffff; divide-y: 1px solid #e5e7eb;">
                <tr v-for="appointment in upcoming_appointments" :key="appointment.id">
                  <td style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 1rem; padding-bottom: 1rem; white-space: nowrap;">
                    <div style="font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #1f2937;">{{ appointment.customer_name }}</div>
                    <div style="font-size: 0.875rem; line-height: 1.25rem; color: #6b7280;">{{ appointment.customer_email }}</div>
                  </td>
                  <td style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 1rem; padding-bottom: 1rem; white-space: nowrap; font-size: 0.875rem; line-height: 1.25rem; color: #1f2937;">
                    {{ formatDate(appointment.appointment_date) }}
                  </td>
                  <td style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 1rem; padding-bottom: 1rem; white-space: nowrap; font-size: 0.875rem; line-height: 1.25rem; color: #1f2937;">
                    {{ formatTime(appointment.start_time) }} - {{ formatTime(appointment.end_time) }}
                  </td>
                  <td style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 1rem; padding-bottom: 1rem; white-space: nowrap;">
                    <span style="display: inline-flex; padding-left: 0.5rem; padding-right: 0.5rem; padding-top: 0.25rem; padding-bottom: 0.25rem; font-size: 0.75rem; line-height: 1rem; font-weight: 600; border-radius: 9999px;"
                          :style="getStatusClass(appointment.status)">
                      {{ appointment.status }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import { route } from 'ziggy-js'

defineProps({
  today_appointments: Array,
  upcoming_appointments: Array,
})

const form = useForm({})

const logout = () => {
  form.post(route('logout'))
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString()
}

const formatTime = (time) => {
  return new Date(`2000-01-01T${time}`).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
}

const getStatusClass = (status) => {
  const classes = {
    pending: 'background-color: #fef3c7; color: #b45309;',
    confirmed: 'background-color: #dcfce7; color: #166534;',
    cancelled: 'background-color: #fee2e2; color: #991b1b;',
    completed: 'background-color: #dbeafe; color: #1e40af;',
  }
  return classes[status] || 'background-color: #e5e7eb; color: #4b5563;'
}
</script>