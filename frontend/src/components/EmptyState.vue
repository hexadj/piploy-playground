<script setup>
const emit = defineEmits(['create'])
</script>

<template>
  <section class="empty-state">
    <h2>No playground items match your filters</h2>
    <p>Try changing your search criteria or create a new item to populate the list.</p>
    <button type="button" class="primary-btn" @click="emit('create')">Create first item</button>
  </section>
</template>
