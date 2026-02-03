<template>
  <div class="admin-wrapper">
    <!-- Sidebar élégante -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <div class="logo-container">
          <div class="logo-icon">⚙️</div>
          <h2>GaragePro</h2>
        </div>
        <p class="admin-greeting">Admin Dashboard</p>
      </div>
      
      <nav class="sidebar-nav">
        <ul>
          <li class="nav-item active">
            <router-link to="/" class="nav-link">
              <span class="nav-icon">📊</span>
              <span class="nav-text">Dashboard</span>
            </router-link>
          </li>
          <li class="nav-item">
            <router-link to="/cars" class="nav-link">
              <span class="nav-icon">🚗</span>
              <span class="nav-text">Voitures</span>
            </router-link>
          </li>
          <li class="nav-item">
            <router-link to="/interventions" class="nav-link">
              <span class="nav-icon">🔧</span>
              <span class="nav-text">Interventions</span>
            </router-link>
          </li>
        </ul>
      </nav>
      
      <div class="sidebar-footer">
        <div class="user-info">
          <div class="user-avatar">👨‍🔧</div>
          <div class="user-details">
            <p class="user-name">Administrateur</p>
            <p class="user-role">Super Admin</p>
          </div>
        </div>
      </div>
    </aside>

    <!-- Contenu principal -->
    <main class="main-content">
      <!-- Header -->
      <header class="content-header">
        <div class="header-left">
          <h1 class="welcome-title">Tableau de Bord</h1>
          <p class="welcome-subtitle">Gestion du garage automobile</p>
        </div>
        <div class="header-right">
          <div class="stats-badge">
            <span class="stats-label">Total interventions</span>
            <span class="stats-value">{{ totalPrice.toLocaleString('fr-FR') }} MGA</span>
          </div>
          <div class="date-display">
            {{ currentDate }}
          </div>
        </div>
      </header>

      <!-- Grid de cartes -->
      <div class="dashboard-grid">
        
        <!-- Carte Voitures -->
        <div class="dashboard-card cars-card">
          <div class="card-header">
            <div class="card-icon-wrapper">
              <span class="card-icon">🚗</span>
            </div>
            <div class="card-title-group">
              <h2 class="card-title">Véhicules</h2>
              <p class="card-subtitle">Gestion des réparations</p>
            </div>
            <div class="card-badge">
              <span>Gérer</span>
            </div>
          </div>
          
          <div class="card-content">
            <div class="content-summary">
              <p>Consultez et gérez l'ensemble des véhicules du garage</p>
            </div>
            <div class="card-actions">
              <button class="card-action-btn" @click="goToCars">
                Voir toutes les réparations
                <span class="arrow">→</span>
              </button>
            </div>
          </div>
          
          <div class="card-footer">
            <div class="footer-item">
              <span class="footer-label">Statut</span>
              <span class="footer-value status-active">● Actif</span>
            </div>
            <div class="footer-item">
              <span class="footer-label">Accès</span>
              <span class="footer-value">Immédiat</span>
            </div>
          </div>
        </div>

        <!-- Carte Interventions -->
        <div class="dashboard-card interventions-card">
          <div class="card-header">
            <div class="card-icon-wrapper">
              <span class="card-icon">🔧</span>
            </div>
            <div class="card-title-group">
              <h2 class="card-title">Interventions</h2>
              <p class="card-subtitle">Types d'interventions</p>
            </div>
            <div class="card-badge premium">
              <span>Premium</span>
            </div>
          </div>
          
          <div class="card-content">
            <div class="content-stats">
              <div class="stat-item">
                <span class="stat-label">Montant total</span>
                <span class="stat-value">{{ totalPrice.toLocaleString('fr-FR') }} MGA</span>
              </div>
            </div>
            <div class="content-summary">
              <p>Consultez et gérez tous les types d'interventions</p>
            </div>
            <div class="card-actions">
              <button class="card-action-btn primary" @click="goToInterventions">
                Gérer les interventions
                <span class="arrow">→</span>
              </button>
              <button class="card-action-btn secondary" @click="goToInterventions">
                + Nouvelle
              </button>
            </div>
          </div>
          
          <div class="card-footer">
            <div class="footer-item">
              <span class="footer-label">Valeur</span>
              <span class="footer-value">{{ totalPrice.toLocaleString('fr-FR') }} MGA</span>
            </div>
            <div class="footer-item">
              <span class="footer-label">Dernière mise à jour</span>
              <span class="footer-value">Aujourd'hui</span>
            </div>
          </div>
        </div>

        <!-- Mini cartes stats -->
        <div class="mini-stats-grid">
          <div class="mini-card">
            <div class="mini-card-icon"></div>
            <div class="mini-card-content">
              <div class="mini-card-title">{{ currentDay }}</div>
              <div class="mini-card-subtitle">{{ currentMonth }}</div>
            </div>
          </div>
          
          <div class="mini-card">
            <div class="mini-card-icon"></div>
            <div class="mini-card-content">
              <div class="mini-card-title">Admin</div>
              <div class="mini-card-subtitle">Connecté</div>
            </div>
          </div>
          
          <div class="mini-card">
            <div class="mini-card-icon">⚙️</div>
            <div class="mini-card-content">
              <div class="mini-card-title">Système</div>
              <div class="mini-card-subtitle">En ligne</div>
            </div>
          </div>
        </div>


        <!-- Carte Clients -->
<div class="dashboard-card clients-card">
  <div class="card-header">
    <div class="card-icon-wrapper">
      <span class="card-icon">👥</span>
    </div>
    <div class="card-title-group">
      <h2 class="card-title">Clients</h2>
      <p class="card-subtitle">Utilisateurs Firebase</p>
    </div>
    <div class="card-badge">
      <span>Total</span>
    </div>
  </div>

  <div class="card-content">
    <div class="content-stats">
      <div class="stat-item">
        <span class="stat-label">Nombre total</span>
        <span class="stat-value">{{ totalClients }}</span>
      </div>
    </div>

    <div class="content-summary">
      <p>Liste complète des clients enregistrés via Firebase Auth</p>
    </div>

    <div class="card-actions">
      <button class="card-action-btn primary" @click="goToClients">
        Voir les clients
        <span class="arrow">→</span>
      </button>
    </div>
  </div>

  <div class="card-footer">
    <div class="footer-item">
      <span class="footer-label">Source</span>
      <span class="footer-value">Firebase Auth</span>
    </div>
    <div class="footer-item">
      <span class="footer-label">Statut</span>
      <span class="footer-value status-active">● Synchro</span>
    </div>
  </div>
</div>

      </div>
    </main>
  </div>
</template>

<script setup>
import { ref,computed ,onMounted } from 'vue' 
import { useRouter } from 'vue-router'
import {getMontantTotal} from '@/api/PanneTypeService.js'
import { getClients } from '@/api/ClientService'


const router = useRouter()
const totalPrice = ref(0)
const totalClients = ref(0)

// Date actuelle formatée
const currentDate = computed(() => {
  return new Date().toLocaleDateString('fr-FR', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
})

// Navigation
const goToCars = () => {
  router.push('/cars')
}

const goToInterventions = () => {
  router.push('/interventions')
}

const goToClients = () => {
  router.push('/clients')
}


onMounted(async () => {
  try {
    const montant = await getMontantTotal()
    totalPrice.value = montant

    const clients = await getClients()
    totalClients.value = clients.totalUsers // <- on compte ici
  } catch (e) {
    console.error('Erreur récupération montant total ou clients:', e)
  }
})


</script>

<style scoped>
.admin-wrapper {
  display: flex;
  min-height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Sidebar moderne */
.sidebar {
  width: 280px;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  display: flex;
  flex-direction: column;
  box-shadow: 4px 0 30px rgba(0, 0, 0, 0.1);
  border-right: 1px solid rgba(255, 255, 255, 0.2);
}

.sidebar-header {
  padding: 30px 25px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.logo-container {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 10px;
}

.logo-icon {
  font-size: 32px;
  filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
}

.logo-container h2 {
  margin: 0;
  font-size: 22px;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.admin-greeting {
  margin: 0;
  font-size: 14px;
  opacity: 0.9;
  font-weight: 300;
}

.sidebar-nav {
  flex: 1;
  padding: 25px 0;
}

.sidebar-nav ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.nav-item {
  margin-bottom: 2px;
}

.nav-link {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 18px 25px;
  color: #64748b;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  border-left: 3px solid transparent;
}

.nav-link:hover {
  background: linear-gradient(90deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.05) 100%);
  color: #667eea;
  border-left: 3px solid #667eea;
}

.nav-item.active .nav-link {
  background: linear-gradient(90deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.1) 100%);
  color: #667eea;
  border-left: 3px solid #667eea;
}

.nav-icon {
  font-size: 20px;
  width: 24px;
  text-align: center;
}

.nav-text {
  font-size: 15px;
}

.sidebar-footer {
  padding: 25px;
  border-top: 1px solid rgba(0, 0, 0, 0.05);
  background: rgba(255, 255, 255, 0.8);
}

.user-info {
  display: flex;
  align-items: center;
  gap: 15px;
}

.user-avatar {
  width: 48px;
  height: 48px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  color: white;
  box-shadow: 0 4px 6px rgba(102, 126, 234, 0.3);
}

.user-details p {
  margin: 0;
  line-height: 1.4;
}

.user-name {
  font-weight: 600;
  color: #1e293b;
  font-size: 15px;
}

.user-role {
  font-size: 13px;
  color: #64748b;
  font-weight: 400;
}

/* Main Content */
.main-content {
  flex: 1;
  padding: 40px;
  overflow-y: auto;
  background: linear-gradient(135deg, #667eea15 0%, #764ba210 100%);
  min-height: 100vh;
}

.content-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 40px;
  padding: 30px;
  background: white;
  border-radius: 20px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.header-left .welcome-title {
  margin: 0;
  font-size: 32px;
  font-weight: 800;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.welcome-subtitle {
  margin: 8px 0 0;
  color: #64748b;
  font-size: 16px;
  font-weight: 400;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 20px;
}

.stats-badge {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 15px 25px;
  border-radius: 12px;
  text-align: center;
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
  min-width: 180px;
}

.stats-label {
  display: block;
  font-size: 12px;
  opacity: 0.9;
  margin-bottom: 4px;
  font-weight: 500;
  letter-spacing: 0.5px;
}

.clients-card::before {
  background: linear-gradient(90deg, #3b82f6, #2563eb);
}

.stats-value {
  display: block;
  font-size: 20px;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.date-display {
  background: white;
  padding: 15px 25px;
  border-radius: 12px;
  font-weight: 600;
  color: #1e293b;
  border: 1px solid rgba(0, 0, 0, 0.08);
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
  min-width: 200px;
  text-align: center;
}

/* Dashboard Grid */
.dashboard-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 25px;
  grid-template-areas:
    "card1 card2"
    "mini mini"
    "quick quick";
}

.dashboard-card {
  background: white;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.3);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
}

.dashboard-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, transparent, currentColor, transparent);
  opacity: 0.3;
}

.dashboard-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
}

.cars-card {
  grid-area: card1;
}

.cars-card::before {
  background: linear-gradient(90deg, #667eea, #764ba2);
}

.interventions-card {
  grid-area: card2;
}

.interventions-card::before {
  background: linear-gradient(90deg, #10b981, #059669);
}

.card-header {
  padding: 25px;
  display: flex;
  align-items: center;
  gap: 20px;
  background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
  border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.card-icon-wrapper {
  width: 70px;
  height: 70px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
}

.interventions-card .card-icon-wrapper {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
}

.card-icon {
  font-size: 32px;
  color: white;
  filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
}

.card-title-group {
  flex: 1;
}

.card-title {
  margin: 0;
  font-size: 24px;
  font-weight: 700;
  color: #1e293b;
  line-height: 1.2;
}

.card-subtitle {
  margin: 5px 0 0;
  color: #64748b;
  font-size: 14px;
  font-weight: 400;
}

.card-badge {
  background: rgba(102, 126, 234, 0.1);
  color: #667eea;
  padding: 8px 16px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.5px;
}

.card-badge.premium {
  background: rgba(16, 185, 129, 0.1);
  color: #059669;
}

.card-content {
  padding: 30px;
}

.content-stats {
  margin-bottom: 25px;
}

.stat-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px;
  background: rgba(102, 126, 234, 0.05);
  border-radius: 12px;
  border: 1px solid rgba(102, 126, 234, 0.1);
}

.stat-label {
  font-size: 14px;
  color: #64748b;
  font-weight: 500;
}

.stat-value {
  font-size: 22px;
  font-weight: 700;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.interventions-card .stat-value {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.content-summary p {
  margin: 0;
  color: #64748b;
  line-height: 1.6;
  font-size: 15px;
}

.card-actions {
  display: flex;
  gap: 15px;
  margin-top: 30px;
}

.card-action-btn {
  flex: 1;
  padding: 15px;
  border: none;
  border-radius: 12px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  background: rgba(102, 126, 234, 0.1);
  color: #667eea;
  letter-spacing: 0.3px;
}

.card-action-btn:hover {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}

.card-action-btn.primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
}

.card-action-btn.primary:hover {
  box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
  transform: translateY(-3px);
}

.card-action-btn.secondary {
  background: white;
  border: 2px solid #667eea;
  color: #667eea;
}

.card-action-btn .arrow {
  font-size: 18px;
  transition: transform 0.3s;
}

.card-action-btn:hover .arrow {
  transform: translateX(4px);
}

.card-footer {
  padding: 20px 30px;
  background: rgba(0, 0, 0, 0.02);
  border-top: 1px solid rgba(0, 0, 0, 0.05);
  display: flex;
  justify-content: space-between;
  gap: 20px;
}

.footer-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.footer-label {
  font-size: 12px;
  color: #64748b;
  font-weight: 500;
}

.footer-value {
  font-size: 14px;
  font-weight: 600;
  color: #1e293b;
}

.status-active {
  color: #10b981;
  display: flex;
  align-items: center;
  gap: 6px;
}

.status-active::before {
  content: '●';
  font-size: 10px;
}

/* Mini Stats Grid */
.mini-stats-grid {
  grid-area: mini;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-top: 10px;
}

.mini-card {
  background: white;
  border-radius: 16px;
  padding: 25px;
  display: flex;
  align-items: center;
  gap: 20px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.3);
  transition: all 0.3s ease;
}

.mini-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
}

.mini-card-icon {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
  color: #667eea;
}

.mini-card-content {
  flex: 1;
}

.mini-card-title {
  font-size: 24px;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 4px;
}

.mini-card-subtitle {
  font-size: 13px;
  color: #64748b;
  font-weight: 500;
  letter-spacing: 0.5px;
  text-transform: uppercase;
}

/* Quick Actions */
.quick-actions-card {
  grid-area: quick;
  background: white;
  border-radius: 20px;
  padding: 30px;
  box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.3);
  margin-top: 20px;
}

.quick-actions-title {
  margin: 0 0 25px 0;
  font-size: 20px;
  font-weight: 700;
  color: #1e293b;
}

.quick-actions-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}

.quick-action-btn {
  padding: 25px;
  background: rgba(102, 126, 234, 0.05);
  border: 1px solid rgba(102, 126, 234, 0.1);
  border-radius: 16px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 15px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.quick-action-btn:hover {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  transform: translateY(-5px);
  box-shadow: 0 15px 30px rgba(102, 126, 234, 0.3);
}

.quick-action-btn:hover .action-icon,
.quick-action-btn:hover .action-text {
  color: white;
}

.action-icon {
  font-size: 32px;
  color: #667eea;
  transition: color 0.3s;
}

.action-text {
  font-size: 14px;
  font-weight: 600;
  color: #1e293b;
  transition: color 0.3s;
  text-align: center;
}

/* Responsive */
@media (max-width: 1200px) {
  .dashboard-grid {
    grid-template-columns: 1fr;
    grid-template-areas:
      "card1"
      "card2"
      "mini"
      "quick";
  }
  
  .mini-stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .quick-actions-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .admin-wrapper {
    flex-direction: column;
  }
  
  .sidebar {
    width: 100%;
    height: auto;
  }
  
  .main-content {
    padding: 20px;
  }
  
  .content-header {
    flex-direction: column;
    gap: 20px;
    align-items: flex-start;
  }
  
  .header-right {
    flex-direction: column;
    width: 100%;
  }
  
  .mini-stats-grid {
    grid-template-columns: 1fr;
  }
  
  .quick-actions-grid {
    grid-template-columns: 1fr;
  }
}
</style>