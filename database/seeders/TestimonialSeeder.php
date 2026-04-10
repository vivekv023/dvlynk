<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'role' => 'Sales Director',
                'company' => 'TechCorp',
                'content' => 'DigitalVCard transformed how I network. My QR code gets scanned at every event, and I\'ve built an amazing lead database automatically!',
                'country' => 'United States',
                'flag' => '🇺🇸',
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'name' => 'Raj Patel',
                'role' => 'CEO',
                'company' => 'Innovate India',
                'content' => 'Best investment for my business! The QR codes work perfectly and my clients love how professional it looks. Highly recommended for all entrepreneurs.',
                'country' => 'India',
                'flag' => '🇮🇳',
                'is_active' => true,
                'display_order' => 2,
            ],
            [
                'name' => 'Emma Schmidt',
                'role' => 'Marketing Manager',
                'company' => 'Berlin Digital',
                'content' => 'Die QR-Code-Funktion ist fantastisch! Unsere Kunden können jetzt schnell auf alle Kontaktdaten zugreifen. Tolles Produkt!',
                'country' => 'Germany',
                'flag' => '🇩🇪',
                'is_active' => true,
                'display_order' => 3,
            ],
            [
                'name' => 'Carlos Silva',
                'role' => 'Freelance Designer',
                'company' => 'São Paulo',
                'content' => 'Finalmente uma solução completa para compartilhamento de contatos! A análise me ajuda a entender melhor meus clientes.',
                'country' => 'Brazil',
                'flag' => '🇧🇷',
                'is_active' => true,
                'display_order' => 4,
            ],
            [
                'name' => 'Yuki Tanaka',
                'role' => 'Product Manager',
                'company' => 'Tokyo Tech',
                'content' => '素晴らしい製品です！QRコード生成機能が特に好きで、商業展示会で大活躍しています。強くおすすめです！',
                'country' => 'Japan',
                'flag' => '🇯🇵',
                'is_active' => true,
                'display_order' => 5,
            ],
            [
                'name' => 'Sophie Martin',
                'role' => 'HR Director',
                'company' => 'Paris Startup',
                'content' => 'Cet outil a révolutionné notre façon de faire du networking. Les modèles sont magnifiques et la prise en main est intuitive!',
                'country' => 'France',
                'flag' => '🇫🇷',
                'is_active' => true,
                'display_order' => 6,
            ],
            [
                'name' => 'Ahmed Hassan',
                'role' => 'Founder',
                'company' => 'Dubai Ventures',
                'content' => 'Perfect for my business networking needs. The premium templates look very professional and the analytics are incredibly useful.',
                'country' => 'UAE',
                'flag' => '🇦🇪',
                'is_active' => true,
                'display_order' => 7,
            ],
            [
                'name' => 'Maria Garcia',
                'role' => 'Real Estate Agent',
                'company' => 'Madrid Properties',
                'content' => 'Mis clientes están encantadas con la facilidad de guardar mis datos de contacto. El código QR es simplemente perfecto para ferias.',
                'country' => 'Spain',
                'flag' => '🇪🇸',
                'is_active' => true,
                'display_order' => 8,
            ],
            [
                'name' => 'James Wilson',
                'role' => 'IT Consultant',
                'company' => 'Sydney Tech',
                'content' => 'The analytics dashboard gives me great insights into which networking events are most effective. Game changer for my consulting business!',
                'country' => 'Australia',
                'flag' => '🇦🇺',
                'is_active' => true,
                'display_order' => 9,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
