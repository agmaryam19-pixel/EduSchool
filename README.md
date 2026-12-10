# 🎓 EduSchool – Gestion Scolaire

**EduSchool** est une application web de gestion scolaire développée avec Laravel. Elle permet de centraliser et de simplifier la gestion administrative et pédagogique d'un établissement scolaire.

## ✨ Fonctionnalités principales

### 👨‍💼 Administration
- Tableau de bord avec statistiques.
- Gestion des élèves et des professeurs.
- Gestion des classes et des matières.
- Gestion des notes et des absences.
- Gestion des emplois du temps.
- Suivi des messages de contact.
- Recherche et suivi des activités.

### 👨‍🎓 Espace Élève
- Consultation du tableau de bord.
- Consultation des notes.
- Suivi des absences.
- Consultation de l'emploi du temps.
- Réception des notifications.

### 👩‍🏫 Espace Professeur
- Consultation des classes.
- Gestion des notes.
- Suivi des absences des élèves.
- Consultation des emplois du temps.

### 🔐 Authentification
- Connexion sécurisée.
- Gestion des rôles et des accès.
- Protection des espaces selon le type d'utilisateur.

## 🛠️ Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP | Langage backend |
| Laravel | Framework backend |
| MySQL | Base de données |
| Blade | Templates |
| HTML5 / CSS3 | Structure et design |
| JavaScript | Interactivité |
| Tailwind CSS | Mise en forme |
| Vite | Compilation des ressources |
| Git / GitHub | Gestion de versions |

## ⚙️ Installation

### 1. Cloner le projet

```bash
git clone https://github.com/agmaryam19-pixel/EduSchool.git
```

### 2. Accéder au dossier

```bash
cd EduSchool
```

### 3. Installer les dépendances PHP

```bash
composer install
```

### 4. Installer les dépendances JavaScript

```bash
npm install
```

### 5. Configurer l'environnement

```bash
copy .env.example .env
```

Configurer les paramètres de connexion à MySQL dans le fichier `.env`.

### 6. Générer la clé de l'application

```bash
php artisan key:generate
```

### 7. Créer la base de données

Créer une base de données MySQL, puis exécuter :

```bash
php artisan migrate --seed
```

### 8. Lancer le projet

```bash
npm run build
php artisan serve
```

Ouvrir ensuite :

`http://127.0.0.1:8000`

## 👩‍💻 Développé par

**Maryem Aguerni**

Développeuse Web Junior

- GitHub : [agmaryam19-pixel](https://github.com/agmaryam19-pixel)
- Projet : [EduSchool](https://github.com/agmaryam19-pixel/EduSchool)

---

*EduSchool – Une solution numérique pour faciliter la gestion scolaire.*