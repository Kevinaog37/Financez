<script setup lang="ts">
import type { Account } from '@/app/services/accounts'

defineProps<{ account: Account }>()

function formatBalance(account: Account): string {
  return new Intl.NumberFormat('es-CO', {
    style: 'currency',
    currency: account.currency,
    maximumFractionDigits: 2,
  }).format(Number(account.balance))
}
</script>

<template>
  <div class="accountTable-body-item">
    <div class="accountTable-body-item-logo">
      <div>
        <i class="bi bi-database-gear"></i>
      </div>
    </div>
    <div class="accountTable-body-item-description">
      <div class="fw-semibold">{{ account.name }}</div>
      <div class="text-capitalize">{{ account.role }}</div>
    </div>
    <div class="accountTable-body-item-amount">
      <div class="fw-semibold">{{ formatBalance(account) }}</div>
      <div>{{ account.currency }}</div>
    </div>
  </div>
</template>
<style>
.accountTable-body-item {
  display: flex;
  padding: 0.6rem 0.75rem;
  border-bottom: solid 1px rgb(245, 245, 245);
  width: 100%;
}
.accountTable-body-item-logo div {
  width: fit-content;
  background-color: #3ba655;
  border-radius: 0.75rem;
  padding: 0.2rem 0.7rem;
  margin-right: 1rem;
}

.accountTable-body-item-logo i {
  color: white;
  font-size: 2rem;
}

.accountTable-body-item-description {
  display: flex;
  justify-content: center;
  flex-direction: column;
}
.accountTable-body-item-amount {
  flex-grow: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  text-align: right;
}
</style>
