const API_BASE_URL = '/api'

async function requestJson(path, options = {}) {
  const response = await fetch(`${API_BASE_URL}${path}`, {
    headers: {
      'Content-Type': 'application/json',
      ...(options.headers ?? {}),
    },
    ...options,
  })

  if (!response.ok) {
    let payload = null
    try {
      payload = await response.json()
    } catch {
      payload = null
    }

    const error = new Error(payload?.detail ?? `HTTP ${response.status}`)
    error.status = response.status
    error.payload = payload
    throw error
  }

  if (response.status === 204) {
    return null
  }

  return response.json()
}

export async function fetchPlaygroundItems() {
  const payload = await requestJson('/playground-items')
  return payload.items ?? []
}

export async function fetchPlaygroundStats() {
  const payload = await requestJson('/playground-stats')
  return (
    payload.stats ?? {
      totalItems: 0,
      activeItems: 0,
      readyItems: 0,
      averageScore: 0,
    }
  )
}

export async function createPlaygroundItem(itemInput) {
  const payload = await requestJson('/playground-items', {
    method: 'POST',
    body: JSON.stringify(itemInput),
  })

  return payload.item
}

export async function updatePlaygroundItem(itemId, itemInput) {
  const payload = await requestJson(`/playground-items/${itemId}`, {
    method: 'PUT',
    body: JSON.stringify(itemInput),
  })

  return payload.item
}

export async function deletePlaygroundItem(itemId) {
  await requestJson(`/playground-items/${itemId}`, {
    method: 'DELETE',
  })
}
