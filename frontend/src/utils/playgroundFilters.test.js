import { describe, expect, it } from 'vitest'
import { filterPlaygroundItems } from './playgroundFilters'

const sampleItems = [
  {
    id: 1,
    title: 'Design system audit',
    category: 'ui',
    status: 'ready',
    score: 88,
    isActive: true,
    note: 'Cards and spacing',
  },
  {
    id: 2,
    title: 'Migration baseline',
    category: 'database',
    status: 'ready',
    score: 91,
    isActive: false,
    note: 'Migration pipeline test',
  },
  {
    id: 3,
    title: 'Rollback rehearsal',
    category: 'deploy',
    status: 'draft',
    score: 60,
    isActive: true,
    note: 'Canary rollback',
  },
]

describe('filterPlaygroundItems', () => {
  it('filters by search, category and active flag together', () => {
    const results = filterPlaygroundItems(sampleItems, {
      search: 'design',
      category: 'ui',
      activeOnly: true,
    })

    expect(results).toHaveLength(1)
    expect(results[0].id).toBe(1)
  })

  it('returns all rows when no filters are active', () => {
    const results = filterPlaygroundItems(sampleItems, {
      search: '',
      category: 'all',
      activeOnly: false,
    })

    expect(results).toHaveLength(3)
  })
})
