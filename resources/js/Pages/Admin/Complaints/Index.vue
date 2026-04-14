<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
  complaints: Object,
});

const form = useForm();
const deletingId = ref(null);

const destroy = (complaint) => {
  if (!confirm(`Delete complaint #${complaint.id}? This action cannot be undone.`)) {
    return;
  }

  deletingId.value = complaint.id;
  form.delete(route('admin.complaints.destroy', complaint.id), {
    preserveState: true,
    onFinish: () => {
      deletingId.value = null;
    },
  });
};
</script>

<template>
  <Head>
    <title>Admin Complaints</title>
    <meta name="description" content="Admin panel for managing all complaints." />
    <meta name="keywords" content="admin complaints, manage complaints, Laravel, Vue, Inertia" />
  </Head>

  <AuthenticatedLayout>
    <template #header>
      <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h2 class="text-xl font-semibold leading-tight text-gray-800">Complaint Management</h2>
          <p class="text-sm text-gray-500">Review, update, and resolve complaints submitted by users.</p>
        </div>
      </div>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-gray-200">
          <div class="p-6">
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Updated</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                  <tr v-for="complaint in props.complaints.data" :key="complaint.id">
                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">{{ complaint.id }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ complaint.title }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ complaint.user.name }}</td>
                    <td class="px-6 py-4 text-sm">
                      <span
                        :class="{
                          'inline-flex rounded-full px-3 py-1 text-xs font-semibold': true,
                          'bg-yellow-100 text-yellow-800': complaint.status === 'pending',
                          'bg-blue-100 text-blue-800': complaint.status === 'in_progress',
                          'bg-green-100 text-green-800': complaint.status === 'resolved',
                        }"
                      >
                        {{ complaint.status.replace('_', ' ') }}
                      </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ new Date(complaint.updated_at).toLocaleDateString() }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                      <div class="flex flex-wrap justify-end gap-2">
                        <Link
                          :href="route('admin.complaints.show', complaint.id)"
                          class="text-sky-600 hover:text-sky-700"
                        >
                          View
                        </Link>
                        <Link
                          :href="route('admin.complaints.edit', complaint.id)"
                          class="text-gray-600 hover:text-gray-900"
                        >
                          Edit
                        </Link>
                        <button
                          type="button"
                          @click="destroy(complaint)"
                          :disabled="deletingId === complaint.id"
                          class="text-rose-600 hover:text-rose-800 disabled:text-rose-300"
                        >
                          {{ deletingId === complaint.id ? 'Deleting...' : 'Delete' }}
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="border-t border-gray-100 bg-gray-50 px-6 py-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
              <p class="text-sm text-gray-500">Showing {{ props.complaints.from }} to {{ props.complaints.to }} of {{ props.complaints.total }} complaints.</p>
              <div class="flex flex-wrap gap-2">
                <Link
                  v-if="props.complaints.prev_page_url"
                  :href="props.complaints.prev_page_url"
                  class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-200 hover:bg-gray-50"
                >
                  Previous
                </Link>
                <Link
                  v-if="props.complaints.next_page_url"
                  :href="props.complaints.next_page_url"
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
