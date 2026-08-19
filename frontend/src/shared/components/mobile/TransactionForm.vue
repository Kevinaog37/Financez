<script setup lang="ts">
import AccountTableItem from '@/shared/components/mobile/AccountTableItem.vue'
import { ref } from 'vue'

const transactionForm = ref({
  type: null,
  account: null,
  amount: 0,
  description: '',
  date: null,
  origin: null,
  destination: null,
})

async function save() {
  const response = await fetch('/api/transactions', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(transactionForm.value),
  })

  const data = await response.json()
  console.log(data)
}
</script>
<template>
  <div class="content-container pt-1">
    <div class="transactionForm-container">
      <form id="transactionForm" action="#" @submit.prevent="">
        <div class="transactionForm-body px-3 pt-3">
          <div class="transactionType-container mb-3">
            <div class="transactionType-item green-one active">
              <div>Logo</div>
              <div>Income</div>
            </div>
            <div class="transactionType-item red-one ms-2">
              <div>Logo</div>
              <div>Revenue</div>
            </div>
            <div class="transactionType-item gray-one ms-2">
              <div>Logo</div>
              <div>Transaction</div>
            </div>
          </div>

          <div class="fw-semibold">Account</div>
          <div class="transactionAccount-container mb-3">
            <AccountTableItem></AccountTableItem>
          </div>

          <div class="fw-semibold">Amount</div>
          <div class="input-custom-body mb-3">
            <div class="input-custom-body-item">
              <div class="input-custom-body-item-amount w-100">
                <div>$</div>
                <div class="w-100">
                  <input type="text" inputmode="numeric" placeholder="Amount" class="w-100" />
                </div>
              </div>
              <div class="input-custom-body-item-current me-2">COP</div>
              <div class="input-custom-body-item-drop me-2"><i class="bi bi-chevron-down"></i></div>
            </div>
          </div>

          <div class="fw-semibold">Date</div>
          <div class="input-custom-body mb-3">
            <div class="input-custom-body-item">
              <div class="input-custom-body-item-description w-100">
                <input type="date" placeholder="Date" class="border-0" />
              </div>
            </div>
          </div>

          <div class="fw-semibold">Description</div>
          <div class="input-custom-body mb-3">
            <div class="input-custom-body-item">
              <div class="input-custom-body-item-description w-100">
                <textarea placeholder="Description" class="border-0"></textarea>
              </div>
            </div>
          </div>
        </div>
        <div class="transactionForm-footer mt-3 mb-5 px-3">
          <div class="w-100 me-3"><button class="gray-one shadow-sm">Cancel</button></div>
          <div class="w-100"><button class="green-one shadow-sm" @click="save">Save</button></div>
        </div>
      </form>
    </div>
  </div>
</template>

<style scoped>
.content-container {
  width: 100%;
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
}

.transactionForm-container {
  width: 100%;
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
}

#transactionForm {
  width: 100%;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.transactionForm-body {
  overflow-y: scroll;
  flex-grow: 1;
}

.transactionType-container {
  width: 100%;
  display: flex;
  flex-grow: 1;
  padding: 0.5rem;
  background-color: white;
  border-radius: 1.5rem;
  box-shadow: 0 0 2rem rgb(232, 232, 232);
}

.transactionType-item {
  padding: 0.75rem;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  border-radius: 1.5rem;
}

.active {
  border: 1px solid green;
  font-weight: bold;
}

.transactionAccount-container {
  width: 100%;
  display: flex;
  flex-grow: 1;
  background-color: white;
  border-radius: 1rem;
  box-shadow: 0 0 2rem rgb(232, 232, 232);
}

.transactionForm-footer {
  width: 100%;
  display: flex;
}
</style>
