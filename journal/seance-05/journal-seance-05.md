# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU001803 |
| **Nom et prénom** | RAFANOMEZANTSOA Johan Kaël |
| **Date** | 29/12/2026 |
| **Durée réelle** | 4h25|
| **Dépôt public** | https://github.com/JohanKael/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
| **Système et version de Composer et PHP** | MacOS, PHP v8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☒ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☒ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.  
1. Le routeur  
2. Le chargeur automatique
3. La gestion de session

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15mn| 1 | Complétion d'autoload dans composer.json. Suppression de app/autoload.php. Test php tests/modeles.php| | |
| 1h30| 2 | Configuration de point d'entrée. Configuration des routes selon Flight. Adaptation du code sans Controller| | |
| 1h| 3 | Migration des contrôleurs à la fois| | |
| 30mn| 4 | Tableau de comparaison| | |
| 40mn| 5 | Recherche dans les fichiers sources de Flight| | |
| 30mn| 6 | Ajout d'API qui retourne au format JSON| | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : Le fichier composer.lock contient les versions exactes des dépendances installées dans le projet et les informations nécessaires pour les récupérer. composer install installe les versions dans composer.lock et composer update recherche des versions compatibles et met à jour composer.lock

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée maintenant l'objet contrôleur. Si une méthode de contrôleur déclare un paramètre int $ id, PHP rencontre un incompatibilité et envoi le code 500. Le message était: App\Controllers\EquipementController::detail(): Argument #1 ($ id) must be of type int, string given, called in vendor/flightphp/core/flight/core/Dispatcher.php on line 344.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Les fonctions prises en charges sont: gestion des url et chemin, gestion des méthode HTTP, gestion des redirections, et chargement des classes

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Le routeur de la séance 4 a été fait manuellement-de la recherche des méthodes jusqu'au controlleur. La lecture du code source nous montre plus comment une fonction marche réellement en interne

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | Page d'accueil| Oui|
| `GET /equipements/2` | Page détail de l'équipement| Oui|
| `GET /equipements/abc` | Page d'erreur avec layout. Code 404: La page demandée est introuvable.| Oui|
| `GET /equipements/999` | Page d'erreur avec layout. Code 404: Equipement introuvable| Oui|
| `POST /prets/nouveau` avec des données invalides | Toutes les erreurs sont affichées| Oui|
| `POST /prets/nouveau` avec des données valides (code de redirection) | Redirection vers la page de détail de l'équipement. Code 303 See Other| Oui|
| `GET /prets/3/retour` (route déclarée en POST seulement) | Erreur 405: Method not allowed| Oui|
| `php tests/modeles.php` | Réussites des tests| Oui|

---

### 3.1 Tableau de comparaison - Partie 4, Niveau 2
| **Fonction**                       | **Séance 4 (code écrit par vous)** | **Séance 5 (Flight)** | **Lignes de code supprimées (estimation)** |
|------------------------------------|------------------------------------|-----------------------|--------------------------------------------|
| Lecture de la méthode et du chemin | public function methode(): string<br>    {<br>        return $_SERVER['REQUEST_METHOD'];<br>    }<br><br>    public function chemin(): string<br>    {<br>        $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);<br>        $chemin = rtrim($chemin, '/');<br>        return $chemin === '' ? '/' : $chemin;<br>    }                                   | $chemin = Flight::request()->url;<br>$methode = Flight::request()->method;                      | 8                                           |
| Correspondance des routes          | return [<br>    ['GET',  '#^/$#',                       [AccueilController::class, 'index']],<br>];                                   | Flight::route('GET /prets/retards', [PretController::class, 'retards']);                      | 0                                           |
| Paramètres d'URL                   | preg_match($motif, $chemin, $trouve)<br>array_shift($trouve);<br>$parametres = array_map('intval', $trouve);                                   | Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);                      | 2                                           |
| Lecture de GET et POST             | public function get(string $cle): string<br>    {<br>        return trim($_GET[$cle] ?? '');<br>    }<br><br>    public function post(string $cle): string<br>    {<br>        return trim($_POST[$cle] ?? '');<br>    }                                   | GET: Flight::request()->query;<br>POST: Flight::request()->data;                      | 4                                           |
| Rendu des vues                     | $this->vue('accueil', [<br>            'statistiques' => $statistiques,<br>        ], 'Accueil');                                   | afficher('accueil',<br>            ['statistiques' => $statistiques,],<br>            'Accueil'<br>        );                      | 0                                           |
| Réponses 404 et 405                | function erreur(int $code, string $message): void<br>{<br>    http_response_code($code);<br><br>    vue('erreur', [<br>        'message' => $message,<br>        'code' => $code,<br>    ], 'Erreur ' . $code);<br><br>    exit;<br>}                                   | function erreur(int $code, string $message): void<br>{<br>    Flight::response()->status($code);<br><br>    Flight::render('erreur', [<br>        'message' => $message,<br>        'code' => $code,<br>    ], 'contenu');<br><br>    Flight::render('layout', [<br>        'titre' => 'Erreur ' . $code,<br>    ]);<br><br>    exit;<br>}                      |                                            |
| Redirection                        | function rediriger(string $chemin): void<br>{<br>    header('Location: ' . url($chemin));<br>    exit;<br>}                                   | Flight::redirect('/equipements/' . $idEquipement);                      | 2                                           |
| Chargement des classes             | spl_autoload_register(function (string $classe): void {<br>    $prefixe = 'App\\';<br><br>    if (!str_starts_with($classe, $prefixe)) {<br>        return;<br>    }<br><br>    $chemin = __DIR__ . '/' . str_replace('\\', '/', substr($classe, strlen($prefixe))) . '.php';<br><br>    if (is_file($chemin)) {<br>        require $chemin;<br>    }<br>});                                   | require RACINE . '/app/autoload.php';<br>require RACINE . '/vendor/autoload.php';                      | 8                                           |

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : vendor/flightphp/core/flight/net/Route.php. ligne 151
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : Code 405. vendor/flightphp/core/flight/net/Route.php ligne 286
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :  
public function _redirect(string $url, int $code = 303): void
    {
        $base = $this->get('flight.base_url');

        if ($base === null) {
            $base = $this->request()->base;
        }

        // Append base url to redirect url
        if ($base !== '/' && strpos($url, '://') === false) {
            $url = $base . preg_replace('#/+#', '/', '/' . $url);
        }

        $this->triggerEvent('flight.redirect', $url, $code);

        $this->response()
            ->clearBody()
            ->status($code)
            ->header('Location', $url)
            ->send();
    }  
  
  
function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

  - **Partie / niveau** : Partie 1, Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Essai de lire les Controller pour voir le problème
- **Prompt envoyé** : Comment migrer un un MVC fait maison vers Flight au niveau du controller si dans mon Controller qui est la classe parent des autres controlleurs j'ai un Request(fait maison) qui est instancié dans le constructeur quand l'objet Controller est instancié?
- **Réponse retenue (résumé)** : Flight comprend déjà son propre système de gestion de requête en Flight::request()
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Error: Undefined type 'App\Controllers\Flight'.(EquipementController.php)| Manque d'import de Flight| Ajout de use Flight;| Quand on utilise Flight|
| Erreur lors du lancement de / après avoir configurer index.php et routes.php: 500 Internal Server Error                                                                         | Lorsque Flight appelle le AccueilController, il a besoin d'instancier un Controller qui exige un objet request mais Flight ne peut pas lui transmettre cet argument                         | Enlever le constructeur dans Controller et l'attribut request                    | Lors du changement vers Flight, on migre le Controller vers Flight et le Controller doit alors suivre la logique de Flight                       |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, API en JSON
- **Démarche suivie** : Ajout de route dans routes.php. Ajout des fonctions dans EquipementController. Test curl dans le terminal
- **Résultat** (captures dans `journal/seance-05/captures/`) : 
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

>  Permet d'ajouter facilement des dépendances dans le projet

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

>  composer.lock est versionner parce qu'elle définit les dépendances installées et vendor les contient

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> par Flight::route('GET /', [AccueilController::class, 'index']);

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

>  Le controlleur avec flight est instancié directement, tandis que le routeur de la seance04 nécessitait une Requete

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Les modèles(gestion de la base de données) et gestion dans les vues 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Un microframework comprend déjà des fonctions qui sont nécessaires et peuvent ne plus être refait à la main. La raison de s'en passer c'est que si l'on ne le maîtrise pas bien, vaut mieux écrire les fonctions nous-même

---

## 9. Bilan

- **Une notion maintenant claire** : L'utilisation de Flights
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.Docker version 29.9.2, build a82e528
  2.
  3.
- **Question à poser en début de séance 6** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☒ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
