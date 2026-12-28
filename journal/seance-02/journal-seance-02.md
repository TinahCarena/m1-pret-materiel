# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU002704 |
| **Nom et prénom** |RALIDERA Tinah Carena |
| **Date** | 27/12/2026|
| **Durée réelle** | |
| **Dépôt public** |https://github.com/TinahCarena/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |bf3dab1 |
| **Système et version de PHP** | Windows, PHP 8.4.24|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | x | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | x | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | x | ☐ |
| Échappement et failles XSS | x | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 |Configuration PDO SQLite, creation schema sql et initialisation de la base de donnée | Comprendre et compléter les paramètres PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION et PDO::FETCH_ASSOC |Compréhension du rôle de chaque paramètre grâce à la documentation et aux explications |
| | 2 |Connexion a SQLite et affichage des equipemnts avec PHP | Petite confusion entre les méthodes fetch_assoc() et fetchAll() | Comprehension des méthodes PDO|
| | 3 | création formulaire de pret, affichage dynamique des équipements dispo, validation des champs, enregistrement du pret et mis a jour de létat de l'équipement| validation coté serveur, fonctionnement des transactions SQL |Utilisation beginTransaction(), tests des erreurs et vérification de l'enregistrement du pret |
| | 4 |Creation de la page detail d'equipement, affichage dynamique des informations et historique des prets, affichage conditionnel du bouton d'emprunt et redirection apres enregistrement | Recuperation de l'identifiant depuis l'url et affichage des prets associés à un equipement|Utilisation de $_GET, des requêtes préparées avec prepare() et execute(), de fetch() et fetchAll(), puis test de la redirection |
| | 5 |Factorisation code html dans inc/footer.php et inc/header.php, integration de ces fichiers dans les 4 pages index, liste, formulaire,detail (.php) | gérer le lien actif du menu à travers les fichiers inclus| puis utilisation de require pour intégrer les fichiers communs|
| | 6 |Tester des failles SQL injection et XSS correction de la recherche avec une requete préparée et protection de l'affichge des données | Comment provoquer l'affichage popup dans le navigateur| utiliser e() pour empecher l'execution du code javascript dans la page |
| | 7 | Creation tableau de bord avec affichage nombre d'equipementpar etat sous forme de carte statique|Pas de difficulté | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La 1ere execution crée la base de données et ajoute les 4 équipement. La 2eme execution supprime les anciennes données et recrée les tables et insere à nouveau (equipements)
PDO::ERRMODE_EXCEPTION detecte les erreurs sql et affiche une exeption
Le fichier sqlite n'est pas versionné car il généré automatiqument

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Les 2 affichent une valeur mais <?= ... ?> est une raccorcie de <?php echo ... ?>
(int) convertit une valeur en nombre entier

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : quand j'actualise avec F5 la page se recharge sans demander le formulaire et pas de 2e pret crée. Sans redirection le navigateur pourrait demander de renvoyer des données du formulaire qui pourrait entrainer l'enregistrement d'un doublon

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : avant la factorisation, plusieurs lignes ont été repetés dans les pages, celle de l'en tete html, menu navigation, pied de page et script bootstrap
La difference entre include et require : si un fichier n'existe pas, include affiche un avertissement et le script continu tandis que require provoque une erreur fatale et arrete l'execution du script
C'est fragile car si une variable est oubliée ou mal nommée cela provoque des erreurs et affichage incorrect

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non, une requete preparée protege contre les injections sql. et l'echappement html protege contre l'execution de code html ou js dans la page. Les 2 protections sont differentes

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide |Il y a des messages d'erreur pour ne nom, mail, et les dates obligatoires | oui|
| E-mail invalide |Message « Adresse e-mail invalide » s'affiche  | oui|
| Retour antérieur à la sortie | Le message « La date de retour ne peut pas être avant la date de sortie » s'affiche| oui|
| Prêt valide : prêt enregistré, état de l'équipement modifié |Le prêt est enregistré et le vidéoprojecteur VP-001 passe de Disponible à Prêté |oui |
| Actualisation (F5) après enregistrement | La page se recharge sans demander de renvoyer le formulaire. Aucun deuxième prêt n'est créé|oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |Le serveur affiche « L'équipement sélectionné n'est pas disponible ». Aucun nouveau prêt n'est enregistré | oui|

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
    $sql = "SELECT * FROM equipements
            WHERE designation LIKE '%$q%'
            ORDER BY reference";

    $equipements = $pdo->query($sql)->fetchAll();

- **Recherche normale** (valeur saisie et résultat) : j'ai recherché videoprojecteur, le resultat affiché est videoprojecteur VP-001

- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : La requete sql est modifiée par la valeur saisie. les 4 equipement apparaissent meme s'il ne correspond pas a la recherche. Cela explique qu'on ne peut pas entrer du code sql dans la recherche pour afficher tous les equipements, meme ce qui ne correspondent pas au mot recherché

- **Correction appliquée** (copiez la ligne de code) : 
    $stmt = $pdo->prepare(
        'SELECT * FROM equipements
        WHERE designation LIKE :recherche
        ORDER BY reference'
    );

    $stmt->execute([
        'recherche' => '%' . $q . '%'
    ]);

    $equipements = $stmt->fetchAll();

- **Résultat après correction** : apres avoir utilisé la requete prepare() et execute() , apres le test avec ' OR '1'='1 . Aucun equipements ne s'affiche et il y a le message Aucun équipement dans le tableau

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <td><?= $pret['emprunteur'] ?></td>

- **Valeur enregistrée** : <script>alert('XSS')</script>
- **Comportement observé dans la page** : un popup affiche XSS lors de la redirection vers la page detail de l'equipement

- **Explication** : le navigateur interprete la valeur enreigstrée comme code js au lieu d'afficher comme texte

- **Correction appliquée et résultat** : j'ai remplacé par e($pret['emprunteur']) et le texte est maintenant affiché sans executé le javascript et plus de popup ne s'affiche 

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 et 2
- **Essai seul avant le prompt** (durée, résultat) : j'avais quelques difficultés avec les methodes recuperation données et la connexion a saqlite
- **Prompt envoyé** : comment utiliser PDO pour se connecter a sqlite
- **Réponse retenue** (résumé) : explications dur pdo fetch()
- **Réponse rejetée ou modifiée**, avec la raison : pas de reponse rejeté , j'ai adapté le code a la structure du projet
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : execution du projet dans lenavigateur et verification de l'affichage des equipements
- **Apprentissage** (une phrase, avec vos mots) : j'ai compris l'utilisation PDO pour se connecter a sqlite et recuperer les données

### Échange n° 2

- **Partie / niveau** : Partie 6 injection sql et faille XSS
- **Essai seul avant le prompt** : j'ai testé la recherche et l'affichage mais j'avais pas compris pourquoi certaines saisies pouvaient modifier la requete sql ou affichage popup
- **Prompt envoyé** : explique moi comment tester une injection sql et une faille xss
- **Réponse retenue** : Utilisation des requete préparés avec prepare() , execute() pour eviter des injections sql et de htmlspecialchars() avec e() pour protéger l'affichage
- **Réponse rejetée ou modifiée** : j'ai appliqué les protections proposées et verifié leur fonctionnzmznt avec les memes valeurs de test
- **Vérification effectuée** : apres correction le test injection n'affichait plus tous les equipement. Apres le rajout de e() la popup xss ne s'affichait plus
- **Apprentissage** : J'ai compris que les requetes preparées protegent les requete sql 

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Aucune erreur php ou sql| | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D tableau de bord
- **Démarche suivie** : Ajout d'une requete SQL utilisant COUNT(*) et Group by etat pour compter les equipement selon leur etat. Affichage des resultats dans index.php
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** : etats avec 0 equipement ne sont pas affichés dans le tableau de bord

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

>GET recupere les données tandis que POST envoie les données au serveur
GET sert a lister les equipement dans la page liste.php
POST a inserer les informations dans un formulaire dans formulaire.php

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> une requete préparé est plus securiser et protege contre les injections sql

**3. Rôle de `htmlspecialchars`, et faille évitée**

> cela affiche le contenu comme texte au lieu d'interpréter comme code

**4. Pourquoi rediriger après un POST réussi ?**

> Pour afficher les données saisie vers la liste et eviter de creer un doublon

**5. Différence entre `include` et `require`**

> La difference entre include et require : si un fichier n'existe pas, include affiche un avertissement et le script continu tandis que require provoque une erreur fatale et arrete l'execution du script

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Repetition de code html entre les pages(tete, menu et pied de la page). Chaque page contient plusieurs element html et php + traitement des données dans un meme fichier

---


## 9. Bilan

- **Une notion maintenant claire** : requete sql avec PDO et utilité pour eviter des injections sql
- **Une notion encore floue** :gestion des transaction sql avec beginTransaction(), rollBack()
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. les gestions d'erreurs pourraient etre améliorer
  2. les pages contiennent beaucoup de code PHP et HTML dans le meme fichier
  3. certaines code pourraient etre factorisés pour éviter les repetitions
- **Question à poser en début de séance 3** : comment organiser le code php pour separer les requetes sql et affichage html

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | x | ☐ |
| Connexion et requêtes avec PDO | ☐ | x | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | x | ☐ |
| Échappement et failles XSS | ☐ | x | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
