-- update_images.sql
USE toko_komputer;

UPDATE products SET image_url = 'https://tse2.mm.bing.net/th?q=Intel%20Core%20i9-14900K%20box&w=400&h=400&c=7' WHERE name LIKE '%Intel Core i9%';
UPDATE products SET image_url = 'https://tse2.mm.bing.net/th?q=NVIDIA%20GeForce%20RTX%204090%20Founders%20Edition&w=400&h=400&c=7' WHERE name LIKE '%RTX 4090%';
UPDATE products SET image_url = 'https://tse2.mm.bing.net/th?q=ASUS%20ROG%20Zephyrus%20G14%202024&w=400&h=400&c=7' WHERE name LIKE '%Zephyrus G14%';
UPDATE products SET image_url = 'https://tse2.mm.bing.net/th?q=LG%20UltraGear%2027GP850&w=400&h=400&c=7' WHERE name LIKE '%LG UltraGear%';
UPDATE products SET image_url = 'https://tse2.mm.bing.net/th?q=Logitech%20G%20Pro%20X%20Superlight&w=400&h=400&c=7' WHERE name LIKE '%Logitech G Pro%';
UPDATE products SET image_url = 'https://tse2.mm.bing.net/th?q=Samsung%20990%20PRO%202TB%20SSD&w=400&h=400&c=7' WHERE name LIKE '%Samsung 990%';
UPDATE products SET image_url = 'https://tse2.mm.bing.net/th?q=AMD%20Ryzen%207%207800X3D%20box&w=400&h=400&c=7' WHERE name LIKE '%Ryzen 7%';
