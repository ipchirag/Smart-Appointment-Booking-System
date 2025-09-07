<template>
  <div style="min-height: 100vh; background-color: #f9fafb;">
    <!-- Navigation -->
    <nav style="background-color: #ffffff; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
      <div style="max-width: 80rem; margin-left: auto; margin-right: auto; padding-left: 1rem; padding-right: 1rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; } @media (min-width: 1024px) { padding-left: 2rem; padding-right: 2rem; };">
        <div style="display: flex; justify-content: space-between; height: 4rem;">
          <div style="display: flex; align-items: center;">
            <h1 style="font-size: 1.5rem; line-height: 2rem; font-weight: 700; color: #1f2937;">Admin Dashboard</h1>
          </div>
          <div style="display: flex; align-items: center; gap: 1rem;">
            <span style="color: #4b5563;">Welcome, Admin</span>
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
      <!-- Stats Grid -->
      <div style="display: grid; grid-template-columns: repeat(1, minmax(0, 1fr)); @media (min-width: 768px) { grid-template-columns: repeat(2, minmax(0, 1fr)); }; @media (min-width: 1024px) { grid-template-columns: repeat(3, minmax(0, 1fr)); }; gap: 1.5rem; margin-bottom: 2rem;">
        <div style="background-color: #ffffff; overflow: hidden; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); border-radius: 0.5rem;">
          <div style="padding: 1.25rem;">
            <div style="display: flex; align-items: center;">
              <div style="flex-shrink: 0;">
                <div style="width: 2rem; height: 2rem; background-color: #3b82f6; border-radius: 0.375rem; display: flex; align-items: center; justify-content: center;">
                  <svg style="width: 1.25rem; height: 1.25rem; color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
              </div>
              <div style="margin-left: 1.25rem; width: 0; flex: 1 1 0%;">
                <dl>
                  <dt style="font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #6b7280; white-space: nowrap;">Total Appointments</dt>
                  <dd style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937;">{{ stats.total_appointments }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div style="background-color: #ffffff; overflow: hidden; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); border-radius: 0.5rem;">
          <div style="padding: 1.25rem;">
            <div style="display: flex; align-items: center;">
              <div style="flex-shrink: 0;">
                <div style="width: 2rem; height: 2rem; background-color: #f59e0b; border-radius: 0.375rem; display: flex; align-items: center; justify-content: center;">
                  <svg style="width: 1.25rem; height: 1.25rem; color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
              <div style="margin-left: 1.25rem; width: 0; flex: 1 1 0%;">
                <dl>
                  <dt style="font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #6b7280; white-space: nowrap;">Pending Appointments</dt>
                  <dd style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937;">{{ stats.pending_appointments }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div style="background-color: #ffffff; overflow: hidden; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); border-radius: 0.5rem;">
          <div style="padding: 1.25rem;">
            <div style="display: flex; align-items: center;">
              <div style="flex-shrink: 0;">
                <div style="width: 2rem; height: 2rem; background-color: #22c55e; border-radius: 0.375rem; display: flex; align-items: center; justify-content: center;">
                  <svg style="width: 1.25rem; height: 1.25rem; color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
              <div style="margin-left: 1.25rem; width: 0; flex: 1 1 0%;">
                <dl>
                  <dt style="font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #6b7280; white-space: nowrap;">Confirmed Appointments</dt>
                  <dd style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937;">{{ stats.confirmed_appointments }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div style="background-color: #ffffff; overflow: hidden; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); border-radius: 0.5rem;">
          <div style="padding: 1.25rem;">
            <div style="display: flex; align-items: center;">
              <div style="flex-shrink: 0;">
                <div style="width: 2rem; height: 2rem; background-color: #ef4444; border-radius: 0.375rem; display: flex; align-items: center; justify-content: center;">
                  <svg style="width: 1.25rem; height: 1.25rem; color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </div>
              </div>
              <div style="margin-left: 1.25rem; width: 0; flex: 1 1 0%;">
                <dl>
                  <dt style="font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #6b7280; white-space: nowrap;">Cancelled Appointments</dt>
                  <dd style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937;">{{ stats.cancelled_appointments }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div style="background-color: #ffffff; overflow: hidden; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); border-radius: 0.5rem;">
          <div style="padding: 1.25rem;">
            <div style="display: flex; align-items: center;">
              <div style="flex-shrink: 0;">
                <div style="width: 2rem; height: 2rem; background-color: #a855f7; border-radius: 0.375rem; display: flex; align-items: center; justify-content: center;">
                  <svg style="width: 1.25rem; height: 1.25rem; color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                </div>
              </div>
              <div style="margin-left: 1.25rem; width: 0; flex: 1 1 0%;">
                <dl>
                  <dt style="font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #6b7280; white-space: nowrap;">Total Customers</dt>
                  <dd style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937;">{{ stats.total_customers }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div style="background-color: #ffffff; overflow: hidden; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); border-radius: 0.5rem;">
          <div style="padding: 1.25rem;">
            <div style="display: flex; align-items: center;">
              <div style="flex-shrink: 0;">
                <div style="width: 2rem; height: 2rem; background-color: #6366f1; border-radius: 0.375rem; display: flex; align-items: center; justify-content: center;">
                  <svg style="width: 1.25rem; height: 1.25rem; color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6" />
                  </svg>
                </div>
              </div>
              <div style="margin-left: 1.25rem; width: 0; flex: 1 1 0%;">
                <dl>
                  <dt style="font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #6b7280; white-space: nowrap;">Total Staff</dt>
                  <dd style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937;">{{ stats.total_staff }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Appointments -->
      <div style="background-color: #ffffff; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); border-radius: 0.5rem;">
        <div style="padding-left: 1rem; padding-right: 1rem; padding-top: 1.25rem; padding-bottom: 1.25rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; };">
          <h3 style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937; margin-bottom: 1rem;">Recent Appointments</h3>
          <div style="overflow-x: auto;">
            <table style="min-width: 100%; divide-y: 1px solid #e5e7eb;">
              <thead style="background-color: #f9fafb;">
                <tr>
                  <th style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 0.75rem; padding-bottom: 0.75rem; text-align: left; font-size: 0.75rem; line-height: 1rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Customer</th>
                  <th style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 0.75rem; padding-bottom: 0.75rem; text-align: left; font-size: 0.75rem; line-height: 1rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Date & Time</th>
                  <th style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 0.75rem; padding-bottom: 0.75rem; text-align: left; font-size: 0.75rem; line-height: 1rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Staff</th>
                  <th style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 0.75rem; padding-bottom: 0.75rem; text-align: left; font-size: 0.75rem; line-height: 1rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                </tr>
              </thead>
              <tbody style="background-color: #ffffff; divide-y: 1px solid #e5e7eb;">
                <tr v-for="appointment in recent_appointments" :key="appointment.id">
                  <td style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 1rem; padding-bottom: 1rem; white-space: nowrap;">
                    <div style="font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #1f2937;">{{ appointment.customer_name }}</div>
                    <div style="font-size: 0.875rem; line-height: 1.25rem; color: #6b7280;">{{ appointment.customer_email }}</div>
                  </td>
                  <td style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 1rem; padding-bottom: 1rem; white-space: nowrap;">
                    <div style="font-size: 0.875rem; line-height: 1.25rem; color: #1f2937;">{{ formatDate(appointment.appointment_date) }}</div>
                    <div style="font-size: 0.875rem; line-height: 1.25rem; color: #6b7280;">{{ formatTime(appointment.start_time) }} - {{ formatTime(appointment.end_time) }}</div>
                  </td>
                  <td style="padding-left: 1.5rem; padding-right: 1.5rem; padding-top: 1rem; padding-bottom: 1rem; white-space: nowrap; font-size: 0.875rem; line-height: 1.25rem; color: #1f2937;">
                    {{ appointment.staff ? appointment.staff.name : 'Unassigned' }}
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
  stats: Object,
  recent_appointments: Array,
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