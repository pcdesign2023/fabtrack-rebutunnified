# Système de Sauvegarde de Base de Données

## Description
Ce système permet aux administrateurs de créer, gérer et télécharger des sauvegardes de la base de données MySQL.

## Fonctionnalités

### 1. Création de Sauvegardes
- **Accès** : Administration > Sauvegardes > Créer une Sauvegarde
- **Permissions** : Administrateur uniquement
- **Format** : Fichier SQL (.sql)
- **Emplacement** : `storage/app/backups/`
- **Nommage** : `backup_YYYY-MM-DD_HH-mm-ss.sql`

### 2. Gestion des Sauvegardes
- **Liste** : Affichage de toutes les sauvegardes avec informations détaillées
- **Téléchargement** : Téléchargement direct des fichiers de sauvegarde
- **Suppression** : Suppression des sauvegardes (fichier + enregistrement BDD)
- **Statut** : Vérification de l'existence des fichiers

### 3. Informations Stockées
- Nom du fichier
- Chemin complet du fichier
- Taille du fichier (avec formatage automatique)
- Description optionnelle
- Utilisateur créateur
- Date de création

## Prérequis Système

### 1. MySQL/MariaDB
- `mysqldump` doit être installé et accessible
- L'utilisateur MySQL doit avoir les permissions :
  - `SELECT` sur toutes les tables
  - `SHOW VIEW` pour les vues
  - `TRIGGER` pour les triggers
  - `LOCK TABLES` pour les verrous

### 2. Permissions Serveur
- Écriture dans `storage/app/backups/`
- Exécution de commandes système (`exec()`)

## Utilisation

### Créer une Sauvegarde
1. Se connecter en tant qu'Administrateur
2. Aller dans Administration > Sauvegardes
3. Cliquer sur "Créer une Sauvegarde"
4. Ajouter une description (optionnel)
5. Confirmer la création

### Télécharger une Sauvegarde
1. Dans la liste des sauvegardes
2. Cliquer sur l'icône de téléchargement (flèche verte)
3. Le fichier sera téléchargé automatiquement

### Supprimer une Sauvegarde
1. Dans la liste des sauvegardes
2. Cliquer sur l'icône de suppression (poubelle rouge)
3. Confirmer la suppression

## Structure de la Base de Données

### Table `backups`
```sql
CREATE TABLE backups (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size VARCHAR(50) NOT NULL,
    description TEXT NULL,
    created_by VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

## Sécurité

### 1. Contrôle d'Accès
- Middleware d'authentification requis
- Rôle "Administrateur" obligatoire
- Vérification des permissions dans le contrôleur

### 2. Validation des Données
- Description limitée à 500 caractères
- Validation des entrées utilisateur
- Échappement des commandes système

### 3. Gestion des Erreurs
- Logs détaillés des opérations
- Messages d'erreur utilisateur appropriés
- Gestion des exceptions

## Maintenance

### 1. Nettoyage des Fichiers
- Les fichiers supprimés via l'interface sont automatiquement supprimés du disque
- Nettoyage manuel possible dans `storage/app/backups/`

### 2. Surveillance
- Vérification régulière de l'espace disque
- Monitoring des logs d'erreur
- Vérification des permissions MySQL

### 3. Sauvegarde des Sauvegardes
- Recommandation : sauvegarder le dossier `storage/app/backups/` sur un autre serveur
- Rotation automatique des sauvegardes (à implémenter si nécessaire)

## Dépannage

### Erreurs Courantes

#### 1. "Failed to create database backup"
- Vérifier que `mysqldump` est installé
- Vérifier les permissions MySQL
- Vérifier la configuration de la base de données

#### 2. "Le fichier de sauvegarde n'existe plus"
- Le fichier a été supprimé manuellement
- Problème de permissions d'écriture
- Espace disque insuffisant

#### 3. "Vous n'êtes pas autorisé"
- L'utilisateur n'a pas le rôle Administrateur
- Session expirée

### Logs
- Consulter `storage/logs/laravel.log` pour les erreurs détaillées
- Rechercher "Database backup" ou "Backup" dans les logs

## Configuration

### Variables d'Environnement
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Permissions de Dossier
```bash
chmod 755 storage/app/backups/
chown www-data:www-data storage/app/backups/
```
