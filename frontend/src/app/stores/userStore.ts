import { defineStore } from 'pinia'
import { ref } from 'vue'

interface User {
  id: number
  name: String
  lastanme: String
  username: String
  email: String
  birthdate: Date
}

export const useUserStore = defineStore(
  'userStore',
  () => {
    const token = ref<string | null>(null)
    const user = ref<User | null>(null)
    const isAuthenticated = ref<Boolean>(false)

    return { token, user, isAuthenticated }
  },
  {
    persist: true,
  },
)
