<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identité de la boutique
    |--------------------------------------------------------------------------
    */
    'name' => env('SHOP_NAME', 'BZ Homewear'),
    'tagline' => 'Le confort à la maison, avec élégance',

    // Visuel du hero (chemin dans public/). Remplacez-le par une photo lifestyle (ex. images/hero.jpg).
    'hero_image' => env('SHOP_HERO_IMAGE', 'images/hero-lifestyle.svg'),
    'logo' => env('SHOP_LOGO', 'images/logo-bz.png'),

    // Données de démonstration (produits, commandes, clients fictifs) lors de « db:seed ».
    'demo_data' => (bool) env('SHOP_DEMO_DATA', true),
    'currency' => 'MAD',

    'contact' => [
        'phone' => env('SHOP_PHONE', '[à compléter]'),
        'whatsapp' => env('SHOP_WHATSAPP', '[à compléter]'),
        'address' => env('SHOP_ADDRESS', '[adresse à compléter]'),
        'email' => env('SHOP_EMAIL', 'contact@bzhomewear.ma'),
        'instagram' => 'bz.homewear',
        'instagram_url' => 'https://www.instagram.com/bz.homewear/',
    ],

    // Adresse recevant les alertes « nouvelle commande » (désactivé si vide).
    'admin_email' => env('SHOP_ADMIN_EMAIL'),

    // Boîte de réception des messages du formulaire de contact.
    'contact_inbox' => env('SHOP_CONTACT_INBOX', env('SHOP_EMAIL', 'contact@bzhomewear.ma')),

    /*
    |--------------------------------------------------------------------------
    | Livraison & panier
    |--------------------------------------------------------------------------
    */
    'shipping_fee' => (float) env('SHOP_SHIPPING_FEE', 35),
    'free_shipping_threshold' => (float) env('SHOP_FREE_SHIPPING_THRESHOLD', 500),
    'max_quantity_per_item' => 10,

    /*
    |--------------------------------------------------------------------------
    | Catalogue
    |--------------------------------------------------------------------------
    */
    'new_product_days' => 30,
    'low_stock_threshold' => 5,
    'per_page' => 12,

    'sizes' => [
        'adult' => ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
        'kids' => ['2 ans', '4 ans', '6 ans', '8 ans', '10 ans', '12 ans'],
        'shoes' => ['36-37', '38-39', '40-41', '42-43', '44-45'],
        'unique' => ['Taille unique'],
    ],

    'materials' => [
        'coton' => 'Coton',
        'satin' => 'Satin',
        'velours' => 'Velours',
        'viscose' => 'Viscose',
        'polaire' => 'Polaire',
    ],

    /*
    |--------------------------------------------------------------------------
    | Paiement
    |--------------------------------------------------------------------------
    | Seul le paiement à la livraison est actif. Pour Stripe, voir le README.
    */
    'payment_methods' => [
        'cod' => true,
        'card' => (bool) env('SHOP_CARD_PAYMENTS', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Relance des e-mails de confirmation
    |--------------------------------------------------------------------------
    */
    'confirmation_max_attempts' => 10,

    'cities' => [
        'Casablanca', 'Rabat', 'Marrakech', 'Fès', 'Tanger', 'Agadir', 'Meknès', 'Oujda',
        'Kénitra', 'Tétouan', 'Salé', 'Témara', 'Mohammédia', 'El Jadida', 'Safi', 'Béni Mellal',
        'Nador', 'Khouribga', 'Settat', 'Berrechid', 'Larache', 'Ksar El Kébir', 'Khémisset',
        'Taza', 'Errachidia', 'Ouarzazate', 'Essaouira', 'Dakhla', 'Laâyoune', 'Ifrane',
        'Al Hoceïma', 'Guelmim', 'Taroudant', 'Tiznit', 'Berkane', 'Chefchaouen',
    ],
];
