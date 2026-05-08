

USE game_corner;



INSERT INTO roles (role_name) VALUES
('admin'),
('user'),       
('moderateur'); 




INSERT INTO categories (category_name) VALUES
('Action'),      
('RPG'),         
('FPS'),        
('Sport'),       
('Strategie'),   
('Aventure'),    
('Puzzle'),      
('Horreur'),     
('Simulation'), 
('Plateforme');  



INSERT INTO platforms (platform_name) VALUES
('PC'),             
('PS5'),            
('Xbox Series X'),  
('Nintendo Switch'),
('PS4'),            
('Xbox One'),       
('Mobile');   


INSERT INTO users (username, email, password, avatar, bio, created_at, id_role) VALUES
('admin',       'admin@gamecorner.fr', '***HASH-RETIRE***', NULL, 'Administrateur du site.', '2024-01-01 10:00:00', 1),
('joueur42',    'joueur42@gmail.com',  '***HASH-RETIRE***', NULL, 'Passionné de RPG et de jeux indé.', '2024-01-02 10:00:00', 2),
('moderateur',  'modo@gamecorner.fr',  '***HASH-RETIRE***', NULL, 'Modérateur de la communauté.', '2024-01-03 10:00:00', 3);



INSERT INTO games (title, description, release_date, cover_image) VALUES
('The Legend of Zelda: Breath of the Wild', 'Un monde ouvert immense où Link explore Hyrule pour sauver la princesse Zelda.', '2017-03-03', NULL),
('Elden Ring', 'Un RPG d''action difficile développé par FromSoftware et George R.R. Martin.', '2022-02-25', NULL),
('Red Dead Redemption 2', 'Une épopée western en monde ouvert suivant Arthur Morgan et le gang Van der Linde.', '2018-10-26', NULL),
('God of War Ragnarök', 'Kratos et Atreus affrontent les dieux nordiques dans une aventure épique.', '2022-11-09', NULL),
('Cyberpunk 2077', 'Un RPG futuriste en monde ouvert dans la mégapole de Night City.', '2020-12-10', NULL),
('Hollow Knight', 'Un metroidvania sombre et poétique dans le royaume souterrain de Hallownest.', '2017-02-24', NULL),
('FIFA 24', 'La simulation de football annuelle d''EA Sports avec les meilleures licences.', '2023-09-29', NULL),
('Minecraft', 'Un jeu de construction et de survie en monde procédural infini.', '2011-11-18', NULL),
('Resident Evil Village', 'Ethan Winters affronte des créatures terrifiantes dans un village mystérieux.', '2021-05-07', NULL),
('Hades', 'Un roguelike où Zagreus tente de s''échapper des Enfers en affrontant son père.', '2020-09-17', NULL),
('Call of Duty: Modern Warfare II', 'Un FPS multijoueur intense avec une campagne solo spectaculaire.', '2022-10-28', NULL),
('Stardew Valley', 'Un jeu de simulation de ferme relaxant avec des éléments RPG.', '2016-02-26', NULL),
('The Witcher 3: Wild Hunt', 'Geralt de Riv part à la recherche de sa fille adoptive dans un monde médiéval-fantastique.', '2015-05-19', NULL),
('Among Us', 'Un jeu de déduction sociale où des imposteurs sabotent un vaisseau spatial.', '2018-06-15', NULL),
('Sekiro: Shadows Die Twice', 'Un samouraï unijambiste affronte des démons dans le Japon féodal.', '2019-03-22', NULL),
('Forza Horizon 5', 'Une course en monde ouvert dans les paysages variés du Mexique.', '2021-11-09', NULL),
('Celeste', 'Un jeu de plateforme difficile et touchant sur une jeune femme gravissant une montagne.', '2018-01-25', NULL),
('Overwatch 2', 'Un FPS multijoueur en équipe avec des héros aux capacités uniques.', '2022-10-04', NULL);



INSERT INTO game_categories (id_game, id_category) VALUES (1, 6);
INSERT INTO game_categories (id_game, id_category) VALUES (1, 1);
INSERT INTO game_categories (id_game, id_category) VALUES (2, 2);
INSERT INTO game_categories (id_game, id_category) VALUES (2, 1);
INSERT INTO game_categories (id_game, id_category) VALUES (3, 6);
INSERT INTO game_categories (id_game, id_category) VALUES (3, 1);
INSERT INTO game_categories (id_game, id_category) VALUES (4, 1);
INSERT INTO game_categories (id_game, id_category) VALUES (4, 6);
INSERT INTO game_categories (id_game, id_category) VALUES (5, 2);
INSERT INTO game_categories (id_game, id_category) VALUES (5, 1);
INSERT INTO game_categories (id_game, id_category) VALUES (6, 6);
INSERT INTO game_categories (id_game, id_category) VALUES (6, 1);
INSERT INTO game_categories (id_game, id_category) VALUES (7, 4);
INSERT INTO game_categories (id_game, id_category) VALUES (8, 9);
INSERT INTO game_categories (id_game, id_category) VALUES (8, 10);
INSERT INTO game_categories (id_game, id_category) VALUES (9, 8);
INSERT INTO game_categories (id_game, id_category) VALUES (9, 1);
INSERT INTO game_categories (id_game, id_category) VALUES (10, 2);
INSERT INTO game_categories (id_game, id_category) VALUES (10, 1);
INSERT INTO game_categories (id_game, id_category) VALUES (11, 3);
INSERT INTO game_categories (id_game, id_category) VALUES (11, 1);
INSERT INTO game_categories (id_game, id_category) VALUES (12, 9);
INSERT INTO game_categories (id_game, id_category) VALUES (13, 2);
INSERT INTO game_categories (id_game, id_category) VALUES (13, 6);
INSERT INTO game_categories (id_game, id_category) VALUES (14, 5);
INSERT INTO game_categories (id_game, id_category) VALUES (15, 1);
INSERT INTO game_categories (id_game, id_category) VALUES (16, 4);
INSERT INTO game_categories (id_game, id_category) VALUES (17, 10);
INSERT INTO game_categories (id_game, id_category) VALUES (17, 7);
INSERT INTO game_categories (id_game, id_category) VALUES (18, 3);





INSERT INTO game_platforms (id_game, id_platform) VALUES (1, 4);
INSERT INTO game_platforms (id_game, id_platform) VALUES (2, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (2, 2);
INSERT INTO game_platforms (id_game, id_platform) VALUES (2, 3);
INSERT INTO game_platforms (id_game, id_platform) VALUES (3, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (3, 5);
INSERT INTO game_platforms (id_game, id_platform) VALUES (3, 6);
INSERT INTO game_platforms (id_game, id_platform) VALUES (4, 2);
INSERT INTO game_platforms (id_game, id_platform) VALUES (4, 5);
INSERT INTO game_platforms (id_game, id_platform) VALUES (5, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (5, 2);
INSERT INTO game_platforms (id_game, id_platform) VALUES (5, 3);
INSERT INTO game_platforms (id_game, id_platform) VALUES (6, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (6, 4);
INSERT INTO game_platforms (id_game, id_platform) VALUES (7, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (7, 2);
INSERT INTO game_platforms (id_game, id_platform) VALUES (7, 3);
INSERT INTO game_platforms (id_game, id_platform) VALUES (8, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (8, 4);
INSERT INTO game_platforms (id_game, id_platform) VALUES (8, 7);
INSERT INTO game_platforms (id_game, id_platform) VALUES (9, 2);
INSERT INTO game_platforms (id_game, id_platform) VALUES (9, 3);
INSERT INTO game_platforms (id_game, id_platform) VALUES (9, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (10, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (10, 4);
INSERT INTO game_platforms (id_game, id_platform) VALUES (11, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (11, 2);
INSERT INTO game_platforms (id_game, id_platform) VALUES (11, 3);
INSERT INTO game_platforms (id_game, id_platform) VALUES (12, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (12, 4);
INSERT INTO game_platforms (id_game, id_platform) VALUES (13, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (13, 2);
INSERT INTO game_platforms (id_game, id_platform) VALUES (14, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (14, 7);
INSERT INTO game_platforms (id_game, id_platform) VALUES (15, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (15, 2);
INSERT INTO game_platforms (id_game, id_platform) VALUES (16, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (16, 3);
INSERT INTO game_platforms (id_game, id_platform) VALUES (17, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (17, 4);
INSERT INTO game_platforms (id_game, id_platform) VALUES (18, 1);
INSERT INTO game_platforms (id_game, id_platform) VALUES (18, 2);
INSERT INTO game_platforms (id_game, id_platform) VALUES (18, 3);


INSERT INTO reviews (title, content, rating, created_at, id_user, id_game) VALUES 
('Un chef-d''oeuvre absolu', 'Elden Ring est sans doute le meilleur jeu auquel j''ai joué. 
La liberté d''exploration, la profondeur du lore et la difficulté bien dosée en font une expérience
 unique.', 10, '2024-02-01 14:00:00', 2, 2);


INSERT INTO reviews (title, content, rating, created_at, id_user, id_game) VALUES 
('Zelda réinventé', 'Breath of the Wild a complètement redéfini le genre open world. 
Chaque coin de la carte réserve une surprise. Un incontournable.', 9, '2024-02-05 16:00:00', 2, 1);

INSERT INTO reviews (title, content, rating, created_at, id_user, id_game) VALUES 
('Hades, une surprise de taille', 'Je ne suis pas fan des roguelikes mais Hades m''a converti. L''histoire,
 le gameplay et la bande son sont excellents.', 9, '2024-02-10 18:00:00', 3, 10);

INSERT INTO reviews (title, content, rating, created_at, id_user, id_game) VALUES 
('RDR2 : une épopée cinématographique', 'Red Dead Redemption 2 est plus qu''un jeu, 
c''est une oeuvre d''art. Arthur Morgan est l''un des meilleurs personnages de l''histoire du jeu 
vidéo.', 10, '2024-02-15 12:00:00', 1, 3);


INSERT INTO comments (content, created_at, id_user, id_review) VALUES
 ('Totalement d''accord, Elden Ring est une masterpiece !', '2024-02-02 10:00:00', 3, 1);

INSERT INTO comments (content, created_at, id_user, id_review) VALUES 
('Je suis encore bloqué sur Margit... mais je continue !', '2024-02-03 11:00:00', 1, 1);

INSERT INTO comments (content, created_at, id_user, id_review) VALUES 
('BotW m''a réconcilié avec la série Zelda.', '2024-02-06 09:00:00', 1, 2);

INSERT INTO comments (content, created_at, id_user, id_review) VALUES
 ('Hades est tellement addictif, impossible de s''arrêter.', '2024-02-11 20:00:00', 2, 3);