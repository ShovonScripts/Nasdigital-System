<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $data = array (
  0 => 
  array (
    'title' => 'Digital Wealth Creation',
    'sub' => 'Online Income Opportunity',
    'url' => 'https://wealth-creation.nasdigital.uk/',
    'about' => 'Your gateway to online income opportunities and digital wealth creation.',
    'icon' => 'fa-solid fa-house',
    'sort_order' => 1,
    'is_active' => true,
  ),
  1 => 
  array (
    'title' => 'NasHub',
    'sub' => 'Build your portfolio',
    'url' => 'https://nashub.uk',
    'about' => 'Build your personal portfolio website and host it live at your own link.',
    'icon' => 'fa-solid fa-user',
    'sort_order' => 2,
    'is_active' => true,
  ),
  2 => 
  array (
    'title' => 'Easy Payment Gateway',
    'sub' => 'Website Payment Solutions',
    'url' => 'https://payment-gateway.nasdigital.uk/',
    'about' => 'Accept payments directly from your website with ease and security.',
    'icon' => 'fa-solid fa-credit-card',
    'sort_order' => 3,
    'is_active' => true,
  ),
  3 => 
  array (
    'title' => 'Stake By Nas',
    'sub' => 'Investment & Staking',
    'url' => 'https://stake.nasdigital.uk/',
    'about' => 'The smarter way to invest in real estate.',
    'icon' => 'fa-solid fa-chart-line',
    'sort_order' => 4,
    'is_active' => true,
  ),
  4 => 
  array (
    'title' => '212 Trading Platform',
    'sub' => 'ETFs, CFDs & ISA Stocks',
    'url' => 'https://212.nasdigital.uk/',
    'about' => 'Trade ETFs, CFDs, and ISA stocks with a modern investment platform.',
    'icon' => 'fa-solid fa-chart-simple',
    'sort_order' => 5,
    'is_active' => true,
  ),
  5 => 
  array (
    'title' => 'Nas Digital Growth Blueprint',
    'sub' => 'Program & system',
    'url' => 'https://www.nasdigitalgrowth.com/',
    'about' => 'Complete blueprint training system to build sustainable digital income streams.',
    'icon' => 'fa-solid fa-diagram-project',
    'sort_order' => 6,
    'is_active' => true,
  ),
  6 => 
  array (
    'title' => 'Free Weekly Webinar',
    'sub' => 'Online Business Opportunities',
    'url' => 'https://digitalgrowthcommunity.mykajabi.com/getstarted',
    'about' => 'Free weekly webinar covering online business opportunities and digital growth insights.',
    'icon' => 'fa-solid fa-video',
    'sort_order' => 7,
    'is_active' => true,
  ),
  7 => 
  array (
    'title' => 'NDC Agency',
    'sub' => 'Agency Services',
    'url' => 'https://ndc-agency.co.uk/',
    'about' => 'Full-service digital agency specializing in growth and strategy.',
    'icon' => 'fa-solid fa-building',
    'sort_order' => 8,
    'is_active' => true,
  ),
  8 => 
  array (
    'title' => 'Creative Studio',
    'sub' => 'Digital services',
    'url' => 'https://studio.nasdigital.uk/',
    'about' => 'Premium design, development, and creative services for brands and businesses.',
    'icon' => 'fa-solid fa-briefcase',
    'sort_order' => 9,
    'is_active' => true,
  ),
  9 => 
  array (
    'title' => 'Growth Blog',
    'sub' => 'Articles & insights',
    'url' => 'https://nasdigitalgrowth.co.uk/',
    'about' => 'Actionable articles and insights about digital systems, marketing, and business growth.',
    'icon' => 'fa-solid fa-pen-nib',
    'sort_order' => 10,
    'is_active' => true,
  ),
  10 => 
  array (
    'title' => 'Mindvalley Picks',
    'sub' => 'Curated learning',
    'url' => 'https://mindvalley.nasdigital.uk/',
    'about' => 'Hand-picked learning recommendations and resources for personal and professional development.',
    'icon' => 'fa-solid fa-book-open',
    'sort_order' => 11,
    'is_active' => true,
  ),
  11 => 
  array (
    'title' => 'YouTube Channel',
    'sub' => 'Free training',
    'url' => 'https://www.youtube.com/@Nasdigitalgrowth',
    'about' => 'Weekly videos on digital growth strategies, case studies, and actionable tips.',
    'icon' => 'fa-brands fa-youtube',
    'sort_order' => 12,
    'is_active' => true,
  ),
  12 => 
  array (
    'title' => 'Facebook Page',
    'sub' => 'Updates & posts',
    'url' => 'https://www.facebook.com/NasDigitalGrowth',
    'about' => 'Community content, updates, and discussions about digital business growth.',
    'icon' => 'fa-brands fa-facebook-f',
    'sort_order' => 13,
    'is_active' => true,
  ),
  13 => 
  array (
    'title' => 'Telegram',
    'sub' => 'Support & updates',
    'url' => 'https://t.me/NASDITALGROWTH',
    'about' => 'Message for support, updates, or consultations via Telegram.',
    'icon' => 'fa-brands fa-telegram',
    'sort_order' => 14,
    'is_active' => true,
  ),
  14 => 
  array (
    'title' => 'Email Contact',
    'sub' => 'Direct communication',
    'url' => 'mailto:contact@nasdigital.uk',
    'about' => 'Send an email for business inquiries, partnerships, or detailed questions.',
    'icon' => 'fa-solid fa-envelope',
    'sort_order' => 15,
    'is_active' => true,
  ),
);

        foreach ($data as $link) {
        \App\Models\SiteLink::updateOrCreate(
            ['title' => $link['title']],
            $link
        );
    }
    }
}