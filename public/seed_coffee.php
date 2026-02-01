<?php
// public/seed_coffee.php
require_once '../config/db.php';

try {
    // 1. Ensure Categories Exist
    $categories = [
        'Coffee' => 'Hot and Cold Coffee Beverages',
        'Pastries' => 'Fresh Baked Pastries and Bread',
        'Desserts' => 'Sweet Treats and Cakes',
        'Snacks' => 'Light Bites and Appetizers'
    ];

    $catMap = []; // Name -> ID

    foreach ($categories as $name => $desc) {
        // Check if exists
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE name = ?");
        $stmt->execute([$name]);
        $existing = $stmt->fetch();

        if ($existing) {
            $catMap[$name] = $existing['id'];
        } else {
            // Insert
            $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $stmt->execute([$name, $desc]);
            $catMap[$name] = $pdo->lastInsertId();
        }
    }

    // 2. Insert Menu Items
    $items = [
        // ===== COFFEE SECTION =====
        [
            'cat' => 'Coffee',
            'name' => 'Classic Espresso',
            'desc' => 'Rich and intense shot of pure arabica coffee.',
            'price' => 3.50,
            'img' => 'espresso.jpg'
        ],
        [
            'cat' => 'Coffee',
            'name' => 'Caramel Macchiato',
            'desc' => 'Espresso with vanilla syrup, steamed milk, and caramel drizzle.',
            'price' => 5.25,
            'img' => 'macchiato.jpg'
        ],
        [
            'cat' => 'Coffee',
            'name' => 'Iced Vanilla Latte',
            'desc' => 'Chilled espresso over milk and ice with vanilla syrup.',
            'price' => 4.75,
            'img' => 'iced_latte.jpg'
        ],
        [
            'cat' => 'Coffee',
            'name' => 'Cappuccino',
            'desc' => 'Espresso topped with thick, creamy foam.',
            'price' => 4.25,
            'img' => 'cappuccino.jpg'
        ],
        [
            'cat' => 'Coffee',
            'name' => 'Americano',
            'desc' => 'Espresso diluted with hot water for a smooth taste.',
            'price' => 3.75,
            'img' => 'americano.jpg'
        ],
        [
            'cat' => 'Coffee',
            'name' => 'Mocha',
            'desc' => 'Chocolate and espresso with steamed milk and whipped cream.',
            'price' => 5.00,
            'img' => 'mocha.jpg'
        ],
        [
            'cat' => 'Coffee',
            'name' => 'Cold Brew',
            'desc' => 'Smooth and refreshing coffee steeped for 12 hours.',
            'price' => 4.50,
            'img' => 'cold_brew.jpg'
        ],

        // ===== PASTRIES SECTION =====
        [
            'cat' => 'Pastries',
            'name' => 'Butter Croissant',
            'desc' => 'Flaky, golden, and freshly baked in-house.',
            'price' => 3.00,
            'img' => 'croissant.jpg'
        ],
        [
            'cat' => 'Pastries',
            'name' => 'Chocolate Croissant',
            'desc' => 'Buttery croissant filled with rich dark chocolate.',
            'price' => 3.50,
            'img' => 'choc_croissant.jpg'
        ],
        [
            'cat' => 'Pastries',
            'name' => 'Blueberry Muffin',
            'desc' => 'Moist muffin bursting with fresh blueberries.',
            'price' => 3.25,
            'img' => 'blueberry_muffin.jpg'
        ],
        [
            'cat' => 'Pastries',
            'name' => 'Cinnamon Roll',
            'desc' => 'Soft, gooey roll with cinnamon and cream cheese frosting.',
            'price' => 4.00,
            'img' => 'cinnamon_roll.jpg'
        ],
        [
            'cat' => 'Pastries',
            'name' => 'Danish Pastry',
            'desc' => 'Light, flaky pastry with fruit or cheese filling.',
            'price' => 3.75,
            'img' => 'danish.jpg'
        ],
        [
            'cat' => 'Pastries',
            'name' => 'Pain au Chocolat',
            'desc' => 'French pastry with layers of chocolate inside.',
            'price' => 3.50,
            'img' => 'pain_au_chocolat.jpg'
        ],

        // ===== DESSERTS SECTION =====
        [
            'cat' => 'Desserts',
            'name' => 'Chocolate Cake',
            'desc' => 'Rich, moist chocolate layer cake with fudge frosting.',
            'price' => 5.50,
            'img' => 'chocolate_cake.jpg'
        ],
        [
            'cat' => 'Desserts',
            'name' => 'Cheesecake',
            'desc' => 'Creamy New York-style cheesecake with graham cracker crust.',
            'price' => 6.00,
            'img' => 'cheesecake.jpg'
        ],
        [
            'cat' => 'Desserts',
            'name' => 'Tiramisu',
            'desc' => 'Italian classic with espresso-soaked ladyfingers and mascarpone.',
            'price' => 6.50,
            'img' => 'tiramisu.jpg'
        ],
        [
            'cat' => 'Desserts',
            'name' => 'Brownies',
            'desc' => 'Fudgy chocolate brownies with walnuts.',
            'price' => 4.00,
            'img' => 'brownies.jpg'
        ],
        [
            'cat' => 'Desserts',
            'name' => 'Apple Pie',
            'desc' => 'Classic apple pie with cinnamon and flaky crust.',
            'price' => 4.75,
            'img' => 'apple_pie.jpg'
        ],
        [
            'cat' => 'Desserts',
            'name' => 'Carrot Cake',
            'desc' => 'Spiced carrot cake with cream cheese frosting and walnuts.',
            'price' => 5.25,
            'img' => 'carrot_cake.jpg'
        ],

        // ===== SNACKS SECTION =====
        [
            'cat' => 'Snacks',
            'name' => 'Bagel with Cream Cheese',
            'desc' => 'Freshly toasted bagel served with cream cheese.',
            'price' => 3.50,
            'img' => 'bagel.jpg'
        ],
        [
            'cat' => 'Snacks',
            'name' => 'Avocado Toast',
            'desc' => 'Smashed avocado on toasted sourdough with sea salt.',
            'price' => 6.00,
            'img' => 'avocado_toast.jpg'
        ],
        [
            'cat' => 'Snacks',
            'name' => 'Granola Parfait',
            'desc' => 'Greek yogurt layered with honey granola and fresh berries.',
            'price' => 5.50,
            'img' => 'parfait.jpg'
        ],
        [
            'cat' => 'Snacks',
            'name' => 'Cookies (3 pack)',
            'desc' => 'Chocolate chip, oatmeal raisin, or peanut butter cookies.',
            'price' => 4.50,
            'img' => 'cookies.jpg'
        ],
        [
            'cat' => 'Snacks',
            'name' => 'Fruit Cup',
            'desc' => 'Fresh seasonal fruit salad.',
            'price' => 4.00,
            'img' => 'fruit_cup.jpg'
        ],
        [
            'cat' => 'Snacks',
            'name' => 'Energy Bar',
            'desc' => 'Homemade granola bar with nuts, seeds, and dried fruit.',
            'price' => 3.00,
            'img' => 'energy_bar.jpg'
        ],
        [
            'cat' => 'Snacks',
            'name' => 'Sandwich',
            'desc' => 'Turkey, ham, or veggie sandwich on your choice of bread.',
            'price' => 7.50,
            'img' => 'sandwich.jpg'
        ]
    ];

    $inserted = 0;
    foreach ($items as $item) {
        // Check if item exists
        $stmt = $pdo->prepare("SELECT id FROM menu_items WHERE name = ?");
        $stmt->execute([$item['name']]);
        if (!$stmt->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO menu_items (category_id, name, description, price, image, is_available) VALUES (?, ?, ?, ?, ?, 1)");
            $stmt->execute([
                $catMap[$item['cat']],
                $item['name'],
                $item['desc'],
                $item['price'],
                $item['img']
            ]);
            $inserted++;
        }
    }

    echo "<h1>Seeding Complete!</h1>";
    echo "<p>Inserted $inserted new items.</p>";
    echo "<a href='index.php'>Go to Menu</a>";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>