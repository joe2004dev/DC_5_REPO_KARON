<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
  user: Object,
});

const form = useForm({
  name: props.user.name,
  email: props.user.email,
  role: props.user.role,
});

const submit = () => {
  form.put(route('admin.users.update', props.user.id));
};
</script>

<template>
  <Head>
    <title>Edit User</title>
    <meta name="description" content="Admin edit user roles and details." />
    <meta name="keywords" content="admin edit user, role management, Laravel, Inertia" />
  </Head>

  <AuthenticatedLayout>
    <template #header>
      <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit User</h2>
          <p class="text-sm text-gray-500">Update user details and change roles.</p>
        </div>
        <Link
          :href="route('admin.users.index')"
          class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50"
        >
          Back to users
        </Link>
      </div>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
          <form @submit.prevent="submit" class="space-y-6">
            <div>
              <label class="block text-sm font-medium text-gray-700" for="name">Name</label>
              <input
                id="name"
                v-model="form.name"
                class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
              />
              <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700" for="email">Email</label>
              <input
                id="email"
                type="email"
                v-model="form.email"
                class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
              />
              <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700" for="role">Role</label>
              <select
                id="role"
                v-model="form.role"
                class="mt-2 block w-full rounded-xl border-gray-300 bg-white shadow-sm focus:border-sky-500 focus:ring-sky-500"
              >
                <option value="user">User</option>
                <option value="admin">Admin</option>
              </select>
              <p v-if="form.errors.role" class="mt-2 text-sm text-red-600">{{ form.errors.role }}</p>
            </div>

            <div class="flex items-center gap-3">
              <button
                type="submit"
                :disabled="form.processing"
                class="inline-flex items-center justify-center rounded-md bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-700 disabled:cursor-not-allowed disabled:bg-sky-400"
              >
                Save Changes
              </button>
              <Link
                :href="route('admin.users.index')"
                class="text-sm font-semibold text-gray-600 hover:text-gray-900"
              >
                Cancel
              </Link>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
