<script setup lang="ts">
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import { useAccountStore } from '@/app/stores/accountStore'
import { useDialogStore } from '@/app/stores/dialog'
import AccountForm from './AccountForm.vue'
import AccountTableItem from './AccountTableItem.vue'

const dialog = useDialogStore()
const accountStore = useAccountStore()
const { accounts, error, loading } = storeToRefs(accountStore)

function openAccountForm() {
  dialog.open(AccountForm, {})
}

onMounted(() => {
  if (accounts.value.length === 0) {
    accountStore.load()
  }
})
</script>

<template>
  <div class="accountTable-container">
    <div class="accountTable-header px-2 mb-1">
      <div class="fw-bold">Cuentas</div>
      <button class="btn btn-link p-0 fw-semibold" type="button" @click="openAccountForm">
        Nueva cuenta
      </button>
    </div>
    <div class="accountTable-body">
      <div v-if="loading" class="accountTable-message">Cargando cuentas…</div>
      <div v-else-if="error" class="accountTable-message text-danger">
        {{ error }}
        <button class="btn btn-link p-0 ms-1" type="button" @click="accountStore.load()">
          Reintentar
        </button>
      </div>
      <div v-else-if="accounts.length === 0" class="accountTable-message">
        Aún no tienes cuentas. Crea la primera para empezar.
      </div>
      <AccountTableItem v-for="account in accounts" v-else :key="account.id" :account="account" />
    </div>
  </div>
</template>

<style>
.accountTable-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  width: 92dvw;
}
.accountTable-header {
  width: 100%;
  display: flex;
  justify-content: space-between;
}

.accountTable-body {
  width: 100%;
  border-radius: 1rem;
  background-color: white;
  box-shadow: 0 0 10px 1px rgb(245, 245, 245);
}

.accountTable-message {
  padding: 1.25rem;
  text-align: center;
}
</style>
