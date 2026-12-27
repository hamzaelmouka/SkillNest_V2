USE skillnest;
SET @admin = '$2y$10$ii5Dj2q2ytbVtY63mdDX8O7qQiCFxuR2SXScvrgN3k9Wwvx/INpQ2';
SET @apprenant = '$2y$10$NtvEBQfievu0iRDJsQnflu23raQ26/9RHEfe1k6yUrclkesqoS7ra';

INSERT INTO categories (nom, description)
VALUES
('Programmation', 'Apprentissage programmation'),
('Web Design', 'Creation des sites web'),
('Base de donnees', 'Gestion des donnees'),
('Marketing', 'Marketing digital'),
('Cybersecurite', 'Protection informatique'),
('Intelligence artificielle', 'Decouverte IA');

INSERT INTO courses
(titre, description_courte, formateur, niveau, heures, categories_id, prix, note, inscrits, etat, date_publication, langue)
VALUES
('HTML pour debutants', 'Apprendre les bases HTML','Ahmed', 'debutant', 10, 1, 0, 4.5, 120, 'publie', '2026-01-10', 'fr'),

('CSS moderne', 'Apprendre le style CSS','Sara', 'intermediaire', 15, 2, 120, 4.2, 85, 'publie', '2026-01-20', 'fr'),

('JavaScript', 'Apprendre JavaScript','Youssef', 'debutant', 20, 3, 200, 4.8, 150, 'publie', '2026-02-05', 'ar'),

('MySQL debutant', 'Introduction aux bases de donnees','Fatima', 'debutant', 12, 3, 150, 4.0, 90, 'publie', '2026-02-15', 'fr'),

('Introduction Python', 'Decouvrir Python','Omar', 'debutant', 18, 1, 0, 4.7, 200, 'publie', '2026-02-25', 'en'),

('Photoshop', 'Apprendre Photoshop','Salma', 'intermediaire', 14, 2, 180, 4.3, 75, 'publie', '2026-03-01', 'fr'),

('Marketing digital', 'Strategie marketing digital','Karim', 'avance', 22, 4, 250, 4.6, 110, 'publie', '2026-03-10', 'ar'),

('Cybersecurite', 'Proteger les systemes','Nadia', 'avance', 25, 3, 300, 4.9, 95, 'publie', '2026-03-20', 'en'),

('Git et GitHub', 'Gerer les versions du code','Ahmed', 'debutant', 8, 1, 0, 4.4, 180, 'publie', '2026-04-01', 'fr'),

('React JS', 'Creer des interfaces React','Sara', 'avance', 30, 1, 350, 4.8, 130, 'publie', '2026-04-05', 'en'),

('PHP', 'Developpement web avec PHP','Youssef', 'intermediaire', 20, 1, 220, 4.1, 70, 'publie', '2026-04-10', 'ar'),

('UI UX Design', 'Conception des interfaces','Fatima', 'intermediaire', 16, 2, 190, 4.5, 60, 'publie', '2026-04-15', 'fr'),

('SEO debutant', 'Optimisation des moteurs de recherche','Omar', 'debutant', 10, 4, 0, 4.0, 140, 'publie', '2026-04-20', 'ar'),

('Intelligence artificielle', 'Introduction a IA','Salma', 'avance', 28, 3, 400, 4.9, 100, 'publie', '2026-05-01', 'en'),

('Python avance', 'Programmation Python avancee','Karim', 'avance', 35, 1, 320, 4.7, 80, 'publie', '2026-05-05', 'fr'),

('Illustrator', 'Creation graphique avec Illustrator','Nadia', 'intermediaire', 18, 2, 210, 4.3, 55, 'publie', '2026-05-10', 'ar'),

('Excel debutant', 'Apprendre Excel gratuitement','Ahmed', 'debutant', 9, 3, 0, 4.2, 160, 'publie', '2026-05-15', 'fr'),

('Machine Learning', 'Introduction au Machine Learning','Sara', 'avance', 32, 6, 450, 4.8, 65, 'publie', '2026-05-20', 'en'),

('Reseaux informatiques', 'Comprendre les reseaux','Youssef', 'intermediaire', 24, 5, 280, 4.4, 90, 'publie', '2026-06-01', 'ar'),

('Publicite en ligne', 'Creer des campagnes publicitaires','Fatima', 'intermediaire', 15, 4, 230, 4.1, 45, 'publie', '2026-06-05', 'fr'),

('Deep Learning', 'Introduction au Deep Learning','Omar', 'avance', 40, 6, 500, 4.9, 50, 'publie', '2026-06-10', 'en'),

('Laravel', 'Developpement avec Laravel','Salma', 'avance', 30, 1, 300, NULL, 0, 'brouillon', NULL, 'fr'),

('Figma', 'Apprendre Figma','Karim', 'debutant', 12, 2, 150, NULL, 0, 'brouillon', NULL, 'ar'),

('Ethical Hacking', 'Introduction au hacking ethique','Nadia', 'avance', 25, 5, 350, NULL, 0, 'brouillon', NULL, 'en'),

('Data Science', 'Introduction a la Data Science','Ahmed', 'intermediaire', 28, 6, 400, NULL, 0, 'brouillon', NULL, 'fr');



INSERT INTO users (nom, email, password_hash, role) VALUES
('Admin SkillNest', 'admin@skillnest.ma', @admin, 'admin');

INSERT INTO users (nom, email, password_hash) VALUES
('Yassine Amrani', 'yassine@skillnest.ma', @apprenant),
('Salma Bennani',  'salma@skillnest.ma',   @apprenant),
('Omar Tazi',      'omar@skillnest.ma',    @apprenant),
('Imane Alaoui',   'imane@skillnest.ma',   @apprenant),
('Mehdi Chraibi',  'mehdi@skillnest.ma',   @apprenant),
('Sara Idrissi',   'sara@skillnest.ma',    @apprenant),
('Hamza Berrada',  'hamza@skillnest.ma',   @apprenant),
('Nadia Fassi',    'nadia@skillnest.ma',   @apprenant);

INSERT INTO lessons (course_id, titre, position, duration_minutes) VALUES
(1,'Introduction',1,10), (1,'Notions de base',2,25), (1,'Exercice pratique',3,40),
(2,'Introduction',1,12), (2,'Notions de base',2,30), (2,'Exercice pratique',3,35),
(3,'Introduction',1,8),  (3,'Notions de base',2,20), (3,'Exercice pratique',3,45),
(4,'Introduction',1,15), (4,'Notions de base',2,28), (4,'Exercice pratique',3,50),
(5,'Introduction',1,10), (5,'Notions de base',2,22), (5,'Exercice pratique',3,30),
(6,'Introduction',1,14), (6,'Notions de base',2,26), (6,'Exercice pratique',3,38);

INSERT INTO enrollments (user_id, course_id, progression) VALUES
(2,1,50), (2,2,20),  (2,3,0),
(3,1,100),(3,4,35),
(4,2,60), (4,3,10),  (4,5,0),
(5,1,75), (5,5,40),
(6,2,100),(6,4,5),   (6,5,90),
(7,1,0),  (7,3,55),
(8,2,30), (8,4,80),  (8,5,15),
(9,1,45), (9,3,100);