# Journal de la séance 4 : MVC fait maison

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002552 |
| **Nom et prénom** | RAMILISON Malko Tsilavo |
| **Date** | 28/12/2026 |
| **Durée réelle** | 02:50 |
| **Dépôt public** | [https\://github.com/Malko-Tsilavo/m1-pret-materiel.git](https://github.com/Malko-Tsilavo/m1-pret-materiel.git) |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | Séance 4 livré avec Partie 4 à 6 effectué |
| **Système et version de PHP** | Windows et PHP 8.4.29 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | X | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | X | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | X | ☐ |
| Écrire un test automatisé simple | ☐ | X | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | X | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

1\. Les traitements, les requêtes SQL et la validation sont trop liés dans les actions ; la séance 4 les séparera entre modèles, vues et contrôleurs.  
 2\. L’application repose sur des fonctions globales et ne dispose pas de classes organisées en espaces de noms ni de chargement automatique ; la séance 4 introduira ces éléments.  
 3\. Les modèles sont difficiles à vérifier sans passer par le navigateur ; la séance 4 ajoutera des tests automatisés exécutés séparément.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 09:50 | 1 | Etablissement des modèles | Aucune | Aucune |
| 10:20 | 2 | Complétion du chargeur automatique et point d'entrée avec les test du script dans essai.php  | Aucune | Aucune |
| 10:40 | 3 | Complétion du cahier de charge et établissement de l’architecture Modèles, vue et controller | Aucune | Aucune |
| 14:00 | 4 | test des modèles sans navigateur via script | Aucune | Aucune |
| 14:20 | 5 | Comparaison avec de séances 2 et 3 avec ajout de nouvelle règles Et verification de l’ audit des dépendances | Pas de grep \-rnE sur windows | Utilisation de Get-ChildItem |
| 14:40 | 6 | Mises en places d’une page pour les emprunts en retards | Aucune | Aucune |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static devant une méthode signifie la mise en place ou l’instanciation d’une fonction ou variable qui conservera une valeur une fois défini. La connexion est conservée dans une propriété statique car à chaque qu’une nouvelle connexion est établie, elle sera stockée dans la fonction grâce à la propriété de static dit précédemment.  self:: fait référence à une valeur statique ou constante d'une classe partagée par tous, alors que \$this-\> fait référence aux données d’un objet précis. 

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : Il appelle la fonction du chargeur s' il rencontre une fonction non encore chargée tel que si le nom du fichier ne correspond pas au nom de la classe il mettra le chemin du fichier avec un not found.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : erreur() n’est pas publique mais est même protégé afin que seul les classes héritant de Controller puisse l’utiliser. On gagne une facilité de maintenance et une réutilisation de code en copiant et modifiant pour l’adapter au besoin des autres classes. 

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse :  
> **Les vues** : on ne vérifie pas que les pages HTML s'affichent correctement, que les données sont bien présentées ou que les formulaires fonctionnent  
> **Les contrôleurs** : on ne vérifie pas si ils reçoivent correctement les requêtes, appellent les bons modèles et transmettent les bonnes données aux vues.  
>   
> 

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse :

---

## 3\. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| Nombre de vérifications écrites et nombre réussies | 10 test | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune réponse car la base ne doit être acceder que via les controller | Oui |
| \`grep \-rnE "echo | \<html | \<div" app/Models\` |
| \`grep \-rnE "\$\_GET | \$\_POST" app/Models app/Views\` |  |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302\) | Tout les codes sont conservé | Oui |

---

## 4\. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : seul le ficher Pret avec   
  \$dureeEnJours \= $dateSortie->diff($dateRetour)-\>days;  
  elseif (\$dateSortie && \$dureeEnJours \> 14\) { \$erreurs\['date\_retour\_prevue'\] \= 'La durée d’un prêt ne peut pas dépasser 14 jours.'; }   
- **Même modification dans la séance 2 : fichiers concernés** :  
  La même modification aurait pris sur formulaire.php avec l’ajout de la même que fichier Pret.  
- **Conclusion sur la séparation des responsabilités** :  
  Bien que les changement auront été les mêmes grâce à la séparations, il est beaucoup plus faciles de se concentrer sur uniquement la validation dans la classe que de toucher au formulaire directement

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

- aucun usage

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B  
- **Démarche suivie** Création de la fonction de récuperation des prêt en retard par rapport au 14 jours dans la classe Pret, mises en place de la page,  inclusion de la routes et mises en place de la fonction retards dans PretController  
- **Résultat** (captures dans `journal/seance-04/captures/`) :  
- **Limites constatées** : Règle de retard pour l’instant défini en dure mais pas encore configurable

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

* Modèle : s’occupe du traitement des données.  
* Vue : affiche les données dans une page.  
* Contrôleur : reçoit les requêtes appel le bon traitement de donnée et transmet dans une vue.

**2\. Deux règles de dépendance entre modèle, vue et contrôleur**

* Le modèle ne doit pas dépendre des vues ni des contrôleurs.  
* La vue ne doit pas accéder directement à la base de données ni contenir de logique métier.

**3\. Rôle du chargeur automatique et association d'une classe à un fichier**  
Le chargeur automatique permet de charger les classes lorsqu'elles sont utilisées. 

**4\. Pourquoi tester un modèle sans passer par le navigateur ?**  
Pour vérifier la sécurité, la restriction d’accès et le traitement des données sans interface.

**5\. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**  
Une méthode `static` appartient à la classe et peut être appelée sans créer d'objet. Exemple : `Equipement::tous()`.  
Une méthode d'instance appartient à un objet et nécessite de créer une instance pour être appelée. Exemple : `$requete->chemin()`.

**6\. Deux limites de ce MVC fait maison**

* Restriction sur l’accès des routes  
* Sécurité des API encore limitée 

---

## 9\. Bilan

- **Une notion maintenant claire** : Le fonctionnement en profondeur d’un framework MVC avec la methode de créer un script de test  
- **Une notion encore floue** :   
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 0  
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5\)** :   
- 1\. La gestion des routes  
- 2\. L'inspection et le nettoyage des urls  
- 3\. L'extraction et affichage des données dans les vus   
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | X |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | X | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | X | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | X | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | X | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-04/` du dépôt public  
- [x] Captures dans `journal/seance-04/captures/`  
- [x] Sources placées dans `seance-04/`, commits poussés  
- [x] Tag `seance-04` créé et poussé