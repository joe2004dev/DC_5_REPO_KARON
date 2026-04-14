<script setup>
import { ref, onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import axios from 'axios';

const props = defineProps({
  canLogin: Boolean,
  canRegister: Boolean,
});

const summary = ref({
  total: 0,
  pending: 0,
  in_progress: 0,
  resolved: 0,
  recent: [],
});
const loading = ref(true);
const error = ref('');

onMounted(async () => {
  try {
    const response = await axios.get('/api/complaints/summary');
    summary.value = response.data;
  } catch (err) {
    error.value = 'Unable to load complaint summary at the moment.';
  } finally {
    loading.value = false;
  }
});
</script>

<template>
  <GuestLayout>
    <Head>
      <title>Complaint Management System</title>
      <meta name="description" content="Submit, track, and resolve complaints with a Laravel Inertia application." />
      <meta name="keywords" content="complaint management, Laravel, Vue, Inertia, API, CRUD" />
    </Head>

    <div class="space-y-8 px-4 py-12 text-center sm:px-6 lg:px-8">
      <div class="mx-auto max-w-3xl">
        <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
          Complaint Management System
        </h1>
        <p class="mt-4 text-lg leading-8 text-gray-600">
          Submit complaints, monitor status updates, and resolve issues quickly using Laravel, Vue 3, and Inertia.
        </p>
      </div>

      <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
        <Link
          :href="route('login')"
          class="inline-flex items-center justify-center rounded-md bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-sky-700"
        >
          Get Started
        </Link>

        <Link
          :href="route('register')"
          v-if="props.canRegister"
          class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50"
        >
          Create Account
        </Link>
      </div>

      <div class="mx-auto max-w-5xl space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="grid gap-4 md:grid-cols-3">
          <div class="rounded-3xl bg-slate-50 p-5 text-left">
            <p class="text-sm font-semibold text-slate-500">Total complaints</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ loading ? '...' : summary.total }}</p>
          </div>
          <div class="rounded-3xl bg-slate-50 p-5 text-left">
            <p class="text-sm font-semibold text-slate-500">Pending</p>
            <p class="mt-2 text-3xl font-semibold text-amber-600">{{ loading ? '...' : summary.pending }}</p>
          </div>
          <div class="rounded-3xl bg-slate-50 p-5 text-left">
            <p class="text-sm font-semibold text-slate-500">Resolved</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-600">{{ loading ? '...' : summary.resolved }}</p>
          </div>
        </div>

        <div class="rounded-3xl border border-slate-100 bg-slate-50 p-6">
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-lg font-semibold text-slate-900">Live complaint summary</h2>
              <p class="mt-1 text-sm text-slate-500">Data is loaded through a public API endpoint with Axios.</p>
            </div>
            <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">API + Axios</span>
          </div>

          <div class="mt-6 space-y-4">
            <div v-if="error" class="rounded-2xl bg-rose-50 p-4 text-sm text-rose-700">{{ error }}</div>
            <div v-if="!loading && summary.recent.length === 0" class="text-sm text-slate-500">No complaints exist yet.</div>
            <div v-else>
              <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200" v-for="complaint in summary.recent" :key="complaint.id">
                  <p class="text-sm font-semibold text-slate-500">#{{ complaint.id }}</p>
                  <h3 class="mt-2 text-base font-semibold text-slate-900">{{ complaint.title }}</h3>
                  <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ complaint.description }}</p>
                  <p class="mt-4 text-xs uppercase tracking-wide text-slate-500">Status: {{ complaint.status.replace('_', ' ') }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </GuestLayout>
</template>
