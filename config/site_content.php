<?php

// Fields are grouped by editor. Each entry contains a label, default and optional input type.
$menu = [
    ['Home', '/'],
    ['Properties', '/properties'],
    ['About', '/about'],
    ['Contact', '/contact'],
    ['Add Property', '/add-property'],
];
$links = [];
foreach (['navigation' => 5, 'quick_links' => 4] as $group => $count) {
    foreach (array_slice($menu, 0, $count) as $index => [$label, $url]) {
        $slot = $index + 1;
        $links[$group]["{$group}_{$slot}_label"] = ["Link $slot text", $label, 'label'];
        $links[$group]["{$group}_{$slot}_url"] = ["Link $slot destination", $url, 'url'];
    }
}

return [
    'website' => [
        'branding' => [
            'logo' => ['Website logo', null, 'image'],
            'favicon' => ['Browser icon (square PNG recommended)', null, 'image'],
        ],
        'search_preview' => [
            'seo_title' => ['Homepage browser title', ''],
            'seo_description' => ['Homepage description', 'Find premium properties for sale and rent across Sri Lanka.', 'textarea'],
        ],
        ...$links,
    ],
    'pages' => [
        'about' => [
            'about_heading' => ['Heading', 'About {site}'],
            'about_body' => ['Introduction', "{site} is Sri Lanka's premier real estate marketplace, connecting buyers, sellers, and renters across all nine provinces. Our mission is to make property transactions transparent, fast, and trustworthy.", 'textarea'],
            'about_details' => ['Additional information', "Whether you're looking for a luxury apartment in Colombo, land in Kandy, or a commercial space in Galle, we have verified listings to match your needs.", 'textarea'],
            'about_image' => ['About image', null, 'image'],
            'about_title' => ['Browser title', 'About Us'],
            'about_description' => ['Search description', 'Learn more about {site}, your trusted real estate partner in Sri Lanka.'],
        ],
        'contact' => [
            'contact_heading' => ['Heading', 'Contact Us'],
            'contact_intro' => ['Introduction', 'Have questions about a property or need help with your submission? Reach out to our team.', 'textarea'],
            'contact_form_heading' => ['Form heading', 'Send a Message'],
            'contact_submit' => ['Submit button', 'Send Message'],
            'contact_title' => ['Browser title', 'Contact Us'],
            'contact_description' => ['Search description', 'Get in touch with the {site} team.'],
        ],
    ],
    'homepage' => [
        'hero' => [
            'hero_caption' => ['Image caption', 'Luxury Apartment, Colombo'],
            'hero_search_label' => ['First button text', 'Search Properties'],
            'hero_search_url' => ['First button destination', '/properties', 'url'],
            'hero_list_label' => ['Second button text', 'List Your Property'],
            'hero_list_url' => ['Second button destination', '/add-property', 'url'],
        ],
        'featured' => ['featured_count' => ['Number of properties', 8, 'number']],
        'latest' => ['latest_count' => ['Number of properties', 8, 'number']],
        'categories' => [
            'category_land' => ['Land label', 'Land'],
            'category_house' => ['House label', 'House'],
            'category_apartment' => ['Apartment label', 'Apartment'],
            'category_commercial' => ['Commercial label', 'Commercial Property'],
            'category_other' => ['Other label', 'Other Property'],
        ],
        'why' => [
            'why_1_title' => ['First card heading', 'Verified Listings'],
            'why_1_text' => ['First card description', 'All properties are verified and approved by our team.'],
            'why_2_title' => ['Second card heading', 'Fast Approval'],
            'why_2_text' => ['Second card description', 'Quick property submission and approval process.'],
            'why_3_title' => ['Third card heading', 'Best Prices'],
            'why_3_text' => ['Third card description', 'Competitive prices for sale and rent.'],
        ],
        'cta' => [
            'cta_label' => ['Button text', 'Submit Property'],
            'cta_url' => ['Button destination', '/add-property', 'url'],
        ],
    ],
    'slideshow' => [
        'offers' => [
            'offers_heading' => ['Heading', 'Exclusive Property Offers'],
            'offers_subheading' => ['Subheading', 'Explore special offers on homes and land across Sri Lanka.'],
        ],
    ],
];
