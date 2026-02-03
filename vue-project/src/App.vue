<template>
  <!-- Toutes les pages (Login, Dashboard…) s’affichent ici -->
  <router-view />
</template>

<script setup>
// Pas besoin d'importer le router ici, il est déjà injecté via main.js
</script>

<style>
/* Optionnel : style global léger */
body {
  margin: 0;
  font-family: Arial, sans-serif;
  background-color: #f4f6f8;
}
</style>
