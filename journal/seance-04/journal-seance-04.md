# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU002704 |
| **Nom et prénom** | RALIDERA Tinah Carena |
| **Date** | 31/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/TinahCarena/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** |9ca0697 |
| **Système et version de PHP** | Windows, PHP 8.4.24 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | x | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | x | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | x | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | x | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | x | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Creation de la classe database et du modele Equipement avec les methodes de recherche, de récupération et de vérification des équipements | difference entre le type de retour array\|false dans le tp et ?array dans mon code | Comprehension de la difference et utilisation de ?array avec return $equipement ?: null; |
| | 2 | Creation de l'autoloader, deplacement de config.php et test du charment automatique | erreur chemin config lors test init.php | |
| | 3 | Creation des classes Request, router et Controller , mis en place des routes et des controleurs. Deplacement des vues dans app/Views/ et verification fonctionnement des differentes pages| Avertissement concernant la variable $code dans page d'erreur 404 | transmission des variable code et message depuis erreur() du controleir de base vers vue |
| | 4 | Creation du fichier tests/modeles.php et executions des 11 tests sur les models | avertissement lors de la suppression de la base temporaire | Fermeture de la connexion PDOavant la suppression du fichier |
| | 5 | Ajout de la regle de 14 jours , ajout d'un test et verification des dependances | | |
| | 6 | Création d'une API pour afficher les équipements au format JSON | Pas de difficulté | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static permet d'appeler une methode directement avec le nom de la classe sans creer un objet
La connexion est conservée dans une propriété statique pour eviter de creer plusieurs connexions de base de données
 `self::` pour acceder au methodes/propiété statiques de la classe
 `$this->` acceder aux methodes/propriétés d'un objet

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle automatiquement quand une classe qui n'a encore été chargé
Si le nom du fichier ne correspond pas au nom de la classe PHP ne trouve pas la classe et affiche une erreur

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : Elle est publique pour etre appelé dans les autres classes. Regrouper la validation dans le modèle evite de repeter le code et simplifie les controleurs

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les pages, formulaires et routes ne pas testés car les tests verifient uniquement les models sans navigateur

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : La regle des 14jours a demandé de modifier 2 fichiers: app/Models/Pret.php et tests/modeles.php
En seance 2 il a fallu modifier plusieurs pages. en MVC la regle est centralisée dans le model donc la modification est plus simple
---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 12 verifications, 12 reussies | oui |
| `grep -rn "Database" app/Controllers app/Views` |Pas de resultat | oui |
| `grep -rnE "echo|<html|<div" app/Models` | aucun resultat| oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | aucun resultat | oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | les 4 codes verifiés | oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : limite 14j dans Pret.php et test dans tests/modeles.php
- **Même modification dans la séance 2 : fichiers concernés** : il a fallu modifier plusieurs pages contenant la logique du pret
- **Conclusion sur la séparation des responsabilités** :
MVC facilite les modifications grace a la separation des responsabilités
---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 5 niveau 2
- **Essai seul avant le prompt (durée, résultat)** : j'ai ajouté la regle des 14 jours
- **Prompt envoyé** : Comment ajouter et tester la regle des 14 jours
- **Réponse retenue (résumé)** : Ajouter la regle dans Pret.php et un test dans tests/modeles.php
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : Vérification de la syntaxe, 12 tests réussis et trois audits sans résultat.
- **Apprentissage (une phrase, avec vos mots)** : les regles de gestion doivent etres placés dans le modele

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

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
|  | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : Defi C
- **Démarche suivie** : Ajout de la méthode json() dans Controller, création de la méthode api() dans EquipementController et ajout de la route /api/equipements
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** : L'API affiche uniquement la liste des équipements. Les autres fonctionnalités ne sont pas encore disponibles dans cette API

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> modele : communique avec la base de donnée
la vue : affiche information a l'utilisateur
controleur : appele le modele et choisit la vue a afficher

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> le modele ne contient pas d'html
la vue n'accede pas directement a la base de donnée

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> 

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> pour verifier que les données fonctionnent sans ouvrir le navigateur

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> statis : s'appelle directement avec le nom de la base
instance : s'appelle avec un objet 

**6. Deux limites de ce MVC fait maison**

> Il faut ecrire soi meme le routeur et autres fonctionnalités
Il offre moins de fonctionnalités qu'un framework 

---

## 9. Bilan

- **Une notion maintenant claire** : le role du modele, vue, controleur
- **Une notion encore floue** : fonctionnement du chargeur automatique
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :echo json_encode($donnees, JSON_UNESCAPED_UNICODE); — fichier app/Core/Controller.php
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. routage des url
  2. lecture des requetes HTTP
  3. rendu des vues
- **Question à poser en début de séance 5** : comment eviter d'ecrire soi meme ces donctionnalités

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | x | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | x | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | x | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | x | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | x | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
