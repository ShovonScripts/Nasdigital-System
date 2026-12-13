<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $data = array (
  0 => 
  array (
    'key' => 'hero_image',
    'value' => '/nasir.jpg',
  ),
  1 => 
  array (
    'key' => 'hero_image_alt',
    'value' => 'Nasir Uddin',
  ),
  2 => 
  array (
    'key' => 'hero_name',
    'value' => 'Mr Nas',
  ),
  3 => 
  array (
    'key' => 'hero_title',
    'value' => 'Nas Digital',
  ),
  4 => 
  array (
    'key' => 'coffee_enabled',
    'value' => '1',
  ),
  5 => 
  array (
    'key' => 'subtitle_html',
    'value' => 'Founder of Nasir Digital Consultancy Ltd UK & creator of Nas Digital Growth. Helping entrepreneurs build digital income and grow their brands with clear systems, creative strategy, and disciplined execution. Explore our <a href="https://nashub.uk">NasHub portfolio builder</a>, <a href="https://studio.nasdigital.uk/">creative studio</a>, and <a href="https://www.nasdigitalgrowth.com/">digital growth blueprint</a>.',
  ),
  6 => 
  array (
    'key' => 'subtitle_before',
    'value' => 'Founder of Nasir Digital Consultancy Ltd UK & creator of Nas Digital Growth. Helping entrepreneurs build digital income and grow their brands with clear systems, creative strategy, and disciplined execution. Explore our ',
  ),
  7 => 
  array (
    'key' => 'subtitle_links',
    'value' => '[{"text":"NasHub portfolio builder","url":"https:\\/\\/nashub.uk"},{"text":"creative studio","url":"https:\\/\\/studio.nasdigital.uk\\/"},{"text":"digital growth blueprint","url":"https:\\/\\/www.nasdigitalgrowth.com\\/"}]',
  ),
  8 => 
  array (
    'key' => 'subtitle_after',
    'value' => '.',
  ),
  9 => 
  array (
    'key' => 'pills',
    'value' => '[{"label":"@NASDITALGROWTH","url":"https:\\/\\/t.me\\/NASDITALGROWTH","icon":"fa-brands fa-telegram"},{"label":"nasdigital.uk","url":"https:\\/\\/nasdigital.uk","icon":"fa-solid fa-globe"},{"label":"Google Profile","url":"https:\\/\\/share.google\\/cextXfVFRuYHN2jfb","icon":"fa-brands fa-google"}]',
  ),
  10 => 
  array (
    'key' => 'social_links',
    'value' => '[{"label":"Telegram","url":"https:\\/\\/t.me\\/NASDITALGROWTH","icon":"fa-brands fa-telegram"},{"label":"YouTube","url":"https:\\/\\/www.youtube.com\\/@Nasdigitalgrowth","icon":"fa-brands fa-youtube"},{"label":"Facebook","url":"https:\\/\\/www.facebook.com\\/NasDigitalGrowth","icon":"fa-brands fa-facebook-f"},{"label":"Instagram","url":"https:\\/\\/www.instagram.com\\/","icon":"fa-brands fa-instagram"},{"label":"X","url":"https:\\/\\/twitter.com\\/","icon":"fa-brands fa-x-twitter"},{"label":"LinkedIn","url":"https:\\/\\/www.linkedin.com\\/","icon":"fa-brands fa-linkedin-in"}]',
  ),
  11 => 
  array (
    'key' => 'site_name',
    'value' => 'Nas Digital',
  ),
  12 => 
  array (
    'key' => 'site_tagline',
    'value' => 'Digital Growth, NasHub Portfolio Builder & Digital Agency Services',
  ),
  13 => 
  array (
    'key' => 'favicon',
    'value' => '/fav.png',
  ),
  14 => 
  array (
    'key' => 'features_image',
    'value' => '/nasir.jpg',
  ),
  15 => 
  array (
    'key' => 'features_image_alt',
    'value' => 'Nasir Uddin',
  ),
  16 => 
  array (
    'key' => 'features_name',
    'value' => 'Mr Nasir',
  ),
  17 => 
  array (
    'key' => 'features_title',
    'value' => 'Nas Digital Consultancy',
  ),
  18 => 
  array (
    'key' => 'features_description',
    'value' => 'Founder of Nasir Digital Consultancy Ltd UK &amp; creator of Nas Digital Growth. Helping entrepreneurs build digital income and grow their brands with clear systems, creative strategy, and disciplined execution. Explore our NasHub portfolio builder, creative studio, and digital growth blueprint.',
  ),
  19 => 
  array (
    'key' => 'features_content_enabled',
    'value' => '1',
  ),
  20 => 
  array (
    'key' => 'features_ticker_enabled',
    'value' => '1',
  ),
  21 => 
  array (
    'key' => 'features_ticker_text',
    'value' => 'Discover smarter digital growth with Nas Digital.',
  ),
  22 => 
  array (
    'key' => 'features_ticker_link',
    'value' => '/details',
  ),
  23 => 
  array (
    'key' => 'footer_copyright',
    'value' => 'Nas Digital. All rights reserved.',
  ),
  24 => 
  array (
    'key' => 'meta_title',
    'value' => 'Nas Digital — Digital Growth, NasHub Portfolio Builder & Digital Agency Services',
  ),
  25 => 
  array (
    'key' => 'meta_description',
    'value' => 'Nas Digital by Nasir Uddin — UK-based digital growth agency offering web design, portfolio building, creative studio services, business blueprint training, and digital marketing solutions. Build your brand with Nas Digital.',
  ),
  26 => 
  array (
    'key' => 'meta_keywords',
    'value' => 'Nas Digital, Nasir Uddin, digital agency UK, web design, portfolio builder, NasHub, digital growth, business blueprint, creative studio, NDC Agency, brand building, digital marketing',
  ),
  27 => 
  array (
    'key' => 'meta_author',
    'value' => 'Nasir Uddin',
  ),
  28 => 
  array (
    'key' => 'google_analytics_id',
    'value' => '',
  ),
  29 => 
  array (
    'key' => 'hero_slides',
    'value' => '[{"image":"\\/storage\\/site\\/aCkHkWLdxWhZMXadraGyoeOQzfBJ8Vc76guCF3KK.jpg","alt":"","link":""}]',
  ),
  30 => 
  array (
    'key' => 'features_eyebrow',
    'value' => '',
  ),
);

        foreach ($data as $setting) {
            \App\Models\SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }
    }
}