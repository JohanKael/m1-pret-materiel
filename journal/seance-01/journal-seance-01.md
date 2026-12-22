# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU001803 |
| **Nom et prénom** | RAFANOMEZANTSOA Johan Kaël |
| **Date** | 22/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https\://github.com/JohanKael/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐✓ |
| Formulaire HTML | ☐ | ☐ | ☐✓ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐✓ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐✓ | ☐ |
| Tests responsive | ☐ | ☐✓ | ☐ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
|  | 1 | Squelette liste.html complétée. Ajout de trois équipements fait. Upload html dans [https\://validatehtml.com/](https://validatehtml.com/) passé&nbsp; | Lien détail matériel: /detail?reference=VP-001(choix initial) et /detail/VP-001 | Pour une page html le choix initial était le plus adapté |
|  | 2 | Squelette formulaire.html complété. Test de la validation native fait. Click sur label et observation du focus. |  |  |
|  | 3 | Navigation, Mise en page, Tableau, Actions, Formulaire, Bouton Principal et Pied de page fini | Recherche exacte des différents éléments du sujet dans la documentation de Bootstrap(1h et plus pour tout faire) | Demande à l’IA l'équivalence et la section dans laquelle se trouve cet élément, si possible j’ai demandé un lien précis |
|  | 4 | Capture enregistrée dans le journal. Correction du débordement du tableau dans liste.html fait |  |  |
|  | 5 | Squelette detail.html fait. Redirection des liens mis à jour |  |  |
|  | 6 |  |  |  |

Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport sert à adapter la taille du contenu de la page entière selon le format utilisé(mobile, tablette ou ordinateur). On sépare thead et tbody car thead est pour l’en-tête de la table et tbody est pour les données ou contenus de la table

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id sert à reconnaître un élément dans la page pour l’utiliser avec css ou js et name sert à obtenir la valeur d’un input

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Elle se replie en dessous de la largeur 992\. La classe responsable est .navbar-expand-lg

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1&nbsp;  
- **Essai seul avant le prompt** (durée, résultat) : Essaie de compléter tous les trous-de mémoire- par recherche des champs sémantiques html&nbsp;  
- **Prompt envoyé** : quelles sont les balises sémantiques html? Explique les brièvement  
- **Réponse retenue** (résumé) : les balises sémantiques ont chacun leur utilités, utiliser les div en tant que conteneur pourrait marcher mais il est mieux pour le prochain lecteur et le navigateur de voir des balises sémantiques utilisées. Il existe encore plusieurs balises sémantiques en dehors de ceux utilisés généralement comme \<code\>, \<pre\>, \<time\>, etc,…  
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :  
- **Apprentissage** (une phrase, avec vos mots) : il faut éviter de surcharger une page par les div et/ou span même si avec du css le résultat est le même

### Échange n° 2

- **Partie / niveau** : Partie 2, niveau 1  
- **Essai seul avant le prompt** : Click dans l’input et non sur le label  
- **Prompt envoyé** : Donnes moi les utilités de for, id et name  
- **Réponse retenue** : Ce sont des paramètres nécessaires dans un formulaire  
- **Réponse rejetée ou modifiée** :&nbsp;  
- **Vérification effectuée** :&nbsp;  
- **Apprentissage** : for est pour l’association du label à l’input, id est pour identifier un élément de la page et name pour l’envoi de données

### Échange n° 3

- **Partie / niveau** : Partie 3  
- **Essai seul avant le prompt** : Recherche manuelle de responsive navbar dans la documentation de Bootstrap  
- **Prompt envoyé** : Donnes moi le lien pour une navbar extensible quand l’écran rétrécit  
- **Réponse retenue** : La fonctionnalité bootstrap pour un navbar ou button extensible est “collapse”  
- **Réponse rejetée ou modifiée** : l’IA a proposé une alternative de code navbar qui ne convenait pas à mon approche et assez difficile à implémenter car je n’ai envoyé aucun code  
- **Vérification effectuée** : Lecture du document officiel de bootstrap, implémentation simple et léger de la fonctionnalité collapse, test dans le navigateur  
- **Apprentissage** : Tout est dans la documentation, mais il faut savoir bien chercher ou demander à l’IA le nom de l’équivalence de la fonctionnalité dans bootstrap

### Échange n° 4

- **Partie / niveau** : Partie 6  
- **Essai seul avant le prompt** : Recherche manuelle de comment changer les couleurs principales de bootstrap  
- **Prompt envoyé** : Comment je fais pour changer la couleur primaire notamment le bleu et le vert dans style.css?  
- **Réponse retenue** : On override la couleur dans css en utilisant :root et la couleur change instantanément  
- **Réponse rejetée ou modifiée** : L’IA a montré du rouge au lieu de bleu pour le primary colour  
- **Vérification effectuée** : Ajout de boutons vert et bleu. Test dans le navigateur. Les couleurs changent(même dans les autres pages)  
- **Apprentissage** : Il suffit de sur-écrire le :root en changeant une couleur par celle que l’on veut

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, Charte ITU  
- **Démarche suivie** : Recherche dans la documentation, demande à l’IA comment implémenter le changement de couleur, ajout des nouvelles couleurs dans style.css  
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** :&nbsp;

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste |  |  |
| Lisibilité du HTML |  |  |
| Rapidité pour obtenir un premier résultat |  |  |
| Liberté de personnalisation |  |  |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**

\<header\>: l’en-tête de la page

\<footer\>: le pied de la page

\<main\>: contient le contenu principal de la page

\<nav\>: contient les liens de la navigation

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**

On associe label et champ avec for et id car for cible le champ qui porte l’id correspondant

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**

Aucun changement pour 500px mais rétrécit de 50% pour 900px

**4\. Différence entre `container` et `container-fluid`**

Container est assez défini même pour les grands écrans et container-fluid prends toute la largeur disponible de l’écran

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**

style.css prend la priorité pour une même priorité si elle est écrit au dessus de bootstrap

**6\. Intérêt et coût d'un framework CSS**

intérêt: rapidité et pas besoin d’écrire une ligne de css sauf si le framework est limité sur un cas précis

coût: la page peut être surchargée visuellement et on se perd parfois dans la documentation pour la recherche d’un effet ou changement sur un élément

---

## 7\. Bilan

- **Une notion maintenant claire** : le responsive design en utilisant un framework CSS est plus facile que d’écrire des CSS pour chaque largeur d’écran  
- **Une notion encore floue** : navbar collapse selon la taille de l’écran, surtout si il y a des links et sous links  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : index.html, ligne 24 à ligne 29&nbsp;  
- **Part du travail assistée par l'IA** (estimation en %) : 40%  
- **Question à poser en début de séance 2** : comment marche les navigations qui rétrecissent?&nbsp;

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐✓ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐✓ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐✓ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐✓ |
| Tests responsive | ☐ | ☐ | ☐ | ☐✓ |

---

## 8\. Liste de contrôle avant rendu

- [ ] ✓ Pages validées sans erreur  
- [ ] ✓ Numéro ETU renseigné en tête de journal  
- [ ] ✓ Journal placé dans `journal/seance-01/` du dépôt public  
- [ ] ✓ Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [ ] ✓ Sources placées dans `seance-01/`, commits poussés  
- [ ] ✓ Tag `seance-01` créé et poussé