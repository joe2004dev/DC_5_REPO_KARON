<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
  users: Object,
});
</script>

<template>
  <Head>
    <title>Admin Users</title>
    <meta name="description" content="Admin user list and role management." />
    <meta name="keywords" content="admin users, role management, Laravel, Inertia" />
  </Head>

  <AuthenticatedLayout>
    <template #header>
      <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h2 class="text-xl font-semibold leading-tight text-gray-800">Users</h2>
          <p class="text-sm text-gray-500">Manage application users and their roles.</p>
        </div>
      </div>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-gray-200">
          <div class="p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">ID</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Name</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Email</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Role</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Joined</th>
                  <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 bg-white">
                <tr v-for="user in props.users.data" :key="user.id">
                  <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">{{ user.id }}</td>
                  <td class="px-6 py-4 text-sm text-gray-900">{{ user.name }}</td>
                  <td class="px-6 py-4 text-sm text-gray-500">{{ user.email }}</td>
                  <td class="px-6 py-4 text-sm">
                    <span
                      :class="{
                        'inline-flex rounded-full px-3 py-1 text-xs font-semibold': true,
                        'bg-slate-100 text-slate-800': user.role === 'user',
                        'bg-sky-100 text-sky-800': user.role === 'admin',
                      }"
                    >
                      {{ user.role }}
                    </span>
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-500">{{ new Date(user.created_at).toLocaleDateString() }}</td>
                  <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                    <div class="flex flex-wrap justify-end gap-2">
                      <Link
                        :href="route('admin.users.edit', user.id)"
                        class="text-sky-600 hover:text-sky-700"
                      >
                        Edit
                      </Link>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="border-t border-gray-100 bg-gray-50 px-6 py-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
              <p class="text-sm text-gray-500">Showing {{ props.users.from }} to {{ props.users.to }} of {{ props.users.total }} users.</p>
              <div class="flex flex-wrap gap-2">
                <Link
                  v-if="props.users.prev_page_url"
                  :href="props.users.prev_page_url"
                  class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-200 hover:bg-gray-50"
                >
                  Previous
                </Link>
                <Link
                  v-if="props.users.next_page_url"
                  :href="props.users.next_page_url"
                  class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-200 hover:bg-gray-50"
                >
                  Next
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
