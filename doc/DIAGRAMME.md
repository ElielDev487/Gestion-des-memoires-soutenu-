# 📐 DIAGRAMMES — Plateforme Mémoires
## Description textuelle pour réalisation dans un outil de modélisation

---

# 1. DIAGRAMME DES CAS D'UTILISATION

## Acteurs

- **DE** (Direction des Études)
- **Professeur**
- **Étudiant**

---

## Cas d'utilisation par acteur

### DE
- Se connecter / Se déconnecter
- Créer un compte étudiant (+ première inscription)
- Créer un compte professeur
- Passer un étudiant au statut diplômé (choisir niveau diplôme)
- Archiver un ancien mémoire (upload PDF + infos académiques)
- Consulter la liste des mémoires
- Gérer les filières (créer, supprimer)
- Gérer les niveaux (créer, supprimer)
- Gérer les centres (créer, supprimer)
- Gérer les années académiques (créer, supprimer)
- Consulter le catalogue des mémoires
- Liker un mémoire
- Commenter un mémoire
- Lire un mémoire (lecteur PDF sécurisé)

### Professeur
- Se connecter / Se déconnecter
- Consulter la liste de ses mémoires assignés
- Lire un mémoire soumis (lecteur PDF sécurisé)
- Valider un mémoire (publication directe)
- Refuser un mémoire
- Consulter le catalogue des mémoires publiés
- Liker un mémoire
- Commenter un mémoire

### Étudiant
- Se connecter / Se déconnecter
- Soumettre un mémoire (si diplômé et peut_soumettre = TRUE)
- Consulter le statut de son mémoire soumis
- Consulter le catalogue des mémoires publiés
- Lire un mémoire (lecteur PDF sécurisé)
- Liker un mémoire
- Commenter un mémoire

---

## Relations entre cas d'utilisation

- "Archiver un mémoire" <<include>> "Upload PDF sécurisé"
- "Soumettre un mémoire" <<include>> "Upload PDF sécurisé"
- "Valider un mémoire" <<include>> "Lire un mémoire"
- "Soumettre un mémoire" <<extend>> "Consulter statut mémoire"
- "Passer diplômé" <<extend>> "Soumettre un mémoire"
  (condition : l'étudiant doit être diplômé pour soumettre)

---

# 2. DIAGRAMME DE CLASSES (UML)

## Classes et méthodes

---

### Utilisateur (classe mère)
**Attributs**
- id_utilisateur : int
- email : string
- mot_de_passe : string
- role : enum {admin, de, professeur, etudiant}
- actif : boolean
- date_creation : datetime

**Méthodes**
- findByEmail(email: string) : Utilisateur
- create(data: array) : int
- getAll() : array
- getStats() : array

---

### DE (hérite de Utilisateur)
**Attributs**
- (hérite tous les attributs de Utilisateur)
- role = "de" (fixé)

**Méthodes**
- dashboard() : void
- créerCompteEtudiant(data: array) : void
- créerCompteProfesseur(data: array) : void
- archiverMémoire(data: array) : void

---

### Professeur (hérite de Utilisateur)
**Attributs**
- id_professeur : int
- nom : string
- prenom : string
- telephone : string
- specialite : string

**Méthodes**
- getAll() : array
- getAllWithEmail() : array
- getById(id: int) : Professeur
- getIdByUserId(id_utilisateur: int) : int
- create(data: array) : int
- search(q: string) : array
- isUsed(id: int) : boolean

---

### Etudiant (hérite de Utilisateur)
**Attributs**
- id_etudiant : int
- matricule : string
- nom : string
- prenom : string
- telephone : string

**Méthodes**
- getAll() : array
- getById(id: int) : Etudiant
- getByUserId(id_utilisateur: int) : Etudiant
- create(data: array) : int
- findByMatricule(matricule: string) : Etudiant
- search(q: string) : array

---

### Inscription
**Attributs**
- id_inscription : int
- type_etudiant : enum {simple, diplome}
- niveau_diplome : int (nullable)
- peut_soumettre : boolean

**Méthodes**
- create(data: array) : int
- createForEtudiant(...) : int
- diplomer(id_inscription: int, niveau_diplome: int) : boolean
- desactiverSoumission(id_inscription: int) : boolean
- getByEtudiant(id_etudiant: int) : Inscription

---

### Memoire
**Attributs**
- id_memoire : int
- titre : string
- theme : string
- resume : text (nullable)
- fichier_pdf : string
- date_soumission : datetime
- date_publication : datetime (nullable)
- statut : enum {en_attente, refuse, publie}
- auteur_nom : string
- auteur_prenom : string
- directeur_nom : string (nullable)

**Méthodes**
- archiver(data: array) : int
- soumettre(data: array) : int
- getById(id: int) : Memoire
- getAllForDE() : array
- getAllPublies(filtres: array, limit: int, offset: int) : array
- countPublies(filtres: array) : int
- getByInscription(id_inscription: int) : Memoire
- getByProfesseur(id_professeur: int, statut: string) : array
- valider(id: int) : boolean
- refuser(id: int) : boolean
- delete(id: int) : boolean

---

### Like
**Attributs**
- id_like : int

**Méthodes**
- toggle(id_memoire: int, id_utilisateur: int) : boolean
- countByMemoire(id_memoire: int) : int
- countByUser(id_utilisateur: int) : int
- hasLiked(id_memoire: int, id_utilisateur: int) : boolean
- getByMemoire(id_memoire: int) : array

---

### Commentaire
**Attributs**
- id_commentaire : int
- contenu : text
- date_commentaire : datetime

**Méthodes**
- ajouter(data: array) : int
- getByMemoire(id_memoire: int) : array
- getById(id: int) : Commentaire
- countByMemoire(id_memoire: int) : int
- countByUser(id_utilisateur: int) : int
- delete(id: int) : boolean

---

### Filiere
**Attributs**
- id_filiere : int
- nom_filiere : string

**Méthodes**
- getAll() : array
- getById(id: int) : Filiere
- create(nom: string) : int
- update(id: int, nom: string) : boolean
- delete(id: int) : boolean
- existsByNom(nom: string) : boolean
- isUsed(id: int) : boolean

---

### Niveau
**Attributs**
- id_niveau : int
- libelle : string

**Méthodes**
- (identiques à Filiere avec libelle au lieu de nom)

---

### Centre
**Attributs**
- id_centre : int
- nom_centre : string

**Méthodes**
- (identiques à Filiere avec nom_centre)

---

### AnneeAcademique
**Attributs**
- id_annee_academique : int
- libelle : string

**Méthodes**
- (identiques à Filiere avec libelle)

---

## Relations entre classes

### Héritage
- DE --|> Utilisateur
- Professeur --|> Utilisateur
- Etudiant --|> Utilisateur

### Associations

**Utilisateur — Etudiant**
- Un Utilisateur (role=etudiant) est associé à exactement un Etudiant
- Cardinalité : Utilisateur 1 ------ 1 Etudiant

**Utilisateur — Professeur**
- Un Utilisateur (role=professeur) est associé à exactement un Professeur
- Cardinalité : Utilisateur 1 ------ 0..1 Professeur

**Etudiant — Inscription**
- Un Etudiant peut avoir une ou plusieurs Inscriptions
- Cardinalité : Etudiant 1 ------ 1..* Inscription
- (Phase 1 : une seule inscription par étudiant — Phase 2 : plusieurs)

**Inscription — Memoire**
- Une Inscription peut avoir zéro ou un Mémoire soumis
- Cardinalité : Inscription 1 ------ 0..1 Memoire

**Professeur — Memoire**
- Un Professeur peut diriger plusieurs Mémoires
- Un Mémoire a zéro ou un Professeur directeur
- Cardinalité : Professeur 1 ------ 0..* Memoire

**Inscription — Filiere**
- Cardinalité : Inscription 1 ------ 1 Filiere
  (via id_filiere)

**Inscription — Niveau**
- Cardinalité : Inscription 1 ------ 1 Niveau
  (via id_niveau pour inscription, via niveau_diplome pour diplôme)

**Inscription — Centre**
- Cardinalité : Inscription 1 ------ 1 Centre

**Inscription — AnneeAcademique**
- Cardinalité : Inscription 1 ------ 1 AnneeAcademique

**Memoire — Filiere** (pour les mémoires archivés)
- Cardinalité : Memoire 0..* ------ 0..1 Filiere
  (via id_filiere_archive — nullable)

**Memoire — Niveau** (pour les mémoires archivés)
- Cardinalité : Memoire 0..* ------ 0..1 Niveau
  (via id_niveau_archive — nullable)

**Memoire — Centre** (pour les mémoires archivés)
- Cardinalité : Memoire 0..* ------ 0..1 Centre
  (via id_centre_archive — nullable)

**Memoire — AnneeAcademique** (pour les mémoires archivés)
- Cardinalité : Memoire 0..* ------ 0..1 AnneeAcademique
  (via id_annee_archive — nullable)

### Tables d'association

**like_memoire** (table d'association entre Utilisateur et Memoire)
- Attributs : id_like, id_memoire, id_utilisateur
- Contrainte UNIQUE(id_memoire, id_utilisateur)
- Cardinalité : Utilisateur 0..* -------- 0..* Memoire
- Signification : un utilisateur peut liker plusieurs mémoires,
  un mémoire peut être liké par plusieurs utilisateurs
  mais un utilisateur ne peut liker un mémoire qu'une seule fois

**commentaire_memoire** (table d'association entre Utilisateur et Memoire)
- Attributs : id_commentaire, contenu, date_commentaire,
              id_memoire, id_utilisateur
- Cardinalité : Utilisateur 0..* -------- 0..* Memoire
- Signification : un utilisateur peut commenter plusieurs mémoires,
  un mémoire peut avoir plusieurs commentaires

---

# 3. MCD (Modèle Conceptuel de Données)

## Entités et attributs

### UTILISATEUR
- #id_utilisateur
- email
- mot_de_passe
- role
- actif
- date_creation

### ETUDIANT
- #id_etudiant
- matricule
- nom
- prenom
- telephone

### PROFESSEUR
- #id_professeur
- nom
- prenom
- telephone
- specialite

### INSCRIPTION
- #id_inscription
- type_etudiant
- niveau_diplome (nullable)
- peut_soumettre

### MEMOIRE
- #id_memoire
- titre
- theme
- resume
- fichier_pdf
- date_soumission
- date_publication
- statut
- auteur_nom
- auteur_prenom
- directeur_nom (nullable)

### FILIERE
- #id_filiere
- nom_filiere

### NIVEAU
- #id_niveau
- libelle

### CENTRE
- #id_centre
- nom_centre

### ANNEE_ACADEMIQUE
- #id_annee_academique
- libelle

---

## Relations (MCD)

### POSSEDE
- Entre UTILISATEUR et ETUDIANT
- UTILISATEUR (1,1) ----POSSEDE---- (1,1) ETUDIANT
- Un utilisateur possède exactement un profil étudiant
  et un étudiant est lié à exactement un utilisateur

### DIRIGE_PROF
- Entre UTILISATEUR et PROFESSEUR
- UTILISATEUR (1,1) ----DIRIGE_PROF---- (0,1) PROFESSEUR
- Un utilisateur peut avoir un profil professeur (optionnel)

### INSCRIT
- Entre ETUDIANT et INSCRIPTION
- ETUDIANT (1,1) ----INSCRIT---- (1,n) INSCRIPTION
- Un étudiant est lié à au moins une inscription

### APPARTIENT_FILIERE
- Entre INSCRIPTION et FILIERE
- INSCRIPTION (1,n) ----APPARTIENT_FILIERE---- (1,1) FILIERE

### APPARTIENT_NIVEAU
- Entre INSCRIPTION et NIVEAU (niveau d'inscription)
- INSCRIPTION (1,n) ----APPARTIENT_NIVEAU---- (1,1) NIVEAU
- Note : l'inscription a aussi un attribut niveau_diplome
  qui référence également NIVEAU (relation optionnelle)

### APPARTIENT_CENTRE
- Entre INSCRIPTION et CENTRE
- INSCRIPTION (1,n) ----APPARTIENT_CENTRE---- (1,1) CENTRE

### APPARTIENT_ANNEE
- Entre INSCRIPTION et ANNEE_ACADEMIQUE
- INSCRIPTION (1,n) ----APPARTIENT_ANNEE---- (1,1) ANNEE_ACADEMIQUE

### SOUMET
- Entre INSCRIPTION et MEMOIRE
- INSCRIPTION (1,1) ----SOUMET---- (0,1) MEMOIRE
- Une inscription peut produire au plus un mémoire soumis

### DIRIGE_MEMOIRE
- Entre PROFESSEUR et MEMOIRE
- PROFESSEUR (0,1) ----DIRIGE_MEMOIRE---- (0,n) MEMOIRE
- Un professeur peut diriger plusieurs mémoires
  Un mémoire peut ne pas avoir de professeur (optionnel)

### ARCHIVE_FILIERE
- Entre MEMOIRE et FILIERE (pour les mémoires archivés)
- MEMOIRE (0,n) ----ARCHIVE_FILIERE---- (0,1) FILIERE
- Relation optionnelle : uniquement pour les mémoires archivés par le DE

### ARCHIVE_NIVEAU
- Entre MEMOIRE et NIVEAU (pour les mémoires archivés)
- MEMOIRE (0,n) ----ARCHIVE_NIVEAU---- (0,1) NIVEAU

### ARCHIVE_CENTRE
- Entre MEMOIRE et CENTRE (pour les mémoires archivés)
- MEMOIRE (0,n) ----ARCHIVE_CENTRE---- (0,1) CENTRE

### ARCHIVE_ANNEE
- Entre MEMOIRE et ANNEE_ACADEMIQUE (pour les mémoires archivés)
- MEMOIRE (0,n) ----ARCHIVE_ANNEE---- (0,1) ANNEE_ACADEMIQUE

### AIME (table d'association)
- Entre UTILISATEUR et MEMOIRE
- UTILISATEUR (0,n) ----AIME---- (0,n) MEMOIRE
- Attribut de la relation : (aucun, contrainte unicité implicite)
- Un utilisateur ne peut aimer un mémoire qu'une seule fois

### COMMENTE (table d'association)
- Entre UTILISATEUR et MEMOIRE
- UTILISATEUR (0,n) ----COMMENTE---- (0,n) MEMOIRE
- Attributs de la relation : contenu, date_commentaire

---

## Notes importantes pour la réalisation

### Héritage dans le MCD/UML
La relation entre UTILISATEUR et {ETUDIANT, PROFESSEUR} représente
un héritage par délégation (pas de table unique) :
- La table `utilisateur` gère l'authentification (email + mdp + role)
- Les tables `etudiant` et `professeur` gèrent les données métier
- Lien via `id_utilisateur` (FK unique dans etudiant et professeur)

### Double relation MEMOIRE — FILIERE/NIVEAU/CENTRE/ANNEE
Un mémoire peut être lié aux référentiels de deux façons :
1. Via INSCRIPTION (mémoires soumis par étudiant)
   → les infos académiques sont portées par l'inscription
2. Via les champs *_archive (mémoires archivés par le DE)
   → les infos académiques sont directement sur le mémoire
Cette dualité est une décision de conception pour permettre
l'archivage d'anciens mémoires sans créer d'inscription fictive.

### Table d'association AIME
Contrainte UNIQUE(id_memoire, id_utilisateur) — empêche
les doubles likes. C'est une association pure sans attribut propre.

### Table d'association COMMENTE
Association avec attributs (contenu + date) — devient une entité
associative dans le MCD strict.