<template>
  <div style="min-height: 100vh; background-color: #f9fafb; display: flex; flex-direction: column; justify-content: center; padding-top: 3rem; padding-bottom: 3rem; padding-left: 1.5rem; padding-right: 1.5rem;">
    <div style="margin-left: auto; margin-right: auto; width: 100%; max-width: 28rem;">
      <h2 style="margin-top: 1.5rem; text-align: center; font-size: 1.875rem; line-height: 2.25rem; font-weight: 800; color: #1f2937;">
        Create your account
      </h2>
      <p style="margin-top: 0.5rem; text-align: center; font-size: 0.875rem; line-height: 1.25rem; color: #4b5563;">
        Or
        <Link :href="route('login')" style="font-weight: 500; color: #2563eb; text-decoration: none;">
          sign in to your existing account
        </Link>
      </p>
    </div>

    <div style="margin-top: 2rem; margin-left: auto; margin-right: auto; width: 100%; max-width: 28rem;">
      <div style="background-color: #ffffff; padding-top: 2rem; padding-bottom: 2rem; padding-left: 1rem; padding-right: 1rem; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); border-radius: 0.5rem; padding-left: 2.5rem; padding-right: 2.5rem;">
        <form @submit.prevent="submit" style="margin-top: 1.5rem; space-y: 1.5rem;">
          <div>
            <label for="name" style="display: block; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #374151;">
              Full Name
            </label>
            <div style="margin-top: 0.25rem;">
              <input
                id="name"
                v-model="form.name"
                type="text"
                autocomplete="name"
                required
                style="appearance: none; display: block; width: 100%; padding-left: 0.75rem; padding-right: 0.75rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem; color: #1f2937; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); outline: none; transition: all 0.2s ease-in-out; border-color: #2563eb; font-size: 0.875rem; line-height: 1.25rem;"
                :style="{ 'border-color': form.errors.name ? '#ef4444' : '#d1d5db' }"
              />
              <div v-if="form.errors.name" style="margin-top: 0.25rem; font-size: 0.875rem; line-height: 1.25rem; color: #ef4444;">
                {{ form.errors.name }}
              </div>
            </div>
          </div>

          <div>
            <label for="email" style="display: block; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #374151;">
              Email address
            </label>
            <div style="margin-top: 0.25rem;">
              <input
                id="email"
                v-model="form.email"
                type="email"
                autocomplete="email"
                required
                style="appearance: none; display: block; width: 100%; padding-left: 0.75rem; padding-right: 0.75rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem; color: #1f2937; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); outline: none; transition: all 0.2s ease-in-out; border-color: #2563eb; font-size: 0.875rem; line-height: 1.25rem;"
                :style="{ 'border-color': form.errors.email ? '#ef4444' : '#d1d5db' }"
              />
              <div v-if="form.errors.email" style="margin-top: 0.25rem; font-size: 0.875rem; line-height: 1.25rem; color: #ef4444;">
                {{ form.errors.email }}
              </div>
            </div>
          </div>

          <div>
            <label for="phone" style="display: block; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #374151;">
              Phone Number (Optional)
            </label>
            <div style="margin-top: 0.25rem;">
              <input
                id="phone"
                v-model="form.phone"
                type="tel"
                autocomplete="tel"
                style="appearance: none; display: block; width: 100%; padding-left: 0.75rem; padding-right: 0.75rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem; color: #1f2937; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); outline: none; transition: all 0.2s ease-in-out; border-color: #2563eb; font-size: 0.875rem; line-height: 1.25rem;"
                :style="{ 'border-color': form.errors.phone ? '#ef4444' : '#d1d5db' }"
              />
              <div v-if="form.errors.phone" style="margin-top: 0.25rem; font-size: 0.875rem; line-height: 1.25rem; color: #ef4444;">
                {{ form.errors.phone }}
              </div>
            </div>
          </div>

          <div>
            <label for="password" style="display: block; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #374151;">
              Password
            </label>
            <div style="margin-top: 0.25rem;">
              <input
                id="password"
                v-model="form.password"
                type="password"
                autocomplete="new-password"
                required
                placeholder="••••••••"
                style="appearance: none; display: block; width: 100%; padding-left: 0.75rem; padding-right: 0.75rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem; color: #1f2937; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); outline: none; transition: all 0.2s ease-in-out; border-color: #2563eb; font-size: 0.875rem; line-height: 1.25rem;"
                :style="{ 'border-color': form.errors.password ? '#ef4444' : '#d1d5db' }"
              />
              <div v-if="form.errors.password" style="margin-top: 0.25rem; font-size: 0.875rem; line-height: 1.25rem; color: #ef4444;">
                {{ form.errors.password }}
              </div>
            </div>
          </div>

          <div>
            <label for="password_confirmation" style="display: block; font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #374151;">
              Confirm Password
            </label>
            <div style="margin-top: 0.25rem;">
              <input
                id="password_confirmation"
                v-model="form.password_confirmation"
                type="password"
                autocomplete="new-password"
                required
                placeholder="••••••••"
                style="appearance: none; display: block; width: 100%; padding-left: 0.75rem; padding-right: 0.75rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem; color: #1f2937; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); outline: none; transition: all 0.2s ease-in-out; border-color: #2563eb; font-size: 0.875rem; line-height: 1.25rem;"
                :style="{ 'border-color': form.errors.password_confirmation ? '#ef4444' : '#d1d5db' }"
              />
              <div v-if="form.errors.password_confirmation" style="margin-top: 0.25rem; font-size: 0.875rem; line-height: 1.25rem; color: #ef4444;">
                {{ form.errors.password_confirmation }}
              </div>
            </div>
          </div>

          <div>
            <button
              type="submit"
              :disabled="form.processing"
              style="width: 100%; display: flex; justify-content: center; padding-top: 0.5rem; padding-bottom: 0.5rem; padding-left: 1rem; padding-right: 1rem; border: 1px solid transparent; border-radius: 0.375rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); font-size: 0.875rem; line-height: 1.25rem; font-weight: 500; color: #ffffff; background-color: #2563eb; cursor: pointer; opacity: 1;"
              :style="{ 'background-color': form.processing ? '#93c5fd' : '#2563eb' }"
            >
              {{ form.processing ? 'Creating account...' : 'Create account' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'
import { route } from 'ziggy-js'

const form = useForm({
  name: '',
  email: '',
  phone: '',
  password: '',
  password_confirmation: '',
})

const submit = () => {
  form.post(route('register'))
}
</script>