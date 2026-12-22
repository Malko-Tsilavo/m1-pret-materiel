# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU002552 |
| **Système** (Windows, macOS, Linux et version) | Windows 11 64 bits |
| **Méthode d'installation** | Archive officielle PHP pour Windows : PHP 8.4.29, x64, Non Thread Safe (NTS), ZIP |
| **Durée de l'installation** | À compléter |

## Résultats des tests

**Test 1, `php -v` :**

```text
PHP 8.4.29 (cli)
```

**Test 2, extensions :**

```text
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```text
PHP 8.4.29 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) :

Oui. Le serveur intégré PHP démarre avec la commande `php -S localhost:8000`.

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| `Cannot validate since a PHP installation could not be found. Use the setting 'php.validate.executablePath' to configure the PHP executable.` | VS Code ne trouvait pas l'exécutable PHP pour la validation. | Configuration du chemin `C:\\php\\php.exe` dans les paramètres de VS Code. |
| `PHP executable not found. Install PHP and add it to your PATH or set the php.debug.executablePath setting` | Le chemin de l'exécutable PHP n'était pas correctement configuré pour le débogage. | Configuration de `php.debug.executablePath` avec le chemin `C:\\php\\php.exe`. |

## Usage de l'IA (si utilisée)

**Prompt envoyé :**
« Aide-moi à installer et configurer PHP 8.4 sur Windows 11, à activer les extensions PDO SQLite, SQLite3 et mbstring, puis à vérifier son fonctionnement dans VS Code et dans le terminal. »

**Réponse retenue :**
Les instructions d'installation de PHP depuis l'archive officielle Windows, la création du fichier `php.ini`, l'activation des extensions nécessaires et la configuration du chemin de l'exécutable PHP dans VS Code.

**Vérification effectuée :**
- Vérification de la version avec `php -v`.
- Vérification des extensions avec `php -m`.
- Exécution d'un script PHP avec SQLite.
- Démarrage du serveur intégré avec `php -S localhost:8000`.
- Vérification de l'affichage de la page PHP dans le navigateur.