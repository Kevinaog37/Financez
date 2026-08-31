<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { useAccountStore } from '@/app/stores/accountStore'
import { createIncome } from '@/app/services/transactions'
import { useDialogStore } from '@/app/stores/dialog'

const dialog = useDialogStore()
const accountStore = useAccountStore()
const { accounts, loading: loadingAccounts } = storeToRefs(accountStore)
const form = ref({
  accountId: '',
  amount: '',
  description: '',
  occurredOn: new Date().toISOString().slice(0, 10),
})
const loading = ref(false)
const error = ref('')

const canSubmit = computed(() => accounts.value.length > 0 && !loading.value)

async function submit() {
  error.value = ''
  loading.value = true

  try {
    await createIncome({
      account_id: Number(form.value.accountId),
      amount: form.value.amount,
      description: form.value.description || undefined,
      occurred_on: form.value.occurredOn,
    })
    await accountStore.load()
    dialog.close()
  } catch (requestError) {
    error.value = requestError instanceof Error ? requestError.message : 'No fue posible registrar el ingreso.'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  if (accounts.value.length === 0) {
    accountStore.load()
  }
})
</script>

<template>
  <form class="transaction-form px-3 pb-4" @submit.prevent="submit">
    <h2 class="fs-5 fw-semibold mb-4">Registrar movimiento</h2>

    <div class="transaction-types mb-4">
      <button class="transaction-type transaction-type--active" type="button">Ingreso</button>
      <button class="transaction-type" type="button" disabled>Egreso próximamente</button>
      <button class="transaction-type" type="button" disabled>Transferencia próximamente</button>
    </div>

    <label class="form-label" for="transaction-account">Cuenta</label>
    <select
      id="transaction-account"
      v-model="form.accountId"
      class="form-select mb-3"
      required
      :disabled="loadingAccounts || accounts.length === 0"
    >
      <option value="" disabled>
        {{ loadingAccounts ? 'Cargando cuentas…' : 'Selecciona una cuenta' }}
      </option>
      <option v-for="account in accounts" :key="account.id" :value="account.id">
        {{ account.name }} — {{ account.currency }}
      </option>
    </select>

    <label class="form-label" for="transaction-amount">Monto</label>
    <input
      id="transaction-amount"
      v-model="form.amount"
      class="form-control mb-3"
      type="number"
      min="0.01"
      step="0.01"
      inputmode="decimal"
      placeholder="0"
      required
    />

    <label class="form-label" for="transaction-date">Fecha</label>
    <input id="transaction-date" v-model="form.occurredOn" class="form-control mb-3" type="date" required />

    <label class="form-label" for="transaction-description">Descripción</label>
    <textarea
      id="transaction-description"
      v-model.trim="form.description"
      class="form-control mb-3"
      maxlength="255"
      placeholder="Ej. Pago de nómina"
      rows="3"
    />

    <p v-if="accounts.length === 0 && !loadingAccounts" class="text-muted">
      Crea una cuenta antes de registrar un ingreso.
    </p>
    <p v-if="error" class="text-danger" role="alert">{{ error }}</p>

    <div class="d-flex gap-2 mt-4">
      <button class="btn btn-outline-secondary w-100" type="button" @click="dialog.close()">Cancelar</button>
      <button class="btn btn-primary w-100" type="submit" :disabled="!canSubmit">
        {{ loading ? 'Guardando…' : 'Guardar ingreso' }}
      </button>
    </div>
  </form>
</template>

<style scoped>
.transaction-types {
  display: grid;
  gap: 0.5rem;
  grid-template-columns: repeat(3, 1fr);
}

.transaction-type {
  border: 1px solid #dfe3eb;
  border-radius: 0.75rem;
  background: #f8f9fb;
  color: #6b7280;
  font-size: 0.75rem;
  min-height: 3.5rem;
  padding: 0.5rem;
}

.transaction-type--active {
  border-color: #2563eb;
  background: #eff6ff;
  color: #1d4ed8;
  font-weight: 600;
}
</style>
