# 📦 Guide d'Installation — Gestion du Patrimoine Mobilier MINEPAT
### Laravel 11 sur Ubuntu 22.04 / 24.04

---

## 📋 Prérequis

Avant de commencer, assurez-vous d'avoir :
- Ubuntu 22.04 ou 24.04 (serveur ou desktop)
- Accès root ou sudo
- Connexion internet

---

## ÉTAPE 1 — Mettre à jour le système

```bash
sudo apt update && sudo apt upgrade -y
```

---

## ÉTAPE 2 — Installer PHP 8.2 et les extensions requises

```bash
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

sudo apt install -y \
    php8.2 \
    php8.2-cli \
    php8.2-fpm \
    php8.2-mysql \
    php8.2-mbstring \
    php8.2-xml \
    php8.2-bcmath \
    php8.2-curl \
    php8.2-zip \
    php8.2-intl \
    php8.2-tokenizer \
    php8.2-dom \
    unzip \
    curl \
    git
```

Vérifier :
```bash
php -v
# PHP 8.2.x ...
```

---

## ÉTAPE 3 — Installer Composer

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer --version
```

---

## ÉTAPE 4 — Installer MySQL

```bash
sudo apt install -y mysql-server
sudo systemctl start mysql
sudo systemctl enable mysql

# Sécuriser MySQL
sudo mysql_secure_installation
```

Créer la base de données :
```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE patrimoine_mobilier CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'patrimoine_user'@'localhost' IDENTIFIED BY 'MotDePasseFort@2025';
GRANT ALL PRIVILEGES ON patrimoine_mobilier.* TO 'patrimoine_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## ÉTAPE 5 — Installer Nginx

```bash
sudo apt install -y nginx
sudo systemctl start nginx
sudo systemctl enable nginx
```

---

## ÉTAPE 6 — Déployer l'application

### 6.1 — Copier les fichiers

```bash
# Décompresser le ZIP dans le dossier web
sudo mkdir -p /var/www/patrimoine-mobilier
sudo unzip patrimoine-mobilier.zip -d /var/www/
sudo chown -R www-data:www-data /var/www/patrimoine-mobilier
sudo chmod -R 755 /var/www/patrimoine-mobilier
```

### 6.2 — Installer les dépendances PHP

```bash
cd /var/www/patrimoine-mobilier
sudo -u www-data composer install --no-dev --optimize-autoloader
```

### 6.3 — Configurer l'environnement

```bash
cp .env.example .env
nano .env
```

Modifiez ces lignes dans `.env` :
```env
APP_NAME="Patrimoine Mobilier MINEPAT"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://votre-domaine-ou-ip

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=patrimoine_mobilier
DB_USERNAME=patrimoine_user
DB_PASSWORD=MotDePasseFort@2025
```

### 6.4 — Générer la clé d'application

```bash
php artisan key:generate
```

### 6.5 — Exécuter les migrations et seeders

```bash
# Créer toutes les tables
php artisan migrate

# Insérer les données de démonstration
php artisan db:seed

# OU tout en une commande (migration + seed)
php artisan migrate --seed
```

### 6.6 — Configurer le stockage

```bash
php artisan storage:link
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### 6.7 — Optimiser pour la production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## ÉTAPE 7 — Configurer Nginx

Créez le fichier de configuration :
```bash
sudo nano /etc/nginx/sites-available/patrimoine-mobilier
```

Collez cette configuration :
```nginx
server {
    listen 80;
    listen [::]:80;
    server_name votre-domaine-ou-ip;
    root /var/www/patrimoine-mobilier/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Activer le site :
```bash
sudo ln -s /etc/nginx/sites-available/patrimoine-mobilier /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## ÉTAPE 8 — Tester l'installation

Ouvrez votre navigateur et accédez à :
```
http://votre-ip-ou-domaine
```

### Comptes de démonstration

| Rôle                    | Email                    | Mot de passe |
|-------------------------|--------------------------|--------------|
| Comptable Matière (CM)  | cm@minepat.cm            | password     |
| Responsable Service (RS)| rs@minepat.cm            | password     |
| Sous-Dir. Maintenance   | sdm@minepat.cm           | password     |
| DAG                     | dag@minepat.cm           | password     |
| Détenteur               | detenteur@minepat.cm     | password     |

> ⚠️ **Changez tous les mots de passe en production !**

---

## ÉTAPE 9 — (Optionnel) Activer HTTPS avec Let's Encrypt

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d votre-domaine.cm
sudo systemctl reload nginx
```

---

## 🔧 Commandes utiles

```bash
# Vider tous les caches
php artisan optimize:clear

# Voir les logs en temps réel
tail -f storage/logs/laravel.log

# Reconstruire la base de données avec données de test
php artisan migrate:fresh --seed

# Créer un utilisateur admin manuellement
php artisan tinker
>>> App\Models\User::create([
...   'name' => 'Admin',
...   'email' => 'admin@minepat.cm',
...   'password' => bcrypt('votre_mot_de_passe'),
...   'matricule_utilisateur' => 'USR-ADM-001',
...   'role_utilisateur' => 'CM',
... ]);
```

---

## 📁 Structure des fichiers clés

```
patrimoine-mobilier/
├── app/
│   ├── Http/Controllers/      ← Logique métier
│   │   ├── MaterielController.php
│   │   ├── AffectationController.php
│   │   ├── DemandeController.php
│   │   ├── InterventionController.php
│   │   ├── DetenteurController.php
│   │   └── Auth/LoginController.php
│   ├── Models/                ← Entités de données
│   │   ├── Materiel.php
│   │   ├── Affectation.php
│   │   ├── Demande.php
│   │   ├── Intervention.php
│   │   ├── Sortie.php
│   │   ├── Service.php
│   │   └── Employe.php
│   └── Policies/              ← Contrôle d'accès
│       └── MaterielPolicy.php
├── database/
│   ├── migrations/            ← Structure de la BDD
│   └── seeders/               ← Données de démo
├── resources/views/           ← Interfaces utilisateur
│   ├── layouts/app.blade.php  ← Layout principal
│   ├── materiel/              ← CRUD matériels
│   ├── affectation/           ← Dotations
│   ├── demande/               ← Workflow demandes
│   ├── intervention/          ← Maintenances
│   └── detenteur/             ← Liste détenteurs
├── routes/web.php             ← Toutes les routes
├── .env.example               ← Config à copier
└── composer.json              ← Dépendances PHP
```

---

## ❓ Problèmes fréquents

**Erreur 500 après déploiement :**
```bash
php artisan config:clear
php artisan cache:clear
sudo chmod -R 775 storage bootstrap/cache
```

**Erreur de permission MySQL :**
```bash
sudo mysql -u root
GRANT ALL ON patrimoine_mobilier.* TO 'patrimoine_user'@'localhost';
FLUSH PRIVILEGES;
```

**PHP-FPM non démarré :**
```bash
sudo systemctl start php8.2-fpm
sudo systemctl enable php8.2-fpm
```

**Page blanche :**
```bash
tail -100 storage/logs/laravel.log
# Lire l'erreur et corriger
```

---

*Document généré pour TOUTENUN SARL — Projet MINEPAT 2025*
