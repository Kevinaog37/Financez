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

<template>
  <div class="container">
    <div class="login-card mb-5">
      <div class="login-card-header p-4 mb-4">
        <h1 class="m-0 text-center">Finances</h1>
        <h6 class="m-0 text-center">Take the control</h6>
      </div>
      <div class="login-card-body">
        <form method="POST" action="/dashboard" class="all-center dir-column">
          <div class="mb-3 w-75">
            <input class="btn-custom" type="text" name="username" placeholder="Username" />
          </div>

          <div class="mb-3 w-75">
            <input class="btn-custom" type="password" name="password" placeholder="Password" />
          </div>

          <div class="w-75">
            <button type="submit" class="btn btn-primary form-control">Login</button>
          </div>
        </form>
      </div>
      <div class="login-card-body py-3">
        <div class="powered-text">By Softvin</div>
      </div>
    </div>
  </div>
</template>

<script lang="ts"></script>
