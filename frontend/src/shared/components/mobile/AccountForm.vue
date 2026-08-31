<script setup lang="ts">
import { ref } from 'vue'
import { useAccountStore } from '@/app/stores/accountStore'
import { useDialogStore } from '@/app/stores/dialog'

const dialog = useDialogStore()
const accountStore = useAccountStore()
const form = ref({ name: '', currency: 'COP' })
const error = ref('')
const loading = ref(false)

async function submit() {
  error.value = ''
  loading.value = true

  try {
    await accountStore.create(form.value)
    dialog.close()
  } catch (requestError) {
    error.value = requestError instanceof Error ? requestError.message : 'Ocurrió un error inesperado.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <form class="account-form px-3 pb-4" @submit.prevent="submit">
    <h2 class="fs-5 fw-semibold mb-4">Nueva cuenta</h2>

    <label class="form-label" for="account-name">Nombre</label>
    <input
      id="account-name"
      v-model.trim="form.name"
      class="form-control mb-3"
      maxlength="100"
      placeholder="Ej. Bancolombia"
      required
    />

    <label class="form-label" for="account-currency">Moneda</label>
    <select id="account-currency" v-model="form.currency" class="form-select mb-3">
      <option value="COP">COP — Peso colombiano</option>
    </select>

    <p v-if="error" class="text-danger mb-3" role="alert">{{ error }}</p>

    <button class="btn btn-primary w-100" type="submit" :disabled="loading">
      {{ loading ? 'Creando cuenta…' : 'Crear cuenta' }}
    </button>
  </form>
</template>
