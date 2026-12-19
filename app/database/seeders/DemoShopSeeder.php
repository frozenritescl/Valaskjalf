<?php

namespace Database\Seeders;

use App\Enums\PostStatus;
use App\Models\Category;
use App\Models\Commune;
use App\Models\Shop;
use Illuminate\Database\Seeder;

/** The six EJEMPLO shops from the mockup. Local environment only, never seeded in production. */
class DemoShopSeeder extends Seeder
{
    public function run(): void
    {
        $shops = [
            ['Cripta Textil', 'Ropa', 'Santiago Centro', 'Poleras, parches y chaquetas intervenidas.', ['Llegaron parches nuevos de bandas noruegas.', 'Chaquetas de jeans intervenidas a pedido. Escríbenos por Instagram.']],
            ['Bóveda Negra', 'Discos', 'Providencia', 'Vinilos, CD y cassettes de black y death metal.', ['Entraron reediciones en vinilo de clásicos noruegos.', 'Compramos y cambiamos colecciones. Trae tus discos.']],
            ['Fuego Lento', 'Comida', 'Ñuñoa', 'Sánguches y cerveza antes del concierto.', ['Abiertos hasta tarde los días de concierto.', 'Muestra tu entrada y te llevas un descuento.']],
            ['Tinta Funeraria', 'Tatuajes', 'San Miguel', 'Blackwork, lettering gótico y portadas clásicas.', ['Agenda abierta para enero. Escríbenos con tu idea.', 'Flash day de logos de bandas.']],
            ['Hierro Frío', 'Piercing', 'Santiago Centro', 'Perforaciones y joyas de titanio.', ['Nueva línea de joyas en titanio negro.']],
            ['Cuervo Barbería', 'Peluquería', 'Maipú', 'Cortes, barba y rapados con metal de fondo.', ['Horas disponibles esta semana. Reserva por Instagram.']],
        ];

        foreach ($shops as $i => [$name, $category, $commune, $tagline, $posts]) {
            $shop = Shop::query()->firstOrCreate(['name' => $name], [
                'category_id' => Category::query()->where('name', $category)->value('id'),
                'commune_id' => Commune::query()->where('name', $commune)->value('id'),
                'tagline' => $tagline,
                'is_featured' => true,
                'banner_position' => $i + 1,
                'is_active' => true,
            ]);

            if ($shop->wasRecentlyCreated) {
                foreach ($posts as $k => $body) {
                    $shop->posts()->create([
                        'body' => $body,
                        'status' => PostStatus::Approved,
                        'published_at' => now()->subDays($i + $k * 6),
                    ]);
                }
            }
        }
    }
}
