<script setup lang="ts">
import { useDialogStore } from '@/app/stores/dialog'
import TransactionForm from './TransactionForm.vue'
const dialog = useDialogStore()

function open() {
  dialog.open(TransactionForm, {})
}
</script>
<style scoped>
.sidebar-container {
  background-color: white;
  width: 100dvw;
  height: 9dvh;
  position: absolute;
  bottom: 0;
  display: flex;
  box-shadow: 0 -10px 1rem rgb(228, 228, 228);
}

.sidebar-item {
  color: rgba(0, 0, 0, 0.606);
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  width: 100%;
  cursor: pointer;
}

.sidebar-item i {
  font-size: 1.75rem !important;
}

.selected {
  color: #0062ff;
}

.circle-item {
  position: relative;
  border-radius: 50%;
  background-color: #0062ff;
  height: 75%;
  aspect-ratio: 1 / 1;
  transition:
    width 0.1s ease-in-out,
    height 0.1s ease-in-out,
    font-size 1s ease-in-out;
}

.circle-item::after {
  content: '+';
  font-size: 2.5rem;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -57%);
  position: absolute;
  color: white;
  transition: font-size 0.1s ease-in-out;
}

.circle-item:active {
  height: 85%;
  box-shadow: 0 0 10px #4089ff;
}

.circle-item:active::after {
  font-size: 3rem;
}
</style>

<template>
  <div class="sidebar-container">
    <div class="sidebar-item">
      <div><i class="bi bi-house-door-fill selected"></i></div>
      <div class="selected">Home</div>
    </div>
    <div class="sidebar-item">
      <div><i class="bi bi-credit-card"></i></div>
      <div>Accounts</div>
    </div>
    <div @click="open" class="sidebar-item">
      <div class="circle-item"></div>
    </div>
    <div class="sidebar-item">
      <div><i class="bi bi-calculator-fill"></i></div>
      <div>Budget</div>
    </div>
    <div class="sidebar-item">
      <div>
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="26"
          height="26"
          fill="currentColor"
          class="bi bi-three-dots"
          viewBox="0 0 16 16"
        >
          <path
            d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3"
          />
        </svg>
      </div>
      <div>More</div>
    </div>
  </div>
</template>

<script setup lang="ts"></script>
