CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE voitures (
    id SERIAL PRIMARY KEY,
    id_utilisateur INT NOT NULL REFERENCES utilisateurs(id) ON DELETE CASCADE,
    matricule VARCHAR(50) NOT NULL,
    marque VARCHAR(100),
    modele VARCHAR(100),
    annee INT,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE pannes (
    id SERIAL PRIMARY KEY,
    id_voiture INT NOT NULL REFERENCES voitures(id) ON DELETE CASCADE,
    date_heure TIMESTAMP NOT NULL
);


CREATE TABLE panne_details (
    id SERIAL PRIMARY KEY,
    id_panne INT NOT NULL REFERENCES pannes(id) ON DELETE CASCADE,
    id_panne_type INT NOT NULL REFERENCES panne_types(id)
);



CREATE TABLE panne_types (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    duree INT,
    prix NUMERIC(10,2),
    description TEXT
);


    CREATE TABLE paiements (
    id SERIAL PRIMARY KEY,
    id_panne INT NOT NULL REFERENCES pannes(id),
    montant NUMERIC(10,2),
    date_heure TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
