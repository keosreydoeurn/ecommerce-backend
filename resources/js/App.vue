<template>
  <div id="app">
    <AppNav />
    <router-view />
    <AppFooter />
  </div>
</template>

<script setup>
import AppNav from './components/AppNav.vue'
import AppFooter from './components/AppFooter.vue'
</script>

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

#app {
  min-height: 100vh;
  background: #1A1A2E;
  color: #fff;
}
</style>