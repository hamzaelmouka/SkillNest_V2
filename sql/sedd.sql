INSERT INTO categories (nom, description)
VALUES
('Programmation', 'Apprentissage programmation'),
('Web Design', 'Creation des sites web'),
('Base de donnees', 'Gestion des donnees'),
('Marketing', 'Marketing digital'),
('Cybersecurite', 'Protection informatique'),
('Intelligence artificielle', 'Decouverte IA');

INSERT INTO courses
(titre, description_courte, formateur, niveau, heures,
 categories_id, langue)
VALUES
('HTML pour debutants', 'Apprendre les bases HTML','Ahmed', 'debutant', 10, 1, 'fr'),

('CSS moderne', 'Apprendre le style CSS','Sara', 'intermediaire', 15, 2, 'fr'),

('JavaScript', 'Apprendre JavaScript','Youssef', 'debutant', 20, 3, 'ar'),
