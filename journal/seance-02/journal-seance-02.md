# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU001803 |
| **Nom et prénom** | RAFANOMEZANTSOA Johan Kaël |
| **Date** | 22/12/2026 |
| **Durée réelle** | 7h40    |
| **Dépôt public** | https://github.com/JohanKael/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | MacOS - PHP v8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
|  | 1 | Complétion des trous des fichiers schema.sql, inc/db.php et init.php. Excution de php init.php. Vérification de l'existence de data/pret.sqlite qui est non répertorié dans git status. Relance de php init.php   |  |  |
|  | 2 | Remplacement des tableaux statiques  par des tableaux dynamiques et complétion des trous. Ajout des pastilles de couleur selon l'état et un message lorsque la liste est vide  | Difficulté sur la façon d'écrire les conditions en PHP | Demande à l'IA sur comment on écrit les conditions sur PHP |
|  | 3 | Complétion du cahier de charges. Test de formulaire vide et input invalide. Vérification de changement d'état d'emprunt. Test d'emprunt de matériel déjà emprunté fait.   | Difficulté sur le  display des valeurs saisies même après l'apparition d'erreur  | Il suffit d'échapper la value de $_POST   |
|  | 4 | Complétion du cahier de charges. Modification de la redirection dans formulaire.php fait.  |  |  |
|  | 5 | Factorisation des headers et footers dans différents pages et intégration de ces dernières dans toutes les pages avec un titre de page différent | Syntaxe d'intégration oublié | Demande à l'IA comment intégrer une portion de page dynamique dans une autre page |
|  | 6 | Test d'injection SQL. Préparation de requête préparé et test de nouveau.  |  |  |
|  | 7 | Affichage de nombre des équipements par état |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La différence entre le premier lancement et le second est le fait que la première fois le fichier data/pret.sqlite est créé. ERRMODE_EXCEPTION définit la manière dont une erreur ou exception est montrée. Le fichier .sqlite n'est pas versionné car dans schema.sql il y a drop table if exists alors à chaque fois on reset tout

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : <?= ... ?> est pour afficher une variable dans html et <?php echo ... ?> pour afficher un résultat une logique dans PHP. (int) devant $eq['id'] pour assurer que c'est bien un int.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Lors de l'envoi du formulaire, il y a la redirection vers la liste.php. Ce ne serait pas la même sans le redirect car il y aurait un risque de renvoi de formulaire.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 42 lignes * 4 pages. Include c'est pour inclure un fichier facultatif dont la présence n'est pas nécessaire pour permettre au code de compiler et require représente un ou plusieurs fichiers nécessaires aux fonctionnements de l'application. C'est fragile car les pages deviennent interdépendantes-certaines variables sont affichées dans d'autres pages et sans cela la page ne montrent aucune information.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, il y a aussi les vulnérabilités tel que XSS. Non, les deux sont complémentaires pour bien protéger l'application

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | Message d'erreur sur tous les champs vides  | Oui |
| E-mail invalide | Message d'erreur disant 'L'adresse e-mail est invalide' | Oui |
| Retour antérieur à la sortie | Message d'erreur disant 'la date de retour ne peut être antérieur à la date de sortie' | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Prêt validé, état changé en Prêté et redirection vers la page liste.php | Oui |
| Actualisation (F5) après enregistrement | Toujours sur la liste.php | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Message disant 'Cet équipement n'existe pas ou n'est plus disponible.' | Oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $q = $_GET['q'] ?? '';
$sql = "SELECT * FROM equipements";
if ($q !== '') {
    $sql .= " WHERE designation = '" . $q . "'";
}
$sql .= " ORDER BY designation ASC";
$equipements = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
- **Recherche normale** (valeur saisie et résultat) : Caméra(valeur saisie), Caméra(résultat)
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : SELECT * FROM equipements WHERE designation='' OR '1'='1' ORDER BY designation ASC(requête obtenue), tous les équipements(résultat affiché), cela recherche une désignation vide mais quand il y a l'opérateur OR avec '1'='1' qui est toujours vrai alors tous les équipements sont obtenus.
- **Correction appliquée** (copiez la ligne de code) :     $pdo = connecter();
    $q = $_GET['q'] ?? '';
    $sql = "SELECT * FROM equipements";
          if ($q !== '') {
        $sql .= " WHERE designation = :q";
    }
    $sql .= " ORDER BY designation ASC";
    $stmt = $pdo->prepare($sql);
    if ($q !== '') {
        $stmt->execute(['q' => $q]);
    } else {
        $stmt->execute();
    }
    $equipements = $stmt->fetchAll(PDO::FETCH_ASSOC);
- **Résultat après correction** : Aucun équipement

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  <?= $pret['emprunteur'] ?>
- **Valeur enregistrée** :  le <script>alert('XSS')</script> a été enregistré en tant qu'emprunteur dans la table prets
- **Comportement observé dans la page** :  L'état de l'appareil est Prêté et lorsque qu'on essaye de voir dans les détails il y a une alerte et il n'y a pas de nom d'emprunteur
- **Explication** : Le script est inséré dans la table et lors de la récupération de cette valeur-sans l'échappement-PHP l'insère directement dans le html envoyé au navigateur d'où le navigateur qui interprète la balise script et son éxecution
- **Correction appliquée et résultat** : ré-ajouter l'échappement. Résultat: HTML affiche le nom de l'emprunteur comme <script>alert('XSS')</script>

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 1, Niveau 1
- **Essai seul avant le prompt** (durée, résultat) :  5mn, sans résultat
- **Prompt envoyé** :  dans une simple fonction de PDO sur PHP, quels sont les setAttribute nécessaires et à quoi servent-elles?
- **Réponse retenue** (résumé) :  Il y a 3 attributs: ATTR_ERRMODE, ATTR_DEFAULT_FETCH_MODE et ATTR_EMULATE_PREPARES
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : documentation PHP, revue de possible erreur dans le terminal
- **Apprentissage** (une phrase, avec vos mots) : Les attributs nommées sont important car ils permettent de définir comment une exception sera levée et ainsi que la manière dont on retourne les résultats des requêtes-surtout avec fetch()

### Échange n° 2

- **Partie / niveau** :  Partie 2, Niveau 1
- **Essai seul avant le prompt** :  Essai de création des conditions manuellement et comme résultats, les équipements disparaissaient
- **Prompt envoyé** :  Comment on écrit exactement les conditions en PHP?
- **Réponse retenue** :  L'écriture des conditions ne contiennent pas de "{ }", il suffit d'utiliser un ":"
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  Changement dans le code et vérification de la liste dans le navigateur
- **Apprentissage** : Les conditions en PHP ne contiennent pas nécessairement des "{ }" et il faut échapper les résultats venant de la base pour qu'elle s'affichent proprement

### Échange n° 3

- **Partie / niveau** :  Partie 3, Niveau 2
- **Essai seul avant le prompt** :  Essai manuel d'envoi des données en POST
- **Prompt envoyé** :  Dans php sans framework, comment se passe l'envoi d'un seul input via form post ainsi que la récéption de ce dernier?
- **Réponse retenue** :  On créer un endpoint qu'on met dans action et on récupère par $_POST en faisant bien attention à utiliser le bon name mentionné dans le formulaire pour un input
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  Test et affichage dans le endpoint donné
- **Apprentissage** : Il n' y a aucun import, on utilise juste les $_POST et $_GET

### Échange n° 4

- **Partie / niveau** :  Partie 3, Niveau 2
- **Essai seul avant le prompt** :  Demande de l'utilité de la validation côté serveur si il y a déjà la validation côté client
- **Prompt envoyé** :  Comment se pourrait-il que l'on ait besoin des validations côté serveur si l'on a déjà les required côté client?
- **Réponse retenue** :  Un utilisateur peut envoyer directement une requête POST sans passer par ton formulaire HTML et required peut être supprimé côté client.
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  Test en inspection dans le navigateur et envoi de la requête
- **Apprentissage** : Il est toujours conseillé d'avoir une validation côté serveur

### Échange n° 5

- **Partie / niveau** :  Partie 5, Niveau 2
- **Essai seul avant le prompt** :  Erreur syntaxique php lors de la création des footer et header
- **Prompt envoyé** :  Comment les headers et footers dynamiques sur php brute sont fait? 
- **Réponse retenue** :  On crée des fichiers footer et header, on les require_once dans les fichiers les utilisant pour que la page ne soit pas généré si elles manquent. On peut aussi avoir des titres dynamiques.
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  Débug dans l'IDE et vérification dans le navigateur.
- **Apprentissage** : Il suffit de factoriser le code et de les appeller en php en require_once

### Échange n° 6

- **Partie / niveau** :  Partie 7, Niveau 3
- **Essai seul avant le prompt** :  Utilisation d'une préparation de requête
- **Prompt envoyé** :  Comment préparer et excécuter $stmt avec $pdo si on a pas de paramètre dynamique à lier dans la requête?
- **Réponse retenue** : on peut toujours utiliser execute comme $stmt->execute();
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** : Revue de code dans l'IDE et constatation des résultats dans le navigateur
- **Apprentissage** : Quand on prépare une requête, on l'éxecute même sans paramètre et après on fetchAll();

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** :  Préparation de requête en groupe by et affichage du nombre des états par état
- **Résultat** (captures dans `journal/seance-02/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
POST est utilisé pour les formulaires et GET pour afficher les données(dans les liens).  
Usage GET: detail.php?id=1
Usage POST: formulaire.php

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
C'est pour éviter les vulnérabilités surtout tel que les injections SQL

**3\. Rôle de `htmlspecialchars`, et faille évitée**
Elle transforme les caractères spéciaux en caractères que html peut comprendre. Faille évitée: XSS

**4\. Pourquoi rediriger après un POST réussi ?**
Pour éviter le renvoi du formulaire par maladresse

**5\. Différence entre `include` et `require`**
Include est facultatif-sans l'élément la page marche et charge toujours
Require est pour les éléments et/ou variables nécessaires dans une page

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
Les deux défauts sont:
- les fonctions comme la validation POST ne sont pas mis dans des dossiers spécifiques
- on se perd facilement si l'on garde cette structure mais qu'on crée plusieurs pages

---

## 9\. Bilan

- **Une notion maintenant claire** :  l'échappement des données
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\.if elsif pour la pastille des états 2\.répétitions de $pdo=connecter() partout au lieu de centralisation  3\. requête SQL directement dans les pages au lieu de centralisation
- **Question à poser en début de séance 3** : C'est quoi XSS en détail et les vrais dangers que cela représente?


### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☒ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/captures/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [x] Tag `seance-02` créé et poussé