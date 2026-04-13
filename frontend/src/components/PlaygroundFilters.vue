<script setup>
defineProps({
  search: {
    type: String,
    required: true,
  },
  category: {
    type: String,
    required: true,
  },
  activeOnly: {
    type: Boolean,
    required: true,
  },
  categories: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits(['update:search', 'update:category', 'update:activeOnly'])
</script>

<template>
  <section class="filters-card" aria-label="Playground filters">
    <label class="search-field">
      <span>Search</span>
      <input
        :value="search"
        type="search"
        placeholder="Find by title or note..."
        @input="emit('update:search', $event.target.value)"
      />
    </label>

    <label class="select-field">
      <span>Category</span>
      <select :value="category" @change="emit('update:category', $event.target.value)">
        <option value="all">All categories</option>
        <option v-for="option in categories" :key="option" :value="option">
          {{ option }}
        </option>
      </select>
    </label>

    <label class="toggle-field">
      <input
        :checked="activeOnly"
        type="checkbox"
        @change="emit('update:activeOnly', $event.target.checked)"
      />
      <span>Only active items</span>
    </label>
  </section>
</template>
