import { defineStore } from 'pinia'

interface BurgerMenuState {
    isVisible: boolean
}
export const useBurgerMenuStore = defineStore('burgerMenuStore', {
  state: (): BurgerMenuState => {
    return {
      isVisible: false,
    }
  },
  actions: {
    toggleMenu(value: boolean) {
      this.isVisible = value
    },
  },
})
