# Journal de la séance 5 : Flight PHP

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002552 |
| **Nom et prénom** | RAMILISON Malko Tsilavo |
| **Date** | 29/12/2026 |
| **Durée réelle** | 02h50 |
| **Dépôt public** | [https\://github.com/Malko-Tsilavo/m1-pret-materiel.git](https://github.com/Malko-Tsilavo/m1-pret-materiel.git) |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | Séance 05: livré avec Partie 4 à 6 effectué |
| **Système et version de Composer et PHP** | Windows, Composer 2.11.4 et PHP 8.4.29 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | X | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | X | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | X | ☐ |
| Lire le code source d'une bibliothèque | ☐ | X | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | X | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4\.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 10:45 | 1 | Mises en places du chargeur généré par composeur | Aucune | Aucune |
| 11:10 | 2 | Complétion et mises en places des routes | Aucune | Aucune |
| 11:30 | 3 | Migration des contrôleurs et vue  | La nouvelle architecture des controllers | Documentation en détails de l’architecture controller de Flight |
| 13:00 | 4 | Remplissage et déduction du tableau de comparaison | Aucune | Aucune |
| 13:15 | 5 | Inspection de code de bibliothèque | Aucune | Aucune |
| 13:30 | 6 | Accomplissement du défis API JSON (défi A) | Aucune | Aucune |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : Le composer.lock contient les informations exacte des dépendance avec leur source git tel qu’il est versionné afin que tout les utilisateur puisse installé la même dépendance. La différence entre composer install et composer update est que composer install récupère et installe les dépendance selon les informations de composer.lock alors que composer update prends les versions récentes plus compatible

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée l'objet contrôleur, pas notre code directement. Elle récupère le paramètre \$id dans l’url tel que si ce n’est pas un entier nous recevons l’erreur  Argument \#1 (\$id) must be of type int, string given

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
| :---- | :---- | :---- | :---- |
| Lecture de la méthode et du chemin | Récupération avec `$_SERVER['REQUEST_METHOD']` et `$_SERVER['REQUEST_URI']`, puis traitement de l'URL. | `Flight::request()->method` et `Flight::request()->url`. | 5 à 10 |
| Correspondance des routes | Boucle `foreach`, comparaison des méthodes HTTP et expressions régulières avec `preg_match()`. | `Flight::route()` avec déclaration directe des routes. | 20 à 35 |
| Paramètres d'URL | Extraction des paramètres avec `preg_match_all()` et remplacement des paramètres dynamiques. | Paramètres déclarés directement dans les routes avec `@id:[0-9]+`. | 10 à 20 |
| Lecture de GET et POST | Utilisation de `$_GET` et `$_POST`. | `Flight::request()->query` et `Flight::request()->data`. | 3 à 6 |
| Rendu des vues | Fonction de rendu personnalisée, tampon de sortie et intégration dans le layout. | `Flight::render()` avec la fonction d'aide `afficher()`. | 5 à 10 |
| Réponses 404 et 405 | Gestion manuelle des routes inexistantes et des méthodes HTTP non autorisées. | `Flight::map('notFound', ...)` pour les pages introuvables et gestion des erreurs HTTP avec Flight. | 10 à 20 |
| Redirection | Fonction personnalisée utilisant `header('Location: ...')` et `exit`. | `$this->app->redirect()`. | 2 à 4 |
| Chargement des classes | Autoloader personnalisé avec `spl_autoload_register()` ou chargement manuel. | Autoloading Composer avec PSR-4. | 5 à 10 |

> Réponse : En conclusion, Flight simplifie le développement en prenant en charge de plusieur tâche comme le routage, la gestion des requêtes, l’affichage des vues et les redirections. Cependant, les modèles, la validation des données, les gabarits et les règles de gestion restent à notre charge. Le micro-framework nous permet ainsi de réduire le code répétitif et nous permet de se concentrer sur la logique.  
> 

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : 

---

## 3\. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | Redirection vers accueil | Oui |
| `GET /equipements/2` | Redirection vers equipement détails | Oui |
| `GET /equipements/abc` | Erreur 404, Page introuvable | Oui |
| `GET /equipements/999` | Erreur 404 equipement introuvable  | Oui |
| `POST /prets/nouveau` avec des données invalides |  | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | Réussi avec redirection | Oui |
| `php tests/modeles.php` | Réussi avec la création temporaires et les test de requêtes | Oui |

---

## 4\. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :  
  Fichier : `flight/net/Route.php`  
  Ligne principale : 151 (`preg_replace_callback()`).  
  Vérification de la correspondance : ligne 167 (`preg_match()`).  
    
    
    
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :  
  Séance 5 : `$this->app->redirect('/equipements');`  
  Séance 4 : utilisation de `header('Location: ...')`, suivie de `exit;`.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

- aucun usage

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Failed to download flightphp/core from dist: The file could not be written ... Permission denie`d` | Composer n'arrivait pas à écrire l'archive ZIP téléchargée dans le dossier `vendor/composer`. | Exécuter `composer install --prefer-source` pour privilégier le téléchargement depuis les sources Git. | Vérifier les permissions d'écriture du dossier du projet et disposer de Git pour utiliser `--prefer-source`. |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A  
    
- **Démarche suivie** : Créer les fonctions apiListe qui récupère avec Equipement::tous() puis envoi dans un json et apiDetail qui fait la même chose avec Equipement::trouver((int) \$id) mais qui envoie un message d’erreur et un code en cas d’inexistance dans EquipementController et ajouter leur routes dans routes.php  
    
- **Résultat** (captures dans `journal/seance-05/captures/`) :  
    
- **Limites constatées** : Il ne prennent pas de filtre de recherche et ne renvoie que les détails de l’équipement sans les historiques de prets

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Apport de Composer à un projet PHP**  
Composer apport un immense avantage à un projet PHP via la possibilité d’accès non au framework offrant une architecture ordonnée, un routage établi et une facilité de traitement

**2\. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**  
On ne versionne pas vendor car il contient uniquement en stockage les differents dépendances installé alors que composer.lock elle contient les détails exacte sur les versions et installation des dépendances à faire pour que tout le monde possèdes les mêmes dépendances.

**3\. Comment Flight associe-t-il une route à une méthode de contrôleur ?**  
Avec `Flight::route()`, en indiquant la méthode HTTP, le chemin et la classe et méthode du contrôleur à appeler. 

**4\. Un comportement de Flight qui a différé de votre routeur de la séance 4**  
Flight gère automatiquement la correspondance des routes et les paramètres d'URL. Par exemple, une URL qui ne respecte pas la contrainte numérique `[0-9]+` ne correspond pas à la route et déclenche une réponse 404\. 

**5\. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

* Les modèles : pour gérer les accès à la base de données et les requêtes SQL.  
* La validation : pour vérifier les données saisies dans les formulaires.

**6\. Une raison d'utiliser un micro-framework et une raison de s'en passer**

* **Avantage:**  
  Usage de plusieurs fonctionnalité et bibliothèque déjà installé dans le framework  
* **Inconvénient:**

  Moins de liberté si on souhaite faire des personnalisations

---

## 9\. Bilan

- **Une notion maintenant claire** : L’architecture MVC et la méthode de travail avec le framework Flight.  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 0  
- **Résultat de l'installation de Docker (pour la séance 6\)** :   
- 1\. Docker version 29.6.2, build dfc4efb  
- 2\. Hello from Docker\! This message shows that your installation appears to be working correctly.  
- **Question à poser en début de séance 6** : Est ce que init.php doit-être aussi lancer par docker?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | X | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | X | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | X | ☐ |
| Lire le code source d'une bibliothèque | ☐ | X | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | X | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-05/` du dépôt public  
- [x] Captures dans `journal/seance-05/captures/`  
- [x] Sources placées dans `seance-05/`, commits poussés  
- [x] Tag `seance-05` créé et poussé