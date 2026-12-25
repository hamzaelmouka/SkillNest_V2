 SELECT cat.nom as category , c.titre FROM courses c INNER JOIN categories cat ON c.categories_id=cat.id;

-- +---------------------------+---------------------------+
-- | category                  | titre                     |
-- +---------------------------+---------------------------+
-- | Programmation             | HTML pour debutants       |
-- | Web Design                | CSS moderne               |
-- | Base de donnees           | JavaScript                |
-- | Base de donnees           | MySQL debutant            |
-- | Programmation             | Introduction Python       |
-- | Web Design                | Photoshop                 |
-- | Marketing                 | Marketing digital         |
-- | Base de donnees           | Cybersecurite             |
-- | Programmation             | Git et GitHub             |
-- | Programmation             | React JS                  |
-- | Programmation             | PHP                       |
-- | Web Design                | UI UX Design              |
-- | Marketing                 | SEO debutant              |
-- | Base de donnees           | Intelligence artificielle |
-- | Programmation             | Python avance             |
-- | Web Design                | Illustrator               |
-- | Base de donnees           | Excel debutant            |
-- | Intelligence artificielle | Machine Learning          |
-- | Cybersecurite             | Reseaux informatiques     |
-- | Marketing                 | Publicite en ligne        |
-- | Intelligence artificielle | Deep Learning             |
-- | Programmation             | Laravel                   |
-- | Web Design                | Figma                     |
-- | Cybersecurite             | Ethical Hacking           |
-- | Intelligence artificielle | Data Science              |
-- +---------------------------+---------------------------+

 SELECT cat.nom as category , c.titre FROM courses c INNER JOIN categories cat ON c.categories_id=cat.id WHERE c.etat='publie' ;


-- +---------------------------+---------------------------+
-- | category                  | titre                     |
-- +---------------------------+---------------------------+
-- | Programmation             | HTML pour debutants       |
-- | Web Design                | CSS moderne               |
-- | Base de donnees           | JavaScript                |
-- | Base de donnees           | MySQL debutant            |
-- | Programmation             | Introduction Python       |
-- | Web Design                | Photoshop                 |
-- | Marketing                 | Marketing digital         |
-- | Base de donnees           | Cybersecurite             |
-- | Programmation             | Git et GitHub             |
-- | Programmation             | React JS                  |
-- | Programmation             | PHP                       |
-- | Web Design                | UI UX Design              |
-- | Marketing                 | SEO debutant              |
-- | Base de donnees           | Intelligence artificielle |
-- | Programmation             | Python avance             |
-- | Web Design                | Illustrator               |
-- | Base de donnees           | Excel debutant            |
-- | Intelligence artificielle | Machine Learning          |
-- | Cybersecurite             | Reseaux informatiques     |
-- | Marketing                 | Publicite en ligne        |
-- | Intelligence artificielle | Deep Learning             |
-- +---------------------------+---------------------------+


 SELECT cat.nom as category , c.titre FROM courses c INNER JOIN categories cat ON c.categories_id=cat.id WHERE c.etat='publie' ORDER BY c.titre;
-- +---------------------------+---------------------------+
-- | category                  | titre                     |
-- +---------------------------+---------------------------+
-- | Web Design                | CSS moderne               |
-- | Base de donnees           | Cybersecurite             |
-- | Intelligence artificielle | Deep Learning             |
-- | Base de donnees           | Excel debutant            |
-- | Programmation             | Git et GitHub             |
-- | Programmation             | HTML pour debutants       |
-- | Web Design                | Illustrator               |
-- | Base de donnees           | Intelligence artificielle |
-- | Programmation             | Introduction Python       |
-- | Base de donnees           | JavaScript                |
-- | Intelligence artificielle | Machine Learning          |
-- | Marketing                 | Marketing digital         |
-- | Base de donnees           | MySQL debutant            |
-- | Web Design                | Photoshop                 |
-- | Programmation             | PHP                       |
-- | Marketing                 | Publicite en ligne        |
-- | Programmation             | Python avance             |
-- | Programmation             | React JS                  |
-- | Cybersecurite             | Reseaux informatiques     |
-- | Marketing                 | SEO debutant              |
-- | Web Design                | UI UX Design              |
-- +---------------------------+---------------------------+

SELECT * FROM lessons WHERE course_id = 1 ORDER BY position ASC;
+----+-----------+-------------------+----------+------------------+
| id | course_id | titre             | position | duration_minutes |
+----+-----------+-------------------+----------+------------------+
|  1 |         1 | Introduction      |        1 |               10 |
|  2 |         1 | Notions de base   |        2 |               25 |
|  3 |         1 | Exercice pratique |        3 |               40 |
+----+-----------+-------------------+----------+------------------+
SELECT u.nom, c.titre, e.progression FROM users u INNER JOIN enrollments e ON u.id = e.user_id 
INNER JOIN courses c ON e.course_id = c.id WHERE u.id = 2;
+----------------+---------------------+-------------+
| nom            | titre               | progression |
+----------------+---------------------+-------------+
| Yassine Amrani | HTML pour debutants |          50 |
| Yassine Amrani | CSS moderne         |          20 |
| Yassine Amrani | JavaScript          |           0 |
+----------------+---------------------+-------------+

-- 2)
SELECT c.titre, COUNT(e.id) AS nb_inscrits FROM courses c LEFT JOIN enrollments e
ON c.id = e.course_id GROUP BY c.id, c.titre;

+---------------------------+-------------+
| titre                     | nb_inscrits |
+---------------------------+-------------+
| HTML pour debutants       |           5 |
| CSS moderne               |           4 |
| JavaScript                |           4 |
| MySQL debutant            |           3 |
| Introduction Python       |           4 |
| Photoshop                 |           0 |
| Marketing digital         |           0 |
| Cybersecurite             |           0 |
| Git et GitHub             |           0 |
| React JS                  |           0 |
| PHP                       |           0 |
| UI UX Design              |           0 |
| SEO debutant              |           0 |
| Intelligence artificielle |           0 |
| Python avance             |           0 |
| Illustrator               |           0 |
| Excel debutant            |           0 |
| Machine Learning          |           0 |
| Reseaux informatiques     |           0 |
| Publicite en ligne        |           0 |
| Deep Learning             |           0 |
| Laravel                   |           0 |
| Figma                     |           0 |
| Ethical Hacking           |           0 |
| Data Science              |           0 |
+---------------------------+-------------+


SELECT c.titre, COALESCE(SUM(l.duration_minutes), 0) AS duree_totale FROM courses c LEFT JOIN lessons l 
ON c.id = l.course_id
GROUP BY c.id, c.titre;

SELECT u.nom, COUNT(DISTINCT e.course_id) AS nb_cours FROM users u
INNER JOIN enrollments e ON u.id = e.user_id
GROUP BY u.id, u.nom
HAVING COUNT(DISTINCT e.course_id) >= 2;


-- 3]
SELECT
    c.id,
    c.titre,
    c.students_count AS ancien_nombre,
    COUNT(e.id) AS nombre_reel
FROM courses c
LEFT JOIN enrollments e
    ON c.id = e.course_id
GROUP BY
    c.id,
    c.titre,
    c.students_count;