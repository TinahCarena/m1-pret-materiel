# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU002704 |
| **Nom et prénom** |RALIDERA Tinah Carena  |
| **Date** | 28/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/TinahCarena/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | `8933654`|
| **Système et version de PHP** | Windows, PHP 8.4.24 |
---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | x  ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | x | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | x | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | x | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | x | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

--- 1- Code html et php mélangés dans les meme fichiers
    2- Les requetes sql sont directement ecrit dans les pages
    3- Mieux organisé la gestion des erreurs 

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 |Creation point d'entrée unique public/index.php, observation des http, creation chemin_courat() et db.php. Deplacement de la fonction e() dans helpers.php. Test connexion sqlite | Avertissement liés a REQUEST_URI absent lors du test en ligne de commande |Utilisation de $_SERVER['REQUEST_URI'] ?? '/' pour éviter les avertissements et création d'un fichier temporaire test-db.php pour tester la connexion et vérifier que les deux appels réutilisent la même connexion PDO |
| | 2 |Creation de la table des routes, du routeur et des actions provisoires. Ajout dans public/index.php et tests des routes GET et POST | Fonction errur() inexistante au debut, double declaration de e(): affichage successif des erreurs 405 et 404 | Suppresson de la 2e declaration de e() , creation d'une fonction erreur() provisioire avec http_response_code() et exit, puis validation des six tests |
| | 3 | Migrations des anciennes pages vers la nouvelle architecture. Creation des actions et des templates, mis en place du layout commun, du formulaire GET/POST et gestion erreurs 404 et 405. Mis a jour init.php et suppression des a,ciens fichiers | Affichage liée a bootstrap et absence du template erreur 404 | Ajout de bootstrap dans layout.php, creation templates/erreur.php |
| | 4 | Réalisation des tests du routeur avec curl.exe -i. Verification des routes GET et POST des parametre URL , des identifiants invalides et erreurs http |Fonction erreur() affichait 2 pages d'erreurs lors requete post non autorisée | Ajout exit apres affichage de la page d'erreur dans helpers.php |
| | 5 | Test d'acces a la base SQLite et aux fichiers internes depuis le navigateur| la base etait accessible lorsqu'elle etait placé dans public/ | conservation de la base dans data/ et verifications que les fichiers internes retournes 404 |
| | 6 |Ajout messages de confirmation apres enregistrement d'un pret et le retout du materiel (affichage message une fois) | aucune difficulte particuliere | Utilisation session_start() , $_SESSION['message'] et de unset() pour afficher puis supprimer le message après son affichage |

### Questions posées par le TP


**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant rtrim : /equipements et /equipements/ sont deux chemins differents. Apres rtrim ils deviennent identiques

> Le dossier public est utilisé comme racine pour empecher l'acces direct aux fichiers internede l'application comme les configuration les sources et base de données

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : l'operateur ... permet de transmettre les parametres récupéreés dans url a la fonction

404 : la page n'existe pas 
405 : la page existe mais la methode HTTP n'est pas autorisée

intval c'est pour transformer l'identifiant récupéré dans l'url en nombre entier

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un fichier pulic/index.php.
c'est le point d'entrée unique de l'app
> Chaque ancien fichier contenait : 
header.php: l'en tete et navigation maintenant dans layout.php
footer.php: pied de page maintenant dans layout
db.php: connexion a la base maintenant dans src/db.php
Et les anciennnes pages liste, detail, formulaire; leur affichage est maintenant dans templates/
et leur traitement dans src/actions.php

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : les fichiers de configurations des mot de passe et les bases de données doivent etre placés en dehors du dossier public/ pour empecher leur acces direct depuis le navigateur

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` |200, page acceuil | oui |
| `GET /equipements/` | 200, liste équipements| oui |
| `GET /equipements/3?q=x` | 200, detail equipement 3 parametre ignoré |oui |
| `GET /equipements/999` | 404, introuvable|oui |
| `GET /equipements/abc` |404, route non reconnue |oui |
| `POST /equipements` | 405 method not allowed| oui |
| `GET /prets/3/retour` | 405, route accepte uniquement POST| oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 302 found, Redirection vers /equipements/2 | oui |
| `GET /index.php` | 404 not found page introuvable| oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : 200 OK
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : `404 Not Found` pour les trois adresses
- **Explication du risque** : base de sonnées accessible directement depuis navigateur car elle se trouve dans le dossier public/
- **Règle d'architecture retenue** : les fichiers sensibles et la base de données doivent etre placée en dehors du dossier public/ pour empecher leur acces direct depuis navigateur

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2,4 routage
- **Essai seul avant le prompt (durée, résultat)** : essais de création routeur et testes des differentes routes
- **Prompt envoyé** : pourquoi mon app affiche t elle des erreus 404 et 405 successivement?
- **Réponse retenue (résumé)** : Correction de la fonction erreur() avec http_response_code() et exit
- **Réponse rejetée ou modifiée, avec la raison** : la solution a été adaptéé a mon fichier helpers.php
- **Vérification effectuée (documentation, test, relecture du code)** : Tests avec curl.exe -i
- **Apprentissage (une phrase, avec vos mots)** : j'ai appris la difference entre erreur 404 et erreur 405

### Échange n° 2

- **Partie / niveau** : partie 5 sécurité
- **Essai seul avant le prompt (durée, résultat)** : test d'acces a la base SQLite depuis le navigateur
- **Prompt envoyé** : quelle regle faut il respecter pour proteger la base de donnée et les fichiers sensibles ?
- **Réponse retenue (résumé)** : placer les fichiers sensibles en dehors du dossier public/
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : tests avec curl.exe -i : 200 OK lorsque la base était dans public/, puis 404 lorsqu'elle était dans data/
- **Apprentissage (une phrase, avec vos mots)** : un fichier placé dans public/ peut etre accessible directement depuis navigateur

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
|Warning: Undefined array key "REQUEST_URI" in E:\M1\m1-pret-materiel\seance-03\src\helpers.php on line 4

Deprecated: parse_url(): Passing null to parameter #1 ($url) of type string is deprecated in E:\M1\m1-pret-materiel\seance-03\src\helpers.php on line 4 | variable non defini| utilisation de $_SERVER['REQUEST_URI'] ?? '/' | verifier que les varibales existent avant de les utiliser |
|Parse error: syntax error, unexpected token "=", expecting end of file in Command line code on line 1| erreur de syntaxe dans la commande php exécutée dans le terminal| Correction de la syntaxe de la commande avant de la relancer | Vérifier la syntaxe de la commande avant son exécution |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : defi B
- **Démarche suivie** : ajout session_start() dans public/index.php
- **Résultat** (captures dans `journal/seance-03/captures/`) : Les messages « Prêt enregistré » et « Retour du matériel enregistré » s'affichent après les opérations. Le message disparaît après son premier affichage
- **Limites constatées** : le message disparait apres son premier affichage , le systeme fonctionne uniquement si les sessions php sont activées

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> point d'entrée est le fichier public/index.php, le probleme c'est qu'il evite d'avoir plusieurs fichiers php accessible directement et facilite l'organisation du code

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour proteger les fichiers comme le code source, configuration, base de données

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Il contient l'url demandé par le navigateur , pour isoler le chemin on utilise parse_url() avec PHP_URL_PATH 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 page introuvable et 405 la page existe mais la methode http n'est pas autorisé

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() enregistre le contenu html generé par le template  et ob_get_clean() recupere ce contenu sous forme de chaine et vide le tampon

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 1- mettre les requetes dans les actions rend le code moins clair
 2- les fonctions globales peuvent avoir des noms identiques et rendre le code difficile a gerer

---

## 9. Bilan

- **Une notion maintenant claire** : fonctionnement point d'entré unique du routeur
- **Une notion encore floue** : Le fonctionnement du tampon de sortie avec ob_start() et ob_get_clean()
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : $action(...array_map('intval', $trouve)); dans src/router.php, fonction repartir()
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. fonction encore global
  2. code pourrait etre organisé et séparé
  3. requetes sql directement dans les actions
- **Question à poser en début de séance 4** :
Comment mieux organiser le code en séparant les actions, les requêtes SQL et les fonctions ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | x | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | x | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | x | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | x | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | x | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x ] Numéro ETU renseigné en tête de journal
- [ x] Journal placé dans `journal/seance-03/` du dépôt public
- [ x] Captures dans `journal/seance-03/captures/`
- [ x] Sources placées dans `seance-03/`, commits poussés
- [ x] Tag `seance-03` créé et poussé
