<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FeatureCardSeeder extends Seeder
{
    public function run(): void
    {
        $data = array (
  0 => 
  array (
    'type' => 'youtube',
    'title' => 'Top 7 AI Side Hustles for 2026',
    'image' => NULL,
    'link' => NULL,
    'cta_label' => NULL,
    'options' => 
    array (
      'youtube' => 'https://youtu.be/tUS53aHfWZQ?si=vvV0JDbcrZWEh7LR',
    ),
    'is_active' => true,
    'sort_order' => 1,
  ),
  1 => 
  array (
    'type' => 'youtube',
    'title' => 'Why the Rich Get Richer and Poor Stay Poor | 5 Laws of Gold',
    'image' => NULL,
    'link' => NULL,
    'cta_label' => NULL,
    'options' => 
    array (
      'youtube' => 'https://youtu.be/SgFxp5AfW5Q?si=43s0j6xKtm3lV4tc',
    ),
    'is_active' => true,
    'sort_order' => 2,
  ),
);

        foreach ($data as $card) {
        \App\Models\FeatureCard::updateOrCreate(
            ['title' => $card['title']],
            $card
        );
    }
    }
}