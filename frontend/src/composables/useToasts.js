import { ref } from 'vue'

let toastId = 0

export function useToasts() {
  const toasts = ref([])

  const pushToast = (type, message) => {
    const id = ++toastId
    const toast = { id, type, message }
    toasts.value = [...toasts.value, toast]

    window.setTimeout(() => {
      toasts.value = toasts.value.filter((entry) => entry.id !== id)
    }, 3500)
  }

  return {
    toasts,
    success: (message) => pushToast('success', message),
    error: (message) => pushToast('error', message),
    info: (message) => pushToast('info', message),
  }
}
