import { defineStore } from 'pinia'
import { ref } from 'vue'

interface User {
  id: number
  name: string
  lastname: string
  username: string
  email?: string
  birthdate: string
}

export const useUserStore = defineStore(
  'userStore',
  () => {
    const token = ref<string | null>(null)
    const user = ref<User | null>(null)
    const isAuthenticated = ref(false)

    return { token, user, isAuthenticated }
  },
  {
    persist: true,
  },
)
