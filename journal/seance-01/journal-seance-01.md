# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003337 |
| **Nom et prénom** | RANDRIAMANANJARA Mamisoa Laurent |
| **Date** | 22/12/2027 |
| **Durée réelle** | 2 heures |
| **Dépôt public** | https://github.com/Laurent-create/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | "Rendu séance 1" |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15:00 | 1 | Squelette `liste.html` complété (8 trous), 4 équipements saisis, validateur W3C passé | https://validator.w3.org/ indisponible | utilisation de https://validatehtml.com/ |
| 15:10 | 2 | Utilisation de squelette de `liste.html`, changer le contenu du main, compléter les trous, tester les validation demandé (champ vide, e-mail incorrect, cliqué sur label) | Aucune | |
| 15:15 | 3 | Réalisation du cahier de charge | Des attributs oubliées et class non bien structuré | Consulation du documention boostrap et création d'un documentation via IA sur certain point|
| 16:00 | 4 | Suivie des demandes effectués (capture, reponse au question) | Aucune | |
| 16:10 | 5 | Création de detail.html avec les redirections qui marche | Aucune | |
| 16:30 | 6 | Défi A ( thème sombre) | Ne pas savoir comment utiliser la balise data-bs-theme="light" | Lecture du documenation sur Bootsrap officiel |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. Il faut séparer thead et tbody car thead est utilisé pour l'en tete du tableau, alors que tbody est utilisé pour le contenue.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id sert pour le focus avec label et name sert pour la récupération de donnée. C'est name qui servira à PHP plus tard

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation de replie à partir de moins 768 px. la classe qui commande ce seuil est nav avec l'attribut navbar-expand-md 

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 12 min. Oublie de certaine structure et placement des attributs 
- **Prompt envoyé** : « Créer moi une documention en md pour réaliser toutes les formes d'un navbar, form, table et footer avec  Bootstrap 5.3»
- **Réponse retenue** (résumé) : Une documenation assez complet permettant de réaliser le TP très facilement
- **Réponse rejetée ou modifiée**, avec la raison : Aucune
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : Lecture du documentation avec celui de Bootstrap.
- **Apprentissage** (une phrase, avec vos mots) : J'ai besoin de pas mal de pratique car j'ai oublier certain attribut bootstrap que je savais déja avant mais j'ai oublié car je ne l'ai plus utilisé par la suite avec l'IA

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Tester de comprendre comme la balise data-bs-theme="light", lecture du documentation officiel. Enfin écriture du script pour réaliser le mode sombre
- **Résultat** (captures dans `journal/seance-01/captures/`) : sombre.png
- **Limites constatées** : Sans documenation, il serai impossible pour de réaliser cette mode sombre.

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

>  header pour l'en tete du page, nav pour le menu, main pour le corps, et footer pour le pied de page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Cette association permet de créer une focus qui se déclanche lorsque l'on clique sur le label

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> Sur 500px col-md-6 n'a pas d'effet donc il remplit tout l'espace car 500px < 768px, mais sur 900px col-md-6 sépare la colonne en deux

**4. Différence entre `container` et `container-fluid`**

> Container centre le contenue sur l'horizentale et container-fuild prend 100% de l'espace

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Sur un meme propriéter c'est le dernier écrit qui est pris en compte, donc c'est style.css

**6. Intérêt et coût d'un framework CSS**

> Intérêt : du css déjà pret à etre utilisé, coût: le fichier devient plus lourd

---

## 7. Bilan

- **Une notion maintenant claire** : La diff entre container et container fuild
- **Une notion encore floue** : Certaine attribut boostrap
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : liste.html , 17-18
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Question à poser en début de séance 2** : Aucune

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
