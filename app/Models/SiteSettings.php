<?php

namespace App\Models;

class SiteSettings extends BaseModel
{
    protected string $collectionName = 'site_settings';

    /**
     * Get site settings (always returns one document)
     */
    public function getSettings(): array
    {
        $settings = $this->findOne([]);
        return $settings ?? self::defaults();
    }

    /**
     * Update site settings (upsert)
     */
    public function updateSettings(array $data): bool
    {
        $existing = $this->findOne([]);
        if ($existing) {
            return $this->update((string)$existing['_id'], $data);
        } else {
            $this->insert(array_merge(self::defaults(), $data));
            return true;
        }
    }

    /**
     * Update a specific section
     */
    public function updateSection(string $section, array $data): bool
    {
        $existing = $this->findOne([]);
        if ($existing) {
            return $this->update((string)$existing['_id'], [$section => $data]);
        } else {
            $newData = self::defaults();
            $newData[$section] = $data;
            $this->insert($newData);
            return true;
        }
    }

    public static function defaults(): array
    {
        return [
            'company' => [
                'name' => 'Your Company',
                'tagline' => 'Premium Digital Solutions',
                'description' => '',
                'logo' => ['url' => '', 'publicId' => ''],
                'logoWhite' => ['url' => '', 'publicId' => ''],
                'favicon' => ['url' => '', 'publicId' => ''],
            ],
            'contact' => [
                'email' => '',
                'phone' => '',
                'address' => '',
                'city' => '',
                'country' => '',
                'mapEmbed' => '',
            ],
            'social' => [
                'facebook' => '',
                'twitter' => '',
                'instagram' => '',
                'linkedin' => '',
                'youtube' => '',
                'github' => '',
                'dribbble' => '',
                'behance' => '',
            ],
            'hero' => [
                'eyebrow' => 'Welcome to Our Agency',
                'headline' => 'We Create Digital Experiences',
                'subheadline' => 'Transforming businesses through innovative design and technology.',
                'ctaPrimary' => ['text' => 'View Our Work', 'url' => '/projects'],
                'ctaSecondary' => ['text' => 'Get In Touch', 'url' => '/contact'],
                'image' => ['url' => '', 'publicId' => ''],
                'stats' => [
                    ['label' => 'Years Experience', 'value' => '10+'],
                    ['label' => 'Projects Delivered', 'value' => '200+'],
                    ['label' => 'Happy Clients', 'value' => '50+'],
                    ['label' => 'Awards Won', 'value' => '15+'],
                ],
            ],
            'about' => [
                'story' => 'We are a team of passionate creators, strategists, and technologists dedicated to building exceptional digital products.',
                'mission' => 'To empower businesses with cutting-edge digital solutions that drive growth and deliver exceptional user experiences.',
                'vision' => 'To be the most trusted digital transformation partner for forward-thinking brands globally.',
                'image' => ['url' => '', 'publicId' => ''],
                'values' => [
                    ['title' => 'Innovation', 'description' => 'We constantly push boundaries to find better solutions.'],
                    ['title' => 'Transparency', 'description' => 'We believe in open and honest communication.'],
                    ['title' => 'Quality', 'description' => 'We deliver nothing but the best for our clients.']
                ],
                'whyChooseUs' => [
                    ['title' => 'Proven Track Record', 'description' => 'Over 100 successful projects delivered.'],
                    ['title' => 'Expert Team', 'description' => 'Industry veterans with years of experience.']
                ]
            ],
            'pricing' => [
                [
                    'title' => 'Basic',
                    'price' => '$499',
                    'period' => '/mo',
                    'description' => 'Perfect for small businesses just getting started online.',
                    'icon' => 'fa-solid fa-seedling',
                    'isFeatured' => false,
                    'features' => [
                        ['text' => 'Single Page Website', 'included' => true],
                        ['text' => 'Basic SEO Setup', 'included' => true],
                        ['text' => '1 Month Support', 'included' => true],
                        ['text' => 'Custom E-commerce', 'included' => false],
                        ['text' => 'Advanced Analytics', 'included' => false]
                    ],
                    'buttonText' => 'Get Started',
                    'buttonUrl' => '/contact'
                ],
                [
                    'title' => 'Pro',
                    'price' => '$999',
                    'period' => '/mo',
                    'description' => 'Comprehensive solutions for growing digital brands.',
                    'icon' => 'fa-solid fa-rocket',
                    'isFeatured' => true,
                    'features' => [
                        ['text' => 'Up to 5 Pages', 'included' => true],
                        ['text' => 'Advanced SEO', 'included' => true],
                        ['text' => '6 Months Support', 'included' => true],
                        ['text' => 'Content Management', 'included' => true],
                        ['text' => 'Custom E-commerce', 'included' => false]
                    ],
                    'buttonText' => 'Get Started',
                    'buttonUrl' => '/contact'
                ],
                [
                    'title' => 'Business',
                    'price' => '$1,999',
                    'period' => '/mo',
                    'description' => 'Full-scale digital presence for established companies.',
                    'icon' => 'fa-solid fa-briefcase',
                    'isFeatured' => false,
                    'features' => [
                        ['text' => 'Up to 15 Pages', 'included' => true],
                        ['text' => 'E-commerce Integration', 'included' => true],
                        ['text' => '1 Year Support', 'included' => true],
                        ['text' => 'Custom Animations', 'included' => true],
                        ['text' => 'Analytics Dashboard', 'included' => true]
                    ],
                    'buttonText' => 'Get Started',
                    'buttonUrl' => '/contact'
                ],
                [
                    'title' => 'Enterprise',
                    'price' => 'Custom',
                    'period' => '',
                    'description' => 'Tailored solutions for complex technical requirements.',
                    'icon' => 'fa-solid fa-building',
                    'isFeatured' => false,
                    'features' => [
                        ['text' => 'Unlimited Pages', 'included' => true],
                        ['text' => 'Custom Web Apps', 'included' => true],
                        ['text' => '24/7 Priority Support', 'included' => true],
                        ['text' => 'Dedicated Manager', 'included' => true],
                        ['text' => 'SLA Guarantee', 'included' => true]
                    ],
                    'buttonText' => 'Contact Us',
                    'buttonUrl' => '/contact'
                ]
            ],
            'process' => [
                ['step' => '01', 'title' => 'Discover', 'description' => 'We learn about your goals and challenges.'],
                ['step' => '02', 'title' => 'Strategize', 'description' => 'We create a roadmap for success.'],
                ['step' => '03', 'title' => 'Design', 'description' => 'We craft beautiful user experiences.'],
                ['step' => '04', 'title' => 'Build', 'description' => 'We develop with clean, scalable code.'],
                ['step' => '05', 'title' => 'Launch', 'description' => 'We deploy and ensure everything works.'],
                ['step' => '06', 'title' => 'Grow', 'description' => 'We optimize and scale your solution.'],
            ],
            'footer' => [
                'text' => '© ' . date('Y') . ' Your Company. All rights reserved.',
                'showNewsletter' => false,
                'quick_links_active' => true,
            ],
            'footer_links' => [
                ['title' => 'Home', 'url' => '/', 'is_active' => true],
                ['title' => 'About Us', 'url' => '/about', 'is_active' => true],
                ['title' => 'Services', 'url' => '/services', 'is_active' => true],
                ['title' => 'Portfolio', 'url' => '/projects', 'is_active' => true],
            ],
            'portfolio' => [
                'is_active' => true,
            ],
            'hero_clients' => [
                'is_active' => true,
            ],
            'services_page' => [
                'is_active' => true,
            ],
            'seo' => [
                'defaultTitle' => 'Your Company — Premium Digital Solutions',
                'titleSuffix' => ' | Your Company',
                'defaultDescription' => 'We create premium digital experiences for forward-thinking businesses.',
                'defaultKeywords' => 'web design, development, digital agency, branding',
                'ogImage' => ['url' => '', 'publicId' => ''],
                'googleAnalytics' => '',
            ],
        ];
    }
}
