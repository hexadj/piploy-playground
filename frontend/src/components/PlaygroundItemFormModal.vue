<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  open: {
    type: Boolean,
    required: true,
  },
  initialValues: {
    type: Object,
    required: true,
  },
  isSubmitting: {
    type: Boolean,
    required: true,
  },
  isEditing: {
    type: Boolean,
    required: true,
  },
  categories: {
    type: Array,
    required: true,
  },
  statuses: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits(['close', 'submit'])

const localForm = reactive({
  title: '',
  category: 'ui',
  status: 'draft',
  score: 50,
  isActive: true,
  note: '',
})

const applyInitialValues = () => {
  Object.assign(localForm, {
    title: props.initialValues.title ?? '',
    category: props.initialValues.category ?? 'ui',
    status: props.initialValues.status ?? 'draft',
    score: Number(props.initialValues.score ?? 50),
    isActive: Boolean(props.initialValues.isActive ?? true),
    note: props.initialValues.note ?? '',
  })
}

watch(
  () => [props.open, props.initialValues],
  () => {
    if (props.open) {
      applyInitialValues()
    }
  },
  { deep: true, immediate: true },
)

const onSubmit = () => {
  emit('submit', {
    ...localForm,
  })
}
</script>

<template>
  <teleport to="body">
    <div v-if="open" class="modal-backdrop" @click.self="emit('close')">
      <div class="modal-panel">
        <header class="modal-header">
          <h2>{{ isEditing ? 'Edit Playground Item' : 'Create Playground Item' }}</h2>
          <button type="button" class="close-btn" @click="emit('close')">×</button>
        </header>

        <form class="modal-form" @submit.prevent="onSubmit">
          <label>
            <span>Title</span>
            <input v-model="localForm.title" type="text" required maxlength="120" />
          </label>

          <label>
            <span>Category</span>
            <select v-model="localForm.category" required>
              <option v-for="category in categories" :key="category" :value="category">
                {{ category }}
              </option>
            </select>
          </label>

          <label>
            <span>Status</span>
            <select v-model="localForm.status" required>
              <option v-for="status in statuses" :key="status" :value="status">
                {{ status }}
              </option>
            </select>
          </label>

          <label>
            <span>Score (0-100)</span>
            <input v-model.number="localForm.score" type="number" min="0" max="100" required />
          </label>

          <label class="checkbox-line">
            <input v-model="localForm.isActive" type="checkbox" />
            <span>Item is active</span>
          </label>

          <label>
            <span>Note</span>
            <textarea v-model="localForm.note" rows="4" maxlength="500" />
          </label>

          <footer class="modal-actions">
            <button type="button" class="ghost-btn" @click="emit('close')">Cancel</button>
            <button type="submit" class="primary-btn" :disabled="isSubmitting">
              {{ isSubmitting ? 'Saving...' : isEditing ? 'Save changes' : 'Create item' }}
            </button>
          </footer>
        </form>
      </div>
    </div>
  </teleport>
</template>
