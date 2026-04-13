import { computed, reactive, ref } from 'vue'
import { EMPTY_ITEM_FORM } from '../constants/playground'
import {
  createPlaygroundItem,
  deletePlaygroundItem,
  fetchPlaygroundItems,
  fetchPlaygroundStats,
  updatePlaygroundItem,
} from '../services/playgroundApi'
import { filterPlaygroundItems } from '../utils/playgroundFilters'

function cloneDefaultForm() {
  return { ...EMPTY_ITEM_FORM }
}

function normalizeItemInput(formState) {
  return {
    title: formState.title.trim(),
    category: formState.category,
    status: formState.status,
    score: Number(formState.score),
    isActive: Boolean(formState.isActive),
    note: formState.note.trim(),
  }
}

function getErrorMessage(error) {
  if (error?.payload?.detail) {
    return error.payload.detail
  }

  return error?.message ?? 'Unexpected error.'
}

export function usePlayground(notify) {
  const items = ref([])
  const stats = ref({
    totalItems: 0,
    activeItems: 0,
    readyItems: 0,
    averageScore: 0,
  })
  const isLoading = ref(true)
  const isSubmitting = ref(false)
  const isFormOpen = ref(false)
  const editingItemId = ref(null)

  const filters = reactive({
    search: '',
    category: 'all',
    activeOnly: false,
  })

  const formState = reactive(cloneDefaultForm())

  const filteredItems = computed(() =>
    filterPlaygroundItems(items.value, {
      search: filters.search,
      category: filters.category,
      activeOnly: filters.activeOnly,
    }),
  )

  const hasInitialData = computed(() => items.value.length > 0)

  const loadDashboard = async () => {
    isLoading.value = true

    try {
      const [fetchedItems, fetchedStats] = await Promise.all([
        fetchPlaygroundItems(),
        fetchPlaygroundStats(),
      ])
      items.value = fetchedItems
      stats.value = fetchedStats
    } catch (error) {
      notify.error(`Cannot load playground data: ${getErrorMessage(error)}`)
    } finally {
      isLoading.value = false
    }
  }

  const openCreateForm = () => {
    editingItemId.value = null
    Object.assign(formState, cloneDefaultForm())
    isFormOpen.value = true
  }

  const openEditForm = (item) => {
    editingItemId.value = item.id
    Object.assign(formState, {
      title: item.title,
      category: item.category,
      status: item.status,
      score: item.score,
      isActive: item.isActive,
      note: item.note ?? '',
    })
    isFormOpen.value = true
  }

  const closeForm = () => {
    isFormOpen.value = false
    editingItemId.value = null
  }

  const saveItem = async () => {
    isSubmitting.value = true

    try {
      const payload = normalizeItemInput(formState)
      if (editingItemId.value === null) {
        await createPlaygroundItem(payload)
        notify.success('Item created successfully.')
      } else {
        await updatePlaygroundItem(editingItemId.value, payload)
        notify.success('Item updated successfully.')
      }

      closeForm()
      await loadDashboard()
    } catch (error) {
      notify.error(`Cannot save item: ${getErrorMessage(error)}`)
      throw error
    } finally {
      isSubmitting.value = false
    }
  }

  const removeItem = async (item) => {
    try {
      await deletePlaygroundItem(item.id)
      notify.success(`"${item.title}" deleted.`)
      await loadDashboard()
    } catch (error) {
      notify.error(`Cannot delete item: ${getErrorMessage(error)}`)
    }
  }

  return {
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
  }
}
