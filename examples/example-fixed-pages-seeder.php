<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;
use Mier48\LaravelAdminTheme\Models\ContentBlock;

/**
 * Seeder para crear páginas fijas del sistema
 * 
 * Las páginas fijas son páginas que:
 * - Solo se pueden editar (no crear ni eliminar desde el backoffice)
 * - Tienen content blocks predefinidos
 * - Son esenciales para el funcionamiento del sitio
 */
class FixedPagesSeeder extends Seeder
{
    public function run(): void
    {
        $this->createHomePage();
        $this->createAboutPage();
        $this->createContactPage();
        $this->createServicesPage();
    }

    private function createHomePage()
    {
        $page = Page::firstOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Inicio',
                'title_en' => 'Home',
                'slug_en' => 'home',
                'is_active' => true,
                'meta_title' => 'Página de Inicio',
                'meta_title_en' => 'Home Page',
                'meta_description' => 'Bienvenido a nuestro sitio web',
                'meta_description_en' => 'Welcome to our website',
            ]
        );

        $this->createContentBlocks('home', [
            // Hero Section
            ['hero', 'banner_image', 'image', 1, 'Imagen del banner', 'Banner image'],
            ['hero', 'main_title', 'text', 2, 'Bienvenidos', 'Welcome', 'Título principal del banner', 'Main banner title'],
            ['hero', 'subtitle', 'text', 3, 'Descubre nuestros servicios', 'Discover our services', 'Subtítulo del banner', 'Banner subtitle'],
            
            // Intro Section
            ['intro', 'title', 'text', 1, '¿Quiénes somos?', 'Who we are?'],
            ['intro', 'description', 'wysiwyg', 2, '', '', '<p>Somos una empresa líder...</p>', '<p>We are a leading company...</p>'],
            ['intro', 'image', 'image', 3, 'Nuestra empresa', 'Our company'],
            
            // Features Section
            ['features', 'section_title', 'text', 1, 'Nuestras Características', 'Our Features'],
            ['features', 'feature_1_icon', 'text', 2, 'ri-shield-check-line', 'ri-shield-check-line'],
            ['features', 'feature_1_title', 'text', 3, 'Seguridad', 'Security'],
            ['features', 'feature_1_text', 'textarea', 4, 'Garantizamos la seguridad de tus datos', 'We guarantee the security of your data'],
            ['features', 'feature_2_icon', 'text', 5, 'ri-speed-line', 'ri-speed-line'],
            ['features', 'feature_2_title', 'text', 6, 'Rapidez', 'Speed'],
            ['features', 'feature_2_text', 'textarea', 7, 'Servicio rápido y eficiente', 'Fast and efficient service'],
            ['features', 'feature_3_icon', 'text', 8, 'ri-customer-service-line', 'ri-customer-service-line'],
            ['features', 'feature_3_title', 'text', 9, 'Soporte 24/7', '24/7 Support'],
            ['features', 'feature_3_text', 'textarea', 10, 'Estamos disponibles cuando nos necesites', 'We are available when you need us'],
        ]);
    }

    private function createAboutPage()
    {
        $page = Page::firstOrCreate(
            ['slug' => 'about'],
            [
                'title' => 'Nosotros',
                'title_en' => 'About Us',
                'slug_en' => 'about',
                'is_active' => true,
                'meta_title' => 'Sobre Nosotros',
                'meta_title_en' => 'About Us',
                'meta_description' => 'Conoce más sobre nuestra empresa',
                'meta_description_en' => 'Learn more about our company',
            ]
        );

        $this->createContentBlocks('about', [
            // Hero
            ['hero', 'banner', 'image', 1, 'Banner', 'Banner'],
            ['hero', 'title', 'text', 2, 'Sobre Nosotros', 'About Us'],
            
            // Mission
            ['mission', 'title', 'text', 1, 'Nuestra Misión', 'Our Mission'],
            ['mission', 'content', 'wysiwyg', 2, '', '', '<p>Nuestra misión es...</p>', '<p>Our mission is...</p>'],
            ['mission', 'image', 'image', 3, 'Misión', 'Mission'],
            
            // Vision
            ['vision', 'title', 'text', 1, 'Nuestra Visión', 'Our Vision'],
            ['vision', 'content', 'wysiwyg', 2, '', '', '<p>Nuestra visión es...</p>', '<p>Our vision is...</p>'],
            ['vision', 'image', 'image', 3, 'Visión', 'Vision'],
            
            // Values
            ['values', 'title', 'text', 1, 'Nuestros Valores', 'Our Values'],
            ['values', 'content', 'wysiwyg', 2, '', '', '<ul><li>Integridad</li><li>Compromiso</li><li>Excelencia</li></ul>', '<ul><li>Integrity</li><li>Commitment</li><li>Excellence</li></ul>'],
        ]);
    }

    private function createContactPage()
    {
        $page = Page::firstOrCreate(
            ['slug' => 'contact'],
            [
                'title' => 'Contacto',
                'title_en' => 'Contact',
                'slug_en' => 'contact',
                'is_active' => true,
                'meta_title' => 'Contáctanos',
                'meta_title_en' => 'Contact Us',
                'meta_description' => 'Ponte en contacto con nosotros',
                'meta_description_en' => 'Get in touch with us',
            ]
        );

        $this->createContentBlocks('contact', [
            // Hero
            ['hero', 'banner', 'image', 1, 'Banner', 'Banner'],
            ['hero', 'title', 'text', 2, 'Contacto', 'Contact'],
            ['hero', 'subtitle', 'text', 3, 'Estamos aquí para ayudarte', 'We are here to help'],
            
            // Contact Info
            ['contact_info', 'address_title', 'text', 1, 'Dirección', 'Address'],
            ['contact_info', 'address', 'textarea', 2, 'Calle Principal 123, Ciudad', 'Main Street 123, City'],
            ['contact_info', 'phone_title', 'text', 3, 'Teléfono', 'Phone'],
            ['contact_info', 'phone', 'text', 4, '+34 123 456 789', '+34 123 456 789'],
            ['contact_info', 'email_title', 'text', 5, 'Email', 'Email'],
            ['contact_info', 'email', 'text', 6, 'info@example.com', 'info@example.com'],
            ['contact_info', 'hours_title', 'text', 7, 'Horario', 'Hours'],
            ['contact_info', 'hours', 'textarea', 8, 'Lunes a Viernes: 9:00 - 18:00', 'Monday to Friday: 9:00 - 18:00'],
        ]);
    }

    private function createServicesPage()
    {
        $page = Page::firstOrCreate(
            ['slug' => 'services'],
            [
                'title' => 'Servicios',
                'title_en' => 'Services',
                'slug_en' => 'services',
                'is_active' => true,
                'meta_title' => 'Nuestros Servicios',
                'meta_title_en' => 'Our Services',
                'meta_description' => 'Descubre todos nuestros servicios',
                'meta_description_en' => 'Discover all our services',
            ]
        );

        $this->createContentBlocks('services', [
            // Hero
            ['hero', 'banner', 'image', 1, 'Banner', 'Banner'],
            ['hero', 'title', 'text', 2, 'Nuestros Servicios', 'Our Services'],
            
            // Intro
            ['intro', 'title', 'text', 1, 'Lo que ofrecemos', 'What we offer'],
            ['intro', 'description', 'wysiwyg', 2, '', '', '<p>Ofrecemos una amplia gama de servicios...</p>', '<p>We offer a wide range of services...</p>'],
            
            // Service 1
            ['service_1', 'image', 'image', 1, 'Servicio 1', 'Service 1'],
            ['service_1', 'title', 'text', 2, 'Diseño Web', 'Web Design'],
            ['service_1', 'description', 'wysiwyg', 3, '', '', '<p>Creamos diseños modernos y atractivos...</p>', '<p>We create modern and attractive designs...</p>'],
            
            // Service 2
            ['service_2', 'image', 'image', 1, 'Servicio 2', 'Service 2'],
            ['service_2', 'title', 'text', 2, 'Desarrollo Web', 'Web Development'],
            ['service_2', 'description', 'wysiwyg', 3, '', '', '<p>Desarrollamos sitios web robustos...</p>', '<p>We develop robust websites...</p>'],
            
            // Service 3
            ['service_3', 'image', 'image', 1, 'Servicio 3', 'Service 3'],
            ['service_3', 'title', 'text', 2, 'Marketing Digital', 'Digital Marketing'],
            ['service_3', 'description', 'wysiwyg', 3, '', '', '<p>Estrategias de marketing efectivas...</p>', '<p>Effective marketing strategies...</p>'],
        ]);
    }

    private function createContentBlocks(string $page, array $blocks)
    {
        foreach ($blocks as $block) {
            ContentBlock::firstOrCreate(
                [
                    'page' => $page,
                    'section' => $block[0],
                    'identifier' => $block[1],
                ],
                [
                    'type' => $block[2],
                    'order' => $block[3],
                    'title' => $block[4] ?? '',
                    'title_en' => $block[5] ?? '',
                    'content' => $block[6] ?? '',
                    'content_en' => $block[7] ?? '',
                    'active' => true,
                ]
            );
        }
    }
}
