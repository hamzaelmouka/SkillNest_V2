# SkillNest

SkillNest est un site de cours en ligne fait avec PHP, MySQL et Docker.

## Lancer le projet
```bash
docker compose up -d
```

## Ce qu'on peut faire
- **Visiteur** : voir les cours, filtrer par catégorie, créer un compte.
- **Apprenant** : se connecter, s'inscrire à un cours, voir « Mes cours ».
- **Admin** : ajouter un cours.

## Les tables
| Table | Contenu |
|---|---|
| categories | les catégories |
| courses | les cours |
| lessons | les leçons d'un cours |
| users | les comptes (apprenant ou admin) |
| enrollments | les inscriptions et la progression |

## Mots importants
- **PDO** : objet PHP pour se connecter à MySQL.
- **prepare / execute** : requête protégée contre l'injection SQL.
- **INNER JOIN** : garde seulement les lignes liées dans les deux tables.
- **LEFT JOIN** : garde toutes les lignes de la première table, même sans lien.
- **COUNT / SUM** : compter / additionner.
- **GROUP BY** : faire un calcul par groupe.
- **HAVING** : filtrer après le calcul.
- **$_GET** : valeurs dans l'adresse.
- **$_POST** : valeurs d'un formulaire.
- **$_SESSION** : mémoire de l'utilisateur connecté.
- **password_hash** : cache le mot de passe.
- **password_verify** : vérifie le mot de passe.
- **htmlspecialchars** : affiche un texte sans exécuter de HTML.

## La colonne inscrits
La colonne `inscrits` est écrite à la main. Elle ne correspond pas
au nombre réel d'inscriptions dans `enrollments`.
Une information doit être stockée à un seul endroit.
Il faut donc calculer le nombre avec `COUNT`.

## Test d'injection SQL
On tape `' OR '1'='1` :
- dans la connexion : « Email ou mot de passe incorrect » ;
- dans `details.php?id=` : « Cours introuvable ».

La requête préparée traite la saisie comme un simple texte.
## Aperçu
![Page d'accueil](docs/accueil.png)
## Diagramme de cas d'utilisation
![Cas d'utilisation](image/use-case.png)

## ERD (schéma de la base)
![ERD](image/erd.png)