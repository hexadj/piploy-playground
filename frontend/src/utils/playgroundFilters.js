export function filterPlaygroundItems(items, { search, category, activeOnly }) {
  const normalizedSearch = search.trim().toLowerCase()

  return items.filter((item) => {
    const matchesSearch =
      normalizedSearch === '' ||
      item.title.toLowerCase().includes(normalizedSearch) ||
      (item.note ?? '').toLowerCase().includes(normalizedSearch)
    const matchesCategory = category === 'all' || item.category === category
    const matchesActive = !activeOnly || item.isActive

    return matchesSearch && matchesCategory && matchesActive
  })
}
