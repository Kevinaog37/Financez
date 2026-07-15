<template>
  <div class="accountTable-container">
    <div class="accountTable-header px-2 mb-1">
      <div>Cuentas</div>
      <div>Ver todas</div>
    </div>
    <div class="accountTable-body">
      <div class="accountTable-body-item">
        <div class="accountTable-body-item-logo">
          <div>
            <i class="bi bi-database-gear"></i>
          </div>
        </div>
        <div class="accountTable-body-item-description">
          <div>Cuenta principal</div>
          <div>**** 1234</div>
        </div>
        <div class="accountTable-body-item-amount">
          <div>$12,650.00</div>
          <div>COP</div>
        </div>
      </div>

      <div class="accountTable-body-item">
        <div class="accountTable-body-item-logo">
          <div>
            <i class="bi bi-database-gear"></i>
          </div>
        </div>
        <div class="accountTable-body-item-description">
          <div>Cuenta principal</div>
          <div>**** 1234</div>
        </div>
        <div class="accountTable-body-item-amount">
          <div>$12,650.00</div>
          <div>COP</div>
        </div>
      </div>

      <div class="accountTable-body-item">
        <div class="accountTable-body-item-logo">
          <div>
            <i class="bi bi-database-gear"></i>
          </div>
        </div>
        <div class="accountTable-body-item-description">
          <div>Cuenta principal</div>
          <div>**** 1234</div>
        </div>
        <div class="accountTable-body-item-amount">
          <div>$12,650.00</div>
          <div>COP</div>
        </div>
      </div>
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
  border-radius: 0.25rem;
  background-color: white;
  box-shadow: 0 0 10px 1px rgb(245, 245, 245);
}

.accountTable-body-item {
  display: flex;
  padding: 0.5rem 0.75rem;
  border-bottom: solid 1px rgb(245, 245, 245);
}
.accountTable-body-item-logo div {
  width: fit-content;
  background-color: #3ba655;
  border-radius: 0.5rem;
  padding: 0.25rem 0.75rem;
  margin-right: 1rem;
}

.accountTable-body-item-logo i {
  color: white;
  font-size: 2rem;
}

.accountTable-body-item-description {
  display: flex;
  justify-content: center;
  flex-direction: column;
}
.accountTable-body-item-amount {
  flex-grow: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  text-align: right;
}
</style>
