<template>
  <div style="min-height: 100vh; background-color: #f9fafb;">
    <!-- Navigation -->
    <nav style="background-color: #ffffff; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
      <div style="max-width: 80rem; margin-left: auto; margin-right: auto; padding-left: 1rem; padding-right: 1rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; } @media (min-width: 1024px) { padding-left: 2rem; padding-right: 2rem; };">
        <div style="display: flex; justify-content: space-between; height: 4rem;">
          <div style="display: flex; align-items: center;">
            <h1 style="font-size: 1.5rem; line-height: 2rem; font-weight: 700; color: #1f2937;">My Appointments</h1>
          </div>
          <div style="display: flex; align-items: center; gap: 1rem;">
            <button style="background-color: #2563eb; color: #ffffff; padding-left: 1rem; padding-right: 1rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-radius: 0.375rem; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500;">
              Book New Appointment
            </button>
            <span style="color: #4b5563;">Welcome, Customer</span>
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
      <!-- Appointments List -->
      <div style="background-color: #ffffff; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); border-radius: 0.5rem;">
        <div style="padding-left: 1rem; padding-right: 1rem; padding-top: 1.25rem; padding-bottom: 1.25rem; @media (min-width: 640px) { padding-left: 1.5rem; padding-right: 1.5rem; };">
          <h3 style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937; margin-bottom: 1rem;">Your Appointments</h3>
          <div v-if="appointments.length === 0" style="text-align: center; padding-top: 3rem; padding-bottom: 3rem;">
            <svg style="margin-left: auto; margin-right: auto; height: 3rem; width: 3rem; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <h3 style="margin-top: 0.5rem; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #1f2937;">No appointments yet</h3>
            <p style="margin-top: 0.25rem; font-size: 0.875rem; line-height: 1.25rem; color: #6b7280;">Get started by booking your first appointment.</p>
            <div style="margin-top: 1.5rem;">
              <button style="background-color: #2563eb; color: #ffffff; padding-left: 1rem; padding-right: 1rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-radius: 0.375rem; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500;">
                Book Appointment
              </button>
            </div>
          </div>
          <div v-else style="gap: 1rem; display: flex; flex-direction: column;">
            <div v-for="appointment in appointments" :key="appointment.id" 
                 style="border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 1.5rem; background-color: #ffffff;">
              <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="flex: 1 1 0%;">
                  <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <h4 style="font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; color: #1f2937;">
                      {{ formatDate(appointment.appointment_date) }}
                    </h4>
                    <span style="display: inline-flex; padding-left: 0.5rem; padding-right: 0.5rem; padding-top: 0.25rem; padding-bottom: 0.25rem; font-size: 0.75rem; line-height: 1rem; font-weight: 600; border-radius: 9999px;"
                          :style="getStatusClass(appointment.status)">
                      {{ appointment.status }}
                    </span>
                  </div>
                  <p style="font-size: 0.875rem; line-height: 1.25rem; color: #4b5563; margin-top: 0.25rem;">
                    {{ formatTime(appointment.start_time) }} - {{ formatTime(appointment.end_time) }}
                  </p>
                  <p v-if="appointment.staff" style="font-size: 0.875rem; line-height: 1.25rem; color: #4b5563; margin-top: 0.25rem;">
                    Staff: {{ appointment.staff.name }}
                  </p>
                  <p v-else style="font-size: 0.875rem; line-height: 1.25rem; color: #6b7280; margin-top: 0.25rem;">
                    Staff: Unassigned
                  </p>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                  <button v-if="appointment.status === 'pending'" 
                          style="color: #ca8a04; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; text-decoration: none;"
                  >
                    Cancel
                  </button>
                  <button v-if="appointment.status === 'confirmed'" 
                          style="color: #dc2626; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; text-decoration: none;"
                  >
                    Cancel
                  </button>
                  <button style="color: #2563eb; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; text-decoration: none;">
                    Reschedule
                  </button>
                </div>
              </div>
              <div v-if="appointment.notes" style="margin-top: 0.75rem;">
                <p style="font-size: 0.875rem; line-height: 1.25rem; color: #4b5563; background-color: #f9fafb; padding: 0.75rem; border-radius: 0.375rem;">
                  <strong>Notes:</strong> {{ appointment.notes }}
                </p>
              </div>
            </div>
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
  appointments: Array,
})

const form = useForm({})

const logout = () => {
  form.post(route('logout'))
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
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