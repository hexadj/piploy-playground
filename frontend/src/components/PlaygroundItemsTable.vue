<script setup>
defineProps({
  items: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits(['edit', 'delete'])
</script>

<template>
  <div class="table-shell">
    <table class="items-table">
      <thead>
        <tr>
          <th>Title</th>
          <th>Category</th>
          <th>Status</th>
          <th>Score</th>
          <th>Active</th>
          <th>Updated</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in items" :key="item.id">
          <td>
            <p class="item-title">{{ item.title }}</p>
            <p class="item-note">{{ item.note || 'No note' }}</p>
          </td>
          <td>
            <span class="chip">{{ item.category }}</span>
          </td>
          <td>
            <span class="chip status">{{ item.status }}</span>
          </td>
          <td>{{ item.score }}</td>
          <td>
            <span :class="['active-pill', item.isActive ? 'on' : 'off']">
              {{ item.isActive ? 'Yes' : 'No' }}
            </span>
          </td>
          <td>{{ new Date(item.updatedAt).toLocaleDateString() }}</td>
          <td class="actions-cell">
            <button class="action-btn" type="button" @click="emit('edit', item)">Edit</button>
            <button class="action-btn danger" type="button" @click="emit('delete', item)">
              Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
