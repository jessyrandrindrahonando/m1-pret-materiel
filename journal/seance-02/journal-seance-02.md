# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU002590 |
| **Nom et prénom** | RANDRINDRAHONANDO Juliette Fy-Tia Jessy |
| **Date** | 22-12-2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/jessyrandrindrahonando/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 21-12-2026 |
| **Système et version de PHP** | windows 10, php 8.3.36 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18:47| 1 | complétion des trous dans les fichiers et mise en place de la structure du dossier et de la bd| Non rappel de php pur| documentation sur le sujet|
| 19:07| 2 | complétion de liste.php et alimenté le tableau par la bd| | |
| 19:20| 3 | Implémentation du cahier des charges et tester selon les demandes| | |
| 19:50| 4 | Implémentation du cahier des charges pour la partie detail.php| | |
| 20:30| 5 | Fctorisation des fichiers | Oublier d'avoir noté les messages d'erreurs| |
| 20:50| 6 | Reproduction des failles| | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La première fois, il vérifie si la base de donnée est créée si non il la crée et la peuple et complète le fichier dans data/*sqlite.  La seconde fois, il vérifie si c'est crée si oui, alors il ne crée pas de doublons mais applique juste les migrations nouvelles
Le `PDO::ERRMODE_EXCEPTION` sert à remonter les exeptions ou erreur dans les requêtes SQL
Le fichier .sqlite n'est pas versionné car c'est une base binaire qui change à l'execution

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Pas de différence. Et (int) devant $eq['id"] pour raison dans l'injection d'url (la sécurité)

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après F5, il se redirige vers liste.php et fait un GET pour avoir cette liste. Sans redirection, après actualisation, le navigateur affiche une boite de dialogue pour confirmer la dernière requete POST du formulaire, si confirmer alors POST ajoutée ou validée sinon non.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :  Plusieurs ligne dont le header et le footer généralement. La différence est dans la levéd d'erreur, include lève un avertissement qi un fichier requis est absent mais require lève une erreur fatale et affiche page blanche

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, une requête préparée ne suffit pas à elle seule : elle protège contre l'injection SQL, mais pas contre le XSS, qui nécessite l'échappement HTML à l'affichage ; les deux protections ne sont donc pas interchangeables car elles ciblent deux menaces différentes.


---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Alerte rouge affiché avec liste des erreurs | Oui|
| E-mail invalide | Alerte rouge avec message: "L'adresse mail n'est pas valide"| Oui|
| Retour antérieur à la sortie | Alerte rouge avec le message : « La date de retour prévue ne peut pas être antérieure à la date de sortie »| Oui|
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection immédiate vers liste.php.Et l'equipement apparait avec état: "Prêté"| Oui|
| Actualisation (F5) après enregistrement | La page liste.php se recharge normalement en GET, aucune nouvelle insertion dans prets et pas de changements d'état| Oui|
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Après modification de la valeur, la soumission affiche: « L'équipement sélectionné n'est pas disponible»| Oui|

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";
$equipements = $pdo->query($sql)->fetchAll();
- **Recherche normale** (valeur saisie et résultat) : valeur saisie: projecteur. Résultat: VP-001 · Vidéoprojecteur · Disponible
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference. Resultat obtenue: les 4 equipements au lieu d'un seul
- **Correction appliquée** (copiez la ligne de code) : $stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference");
$stmt->execute(['%' . $q . '%']);
$equipements = $stmt->fetchAll();
- **Résultat après correction** : recherche `' OR '1'='1`, 0 résultat affiché

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <?= $p['emprunteur'] ?>
- **Valeur enregistrée** : Emprunteur : <script>alert('XSS')</script>  -mail : xss@example.com  Équipement : RP-003 (Raspberry Pi 4, disponible)  Dates : 2026-12-22 → 2026-12-25  Remarques : vide
- **Comportement observé dans la page** :En ouvrant detail.php?id=3, une boite de dialogue js apparait automatiquement
- **Explication** : La valeur saisie par l'utilisateur est stockée en base sans échappement, puis réaffiché dans le html
- **Correction appliquée et résultat** : <?= e($p['emprunteur']) ?>

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 0
- **Essai seul avant le prompt** (durée, résultat) : 15min, essaye de se souvenir des balises pur est dur de php
- **Prompt envoyé** : "Explique comme à un débutant les bases de php, les balises nécessaires, le traitemen des données venant de la base de données et toutes informations fondamentales pour commencer à coder du php pur sans framework"
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Documentation officièle de php
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| 127.0.0.1:52684 [500]: GET /liste.php - Uncaught Error: Call to undefined method PDO::___() in /home/jessy/Documents/ITUM1/m1-pret-materiel/seance-02/liste.php:56 Stack trace: #0 {main}   thrown in /home/jessy/Documents/ITUM1/m1-pret-materiel/seance-02/liste.php on line 56| Oublié de compléter une ligne dans le code et mise en forme du tablea(les balises| Corrigé la ligne non complété et repéré la fermeture des balises| Bien vérifier|

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** : D
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> Get sert à récuperer ou rechercher des informations et post sert à transmettre des informations pour créer, modifier ou supprimer des informations.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> La requête préparée c'est quand lla requête et les valeurs sont envoyés séparéement 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 9a permet de transformer les balises comme "<>" en texte pour que le navigateur les affiche comme ça et non les execute

**4. Pourquoi rediriger après un POST réussi ?**

> Pour que l'acualisation ne renvoi pas le formulaire et enregistre les informations une deuxième fois

**5. Différence entre `include` et `require`**

> La différence est dans la gestion d'erreur. Include, lève un avertissement lors d'une erreur si le fichier à appelé n'est pas disponible. Et require lève une erreur fatale soit la compilation s'arrête là

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> La structure de fichier: les pages mélange tous ensemble, comme le sql, la logique, et le html. 

---

## 9. Bilan

- **Une notion maintenant claire** : savoir expliqué les balises comme telles
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 5
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. La connexion PDO 
  2. La fonction e()
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ X ] `php init.php` recrée la base sans erreur
- [ X ] Numéro ETU renseigné en tête de journal
- [ X ] Journal placé dans `journal/seance-02/` du dépôt public
- [ X ] Captures dans `journal/seance-02/captures/`
- [ X ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ X ] Tag `seance-02` créé et poussé
