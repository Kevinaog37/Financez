<script setup lang="ts">
import { useDialogStore } from '@/app/stores/dialog'

const dialog = useDialogStore()
</script>

<template>
  <Teleport to="body">
    <div v-if="dialog.show" class="dialog-container all-center">
      <div class="dialog">
        <div class="dialog-header">
          <div class="d-flex justify-content-end pe-3 pt-3">
            <div class="dialog-close all-center" @click="dialog.close()" />
          </div>
        </div>

        <div class="dialog-content">
          <component :is="dialog.component" v-bind="dialog.props" />
        </div>

        <div class="dialog-footer">
          <div class="dialog-footer-content"></div>
        </div>
      </div>
    </div>
  </Teleport>
</template>
<style>
.dialog-container {
  background-color: rgba(0, 0, 0, 0.201);
  width: 100dvw;
  height: 100dvh;
  position: absolute;
  top: 0;
}

.dialog {
  height: 100%;
  width: 98dvw;
  background-color: white;
  box-shadow: 0 0 3.5rem rgba(0, 0, 0, 0.763);
  border-radius: 1.85rem;
  display: flex;
  flex-direction: column;
}

.dialog-content {
  flex-grow: 1;
}

.dialog-close {
  color: rgb(190, 190, 190);
  font-size: large;
  position: relative;
  border-radius: 50%;
  border: 1px rgb(190, 190, 190) solid;
  width: 2.5rem;
  aspect-ratio: 1/1;
  cursor: pointer;
}
.dialog-close:active {
  filter: invert(1);
}

.dialog-close::before {
  content: 'X';
}

.dialog-footer {
  position: relative;
  width: 100%;
}

.dialog-footer-content {
  position: absolute;
}
</style>
