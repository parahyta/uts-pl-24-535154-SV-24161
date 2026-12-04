
<script setup>
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { Loader2, Plus } from 'lucide-vue-next'

import {
  getProjectMaterials,
  createProjectMaterial,
} from '@/services/projectService'

import { clearToken } from '@/services/authService'

const props = defineProps({
  projectId: {
    type: [Number, String],
    required: true,
  },
})

const router = useRouter()

const materials = ref([])
const name = ref('')
const loading = ref(true)
const adding = ref(false)
const loadError = ref('')
const addError = ref('')

const maxMaterials = 5

async function redirectToLogin() {
  clearToken()
  await router.replace('/login')
}

async function loadMaterials() {
  loading.value = true
  loadError.value = ''

  try {
    materials.value = await getProjectMaterials(props.projectId)
  } catch (error) {
    if (error.response?.status === 401) {
      await redirectToLogin()
    } else {
      loadError.value =
        'Unable to load priority materials. Please try again.'
    }
  } finally {
    loading.value = false
  }
}

async function handleAddMaterial() {
  if (adding.value || !name.value.trim()) return

  adding.value = true
  addError.value = ''

  try {
    const material = await createProjectMaterial(
      props.projectId,
      name.value,
    )

    materials.value.push(material)
    name.value = ''
  } catch (error) {
    const status = error.response?.status

    if (status === 401) {
      await redirectToLogin()
    } else if (status === 409 || status === 422) {
      addError.value =
        error.response?.data?.message ||
        'Unable to add this material.'
    } else if (status === 404) {
      addError.value = 'This project is no longer available.'
    } else {
      addError.value =
        'Something went wrong. Please try again.'
    }
  } finally {
    adding.value = false
  }
}

onMounted(loadMaterials)
</script>

<template>
  <section class="card-craft p-6 sm:p-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-2xl font-semibold">
        <span class="text-cherry">✿</span>
        Priority Materials
      </h2>

      <span
        v-if="!loading && !loadError"
        class="label-sticker bg-butter"
        aria-live="polite"
      >
        {{ materials.length }}/{{ maxMaterials }} materials
      </span>
    </div>

    <p class="mt-2 text-sm text-muted-foreground">
      Keep your five most important craft materials in one little list.
    </p>

    <!-- Loading state -->
    <div
      v-if="loading"
      class="mt-6 flex items-center gap-2 text-muted-foreground"
    >
      <Loader2 class="h-5 w-5 animate-spin" />
      Loading materials…
    </div>

    <!-- Failed to load -->
    <div v-else-if="loadError" class="mt-6">
      <p
        role="alert"
        class="rounded-xl border-2 border-cherry bg-cherry-soft p-3 text-sm text-cherry"
      >
        {{ loadError }}
      </p>

      <button
        type="button"
        class="btn btn-butter mt-3"
        @click="loadMaterials"
      >
        Try Again
      </button>
    </div>

    <div v-else class="mt-5">
      <!-- Material counter -->
      <div
        class="h-3 overflow-hidden rounded-full border border-cocoa bg-paper"
      >
        <div
          class="h-full rounded-full bg-cherry transition-all"
          :style="{
            width: `${(materials.length / maxMaterials) * 100}%`,
          }"
        ></div>
      </div>

      <!-- Material list -->
      <ul
        v-if="materials.length"
        class="mt-5 flex flex-col gap-2"
      >
        <li
          v-for="material in materials"
          :key="material.id"
          class="flex items-center gap-3 rounded-xl border border-cocoa bg-paper px-4 py-3"
        >
          <span class="text-cherry">✿</span>

          <span class="break-all font-medium">
            {{ material.name }}
          </span>
        </li>
      </ul>

      <p
        v-else
        class="mt-5 rounded-xl bg-paper p-4 text-sm text-muted-foreground"
      >
        No priority materials yet. Add your first one!
      </p>

      <p
        v-if="materials.length >= maxMaterials"
        class="mt-3 text-sm font-medium text-cherry"
      >
        Your priority list is full. Maximum 5 materials per project.
      </p>

      <!-- Add material form -->
      <form
        class="mt-6 flex flex-col gap-3"
        @submit.prevent="handleAddMaterial"
      >
        <label
          for="priority-material-name"
          class="text-sm font-semibold"
        >
          Material name
        </label>

        <div class="flex flex-col gap-3 sm:flex-row">
          <input
            id="priority-material-name"
            v-model="name"
            type="text"
            required
            placeholder="e.g. Cotton yarn"
            class="min-w-0 flex-1 rounded-xl border-2 border-cocoa bg-paper px-4 py-3 outline-none focus:border-sky-deep"
            :disabled="adding"
          />

          <button
            type="submit"
            class="btn btn-primary disabled:opacity-50"
            :disabled="adding || !name.trim()"
          >
            <Loader2
              v-if="adding"
              class="h-4 w-4 animate-spin"
            />

            <Plus v-else class="h-4 w-4" />

            {{ adding ? 'Adding…' : 'Add Material' }}
          </button>
        </div>

        <p class="text-xs text-muted-foreground">
          Material names must contain 1–100 characters.
        </p>

        <p
          v-if="addError"
          role="alert"
          class="rounded-xl border-2 border-cherry bg-cherry-soft p-3 text-sm text-cherry"
        >
          {{ addError }}
        </p>
      </form>
    </div>
  </section>
</template>
