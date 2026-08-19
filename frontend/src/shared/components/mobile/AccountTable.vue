<script setup lang="ts">
import AccountTableItem from './AccountTableItem.vue'
</script>

<template>
  <div class="accountTable-container">
    <div class="accountTable-header px-2 mb-1">
      <div class="fw-bold">Cuentas</div>
      <div class="fw-semibold">Ver todas</div>
    </div>
    <div class="accountTable-body">
      <AccountTableItem v-for="n in 3" :key="n"></AccountTableItem>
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
</style>
