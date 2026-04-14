<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
  complaint: Object,
});

const form = useForm();
const deleting = ref(false);

const destroy = () => {
  if (!confirm(`Delete complaint #${props.complaint.id}? This action cannot be undone.`)) {
    return;
  }

  deleting.value = true;
  form.delete(route('admin.complaints.destroy', props.complaint.id), {
    onFinish: () => {
      deleting.value = false;
    },
  });
};
</script>

<template>
  <Head>
    <title>Admin Complaint Details</title>
    <meta name="description" content="Admin view for complaint details and management." />
    <meta name="keywords" content="admin complaint details, Laravel, Inertia, Vue" />
  </Head>

  <AuthenticatedLayout>
    <template #header>
      <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h2 class="text-xl font-semibold leading-tight text-gray-800">Complaint Details</h2>
          <p class="text-sm text-gray-500">Manage complaint #{{ props.complaint.id }} submitted by {{ props.complaint.user.name }}.</p>
        </div>
        <div class="flex flex-wrap gap-2">
          <Link
            :href="route('admin.complaints.edit', props.complaint.id)"
            class="rounded-md bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-700"
          >
            Edit
          </Link>
          <button
            type="button"
            @click="destroy"
            :disabled="deleting"
            class="rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rose-700 disabled:cursor-not-allowed disabled:bg-rose-400"
          >
            {{ deleting ? 'Deleting...' : 'Delete' }}
          </button>
        </div>
      </div>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
          <div class="space-y-6">
            <div class="rounded-2xl bg-slate-50 p-5">
              <div class="flex items-center justify-between gap-4">
                <div>
                  <h3 class="text-lg font-semibold text-gray-900">{{ props.complaint.title }}</h3>
                  <p class="mt-1 text-sm text-gray-500">Submitted by {{ props.complaint.user.name }} ({{ props.complaint.user.email }})</p>
                </div>
                <span
                  :class="{
                    'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold': true,
                    'bg-yellow-100 text-yellow-800': props.complaint.status === 'pending',
                    'bg-blue-100 text-blue-800': props.complaint.status === 'in_progress',
                    'bg-green-100 text-green-800': props.complaint.status === 'resolved',
                  }"
                >
                  {{ props.complaint.status.replace('_', ' ') }}
                </span>
              </div>
            </div>
            <div>
              <h4 class="text-sm font-semibold text-gray-700">Description</h4>
              <p class="mt-2 text-gray-600">{{ props.complaint.description }}</p>
            </div>
            <div>
              <h4 class="text-sm font-semibold text-gray-700">Created</h4>
              <p class="mt-2 text-gray-600">{{ new Date(props.complaint.created_at).toLocaleString() }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
