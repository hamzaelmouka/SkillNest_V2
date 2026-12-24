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