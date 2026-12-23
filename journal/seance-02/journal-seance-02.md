# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002552 |
| **Nom et prénom** | RAMILISON Malko Tsilavo |
| **Date** | 22/12/2026 |
| **Durée réelle** | 3 heures 15 |
| **Dépôt public** | [https\://github.com/Malko-Tsilavo/m1-pret-materiel.git](https://github.com/Malko-Tsilavo/m1-pret-materiel.git) |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | Fin de séance 2 |
| **Système et version de PHP** | Windows et PHP 8.4.29 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | X |
| Connexion et requêtes avec PDO | ☐ | X | ☐ | ☐ |
| Requêtes préparées | ☐ | X | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | X | ☐ |
| Échappement et failles XSS | ☐ | X | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 16:20 | 1 | Complétion du schéma.sql, db.php, init.php | Difficulté dans la partie db.php et init.php n’étant pas familier avec PDO | Documentation approfondie sur PDO de l’établissement de connection et de ces différentes utilisations |
| 17:10 | 2 | Complétion et Implémentation d’une liste dynamique  dans la page liste.php | Recherche des éléments à mettre devant les \$eq pour le fonctionnement.  | Recherche approfondie sur les éléments à mettre devant les \$eq et de la compréhension de la fonction e. |
| 19:30 | 3 | Création de la page `formulaire.php` avec récupération et validation des données POST, vérification du paramètre d'URL, enregistrement du prêt dans la base de données et redirection après validation. | Difficulté à comprendre le traitement des données POST, la validation des champs et la gestion des transactions PDO. | Recherche dans la documentation PHP sur `$_POST`, PDO et les transactions. Pour vérifier le paramètre d'URL, découverte de `filter_var()`, ce qui a permis de |
| 21:05 | 4 | Création de `detail.php` avec affichage des informations et de l'historique des prêts, gestion des erreurs 404 et bouton d'emprunt conditionne | Aucune grâce au bases de l’exercices précédents | Aucune |
| 21:15 | 5 | Création de `inc/header.php` et `inc/footer.php` pour factoriser les éléments HTML communs, avec gestion du titre dynamique et des liens actifs de la navigation. | Difficulté à rendre le header réutilisable sans dupliquer le code, notamment pour adapter le titre et le lien actif selon la page, ainsi qu'à connaître les bonnes pratiques de sécurité et d'accessibilité. | Utilisation de `include` avec `__DIR__`, des variables `$titrePage` et `$pageActive`, de l'opérateur ternaire pour gérer `active` et `aria-current="page"`, ainsi que de `htmlspecialchars()` pour sécuriser l'affichage du titre. |
| 23:00 | 6 | Test de fails de sécurité XMS et injection sql avec ajout de barre de recherche pour désignation équipements | Aucune difficulté | Aucune |
| 09:20 | 7 | Étendre la recherche de la liste : désignation et état, combinables, requête préparée | Comment réussir à gérer le cas ou l’une des paramètre désignation ou état n’est pas présent | Utiliser un tableau de paramètre et condition qui aidera à gérer organiser la requête |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La différence avec **`php init.php`** entre la première et  la seconde fois est que la première fois elle crée les tables mais la deuxième elle la supprime pour en créer de nouveau. **`PDO::ERRMODE_EXCEPTION`** déclenche une exception dans le cas d’une erreur durant une opération via pdo dans la base de donnée. Le fichier `.sqlite` est une base de données créée automatiquement lors de l'initialisation du projet. Il peut contenir des données propres à chaque utilisateur avec des données locales et peut être régénéré à partir du fichier `schema.sql` 

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Il n’ y a aucune différence entre **`<?= ... ?>`** et **`<?php echo ... ?>`** car il affiche tous les 2 le résultat car **`<?= ... ?>`** est un raccourci ou une version plus courte de **`<?php echo ... ?>`**. On ajoute **`(int)`** devant **`$eq['id']`** pour effectuer un cast car la valeur est récupérée en chaine de caractère et non un entier numérique  
> 

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Il nous redirige simplement vers la page de la liste des équipements, sans réenregistrer les données. Par contre, sans redirection, il est possible de répéter l'opération une seconde fois lors de l'actualisation. Mais si l'équipement est déjà prêté, la nouvelle tentative d'enregistrement échouera.  
> 

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**  
> Réponse : Il y avait 28 lignes partagé entre mes pages avant factorisation. La différence est que `include` génère un avertissement si le fichier est introuvable mais `require` provoque une erreur fatale et arrête l'exécution.  La fragilité dans le partage de variable entre fichier est le risque de variables non définies ou de conflits de noms si elles ne sont pas correctement initialisées avant l'inclusion. 

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, une requête préparée car même si elle protège des injection sql elle est inutile contre les attaques XSS. Elles ne sont pas interchangeable, la requête préparée protège les requêtes SQL, tandis que `htmlspecialchars()` sécurise l'affichage des données dans le HTML.

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | Un message d'erreur s'affiche pour les champs obligatoires. Aucun prêt n'est enregistré. | Oui |
| E-mail invalide | Un message d'erreur indique que l'adresse e-mail est invalide. Aucun prêt n'est enregistré. | Oui |
| Retour antérieur à la sortie | Un message d'erreur indique que la date de retour doit être postérieure ou égale à la date de sortie. Aucun prêt n'est enregistré. | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Le prêt est enregistré dans la base de données et l'état de l'équipement passe à « Prêté ». | Oui |
| Actualisation (F5) après enregistrement | La redirection nous renvoie vers la liste des équipements. L'actualisation ne répète pas l'enregistrement. Sans redirection, le navigateur pourrait proposer de renvoyer le formulaire. | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Même en modifiant la valeur du champ, le serveur vérifie la disponibilité de l'équipement. L'enregistrement échoue si celui-ci est déjà prêté. | Oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :  
  $sql="SELECT*FROMequipementsWHEREdesignation='$q' ORDER BY reference";

- **Recherche normale** (valeur saisie et résultat) :  
  Valeur saisie : `Caméra`. Résultat : seul l'équipement « Caméra » est affiché.   
    
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :  
  tous les équipements sont affichés, car la condition `'1'='1'` est toujours vraie et contourne le filtre sur la désignation.   
    
- **Correction appliquée** (copiez la ligne de code) :  
  \$stmt \= \$pdo-\>prepare('SELECT \* FROM equipements WHERE designation LIKE ? ORDER BY reference')  
    
- **Résultat après correction** :  
  La recherche normale fonctionne toujours. La saisie `' OR '1'='1` est traitée comme une simple valeur de recherche et ne permet plus d'afficher tous les équipements. 

### Expérience B : faille XS

- **Ligne de code sans échappement** :  
  \<?= \$pret\['emprunteur'\] ?\>

- **Valeur enregistrée** :  
  \<script\>alert('XSS')\</script\>  
-   
- **Comportement observé dans la page** :  
  Une fenêtre JavaScript affichant « XSS » apparaît lors de l'ouverture de la page de détail de l'équipement.   
    
- **Explication** :  
  Le navigateur interprète la valeur enregistrée comme du code JavaScript, car elle est affichée directement sans échappement HTML. 

- **Correction appliquée et résultat** :  
  \<?= e(\$pret\['emprunteur'\]) ?\>  
  La fonction `e()` utilise `htmlspecialchars()`. Le script est désormais affiché comme du texte et n'est plus exécuté. 

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 3, niveau 2  
- **Essai seul avant le prompt** (durée, résultat) : 10 minutes, recherche non concluante sur le navigateur malgré le temps passé.  
- **Prompt envoyé** : Comment récupérer la valeur d’un paramètre d'URL avec PHP ?  
- **Réponse retenue** (résumé) : Utiliser `filter_input(INPUT_GET, 'equipement', FILTER_VALIDATE_INT)` pour récupérer et valider un paramètre entier transmis dans l'URL. Prévoir une valeur par défaut si le paramètre est absent ou invalide.  
- **Réponse rejetée ou modifiée**, avec la raison : Aucune réponse rejetée ou modifiée.  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Relecture du code PHP et vérification de l'utilisation de `filter_input()`, ainsi que du paramètre `equipement` dans l'URL, par exemple `formulaire.php?equipement=3`.  
- **Apprentissage** (une phrase, avec vos mots) : J'ai appris à récupérer un paramètre d'URL en PHP avec `filter_input()`, et à vérifier sa valeur avant de l'utiliser dans mon application.


### Échange n° 2

- **Partie / niveau** : 3, niveau 2  
- **Essai seul avant le prompt** (durée, résultat) : 10 minutes, recherche non concluante sur le navigateur malgré le temps passé.  
- **Prompt envoyé** : Comment effectuer le traitement d'un POST dans la même page que le formulaire ?  
- **Réponse retenue** (résumé) : Vérifier la méthode de la requête avec `$_SERVER['REQUEST_METHOD'] === 'POST'` pour distinguer l'affichage du formulaire et le traitement de son envoi dans le même fichier PHP.  
- **Réponse rejetée ou modifiée**, avec la raison : Aucune réponse rejetée ou modifiée.  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Relecture du code PHP et vérification de la condition `$_SERVER['REQUEST_METHOD']` lors de l'envoi du formulaire.  
- **Apprentissage** (une phrase, avec vos mots) : J'ai appris à utiliser la méthode HTTP de la requête pour traiter les données du formulaire dans le même fichier PHP.


### Échange n° 3

- **Partie / niveau** : 3, niveau 2  
- **Essai seul avant le prompt** (durée, résultat) : 10 minutes, recherche non concluante sur le navigateur malgré le temps passé.  
- **Prompt envoyé** : Comment récupérer les valeurs des champs d'un formulaire en PHP ?  
- **Réponse retenue** (résumé) : Utiliser `$_POST` pour récupérer les valeurs envoyées par un formulaire avec `method="post"`. L'opérateur `??` permet de prévoir une valeur par défaut lorsque le champ n'existe pas.  
- **Réponse rejetée ou modifiée**, avec la raison : Aucune réponse rejetée ou modifiée.  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Relecture du code PHP et vérification de la récupération des champs `emprunteur`, `email`, `equipement`, `date_sortie` et `date_retour` avec `$_POST`.  
- **Apprentissage** (une phrase, avec vos mots) : J'ai appris à récupérer les données envoyées par un formulaire avec `$_POST` et à utiliser `??` pour éviter les erreurs lorsque certaines valeurs sont absentes.

### Échange n° 4

- **Partie / niveau** : 4, niveau 2  
- **Essai seul avant le prompt** (durée, résultat) : 10 minutes, tentative de déplacer le code HTML commun dans `header.php` et `footer.php`. Le code a été déplacé, mais je ne savais pas encore comment rendre le titre et la navigation dynamiques.  
- **Prompt envoyé** : Comment séparer les éléments communs de mes pages PHP dans `header.php` et `footer.php` ? Quelles sont les bonnes pratiques pour les réutiliser avec `include` ou `require` ?  
- **Réponse retenue** (résumé) : Utiliser `include` ou `require` pour intégrer les fichiers communs dans chaque page. Définir les variables nécessaires avant l'inclusion de `header.php` pour personnaliser son contenu.  
- **Réponse rejetée ou modifiée**, avec la raison : Aucune réponse rejetée ou modifiée.  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Vérification de l'inclusion des deux fichiers dans plusieurs pages et de l'affichage des éléments communs.  
- **Apprentissage** (une phrase, avec vos mots) : J'ai appris à centraliser les parties communes de mes pages PHP pour éviter de répéter le même code.  
  


### Échange n° 5

- **Partie / niveau** : 4, niveau 2  
- **Essai seul avant le prompt** (durée, résultat) : 10 minutes, tentative de rendre le titre et le lien actif de la navbar différents selon la page, sans dupliquer le header.  
- **Prompt envoyé** : Comment rendre dynamiques le titre d'une page et les liens actifs d'une navbar Bootstrap partagée entre plusieurs pages PHP ?  
- **Réponse retenue** (résumé) : Définir `$titrePage` et `$pageActive` dans chaque page avant l'inclusion du header. Utiliser l'opérateur ternaire pour ajouter conditionnellement la classe `active` et l'attribut `aria-current="page"` au lien correspondant.  
- **Réponse rejetée ou modifiée**, avec la raison : Aucune réponse rejetée ou modifiée.  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Navigation entre les différentes pages et vérification du titre, de la classe `active` et de l'attribut `aria-current="page"`.  
- **Apprentissage** (une phrase, avec vos mots) : J'ai appris à utiliser des variables PHP et l'opérateur ternaire pour adapter automatiquement le titre et la navigation à la page consultée.

### Échange n° 6

- **Partie / niveau** : 4, niveau 2  
- **Essai seul avant le prompt** (durée, résultat) : 10 minutes, recherche sur les bonnes pratiques pour afficher des variables PHP dans le HTML et gérer les éléments dynamiques du header.  
- **Prompt envoyé** : Quelles sont les bonnes pratiques de sécurité et d'accessibilité à respecter lorsqu'on affiche des variables PHP dans un header partagé, notamment avec `htmlspecialchars()` et `aria-current="page"` ?  
- **Réponse retenue** (résumé) : Utiliser `htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8')` pour sécuriser l'affichage du titre dynamique. Utiliser `aria-current="page"` uniquement sur le lien correspondant à la page actuelle afin d'améliorer l'accessibilité.  
- **Réponse rejetée ou modifiée**, avec la raison : Aucune réponse rejetée ou modifiée.  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Consultation de la documentation PHP et vérification du code HTML généré pour le titre et les liens de navigation.  
- **Apprentissage** (une phrase, avec vos mots) : J'ai appris à sécuriser l'affichage des données dynamiques avec `htmlspecialchars()` et à améliorer l'accessibilité de la navigation avec `aria-current`.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C  
- **Démarche suivie** : Ajout des listes d’état, mises en places d’un tableau de paramètre et de condition pour organiser la requête selon les paramètres utilisés.  
- **Résultat** (captures dans `journal/seance-02/captures/`) :  
- **Limites constatées** :

| La recherche par désignation ne prend pas en compte la référence de l'équipement. |
| :---- |
| Le filtre a besoin de choisir obligatoirement un état sur la liste seul via l'URL qu’elle n’est pas prise en compte. |

- 

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**  
**GET** est surtout destiné à la redirection ou à la récupération d’informations dans la base de données alors que **POST** est surtout utilisé pour le traitement et envoie de données.

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**  
Une requête préparée permet de prévenir contre les risques d’attaque d’injection SQL.

**3\. Rôle de `htmlspecialchars`, et faille évitée**  
il permet de convertir les caractères spéciaux en html permet de prévenir les failles XSS

**4\. Pourquoi rediriger après un POST réussi ?**  
Il faut rediriger après un POST réussi pour pouvoir observer les résultats de l’opération effectué.

**5\. Différence entre `include` et `require`**  
**`include`** ne donne que des avertissement mais continue l’opération alors que **`require`** stop directement en cas d’erreur.

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**  
Rends plus difficile à maintenir   
Risque de répétition du même code dans d’autre fichier

---

## 9\. Bilan

- **Une notion maintenant claire** : Construction dynamique de requête avec pdo avec filtres de recherche  
- **Une notion encore floue** : Encore des difficultés dans la gestion d’erreur en cas d’échec de requête  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 40  
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. 2\. 3\.  
- Ouverture d'une connexion à la base de données pour chaque page.  
- Répétition des requêtes SQL de récupération des équipements dans plusieurs pages.  
- Répétition des conditions de validation des paramètres `id` récupérés depuis l'URL dans les pages concernées.  
    
    
    
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | X |
| Connexion et requêtes avec PDO | ☐ | ☐ | X | ☐ |
| Requêtes préparées | ☐ | ☐ | X | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | X | ☐ |
| Échappement et failles XSS | ☐ | X | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/captures/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [x] Tag `seance-02` créé et poussé