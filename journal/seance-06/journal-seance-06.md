# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU001803 |
| **Nom et prénom** | RAFANOMEZANTSOA Johan Kaël |
| **Date** | 30/12/2026 |
| **Durée réelle** | 3h10|
| **Dépôt public** | https://github.com/JohanKael/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | |
| **Système et version de Docker** | MacOS, PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☒ | ☐ | ☐ | ☐ |
| Lire un `Dockerfile` | ☒ | ☐ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☒ | ☐ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☒ | ☐ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☒ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.
- docker --version: Docker version 29.10.2, build a82e528
- docker run hello-world: Hello from Docker! This message shows that your installation appears to be working correctly.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20mn| 1 | Excecution des commandes. Test de tests/modeles.php avec Docker| | |
| 35mn| 2 | Complétion des trous et création des fichiers. Construction de l'image. Lancement du conteneur| | |
| 1h| 3 | Ecriture de docker-compose.yml et adaptation de config.php. Lancement et arrêt du conteneur sans suppression du volume| | |
| 30mn| 4 | Test avec volume, avec suppression du volume et sans volume| | |
| 25mn| 5 | Mesure de cache après modification| | |
| 20mn| 6 | Set d'un healthcheck| | |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : l'option --rm signifie supprimer le conteneur après son arrêt. L'option -v montre la version. La version de PHP du conteneur peut différer de celle de ma machine car cette version là est utilisé et monté dans Docker et c'est Docker qui utilise cette version pour tester le modeles.php et non ma machine.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : composer.json et composer.lock passe avant le code car contrairement au reste du code, elle ne change pas souvent. À la deuxième construction sans fichier changé, elle se fait plus rapidement. Apache sert public au lieu de la racine du projet pour que toutes requêtes passent par index.php, de ce fait les autres dossier ne sont pas accessibles. 

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : La configuration de l'environnement vient plutôt que le code car le code aura ensuite besoin de cet environnement. Docker compose down supprime juste le conteneur mais avec l'option -v, le volume est aussi supprimé

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : Elle est stocké au /var/lib/docker/volumes/seance-06_donnees/_data. Les données qui méritent d'être stocké dans le volume sont les données que l'on souhaite conserver malgré la suppression du conteneur

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : Si COPY composer... et RUN composer install venaient après COPY . . alors chaque modification d'un fichier du projet pourrait entraîner une réinstallation inutile des dépendances.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | La page d'accueil s'ouvre sous le port 8080| Oui|
| Logs du premier démarrage : création de la base | web-1  \| Première exécution : création de la base<br>web-1  \| Base créée : 4 équipements| Oui|
| Logs d'un second démarrage : pas de recréation | Il n'y a plus de log| Oui|
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Le prêt est toujours présent| Oui|
| `docker compose down -v` puis `docker compose up` : état de la base | L'état de la base est restauré| Oui|
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | L'application est accessible localement sans conteneur| Oui|
| `php tests/modeles.php` sur la machine hôte | Les tests sont réussis| Oui|

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : Le prêt est enregistré avec le volume mais avec down -v le volume est supprimé et la base est recrée
- **Expérience B : durée de la 2e construction sans modification** : 0.7s
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : modification d'une vue: COPY .., jusqu'à RUN chmod +x /usr/local/bin/entrypoint.sh. Modification de composer.json: COPY composer.json composer.lock ./ jusqu'à RUN chmod +x /usr/local/bin/entrypoint.sh
- **Expérience B : taille de l'image et couche la plus lourde** : Image: 781mb. Couche: 353mb

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, Niveau 2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : c'est quoi docker-compose.yml?
- **Réponse retenue (résumé)** : docker-compose.yml est un fichier qui permet de définir et de gérer plusieurs conteneurs Docker en un ensemble
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : Elle permet à plusieurs conteneur de se communiquer entre eux

### Échange n° 2

- **Partie / niveau** : Partie 3, Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : documentation sur la syntaxe de service de docker compose
- **Prompt envoyé** : comment créer un service web et ajouter un port de redirection?
- **Réponse retenue (résumé)** : Dans Docker Compose, tu peux créer un service web avec la propriété services, puis configurer une redirection de port avec ports.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Ajustement du code dans docker-compose.yml
- **Apprentissage (une phrase, avec vos mots)** : la première ligne commence par services: et pour le port de redirection c'est ports: -'8080:80'(port local vers port conteneur)

### Échange n° 3

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** : Lecture de documentation docker-compose.yml
- **Prompt envoyé** : à quoi sert l'image dans la documentation de docker-compose.yml? Et ai-je besoin de cela pour créer un service web? 
- **Réponse retenue (résumé)** : l'image sert à indiquer quelle image Docker doit être utiliser pour créer le conteneur. Oui il est nécessaire
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : L'image est nécessaire mais on peut l'implémenter en image ou en build

### Échange n° 4

- **Partie / niveau** : Partie 3, Niveau 2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : quel est le code minimum qu'on peut retrouver dans un docker-compose.yml?
- **Réponse retenue (résumé)** : les codes minimums sont services: web: image: xxx
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : L'image reste essentielle mais le minimum à ajouter pour accéder au serveur web est le ports:

### Échange n° 5

- **Partie / niveau** : Partie 6, Niveau 3
- **Essai seul avant le prompt (durée, résultat)** : Lecture de documentation
- **Prompt envoyé** : c'est quoi un multi-stage build et à quoi cela sert?
- **Réponse retenue (résumé)** : Le multi-stage build est une fonctionnalité de Docker qui permet d'utiliser plusieurs images de base dans un même Dockerfile, afin de séparer les étapes de construction de l'application de son environnement final d'exécution. Son principal but est de réduire la taille de l'image finale
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Modification du Dockerfile
- **Apprentissage (une phrase, avec vos mots)** : C'est un séparation par étapes des images pour réduire la taille de l'image mais c'est surtout utile car l'application n'a pas forcément besoin de Git et de Composer pour être executé


---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, Contrôle de santé
- **Démarche suivie** : Recherche de syntaxe healthcheck de Docker, ajout de healthcheck dans docker-compose, ajout de curl dans Dockerfile à installer, docker compose --build -d et test avec docker compose ps 
- **Résultat** (captures dans `journal/seance-06/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

>  Une image contient tous le code,dépendances etc pour lancer l'application. Un conteneur est celui qui s'occupe d'éxecuter cet image

**2. Rôle d'un volume et exemple de donnée à y placer**

>  Volume contient des données que l'on ne veut pas perdre même après destruction d'un conteneur. Exemple de donnée à y placer: variable d'environnement

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

>  Car cela pourrait forcer d'autres instructions même si rien n'a changé pour cette instruction juste parce que l'instruction qui se trouvait au-dessus a changé

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

>  Pour une raison de sécurité. On ne hardcode jamais les variables dans le projet

**5. À quoi sert un fichier `.dockerignore` ?**

>  Un fichier dockignore sert à exclure certains fichiers pour le build pour ne pas surcharger inutilement l'execution

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

>  L'avantage pour un projet étudiant est que le projet n'est pas volumineux alors le build ne met pas trop de temps. Une limite serait que certaines dépendances pourrait être télécharger via internet

---

## 9. Bilan

- **Une notion maintenant claire** : Dockerfile, docker compose
- **Une notion encore floue** : Syntaxe de structuration dans Dockerfile
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : Dockerfile(certaines syntaxes)
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1.Un serveur de base de données a besoin d'un serveur indépendant
  2.SQLite est accessible directement via fichier
  3.SQLite ne comprend pas de migration
- **Question à poser en début de séance 7** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☒ |
| Lire un `Dockerfile` | ☐ | ☐ | ☐ | ☒ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☐ | ☒ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☐ | ☒ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [ ] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [ ] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-06/` du dépôt public
- [ ] Captures dans `journal/seance-06/captures/`
- [ ] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé
