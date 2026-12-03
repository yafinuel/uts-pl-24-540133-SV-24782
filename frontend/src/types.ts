export interface Category {
  id: number
  name: string
}

export interface Product {
  id: number
  sku: string
  name: string
  price: number
  stock: number
  category: Category
}

export interface RestockPlan {
  id: number
  user_id: number
  product_id: number
  target_qty: number
  notes: string | null
  product: {
    id: number
    sku: string
    name: string
    stock: number
  }
  created_at: string
  updated_at: string
}

export interface Paginated<T> {
  data: T[]
  links: {
    first: string | null
    last: string | null
    prev: string | null
    next: string | null
  }
  meta: {
    current_page: number
    last_page: number
    per_page: number
    total: number
  }
}
