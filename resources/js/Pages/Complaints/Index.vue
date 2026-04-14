<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
  complaints: Array,
});

const form = useForm();
const deletingId = ref(null);

const destroy = (complaint) => {
  if (!confirm(`Delete complaint #${complaint.id}? This action cannot be undone.`)) {
    return;
  }

  deletingId.value = complaint.id;
  form.delete(route('complaints.destroy', complaint.id), {
    preserveState: true,
    onFinish: () => {
      deletingId.value = null;
    },
  });
};
</script>

<template>
  <Head>
    <title>Complaints</title>
    <meta name="description" content="View and manage your complaint submissions in the complaint management system." />
    <meta name="keywords" content="complaints, list, Laravel, Inertia, Vue" />
  </Head>

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Complaints
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <p class="text-sm text-gray-500">
              Track open complaints and review status updates.
            </p>
          </div>
          <Link
            :href="route('complaints.create')"
            class="inline-flex items-center justify-center rounded-md bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-700"
          >
            Create Complaint
          </Link>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
          <div
            v-for="complaint in props.complaints"
            :key="complaint.id"
            class="overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200"
          >
            <div class="flex items-start justify-between gap-4">
              <div>
                <p class="text-sm font-semibold text-gray-500">
                  Complaint #{{ complaint.id }}
                </p>
                <h3 class="mt-2 text-lg font-semibold text-gray-900">
                  {{ complaint.title }}
                </h3>
              </div>
              <span
                :class="{
                  'rounded-full px-3 py-1 text-xs font-semibold': true,
                  'bg-yellow-100 text-yellow-800': complaint.status === 'pending',
                  'bg-blue-100 text-blue-800': complaint.status === 'in_progress',
                  'bg-green-100 text-green-800': complaint.status === 'resolved',
                }"
              >
                {{ complaint.status.replace('_', ' ') }}
              </span>
            </div>

            <p class="mt-4 text-sm leading-6 text-gray-600">
              {{ complaint.description }}
            </p>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
              <div class="flex flex-wrap items-center gap-3">
                <Link
                  :href="route('complaints.show', complaint.id)"
                  class="text-sm font-semibold text-sky-600 hover:text-sky-700"
                >
                  View details
                </Link>
                <Link
                  :href="route('complaints.edit', complaint.id)"
                  class="text-sm font-semibold text-gray-500 hover:text-gray-700"
                >
                  Edit
                </Link>
              </div>
              <button
                type="button"
                @click="destroy(complaint)"
                :disabled="deletingId === complaint.id"
                class="rounded-md bg-rose-600 px-3 py-2 text-sm font-semibold text-white hover:bg-rose-700 disabled:cursor-not-allowed disabled:bg-rose-400"
              >
                {{ deletingId === complaint.id ? 'Deleting...' : 'Delete' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
