# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002552 |
| **Nom et prénom** | RAMILISON Malko Tsilavo |
| **Date** | 23/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | [https\://github.com/Malko-Tsilavo/m1-pret-materiel.git](https://github.com/Malko-Tsilavo/m1-pret-materiel.git) |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** |  |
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

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 14:20 | 1 | Observation des requêtes et complément de fonction de normalisation d’url et restructuration de variable et ajustement d’ouverture de fonction | Lors des test de la fonction de normalisation les urls equipement et equipement/ n’ont pas donnée la réponse exigée  | Remplacer  parse\_url par la fonction de normalisation chemin\_courant |
| 14:52 | 2 | Mises en place d’un routeur avec complétion de routes, de fonction dans router et de l’index | La complétion des fonction dans routes et de router avec la tâche demandé pour l’index | Des recherches sur le net pour la fonction spécifique effectuant la tâche décrit et relecture multiple pour compréhension dans index |
|  | 3 |  |  |  |
|  | 4 |  |  |  |
|  | 5 |  |  |  |
|  | 6 |  |  |  |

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

> Réponse :

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` |  |  |
| `GET /equipements/` |  |  |
| `GET /equipements/3?q=x` |  |  |
| `GET /equipements/999` |  |  |
| `GET /equipements/abc` |  |  |
| `POST /equipements` |  |  |
| `GET /prets/3/retour` |  |  |
| `POST /prets/3/retour` (prêt déjà rendu) |  |  |
| `GET /index.php` |  |  |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :  
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :  
- **Explication du risque** :  
- **Règle d'architecture retenue** :

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 2,, niveau 2  
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes un échec pour la recherche aucun qui ne réponds vraiment à la question  
- **Prompt envoyé** : Pour un url de ce style '\#^/\$\#', comment faire si je veux ajouter un décimal?   
- **Réponse retenue (résumé)** : Si on veut veut injecter un décimal dans ce style d’url il faut utiliser (d) et (d+) dans le cas ou il est plus grands  
- **Réponse rejetée ou modifiée, avec la raison** : Accepté  
- **Vérification effectuée (documentation, test, relecture du code)** : Après un test, la réponse fut concluante  
- **Apprentissage (une phrase, avec vos mots)** : Utilisation de (d) pour ce cas de caractère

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

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-03/` du dépôt public  
- [ ] Captures dans `journal/seance-03/captures/`  
- [ ] Sources placées dans `seance-03/`, commits poussés  
- [ ] Tag `seance-03` créé et poussé