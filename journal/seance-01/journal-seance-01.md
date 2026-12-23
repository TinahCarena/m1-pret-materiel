# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |ETU002704 |
| **Nom et prénom** | RALIDERA Tinah Carena|
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/TinahCarena/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |216e00f |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | x | ☐ |
| Formulaire HTML | ☐ | ☐ | x | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | x | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | x | ☐ |
| Tests responsive | ☐ | x | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|21:00 | 1 | Creation page liste.html | Pas trop de difficulté , juste je comprends pas meta view port| je me suis documenté |
| | 2 | Compléter page formulaire | pas de difficulté | |
| | 3 | Utilisation bootstrap dans les 2 page formulaire et liste| l'utilisation des class bootstrap, comprendre le rôle des classes Bootstrap, rendre le menu adaptable aux petits écrans. | Consulter la documentation Bootstrap, utiliser navbar-expand-lg et le bouton navbar-toggler|
| | 4 | Capture d'ecran responsive| | |
| | 5 | Création de la page detail.html, affichage des informations de l'équipement, ajout du statut, du bouton d'emprunt et du tableau d'historique| Comprendre comment organiser et utiliser les classes Bootstrap pour le badge et le bouton| Suivre les exemples HTML et utiliser les classes badge bg-success, btn btn-primary et table table-striped|
| | 6 | Personnalisation du thème Bootstrap avec les couleurs de la charte ITU| Les variables Bootstrap ne changeaient pas directement | Ajout de variables CSS et personnalisation de .btn-primary dans style.css |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport indique au navigateur comment dimensionner et mettre a l'échelle la zone visible d'une page web
            thead contient ligne des colonnes et tbody contient ligne des données du tableau

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id identifie element html et name definit le nom de donné
            c'est le name que PHP utilisera

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Le menu se replie en dessous de 992 px et aa classe navbar-expand-lg contrôle ce comportement

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 – Niveau 1
- **Essai seul avant le prompt** (durée, résultat) : J'ai essayé de créer la page liste.html en suivant les consignes du TP mais je ne comprenais pas trop le rôle de meta viewport
- **Prompt envoyé** : À quoi sert la balise meta viewport
- **Réponse retenue** (résumé) : indique au navigateur comment ajuster les dimensions et l'échelle d'une page web à la taille de l'écran de l'appareil par exmple mobile
- **Réponse rejetée ou modifiée**, avec la raison :Aucune réponse complètement rejetée. J'ai adapté les explications à mon propre code
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : verification affichage html
- **Apprentissage** (une phrase, avec vos mots) : J'ai compris que meta viewport permet d'adapter l'affichage aux écrans

### Échange n° 2

- **Partie / niveau** : Partie 6 – Niveau 3
- **Essai seul avant le prompt** : J'ai essayé de modifier les couleurs Bootstrap dans style.css avec les variables CSS mais ca n'a pas changé
- **Prompt envoyé** : Aide-moi à personnaliser Bootstrap avec les couleurs de la charte ITU : bleu #222E76 et vert #76B729. Pourquoi mon bouton btn-primary ne change-t-il pas de couleur ?
- **Réponse retenue** : Les variables CSS pour définir les couleurs principales et la personnalisation de .btn-primary avec les variables propres au bouton Bootstrap.
- **Réponse rejetée ou modifiée** : La première modification des variables ne suffisait pas pour le bouton. J'ai donc ajouté des règles CSS spécifiques à .btn-primary.
- **Vérification effectuée** :Actualisation de formulaire.html et vérification de la nouvelle couleur du bouton
- **Apprentissage** : J'ai compris que certaines classes Bootstrap utilisent leurs propres variables CSS et parfois il faut les personnaliser 

### Échange n° 3

-  **Partie / niveau** : Partie 3 – Niveau 2
- **Essai seul avant le prompt** : J'ai essayé de créer une barre de navigation responsive avec Bootstrap, mais je ne comprenais pas bien le rôle de certains attributs et classes.
- **Prompt envoyé** : Explique-moi le rôle de navbar-toggler, data-bs-toggle="collapse", data-bs-target="#menu" et navbar-toggler-icon dans une barre de navigation bootstrap.
-**Réponse retenue** : navbar-toggler définit le bouton du menu, data-bs-toggle="collapse" permet d'afficher ou masquer le menu, data-bs-target="#menu" indique l'élément concerné et navbar-toggler-icon affiche l'icône.
-  **Réponse rejetée ou modifiée** : Aucune réponse rejetée.
-**Vérification effectuée**: J'ai testé le bouton de navigation sur un petit écran pour vérifier que le menu s'ouvre et se ferme.
- **Vérification effectuée** : J'ai compris le rôle de plusieurs classes et attributs bootstrap utilisés pour rendre la navigation responsive avec vérificattion

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Le bouton btn-primary ne prenait pas la couleur bleue ITU| Les variables CSS seules ne modifiaient pas directement le bouton Bootstrap | ajout des règles CSS spécifiques à .btn-primary dans style.css| Vérifier les propriétés CSS utilisées par les composants Bootstrap|

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : J’ai défini le bleu #222E76 et le vert #76B729 dans style.css
J’ai personnalisé le bouton .btn-primary pour appliquer bleu ITU
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :Les variables CSS seules ne suffisaient pas pour modifier la couleur du bouton. Ajout regle Css

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> footer : gere le pied de la page, h1 a h6 : organisation des titres/sous-titre, header: presente l'en tete de la page, main: contenu de la page 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Lors du clique sur label, le curseur se deplace sur le champ correspondant

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> container : a largeur max fixe et container fluid occupe 100% largeur de l'ecran

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> C'est style css qui est priorité

**6. Intérêt et coût d'un framework CSS**

> Permet de faire les taches plus rapide lors des créations page, responsive
    son coût c'est d'apprendre les classes

---

## 7. Bilan

- **Une notion maintenant claire** : role de chaque balise et structure des differents elements d'une page html
- **Une notion encore floue** : utilisation de cretaines class bootstrap (exemple : navbar-toggler-icon)
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : cette partie 
    <button class="navbar-toggler" type="button"
      data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
     dans le fichier detail.html par exemple, car Je ne comprends pas encore bien le rôle des attributs data-bs-toggle et data-bs-target 
- **Part du travail assistée par l'IA** (estimation en %) : 20%
- **Question à poser en début de séance 2** : comment recuperer et traiter les données envoyées depuis html en php avec methode post?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | 3 | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | 4 |
| CSS (sélecteurs, boîte, priorité) | ☐ | 2 | ☐ | ☐ |
| Grille Bootstrap | ☐ | 2 | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | 3 | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
