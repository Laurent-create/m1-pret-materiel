# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003337 |
| **Nom et prénom** | RANDRIAMANANJARA Mamisoa Laurent |
| **Date** | 29/12/2027 |
| **Durée réelle** | 3 heures |
| **Dépôt public** | https://github.com/Laurent-create/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | Partie 6 : seance 05 |
| **Système et version de PHP** | Windows et PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☒ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

1. Le routeur qui reconnaît les URL et appelle les contrôleurs.
2. Le validateur pour les champs obligatoires, les e-mails et les dates.
3. Le chargement automatique des classes.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 14:00 | 1 | Compléter les trous demandées  | Erreur OpenSSL pendant l'installation de Flight | Activation de l'extension openssl dans php.ini |
| 14:15 | 2 | Compléter les trous demandées | sur les trous   | lecture documentation dans https://docs.flightphp.com/ |
| 14:50 | 3 | Migration des controleurs et des vues vers Flight, test des routes et du formulaire | sur le traitement de erreur dans helper | voir section IA |
| 16:00 | 4 | Compléte le tableau demander et tirer une conclusion | aucune | |
| 16:20 | 5 | Lecture du code de Flight et test des codes de réponse | comprendre ou le code 405 est choisi | lecture de Router.php et Engine.php |
| 16:35 | 6 | Option A : ajout des routes API pour afficher les equipements en JSON | aucune | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : composer.lock contient les versions des dependances isntallées. On le versionne pour que tout le monde utilise les mêmes versions dans le projet. composer install installe les versions indiquées dans composer.lock, et composer update cherche les versions les plus récentes et met à jour composer.lock.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : Flight crée l'objet contrôleur. Flight passe l'identifiant de l'URL en chaîne donc on a cette erreur si c'est un int <h3>App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in C:\Users\Mamisoa\Documents\ITU\Master\Rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php on line 344 (0)</h3>

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| Fonction | Séance 4 (code maison) | Séance 5 (Flight) | Lignes supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | Méthodes methode() et chemin() de Request | Flight lit la requête ; chemin_courant() utilise Flight::request()->url | 7 |
| Correspondance des routes | Boucle dans Router::repartir() | Routes déclarées avec Flight::route() | 15 |
| Paramètres d'URL | motif_route() construit la regex et le routeur convertit les paramètres | @id:[0-9]+ ; le contrôleur convertit l'id en entier | 15 |
| Lecture de GET et POST | Méthodes get() et post() de Request | Flight::request()->query et data | 8 |
| Rendu des vues | Controller::vue() avec extract() et ob_start() | afficher() utilise Flight::render() pour la vue et le layout | 8 |
| Réponses 404 et 405 | Le routeur détecte l'erreur et appelle Controller::erreur() | Flight gère les routes inconnues et méthodes non autorisées ; notFound et erreur() affichent la page 404 | 8 |
| Redirection | Controller::rediriger() avec header() | Flight::redirect() | 5 |
| Chargement des classes | app/autoload.php avec spl_autoload_register() | vendor/autoload.php généré par Composer | 12 |

> Réponse : Flight s'occupe du routage, des requetes, des reponses et du rendu des vues. Les modeles, la validation, les gabarits et les regles de gestion restent à notre charge.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Pour une méthode non autorisée les deux renvoie 405, mais la redirection de Flight renvoie 303 au lieu de 302 en séance 4. On voix directement les routes et les codes de réponses envoyers par flight.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil affichée | Oui |
| `GET /equipements/2` | 200, detail affiché | Oui |
| `GET /equipements/abc` | 404 | Oui |
| `GET /equipements/999` | 404 | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, erreurs et valeurs affichées | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers l'équipement ; séance 4 : 302 | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405 | Oui |
| `php tests/modeles.php` | 8 tests réussis | Oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : Dans vendor/flightphp/core/flight/net/Route.php, méthode matchUrl(), lignes 151 à 162.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405. Router.php ligne 287 garde la route si l'URL correspond mais pas la methode. Engine.php lignes 699 à 702 appelle methodNotFound(), qui envoie 405.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : Flight renvoie 303, la séance 4 renvoyait 302.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : 10 min.
- **Prompt envoyé** : « Analyse mon code et dis moi comme faire en sorte que renvoyer le code erreur http et arrête le traitement une fois l'affichage réaliser ».
- **Réponse retenue (résumé)** : Explication de Flight::halt()
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : Flight::halt() envoie la page avec le code HTTP et arrête le traitement.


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
- **Démarche suivie** : Ajout des routes dans routes.php et des méthodes dans EquipementController pour renvoyer les données avec Flight::json().
- **Résultat** (captures dans `journal/seance-05/captures/`) : image.png
- **Limites constatées** : La liste renvoie tous les equipements sans pagination.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer gère tous les dépendances de l'app, sans on serait obligé de gérer manuellment les dépendances 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> composer contient les versions exactent des dépendances, mais vendor contient les fichiers des dépendances.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> On donne à Flight la classe du contrôleur et le nom de sa méthode dans la déclaration de la route.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> La redirection avec header envoyer un code 302 et celui de flight un 303

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Les gabarits et les validations des types de query

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Un micro-framework évite de coder certaines choses à la main. On peut s’en passer pour une application simple, afin de ne pas ajouter une dépendance.

---

## 9. Bilan

- **Une notion maintenant claire** : le role de Composer et du fichier composer.lock.
- **Une notion encore floue** : aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune.
- **Part du travail assistée par l'IA** (estimation en %) : 15%
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Docker est installé : docker --version affiche 28.4.0.
  2. docker info arrive à se connecter au moteur Docker Desktop.
  3. docker run --rm hello-world fonctionne.
- **Question à poser en début de séance 6** : aucune question

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☒ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
