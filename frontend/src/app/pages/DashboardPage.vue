<script setup lang="ts">
import { storeToRefs } from 'pinia'
import { useAccountStore } from '@/app/stores/accountStore'
//import AccountCard from '@/shared/components/AccountCard.vue'
import NavbarMenu from '@/shared/components/mobile/NavbarMenu.vue'
import HeaderBar from '@/shared/components/HeaderBar.vue'
import AccountTable from '@/shared/components/mobile/AccountTable.vue'

const { totalBalance } = storeToRefs(useAccountStore())

function formatTotal(value: number): string {
  return new Intl.NumberFormat('es-CO', {
    style: 'currency',
    currency: 'COP',
    maximumFractionDigits: 2,
  }).format(value)
}
</script>

<template>
  <div class="body-content">
    <div class="headerBar-container"><HeaderBar></HeaderBar></div>
    <div class="all-center">
      <div class="balance-card py-3 px-3">
        <div class="balance-text">Saldo total</div>
        <div class="balance-text-bold py-1">{{ formatTotal(totalBalance) }}</div>
        <div class="balance-text">En todas tus cuentas</div>
      </div>
    </div>
    <div class="pt-3 all-center">
      <AccountTable />
    </div>
    <div></div>
    <NavbarMenu></NavbarMenu>
  </div>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap');

* {
  font-family: inter;
}

.body-content {
  height: 100dvh;
  width: 100dvw;
  background-color: rgb(248, 248, 248);
  position: relative;
}

.headerBar-container {
  height: fit-content;
}

.balance-card {
  position: relative;
  color: white;
  background: radial-gradient(#3f4ca0, #142281);
  border-radius: 1rem;
  display: flex;
  flex-direction: column;
  width: 92dvw;
  /* #3f4ca0; #1f2a71;*/
}

.balance-text {
  font-size: 0.9rem;
  color: rgb(255, 255, 255);
}

.balance-text-bold {
  font-size: 1.7rem;
  font-weight: 600;
  color: rgb(255, 255, 255);
}
</style>
