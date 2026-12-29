<?php

return [
    'residential' => [
        'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=85',
        'reference_images' => [
            'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=85',
            'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85',
            'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1200&q=85',
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=85',
        ],
        'types' => [
            '1 BHK Flat', '2 BHK Flat', '3 BHK Flat', '4 BHK Flat',
            'Studio Apartment', 'Residential Apartment', 'Independent House', 'Penthouse',
        ],
        'fields' => [
            'bhk' => ['BHK', 'text'],
            'bedrooms' => ['Bedrooms', 'text'],
            'bathrooms' => ['Bathrooms', 'text'],
            'balcony' => ['Balcony', 'bool'],
            'total_floors' => ['Total floors', 'text'],
        ],
    ],
    'commercial' => [
        'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1600&q=85',
        'reference_images' => [
            'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=85',
            'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=85',
            'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=85',
        ],
        'types' => [
            'Commercial Shop', 'Retail Shop', 'Office Space', 'Commercial Unit', 'Showroom',
            'Clinic', 'Small Business Space', 'Commercial Building', 'Warehouse',
        ],
        'fields' => [
            'frontage' => ['Shop frontage (ft)', 'text'],
            'road_facing' => ['Road-facing', 'bool'],
            'washroom' => ['Washroom', 'bool'],
            'electricity' => ['Electricity connection', 'bool'],
            'water' => ['Water availability', 'bool'],
            'business_suitability' => ['Suitable for', 'text'],
        ],
    ],
];
