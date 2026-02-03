import axios from 'axios'

const API_URL = 'http://localhost:8000/api/firebase/users'

export async function getClients() {
  try {
    const response = await axios.get(API_URL)
    const users = response.data

    // Compter les utilisateurs
    const totalUsers = users.length
    console.log('Nombre total d’utilisateurs :', totalUsers)

    return { users, totalUsers } // on renvoie aussi le nombre si besoin
  } catch (error) {
    console.error('❌ Erreur récupération clients:', error)

    if (error.response) {
      throw new Error(
        error.response.data.message ||
        'Erreur serveur lors du chargement des clients'
      )
    }

    throw new Error('Serveur inaccessible')
  }
}
