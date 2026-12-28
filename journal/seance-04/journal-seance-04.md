# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003337 |
| **Nom et prénom** | RANDRIAMANANJARA Mamisoa Laurent |
| **Date** | 28/12/2027 |
| **Durée réelle** | 3h30 |
| **Dépôt public** | https://github.com/Laurent-create/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | Partie 6 : seance 4 |
| **Système et version de PHP** | Windows et PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 9:00 | 1 | Complété les trous, implémentation des 04 méthodes demandées | aucune | |
| 9:30 | 2 | Compléte les trous, création du script de test essai.php (puis supprimé) | Na pas savoir comment fonctionne spl_autoload_register | Lecture d'une documentation sur stack overflow |
| 10:05 | 3 | Suivie du cahier de charge et des exigences pour réaliser la partie 3 demandé | aucune | |
| 11:15 | 4 | création et test de modeles.php | aucune | |
| 11:40 | 5 | Ajout de la regle des 14 jours et verification des dépendances | aucune | |
| 12:00 | 6 | Option A : création d'une class validateur | aucune | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static signifie que la méthode peut etre appelé dans instancer un nouvelle object sur cette classe. Connexion est conservée dans une propriété statique pour n'avoir qu'une seule connexion ouvert. self:: c'est pour les attributs et méthodes statique de la class alors que this-> c'est pour les propriétes qui ne sont pas statique.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : Le fonction de chargeur est appelé lors de la 1er utilisation du class s'il n'est pas encore charger. Si le nom du fichier ne correspond pas au nom de classe une erreur se déclenche, donc le chargement echoue.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : La méthode erreur du controleur de base est en publique afin qu'on puisse y accéder meme en dehors du class qui hérite de controller, il suffit d'instance un new controlller, et faire appel à erreur. Regroupe la validation dans le modèle sert à séparer le métier du controller.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les parties de l'app impossibles à tester ici c'est le controller, view et routes car on a besoin d'un navigatuer ou d'un requete curl ou autre pour cela 

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : seule Pret.php à été modifier (méthode valider()). j'ai creer une méthode valide dans inc db.php donc seule cette méthode aurait été modifier mais sans celle ci, il y aurait pu etre plus difficile et non centralisé.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | aucune erreur| Oui |
| `grep -rn "Database" app/Controllers app/Views` | Pas de retour | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Pas de retour | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Pas de retour | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | pas de changement | oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : un prêt de 14 jours est accepté, à partir de 15 jours il est refusé. Un fichier modifié : seance-04/app/Models/Pret.php.
- **Même modification dans la séance 2 : fichiers concernés** : seance-02/inc/db.php, dans la fonction valide() appelée par formulaire.php.
- **Conclusion sur la séparation des responsabilités** : la règle métier est dans le modèle ; il n'est pas nécessaire de modifier le contrôleur ou la vue.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Création du fichier Validateur.php, déplacer les logiques, changer les retours en boolean, appel dans pret.
- **Résultat** (captures dans `journal/seance-04/captures/`) : code.png
- **Limites constatées** : aucune

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Modèle regroupe les règles métiers et les appels à la base. Vue affiche le contenue de la page selon les données fournies par le controleur. Controleur sert de connexion entre le modèle et le vue, elle definie quel méthode du controller appel et quel sont les donnes à fournir à la page. 

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> vue dépends des données fournie par le controleur. controleur depends des méthodes fournie par le modèle 

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique sert à eviter à faire plusieurs require. Un fichier est associer à un class du meme nom.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Afin de vérifier si tous les règles métiers et appel aux base fonctionne correctement.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> On a pas besoin d'instancier un object pour utiliser un méthode static (ex: Pret::deEquipement($id)). Pour une méthode d'instance on a besoin d'un object avec cette instance pour appeler le méthode (ex: $controleur = new Controller($requete); $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');) 

**6. Deux limites de ce MVC fait maison**

> Il n’y a pas non plus de système de connexion utilisateur déjà pret. Le routeur et le chargement des pages doivent être écrits et maintenus à la main.

---

## 9. Bilan

- **Une notion maintenant claire** : spl_autoload_register
- **Une notion encore floue** : aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune
- **Part du travail assistée par l'IA** (estimation en %) : 5%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routeur qui reconnaît les URL et appelle les contrôleurs
  2. Le validateur pour les champs obligatoires, les e-mails et les dates
  3. Le chargement automatique des classes
- **Question à poser en début de séance 5** : Comment utiliser une bibliothèque pour remplacer une partie de notre code sans devoir refaire toute l’application ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☒ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | ☒ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
