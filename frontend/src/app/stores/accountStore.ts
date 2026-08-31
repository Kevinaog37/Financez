import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import { createAccount, listAccounts, type Account, type CreateAccountInput } from '@/app/services/accounts'

export const useAccountStore = defineStore('accounts', () => {
  const accounts = ref<Account[]>([])
  const loading = ref(false)
  const error = ref('')
  const totalBalance = computed(() =>
    accounts.value.reduce((total, account) => total + Number(account.balance), 0),
  )

  async function load() {
    loading.value = true
    error.value = ''

    try {
      accounts.value = await listAccounts()
    } catch (requestError) {
      error.value = requestError instanceof Error ? requestError.message : 'No fue posible cargar las cuentas.'
    } finally {
      loading.value = false
    }
  }

  async function create(input: CreateAccountInput) {
    const account = await createAccount(input)
    accounts.value.push(account)
    accounts.value.sort((first, second) => first.name.localeCompare(second.name))

    return account
  }

  return { accounts, loading, error, totalBalance, load, create }
})
