<script setup>
import { computed, onMounted } from 'vue'
import EmptyState from './components/EmptyState.vue'
import LoadingState from './components/LoadingState.vue'
import PlaygroundFilters from './components/PlaygroundFilters.vue'
import PlaygroundItemFormModal from './components/PlaygroundItemFormModal.vue'
import PlaygroundItemsTable from './components/PlaygroundItemsTable.vue'
import StatsCards from './components/StatsCards.vue'
import ToastStack from './components/ToastStack.vue'
import { usePlayground } from './composables/usePlayground'
import { useToasts } from './composables/useToasts'
import { PLAYGROUND_CATEGORIES, PLAYGROUND_STATUSES } from './constants/playground'

const toasts = useToasts()
const {
  items,
  stats,
  filters,
  formState,
  filteredItems,
  hasInitialData,
  isLoading,
  isSubmitting,
  isFormOpen,
  editingItemId,
  loadDashboard,
  openCreateForm,
  openEditForm,
  closeForm,
  saveItem,
  removeItem,
} = usePlayground(toasts)
const toastItems = computed(() => toasts.toasts.value)

const pageTitle = computed(() => window.__APP_CONFIG__?.PLAYGROUND_TITLE ?? 'Piploy Playground')

const subtitle = computed(
  () => 'Front -> API -> PostgreSQL demo stack for deployment validation',
)

const onDelete = async (item) => {
  const confirmed = window.confirm(`Delete "${item.title}"?`)
  if (!confirmed) {
    return
  }

  await removeItem(item)
}

const onSubmitForm = async (formPayload) => {
  Object.assign(formState, formPayload)
  await saveItem()
}

onMounted(async () => {
  await loadDashboard()
})
</script>

<template>
  <main class="playground-shell">
    <header class="page-header">
      <div>
        <p class="eyebrow">Deployment Playground</p>
        <h1>{{ pageTitle }}</h1>
        <p class="subtitle">{{ subtitle }}</p>
      </div>
      <button type="button" class="primary-btn" @click="openCreateForm()">
        New item
      </button>
    </header>

    <StatsCards :stats="stats" />

    <PlaygroundFilters
      :search="filters.search"
      :category="filters.category"
      :active-only="filters.activeOnly"
      :categories="PLAYGROUND_CATEGORIES"
      @update:search="filters.search = $event"
      @update:category="filters.category = $event"
      @update:active-only="filters.activeOnly = $event"
    />

    <LoadingState v-if="isLoading" />

    <template v-else>
      <PlaygroundItemsTable
        v-if="filteredItems.length > 0"
        :items="filteredItems"
        @edit="openEditForm"
        @delete="onDelete"
      />

      <EmptyState v-else @create="openCreateForm" />

      <p v-if="hasInitialData" class="list-caption">
        {{ filteredItems.length }} / {{ items.length }} item(s) visible
      </p>
    </template>

    <PlaygroundItemFormModal
      :open="isFormOpen"
      :initial-values="formState"
      :is-submitting="isSubmitting"
      :is-editing="editingItemId !== null"
      :categories="PLAYGROUND_CATEGORIES"
      :statuses="PLAYGROUND_STATUSES"
      @close="closeForm"
      @submit="onSubmitForm"
    />

    <ToastStack :toasts="toastItems" />
  </main>
</template>
