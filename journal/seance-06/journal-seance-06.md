# Journal de la séance 6 : Docker

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002552 |
| **Nom et prénom** | RAMILISON Malko Tsilavo |
| **Date** | 30/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | [https\://github.com/Malko-Tsilavo/m1-pret-materiel.git](https://github.com/Malko-Tsilavo/m1-pret-materiel.git) |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** |  |
| **Système et version de Docker** | Windows et docker 29.6.2 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lancer et arrêter un conteneur | ☐ | ☐ | X | ☐ |
| Lire un `Dockerfile` | ☐ | X | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | X | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | X | ☐ |
| Configurer une application par variables d'environnement | ☐ | X | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

- 1\. Docker version 29.6.2, build dfc4efb  
- 2\. Hello from Docker\! This message shows that your installation appears to be working correctly.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 09:00 | 1 | Test du premier conteneur | Aucune | Aucune |
| 09:20 | 2 | Mise en place de Dockerfile et de son environnement | Aucune | Aucune |
| 09:50 | 3 | Mise en place de docker Compose et de sa configuration | Aucune | Aucune |
|  | 4 |  |  |  |
|  | 5 |  |  |  |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

Réponse :   
docker run \--rm hello-world : Docker a correctement communiqué avec le moteur Docker.  
docker run \--rm php:8.3-cli php \-v : l’image PHP 8.3 CLI a été téléchargée et PHP 8.3.38 s’est exécutée correctement dans un conteneur.

docker run \--rm php:8.3-cli php \-m : affiche les extensions PHP disponibles dans l’image.

docker images : affiche les images Docker présentes localement.

docker ps \-a : affiche tous les conteneurs existants, actifs ou arrêtés.

> L’option \- \-rm signifie supprimer ou temporaire après l’installation suppression automatique, l’option \-v créer le volume. La version de PHP du conteneur peut différer de celle de la machine sans poser problème car nous configurons que la version php utilisé pour l’application sera automatiquement celle du conteneur.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse :  
> **docker/apache.conf**

* \<Directory /var/www/html/public\> : applique les règles de configuration au répertoire public de l'application.  
* AllowOverride None : interdit la surcharge des règles Apache à l'aide d'un fichier .htaccess.  
* Require all granted : autorise l'accès aux ressources de ce répertoire.  
* FallbackResource /index.php : redirige les requêtes vers index.php lorsqu'aucun fichier ou répertoire correspondant n'est trouvé. Cela permet au routeur PHP de traiter les URL.  
* \</Directory\> : termine le bloc de configuration du répertoire.

> ### **docker/entrypoint.sh**

* \#\!/bin/sh : indique que le script doit être exécuté avec l'interpréteur Shell /bin/sh.  
* set \-e : arrête immédiatement le script si une commande échoue.  
* cd /var/www/html : se place dans le répertoire de l'application à l'intérieur du conteneur.  
* if \[ \! \-f "\${DB\_FILE:-data/pret.sqlite}" \]; then : vérifie si le fichier de base de données n'existe pas. Si la variable DB\_FILE n'est pas définie ou est vide, utilise data/pret.sqlite.  
* echo "Première exécution : création de la base" : affiche un message indiquant que la base de données doit être créée.  
* runuser \-u www-data \-- php init.php : exécute le script init.php avec PHP sous l'utilisateur système www-data.  
* fi : termine la condition if.  
* exec "\$@" : remplace le processus du script par la commande reçue en arguments, généralement la commande principale qui démarre le conteneur.

  Copier `composer.json` et `composer.lock` en premier permet à Docker d'installer les dépendances dans une couche séparée tel qu’il utilise la couche contenant les dépendances au lieu de les réinstaller. À la deuxième construction sans modification, Docker utilise les étapes déjà construites dans le cache. Apache sert `public/` plutôt que la racine du projet pour des raisons de sécurité afin d’éviter de modifier ou acceder au dossier ou fichier sensible 

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : On utilise la configuration par environnement pour permettre de partager une même valeur importantes à docker et celle des autres codes locales sans avoir à modifier les 2 en cas de changement. `docker compose down` **:** arrête et supprime les conteneurs, mais conserve les volumes et donc les données alors que `docker compose down -v` **:** supprime également les volumes.  
>   
> 

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse :

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse :

---

## 3\. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `docker compose up --build` : application accessible sur `http://localhost:8080` | Création de l’image avec accessibilité au site sur `http://localhost:8080`  | Oui   |
| Logs du premier démarrage : création de la base | Logs pour des message d’insertion de donnée et création de la base | Oui |
| Logs d'un second démarrage : pas de recréation | Aucun message  | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Toujours présent | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | Recréation de la base et de ces données | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | Fonctionne toujours | Oui |
| `php tests/modeles.php` sur la machine hôte | Base de test créer mais nécessite composer install | Oui |

---

## 4\. Expériences A et B (parties 4 et 5\)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :  
- **Expérience B : durée de la 2e construction sans modification** :  
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :  
- **Expérience B : taille de l'image et couche la plus lourde** :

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
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-06/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre une image et un conteneur**

**2\. Rôle d'un volume et exemple de donnée à y placer**

**3\. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

**4\. Pourquoi lire la configuration dans les variables d'environnement ?**

**5\. À quoi sert un fichier `.dockerignore` ?**

**6\. Un avantage et une limite de Docker pour un projet d'étudiant**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `docker compose up --build` démarre l'application sur `http://localhost:8080`  
- [ ] Données conservées après `docker compose down`, supprimées par `docker compose down -v`  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-06/` du dépôt public  
- [ ] Captures dans `journal/seance-06/captures/`  
- [ ] Sources placées dans `seance-06/`, commits poussés  
- [ ] Tag `seance-06` créé et poussé