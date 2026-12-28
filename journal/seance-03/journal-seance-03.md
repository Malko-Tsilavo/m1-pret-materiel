# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002552 |
| **Nom et prénom** | RAMILISON Malko Tsilavo |
| **Date** | 23/12/2026 |
| **Durée réelle** | 03:45 |
| **Dépôt public** | [https\://github.com/Malko-Tsilavo/m1-pret-materiel.git](https://github.com/Malko-Tsilavo/m1-pret-materiel.git) |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | Partie 7: accomplie avec le reste |
| **Système et version de PHP** | Windows et PHP 8.4.29 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | X | ☐ |
| Écrire une expression régulière simple | ☐ | X | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | X | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | X | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | X | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
- 1. Rends plus difficile à maintenir   
- 2. Risque de répétition du même code dans d’autre fichier
- 3. 
---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 14:20 | 1 | Observation des requêtes et complément de fonction de normalisation d’url et restructuration de variable et ajustement d’ouverture de fonction | Lors des test de la fonction de normalisation les urls equipement et equipement/ n’ont pas donnée la réponse exigée  | Remplacer  parse\_url par la fonction de normalisation chemin\_courant |
| 14:52 | 2 | Mises en place d’un routeur avec complétion de routes, de fonction dans router et de l’index | La complétion des fonction dans routes et de router avec la tâche demandé pour l’index | Des recherches sur le net pour la fonction spécifique effectuant la tâche décrit et relecture multiple pour compréhension dans index |
| 16:00 | 3 | Mise en place de la nouvelle architecture avec `helpers.php`, `actions.php`, `router.php`, `routes.php` et les templates. Création des fonctions communes (`e()`, `url()`, `vue()`, `rediriger()`, `erreur()` et `chemin_courant()`). Préparation des actions pour l'accueil, la liste, le détail et le formulaire. Adaptation de la navigation pour identifier la page active à partir de l'URL. Mise à jour de `init.php` pour utiliser `src/db.php`. | Compréhension du fonctionnement du routeur et des expressions régulières pour reconnaître les URL dynamiques, notamment `/equipements/{id}`. Difficulté à comprendre le rôle des parenthèses dans `(\d+)` et pourquoi utiliser `preg_match()`. Adaptation des anciennes pages à la séparation entre traitements et affichage. | Utilisation de `preg_match('#^/equipements/(\d+)$#', $chemin)` pour reconnaître une fiche d'équipement et capturer son identifiant. Centralisation des traitements dans `actions.php`, des affichages dans les templates et des éléments communs dans `layout.php`. Utilisation de `vue()` pour intégrer chaque gabarit dans la mise en page commune. |
| 17:32 | 4 | Test des routers | Aucun problème | Aucun |
| 17:55 | 5 | Exposition de la base | Aucun problème  | Aucun |
| 20:10 | 6 | Redefinition des routes sous la forme `/equipements/{id}` et construire le motif régulier automatiquement dans le routeur | La façon de récuperer chaque élements caractère ou élements spécial de l’url comme avec ‘\_’ ou ‘{}’ et le reste  | Utiliser /\\{(\[a-zA-Z\_\]\[a-zA-Z0-9\_\]\*)\\}/ avec preg\_match\_all pour l’isolation  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : La différence entre  **`/equipements`** et **`/equipements/`** est qu’ après **rtrim**, les url sont normalisées en supprimant la partie ‘/’ pour le chemin.   
> **`public/`** est passé en racine du serveur afin de protéger et de restreindre au utilisateur non autorisé l’accès au code de connection et au traitement de donnée  
**Remarque pendant les test avant rtrim**  
**La Methode :** ne change pas reste toujours GET   
**L'URI** : contient tout l’url tapé sans oublie  
**Le Chemin** : Il ne contient que la route sans les extra caractère comme ‘?’  
**La Requête** :Elle retient les paramètre envoyé via ‘?’ .

> 

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : **`...`** dans **`$action(...)`**  s’occupe de la séparation et du traitement individuel dans la liste. Distinguer **404** et **405** pour prévenir avec 404 que la méthode est inexistante et 405 que la méthode existe mais la méthode n’est pas autorisée. Convertir les paramètres en entier  permet de garantir que les identifiants numériques sont bien entiers avant de les transmettre aux actions.   
> 

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Seul 1 seul fichier est disponible depuis le navigateur qui est le index.php seul page disponible dans le public et les ancienne page contenait  
>   
> 	**Accueil** : le résumé des équipements et les boutons de navigation.   
**Liste** : le formulaire de recherche et le tableau des équipements.   
**Formulaire** : les champs du prêt et l’affichage des erreurs.

> 

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200 | 200 |
| `GET /equipements/` | 200 | 200 |
| `GET /equipements/3?q=x` | 200 | 200 |
| `GET /equipements/999` | 404 | 404 |
| `GET /equipements/abc` | 404 | 404 |
| `POST /equipements` | 405 | 405 |
| `GET /prets/3/retour` |  |  |
| `POST /prets/3/retour` (prêt déjà rendu) |  |  |
| `GET /index.php` | 404 | 404 |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour** `/pret.sqlite` **avec la base dans** `public/` :. La base SQLite est accessible directement et est téléchargée automatiquement.  
- **Codes obtenus pour** `/src/db.php`**,** `/templates/layout.php`**,** `/data/pret.sqlite` **avec la base remise dans** `data/` : 404 Not Found pour les trois adresses.  
- **Explication du risque** : si la base de données est placée dans le dossier public, un utilisateur peut la télécharger et accéder aux informations qu'elle contient. Cela peut exposer les données de l'application.  
- **Règle d'architecture retenue** : les fichiers de configuration, de gestion de connexion, les mots de passe et les bases de données doivent être conservés en dehors du dossier public seuls les fichiers nécessaires web doivent être placés dans `public/`.


---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 2, niveau 2  
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes un échec pour la recherche aucun qui ne réponds vraiment à la question  
- **Prompt envoyé** : Pour un url de ce style '\#^/\$\#', comment faire si je veux ajouter un décimal?   
- **Réponse retenue (résumé)** : Si on veut veut injecter un décimal dans ce style d’url il faut utiliser (d) et (d+) dans le cas ou il est plus grands  
- **Réponse rejetée ou modifiée, avec la raison** : Accepté  
- **Vérification effectuée (documentation, test, relecture du code)** : Après un test, la réponse fut concluante  
- **Apprentissage (une phrase, avec vos mots)** : Utilisation de (d) pour ce cas de caractère

### Échange n° 2

- **Partie / niveau** : 3, niveau 2  
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes, tentative de compréhension de vue et si il peut avoir une utilisation avec `ob_start` et `ob_get_clean`   
- **Prompt envoyé** : Comment fonctionne `ob_start()` et `ob_get_clean()` en PHP, et comment ces fonctions permettent-elles de créer une fonction `vue()` qui récupère le contenu d'un template avant de l'intégrer dans un layout ?  
- **Réponse retenue (résumé)** : `ob_start()` démarre la mise en tampon de sortie et capture le HTML généré par le template. `ob_get_clean()` récupère ce contenu sous forme de chaîne de caractères puis arrête le tampon. Cette chaîne est ensuite transmise au layout pour afficher la page complète.  
- **Réponse rejetée ou modifiée, avec la raison** : Aucune modification majeure. La fonction `vue()` a été adaptée pour utiliser `$contenu` et `$titre` afin de respecter les variables attendues par `layout.php`.  
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture de la fonction `vue()` et vérification de la correspondance entre les variables `$contenu` et `$titre` dans `layout.php`.  
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris comment récupérer le contenu HTML d'un template en mémoire avec `ob_start()` et `ob_get_clean()` pour l'intégrer ensuite dans un layout commun.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-03/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**  
Le point d'entrée unique est le fichier `public/index.php` qui permet de protéger l’accès au page.php permettant évitant l’exposition de donnée. 

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**  
 `public/` est le dossier exposé car il est dans le répertoire racine. 

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**  
`$_SERVER['REQUEST_URI']` contient l'URI demandée par le navigateur et on l’isole avec    
isoler avec parse\_url

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**  
**404:** la route demandée n'existe pas.  
**405:** la route existe, mais la méthode HTTP utilisée n'est pas autorisée pour cette route.

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**  
`ob_start()` démarre la mise en tampon de sortie afin de capturer le HTML généré par le template.  
`ob_get_clean()` récupère ce HTML sous forme de chaîne de caractères et arrête le tampon.  
Le contenu récupéré est ensuite transmis au layout via `$contenu`

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**  
Certaines parties du code sont répétées dans plusieurs fonctions.  
Ajouter une nouvelle page peut demander de modifier plusieurs fichiers.

---

## 9\. Bilan

- **Une notion maintenant claire** : Comment organiser et séparer chaque pages pour une meilleur  architecture et diminution de répétition  
- **Une notion encore floue** : Encore du mal dans la manipulation des urls  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 35%  
- **Trois limites de mon code actuel (pour la séance 4\)** :
- 1. Les traitements, les requêtes SQL et la validation sont trop liés dans les actions ; la séance 4 les séparera entre modèles, vues et contrôleurs.
- 2. L’application repose sur des fonctions globales et ne dispose pas de classes organisées en espaces de noms ni de chargement automatique ; la séance 4 introduira ces éléments.
- 3. Les modèles sont difficiles à vérifier sans passer par le navigateur ; la séance 4 ajoutera des tests automatisés exécutés séparément.
    
- **Question à poser en début de séance 4** :  
  Est ce qu’il est possible que nous allons parler d’exportation?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | X | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | X | ☐ |
| Organiser du code en plusieurs fic