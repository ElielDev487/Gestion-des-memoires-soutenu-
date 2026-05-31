# 📋 EVOLUTION DU PROJET — Plateforme Mémoires

---

## STRATÉGIE DE COMMITS

- **1 commit feat = 1 fonctionnalité complète livrée**
- Chaque dev travaille sur sa branche et Eliel merge sur main
- Format : `feat(scope): description`
- Les fix ne comptent pas : `fix(scope): description`
- **Objectif : 18 commits feat minimum**

---

## 📋 PHASES DU PROJET

### **PHASE 1 : Archivage et Consultation ✅ TERMINÉE**
Rendre accessible le catalogue des anciens mémoires archivés par le DE.

1. ✅ **feat: initialisation** — Infrastructure MVC + BD
2. ✅ **feat: authentification** — Login + layouts + dashboard admin
3. ✅ **feat(admin)** — Dashboard stats + liste utilisateurs
4. ✅ **feat(archivage)** — Archivage anciens mémoires + upload PDF sécurisé
5. ✅ **feat(catalogue)** — Liste + recherche + filtres + détail + likes + commentaires
6. ✅ **feat(pdf-securise)** — Lecteur PDF.js + proxy PHP + blocage copie
7. ✅ **feat(referentiel)** — Filières, niveaux, centres, années académiques
8. ✅ **feat(gestion-etudiants)** — Création + inscription + passage diplômé + dashboard étudiant
9. ✅ **feat(gestion-professeurs)** — Création + liste professeurs

### **PHASE 2 : Soumission Étudiante (En cours)**
Permettre aux étudiants diplômés de soumettre leurs mémoires.

10. ➜ **feat(soumission-etudiant)** — Formulaire + stockage + attente validation
11. ➜ **feat(validation-professeur)** — Dashboard prof + validation/refus
12. ➜ **feat(tests)** — PHPUnit tests complets

---

## 🧑‍💻 ELIEL — 5 commits feat

---

### ✅ feat: initialisation du projet
**Hash** : `d05c3f28336265b60620ec8bc1d3e610c70df2b3`
**Date** : 26 Mai 2026
**Statut** : ✅ LIVRÉ

#### Fichiers
- `setup.py`, `ARCHITECTURE.md`, `REPARTITION.md`
- `core/` — Router, Database, Session, Auth
- `config/` — config.php, routes.php
- `public/index.php` + `.htaccess`
- `database/schema.sql` + `seeds.sql`
- `composer.json` + `phpunit.xml`

---

### ✅ feat: authentification + layout principal + dashboard admin
**Hash** : `ae76fc7f0469f4adb5d74efb93da067ea86ea7a5`
**Date** : 27 Mai 2026
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/controllers/AuthController.php`
- `app/models/Utilisateur.php`
- `app/views/layouts/main.php` + `auth.php`
- `app/views/auth/login.php`
- `app/views/shared/sidebar.php` + `topbar.php` + `flash.php`
- `app/views/admin/dashboard.php`
- `public/assets/css/main.css`
- `public/assets/js/main.js`

---

### ✅ feat(admin): dashboard stats globales + liste utilisateurs
**Hash** : `da1c9b44dbdb8df6a8f0ca6f6e6c878c4a262947`
**Date** : 27 Mai 2026
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/controllers/AdminController.php`
- `app/views/admin/utilisateurs.php`
- `app/models/Utilisateur.php` — ajout `getAll()`

---

### ✅ feat(archivage): archivage anciens mémoires + upload PDF sécurisé
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/controllers/MemoireController.php`
- `app/controllers/ProfesseurController.php` — search()
- `app/controllers/ReferentielController.php`
- `app/models/Memoire.php`
- `app/models/Professeur.php`
- `app/models/Filiere.php` + `Niveau.php` + `Centre.php` + `AnneeAcademique.php`
- `app/views/memoires/archiver.php`
- `app/views/memoires/liste_de.php`
- `public/assets/js/main.js` — autocomplete professeur
- `database/schema.sql` — id_professeur NULL + directeur_nom

---

### ✅ feat(catalogue): liste + recherche + filtres + détail + likes + commentaires
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/controllers/CatalogueController.php`
- `app/controllers/LikeController.php`
- `app/controllers/CommentaireController.php`
- `app/models/Memoire.php` — countPublies(), getAllPublies() paginé
- `app/models/Like.php`
- `app/models/Commentaire.php`
- `app/views/catalogue/index.php`
- `app/views/catalogue/detail.php`
- `public/assets/js/main.js` — AJAX likes + commentaires

---

### ✅ feat(pdf-securise): lecteur PDF.js + proxy PHP + blocage copie/impression
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/controllers/PdfController.php`
- `app/views/layouts/pdf.php`
- `public/assets/js/pdfviewer.js`
- `public/assets/css/pdf.css`

---

## 👩‍💻 HIDAYATH — 4 commits feat

---

### ✅ feat(referentiel): gestion filières, niveaux, centres, années
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/controllers/ReferentielController.php` — CRUD complet
- `app/models/Filiere.php` + `Niveau.php` + `Centre.php` + `AnneeAcademique.php`

---

### ✅ feat(gestion-etudiants): création + inscription + passage diplômé
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/controllers/EtudiantController.php`
- `app/models/Etudiant.php`
- `app/models/Inscription.php`
- `app/views/etudiants/liste.php`
- `app/views/etudiants/modal_diplome.php`

---

### ✅ feat(gestion-professeurs): création + liste professeurs
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/controllers/ProfesseurController.php` — liste(), creer()
- `app/models/Professeur.php` — getAll(), getAllWithEmail(), create()
- `app/views/professeurs/liste.php`

---

### ⏳ feat(tests): PHPUnit — tests complets
**Hash** : *(à remplir)*
**Statut** : À faire

#### Fichiers
- `tests/Unit/AuthTest.php`
- `tests/Unit/ValidatorTest.php`
- `tests/Feature/AuthLoginTest.php`
- `tests/Feature/EtudiantTest.php`
- `tests/Feature/MemoireArchivageTest.php`
- `tests/Feature/CatalogueTest.php`

---

## 🎨 FADEL — 3 commits feat

---

### ✅ feat(ui-memoire-archivage): vues archivage DE + liste mémoires
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/views/memoires/archiver.php`
- `app/views/memoires/liste_de.php`

---

### ✅ feat(ui-catalogue): vues catalogue + détail + filtres + pagination
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/views/catalogue/index.php`
- `app/views/catalogue/detail.php`

---

### ⏳ feat(ui-interactions): AJAX likes + commentaires
**Hash** : *(à remplir)*
**Statut** : À faire

#### Fichiers
- `public/assets/js/main.js` — AJAX likes + commentaires

---

## 👩‍🎨 PRINCESSE — 3 commits feat

---

### ✅ feat(ui-gestion-etudiants): liste + création + modale diplôme
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/views/etudiants/liste.php`
- `app/views/etudiants/modal_diplome.php`

---

### ✅ feat(ui-dashboards): dashboard DE + liste professeurs + erreurs
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/views/de/dashboard.php`
- `app/views/professeurs/liste.php`
- `app/views/shared/403.php`
- `app/views/shared/404.php`

---

### ⏳ feat(ui-professeur): dashboard + validation mémoires
**Hash** : *(à remplir)*
**Statut** : À faire (Phase 2)

#### Fichiers
- `app/views/professeurs/dashboard.php`
- `app/views/professeurs/validation.php`

---

## 👨‍🎨 STEEVE — 3 commits feat

---

### ✅ feat(ui-referentiel): vue filières + niveaux + centres + années
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/views/referentiel/index.php`

---

### ✅ feat(ui-etudiant): dashboard étudiant
**Hash** : *(à remplir)*
**Date** : *(à remplir)*
**Statut** : ✅ LIVRÉ

#### Fichiers
- `app/views/etudiant/dashboard.php`

---

### ⏳ feat(ui-pdf-validation): layout PDF + validation professeur
**Hash** : *(à remplir)*
**Statut** : À faire (Phase 2)

#### Fichiers
- `app/views/layouts/pdf.php`
- `app/views/professeurs/validation.php`
- `app/views/memoires/liste_prof.php`
- `app/views/etudiant/mon_memoire.php`
- `app/views/memoires/soumettre.php`

---

## 📊 RÉCAPITULATIF

| Dev | Commits feat | Livrés | Restants |
|-----|-------------|--------|----------|
| Eliel | 5 | 5 | 0 ✅ |
| Hidayath | 4 | 3 | 1 |
| Fadel | 3 | 2 | 1 |
| Princesse | 3 | 2 | 1 |
| Steeve | 3 | 2 | 1 |
| **Total** | **18** | **14** | **4** |

---

## 🗺️ ÉTAT ACTUEL — Ce qui fonctionne

### ✅ Fonctionnel
- Connexion / déconnexion tous rôles
- Dashboard Admin — stats + liste utilisateurs
- Dashboard DE — stats + actions rapides
- Dashboard Étudiant — statut mémoire + catalogue
- Archivage mémoires par le DE (upload PDF sécurisé)
- Catalogue — liste, recherche avancée, filtres, pagination
- Page détail mémoire — likes + commentaires AJAX
- Lecteur PDF sécurisé (PDF.js, blocage copie/impression)
- Gestion étudiants — création + inscription + passage diplômé
- Gestion professeurs — création + liste
- Référentiel — filières, niveaux, centres, années
- Pages 403 + 404

### ⏳ Phase 2 — Reste à faire
- Soumission mémoire par l'étudiant diplômé
- Dashboard professeur + validation/refus mémoires
- Mon mémoire (étudiant)
- Tests PHPUnit