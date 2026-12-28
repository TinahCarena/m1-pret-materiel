# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU002704 |
| **Nom et prénom** |RALIDERA Tinah Carena |
| **Date** | 27/12/2026|
| **Durée réelle** | |
| **Dépôt public** |https://github.com/TinahCarena/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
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
| | 6 | | | |
| | 7 | | | |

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
La difference entre include et require : si un fichier n'existe pas, include affiche un avertyissement et le script continu tandis que require provoque une erreur fatale et arrete l'execution du script
C'est fragile car si une variable est oubliée ou mal nommée cela provoque des erreurs et affichage incorrect

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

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
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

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
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
