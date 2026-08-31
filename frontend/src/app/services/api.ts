import { useUserStore } from '@/app/stores/userStore'
import { API_URL } from '@/config'

interface ApiResponse<T> {
  success: boolean
  message?: string
  data: T
}

export class ApiError extends Error {}

const apiBaseUrl = API_URL.replace(/\/$/, '')

export async function apiRequest<T>(path: string, options: RequestInit = {}): Promise<T> {
  const store = useUserStore()
  const headers = new Headers(options.headers)

  headers.set('Accept', 'application/json')

  if (options.body) {
    headers.set('Content-Type', 'application/json')
  }

  if (store.token) {
    headers.set('Authorization', `Bearer ${store.token}`)
  }

  const response = await fetch(`${apiBaseUrl}${path}`, { ...options, headers })
  const payload = (await response.json().catch(() => null)) as ApiResponse<T> | null

  if (!response.ok || !payload?.success) {
    throw new ApiError(payload?.message ?? 'No fue posible completar la solicitud.')
  }

  return payload.data
}
