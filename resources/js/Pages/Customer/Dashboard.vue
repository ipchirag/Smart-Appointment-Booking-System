<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <h1 class="text-2xl font-bold text-gray-900">My Appointments</h1>
          </div>
          <div class="flex items-center space-x-4">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
              Book New Appointment
            </button>
            <span class="text-gray-700">Welcome, Customer</span>
            <form @submit.prevent="logout" method="post">
              <button
                type="submit"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium"
              >
                Logout
              </button>
            </form>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <!-- Appointments List -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Your Appointments</h3>
          <div v-if="appointments.length === 0" class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No appointments yet</h3>
            <p class="mt-1 text-sm text-gray-500">Get started by booking your first appointment.</p>
            <div class="mt-6">
              <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                Book Appointment
              </button>
            </div>
          </div>
          <div v-else class="space-y-4">
            <div v-for="appointment in appointments" :key="appointment.id" 
                 class="border border-gray-200 rounded-lg p-6 hover:bg-gray-50">
              <div class="flex items-center justify-between">
                <div class="flex-1">
                  <div class="flex items-center space-x-3">
                    <h4 class="text-lg font-medium text-gray-900">
                      {{ formatDate(appointment.appointment_date) }}
                    </h4>
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                          :class="getStatusClass(appointment.status)">
                      {{ appointment.status }}
                    </span>
                  </div>
                  <p class="text-sm text-gray-600 mt-1">
                    {{ formatTime(appointment.start_time) }} - {{ formatTime(appointment.end_time) }}
                  </p>
                  <p v-if="appointment.staff" class="text-sm text-gray-600 mt-1">
                    Staff: {{ appointment.staff.name }}
                  </p>
                  <p v-else class="text-sm text-gray-500 mt-1">
                    Staff: Unassigned
                  </p>
                </div>
                <div class="flex items-center space-x-2">
                  <button v-if="appointment.status === 'pending'" 
                          class="text-yellow-600 hover:text-yellow-900 text-sm font-medium">
                    Cancel
                  </button>
                  <button v-if="appointment.status === 'confirmed'" 
                          class="text-red-600 hover:text-red-900 text-sm font-medium">
                    Cancel
                  </button>
                  <button class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                    Reschedule
                  </button>
                </div>
              </div>
              <div v-if="appointment.notes" class="mt-3">
                <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded-md">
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
    pending: 'bg-yellow-100 text-yellow-800',
    confirmed: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800',
    completed: 'bg-blue-100 text-blue-800',
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}
</script>