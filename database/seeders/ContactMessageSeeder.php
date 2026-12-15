<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    public function run(): void
    {
        ContactMessage::create([
            'name' => 'Nadia El Amrani',
            'email' => 'nadia@example.com',
            'phone' => '0661234567',
            'subject' => 'Disponibilité taille XL',
            'message' => "Bonjour,\nLe pyjama satin Rose Poudré sera-t-il bientôt disponible en XL ?\nMerci beaucoup !",
        ]);

        $read = ContactMessage::create([
            'name' => 'Youssef Alaoui',
            'email' => 'youssef@example.com',
            'subject' => 'Livraison à Tanger',
            'message' => 'Bonjour, quels sont les délais de livraison pour Tanger ? Bonne journée.',
        ]);
        $read->markAsRead();
    }
}
