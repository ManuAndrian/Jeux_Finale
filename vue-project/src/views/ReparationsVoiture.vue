<template>
  <div class="page">
    <h1>🚗 Réparations de tous les véhicules</h1>

    <!-- Boucle sur toutes les voitures -->
    <div v-for="(item, index) in toutesLesVoitures" :key="index" class="voiture-section">
      <!-- Voiture -->
      <div class="card voiture-card">
        <h2>Informations véhicule #{{ index + 1 }}</h2>
        <p><strong>Matricule :</strong> {{ item.voiture.matricule ?? '-' }}</p>
        <p><strong>Marque :</strong> {{ item.voiture.marque ?? '-' }}</p>
        <p><strong>Modèle :</strong> {{ item.voiture.modele ?? '-' }}</p>
        <p><strong>Année :</strong> {{ item.voiture.annee ?? '-' }}</p>
        <p><strong>Nombre de réparations :</strong> {{ item.reparations.length }}</p>
      </div>

      <!-- Réparations pour cette voiture -->
      <div v-if="item.reparations.length" class="card">
        <h3>🛠️ Historique des réparations</h3>

        <table>
          <thead>
            <tr>
              <th>Date</th>
              <th>Type de panne</th>
              <th>Durée (h)</th>
              <th>Prix</th>
              <th>Statut</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="r in item.reparations" :key="r.panneId">
              <td>{{ formatDate(r.date) }}</td>
              <td>{{ r.type ?? '—' }}</td>
              <td>{{ '-' }}</td> <!-- À adapter selon vos données -->
              <td>{{ '-' }}</td> <!-- À adapter selon vos données -->
              <td>
                <span class="badge">{{ r.statut ?? 'Inconnu' }}</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div v-if="!item.reparations.length" class="card">
        <p>Aucune réparation trouvée pour ce véhicule.</p>
      </div>

      <hr v-if="index < toutesLesVoitures.length - 1" class="separator">
    </div>

    <p v-if="!toutesLesVoitures.length && !loading">
      Aucun véhicule trouvé.
    </p>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getReparationsParVoiture } from '@/api/ReparationService'

const toutesLesVoitures = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const data = await getReparationsParVoiture()
    toutesLesVoitures.value = data
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
})

function formatDate(date) {
  if (!date) return '-'
  return new Date(date).toLocaleString()
}

function formatPrix(prix) {
  if (!prix) return '-'
  return `${prix.toLocaleString()} Ar`
}
</script>

<style scoped>
.page {
  padding: 30px;
}

.card {
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  margin-bottom: 20px;
  border: 1px solid #e5e7eb;
}

.voiture-card {
  background: #f0f9ff;
  border-left: 4px solid #0369a1;
}

.voiture-section {
  margin-bottom: 40px;
}

.separator {
  border: none;
  border-top: 2px dashed #e5e7eb;
  margin: 40px 0;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
  padding: 10px;
  border-bottom: 1px solid #e5e7eb;
  text-align: left;
}

th {
  background: #f9fafb;
}

.badge {
  background: #e0f2fe;
  color: #0369a1;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 13px;
}
</style>