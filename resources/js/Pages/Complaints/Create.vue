<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
  title: '',
  description: '',
});

const submit = () => {
  form.post(route('complaints.store'));
};
</script>

<template>
  <Head>
    <title>Create Complaint</title>
    <meta name="description" content="Submit a new complaint into the complaint management system." />
    <meta name="keywords" content="create complaint, Laravel, Inertia, Vue" />
  </Head>

  <AuthenticatedLayout>
    <template #header>
      <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
          Create Complaint
        </h2>
        <Link
          :href="route('complaints.index')"
          class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50"
        >
          Back to Complaints
        </Link>
      </div>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
          <form @submit.prevent="submit" class="space-y-6">
            <div>
              <label class="block text-sm font-medium text-gray-700" for="title">
                Title
              </label>
              <input
                id="title"
                v-model="form.title"
                class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
              />
              <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">
                {{ form.errors.title }}
              </p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700" for="description">
                Description
              </label>
              <textarea
                id="description"
                v-model="form.description"
                rows="5"
                class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
              ></textarea>
              <p v-if="form.errors.description" class="mt-2 text-sm text-red-600">
                {{ form.errors.description }}
              </p>
            </div>

            <div class="flex items-center gap-3">
              <button
                type="submit"
                :disabled="form.processing"
                class="inline-flex items-center justify-center rounded-md bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-700 disabled:cursor-not-allowed disabled:bg-sky-400"
              >
                Submit
              </button>
              <Link
                :href="route('complaints.index')"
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
