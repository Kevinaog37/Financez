import { apiRequest } from './api'

export interface Account {
  id: number
  name: string
  logo: string | null
  currency: string
  status: 'active' | 'archived'
  role: 'owner' | 'editor' | 'viewer'
  balance: string
}

export interface CreateAccountInput {
  name: string
  currency: string
  logo?: string | null
}

export function listAccounts(): Promise<Account[]> {
  return apiRequest<Account[]>('/accounts')
}

export function createAccount(input: CreateAccountInput): Promise<Account> {
  return apiRequest<Account>('/accounts', {
    method: 'POST',
    body: JSON.stringify(input),
  })
}
