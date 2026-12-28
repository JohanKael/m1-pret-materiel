# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU001803 |
| **Nom et prénom** | RAFANOMEZANTSOA Johan Kaël |
| **Date** | 28/12/26 |
| **Durée réelle** | 6h15|
| **Dépôt public** | https://github.com/JohanKael/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | |
| **Système et version de PHP** | MacOs, PHP v8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☒ | ☐ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
- On avait les requêtes, les vues etc éparpillés un peu partout, maintenant la séance 04 propose de les arranger pour ne pas se perdre et pour permettre de lire le projet en une seule fois en constant que chaque classe appartient à un espace de nom bien précis

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 1h | 1 | Complétion des trous. Création des méthodes | | |
| 1h| 2 | Complétion des trous. Création du contenu de Request.php et changement de la fonction repartir pour prendre new Request en tant que paramètre. Test avec essai.php| | |
| 2h| 3 | Création des fonctions selon le cahier de charge et suppression des fichiers src et templates| Adaptation du code en entier(chronophage)| |
| 1h| 4 | Test des modèles sans navigateur| | |
| 30mn| 5 | Modification des contraintes et test grep | | |
| 45mn| 6 | Ajout de Pret::enRetard()| | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static devant une méthode signifie qu'on peut accéder directement à la méthode sans l'instancier. La connexion est conserbée dans une propriété statique pour éviter d'avoir deux connexions différentes. self:: est pour une méthode ou proriété étant static et $this-> pour est utiliser sur une instance(besoin d'initialisation d'instance)

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction du chargeur quand une classe est utilisée mais qu'elle n'a pas encore été chargée. Si le nom du fichier ne correspond pas au nom de la classe, cela montre un erreur du type Fatal Error:Uncaught Error

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : Elle est publique pour que les autres controlleurs qui extends Controller puissent l'utiliser. Ce que l'on gagne dans le regroupement des validations dans le modèle est la centralisation des méthodes dans un fichier précis.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : On ne peut pas tester ainsi les vues, routages etc car il faut configurer d'autres environnement adéquat pour ces tests car ici on teste juste les modèles en accédant à la base de donnée, ce qui est un environnement favorable pour ce genre de test.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : On n'ajoute qu'un bout de code dans la fonction valider du Models/Pret.php. L'effort est minime car on trouve directement où se trouve ce fichier, contrairement à la séance 2 où l'on devait rechercher et où on se perdait des fois dans le code.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 10 vérifications écrites et 10 nombres réussis| Oui |
| `grep -rn "Database" app/Controllers app/Views` | Rien | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Rien | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Rien | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | Oui| Oui|

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : 
- if (
            $dateSortieValide
            && $dateRetourValide
            && $dateSortieObj->diff($dateRetourObj)->days > 14
        ) {
            $erreurs[] = "La durée du prêt ne peut pas dépasser 14 jours.";
        }  
  fichier modifié: Models/Pret.php
- **Même modification dans la séance 2 : fichiers concernés** : Fichier concerné: formulaire.php(dans mon cas formulaire-pret.php car j'ai séparé le post action du formulaire dans un autre fichier)
- **Conclusion sur la séparation des responsabilités** : C'est plus facile de trouver le code concerné

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : Que signifie ::self, comment et quand l'utiliser dans la fonction connexion?
- **Réponse retenue (résumé)** : C'est pour désigner un attribut ou une méthode propre à la fonction qui n'a pas besoin d'être instancier
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : Si un attribut ou une méthode est static, elle appartient à la classe, elle n'a pas besoin d'être instancier pour accéder à l'attribut ni à la méthode

### Échange n° 2

- **Partie / niveau** : Partie 1, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Essai de mettre array et false comme type de retour de la fonction tous(string $equipement)
- **Prompt envoyé** : que retourne une requête $stmt par connexion au database sur PHP si tous se passe bien et si rien ne marche ou si la ligne n'existe pas ou est vide?
- **Réponse retenue (résumé)** : la méthode execute retourne soit true soit false soit une PDOexception, la méthode fetch retourne soit un tableau soit false en cas de résultat vide et/ou aucune ligne trouvée et fetchAll retourne toujours un tableau(contenant toutes les lignes, soit une ligne soit un tableau vide)
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Test dans l'IDE et test de la fonction dans tests/modele.php
- **Apprentissage (une phrase, avec vos mots)** : Cela dépend de la méthode(execute, fetch, fetchAll)

### Échange n° 3

- **Partie / niveau** : Partie 1, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Essai de création de la fonction estDisponible(int $id) avec la requête SQL: 'SELECT * FROM equipements WHERE id = :id AND etat = :etat'
- **Prompt envoyé** : Comment faire pour que cette requête retourne un bool?
- **Réponse retenue (résumé)** : Pour mieux le faire, il faut mettre COUNT(*) et non * dans la selection, suivit de fetchColumn, de ce fait si il existe un équipement avec tel id et où disponibilité = 'Disponible' alors la première colonne sera 1, sinon 0. Puis on (bool) le résultat du $stmt
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Ajustement dans le code
- **Apprentissage (une phrase, avec vos mots)** : On peut l'éxecuter dans la requête dans ce cas de figure et non côté backend en if else car on ne récupère pas une ligne mais seulement voir si il existe une ligne ou non

### Échange n° 4

- **Partie / niveau** : Partie 2, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : Explique-moi de la manière la plus brief et simple ce que fait le spl_autoload_register? Si possible, utilise-le avec une figure dans le monde réelle
- **Réponse retenue (résumé)** : Le spl_autoload_register est comme un staff dans une bibliothèque à qui tu demandes un livre intitulé "X", la personne cherche dans le rayon où le livre est rangé et te le rapporte automatiquement
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : C'est une fonction qui enregistre un mécanisme permettant à PHP de retrouver et de charger automatiquement le fichier correspondant à une classe lorsqu'elle est utilisée

### Échange n° 5

- **Partie / niveau** : Partie 4, Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : Peut on copier un fichier sqlite pour faire un test à part?
- **Réponse retenue (résumé)** : Oui on peut copier le fichier pour un test
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Changement temporaire du fichier sqlite
- **Apprentissage (une phrase, avec vos mots)** : Oui il est possible de faire une copie ou de générer un fichier sqlite temporaire

### Échange n° 6

- **Partie / niveau** : Partie 4, Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : Que pourrait être un exemple de code de sortie non nul dans le test que je fais? Et comment supprimer la base temporaire automatiquement et non manuellement après le test?
- **Réponse retenue (résumé)** : On peut ajouter des variables de réussites et d'echec que l'on incrementera au fur et à mesure et exit le nombre d'echec en 1 qui signifiera qu'il y a eu des erreurs si on exit(1). Il suffit juste d'unlink le DB_FILE
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Ajout des code de sortie non nul et d'unlink pour le DB_FILE
- **Apprentissage (une phrase, avec vos mots)** : On utilise des incrémentations que l'on va exit. Et pour supprimer automatiquement le fichier, on utilise unlink DB_FILE

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Error: Undefined type 'App\Core\Request'.| La classe Request n'a pas encore été défini| Création de la classe Request et de ses fonctions nécessaires pour la fonction repartir du Router | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Création de la méthode dans models, création de la méthode enRetard dans le controlleur, ajout de routes dans routes.php et création de la page Views pour displays la liste des retards de retour de prêt
- **Résultat** (captures dans `journal/seance-04/captures/`) : Fait
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

>  Le modèle est pour l'accès à la base de donnée. La vue pour afficher les données venant de la base et le controlleur est le pont entre modèle et vue(collecte les données et choisit la vue et y envoie les données à afficher)

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> 1. Le controller dépend du modèle et de la vue tandis que le modèle et la vue non
> 2. Le flux est toujours Controller -> Modèle -> Controller -> View

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

>  Le chargeur automatique charge automatiquement les fichiers que l'on utilise mais qui n'ont pas encore été importé. L'association d'une classe à un fichier permet d'avoir une meilleure strucutre de code et une meilleure lisibilité

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

>  Tester un modèle ne nécessite pas forcément un navigateur car elle accède directement à la base

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> une méthode static est la méthode connexion de Database et une méthode d'instance est new Controller()

**6. Deux limites de ce MVC fait maison**

>  1. Manque de repository pour ne pas trop surcharger les modèles et controller
>  2. Les tests sont juste limitées au modèles
---

## 9. Bilan

- **Une notion maintenant claire** : chargeur automatique
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1.Le routeur
  2.Le chargeur automatique
  3.La gestion des sessions
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☒ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | ☒ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☐ | ☒ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
