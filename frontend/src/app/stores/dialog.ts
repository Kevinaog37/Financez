import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Component } from 'vue'

export const useDialogStore = defineStore('dialog', () => {
  const show = ref(false)
  const component = ref<Component | null>(null)
  const props = ref<Record<string, unknown>>({})

  function open(comp: Component | null, componentProps = {}) {
    comp != null ? (component.value = comp) : ''
    props.value = componentProps
    show.value = true
  }

  function close() {
    show.value = false
    component.value = null
    props.value = {}
  }

  return {
    show,
    component,
    props,
    open,
    close,
  }
})
