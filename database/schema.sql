USE floradesk;

CREATE TABLE categorie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE fournisseur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    ville VARCHAR(50),
    telephone VARCHAR(15)
);

CREATE TABLE client (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    ville VARCHAR(50),
    telephone VARCHAR(15),
    email VARCHAR(50) NOT NULL UNIQUE 
);

CREATE TABLE plante (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    categorie INT NOT NULL,
    prix DECIMAL(8, 2) NOT NULL CHECK(prix > 0),
    stock INT NOT NULL CHECK(stock >= 0),
    seuil_alerte INT NOT NULL,
    image_plant VARCHAR(255),
    FOREIGN KEY (categorie) REFERENCES categorie(id) ON DELETE RESTRICT
);

CREATE TABLE commande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_commande DATE NOT NULL,
    status ENUM('en attente', 'livrée', 'annulée') NOT NULL,
    client_id INT NOT NULL,
    FOREIGN KEY (client_id) REFERENCES client(id)
);

CREATE TABLE fournir (
    plante_id INT NOT NULL,
    fournisseur_id INT NOT NULL,
    prix_achat DECIMAL(8, 2) NOT NULL CHECK(prix_achat > 0),
    PRIMARY KEY (plante_id, fournisseur_id),
    FOREIGN KEY (plante_id) REFERENCES plante(id),
    FOREIGN KEY (fournisseur_id) REFERENCES fournisseur(id)
);

CREATE TABLE ligne_commande (
    plante_id INT NOT NULL,
    commande_id INT NOT NULL,
    quantite INT NOT NULL CHECK(quantite >= 1),
    prix_unitaire DECIMAL(8, 2) NOT NULL CHECK(prix_unitaire > 0),
    PRIMARY KEY (plante_id, commande_id),
    FOREIGN KEY (plante_id) REFERENCES plante(id),
    FOREIGN KEY (commande_id) REFERENCES commande(id)
);