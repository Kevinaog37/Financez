<style>
.sidebar-container {
  background-color: #0080ff;
  width: 100dvw;
  height: 9dvh;
  position: absolute;
  bottom: 0;
  display: flex;
}

.sidebar-item {
  color: white;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
}

.selected {
  background-color: #0062ff;
}
</style>

<template>
  <div class="sidebar-container">
    <div class="sidebar-item">Config</div>
    <div class="sidebar-item selected">Dashboard</div>
    <div class="sidebar-item">Accounts</div>
  </div>
</template>

<script setup lang="ts"></script>
