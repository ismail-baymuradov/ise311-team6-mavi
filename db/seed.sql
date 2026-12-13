USE mavi_shop;

-- Demo user
INSERT INTO users (id, email, password_hash)
VALUES (
    1,
    'team_six@mavi.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
);

-- Sample products
INSERT INTO products
    (id, name, description, price, fit, color)
VALUES
    (1, 'Marcus Jeans',
     'Regular fit jeans with a classic straight-leg design.',
     1499.90, 'Regular', 'Blue'),

    (2, 'James Jeans',
     'Slim fit jeans with a modern silhouette.',
     1699.90, 'Slim', 'Black');

-- Product images
INSERT INTO product_images
    (product_id, image_path, sort_order)
VALUES
    (1, 'assets/images/marcus-1.jpg', 1),
    (1, 'assets/images/marcus-2.jpg', 2),
    (2, 'assets/images/james-1.jpg', 1),
    (2, 'assets/images/james-2.jpg', 2);

-- Available sizes
INSERT INTO product_sizes (product_id, size)
VALUES
    (1, '28'), (1, '30'), (1, '32'),
    (1, '34'), (1, '36'),
    (2, '28'), (2, '30'), (2, '32'),
    (2, '34'), (2, '36');
