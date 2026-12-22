# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU 002590|
| **Nom et prénom** | RANDRINDRAHONANDO Juliette Fy-Tia Jessy|
| **Date** | 21/12/2026|
| **Durée réelle** | 1:30 |
| **Dépôt public** | https://github.com/jessyrandrindrahonando/m1-pret-materiel |
| **Chemin de ce journal** | `journal/journal-seance-01.md` |
| **Dernier commit** | 21/12/2026|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☒ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☒ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☒ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21:13 | 1 | Compléter les trous dans `liste.html`, ajout de 3 équipements, validateur W3C à passer | Les structures de base d'un fichier HTML (longtemps sans toucher à du HTML pur sans IA pour générer la structure toute faite) | Revoir les structures de base (tableaux et éléments d'en-tête du fichier) |
| 21:32 | 2 | Mise en place du formulaire | | |
| 21:46 | 3 | Intégration de Bootstrap | Remémoration des classes Bootstrap | Recherche et révision des classes Bootstrap |
| 22:14 | 4 | Vérification de la responsivité | Le tableau dépassait de l'écran à 360 px | `table-responsive` : le tableau défile seul horizontalement |
| 22:27 | 5 | Création du contenu de la page détail | | |
| 22:42 | 6 | Défi B : mise en place du fichier CSS | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` sert à la responsivité sur mobile. On sépare `thead` et `tbody` pour distinguer l'en-tête du corps du tableau et faciliter la mise en page.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` sert à identifier un élément unique et `name` à nommer les données.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la classe `navbar-expand-lg`.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 6, défi B (niveau 3)
- **Essai seul avant le prompt** :
- **Prompt envoyé** : « Si voici mes codes coleurs, génère oi un fichier css pur puvoir redéfinir la couleur primaire de Bootstrap en utilisant des variables css. Voici mes fichiers html pour que tu puisses avoir les bon noms de variables et pour que ce soit directement opérationnel. »
- **Réponse retenue** : le fichier CSS actuel avec les commentaires
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Le tableau dépassait de l'écran à 360 px | | Ajout de `table-responsive` | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : choix d'une couleur primaire et d'une couleur secondaire, puis mise en place du fichier CSS
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> a) `header` : en-tête de la page ou d'une section (titre, navigation)
> b) `footer` : pied de page
> c) `nav` : bloc de navigation
> d) `main` : contenu central

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Pour la mise en page.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> La classe `col-md-6` produit une colonne qui occupe 100 % de la largeur sur un écran de 500 px, et 50 % de la largeur sur un écran de 900 px.

**4. Différence entre `container` et `container-fluid`**

> `container-fluid` occupe toujours 100 % de la largeur de l'écran, tandis que `container` a une largeur maximale qui s'adapte à chaque palier.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Ça dépend de l'ordre de chargement dans le `head`.

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** : remémoration du HTML de base et des classes Bootstrap
- **Une notion encore floue** : l'écriture d'un fichier CSS pur sans IA
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 10 % (écriture du fichier CSS)
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé