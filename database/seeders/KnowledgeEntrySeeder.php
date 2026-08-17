<?php

namespace Database\Seeders;

use App\Models\KnowledgeEntry;
use Illuminate\Database\Seeder;

class KnowledgeEntrySeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            [
                'category' => 'about_founder',
                'content' => "Mr. Nas (Nasir Uddin) is the Founder of Nas Digital and Nasir Digital Consultancy Ltd UK.\nHe is a digital growth strategist, entrepreneur, and mentor who helps individuals and businesses build sustainable digital income streams and grow their brands.\nHe was born in Bangladesh and now operates internationally from the United Kingdom.\nMr. Nas is passionate about entrepreneurship, personal branding, digital marketing, and AI automation.\nHis mission is to empower people with the tools, systems, and mindset needed to succeed in the digital economy.\nHe believes in disciplined execution, creative strategy, and continuous learning.\nHe shares his knowledge through training programs, YouTube videos, and his Digital Growth Blueprint.\nMr. Nas is approachable, business-minded, and committed to helping others achieve financial freedom through digital business.",
                'keywords' => 'nasir uddin, founder, mr nas, entrepreneur, digital strategist, mentor, ceo, owner, bio, who is',
            ],
            [
                'category' => 'about_nasdigital',
                'content' => "Nas Digital is a UK-based digital growth agency founded by Mr. Nas (Nasir Uddin).\nNas Digital offers a range of services including web design and development, portfolio building, branding,\ncreative studio services, digital marketing, business strategy consulting, and AI automation.\nThe company operates multiple brands and platforms including NasHub, NDC Agency, Creative Studio, and Digital Growth Blueprint.\nNas Digital is based in the United Kingdom and serves clients worldwide.\nThe official website is https://nasdigital.uk",
                'keywords' => 'nas digital, agency, company, business, uk, what is nas digital, about nas digital, services, digital agency',
            ],
            [
                'category' => 'services',
                'content' => "Nas Digital provides the following services:\n\n1. Web Design and Development - Custom websites, landing pages, and web applications. Visit https://wealth-creation.nasdigital.uk/\n2. NasHub Portfolio Builder - Build your personal portfolio website and host it live. Visit https://nashub.uk\n3. Creative Studio Services - Premium design, development, and creative services for brands. Visit https://studio.nasdigital.uk/\n4. Digital Growth Blueprint Training - Complete training system to build sustainable digital income streams. Visit https://www.nasdigitalgrowth.com/\n5. Business Growth Strategy - Full-service digital agency for growth and strategy. Visit https://ndc-agency.co.uk/\n6. Digital Marketing - Social media marketing, content creation, and digital advertising.\n7. Branding - Personal and business branding services.\n8. AI Automation - AI-powered solutions for business automation.\n9. Digital Consulting - One-on-one consulting for business strategy and digital growth.",
                'keywords' => 'services, web design, development, portfolio, branding, digital marketing, consulting, training, what services, offer, pricing, cost',
            ],
            [
                'category' => 'portfolio_builder',
                'content' => "NasHub is a portfolio builder platform available at https://nashub.uk\nIt allows you to build your personal portfolio website and host it live at your own link.\nNasHub helps professionals, freelancers, and businesses showcase their work online.\nThe platform is designed to be easy to use and quick to set up.\nFor pricing and features, visit https://nashub.uk",
                'keywords' => 'nashub, portfolio, build portfolio, personal website, showcase, hosting',
            ],
            [
                'category' => 'training_program',
                'content' => "The Digital Growth Blueprint is a complete training system by Mr. Nas available at https://www.nasdigitalgrowth.com/\nIt teaches you how to build sustainable digital income streams from scratch.\nThe program covers digital business fundamentals, content creation, marketing strategies, and scaling techniques.\nIt is designed for beginners and intermediate entrepreneurs who want to earn online.\nThe training includes actionable steps, real-world examples, and ongoing support.",
                'keywords' => 'digital growth blueprint, training, program, course, learn, earn online, digital income, online business',
            ],
            [
                'category' => 'contact',
                'content' => "You can contact Mr. Nas and the Nas Digital team through the following channels:\n\n- Telegram: https://t.me/NASDITALGROWTH (Best for quick support and updates)\n- Email: contact@nasdigital.uk (For business inquiries and partnerships)\n- YouTube: https://www.youtube.com/@Nasdigitalgrowth (Free training videos)\n- Facebook: https://www.facebook.com/NasDigitalGrowth (Community updates)\n- Google Business Profile for Nas Digital Consultancy Ltd\n\nFor consultations or business inquiries, the quickest way to get a response is through Telegram.",
                'keywords' => 'contact, email, telegram, phone, reach, message, get in touch, support, consultation',
            ],
            [
                'category' => 'pricing',
                'content' => "For pricing inquiries, please visit the specific service websites:\n\n- Website Development: https://wealth-creation.nasdigital.uk/\n- NasHub Portfolio: https://nashub.uk\n- Creative Studio: https://studio.nasdigital.uk/\n- Digital Growth Blueprint: https://www.nasdigitalgrowth.com/\n- Agency Services: https://ndc-agency.co.uk/\n\nFor custom pricing or packages, contact via Telegram at https://t.me/NASDITALGROWTH or email contact@nasdigital.uk",
                'keywords' => 'pricing, cost, price, how much, fees, packages, plans, rates, payment',
            ],
            [
                'category' => 'location',
                'content' => "Nas Digital is based in the United Kingdom.\nNasir Digital Consultancy Ltd UK is a registered company in the UK.\nMr. Nas operates internationally and serves clients worldwide.\nThe business primarily works remotely with international clients.",
                'keywords' => 'location, address, office, where, based, uk, london, international, remote',
            ],
            [
                'category' => 'business_hours',
                'content' => "Nas Digital operates with flexible business hours to serve international clients.\nFor the quickest response, reach out via Telegram at https://t.me/NASDITALGROWTH\nResponse times are typically within a few hours during business days.\nFor urgent inquiries, Telegram is the recommended channel.",
                'keywords' => 'hours, business hours, working hours, when, availability, response time',
            ],
            [
                'category' => 'nashub',
                'content' => "NasHub is a portfolio builder platform available at https://nashub.uk\nIt is designed for professionals, freelancers, and businesses to create their online presence.\nFeatures include customizable templates, live hosting, and personal domain support.\nThis is part of the Nas Digital ecosystem of digital tools and services.",
                'keywords' => 'nashub, portfolio builder, personal website, showcase, what is nashub',
            ],
            [
                'category' => 'ndc_agency',
                'content' => "NDC Agency (Nas Digital Consultancy Agency) is the full-service digital agency arm of Nas Digital.\nAvailable at https://ndc-agency.co.uk/\nIt specializes in business growth strategy, digital transformation, and marketing solutions.\nNDC Agency serves businesses looking to scale their digital presence.",
                'keywords' => 'ndc agency, agency, consultancy, business growth, strategy, full service, ndc',
            ],
            [
                'category' => 'creative_studio',
                'content' => "The Creative Studio by Nas Digital offers premium design and creative services.\nAvailable at https://studio.nasdigital.uk/\nServices include graphic design, video editing, brand identity, and visual content creation.\nIt serves both individuals and businesses who need professional creative work.",
                'keywords' => 'creative studio, design, creative, studio, graphics, video, brand identity, premium design',
            ],
            [
                'category' => 'stake_by_nas',
                'content' => "Stake By Nas is an investment and staking platform available at https://stake.nasdigital.uk/\nIt is described as the smarter way to invest in real estate.\nThis is part of the Nas Digital ecosystem of digital businesses.",
                'keywords' => 'stake, staking, investment, real estate, stake by nas, invest',
            ],
            [
                'category' => 'growth_blog',
                'content' => "The Growth Blog by Nas Digital is available at https://nasdigitalgrowth.co.uk/\nIt features articles and insights about digital systems, marketing, and business growth.\nContent is written to provide actionable advice for entrepreneurs and business owners.",
                'keywords' => 'blog, articles, growth blog, insights, digital systems, marketing tips',
            ],
            [
                'category' => 'youtube',
                'content' => "Mr. Nas runs a YouTube channel at https://www.youtube.com/@Nasdigitalgrowth\nThe channel features weekly videos on digital growth strategies, case studies, and actionable tips.\nIt is a free resource for anyone looking to learn about digital business and marketing.",
                'keywords' => 'youtube, videos, channel, free training, video tutorials, subscribe',
            ],
            [
                'category' => 'online_business',
                'content' => "Mr. Nas teaches people how to start and grow online businesses.\nThe Digital Growth Blueprint at https://www.nasdigitalgrowth.com/ is his main training program.\nHe covers topics like:\n- How to start an online business from scratch\n- Digital marketing strategies\n- Content creation and personal branding\n- Building multiple income streams\n- AI automation for business\n- Website development and portfolio building\n\nThe best place to start is the Digital Growth Blueprint or his free YouTube content.",
                'keywords' => 'online business, start business, earn online, make money, digital income, passive income, side hustle, entrepreneurship',
            ],
            [
                'category' => 'ai_automation',
                'content' => "Nas Digital offers AI automation services to help businesses streamline their operations.\nThis includes chatbots, workflow automation, AI-powered content creation, and process optimization.\nMr. Nas believes AI is a key tool for modern business growth and efficiency.",
                'keywords' => 'ai, automation, chatbot, artificial intelligence, workflow, process automation, ai automation',
            ],
            [
                'category' => 'consultation',
                'content' => "Mr. Nas offers business consultation services.\nFor consultations, you can:\n1. Send a message via Telegram at https://t.me/NASDITALGROWTH\n2. Email contact@nasdigital.uk\n3. Reach out through any of the social media channels\n\nConsultations cover business strategy, digital growth, personal branding, and online business setup.",
                'keywords' => 'consultation, book consultation, meeting, call, talk, strategy session, one on one',
            ],
            [
                'category' => 'company_info',
                'content' => "Nasir Digital Consultancy Ltd UK is the registered company behind Nas Digital.\nCompany Type: Private Limited Company\nJurisdiction: United Kingdom\nMr. Nas (Nasir Uddin) is the Founder and Director.\nThe company operates multiple brands: Nas Digital, NasHub, NDC Agency, Creative Studio, Stake By Nas, and Digital Growth Blueprint.",
                'keywords' => 'company, registered, limited, uk company, legal, official, nasir digital consultancy',
            ],
        ];

        foreach ($entries as $entry) {
            KnowledgeEntry::updateOrCreate(
                ['category' => $entry['category']],
                $entry
            );
        }
    }
}