<?php

namespace App\Support;

/**
 * Default site texts (taken from the approved mockup). Keys missing from the `settings` table fall back to these,
 * so new keys work on the server without re-seeding.
 */
final class SettingDefaults
{
    public const ALL = [
        'site_brand' => 'FROZEN RITES',
        'site_tagline' => 'RITUAL DIARIO',
        'site_brand_word' => 'Zine',
        'nav_items' => '',
        'meta_description' => 'Frozen Rites: Ritual diario de metal, conciertos en Chile y comunidad de tiendas de la escena.',

        'home_kicker' => 'METAL DESDE CHILE',
        'home_title' => 'Frozen Rites',
        'home_intro' => 'Un disco por Ritual, los conciertos que se vienen en Chile y una comunidad de tiendas de la escena que se apoyan entre ellas.',
        'home_btn_primary' => 'ENTRAR A LOS RITUALES',
        'home_btn_secondary' => 'LA COMUNIDAD',
        'home_stamp_top' => 'RITUAL',
        'home_stamp_bottom' => 'EL ÚLTIMO',

        'home_show_featured' => '1',
        'home_featured_tag' => 'TIENDA DESTACADA',
        'home_banner_caption' => '',
        'home_featured_button' => 'VER TIENDA',
        'home_featured_empty_title' => 'Tu tienda podría estar acá',
        'home_featured_empty_button' => 'SUMAR MI TIENDA',

        'home_show_ritual' => '1',
        'home_ritual_tag' => 'ÚLTIMO RITUAL',
        'home_ritual_link' => 'LEER EL RITUAL →',
        'home_ritual_empty' => 'Pronto, el primer Ritual.',

        'home_show_concerts' => '1',
        'home_concerts_tag' => 'PRÓXIMOS CONCIERTOS',
        'home_concerts_link' => 'VER LOS :count →',
        'home_concerts_empty' => 'No hay conciertos anunciados por ahora.',

        'home_show_rituals_grid' => '1',
        'home_rituals_tag' => 'LOS RITUALES',

        'home_show_wall' => '1',
        'home_wall_tag' => 'MURO DE LA COMUNIDAD',
        'home_wall_link' => 'VER TODO EL MURO →',
        'home_wall_empty' => 'Todavía no hay publicaciones. Las tiendas de la comunidad van a aparecer acá.',

        'home_show_cta' => '1',
        'home_cta_title' => '¿Tienes una tienda de la escena?',
        'home_cta_text' => 'Ropa, discos, comida, tatuajes, piercing o peluquería. Te mostramos y te promocionamos a través de Frozen Rites.',
        'home_tier_1_label' => 'AHORA · GRATIS',
        'home_tier_1_title' => 'Ficha en el directorio y publicaciones en el muro.',
        'home_tier_1_text' => 'Tu tienda por rubro y comuna, con tus novedades.',
        'home_tier_2_label' => 'MÁS ADELANTE',
        'home_tier_2_title' => 'Banner de tienda destacada en la portada.',
        'home_tier_2_text' => 'Condiciones por definir.',
        'home_tier_3_label' => 'MÁS ADELANTE',
        'home_tier_3_title' => 'Colaboraciones con Frozen Rites.',
        'home_tier_3_text' => 'Sorteos, kits de conciertos, posts en conjunto.',
        'home_cta_button' => 'SUMAR MI TIENDA',

        'rituals_title' => 'Rituales',
        'rituals_kicker' => 'RITUAL DIARIO',
        'rituals_intro' => 'Un disco por Ritual, con su ficha y su historia en español y en inglés, igual que en Instagram. Toca uno para abrirlo.',
        'concerts_title' => 'Conciertos',
        'concerts_intro' => 'Lo que se viene en Chile.',
        'community_title' => 'Comunidad',
        'community_intro' => 'Tiendas de gente de la escena, por rubro y por comuna. Aparecer acá es gratis: la idea es apoyarnos entre todos.',
        'wall_title' => 'Muro',
        'wall_intro' => 'Las novedades de las tiendas de la comunidad. Cada tienda nos manda su publicación, la revisamos y sale acá y en las historias de @frozenrites.',
        'fairs_title' => 'Ferias y juntas',
        'fairs_intro' => 'Donde se junta la escena a vender, cambiar y conversar.',
        'fairs_other_title' => 'OTRAS JUNTAS DE LA ESCENA',
        'fairs_other_text' => 'Under The Spell of Chargobar · Placer Infernal Discos · Batalla del Tattoo',
        'fairs_other_note' => 'Fecha y lugar de cada una cuando se confirmen.',
        'join_title' => 'Súmate',
        'join_intro' => '¿Tienes una tienda de la escena o quieres proponer algo? Así funciona.',
        'join_step_1_title' => 'Nos escribes',
        'join_step_1_text' => 'Con el formulario de abajo o por Instagram.',
        'join_step_2_title' => 'Armamos tu ficha',
        'join_step_2_text' => 'Tu tienda queda en el directorio, por rubro y comuna.',
        'join_step_3_title' => 'Publicas en el muro',
        'join_step_3_text' => 'Nos mandas tus novedades, las revisamos y salen en la página y en nuestras historias.',

        'contact_instagram' => 'frozenrites',
        'contact_facebook_label' => 'Immortal Chile',
        'contact_facebook_url' => '',
        'contact_email' => '',
        'notification_email' => '',
        'analytics_ga4_id' => '',

        'footer_left' => 'HAIL THE NIGHT . . .',
        'footer_center' => 'FROZENRITES.CL',
        'footer_right' => '#FrozenRites',
    ];

    /** Keys edited with on/off toggles, stored as '1' / '0'. */
    public const TOGGLES = [
        'home_show_featured',
        'home_show_ritual',
        'home_show_concerts',
        'home_show_rituals_grid',
        'home_show_wall',
        'home_show_cta',
    ];
}
