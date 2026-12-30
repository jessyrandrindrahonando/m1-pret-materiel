# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002590 |
| **Nom et prénom** | RANDRINDRAHONANDO Juliette Fy-Tia Jessy |
| **Date** | 30-12-2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/jessyrandrindrahonando/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** |  28-12-2026 |
| **Système et version de PHP** | windows 10, php 8.3.36 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
Les premiers défauts dans la séance 2 est la redandance. La connexion PDO est recopié dans chaque fichier. et la structure de fichier n'est pas bien organisé, tout est mélangé dedans(sql; html et php). Et la fonction e() est répété danss plusieurs fichiers.
---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 07:19 | 1 | Mise ne place de la nouvelle structure |  |  |
| 07:50 | 2 | Mise en place des router |  |  |
|  | 3 | Migration de séance 02 | Mise en place des fichiers |  |
|  | 4 |  |  |  |
|  | 5 |  |  |  |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant rtrim, /equipements/ retourne une erreur 404 à cause de la barre après le chemin. Et après, rtrim enlève la barre à la fin donc les deux chemins redirige vers la même page après. Parce que dans la vrai racine, le scema.sql et les autres dossiers sont exposé, avec public/ seul index.php est exposé et accessible

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : l'opérateur transforme un tableau en arguments individuels. 404 siginifie que la ressource n'existe vraiemnt pas et 405 c'es qu'elle existe mais pas pour la méthode demandé

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : 4 pages s'affichaient maissans le css personnalisé. Ce qui sont écrit une fois maintenant sont: la connexion PDO, la fonctyion e(), les require(chargement de fichiers communs), le header et footer

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | Status 200 ok | Oui |
| `GET /equipements/` | Status 200 ok | Oui |
| `GET /equipements/3?q=x` | curl.exe -i "http://localhost:8000/equipements/3?q=cam" Status 200 ok | Oui |
| `GET /equipements/999` | 404 nOT FOUND | Oui |
| `GET /equipements/abc` | 404 Not found | Oui |
| `POST /equipements` | 200 ok | Oui |
| `GET /prets/3/retour` | 405 Method nOT ALLOWED | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 404 Not found | Oui |
| `GET /index.php` | 404 Not found | Oui |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :  
Après avoir copier data dans public, et tester http://localhost:8000/pret.sqlite ça donne 404 Not found. Voici le message: The requested resource /pret.sqlite was not found on this server. Et après avoir mis le fichier sqlite directement dans public sans le dossier data, quand j'actualise, ça ouvre une fenêtre windows où enregistrer le fichier dans l'ordinateur avec ceci dans les logs: [::1]:49535 [200]: GET /pret.sqlite
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 
[::1]:49555 [404]: GET /src/db.php - No such file or directory
[::1]:49567 [404]: GET /templates/layout.php - No such file or directory
[::1]:49583 [200]: GET /data/pret.sqlite (quand j'ai remis opret.sqlite dans le dossier data) 
- **Explication du risque** :  Si on mets ce fichier dans public, chaque utilisateur accédant à cette url peut télécharger le contenu de la basse de donnée
- **Règle d'architecture retenue** : Ne jamais mettre les fichiers sql dans la racine exposé au navgateur et autre fichier contenant des données sensibles

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  3
- **Essai seul avant le prompt (durée, résultat)** :  15min, oublie certains url/ dans les liens
- **Prompt envoyé** :  Sans rien changer dans ce code, vérifie l'uniformité des liens, ils doivent tous être de la même structure "<?= url('/equipements') ?>". Donne moi le fichier, ainsi que la fonction où ce n'est pas le cas pour pouvoir le corriger 
- **Réponse retenue (résumé)** :  Il donne le fichier, la ligne et je corrige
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
| Warning: require(E:\Users\Documents\ITUM1\m1-pret-materiel\seance-03\public/inc/db.php): Failed to open stream: No such file or directory in E:\Users\Documents\ITUM1\m1-pret-materiel\seance-03\public\index.php on line 2

Fatal error: Uncaught Error: Failed opening required 'E:\Users\Documents\ITUM1\m1-pret-materiel\seance-03\public/inc/db.php' (include_path='.;C:\php\pear') in E:\Users\Documents\ITUM1\m1-pret-materiel\seance-03\public\index.php:2 Stack trace: #0 {main} thrown in E:\Users\Documents\ITUM1\m1-pret-materiel\seance-03\public\index.php on line 2 | Oublié d'avoir changé le chemin du fichier | Changer les chemins des fichiers déplacé | Bien vérifier |
| Fatal error: Uncaught PDOException: SQLSTATE[HY000] [14] unable to open database file in E:\Users\Documents\ITUM1\m1-pret-materiel\seance-03\src\db.php:5 Stack trace: #0 E:\Users\Documents\ITUM1\m1-pret-materiel\seance-03\src\db.php(5): PDO->__construct('sqlite:E:\\Users...') #1 E:\Users\Documents\ITUM1\m1-pret-materiel\seance-03\src\actions.php(5): connecter() #2 E:\Users\Documents\ITUM1\m1-pret-materiel\seance-03\src\router.php(16): action_accueil() #3 E:\Users\Documents\ITUM1\m1-pret-materiel\seance-03\public\index.php(10): router(Array, 'GET', '/') #4 {main} thrown in E:\Users\Documents\ITUM1\m1-pret-materiel\seance-03\src\db.php on line 5 |  |  |  |
---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  Après enregistrement, la redirection déclenhe une nouvelle requête. La page suivante le lit et l'efface aussitot après
- **Résultat** (captures dans `journal/seance-03/captures/`) : Bande vert "Prêt enregistré" 
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**
Le point d'entrée est public/index.php. Ce qu'il résout c'est que pour la 2, chaque page étati un point d'entrée et devait tout charger lui même, la connexion pdo ecrit plusieurs fois et les header et footer aussi, maintenant le travail commun est fait à un seul endroit
**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**
Les fichiers dans public peut être accéder par le navigateur. En mettant public on empêche le navigateur d'accéder aux données et autre informations
**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**
Il contient le chemin demandé et la chaine de requete
**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**
404 c'est ressource innexistante et 405, ça existe mais pas avec la méthode demandé
**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**
ob_start() met l'affichage en mémoire tampon au lieu de l'envoyer au navigateur. ob_get_clean() récupère ce contenu dans une variable et ferme le tampon. vue()
**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**
Le sql est dans les actions, soit ça gère la requête, les validations et la base. Et les fonctions sont tglobales
---

## 9\. Bilan

- **Une notion maintenant claire** :  L'importance de l'architecture d'un projet et pourquoi
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  10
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