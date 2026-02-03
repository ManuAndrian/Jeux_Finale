<template>
  <div class="clients-page">
    <!-- Header Section -->
    <div class="page-header">
      <div class="header-content">
        <div class="title-section">
          <div class="header-icon">👥</div>
          <div>
            <h1>Gestion des Clients</h1>
            <p class="subtitle">Liste des utilisateurs provenant de Firebase Authentication</p>
          </div>
        </div>
        <div class="header-stats">
          <div class="stat-card">
            <div class="stat-icon">👤</div>
            <div class="stat-info">
              <span class="stat-value">{{ clients.length }}</span>
              <span class="stat-label">Clients</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="content-wrapper">
      <!-- Loading State -->
      <div v-if="loading" class="loading-container">
        <div class="loading-spinner">
          <div class="spinner"></div>
        </div>
        <p class="loading-text">Chargement des clients...</p>
      </div>

      <!-- Clients Content -->
      <div v-else class="clients-container">
        <!-- Clients List -->
        <div class="clients-list-container">
          <div class="list-header">
            <h2>Liste des clients</h2>
            <div class="list-actions">
              <div class="search-box">
                <input type="text" placeholder="Rechercher un client..." />
                <span class="search-icon">🔍</span>
              </div>
              <button class="export-btn">
                <span class="btn-icon">📥</span>
                Exporter
              </button>
            </div>
          </div>

          <div class="clients-grid">
            <div v-for="client in clients" :key="client.uid" class="client-card">
              <div class="card-header">
                <div class="client-avatar">
                  <span class="avatar-icon">👤</span>
                </div>
                <div class="client-info">
                  <h3 class="client-email">{{ client.email ?? 'Email inconnu' }}</h3>
                  <div class="client-status">
                    <span class="status-dot active"></span>
                    <span class="status-text">Actif</span>
                  </div>
                </div>
                <div class="card-actions">
                  <button class="action-btn" title="Voir détails">
                    <span class="action-icon">👁️</span>
                  </button>
                </div>
              </div>
              
              <div class="card-body">
                <div class="client-details">
                  <div class="detail-item">
                    <span class="detail-label">ID Client</span>
                    <span class="detail-value">{{ client.uid }}</span>
                  </div>
                  <div class="detail-item">
                    <span class="detail-label">Type</span>
                    <span class="detail-tag">Utilisateur</span>
                  </div>
                </div>
              </div>

              <div class="card-footer">
                <div class="footer-item">
                  <span class="footer-icon">📅</span>
                  <span class="footer-text">Inscrit aujourd'hui</span>
                </div>
                <div class="footer-item">
                  <span class="footer-icon">🔒</span>
                  <span class="footer-text">Firebase Auth</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="clients.length === 0" class="empty-state">
            <div class="empty-icon">👥</div>
            <h3>Aucun client trouvé</h3>
            <p>Les clients apparaîtront ici lorsqu'ils s'inscriront</p>
          </div>
        </div>

        <!-- Sidebar Stats -->
        <div class="sidebar-stats">
          <div class="stats-card">
            <h3>Statistiques</h3>
            <div class="stats-content">
              <div class="stat-item">
                <div class="stat-icon-large">👤</div>
                <div class="stat-content-large">
                  <span class="stat-value-large">{{ clients.length }}</span>
                  <span class="stat-label-large">Total clients</span>
                </div>
              </div>
              <div class="stat-divider"></div>
              <div class="quick-stats">
                <div class="quick-stat">
                  <span class="quick-stat-icon">📊</span>
                  <div>
                    <span class="quick-stat-value">100%</span>
                    <span class="quick-stat-label">Actifs</span>
                  </div>
                </div>
                <div class="quick-stat">
                  <span class="quick-stat-icon">🔄</span>
                  <div>
                    <span class="quick-stat-value">{{ clients.length }}</span>
                    <span class="quick-stat-label">Nouveaux</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="info-card">
            <h3>Informations</h3>
            <div class="info-content">
              <div class="info-item">
                <span class="info-icon">⚡</span>
                <div class="info-text">
                  <p class="info-title">Synchronisation en temps réel</p>
                  <p class="info-desc">Les clients sont mis à jour automatiquement</p>
                </div>
              </div>
              <div class="info-item">
                <span class="info-icon">🔒</span>
                <div class="info-text">
                  <p class="info-title">Sécurisé par Firebase</p>
                  <p class="info-desc">Authentification et gestion sécurisée</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getClients } from '@/api/ClientService'

const clients = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const response = await getClients()
    clients.value = response.users
  } catch (e) {
    console.error('Erreur chargement clients:', e)
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.clients-page {
  padding: 30px;
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  min-height: 100vh;
}

/* Header */
.page-header {
  margin-bottom: 30px;
}

.header-content {
  background: white;
  border-radius: 20px;
  padding: 30px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.3);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.title-section {
  display: flex;
  align-items: center;
  gap: 20px;
}

.header-icon {
  font-size: 48px;
  width: 80px;
  height: 80px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
}

h1 {
  margin: 0;
  font-size: 32px;
  font-weight: 800;
  color: #1e293b;
  line-height: 1.2;
}

.subtitle {
  margin: 8px 0 0;
  color: #64748b;
  font-size: 16px;
  font-weight: 400;
}

.header-stats {
  display: flex;
  gap: 20px;
}

.stat-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 20px 30px;
  border-radius: 16px;
  display: flex;
  align-items: center;
  gap: 20px;
  min-width: 180px;
  box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

.stat-icon {
  font-size: 32px;
  width: 60px;
  height: 60px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  backdrop-filter: blur(10px);
}

.stat-info {
  display: flex;
  flex-direction: column;
}

.stat-value {
  font-size: 28px;
  font-weight: 800;
  line-height: 1;
}

.stat-label {
  font-size: 14px;
  opacity: 0.9;
  margin-top: 4px;
}

/* Content Wrapper */
.content-wrapper {
  position: relative;
}

/* Loading State */
.loading-container {
  background: white;
  border-radius: 20px;
  padding: 60px;
  text-align: center;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.loading-spinner {
  display: flex;
  justify-content: center;
  margin-bottom: 20px;
}

.spinner {
  width: 60px;
  height: 60px;
  border: 4px solid #f1f5f9;
  border-top: 4px solid #667eea;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.loading-text {
  color: #64748b;
  font-size: 16px;
  font-weight: 500;
}

/* Clients Container */
.clients-container {
  display: grid;
  grid-template-columns: 1fr 350px;
  gap: 30px;
}

/* Clients List Container */
.clients-list-container {
  background: white;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.list-header {
  padding: 25px 30px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.list-header h2 {
  margin: 0;
  font-size: 20px;
  font-weight: 700;
  color: #1e293b;
}

.list-actions {
  display: flex;
  gap: 15px;
  align-items: center;
}

.search-box {
  position: relative;
}

.search-box input {
  padding: 12px 40px 12px 15px;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  font-size: 14px;
  width: 250px;
  background: #f8fafc;
  transition: all 0.3s ease;
}

.search-box input:focus {
  outline: none;
  border-color: #667eea;
  background: white;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.search-icon {
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: #94a3b8;
}

.export-btn {
  background: rgba(102, 126, 234, 0.1);
  color: #667eea;
  border: 1px solid rgba(102, 126, 234, 0.2);
  padding: 12px 20px;
  border-radius: 10px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: all 0.3s ease;
}

.export-btn:hover {
  background: #667eea;
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
}

.btn-icon {
  font-size: 16px;
}

/* Clients Grid */
.clients-grid {
  padding: 20px;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 20px;
  max-height: 600px;
  overflow-y: auto;
}

/* Client Card */
.client-card {
  background: white;
  border-radius: 16px;
  border: 1px solid #e2e8f0;
  overflow: hidden;
  transition: all 0.3s ease;
}

.client-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
  border-color: #667eea;
}

.card-header {
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 15px;
  background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
  border-bottom: 1px solid rgba(102, 126, 234, 0.1);
}

.client-avatar {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 24px;
  box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
  flex-shrink: 0;
}

.client-info {
  flex: 1;
}

.client-email {
  margin: 0 0 8px 0;
  font-size: 16px;
  font-weight: 600;
  color: #1e293b;
}

.client-status {
  display: flex;
  align-items: center;
  gap: 6px;
}

.status-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: #10b981;
}

.status-dot.active {
  background: #10b981;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

.status-text {
  font-size: 12px;
  color: #64748b;
  font-weight: 500;
}

.card-actions {
  display: flex;
  gap: 10px;
}

.action-btn {
  background: rgba(102, 126, 234, 0.1);
  border: none;
  width: 36px;
  height: 36px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  color: #667eea;
  transition: all 0.3s ease;
}

.action-btn:hover {
  background: #667eea;
  color: white;
  transform: scale(1.1);
}

.action-icon {
  font-size: 16px;
}

.card-body {
  padding: 20px;
}

.client-details {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.detail-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.detail-label {
  font-size: 13px;
  color: #64748b;
  font-weight: 500;
}

.detail-value {
  font-size: 14px;
  font-weight: 600;
  color: #1e293b;
  font-family: 'Monaco', 'Consolas', monospace;
  background: #f8fafc;
  padding: 4px 10px;
  border-radius: 6px;
  border: 1px solid #e2e8f0;
  max-width: 150px;
  overflow: hidden;
  text-overflow: ellipsis;
}

.detail-tag {
  background: rgba(16, 185, 129, 0.1);
  color: #059669;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  border: 1px solid rgba(16, 185, 129, 0.2);
}

.card-footer {
  padding: 15px 20px;
  background: #f8fafc;
  border-top: 1px solid #e2e8f0;
  display: flex;
  justify-content: space-between;
}

.footer-item {
  display: flex;
  align-items: center;
  gap: 8px;
}

.footer-icon {
  font-size: 14px;
  color: #64748b;
}

.footer-text {
  font-size: 12px;
  color: #64748b;
  font-weight: 500;
}

/* Empty State */
.empty-state {
  padding: 60px 20px;
  text-align: center;
  grid-column: 1 / -1;
}

.empty-icon {
  font-size: 64px;
  opacity: 0.3;
  margin-bottom: 20px;
}

.empty-state h3 {
  margin: 0 0 10px 0;
  color: #1e293b;
  font-size: 20px;
  font-weight: 600;
}

.empty-state p {
  margin: 0;
  color: #64748b;
  font-size: 14px;
}

/* Sidebar Stats */
.sidebar-stats {
  display: flex;
  flex-direction: column;
  gap: 30px;
}

.stats-card,
.info-card {
  background: white;
  border-radius: 20px;
  padding: 25px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.stats-card h3,
.info-card h3 {
  margin: 0 0 20px 0;
  font-size: 18px;
  font-weight: 700;
  color: #1e293b;
}

.stats-content {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.stat-item {
  display: flex;
  align-items: center;
  gap: 20px;
}

.stat-icon-large {
  font-size: 40px;
  width: 80px;
  height: 80px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}

.stat-content-large {
  flex: 1;
}

.stat-value-large {
  display: block;
  font-size: 32px;
  font-weight: 800;
  color: #1e293b;
  line-height: 1;
  margin-bottom: 4px;
}

.stat-label-large {
  display: block;
  font-size: 14px;
  color: #64748b;
  font-weight: 500;
}

.stat-divider {
  height: 1px;
  background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
  margin: 10px 0;
}

.quick-stats {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
}

.quick-stat {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 15px;
  background: #f8fafc;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
}

.quick-stat-icon {
  font-size: 24px;
  color: #667eea;
}

.quick-stat-value {
  display: block;
  font-size: 18px;
  font-weight: 700;
  color: #1e293b;
  line-height: 1;
  margin-bottom: 2px;
}

.quick-stat-label {
  display: block;
  font-size: 12px;
  color: #64748b;
  font-weight: 500;
}

/* Info Card */
.info-content {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.info-item {
  display: flex;
  align-items: flex-start;
  gap: 15px;
}

.info-icon {
  font-size: 24px;
  color: #667eea;
  width: 40px;
  height: 40px;
  background: rgba(102, 126, 234, 0.1);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.info-text {
  flex: 1;
}

.info-title {
  margin: 0 0 4px 0;
  font-size: 14px;
  font-weight: 600;
  color: #1e293b;
}

.info-desc {
  margin: 0;
  font-size: 13px;
  color: #64748b;
  line-height: 1.4;
}

/* Responsive */
@media (max-width: 1200px) {
  .clients-container {
    grid-template-columns: 1fr;
  }
  
  .sidebar-stats {
    grid-template-columns: repeat(2, 1fr);
    display: grid;
  }
}

@media (max-width: 768px) {
  .page-header {
    flex-direction: column;
    gap: 20px;
  }
  
  .header-content {
    flex-direction: column;
    gap: 20px;
  }
  
  .list-header {
    flex-direction: column;
    gap: 15px;
    align-items: flex-start;
  }
  
  .list-actions {
    width: 100%;
  }
  
  .search-box input {
    width: 100%;
  }
  
  .clients-grid {
    grid-template-columns: 1fr;
  }
  
  .sidebar-stats {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 480px) {
  .clients-page {
    padding: 15px;
  }
  
  .header-icon {
    width: 60px;
    height: 60px;
    font-size: 32px;
  }
  
  h1 {
    font-size: 24px;
  }
  
  .stat-card {
    padding: 15px 20px;
  }
}
</style>