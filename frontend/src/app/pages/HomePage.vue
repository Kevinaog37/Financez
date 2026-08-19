<script setup lang="ts">
import LoginCard from '@/shared/components/LoginCard.vue'
import RegisterCard from '@/shared/components/RegisterCard.vue'
import { ref } from 'vue'
const type = ref(1)
</script>

<template>
  <LoginCard v-if="type === 1" v-model:type="type"></LoginCard>
  <RegisterCard v-if="type === 2" v-model:type="type"></RegisterCard>
</template>
