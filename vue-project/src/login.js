import { ref } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

export function useLogin() {

  const email = ref('admin@example.com')
  const password = ref('admin123')
  const message = ref('')
  const loading = ref(false)

  const router = useRouter() // ✅ récupérer ici, au niveau de useLogin

  const login = async () => {
    loading.value = true
    try {
      const res = await axios.post('http://localhost:8000/api/login', {
        email: email.value,
        password: password.value
      })

      message.value = res.data.message + ' - ' + res.data.admin.name

      // Navigation après login
      router.push('/dashboard')

    } catch (err) {
      message.value =
        err.response?.data?.message ||
        'Erreur réseau'
    } finally {
      loading.value = false
    }
  }

  return { email, password, message, loading, login }
}
