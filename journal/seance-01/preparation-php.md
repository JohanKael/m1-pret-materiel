# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU001803 |
| **Système** (Windows, macOS, Linux et version) | macOS 27.3.1 |
| **Méthode d'installation** | Homebrew |
| **Durée de l'installation** | 1mn |

## Résultats des tests

**Test 1, `php -v` :**

```text
PHP 8.6.1 (cli) (built: Dec 15 2026 17:21:45) (NTS)
Copyright © The PHP Group and Contributors
Built by Homebrew
Zend Engine v4.6.1, Copyright © Zend by Perforce
    with Zend OPcache v8.6.1, Copyright ©, by Zend by Perforce
```

**Test 2, extensions :**

Commande exécutée :

```bash
php -m | grep -i -E "pdo_sqlite|sqlite3|mbstring"
```

Résultat :

```text
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```text
PHP 8.6.1 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré (fonctionne : oui ou non) :**

**Oui.**

Commande exécutée :

```bash
php -S localhost:8000
```

Résultat dans le terminal :

```text
PHP 8.6.1 Development Server (http://localhost:8000) started
```

Résultat dans le navigateur :

```text
Bonjour depuis PHP 8.6.1
```

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Aucune erreur rencontrée | Sans objet | Sans objet |

## Usage de l'IA (si utilisée)

**Prompt envoyé :** Peux-tu reformuler ces résultats selon cette mise en forme?

**Réponse retenue :** 

**Vérification effectuée :** Les résultats ont été repris à partir des sorties obtenues dans le terminal et dans le navigateur.