# Journal de la séance 5 : Flight PHP

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002552 |
| **Nom et prénom** | RAMILISON Malko Tsilavo |
| **Date** | 29/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | [https\://github.com/Malko-Tsilavo/m1-pret-materiel.git](https://github.com/Malko-Tsilavo/m1-pret-materiel.git) |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** |  |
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
|  | 4 |  |  |  |
|  | 5 |  |  |  |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : Le composer.lock contient les informations exacte des dépendance avec leur source git tel qu’il est versionné afin que tout les utilisateur puisse installé la même dépendance. La différence entre composer install et composer update est que composer install récupère et installe les dépendance selon les informations de composer.lock alors que composer update prends les versions récentes plus compatible

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée l'objet contrôleur, pas notre code directement. Elle récupère le paramètre \$id dans l’url tel que si ce n’est pas un entier nous recevons l’erreur  Argument \#1 (\$id) must be of type int, string given

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3\. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` |  |  |
| `GET /equipements/2` |  |  |
| `GET /equipements/abc` |  |  |
| `GET /equipements/999` |  |  |
| `POST /prets/nouveau` avec des données invalides |  |  |
| `POST /prets/nouveau` avec des données valides (code de redirection) |  |  |
| `GET /prets/3/retour` (route déclarée en POST seulement) |  |  |
| `php tests/modeles.php` |  |  |

---

## 4\. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :  
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :  
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  
- **Réponse retenue (résumé)** :  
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

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Failed to download flightphp/core from dist: The file could not be written ... Permission denie`d` | Composer n'arrivait pas à écrire l'archive ZIP téléchargée dans le dossier `vendor/composer`. | Exécuter `composer install --prefer-source` pour privilégier le téléchargement depuis les sources Git. | Vérifier les permissions d'écriture du dossier du projet et disposer de Git pour utiliser `--prefer-source`. |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-05/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Apport de Composer à un projet PHP**

**2\. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

**3\. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

**4\. Un comportement de Flight qui a différé de votre routeur de la séance 4**

**5\. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

**6\. Une raison d'utiliser un micro-framework et une raison de s'en passer**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Résultat de l'installation de Docker (pour la séance 6\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-05/` du dépôt public  
- [ ] Captures dans `journal/seance-05/captures/`  
- [ ] Sources placées dans `seance-05/`, commits poussés  
- [ ] Tag `seance-05` créé et poussé