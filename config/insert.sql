USE horizon;

INSERT INTO `users` (`id`, `email`, `password`) VALUES (NULL, 'test@gmail.com', 'test');

-- Insérer des pays dans country
INSERT INTO country (country_id, country_iso_code, country_name) VALUES
(1, 'FR', 'France'),
(2, 'IT', 'Italy'),
(3, 'ES', 'Spain');

-- Insérer des villes dans city (en utilisant les country_id correspondants)
INSERT INTO city (city_id, city_name, country_id) VALUES
(1, 'Paris', 1),       -- France
(2, 'Nice', 1),        -- France
(3, 'Rome', 2),        -- Italy
(4, 'Milan', 2),       -- Italy
(5, 'Barcelona', 3),   -- Spain
(6, 'Madrid', 3);      -- Spain

INSERT INTO theme (theme_name) VALUES
('Promenade'), -- Balade au bord de Seine, promenade en centre-ville
('Découverte'), -- Tour de ville en bus
('Art et culture'), -- Visite d’un musée ou galerie
('Aventure'), -- Tyrolienne, canyoning, quad
('Gastronomie'), -- Restaurants, Cours de cuisine, dégustation de vins
('Nature'), -- Parcs, Montagnes, balade en forêt
('Sport'), -- vélo, surf
('Détente'), -- Spa, hammam, croisière 
('Visites guidées'), -- Guide local pour découvrir un quartier
('Vie nocturne'), -- Bars, clubs, tournée des pubs
('Shopping'), -- Marché artisanal, quartier commerçant
('Photographie'), -- Visite de spots panoramiques, Sections de photograph
('Croisières'), -- Croisière fluviale, en catamaran  
('Plage et mer'), -- Farniente, baignade, plongée
('Montagne'), -- Randonnée, refuge, vues panoramiques
('Histoire'), -- Château, ruines, temples, musées historiques
('Traditions locales'), -- Artisanat, fêtes locales
('Musique et spectacles'), -- Concert, théâtre, opéra
('Famille'), -- Zoo, parc à thème, activités pour enfants
('Romantique'), -- Dîner croisière, coucher de soleil
('Architecture'), -- Cathédrale, bâtiments emblématiques
('Transports touristiques'), -- Balade en tuk-tuk, en train touristique
('Excursions'), -- Sorties à la journée vers un autre lieu?
('Activités insolites'); -- Escape game, atelier de poterie, vol en montgolfière

