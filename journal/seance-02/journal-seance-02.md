# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003337 |
| **Nom et prénom** | RANDRIAMANANJARA Mamisoa Laurent |
| **Date** | 22/12/2027 |
| **Durée réelle** | 04 heures |
| **Dépôt public** | https://github.com/Laurent-create/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | séance 2 dernier commit |


---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☒ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21:00 | 1 | Trous complétés |  Aucune | |
| 21:15 | 2 | remplacez le tableau statique par un tableau alimenté par la base | Aucune | |
| 21:30 | 3 | Faire en sorte que le formulaire fonctionne correctement selon les consignes données | Oublie de certaine syntaxe | Voir documenation sur google |
| 23:30 | 4 | réalisation du cahier de charge de detail.php | Ne pas savoir comme faire un erreur 404 | Documentation sur google |
| 23:45 | 5 | Factorisation du header et footer avec include | Aucune | |
| 00:00 | 6 | Réalisation des deux expériences | Aucune | |
| 00:30 | 7 | Option B, création du filtre combinable | Aucune | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Il n'y a pas de différence entre le première et la seconde fois car les tables sont supprimés puis recréer. `PDO::ERRMODE_EXCEPTION` sert à afficher les erreurs sql. Le fichier `.sqlite` n'est pas versionné car la base de donnée ne change pas, c'est les données à l'intérieur qui change.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Il n'y pas de différence entre ces deux syntaxe. (int) sert à parser le valeur de $eq['id'] en nombre.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après une actualisation les données dans le body sont toujours gardé donc le requete ce lance à nouveau avec erreur car l'equipement n'est plus dispo.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :  57 lignes étaient identiques entre les quatre pages. si le fichier n'existe pas, inclide met une avertissement alors que require met une erreur fatal. Ce qu'il y a de fagile est mal rénomage ou oublie, provoquant des erreurs.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, des vérifications doit etre effectué dans le serveur de l'app si la base ne suffit plus. Non, il ne sont pas interchangeables car le requete préparéer fait passer le alert, dans un fichier php sans échappement HTLM le code js est exécuter provoquant l'alert.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Le navigateur empêche l’envoi car les champs sont obligatoires | Oui |
| E-mail invalide | Le navigateur empêche l’envoi et le serveur vérifie aussi l’e-mail | Oui |
| Retour antérieur à la sortie | Un message « Date retour invalide » s’affiche. | Oui |
| Prêt valide : prêt enregistré, état de l’équipement modifié | Le prêt est enregistré et l’état devient « Prêté » | oui |
| Actualisation (F5) après enregistrement | renvoyer du formulaire provoquant une erreur | oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Le serveur refuse le prêt et affiche « équipement non dispo ». | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $recherche . "%' ORDER BY reference";
- **Recherche normale** (valeur saisie et résultat) : en saisissant Vidéoprojecteur, l’équipement correspondant s’affiche.
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : Le résultat est tous les équipements
- **Correction appliquée** (copiez la ligne de code) :
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference');
$stmt->execute(['recherche' => '%' . $recherche . '%']);
$equipements = $stmt->fetchAll();
- **Résultat après correction** :  Aucun équipement ne s’affiche,

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <strong><?= $pret['emprunteur'] ?></strong>
- **Valeur enregistrée** : <script>alert('XSS')</script>
- **Comportement observé dans la page** : Une alerte s'affiche 
- **Explication** : le script est exécuter par php 
- **Correction appliquée et résultat** : remettre la méthode echappe e()

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** :
Création de select pour les état. Ensuite, Concatené les requetes et utiliser un bind param pour désignation 
- **Résultat** (captures dans `journal/seance-02/captures/`) : defiB.png
- **Limites constatées** : Aucune

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET sert à passer des informations que l'utilisateur peut voir (dans l'url), mais post sert à passer des informations privée que l'on souhaite caché au utilisateur. GET est par exemple utiliser pour le filtre et POST pour le formulaire.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requete préparée permet d'éviter les injections sql 

**3. Rôle de `htmlspecialchars`, et faille évitée**

>  Le role de htmlspecialchars c'est de permettre d'afficher les caractères spéciaux comme < ou > sans les exécuter comme code php ou autre

**4. Pourquoi rediriger après un POST réussi ?**

> La redirection sert à avoir une page nouveau et enlève le body du requete du navigatuer 

**5. Différence entre `include` et `require`**

> Include ne provoque pas d'erreur si le fichier n'existe pas alors que require lui provoque une erreur fatale

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

>  Le code PHP, HTML et les requêtes SQL sont mélangés dans un même fichier. Il y a encore des répétitions de code.

---

## 9. Bilan

- **Une notion maintenant claire** : Pourquoi l'échappement est utile
- **Une notion encore floue** : aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune 
- **Part du travail assistée par l'IA** (estimation en %) : 0%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Code PHP, html et requete SQL dans un meme fichier 
  2. Il y a encore des répétitions de code
  3. Certaines variables sont utilisées dans plusieurs fichiers, un oubli ou une erreur sur leur nom peut provoquer un mauvais affichage
- **Question à poser en début de séance 3** : Aucune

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

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
