import { defineStore } from 'pinia'
import { b } from 'tailwindcss/dist/types-WlZgYgM8';

interface ModalState {
    isVisible: boolean
    isLastStep: boolean
}
export const useProjectModalStore = defineStore('projectModalStore', {
  state: () : ModalState => {
    return {
      isVisible: false,
      isLastStep: false
    }
  },
  actions: {
    toggleModal(value: boolean) {
      this.isVisible = value
      this.isLastStep = false
        if (value) {
            const parent = document.querySelector('.first-step__first-input_autofocus')
            const input = parent?.querySelector<HTMLInputElement>('.input')
            input?.focus()
        }
    },
    setLastStep() { this.isLastStep = true }
  },
})
