# BZ Homewear

Boutique e-commerce de **homewear / loungewear** (pyjamas, ensembles d'intérieur, chemises et robes de nuit,
peignoirs, chaussons, accessoires cosy) pour femmes, hommes et enfants, pensée pour le marché marocain :
interface 100 % française, prix en dirhams, **paiement à la livraison**.

- Laravel 13, Blade, Laravel Breeze (authentification)
- Tailwind CSS 3 + `@tailwindcss/forms`, Alpine.js, Vite
- SQLite par défaut, MySQL supporté

---

## 1. Installation

Prérequis : **PHP 8.3+** (exigé par Laravel 13) avec les extensions `pdo_sqlite`, `mbstring`, `gd` ou `fileinfo` ;
Composer 2 ; Node.js 20+ et npm.

```bash
git clone <url-du-depot> bz-homewear
```

```bash
cd bz-homewear
```

```bash
composer run setup
```

La commande `setup` enchaîne : `composer install`, copie de `.env.example` vers `.env`, génération de la clé,
création de `database/database.sqlite`, `migrate:fresh --seed`, `storage:link`, `npm install` et `npm run build`.

Installation manuelle équivalente :

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

> `storage:link` est indispensable : les visuels des produits (SVG générés par le seeder, puis les photos
> téléversées depuis l'administration) sont stockés sur le disque `public`.

## 2. Lancement

```bash
composer run dev
```

Lance le serveur (`php artisan serve`), Vite en mode développement, la file d'attente et les logs. Ou, plus simplement :

```bash
php artisan serve
```

Puis ouvrir <http://localhost:8000>.

Pour la relance automatique des e-mails, le planificateur doit tourner (en production, via cron
`* * * * * php /chemin/artisan schedule:run`). En local :

```bash
php artisan schedule:work
```

## 3. Comptes de démonstration

| Rôle           | E-mail                 | Mot de passe |
|----------------|------------------------|--------------|
| Administrateur | `admin@bzhomewear.ma`  | `password`   |
| Client         | `client@bzhomewear.ma` | `password`   |

Le seeder crée aussi 6 catégories, 30 produits (femme / homme / enfant) avec tailles, matières, stocks par taille
(dont quelques ruptures et stocks faibles), visuels SVG générés, des commandes de démonstration sur 20 jours et deux
messages de contact.

Réinitialiser les données :

```bash
php artisan migrate:fresh --seed
```

## 4. Tests

```bash
php artisan test
```

La suite (135 tests en comptant les cas des data providers) couvre : panier (stockage minimal, plafond de 10,
recalcul des prix, frais de port), commande (transaction, verrouillage et décrément du stock par taille, rollback,
numéro de commande), accès privé aux commandes, suivi sans compte (lien signé), espace client, accès admin et
rôle non assignable en masse, CRUD produits / catégories, upload d'images, gestion des commandes (transitions,
réintégration du stock à l'annulation), e-mails (envoi après validation, aucun envoi en cas d'échec, erreur SMTP,
anti-doublon, relance planifiée et manuelle), contact (anti-spam, rate limiting), newsletter, authentification
Breeze, seeders.

## 5. E-mails

Par défaut `MAIL_MAILER=log` : les e-mails sont écrits dans `storage/logs/laravel.log`, aucune configuration externe
n'est nécessaire. Tout se règle dans `.env` (exemples commentés dans `.env.example`).

**Brevo**

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME=votre-identifiant@smtp-brevo.com
MAIL_PASSWORD=votre-cle-smtp
MAIL_FROM_ADDRESS="no-reply@bzhomewear.ma"
MAIL_FROM_NAME="BZ Homewear"
```

**Gmail** (mot de passe d'application obligatoire, validation en deux étapes activée)

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-adresse@gmail.com
MAIL_PASSWORD=mot-de-passe-application
MAIL_FROM_ADDRESS="votre-adresse@gmail.com"
```

Variables propres à la boutique :

| Variable              | Rôle                                                             |
|-----------------------|------------------------------------------------------------------|
| `SHOP_ADMIN_EMAIL`    | Reçoit l'alerte « nouvelle commande » (désactivée si vide)       |
| `SHOP_CONTACT_INBOX`  | Reçoit les messages du formulaire de contact                     |
| `SHOP_PHONE`, `SHOP_WHATSAPP`, `SHOP_ADDRESS` | Coordonnées affichées (à compléter)      |
| `SHOP_SHIPPING_FEE`, `SHOP_FREE_SHIPPING_THRESHOLD` | 35 MAD, offerts dès 500 MAD        |
| `SHOP_HERO_IMAGE`     | Visuel du hero et des pages de connexion (chemin dans `public/`, par défaut `images/hero-lifestyle.svg`) |

Après modification de `.env` en production : `php artisan config:cache`.

### Fonctionnement (jamais bloquant pour la commande)

| E-mail               | Déclencheur                                                        |
|----------------------|--------------------------------------------------------------------|
| `OrderConfirmed`     | Après l'enregistrement réussi de la commande (HTML + texte)        |
| `NewOrderAdmin`      | Nouvelle commande, si `SHOP_ADMIN_EMAIL` est défini                |
| `OrderStatusUpdated` | Changement de statut, si « Prévenir le client par e-mail » est coché |
| `ContactMessageReceived` | Message de contact (enregistré en base **et** transféré)       |

- **Anti-doublon** : `OrderNotifier::sendConfirmation()` réserve atomiquement `orders.confirmation_sent_at`
  (`UPDATE … WHERE confirmation_sent_at IS NULL`). Seul le processus qui obtient la réservation envoie.
- **Échec SMTP** : la commande est conservée, l'erreur est journalisée et stockée dans `confirmation_error`, la
  réservation est libérée.
- **Relance automatique** toutes les 15 minutes (`routes/console.php`), jusqu'à 10 tentatives.
- **Relance manuelle** :

```bash
php artisan orders:send-confirmations
```

```bash
php artisan orders:send-confirmations BZ-20261215-ABCDE --force
```

- Bouton **« Renvoyer la confirmation »** sur la fiche commande de l'administration.

## 6. Passage à MySQL

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bz_homewear
DB_USERNAME=bz
DB_PASSWORD=secret
```

```bash
php artisan migrate --seed
```

Sous MySQL (InnoDB), `lockForUpdate()` pose de vrais verrous de ligne sur `product_sizes` pendant la validation
d'une commande : deux clients ne peuvent pas acheter la dernière pièce en même temps. Sous SQLite, la base entière est
verrouillée en écriture pendant la transaction, et le décrément conditionnel (`WHERE stock >= ?`) sert de garde-fou.
Le filtre de prix utilise `CAST(COALESCE(sale_price, price) AS DECIMAL(10,2))`, compatible avec les deux moteurs.

## 7. Architecture

```
app/
├── Console/Commands/SendOrderConfirmations.php   orders:send-confirmations
├── Enums/            OrderStatus, PaymentStatus, PaymentMethod (libellés FR + couleurs), Segment, UserRole
├── Exceptions/       CartException, InsufficientStockException, InvalidOrderStatusTransition
├── Http/
│   ├── Controllers/  Boutique (Home, Shop, Product, Cart, Checkout, Tracking, Contact, Newsletter, Page),
│   │                 Account/*, Admin/* (Dashboard, Product, Category, Order, Customer, Message)
│   ├── Middleware/EnsureUserIsAdmin.php           alias « admin » (Gate « access-admin »)
│   └── Requests/     Form Requests (validation + libellés FR)
├── Mail/             OrderConfirmed, OrderStatusUpdated, NewOrderAdmin, ContactMessageReceived
├── Models/           User, Category, Product, ProductImage, ProductSize, Order, OrderItem,
│                     ContactMessage, NewsletterSubscriber
├── Policies/OrderPolicy.php                       un client ne voit que ses commandes
├── Rules/MoroccanPhone.php
├── Services/
│   ├── Cart/         CartService, CartLine, CartSummary
│   ├── Payment/      PaymentGateway, CashOnDeliveryGateway, PaymentManager, PaymentResult
│   ├── CatalogFilter.php   filtres / tris / recherche du catalogue
│   ├── OrderService.php    transaction, lockForUpdate, stock par taille, changements de statut
│   ├── OrderNotifier.php   e-mails non bloquants, anti-doublon, relances
│   └── ProductManager.php  création / mise à jour produit, tailles, images
└── Support/          helpers.php (format_mad), Phone, PlaceholderImage
config/shop.php       frais et seuil de livraison, quantité max, délai « Nouveau », seuil de stock faible,
                      coordonnées, villes, tailles, matières, moyens de paiement
resources/views/
├── components/       button, product-card, badge, alert, modal, input, select, textarea, price, icon,
│                     breadcrumbs, confirm-delete, flash, toasts, logo, account-layout, admin/*
├── partials/         section-heading, newsletter, checkout-steps, cart-totals, shipping-progress,
│                     order-summary, order-timeline
├── layouts/          app (+ partials/header, footer, head), admin, guest
└── errors/           403, 404, 419, 429, 500, 503 (autonomes, sans dépendance à la base)
```

Principes : contrôleurs fins, logique métier dans les services, validation par Form Requests. Le panier en session
ne contient que `{product_id}:{taille} => quantité` ; prix, noms et stocks sont relus en base à chaque affichage
et recalculés au moment de la commande. Les prix (normal et promo) sont éditables depuis l'administration.

Helper de prix : `format_mad(1299)` → `1 299,00 MAD`.

## 8. Identité visuelle & design system

Ambiance premium, minimaliste et chaleureuse. Tout est centralisé dans `tailwind.config.js` (palette, typos, ombres)
et `resources/css/app.css` (classes de composants) : aucune couleur n'est codée en dur dans les vues.

| Rôle                         | Couleur Tailwind | Valeur    | Part visée |
|------------------------------|------------------|-----------|------------|
| Fonds chaleureux             | `cream`          | `#FBF7F1` | 50–60 %    |
| Beige sable (surfaces)       | `sand`           | `#ECC19C` | avec cream |
| Neutres, texte, noir élégant | `ink`            | `#171717` | 20–25 %    |
| Turquoise (actions, liens)   | `primary`        | `#1E847F` | 10–15 %    |
| Camel (détails, eyebrows)    | `camel`          | `#D9AA80` | 5–10 %     |
| Vert sauge (apaisant)        | `sage`           | `#A9C8BE` | accents    |

- **Typographies** : Poppins pour les titres (`font-display`), Inter pour le texte (`font-sans`).
- **Classes de composants** : `.btn` + `.btn-primary|dark|secondary|outline|soft|ghost|danger|light` et
  `.btn-sm|md|lg` ; `.form-label`, `.form-control`, `.form-hint`, `.form-error` ; `.card`, `.chip`, `.chip-active`,
  `.table-base`, `.eyebrow`, `.display-title`, `.section-title`, `.lead`, `.link`, `.container-page`, `.section`.
- **Composants Blade** : `<x-button variant="primary" icon="bag">`, `<x-badge color="green" dot>`,
  `<x-alert type="success" title="…">`, `<x-input icon="mail">`, `<x-product-card>`, `<x-admin.stat-card tone="sage">`…
- **Accessibilité** : contrastes AA (texte courant `ink-700`, liens `primary-700`), focus visibles,
  `prefers-reduced-motion` respecté, libellés ARIA sur la navigation, les filtres et la galerie.
- Les visuels produits de démonstration (SVG générés par `PlaceholderImage`) suivent la palette :
  relancez `php artisan migrate:fresh --seed` pour les régénérer. Remplacez l'illustration du hero par une vraie
  photo via `SHOP_HERO_IMAGE`.

### Hero interactif « vêtements flottants »

- **Données** : `App\Services\HeroShowcase` choisit 6 pièces réelles et en stock (pyjama femme, ensemble homme,
  nuisette satin, peignoir, pyjama enfant, chaussons) ; les prix, tailles et stocks viennent de la base.
- **Visuels** : un visuel généré (placeholder SVG) est détouré à la volée (`PlaceholderImage::isolate`).
  Pour de vraies photos, téléversez depuis l'administration des **PNG/WebP détourés sur fond transparent** :
  ils sont utilisés tels quels, sans autre modification.
- **Moteur** : `resources/js/modules/garment-stage.js` (requestAnimationFrame, glisser souris/tactile avec inertie,
  flèches clavier, pause au survol, sélection avec panneau produit, changement de visuel via Web Animations API).
  L'animation s'arrête quand le hero sort de l'écran ou que l'onglet est masqué.
- **Panier** : `resources/js/modules/cart.js` appelle la route existante `cart.store` puis anime l'image vers
  l'icône panier (`motion.js` → `flyToCart`) ; même comportement sur la fiche produit et l'« Ajout rapide » des cartes.
- **Accessibilité** : `prefers-reduced-motion` coupe rotation, flottement et envol ; pièces focusables au clavier,
  Échap ferme la présentation.
- Coloris : le modèle de données ne contient pas de couleur par produit ; le panneau propose donc les **visuels**
  disponibles. Un sélecteur de coloris nécessiterait d'ajouter cette information (ex. colonne `color` sur `product_images`).

### Mettre en ligne vos vrais produits (remplacer la démonstration)

1. Créez le tableau modèle : `php artisan shop:import-products --modele`
   → `storage/app/catalogue/produits.csv` (s'ouvre dans Excel) et le dossier `storage/app/catalogue/photos/`.
2. Remplissez une ligne par produit, puis enregistrez en **CSV (séparateur : point-virgule)** :

   | Colonne | Exemple | Remarque |
   |---|---|---|
   | nom | Pyjama satin Rose | obligatoire ; sert aussi à retrouver le produit lors d'un nouvel import |
   | categorie | pyjamas | `pyjamas`, `ensembles-interieur`, `chemises-robes-de-nuit`, `peignoirs`, `chaussons-chaussettes`, `accessoires-cosy` |
   | pour | femme | `femme`, `homme` ou `enfant` |
   | matiere | satin | coton, satin, velours, viscose, polaire… |
   | prix / prix_promo | 449 / 379 | en MAD ; prix_promo vide si pas de promotion |
   | tailles | S=5, M=8, L=6 | taille=stock ; `Taille unique=10` pour les accessoires |
   | photos | rose-1.jpg \| rose-2.jpg | fichiers du dossier `photos/` ; la première est la photo principale |
   | description, vedette, actif | … / oui / oui | vedette = mis en avant sur l'accueil |

3. Vérifiez sans rien modifier : `php artisan shop:import-products --simulation`
4. Importez et retirez les produits de démonstration : `php artisan shop:import-products --supprimer-demo`

Relancez l'import après chaque modification du tableau : les produits existants sont mis à jour (prix, stock,
photos). Vous pouvez aussi tout gérer à la main dans l'administration (Produits → Nouveau produit).
Pour repartir d'une base vierge sans démonstration : `SHOP_DEMO_DATA=false` dans `.env`, puis
`php artisan migrate:fresh --seed` (crée seulement l'administrateur et les catégories — pensez à changer son mot de passe).

### Récupérer vos produits depuis votre compte Instagram

Si vos produits sont déjà publiés sur **votre propre** compte Instagram, vous pouvez en faire un brouillon de catalogue :

1. Installez instaloader (Python) : `pip install instaloader`
2. Téléchargez vos publications (photos + légendes) :
   `instaloader --no-videos --no-metadata-json --no-compress-json bz.homewear`
   Si Instagram demande une connexion : ajoutez `--login=bz.homewear`.
3. Convertissez le dossier obtenu en tableau + photos :
   `php artisan shop:from-instagram C:\chemin\vers\bz.homewear`
   → `storage/app/catalogue/produits.csv` et `storage/app/catalogue/photos/`.
   Une publication = un produit ; le nom (1re ligne de la légende), le prix (« 299 dh », « 399dh au lieu de 450dh »),
   la catégorie, le public (femme/homme/enfant) et la matière sont **devinés** à partir de la légende.
4. Ouvrez le tableau dans Excel : corrigez les noms, prix, catégories, tailles et stocks (le stock proposé
   « S=5, M=5, L=5, XL=5 » n'est qu'un exemple) et supprimez les lignes qui ne sont pas des produits.
5. `php artisan shop:import-products --simulation`, puis `php artisan shop:import-products --supprimer-demo`.

La commande refuse d'écraser un `produits.csv` existant (option `--ecraser` pour forcer).

Légendes sans prix ou beaucoup de publications ? Importez tout masqué avec un prix provisoire, puis corrigez dans l'admin :
`php artisan shop:from-instagram bz.homewear --regrouper=120 --prix=199 --masquer --ecraser`
(`--regrouper=120` fusionne en un seul produit les photos publiées à moins de 2 minutes d'écart.)
Ensuite : Admin → Produits → filtre « Inactif », corrigez nom / prix / catégorie / tailles et cochez « Actif ».

### Remplacer les visuels de démonstration par des photos

Rangez vos photos (JPG, PNG ou WebP, format portrait de préférence) dans un dossier par catégorie, nommé
d'après le slug : `storage/app/photos/pyjamas/`, `ensembles-interieur/`, `chemises-robes-de-nuit/`, `peignoirs/`,
`chaussons-chaussettes/`, `accessoires-cosy/`. Puis :

```bash
php artisan shop:import-photos --replace
```

Chaque produit reçoit 2 photos (`--per-product=3` pour en mettre plus), réparties parmi celles du dossier ;
la première devient le visuel de la catégorie. `--replace` supprime uniquement les visuels générés (SVG).
Dans le hero, les vraies photos s'affichent en cartes photo ; des PNG détourés restent « flottants ».

## 9. Sécurité

- CSRF sur tous les formulaires et appels AJAX (en-tête `X-CSRF-TOKEN`).
- Rate limiting : panier (60/min), commande (10/min), suivi (10/min), newsletter (5/min), contact (3/min et 20/jour),
  renvoi de confirmation (10/min), connexion (Breeze).
- Formulaire de contact : champ « pot de miel » + jeton horodaté chiffré (délai minimal de 3 s).
- Administration protégée par `auth` + middleware `admin` (Gate `access-admin`) ; `role` n'est pas assignable en
  masse (absent de `$fillable`).
- Commandes : accès client via `OrderPolicy` (404 sinon) ; suivi invité par numéro + téléphone ou **URL signée** ;
  page de confirmation limitée à la session qui a commandé.
- Prix et totaux toujours recalculés côté serveur ; stock vérifié sous verrou dans une transaction.
- Uploads : images uniquement (`jpg`, `png`, `webp`, 4 Mo max), stockées hors du code.
- Échappement Blade systématique ; requêtes paramétrées (y compris pour le filtre de prix).

## 10. Ajouter Stripe plus tard

L'architecture de paiement est prête :

1. `composer require stripe/stripe-php` et ajouter `STRIPE_KEY` / `STRIPE_SECRET` dans `.env` et `config/services.php`.
2. Créer `app/Services/Payment/StripeGateway.php` implémentant `PaymentGateway` :
   `method()` retourne `PaymentMethod::Card` ; `process(Order $order)` crée une session Stripe Checkout
   (montant `$order->total * 100`, devise `mad`) et retourne `PaymentResult::redirect($session->url, $session->id)`.
3. Enregistrer la passerelle dans `PaymentManager::$gateways` (`'card' => StripeGateway::class`) et activer
   `SHOP_CARD_PAYMENTS=true` : le moyen de paiement apparaît alors automatiquement au checkout.
4. `CheckoutController` gère déjà la redirection externe (`$payment->requiresRedirect()`).
5. Ajouter une route webhook (exclue du CSRF) qui, sur `checkout.session.completed`, passe
   `payment_status` à `paid` ; prévoir l'annulation (et la réintégration du stock via
   `OrderService::changeStatus()`) pour les sessions expirées.
