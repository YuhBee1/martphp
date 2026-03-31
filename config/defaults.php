<?php
/**
 * Default data — used when database is unavailable or empty.
 * Mirrors the original products.js DEFAULT_PRODUCTS / DEFAULT_CATEGORIES.
 */

function default_categories(): array {
    return [
        ['id' => 1,  'name' => 'Accessories',        'image' => 'images/logo.png', 'description' => 'Cables, chargers & gadget accessories'],
        ['id' => 2,  'name' => 'Adult Items',         'image' => 'images/logo.png', 'description' => 'Age-restricted products — 18+ only', 'age_restricted' => true],
        ['id' => 3,  'name' => 'Air Conditioners',    'image' => 'images/logo.png', 'description' => 'Split units, standing & portable ACs'],
        ['id' => 4,  'name' => 'Baby & Kids',         'image' => 'images/logo.png', 'description' => 'Baby gear, toys & nursery items'],
        ['id' => 5,  'name' => 'Computers & Laptops', 'image' => 'images/logo.png', 'description' => 'Laptops, desktops & peripherals'],
        ['id' => 6,  'name' => 'Electronics',         'image' => 'images/logo.png', 'description' => 'TVs, audio, cameras & more'],
        ['id' => 7,  'name' => 'Fans & Cooling',      'image' => 'images/logo.png', 'description' => 'Ceiling fans, standing & desk fans'],
        ['id' => 8,  'name' => 'Furniture & Decor',   'image' => 'images/logo.png', 'description' => 'Sofas, beds & home décor'],
        ['id' => 9,  'name' => 'Generators & Power',  'image' => 'images/logo.png', 'description' => 'Generators, inverters & solar'],
        ['id' => 10, 'name' => 'Home Appliances',     'image' => 'images/logo.png', 'description' => 'Fridges, washing machines & cookers'],
        ['id' => 11, 'name' => 'Kitchen Appliances',  'image' => 'images/logo.png', 'description' => 'Blenders, microwaves & ovens'],
        ['id' => 12, 'name' => 'Lighting',            'image' => 'images/logo.png', 'description' => 'Bulbs, lamps & outdoor lighting'],
        ['id' => 13, 'name' => 'Personal Care',       'image' => 'images/logo.png', 'description' => 'Grooming, skincare & health devices'],
        ['id' => 14, 'name' => 'Phones & Tablets',    'image' => 'images/logo.png', 'description' => 'Smartphones, tablets & accessories'],
        ['id' => 15, 'name' => 'Security Systems',    'image' => 'images/logo.png', 'description' => 'CCTV, alarms & smart locks'],
        ['id' => 16, 'name' => 'Sports & Fitness',    'image' => 'images/logo.png', 'description' => 'Exercise equipment & accessories'],
    ];
}

function default_products(): array {
    return [
        ['id' => 13, 'name' => '1.5HP Inverter Split AC',        'category' => 'Air Conditioners',   'price' => 320000,  'image' => 'images/logo.png', 'badge' => 'BESTSELLER', 'description' => '1.5HP inverter split air conditioner with R32 refrigerant, 5-star energy rating, auto-restart, sleep mode, self-cleaning, anti-bacterial filter and 4-way air distribution.', 'stock' => 'in-stock', 'stock_qty' => 24, 'featured' => true],
        ['id' => 5,  'name' => '4-Burner Gas Cooker with Oven',  'category' => 'Home Appliances',    'price' => 185000,  'image' => 'images/logo.png', 'badge' => null,         'description' => 'Stainless steel 4-burner gas cooker with full glass oven, auto-ignition, flame failure device, rotisserie grill and tempered glass lid.', 'stock' => 'in-stock', 'stock_qty' => 6, 'featured' => false],
        ['id' => 1,  'name' => '55" 4K UHD Smart TV',            'category' => 'Electronics',        'price' => 420000,  'image' => 'images/logo.png', 'badge' => 'BESTSELLER', 'description' => '55-inch 4K Ultra HD Smart TV with HDR10, built-in Wi-Fi, Netflix & YouTube access, 3 HDMI ports and Dolby Audio surround sound.', 'stock' => 'in-stock', 'stock_qty' => 16, 'featured' => true],
        ['id' => 15, 'name' => '2.5KVA Pure Sine Wave Inverter', 'category' => 'Generators & Power', 'price' => 195000,  'image' => 'images/logo.png', 'badge' => null,         'description' => '2500VA pure sine wave inverter with 24V input, built-in MPPT solar charge controller, USB charging port, LCD display and battery protection system.', 'stock' => 'in-stock', 'stock_qty' => 38, 'featured' => false],
        ['id' => 14, 'name' => '5KVA Silent Generator',          'category' => 'Generators & Power', 'price' => 620000,  'image' => 'images/logo.png', 'badge' => 'PREMIUM',    'description' => '5KVA soundproof diesel generator with electric start, ATS compatibility, 12-hour run time on full tank, AVR voltage regulation and 4 outlets.', 'stock' => 'in-stock', 'stock_qty' => 31, 'featured' => true],
        ['id' => 18, 'name' => 'CCTV 8-Camera Security Kit',     'category' => 'Security Systems',   'price' => 280000,  'image' => 'images/logo.png', 'badge' => 'HOT',        'description' => 'Complete 8-camera 5MP CCTV system with 2TB NVR, night vision up to 40m, weatherproof cameras, motion detection alerts, remote viewing via mobile app.', 'stock' => 'in-stock', 'stock_qty' => 21, 'featured' => false],
        ['id' => 16, 'name' => 'DC Ceiling Fan with LED Light',  'category' => 'Fans & Cooling',     'price' => 85000,   'image' => 'images/logo.png', 'badge' => 'NEW',        'description' => '56-inch DC motor ceiling fan with 18W integrated LED light, remote control, 6-speed settings, silent operation, reversible motor.', 'stock' => 'in-stock', 'stock_qty' => 7, 'featured' => false],
        ['id' => 4,  'name' => 'Front Load Washing Machine 8kg', 'category' => 'Home Appliances',    'price' => 430000,  'image' => 'images/logo.png', 'badge' => 'NEW',        'description' => '8kg front-loading washing machine with 15 wash programs, quick-wash 30-min cycle, steam clean function, and anti-vibration technology.', 'stock' => 'in-stock', 'stock_qty' => 37, 'featured' => false],
        ['id' => 9,  'name' => 'HP LaserJet Pro Printer',        'category' => 'Computers & Laptops','price' => 145000,  'image' => 'images/logo.png', 'badge' => null,         'description' => 'Monochrome laser printer with wireless printing, automatic two-sided printing, 35-page auto document feeder, mobile printing via HP Smart app.', 'stock' => 'in-stock', 'stock_qty' => 34, 'featured' => false],
        ['id' => 12, 'name' => 'High-Speed Blender 2L',          'category' => 'Kitchen Appliances', 'price' => 55000,   'image' => 'images/logo.png', 'badge' => 'HOT',        'description' => 'Professional 2-litre blender with 1500W motor, 6-blade stainless steel assembly, 5-speed settings + pulse, BPA-free Tritan jar.', 'stock' => 'in-stock', 'stock_qty' => 17, 'featured' => false],
        ['id' => 6,  'name' => 'iPhone 15 Pro Max 256GB',        'category' => 'Phones & Tablets',   'price' => 1150000, 'image' => 'images/logo.png', 'badge' => 'PREMIUM',    'description' => 'Apple iPhone 15 Pro Max with A17 Pro chip, 48MP triple camera system with 5x optical zoom, titanium design, Action Button, USB-C.', 'stock' => 'in-stock', 'stock_qty' => 13, 'featured' => true],
        ['id' => 17, 'name' => 'L-Shape Sectional Sofa',         'category' => 'Furniture & Decor',  'price' => 480000,  'image' => 'images/logo.png', 'badge' => null,         'description' => 'Modern L-shaped sectional sofa in premium leatherette upholstery, high-density foam cushions, solid hardwood frame and 6-seater capacity.', 'stock' => 'in-stock', 'stock_qty' => 14, 'featured' => false],
        ['id' => 8,  'name' => 'MacBook Air M2 13" 256GB',       'category' => 'Computers & Laptops','price' => 1250000, 'image' => 'images/logo.png', 'badge' => 'BESTSELLER', 'description' => 'Apple MacBook Air with M2 chip, 8GB RAM, 256GB SSD, 13.6-inch Liquid Retina display, MagSafe charging, up to 18-hour battery life.', 'stock' => 'in-stock', 'stock_qty' => 27, 'featured' => true],
        ['id' => 11, 'name' => 'Microwave Oven 30L',             'category' => 'Kitchen Appliances', 'price' => 98000,   'image' => 'images/logo.png', 'badge' => null,         'description' => '30-litre microwave with grill function, convection cooking, 8 auto-cook menus, child safety lock, LED interior light.', 'stock' => 'in-stock', 'stock_qty' => 10, 'featured' => false],
        ['id' => 7,  'name' => 'Samsung Galaxy Tab S9',           'category' => 'Phones & Tablets',   'price' => 590000,  'image' => 'images/logo.png', 'badge' => null,         'description' => '11-inch AMOLED display tablet with Snapdragon 8 Gen 2, 128GB storage, IP68 water resistance, S Pen included, DeX mode.', 'stock' => 'limited', 'stock_qty' => 5, 'featured' => false],
        ['id' => 3,  'name' => 'Side-by-Side Refrigerator 600L', 'category' => 'Home Appliances',    'price' => 890000,  'image' => 'images/logo.png', 'badge' => 'PREMIUM',    'description' => '600-litre side-by-side refrigerator with water & ice dispenser, multi-flow cooling, inverter compressor, frost-free technology.', 'stock' => 'in-stock', 'stock_qty' => 30, 'featured' => true],
        ['id' => 10, 'name' => 'Stand Mixer 6.5L Professional',  'category' => 'Kitchen Appliances', 'price' => 215000,  'image' => 'images/logo.png', 'badge' => 'NEW',        'description' => '6.5-litre professional stand mixer with 10-speed settings, stainless steel bowl, dough hook, flat beater and wire whip attachments.', 'stock' => 'in-stock', 'stock_qty' => 41, 'featured' => false],
        ['id' => 2,  'name' => 'Wireless Bluetooth Speaker',     'category' => 'Electronics',        'price' => 38500,   'image' => 'images/logo.png', 'badge' => 'HOT',        'description' => '360° surround sound portable speaker with 24-hour battery life, IPX7 waterproof rating, dual pairing mode and deep bass.', 'stock' => 'in-stock', 'stock_qty' => 23, 'featured' => false],
    ];
}

function default_bulk_tiers(): array {
    return [
        ['min_qty' => 5,   'max_qty' => 9,    'discount' => 5,  'label' => 'Starter'],
        ['min_qty' => 10,  'max_qty' => 24,   'discount' => 10, 'label' => 'Silver'],
        ['min_qty' => 25,  'max_qty' => 49,   'discount' => 15, 'label' => 'Gold'],
        ['min_qty' => 50,  'max_qty' => 99,   'discount' => 20, 'label' => 'Platinum'],
        ['min_qty' => 100, 'max_qty' => null,  'discount' => 28, 'label' => 'Enterprise'],
    ];
}

function default_delivery_zones(): array {
    return [
        'Uyo / Akwa Ibom' => 2500,
        'Port Harcourt'    => 5000,
        'Calabar'          => 4500,
        'Owerri'           => 5500,
        'Warri / Benin'    => 6000,
        'Lagos'            => 8000,
        'Abuja'            => 8500,
        'Enugu / Onitsha'  => 6500,
        'Ibadan'           => 7500,
        'Kano / Kaduna'    => 10000,
        'International'    => 25000,
    ];
}
