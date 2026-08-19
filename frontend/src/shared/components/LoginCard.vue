<script setup lang="ts">
import { ref } from 'vue'
//  import { API_URL } from '@/config'
import { useUserStore } from '@/app/stores/userStore'
import router from '@/app/router'
import Swal from 'sweetalert2'

window.onerror = function (msg, url, line) {
  document.body.innerHTML += `<p>${msg} (${line})</p>`
}
//Pinia properties
const store = useUserStore()

//Father properties
const type = defineModel('type')

//Properties
//const router = useRouter()
const loginForm = ref({ username: 'kevinaog', password: '37' })
const loading = ref(false)

function toggletype() {
  type.value = 2
}
//Functions
async function login() {
  loading.value = true

  try {
    const response = await fetch('/api/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(loginForm.value),
    })

    const result = await response.json()

    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Error al iniciar sesión')
    }

    store.$patch({
      token: result.data.token,
      user: result.data.user,
      isAuthenticated: true,
    })

    await router.push('/dashboard')
  } catch (error) {
    const message = error instanceof Error ? error.message : 'Error interno del servidor'

    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: message,
    })
  } finally {
    loading.value = false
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
        <form @submit.prevent="login" class="all-center dir-column mb-3">
          <div class="mb-3 w-75">
            <input
              class="input-custom"
              type="text"
              v-model="loginForm.username"
              name="username"
              placeholder="Username"
            />
          </div>

          <div class="mb-3 w-75">
            <input
              class="input-custom"
              v-model="loginForm.password"
              type="password"
              name="password"
              placeholder="Password"
            />
          </div>
          <div class="w-75">
            <button type="submit" class="btn btn-primary form-control" :disabled="loading">
              <div v-if="!loading">Login</div>
              <div v-if="loading" class="spinner-border text-light m-0 p-0" role="status">
                <span class="sr-only"></span>
              </div>
            </button>
          </div>
        </form>
        <div class="text-center fs-6">
          <span>Don't you have an account?</span>
          &nbsp;
          <a href="#" @click="toggletype" class="pointe">Register</a>
        </div>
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
