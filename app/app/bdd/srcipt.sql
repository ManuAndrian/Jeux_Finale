

export interface Utilisateur {
	id?: string;
	email: string;
	motDePasse?: string; // À utiliser avec Firebase Auth
	dateCreation?: Date;
}


export interface Panne {
	id?: string;
	idVoiture: string;
	dateHeure: Date;
}

export interface PanneDetails {
	id?: string;
	idPanne: string;
	idPanneType: string;
}

export interface PanneType {
	id?: string;
	nom: string;
	duree: number; // en heures
	prix: number;
	description?: string;
}

export interface Paiement {
	id?: string;
	idPanne: string;
	montant: number;
	dateHeure?: Date;
}

export interface StatutForPanne {
	id?: string;
	statut: string; // ex: 'en attente', 'diagnostique', 'en réparation', 'termine', 'annule'
	dateHeure?: Date;
}

export interface PaiementStatut {
	id?: string;
	idPanne: string; // Note: Correction de idPaiement à idPanne selon votre structure
	idStatutForPaiement: string;
	dateHeure?: Date;

}




export interface StatutForPanne {
	id?: string;
	statut: string; // ex: 'en attente', 'diagnostique', 'en réparation', 'termine', 'annule'
	dateHeure?: Date;
}

export interface PanneStatut {
	id?: string;
	idPanne: string;
	idStatutForPanne: string;
	dateHeure?: Date;
}

export interface PanneType {
	id?: string;
	nom: string;
	duree: number; // en heures
	prix: number;
	description?: string;
}

export interface Panne {
	id?: string;
	idVoiture: string;
	dateHeure: Date;
}

export interface PanneDetails {
	id?: string;
	idPanne: string;
	idPanneType: string;
}

export interface Voiture {
	id?: string;
	idUtilisateur: string;
	matricule: string;
	marque?: string;
	modele?: string;
	annee?: number;
	dateAjout?: Date;
}export interface StatutForPanne {
	id?: string;
	statut: string; // ex: 'en attente', 'diagnostique', 'en réparation', 'termine', 'annule'
	dateHeure?: Date;
}

export interface PanneStatut {
	id?: string;
	idPanne: string;
	idStatutForPanne: string;
	dateHeure?: Date;
}

export interface PanneType {
	id?: string;
	nom: string;
	duree: number; // en heures
	prix: number;
	description?: string;
}

export interface Panne {
	id?: string;
	idVoiture: string;
	dateHeure: Date;
}

export interface PanneDetails {
	id?: string;
	idPanne: string;
	idPanneType: string;
}


export interface Voiture {
	id?: string;
	idUtilisateur: string;
	matricule: string;
	marque?: string;
	modele?: string;
	annee?: number;
	dateAjout?: Date;
}export interface StatutForPanne {
	id?: string;
	statut: string; // ex: 'en attente', 'diagnostique', 'en réparation', 'termine', 'annule'
	dateHeure?: Date;
}

export interface PanneStatut {
	id?: string;
	idPanne: string;
	idStatutForPanne: string;
	dateHeure?: Date;
}

export interface PanneType {
	id?: string;
	nom: string;
	duree: number; // en heures
	prix: number;
	description?: string;
}

export interface Panne {
	id?: string;
	idVoiture: string;
	dateHeure: Date;
}

export interface PanneDetails {
	id?: string;
	idPanne: string;
	idPanneType: string;
}


export interface Voiture {
	id?: string;
	idUtilisateur: string;
	matricule: string;
	marque?: string;
	modele?: string;
	annee?: number;
	dateAjout?: Date;
}export interface StatutForPanne {
	id?: string;
	statut: string; // ex: 'en attente', 'diagnostique', 'en réparation', 'termine', 'annule'
	dateHeure?: Date;
}

export interface PanneStatut {
	id?: string;
	idPanne: string;
	idStatutForPanne: string;
	dateHeure?: Date;
}

export interface PanneType {

	id?: string;
	nom: string;
	duree: number; // en heures
	prix: number;
	description?: string;
}

export interface Panne {
	id?: string;
	idVoiture: string;
	dateHeure: Date;
}

export interface PanneDetails {
	id?: string;
	idPanne: string;
	idPanneType: string;
}

export interface Voiture {

	id?: string;
	idUtilisateur: string;
	matricule: string;
	marque?: string;
	modele?: string;
	annee?: number;
	dateAjout?: Date;

}export interface StatutForPanne {
	id?: string;
	statut: string; // ex: 'en attente', 'diagnostique', 'en réparation', 'termine', 'annule'
	dateHeure?: Date;
}

export interface PanneStatut {
	id?: string;
	idPanne: string;
	idStatutForPanne: string;
	dateHeure?: Date;
}

export interface PanneType {
	id?: string;
	nom: string;
	duree: number; // en heures
	prix: number;
	description?: string;
}

export interface Panne {
	id?: string;
	idVoiture: string;
	dateHeure: Date;
}

export interface PanneDetails {
	id?: string;
	idPanne: string;
	idPanneType: string;
}


export interface Voiture {
	id?: string;
	idUtilisateur: string;
	matricule: string;
	marque?: string;
	modele?: string;
	annee?: number;
	dateAjout?: Date;
}


