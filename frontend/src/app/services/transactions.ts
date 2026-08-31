import { apiRequest } from './api'

export interface CreateIncomeInput {
  account_id: number
  amount: string
  description?: string
  occurred_on: string
}

export interface TransactionEntry {
  id: number
  account_id: number
  account_name: string
  direction: 'inflow' | 'outflow'
  amount: string
}

export interface Transaction {
  id: number
  type: 'income'
  description: string | null
  occurred_on: string
  created_at: string
  entries: TransactionEntry[]
}

export function createIncome(input: CreateIncomeInput): Promise<Transaction> {
  return apiRequest<Transaction>('/transactions', {
    method: 'POST',
    body: JSON.stringify(input),
  })
}
