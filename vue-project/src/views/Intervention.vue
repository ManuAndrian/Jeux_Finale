<template>
  <div class="intervention-page">
    <div class="page-header">
      <div class="header-icon-container">
        <svg class="header-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M14 7L17 10L21 6M3 17V20C3 20.5523 3.44772 21 4 21H8C8.55228 21 9 20.5523 9 20V17M3 17V12C3 11.4477 3.44772 11 4 11H9M3 17H9M9 17V11M9 11H20C20.5523 11 21 11.4477 21 12V17C21 17.5523 20.5523 18 20 18H9M9 11V7C9 6.44772 9.44772 6 10 6H13C13.5523 6 14 6.44772 14 7V11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div>
        <h1>Gestion des interventions</h1>
        <p class="page-subtitle">Créez et gérez les types d'intervention de votre système</p>
      </div>
    </div>

    <!-- Bouton Ajouter -->
    <div class="add-button-container">
      <button class="btn-add" @click="showForm = !showForm">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 4V20M4 12H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <span class="btn-text">Ajouter une intervention</span>
      </button>
    </div>

    <!-- Formulaire -->
    <div v-if="showForm" class="form-container">
      <form class="form-card" @submit.prevent="submitForm">
        <div class="form-header">
          <div class="form-icon-container">
            <svg class="form-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M14 7L17 10L21 6M5 20H19C20.1046 20 21 19.1046 21 18V6C21 4.89543 20.1046 4 19 4H5C3.89543 4 3 4.89543 3 6V18C3 19.1046 3.89543 20 5 20Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div>
            <h2>Nouvelle intervention</h2>
            <p>Remplissez les informations ci-dessous</p>
          </div>
        </div>

        <div class="form-body">
          <div class="form-row">
            <div class="form-group">
              <label>
                <svg class="field-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M3 7C3 5.34315 4.34315 4 6 4H18C19.6569 4 21 5.34315 21 7V17C21 18.6569 19.6569 20 18 20H6C4.34315 20 3 18.6569 3 17V7Z" stroke="currentColor" stroke-width="1.5"/>
                  <path d="M3 9H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                  <path d="M7 13H11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                Nom de l'intervention
              </label>
              <input v-model="form.nom" required placeholder="Ex: Réparation moteur" />
              <span class="field-hint">Nom unique de l'intervention</span>
            </div>
          </div>

          <div class="form-row two-columns">
            <div class="form-group">
              <label>
                <svg class="field-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12 6V12L15 15M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Durée (s)
              </label>
              <input type="number" v-model="form.duree" required placeholder="Ex: 2.5" />
              <span class="field-hint">Durée estimée</span>
            </div>

            <div class="form-group">
              <label>
                <svg class="field-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12 2V6M12 18V22M6 12H2M22 12H18M17.5 17.5L19 19M17.5 6.5L19 5M6.5 6.5L5 5M6.5 17.5L5 19M16 12C16 14.2091 14.2091 16 12 16C9.79086 16 8 14.2091 8 12C8 9.79086 9.79086 8 12 8C14.2091 8 16 9.79086 16 12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Prix (€)
              </label>
              <div class="price-input">
                <input type="number" v-model="form.prix" required placeholder="Ex: 150" />
                <span class="price-suffix">MGA</span>
              </div>
              <span class="field-hint">Prix HT</span>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>
                <svg class="field-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org2000/svg">
                  <path d="M4 6H20M4 12H20M4 18H11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Description
              </label>
              <textarea v-model="form.description" rows="3" placeholder="Décrivez les détails de l'intervention..."></textarea>
              <span class="field-hint">Optionnel</span>
            </div>
          </div>
        </div>

        <div class="form-footer">
          <div class="form-actions">
            <button type="button" class="btn-cancel" @click="resetForm">
              <svg class="action-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 18L18 6M6 6L18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              Annuler
            </button>
            <button type="submit" class="btn-save">
              <svg class="action-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              Enregistrer l'intervention
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>


  <!-- Tableau des types d'intervention -->
<div class="table-container" v-if="panneTypes.length">
  <h2 class="table-title">Types d'intervention existants</h2>
  <table class="panne-table">
    <thead>
      <tr>
        <th>Nom</th>
        <th>Durée (h)</th>
        <th>Prix (MGA)</th>
        <th>Description</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="type in panneTypes" :key="type.id">
        <td>{{ type.nom }}</td>
        <td>{{ type.duree }}</td>
        <td>{{ type.prix }}</td>
        <td>{{ type.description }}</td>
        <td class="actions">
          <!-- Icône Éditer -->
          <button class="btn-icon edit">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M12 20h9" stroke="#3498db" stroke-width="2" stroke-linecap="round"/>
              <path d="M16.5 3.5l4 4L7 21H3v-4L16.5 3.5z" stroke="#3498db" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
          <!-- Icône Supprimer -->
           <button
    class="btn-icon delete"
    @click="confirmDelete(type.id)"
  >
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
      <path d="M3 6h18" stroke="#e74c3c" stroke-width="2" stroke-linecap="round"/>
      <path d="M8 6v14c0 1.1046.8954 2 2 2h4c1.1046 0 2-.8954 2-2V6" stroke="#e74c3c" stroke-width="2" stroke-linecap="round"/>
      <path d="M10 10v6M14 10v6" stroke="#e74c3c" stroke-width="2" stroke-linecap="round"/>
    </svg>
  </button>
        </td>
      </tr>
    </tbody>
  </table>
</div>

<div v-else class="no-data">Aucun type d'intervention pour le moment...</div>
</template>

<script setup>
import '../assets/Intervention.css'
import { ref, onMounted } from 'vue' // <-- ajouté onMounted
import { createPanneType } from '@/api/PanneTypeService'
import { getPanneTypes,deletePanneTypeById } from '@/api/PanneTypeService.js'

const showForm = ref(false)

const form = ref({
  nom: 'Réparation moteur', // ← valeur par défaut
  duree: 2.5,               // valeur par défaut
  prix: 150,                 // valeur par défaut
  description: 'Vidange moteur', // valeur par défaut
})

const resetForm = () => {
  form.value = {
    nom: '',
    duree: '',
    prix: '',
    description: '',
  }
  showForm.value = false
}

const submitForm = async () => {
  try {
    await createPanneType(form.value)
    alert('Intervention ajoutée avec succès ✅')
    resetForm()
  } catch (error) {
    console.error(error)
    alert('Erreur lors de l’ajout ❌')
  }
}

const panneTypes = ref([])
const loadingTypes = ref(false)
const errorTypes = ref(null)

const fetchPanneTypes = async () => {
  loadingTypes.value = true
  errorTypes.value = null
  try {
    const data = await getPanneTypes()
    panneTypes.value = data.data || []
  } catch (err) {
    errorTypes.value = err.message
  } finally {
    loadingTypes.value = false
  }
}

/* DELETE */ 

const confirmDelete = async (id) => {
  if (!confirm('Voulez-vous vraiment supprimer cette intervention ?')) return

  const result = await deletePanneTypeById(id)
  alert(result.message)

  if (result.success) {
    // Rafraîchir la liste des interventions
    fetchPanneTypes()
  }
}

onMounted(() => {
  fetchPanneTypes()
})
</script>

