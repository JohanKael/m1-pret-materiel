# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU001803 |
| **Nom et prénom** | RAFANOMEZANTSOA Johan Kaël |
| **Date** | 26/12/26 |
| **Durée réelle** | 5h15 |
| **Dépôt public** | https://github.com/JohanKael/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | MacOs, PHP v8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
1\.if elsif pour la pastille des états 2\.répétitions de $pdo=connecter() partout au lieu de centralisation  3\. requête SQL directement dans les pages au lieu de centralisation

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Observation de la requête, isolation du chemin demandé, configuration et connexion fait | Je ne savais pas quoi mettre en tant que deuxième paramètres de la racine et du dbfile | Demande à l'IA ce qu'est la variable RACINE et DB_FILE ainsi que leur utilités |
| | 2 | Complétion des trous, création des actions provisoires, test curl fait| | |
| | 3 | Déplacement du code page par page. Suppression des anciens fichiers. Mise à jour de init.php| Définition exacte des classes dans le cahier de charge| Demande à l'IA d'expliquer et comment pourrait marcher chaque classe|
| | 4 | Test des url fait| | |
| | 5 | Test de pret.sqlite dans public fait| | |
| | 6 | Utiliisation de session php pour la confirmation d'un prêt| Syntaxe oublié| Demande à l'IA comment marche les sessions sur php|

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant rtrim, le / à la fin n'est pas supprimé dans l'URI et après le slash est supprimé. public/ est passé en racine du serveur pour éviter d'exposer directement tous les fichiers internes

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : Cela permet de transmettre les éléments d'un tableau comme arguments individuels d'une fonction. Distinger 404 et 405 permet de savoir si une ressource existe(404) ou si une méthode spécifique ne peut être fait sur cette ressource(405). Il est essentiel de les convertir car les valeurs capturées par preg_match sont des chaînes de caractères

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Seulement le fichier index.php. Les anciennes pages contenait tout: les redirections, les requêtes, les logiques métiers ainsi que les structures html communes.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers de configuration, mot de passe et bdd ne doivent pas être exposés publiquements car cela pourrait présenter un risque majeur pour la protection des données des utilisateurs

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | Page d'accueil | Oui|
| `GET /equipements/` | La liste des équipements | Oui|
| `GET /equipements/3?q=x` | Détail de l'équipement ayant l'id 3 | Oui|
| `GET /equipements/999` | Montre un message d'erreur 404| Oui|
| `GET /equipements/abc` | Montre un message d'erreur 404| Oui|
| `POST /equipements` | Montre un message d'erreur 405| Oui|
| `GET /prets/3/retour` | Montre un message d'erreur 405| Oui|
| `POST /prets/3/retour` (prêt déjà rendu) | Montre un message d'erreur 409| Oui|
| `GET /index.php` | Montre un message d'erreur 404| Oui|

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : localhost:8000/pret.sqlite. Résultat obtenu: On peut télécharger la base de donnée. Code obtenu: 200
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : code obtenu 404 pour /src/db.php, /templates/layout.php. /data/pret.sqlite
- **Explication du risque** :placer la base de données dans public/ permet à n'importe quel visiteur de la télécharger et d'accéder aux données qu'elle contient.
- **Règle d'architecture retenue** : seuls les fichiers accessibles publiquement comme les CSS, images etc doivent être placés dans public/

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : C'est quoi une URI, un chemin et une requête sur PHP? donnes moi un example concret ainsi que les résultats de chaque lors d'un appel de lien
- **Réponse retenue (résumé)** : L'URI contient les ressources et les paramètres qui vont avec, le chemin indique où se trouve la ressource dans l'application et la requête correspond au paramètre accompagnant le chemin après le caractère "?"
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : L'URI est le chemin + paramètre, le chemin est la localisation où se trouve la ressource et la requête contient les paramètres

### Échange n° 2

- **Partie / niveau** : Partie 1, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Par recherche de document, je savais définir les constantes mais non le deuxième argument
- **Prompt envoyé** : Concrètement dans php brut, c'est quoi la variable RACINE, DB_FILE et NOM_APPLICATION? Comment les déclarer et à quoi ils servent? Réponds moi brièvement mais suffisamment clair.
- **Réponse retenue (résumé)** : define('RACINE', dirname(_DIR_)) et define('DB_FILE', RACINE . '/data/pret.sqlite')
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Application du code dans l'IDE
- **Apprentissage (une phrase, avec vos mots)** : On définit le deuxième paramètre de RACINE par dirname(_DIR_) et celui de DB_FILE par concaténation RACINE.'data/database.sqlite')(notamment database ici se fait remplacer par le nom de la database)

### Échange n° 3

- **Partie / niveau** : Partie 6, Niveau 3
- **Essai seul avant le prompt (durée, résultat)** : Documentation(durée 5min). Résultat: syntaxe mémorisé
- **Prompt envoyé** : Comment on utilise une session pour afficher un message qui peut disparaître après?
- **Réponse retenue (résumé)** : La session timer ne comprend pas de timer, alors il faut juste l'implémenter avant une redirection
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Implémentation dans le code, test sur emprunt et retour d'équipements dans la navigateur
- **Apprentissage (une phrase, avec vos mots)** : Il suffit juste de start une session, stocké le message que l'on veut passer, l'afficher avant une redirection et ensuite l'unset



---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B. Message de confirmation
- **Démarche suivie** : Documentation sur les sessions php. Demande à l'IA si il existe un moyen de l'afficher et après de le faire disparaître. Il n'y en a pas, on start et on unset ou on destroy. Implémentation du code. Test d'emprunt et de retour dans le navigateur
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique est index.php se trouvant dans le dossier public. C'est de là et de là qu'on accède à l'application. Le problème qu'il résout est que les autres pages, surtout ceux privés ne sont pas accessibles directement via la méthode GET

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> public/ est le seul dossier exposé par le serveur pour protéger les pages privés qui ne doivent pas être accessibles directement aux utilisateurs

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Le $_SERVER['REQUEST_URI'] contient l'URI qui contient à la fois le chemin et les paramètres indispensables pour certaines pages. On isole le chemin en parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> L'erreur 404 signifie que cette ressource n'existe pas de l'erreur 405 signifie que l'accès à cette ressource pour cette méthode n'est pas possible

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start commence la mise en mémoire tampon de la sortie PHP et ob_get_clean reçoit le contenu sous forme de caractères et vide et ferme le tampon.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 1. Centralisation de toutes les fonctions dans action.php au lieu de décentralisation des actions et services ainsi que les appels dans la base de données dans des directory bien distincts
> 2. Certaines fonctions et composants sont encore interdépendants

---

## 9. Bilan

- **Une notion maintenant claire** : La conception d'un framework php
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.Manque de répartition des tâches 
  2.Fonctions interdépendantes
  3.Protection des futur fichiers
- **Question à poser en début de séance 4** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☒ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
