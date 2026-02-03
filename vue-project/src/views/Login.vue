<template>
  <div class="login-card">
    <h1>Login Admin</h1>

    <form @submit.prevent="login">
      <input
        v-model="email"
        type="email"
        placeholder="Email"
        required
      />

      <input
        v-model="password"
        type="password"
        placeholder="Mot de passe"
        required
      />

      <button type="submit" :disabled="loading">
        {{ loading ? 'Connexion...' : 'Se connecter' }}
      </button>
    </form>

    <p class="message">{{ message }}</p>
  </div>
</template> 

<script setup>
import { useLogin } from '../login.js'

const { email, password, message, loading, login } = useLogin()
</script>

<style>
body {
  background: #f4f6f8;
  font-family: Arial, sans-serif;
}

.login-card {
  max-width: 400px;
  margin: 80px auto;
  padding: 25px;
  border: 1px solid #ddd;
  border-radius: 10px;
  background: white;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

h1 {
  text-align: center;
  margin-bottom: 20px;
}

input {
  width: 100%;
  padding: 10px;
  margin-bottom: 12px;
  border-radius: 6px;
  border: 1px solid #ccc;
}

input:focus {
  outline: none;
  border-color: #3498db;
}

button {
  width: 100%;
  padding: 10px;
  border: none;
  border-radius: 6px;
  background: #3498db;
  color: white;
  font-weight: bold;
  cursor: pointer;
}

button:disabled {
  background: #95a5a6;
  cursor: not-allowed;
}

.message {
  margin-top: 15px;
  text-align: center;
}
</style>
