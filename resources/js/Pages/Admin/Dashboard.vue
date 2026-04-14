<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
  summary: Object,
  recent: Array,
  users: Object,
});
</script>

<template>
  <Head>
    <title>Admin Dashboard</title>
    <meta name="description" content="Admin dashboard for complaint management." />
    <meta name="keywords" content="admin dashboard, complaint management, Laravel, Inertia" />
  </Head>

  <AuthenticatedLayout>
    <template #header>
      <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h2 class="text-xl font-semibold leading-tight text-gray-800">Admin Dashboard</h2>
          <p class="text-sm text-gray-500">Manage all complaints and keep track of system activity.</p>
        </div>
        <Link
          :href="route('admin.complaints.index')"
          class="inline-flex items-center justify-center rounded-md bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-700"
        >
          Manage Complaints
        </Link>
      </div>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid gap-6 md:grid-cols-3">
          <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <p class="text-sm font-medium text-gray-500">Total complaints</p>
            <p class="mt-4 text-3xl font-semibold text-gray-900">{{ props.summary.total }}</p>
          </div>
          <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <p class="text-sm font-medium text-gray-500">Pending complaints</p>
            <p class="mt-4 text-3xl font-semibold text-amber-600">{{ props.summary.pending }}</p>
          </div>
          <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <p class="text-sm font-medium text-gray-500">Admins</p>
            <p class="mt-4 text-3xl font-semibold text-sky-600">{{ props.users.admins }}</p>
          </div>
        </div>
        <div class="mt-6 grid gap-6 md:grid-cols-3">
          <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <p class="text-sm font-medium text-gray-500">Total users</p>
            <p class="mt-4 text-3xl font-semibold text-gray-900">{{ props.users.total }}</p>
          </div>
          <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <p class="text-sm font-medium text-gray-500">In progress</p>
            <p class="mt-4 text-3xl font-semibold text-blue-600">{{ props.summary.in_progress }}</p>
          </div>
          <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <p class="text-sm font-medium text-gray-500">Resolved complaints</p>
            <p class="mt-4 text-3xl font-semibold text-emerald-600">{{ props.summary.resolved }}</p>
          </div>
        </div>

        <div class="mt-8 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
          <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h3 class="text-lg font-semibold text-gray-900">Recent complaints</h3>
              <p class="mt-1 text-sm text-gray-500">Latest complaints submitted across the system.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <Link
                :href="route('admin.complaints.index')"
                class="text-sm font-semibold text-sky-600 hover:text-sky-700"
              >
                View all complaints
              </Link>
              <Link
                :href="route('admin.users.index')"
                class="text-sm font-semibold text-slate-600 hover:text-slate-900"
              >
                Manage users
              </Link>
            </div>
          </div>

          <div class="mt-6 space-y-4">
            <div
              v-for="complaint in props.recent"
              :key="complaint.id"
              class="rounded-3xl border border-gray-100 bg-slate-50 p-4"
            >
              <div class="flex items-start justify-between gap-4">
                <div>
                  <h4 class="text-base font-semibold text-gray-900">{{ complaint.title }}</h4>
                  <p class="mt-1 text-sm text-gray-600">Submitted by {{ complaint.user.name }}</p>
                </div>
                <span
                  :class="{
                    'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold': true,
                    'bg-yellow-100 text-yellow-800': complaint.status === 'pending',
                    'bg-blue-100 text-blue-800': complaint.status === 'in_progress',
                    'bg-green-100 text-green-800': complaint.status === 'resolved',
                  }"
                >
                  {{ complaint.status.replace('_', ' ') }}
                </span>
              </div>
              <p class="mt-3 text-sm text-gray-600 line-clamp-2">{{ complaint.description }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
