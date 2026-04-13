<script setup>
const props = defineProps({
  stats: {
    type: Object,
    required: true,
  },
})

const cards = [
  { key: 'totalItems', label: 'Total Items' },
  { key: 'activeItems', label: 'Active Items' },
  { key: 'readyItems', label: 'Ready Items' },
  { key: 'averageScore', label: 'Average Score' },
]

const formatValue = (key) => {
  if (key === 'averageScore') {
    return Number(props.stats[key] ?? 0).toFixed(1)
  }

  return String(props.stats[key] ?? 0)
}
</script>

<template>
  <section class="stats-grid" aria-label="Playground statistics">
    <article v-for="card in cards" :key="card.key" class="stat-card">
      <p class="stat-label">{{ card.label }}</p>
      <p class="stat-value">{{ formatValue(card.key) }}</p>
    </article>
  </section>
</template>
