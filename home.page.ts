import { CommonModule } from '@angular/common';
import { Component } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { Router } from '@angular/router';
import {
	IonButton,
	IonCard,
	IonCardContent,
	IonCardHeader,
	IonCardTitle,
	IonContent,
	IonHeader,
	IonInput,
	IonItem,
	IonLabel,
	IonTitle,
	IonToolbar
} from '@ionic/angular/standalone';
import { AuthService } from '../services/auth.service';
import { FirestoreService } from '../services/firestore.service'; // Ajoutez cette ligne

@Component({
	selector: 'app-home',
	templateUrl: './home.page.html',
	styleUrls: ['./home.page.scss'],
	standalone: true,
	imports: [
		CommonModule,
		FormsModule,
		IonContent,
		// IonHeader,
		// IonTitle,
		// IonToolbar,
		IonCard,
		IonCardHeader,
		IonCardTitle,
		IonCardContent,
		IonItem,
		IonLabel,
		IonInput,
		IonButton
	]
})
export class HomePage {
	email: string = '';
	password: string = '';
	errorMessage: string = '';
	// Supprimez cette ligne: firestoreService: any;

	constructor(
		private authService: AuthService,
		private router: Router,
		private firestoreService: FirestoreService // Ajoutez cette ligne
	) { }

	async onLogin() {
		if (!this.email || !this.password) {
			this.errorMessage = 'Veuillez remplir tous les champs';
			return;
		}

		const success = await this.authService.login(this.email, this.password);

		if (success) {
			// Créer les données de test après la connexion
			// await this.creerDonneesTest();
			this.router.navigate(['/app']);
		} else {
			this.errorMessage = 'Email ou mot de passe incorrect';
		}
	}

	async creerDonneesTest() {
		try {
			console.log('🚀 Démarrage de la création des données...');

			// 1. Vider toutes les collections existantes
			console.log('🗑️  Vidage des collections existantes...');
			await this.viderToutesLesCollections();
			console.log('✅ Collections vidées avec succès');

			console.log('🔧 Création des nouvelles données...');

			// 2. Créer les StatutForPanne
			const statutsPanne = [
			'en attente',
			'diagnostique',
			'en réparation',
			'terminé',
			'annulé'
			];

			for (const statut of statutsPanne) {
			try {
				await this.firestoreService.ajouterStatutForPanne({
				statut: statut,
				dateHeure: new Date()
				});
				console.log(`✅ StatutForPanne "${statut}" créé`);
			} catch (e) {
				console.log(`❌ Erreur création StatutForPanne "${statut}":`, e);
			}
			}

			// 3. Créer les StatutForPaiement
			const statutsPaiement = [
			'en attente',
			'payé partiel',
			'payé complet',
			'annulé'
			];

			for (const statut of statutsPaiement) {
			try {
				await this.firestoreService.ajouterStatutForPaiement({
				statut: statut,
				dateHeure: new Date()
				});
				console.log(`✅ StatutForPaiement "${statut}" créé`);
			} catch (e) {
				console.log(`❌ Erreur création StatutForPaiement "${statut}":`, e);
			}
	}

			// 4. Créer les PanneType
			const panneTypes = [
			{ nom: 'Frein', duree: 30, prix: 20000, description: 'Remplacement des plaquettes de frein' },
			{ nom: 'Vidange', duree: 2, prix: 5000, description: 'Vidange d\'huile moteur' },
			{ nom: 'Filtre', duree: 3, prix: 15000, description: 'Remplacement filtre à air/carburant' },
			{ nom: 'Batterie', duree: 1, prix: 30000, description: 'Remplacement batterie' },
			{ nom: 'Amortisseurs', duree: 40, prix: 80000, description: 'Remplacement amortisseurs' },
			{ nom: 'Embrayage', duree: 50, prix: 120000, description: 'Remplacement kit embrayage' },
			{ nom: 'Pneus', duree: 20, prix: 60000, description: 'Changement pneus et équilibrage' },
			{ nom: 'Système de refroidissement', duree: 25, prix: 45000, description: 'Vérification et réparation système refroidissement' }
			];

			for (const panneType of panneTypes) {
			try {
				await this.firestoreService.ajouterPanneType(panneType);
				console.log(`✅ PanneType "${panneType.nom}" créé`);
			} catch (e) {
				console.log(`❌ Erreur création PanneType "${panneType.nom}":`, e);
			}
		}

			// // 5. Créer un utilisateur de test
			// try {
			// await this.firestoreService.ajouterDocument('utilisateurs', {
			// 	email: 'test@garage.com',
			// 	dateCreation: new Date(),
			// 	nom: 'Utilisateur Test'
			// });
			// console.log('✅ Utilisateur test créé');
			// } catch (e) {
			// console.log('❌ Erreur création utilisateur test:', e);
			// }

			// // 6. Créer une voiture de test
			// try {
			// await this.firestoreService.ajouterDocument('voitures', {
			// 	matricule: 'ABC-123',
			// 	marque: 'Toyota',
			// 	modele: 'Corolla',
			// 	annee: 2020,
			// 	dateAjout: new Date(),
			// 	idUtilisateur: 'test-user-id',
			// 	couleur: 'Noir',
			// 	kilometrage: 50000
			// });
			// console.log('✅ Voiture test créée');
			// } catch (e) {
			// console.log('❌ Erreur création voiture test:', e);
			// }

			console.log('🎉 Toutes les données ont été recréées avec succès!');
			return true;

		} catch (error) {
			console.error('❌ Erreur lors de la création des données:', error);
			return false;
		}
	}

	async viderToutesLesCollections(): Promise<void> {
	try {
		// Liste des collections à vider
		const collections = [
		'statutForPannes',
		'statutForPaiements',
		'panneTypes',
		'utilisateurs',
		'voitures',
		'pannes',
		'panneDetails',
		'panneStatuts',
		'paiements',
		'paiementStatuts'
		];

		// Vider chaque collection
		for (const collectionName of collections) {
		try {
			await this.firestoreService.viderCollection(collectionName);
			console.log(`🗑️  Collection "${collectionName}" vidée`);
		} catch (e) {
			// Si la collection n'existe pas, c'est normal
			console.log(`ℹ️  Collection "${collectionName}" non trouvée ou déjà vide`);
		}
		}

		console.log('✅ Toutes les collections ont été vidées');
	} catch (error) {
		console.error('❌ Erreur lors du vidage des collections:', error);
		throw error;
	}
	}


}