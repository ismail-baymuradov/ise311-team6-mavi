-- Run against the local MySQL database after the catalogue update.
-- These are database checks only; browser T3-T5 still need manual evidence.
SELECT COUNT(*) AS products FROM products; -- 30
SELECT COUNT(*) AS images FROM product_images; -- 60
SELECT COUNT(*) AS sizes FROM product_sizes; -- 150
SELECT COUNT(*) AS covers FROM product_images WHERE sort_order=1; -- 30
SELECT p.id, p.name FROM products p WHERE NOT EXISTS (SELECT 1 FROM product_images i WHERE i.product_id=p.id AND i.sort_order=1); -- empty
SELECT product_id, COUNT(*) AS image_count FROM product_images GROUP BY product_id HAVING COUNT(*) <> 2; -- empty
SELECT id, name, fit, color FROM products WHERE name LIKE '%Marcus%' ORDER BY id; -- IDs 1,4,6,7,13,28
SELECT id, name FROM products WHERE name LIKE '%zzznomatch123%' OR description LIKE '%zzznomatch123%'; -- empty
SELECT id, name, fit, color FROM products WHERE fit='Regular' ORDER BY id; -- 6 rows
SELECT id, name, fit, color FROM products WHERE color='Blue' ORDER BY id; -- 18 rows
SELECT id, name, fit, color FROM products WHERE fit='Regular' AND color='Blue' ORDER BY id; -- IDs 1,8,23,25,27
SELECT p.id,p.name,p.price,p.fit,p.color,i.image_path FROM products p LEFT JOIN product_images i ON i.product_id=p.id AND i.sort_order=1 ORDER BY p.id; -- 30 distinct rows
