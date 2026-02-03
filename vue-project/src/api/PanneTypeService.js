import axios from 'axios'

const API_URL = 'http://localhost:8000/api/panne-types'

export async function createPanneType(data) {
  try {
    
    const response = await axios.post(API_URL, data)
    return response.data
  } catch (error) {
    // Erreur avec réponse du backend (400, 422, 500...)
    if (error.response) {
      console.error('❌ Erreur API (response):', {
        status: error.response.status,
        data: error.response.data,
      })

      throw new Error(
        error.response.data.message ||
        'Erreur côté serveur lors de la création'
      )
    }

    // Erreur de requête (serveur inaccessible)
    if (error.request) {
      console.error('❌ Erreur réseau (request):', error.request)
      throw new Error('Serveur inaccessible (Laravel non démarré ?)')
    }

    // Autre erreur JS
    console.error('❌ Erreur inconnue:', error.message)
    throw new Error(error.message)
  }
}

export async function getPanneTypes() {
  try {
    const response = await axios.get(API_URL)
    return response.data
  } catch (error) {
    if (error.response) {
      console.error('❌ Erreur API (response):', error.response.data)
      throw new Error('Erreur lors du chargement des données')
    }

    if (error.request) {
      console.error('❌ Erreur réseau:', error.request)
      throw new Error('Impossible de contacter le serveur')
    }

    console.error('❌ Erreur inconnue:', error.message)
    throw new Error(error.message)
  }
}

export async function deletePanneTypeById(id){
  try {
    await axios.delete(`${API_URL}/${id}`)
    return { success: true, message: 'Intervention supprimée avec succès ✅' }
  } catch (error) {
    console.error('Erreur lors de la suppression :', error)
    
    // Essaie de récupérer le message d'erreur du backend
    const message = error.response?.data?.message || 'Erreur lors de la suppression ❌'
    return { success: false, message }
  }
}

export async function getMontantTotal() {
  try {
    const response = await axios.get(`${API_URL}/montantTotal`)
    return response.data.total_montant
  } catch (error) {
    console.error('Erreur récupération montant total:', error)
    return 0
  }
}

