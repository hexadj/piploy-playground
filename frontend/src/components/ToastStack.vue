<script setup>
defineProps({
  toasts: {
    type: Array,
    required: true,
  },
})
</script>

<template>
  <div class="toast-stack" aria-live="polite">
    <article v-for="toast in toasts" :key="toast.id" :class="['toast', toast.type]">
      {{ toast.message }}
    </article>
  </div>
</template>
