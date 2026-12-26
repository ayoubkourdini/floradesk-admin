USE floradesk;

INSERT INTO categorie (nom)
VALUES
('Plante d''intérieur'),
('Plante ornementale'),
('Aromatique'),
('Succulente'),
('Arbre fruitier');

INSERT INTO fournisseur (nom, ville, telephone)
VALUES
('Green Maroc', 'Safi', '0612345678'),
('Jardin Pro', 'Marrakech', '0623456789'),
('Flora Plus', 'Casablanca', '0634567890'),
('Nature Verte', 'Agadir', '0645678901');

INSERT INTO client (nom, ville, telephone, email)
VALUES
('Ahmed Ali', 'Safi', '0611111111', 'ahmed@gmail.com'),
('Sara Amrani', 'Marrakech', '0622222222', 'sara@gmail.com'),
('Youssef Karim', 'Casablanca', '0633333333', 'youssef@gmail.com'),
('Lina Haddad', 'Agadir', '0644444444', 'lina@gmail.com'),
('Omar Naji', 'Rabat', '0655555555', 'omar@gmail.com'),
('Salma Idrissi', 'Fes', '0666666666', 'salma@gmail.com'),
('Adam Rami', 'Tanger', '0677777777', 'adam@gmail.com'),
('Nour Bennis', 'Safi', '0688888888', 'nour@gmail.com');

INSERT INTO plante (nom, categorie, prix, stock, seuil_alerte, image_plant)
VALUES
('Menthe Verte', 3, 15, 46, 5, 'public/images/01-menthe-verte.jpg'),
('Menthe Poivrée', 3, 35, 7, 5, 'public/images/01-menthe-verte.jpg'),
('Basilic Grand Vert', 3, 19, 23, 5, 'public/images/02-basilic.jpg'),
('Basilic Pourpre', 3, 16, 1, 5, 'public/images/02-basilic.jpg'),
('Monstera Deliciosa', 1, 69.50, 30, 5, 'public/images/17-monstera.jpg'),
('Monstera Adansonii', 1, 133, 28, 5, 'public/images/17-monstera.jpg'),
('Ficus Elastica', 1, 112, 44, 5, 'public/images/16-ficus.jpg'),
('Ficus Lyrata', 1, 231, 0, 5, 'public/images/16-ficus.jpg'),
('Lavande Officinale', 2, 80, 44, 5, 'public/images/04-lavande.jpg'),
('Lavande Papillon', 2, 125, 15, 5, 'public/images/04-lavande.jpg'),
('Bougainvillier Violet', 2, 71, 54, 5, 'public/images/09-bougainvillier.jpg'),
('Jasmin Blanc', 2, 165.50, 4, 5, 'public/images/06-geranium.jpg'),
('Aloe Vera', 4, 92, 63, 5, 'public/images/12-aloe-vera.jpg'),
('Sansevieria Langue de Belle-Mère', 4, 64, 31, 5, 'public/images/18-sansevieria.jpg'),
('Arbre de Jade', 4, 35.50, 20, 5, 'public/images/13-arbre-de-jade.jpg'),
('Echeveria Elegans', 4, 81, 4, 5, 'public/images/10-echeveria.jpg'),
('Olivier Picholine Marocaine', 5, 390, 44, 5, 'public/images/15-olivier.jpg'),
('Citronnier Quatre Saisons', 5, 338.50, 16, 5, 'public/images/14-oranger.jpg'),
('Oranger Valencia', 5, 190, 52, 5, 'public/images/14-oranger.jpg'),
('Mandarinier Clémentinier', 5, 301, 1, 5, 'public/images/14-oranger.jpg');

INSERT INTO commande (date_commande, status, client_id)
VALUES
('2026-12-01', 'en attente', 1),
('2026-12-02', 'livrée', 2),
('2026-12-03', 'en attente', 3),
('2026-12-04', 'annulée', 4),
('2026-12-05', 'livrée', 5),
('2026-12-06', 'en attente', 6),
('2026-12-07', 'livrée', 7),
('2026-12-08', 'en attente', 8),
('2026-12-09', 'livrée', 1),
('2026-12-10', 'en attente', 2);

INSERT INTO fournir (plante_id, fournisseur_id, prix_achat)
VALUES
(1, 1, 8),
(2, 1, 20),
(3, 1, 12),
(4, 1, 10),
(5, 2, 45),
(6, 2, 90),
(7, 2, 75),
(8, 2, 150),
(9, 3, 50),
(10, 3, 80),
(11, 3, 40),
(12, 3, 100),
(13, 4, 55),
(14, 4, 35),
(15, 4, 18),
(16, 4, 45),
(17, 1, 250),
(18, 2, 220),
(19, 3, 130),
(20, 4, 200);

INSERT INTO ligne_commande (plante_id, commande_id, quantite, prix_unitaire)
VALUES
(1, 1, 2, 15),
(5, 1, 1, 69.50),
(2, 2, 3, 35),
(9, 2, 2, 80),
(10, 3, 1, 125),
(13, 3, 2, 92),
(17, 4, 1, 390),
(3, 5, 4, 19),
(6, 5, 1, 133),
(14, 6, 2, 64),
(18, 6, 1, 338.50),
(4, 7, 3, 16),
(11, 7, 2, 71),
(19, 8, 1, 190),
(20, 8, 2, 301),
(12, 9, 2, 165.50),
(15, 9, 1, 35.50),
(7, 10, 2, 112),
(3, 10, 3, 19);