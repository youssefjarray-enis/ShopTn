# ShopTN — Boutique en ligne 

Site dynamique **Front Office + Back Office** : HTML, CSS, JavaScript, Bootstrap 5, PHP 8 (PDO), Fetch/AJAX, architecture **MVC**, **API REST JSON**.

## Installation (XAMPP / WAMP / Laragon)
1. Copier le dossier `boutique/` dans `htdocs/` (ou `www/`). PHP ≥ 8.1, MySQL/MariaDB, extension `fileinfo` + `pdo_mysql`.
2. Importer `database/schema.sql` (phpMyAdmin → Importer) : crée la base `boutique` + données de démo.
3. Adapter `config/config.php` si besoin (utilisateur/mot de passe MySQL).
4. Ouvrir `http://localhost/boutique/`.

| Rôle | Accès | Identifiants démo |
|---|---|---|
| Visiteur | `/boutique/` | — |
| Client | `/boutique/index.php?r=auth/login` | client@shoptn.tn / Client@1234 |
| Administrateur | `/boutique/index.php?r=admin/login` | admin@shoptn.tn / Admin@1234 |

> E-mails : l'envoi utilise `mail()`. En local (sans SMTP) chaque e-mail est **toujours journalisé** dans `storage/mail.log`
> (pratique pour la démo). Pour un vrai envoi, configurer `sendmail_path`/SMTP dans `php.ini`.

## Fonctionnalités
**Back Office** — authentification admin · CRUD produits (référence, désignation, stock, prix, photo, disponible, promo…) · CRUD catégories (code, nom, description) · suivi des commandes (filtre par statut, détail) · **validation** d'une commande avec date de livraison ⇒ **e-mail au client** · annulation (stock restitué) · tableau de bord.

**Front Office** — inscription / connexion · catalogue + détail produit · recherche (texte, catégorie, promotions, disponibilité, tri, pagination) sans rechargement (Fetch) · panier (quantités modifiables, montant par ligne, total) · passage de commande · historique « Mes commandes ». Visiteur = consultation ; client connecté = achat.

## Architecture MVC
```
boutique/
├── index.php                 ← contrôleur frontal des PAGES HTML
├── api.php                   ← contrôleur frontal de l'API REST (JSON)
├── .htaccess                 ← URLs propres /api/... + sécurité
├── README.md
├── Presentation_ShopTN.pptx
│
├── config/
│   └── config.php            ← paramètres (BD, nom du site, devise, e-mail)
├── database/
│   └── schema.sql            ← création des tables + données de démo
│
├── app/                      ← tout le code métier (MVC)
│   ├── bootstrap.php         ← initialisation (session, autoload, helpers)
│   ├── core/                 ← noyau du mini-framework
│   │   ├── helpers.php
│   │   ├── Database.php
│   │   ├── Controller.php
│   │   └── Mailer.php
│   ├── models/               ← M : accès aux données
│   │   ├── Product.php  Category.php  User.php  Order.php
│   ├── controllers/          ← C : logique de chaque page / endpoint
│   │   ├── ShopController.php   AuthController.php
│   │   ├── CartController.php   OrderController.php
│   │   ├── ApiController.php
│   │   └── AdminController.php  AdminProductController.php
│   │       AdminCategoryController.php  AdminOrderController.php
│   └── views/                ← V : HTML affiché
│       ├── layouts/  front.php  admin.php  bare.php
│       ├── shop/     index.php  show.php  404.php
│       ├── auth/     login.php  register.php
│       ├── cart/     index.php
│       ├── order/    mine.php
│       └── admin/    login.php  dashboard.php
│           ├── products/    index.php  form.php
│           ├── categories/  index.php  form.php
│           └── orders/      index.php  show.php
│
├── public/                   ← ressources accessibles par le navigateur
│   ├── css/style.css
│   ├── js/app.js             ← Fetch/AJAX (catalogue, panier)
│   ├── img/placeholder.svg
│   └── uploads/              ← photos des produits envoyées par l'admin
├── storage/mail.log          ← journal des e-mails envoyés
└── docs/
```                     ← UML.md + uml/*.png / *.dot
```
index.php  api.php          Contrôleurs frontaux
app/core/        Controller, Database (PDO), Mailer, helpers
app/models/      Product, Category, User, Order
app/controllers/ Shop, Auth, Cart, Order, Admin*, ApiController
app/views/       layouts (front, admin, bare) + pages
public/          css, js (Fetch), img, uploads
database/schema.sql   docs/UML.md + docs/uml/*.png
```

## API REST (JSON) — `api.php?path=…` (ou `/api/…` avec `.htaccess` + mod_rewrite)
| Méthode | Ressource | Description |
|---|---|---|
| GET | `products?category=&q=&promo=1&dispo=1&sort=prix_asc&page=` | Liste paginée/filtrée |
| GET | `products/{id}` · `categories` | Détail produit · catégories |
| GET | `cart` | Contenu du panier (lignes, total) |
| POST | `cart/items` `{product_id, quantite}` | Ajouter |
| PUT / DELETE | `cart/items/{product_id}` | Modifier la quantité / retirer |
| POST | `orders` | Valider le panier (client connecté) |
| GET | `orders` | Commandes du client connecté |

## Sécurité
Requêtes préparées PDO (injection SQL) · `password_hash`/`password_verify` · `session_regenerate_id` · jeton **CSRF** sur tous les POST/PUT/DELETE · échappement systématique des sorties (XSS) · upload contrôlé (taille, type MIME réel, nom aléatoire, PHP interdit dans `uploads/`) · prix du panier relus en base · transaction + décrément de stock conditionnel · dossiers `app/`, `config/`, `storage/` interdits d'accès web.

## Livrables
`boutique/` (projet) · `docs/UML.md` + diagrammes · `Presentation_ShopTN.pptx` · vidéo de démonstration 5–10 min (à enregistrer : parcours conseillé ci-dessous).

**Scénario de démo conseillé** : visiteur (catalogue, filtres, promo, détail) → inscription → panier (quantités) → commande → admin : produits/catégories → validation de la commande + e-mail (`storage/mail.log`) → client : « Mes commandes ».
