# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003337 |
| **Nom et prénom** | RANDRIAMANANJARA Mamisoa Laurent |
| **Date** | 23/12/2027 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Laurent-create/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows et PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
Les trois lignes de défauts de la séance 2 sont : 
  1. Code PHP, html et requete SQL dans un meme fichier 
  2. Il y a encore des répétitions de code
  3. Certaines variables sont utilisées dans plusieurs fichiers, un oubli ou une erreur sur leur nom peut provoquer un mauvais affichage
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15:40 | 1 | Teste des différentes changement d'url avec le code fournie pour index.php dans public, Complété trous, et connexion pdo avec une variable static pour eviter de faire appel à la base à chaque fois | méthode pour parse (rtrim) | Lecture du documentation officielle |
| 16:05 | 2 | Complété les trous, Création des actions provisoires dans src/actions.php, Tester les différentes appelles | Aucune | |
| 16:40 | 3 | Suivie du cahier de charge, Déplacer le code page par page, Supprimer les anciens fichiers et Mettre à jour init.php | Sur le fonctionnement de $gabarit,  ob_start et ob_get_clean | Voir dans la section IA |
| 17:40 | 4 | Faire les requetes demandé et complété le journal | Aucune | |
| 17:50 | 5 | Réalisation de l'expérience | Aucune | |
| 18:10 | 6 | Option A : Écrire les routes sous la forme /equipements/{id} | Aucune | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant rtrim la différence est le / à la fin mais après rtim cette / est supprimé. public est placé en racine de projet parce que c'est l'entré de la l'application, c'est là que ce trouve index.php. C'est aussi pour sécurité afin de placer les autres éléments du projets hors de la racine.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : L'opérateur ... sert à passer en paramètre les contenues d'un tableau. 404 c'est pour les url qui ne sont pas connue et 405 pour des url connue mais méthode inconnue. Il sert à passer les paramètres aux types attendues

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Une seule fichier PHP est accessibles depuis le navigateur. Les anciens pages ne contient plus que main et la méthode vue fait en sorte de structure le tout avec le layout 

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : D'après l'expérience effectué, les dossiers exposé par le serveur comme point d'entré est très sensible car les utilisateurs peuvent récupérer tout ce que contient ce dossier. Donc il faut faire en sorte que les fichiers de configuration, les mots de passe et les bases de données soit dans un autre dossier que celui exposé par le serveur. L'idéal c'est de les séparer aussi.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | Page d'accueil | oui |
| `GET /equipements/` | Liste des équipements | oui |
| `GET /equipements/3?q=x` | Détails de l'équipement 3 | oui |
| `GET /equipements/999` | Erreur 404 avec equipement introuvale | oui |
| `GET /equipements/abc` | Page introuvable | oui |
| `POST /equipements` | Enregistrement d'un prets | oui |
| `GET /prets/3/retour` | Erreur 405 avec méthode non autorisé  |  oui |
| `POST /prets/3/retour` (prêt déjà rendu) | Retour du pret et changement d'etat | oui |
| `GET /index.php` | Erreur 404 page introuvale car index.php ne match avec aucune route | oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : code 200. Je peux télécharger le fichier pret.sqlite
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :  /src/db.php, /templates/layout.php, /data/pret.sqlite avec la base remise dans data/ : code attendu 404 pour les trois adresses, car ces fichiers sont en dehors de public/
- **Explication du risque** : Si la base est dans public, tout le monde peut y accéder 
- **Règle d'architecture retenue** : Placer les fichiers sensible en dehors de public ou du dossier exposé par le serveur

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 2, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes, impossible de trouvé l'expression régulaire à mettre sur le trous 
- **Prompt envoyé** : Donne moi une documenation assez simple mais complet pour Écrire une expression régulière simple afin de réaliser des urls pour un site dynamique 
- **Réponse retenue (résumé)** : Une documenation assez complet pour me permettre d'écrire des expression régulière
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : Lecture 
- **Apprentissage (une phrase, avec vos mots)** : Sans cette documentation il me serait actuellement impossible de faire un expression 

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes, impossible de comprendre ce qui est attendue pour la méthode vue, aucune notion sur $gabarit,  ob_start et ob_get_clean
- **Prompt envoyé** : Explique moi comment fonctionne $gabarit, ob_start et ob_get_clean, et donne un exemple d'utilisation dans un projet réél
- **Réponse retenue (résumé)** : Une réponse assez complet qui permet de faire le TP 
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : Lecture et test
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris c'est quoi ob_start et ob_get_clean

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Mis à jour de routes.php, création du méthode motif_route dans router.php et mis à jour de repartir
- **Résultat** (captures dans `journal/seance-03/captures/`) : images.png
- **Limites constatées** : aucune

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique est index.php dans public. Le problème de la séance 2 qui est résolue est que chaque page est un fichier que le navigateur appelle directement (liste.php, detail.php)

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

>  public/ est le seul dossier exposé par le serveur pour éviter d'exposer les fichiers sensible comme la base de donnée 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> $_SERVER['REQUEST_URI'] contient l'url appeler par l'utilsiateur. On isole le chemin avec un parse_url et un rtrim

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 c'est pour les urls qui n'existe pas et 405 pour les urls qui existe mais méthode incorrect 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() charge en mémoire le contenue avant d'afficher, ob_get_clean() sert à afficher le contenue qui est charger depuis le mémoire.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> L'utilisation d'un ORM est mieux. Toutes les services sont placés dans actions.php au lieu d'un emplacement unique pour chaque entité.

---

## 9. Bilan

- **Une notion maintenant claire** : ob_start() et ob_get_clean()
- **Une notion encore floue** : aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune
- **Part du travail assistée par l'IA** (estimation en %) : 20%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Pas d'utilisateur 
  2. Les formulaires ne sont pas protégés contre les requêtes envoyées contre les utilisateurs
  3. Le code des actions mélange encore les validations et les requêtes SQL
- **Question à poser en début de séance 4** : Comment organiser le code et sécuriser les formulaires pour que seules les personnes autorisées puissent modifier les prêts ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
