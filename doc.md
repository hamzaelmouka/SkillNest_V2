#Test 1 : ##double inscription

`ERROR 1062 (23000): Duplicate entry '2-1' for key 'enrollments.user_id'`
--L'apprenant 2 est déjà inscrit au cours 1. La contrainte UNIQUE (user_id, course_id) refuse une deuxième inscription.

#Test 2 : ##progression à 120

`ERROR 3819 (HY000): Check constraint 'enrollments_chk_1' is violated.`
--La contrainte CHECK (progression BETWEEN 0 AND 100) refuse toute valeur en dehors de 0 à 100.

# Commandes Docker Compose et MySQL — SkillNest V2

## Docker Compose

- **docker compose config** : vérifie la configuration du fichier `docker-compose.yml`.
- **docker compose up -d --build** : construit les images et démarre les conteneurs en arrière-plan.
- **docker compose ps** : affiche les conteneurs du projet et leur état.
- **docker compose logs db** : affiche les logs du conteneur MySQL.
- **docker compose exec db** : exécute une commande à l'intérieur du conteneur MySQL.
- **docker compose exec web** : exécute une commande à l'intérieur du conteneur PHP-Apache.

## Fichiers et configuration

- **Get-Content .\docker-compose.yml** : affiche le contenu du fichier Docker Compose.
- **Get-Content .\Dockerfile** : affiche le contenu du Dockerfile.
- **Get-Content .\sql\schema.sql** : affiche le contenu du script SQL.
- **Get-Content .\sql\schema.sql | ForEach-Object** : affiche le contenu du fichier avec les numéros de lignes.

## Base de données MySQL

- **docker compose exec db mysql -u root -proot** : ouvre le client MySQL depuis le conteneur.
- **SHOW TABLES** : affiche les tables de la base de données sélectionnée.
- **docker compose exec db mysql -u root -proot -e "USE skillnest; SHOW TABLES;"** : affiche directement les tables de la base `skillnest` depuis PowerShell.

## Création et vérification

- **CREATE TABLE IF NOT EXISTS** : crée une table si elle n'existe pas déjà.
- **PRIMARY KEY** : définit la clé primaire d'une table.
- **AUTO_INCREMENT** : génère automatiquement les identifiants.
- **FOREIGN KEY** : définit une clé étrangère entre deux tables.
- **REFERENCES** : indique la table et la colonne référencées.
- **CHECK** : impose une condition sur les valeurs enregistrées.
- **DEFAULT** : définit une valeur par défaut.
- **NOT NULL** : interdit les valeurs NULL.
- **UNIQUE** : interdit les valeurs en double.

## Vérification du script SQL

- **docker compose logs db** : permet de détecter les erreurs pendant l'exécution de `schema.sql`.
- **ERROR 1064** : indique généralement une erreur de syntaxe SQL.
- **ready for connections** : confirme que le serveur MySQL est prêt à recevoir des connexions.

## Fichiers et connexion

- **require** : inclut un autre fichier PHP.
- **new PDO()** : ouvre la connexion entre PHP et MySQL.
- **try / catch** : essaie le code et attrape les erreurs.
- **PDOException** : erreur venant de la base de données.

## Requêtes avec PDO

- **query()** : exécute une requête sans valeur de l'utilisateur.
- **prepare()** : prépare une requête avec des paramètres comme `:id`.
- **execute()** : donne les valeurs et exécute la requête.
- **fetch()** : récupère une seule ligne.
- **fetchAll()** : récupère toutes les lignes.

## Formulaires

- **$_GET** : lit les valeurs dans l'adresse.
- **$_POST** : lit les valeurs envoyées par un formulaire.
- **$_SERVER['REQUEST_METHOD']** : indique si la méthode est GET ou POST.
- **isset()** : vérifie qu'une variable existe.
- **empty()** : vérifie qu'une variable est vide.
- **trim()** : enlève les espaces au début et à la fin.
- **filter_var()** : vérifie le format de l'email.

## Sécurité

- **password_hash()** : transforme le mot de passe en hachage.
- **password_verify()** : compare le mot de passe avec le hachage.
- **htmlspecialchars()** : protège contre l'injection de HTML (XSS).
- **prepare() + execute()** : protègent contre l'injection SQL.

## Session et redirection

- **session_start()** : ouvre la session.
- **$_SESSION** : garde les informations de l'utilisateur connecté.
- **session_destroy()** : supprime la session (déconnexion).
- **header('Location: ...')** : redirige vers une autre page.
- **exit** : arrête le code après la redirection.