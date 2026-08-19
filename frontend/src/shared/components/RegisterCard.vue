<script setup lang="ts">
import { ref } from 'vue'
import { API_URL } from '@/config'

//Properties
const registerForm = ref({
  name: 'Kevin Arlex',
  lastname: 'Osorio Gonzalez',
  document: '1007376706',
  birthdate: '2001/06/20',
  username: 'kevinaog',
  password: '37',
})

//Father properties
const type = defineModel('type')

function toggletype() {
  type.value = 1
}

async function register() {
  const options = {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(registerForm.value),
  }

  try {
    console.log(API_URL)
    const response = await fetch('/api/users', options)
    const data = await response.json()
    console.log(data.message)
  } catch (error) {
    if (error instanceof Error) {
      console.log(error.name)
      console.log(error.message)
    } else {
      console.log('Error desconocido:', error)
    }
  }
}
</script>
<template>
  <div class="container">
    <div class="login-card mb-5">
      <div class="login-card-header p-4 mb-4">
        <h1 class="m-0 text-center">Finances</h1>
        <h6 class="m-0 text-center">Take the control</h6>
      </div>
      <div class="login-card-body">
        <form @submit.prevent="register" class="all-center dir-column">
          <div class="mb-3 w-75">
            <input
              class="btn-custom"
              type="text"
              v-model="registerForm.name"
              name="name"
              placeholder="Name"
            />
          </div>

          <div class="mb-3 w-75">
            <input
              class="btn-custom"
              type="text"
              v-model="registerForm.lastname"
              name="name"
              placeholder="Lastname"
            />
          </div>

          <div class="mb-3 w-75">
            <input
              class="btn-custom"
              type="text"
              v-model="registerForm.document"
              name="name"
              placeholder="Document"
            />
          </div>

          <div class="mb-3 w-75">
            <input
              class="btn-custom"
              type="date"
              v-model="registerForm.birthdate"
              name="name"
              placeholder="Birthdate"
            />
          </div>

          <div class="mb-3 w-75">
            <input
              class="btn-custom"
              type="text"
              v-model="registerForm.username"
              name="username"
              placeholder="Username"
            />
          </div>

          <div class="mb-3 w-75">
            <input
              class="btn-custom"
              v-model="registerForm.password"
              type="password"
              name="password"
              placeholder="Password"
            />
          </div>

          <div class="w-75 mb-3">
            <button type="submit" class="btn btn-primary form-control">Submit</button>
          </div>

          <div class="text-center fs-6">
            <span>Already have an account?</span>
            &nbsp;
            <a href="#" @click="toggletype">Login</a>
          </div>
        </form>
      </div>
      <div class="login-card-body py-3">
        <div class="powered-text">By Softvin</div>
      </div>
    </div>
  </div>
</template>
<style>
.container {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100dvw;
  height: 100dvh;
}

.all-center {
  display: flex;
  justify-content: center;
  align-items: center;
}

.dir-column {
  flex-direction: column;
}

.login-card {
  background-color: white;
  box-shadow: 0 0 15px #b7b7b7;
  border-radius: 0.75rem;
  width: 23dvw;
}

.login-card-header {
  background-color: #0080ff;
  color: white;
  border-radius: 0.75rem 0.75rem 0 0;
}

.btn-custom {
  border: 1px solid #0080ff;
  border-radius: 0.25rem;
  padding-top: 0.5rem;
  padding-left: 0.75rem;
  padding-bottom: 0.5rem;
  outline: none;
  width: 100%;
}

.powered-text {
  text-align: center;
  color: rgb(218, 218, 218);
  font-size: 12px;
}

/* Hasta 575.98px */
@media (max-width: 575.98px) {
  .login-card {
    width: 85%;
  }
}

/* Hasta 767.98px */
@media (max-width: 767.98px) {
}

/* Hasta 991.98px */
@media (max-width: 991.98px) {
}

/* Hasta 1199.98px */
@media (max-width: 1199.98px) {
}

/* Hasta 1399.98px */
@media (max-width: 1399.98px) {
}
</style>
