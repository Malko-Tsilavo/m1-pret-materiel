# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002552 |
| **Nom et prénom** | RAMILISON Malko Tsilavo |
| **Date** | 21/12/2026 |
| **Durée réelle** | 2 heures 20 minutes |
| **Dépôt public** | [https\://github.com/Malko-Tsilavo/m1-pret-materiel.git](https://github.com/Malko-Tsilavo/m1-pret-materiel.git) |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | Fin de séances 1 à 12:26 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | X | ☐ |
| Formulaire HTML | ☐ | ☐ | X | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | X | ☐ | ☐ |
| Grille Bootstrap | ☐ | X | ☐ | ☐ |
| Tests responsive | ☐ | X | ☐ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 09:00 | 1 | Squelette `liste.html` complété (8 trous), 4 équipements saisis, validateur W3C passé | Incertitude sur la valeur à mettre dans `<meta charset="">` | Recherche rapide sur internet pour comprendre le rôle de charset, avec ajout `utf-8` après 5 minutes |
| 09:15 | 2 | Squelette `formulaire.html` complété, attributs ajoutés et validation native testée | Aucune difficulté majeure, les concepts étaient clairs | Complétion direct du formulaire avec les tests demandés |
| 09:30 | 3 | Habillage bootstrap de `liste.html` complété selon les consignes donné | Difficulté dans la partie responsive du navbar et de la mises en place du toggle permettant d’ouvrir et fermer | En ajoutant lg au navbar-expand elle a permis l'adaptation au responsive sur mobile et des recherches plus poussé via l’ia sur la façon d’utiliser le toggle  |
| 10:00 | 3 | Habillage bootstrap de `formulaire.html` complété selon les consignes donné | Difficulté dans l’alignement des dates sur une même ligne malgré l’utilisation de col-6 | Après lecture et test insisté découverte de l’oublie de row dans un col |
| 10:54 | 4 | Test du responsive des pages `formulaire.html et liste.html` | Aucune difficulté majeure grâce au temps passé sur l’exercice 3 | Les pages sont bien responsive  |
| 11:11 | 5 | Construction de la page `detail.html` | La difficulté était dans la mise en place des cards et des éléments à l'intérieurs | Insistance avec lecture de la documentation et des test avec l’utilisation de gap et de justify-content-between |
| 11:36 | 6 | Changement du style | Nécessitant plus d’information sur la propriété`data-bs-theme` | Recherche sur la propriété `data-bs-theme` |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. `thead` et `tbody` sont séparés pour une meilleure structuration sachant que tbody peut être dynamique et donc sans cesse recharger alors que thead est souvent statique de ce fait, il est préférable de les isoler pour un gain de temps et de performance.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : La différence entre  **`id`** et **`name`**, est le fait que id est l’identifiant unique enregistré dans la base de donnée tandis que name est le nom de chaque article pouvant être commun pour plusieurs d’entre eux. Ainsi, PHP se servira de id car contrairement à name, il est unique donc facilement identifiable.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Elle se replie à la largeur 992 et c’est la classe **`navbar-expand-lg`**  
> qui commande cette partie particulièrement grâce à la propriété lg permettant d’étirer jusqu’au breakpoint.

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

- **Partie / niveau** : 3 – Navbar responsive et toggle Bootstrap.  
- **Essai seul avant le prompt** (durée, résultat) : 15 minutes, difficulté à rendre la navbar responsive et à faire fonctionner correctement le bouton toggle.  
- **Prompt envoyé** : Comment rendre une navbar Bootstrap responsive et mettre en place un toggle permettant d'ouvrir et de fermer le menu sur mobile ?  
- **Réponse retenue** (résumé) : Utilisation de `navbar-expand-lg` pour définir le seuil de déploiement de la navigation et de `navbar-toggler` avec `collapse navbar-collapse` pour gérer l'ouverture et la fermeture du menu.  
- **Réponse rejetée ou modifiée**, avec la raison : Aucune réponse rejetée. Utilisation de `navbar-expand-lg` à la place de `navbar-expand` pour le problème expansive et explication beaucoup plus détaillé sur `navbar-toggler` avec `collapse` et comment lié les liens de la navbar avec un exemple pour illustrer son utilisation   
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : Test de la navbar dans le navigateur en réduisant la largeur de l'écran pour vérifier le fonctionnement du menu toggle.  
- **Apprentissage** (une phrase, avec vos mots) : J'ai appris que `navbar-expand-lg` était beaucoup plus approprié pour une meilleur expansive d’une navbar et que `data-bs-toggle="collapse"` et `data-bs-target="#navbarMenu"`, permettent d’ouvrir et de refermer les différents liens en ciblant avec  l'`id="navbarMenu"`. 

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Ignorance sur la valeur de `meta charset` | Méconnaissance des encodages de caractères | Recherche rapide et ajout de `utf-8` | Retenir que `utf-8` est le standard pour l’encodage du web |
| Balise invalides | Absence d’attributs sur certains balises | Completions des attributs | Toujours compléter dans la balise les bons attributs |
| Difficulté à rendre la navbar responsive et à mettre en place le toggle d'ouverture et de fermeture | Mauvaise compréhension de `navbar-expand` et du fonctionnement du toggle Bootstrap | Ajout de `navbar-expand-lg` et recherches approfondies sur l'utilisation du toggle | Bien comprendre les classes responsives de Bootstrap et le fonctionnement de `navbar-toggler` avec `collapse` |
| Difficulté à aligner les deux champs de date sur une même ligne malgré l'utilisation de `col-6` | Oubli de la classe `row` pour organiser correctement les colonnes | Ajout de `row` autour des deux colonnes contenant les champs de date | Toujours placer les colonnes Bootstrap (`col-*`) dans une ligne (`row`) pour respecter le système de grille |
| Difficulté à organiser les cards et à aligner correctement les éléments qu'elles contiennent dans `detail.html` | Méconnaissance de certaines classes Bootstrap de mise en page, notamment `gap` et `justify-content-between` | Lecture de la documentation et réalisation de plusieurs tests avec `gap` et `justify-content-between` pour améliorer l'espacement et l'alignement des éléments | Approfondir la compréhension des classes Flexbox de Bootstrap, notamment `d-flex`, `gap` et `justify-content-between`, afin de mieux organiser les éléments dans les cards |
| Difficulté à modifier l'apparence générale du thème Bootstrap | Manque de connaissances sur le fonctionnement de l'attribut `data-bs-theme` et son utilisation pour gérer les thèmes clair et sombre | Recherche dans la documentation Bootstrap afin de comprendre son fonctionnement et son application sur les éléments HTML | Approfondir la connaissance des attributs de personnalisation Bootstrap, notamment `data-bs-theme`, pour mieux gérer les thèmes clair et sombre |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C  
- **Démarche suivie** : Ajout d’un bouton de mode puis créer un addEventListener click tel qu’on récuperera avec getAttribute dans le body, la valeur de data-bs-theme et modifier en light ou dark selon sa valeur.  
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** : Le thème choisi n'est pas conservé après le rechargement et ne modifie que la couleur du fonds et non le reste des éléments html.

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**  
`header` : représente l'en-tête d'une page ou d'une section.  
`nav` : contient les liens de navigation.  
`main` : contient le contenu principal de la page.  
`footer` : représente le pied de page avec les informations complémentaires.

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**  
Cela permet de lier le libellé au champ correspondant afin d'indiquer précisément l'information attendue, tout en conservant ce lien quelle que soit la mise en page.

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**  
**500px :** le champ occupe toute la largeur disponible  
**900px :** le champ occupe la moitié de la largeur

**4\. Différence entre `container` et `container-fluid`**  
`container` : possède une largeur maximale qui varie selon la taille de l'écran et centre le contenu.  
`container-fluid` : occupe toujours 100 % de la largeur disponible.

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**  
En général, ce sera la dernière à avoir été déclaré qui l’emporte sauf si on utilise certaines propriétés comme important dans css qui prime sur bootstrap.

**6\. Intérêt et coût d'un framework CSS**  
**Intérêts :**

* Accélère le développement.  
* Fournit des composants et des classes CSS déjà prêts.  
* Facilite la création de pages responsives.

**Coûts :**

* Augmente le poids des fichiers chargés.  
* Nécessite d'apprendre ses conventions et classes.

---

## 7\. Bilan

- **Une notion maintenant claire** : 


  J'ai étudié les bases de **Bootstrap 5.3**, notamment le système de grille (`container`, `row`, `col`), les breakpoints et les espacements (`margin`, `padding`, `gap`). J'ai également découvert les Navbar responsives, y compris les menus déroulants et le menu hamburger.

    
- **Une notion encore floue** :  
  	Encore du travail malgré tout sur le responsive d’un site  
  	  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
  Aucun  
    
- **Part du travail assistée par l'IA** (estimation en %) : 30%  
    
- **Question à poser en début de séance 2** :  
  Aucun

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | X |
| Formulaire HTML | ☐ | ☐ | ☐ | X |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | X | ☐ |
| Grille Bootstrap | ☐ | ☐ | X | ☐ |
| Tests responsive | ☐ | ☐ | X | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé