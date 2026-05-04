-- Zivora Luxe - 10 Luxury Products PER Category (70+ Total)
USE zivoraonlinesellingweb;

-- Note: Updated for category column. Images should match uploads/products/ hashes or update accordingly.

-- BAGS (10)
INSERT INTO products (product_name, product_price, product_image, created_at) VALUES
('Chanel Classic Flap Bag 👜', 125000.00, 'chanel_flap.jpg', NOW()),
('Hermes Birkin 25 Black', 450000.00, 'hermes_birkin_black.jpg', NOW()),
('Louis Vuitton Speedy 30', 72000.00, 'lv_speedy.jpg', NOW()),
('Gucci Dionysus Medium', 98000.00, 'gucci_dionysus.jpg', NOW()),
('Prada Saffiano Lux Tote', 85000.00, 'prada_saffiano.jpg', NOW()),
('Dior Book Tote Medium', 145000.00, 'dior_booktote.jpg', NOW()),
('Fendi Peekaboo Mini', 115000.00, 'fendi_peekaboo.jpg', NOW()),
('Balenciaga City Bag Small', 95000.0, 'balenciaga_city.jpg', NOW()),
('Celine Box Bag Nano', 165000.00, 'celine_box.jpg', NOW()),
('Saint Laurent Niki Chain Bag', 89000.00, 'saint_laurent_niki.jpg', NOW());

-- WALLETS (10)
INSERT INTO products (product_name, product_price, product_image, created_at) VALUES
('Gucci Ophidia GG Wallet', 4500.00, 'gucci_ophidia_wallet.jpg', NOW()),
('Louis Vuitton Multiple Wallet', 3800.00, 'lv_multiple_wallet.jpg', NOW()),
('Chanel CC Long Wallet', 5200.00, 'chanel_cc_wallet.jpg', NOW()),
('Prada Saffiano Zip Wallet', 3200.00, 'prada_zip_wallet.jpg', NOW()),
('Dior Oblique Cardholder', 2800.00, 'dior_cardholder.jpg', NOW()),
('Hermes Bearn Wallet', 12500.00, 'hermes_bearn.jpg', NOW()),
('Bottega Veneta Intrecciato Wallet', 4800.00, 'bottega_wallet.jpg', NOW()),
('Valentino Garavani Logo Wallet', 4100.00, 'valentino_logo_wallet.jpg', NOW()),
('Fendi Roma Wallet', 3900.00, 'fendi_roma.jpg', NOW()),
('Saint Laurent Monogram Wallet', 4600.00, 'saint_laurent_wallet.jpg', NOW());

-- SHOULDER BAGS (10)
INSERT INTO products (product_name, product_price, product_image, created_at) VALUES
('Prada Re-Edition Nylon Shoulder', 78000.00, 'prada_reedition.jpg', NOW()),
('Louis Vuitton Alma BB Shoulder', 95000.00, 'lv_alma.jpg', NOW()),
('Gucci Horsebit 1955 Shoulder', 112000.00, 'gucci_horsebit.jpg', NOW()),
('Chanel Shoulder Boy Bag', 185000.00, 'chanel_shoulderboy.jpg', NOW()),
('Celine Triomphe Shoulder', 145000.00, 'celine_triomphe.jpg', NOW()),
('Dior Saddle Shoulder Bag', 198000.00, 'dior_saddle.jpg', NOW()),
('Fendi Shoulder Shopper', 87000.00, 'fendi_shopper.jpg', NOW()),
('Bottega Veneta Jodie Mini Shoulder', 126000.00, 'bottega_jodie.jpg', NOW()),
('Balenciaga Le Cagole Shoulder', 103000.00, 'balenciaga_cagole.jpg', NOW()),
('Saint Laurent College Shoulder Bag', 92000.00, 'saint_laurent_college.jpg', NOW());

-- SHOES (10)
INSERT INTO products (product_name, product_price, product_image, created_at) VALUES
('Valentino Rockstud 100 Pumps', 12500.00, 'valentino_rockstud.jpg', NOW()),
('Louboutin So Kate Heels', 24500.00, 'louboutin_sokate.jpg', NOW()),
('Jimmy Choo Romy 85', 19800.00, 'jimmy_choo_romy.jpg', NOW()),
('Manolo Blahnik Hangisi Pumps', 28500.00, 'manolo_hangisi.jpg', NOW()),
('Christian Louboutin Pigalle', 22800.00, 'louboutin_pigalle.jpg', NOW()),
('Aquazzura Matia Sandals', 16500.00, 'aquazzura_matia.jpg', NOW()),
('Gianvito Rossi Plexi Pumps', 19200.00, 'gianvito_plexi.jpg', NOW()),
('Roger Vivier Viv Pumps', 21500.00, 'roger_vivier.jpg', NOW()),
('Sergio Rossi Sr1 Wedges', 17800.00, 'sergio_rossi.jpg', NOW()),
('Saint Laurent Opyum Sandals', 23400.00, 'saint_laurent_opyum.jpg', NOW());

-- DRESSES (10)
INSERT INTO products (product_name, product_price, product_image, created_at) VALUES
('Dior New Look Dress', 185000.00, 'dior_newlook.jpg', NOW()),
('Chanel Tweed Dress', 325000.00, 'chanel_tweed.jpg', NOW()),
('Gucci Floral Silk Dress', 128000.00, 'gucci_floral.jpg', NOW()),
('Valentino Bow Dress', 267000.00, 'valentino_bow.jpg', NOW()),
('Elie Saab Beaded Gown', 456000.00, 'elie_saab.jpg', NOW()),
('Versace Medusa Chain Dress', 189000.00, 'versace_medusa.jpg', NOW()),
('Dolce & Gabbana Floral Dress', 142000.00, 'dolce_gabbana.jpg', NOW()),
('Balmain Structured Dress', 298000.00, 'balmain_structured.jpg', NOW()),
('Zimmermann Resort Dress', 156000.00, 'zimmermann_resort.jpg', NOW()),
('Self-Portrait Lace Midi Dress', 89000.00, 'self_portrait.jpg', NOW());

-- OTHER ACCESSORIES (10)
INSERT INTO products (product_name, product_price, product_image, created_at) VALUES
('Rolex Daytona Watch ⌚', 485000.00, 'rolex_daytona.jpg', NOW()),
('Cartier Tank Watch', 278000.00, 'cartier_tank.jpg', NOW()),
('Tiffany T1 Ring 💎', 125000.00, 'tiffany_t1.jpg', NOW()),
('Van Cleef Alhambra Necklace', 356000.00, 'van_cleef_alhambra.jpg', NOW()),
('Bvlgari Serpenti Earrings', 189000.00, 'bvlgari_serpenti.jpg', NOW()),
('Patek Philippe Nautilus', 1.250000.00, 'patek_nautilus.jpg', NOW()),
('Hermes Kelly Watch', 342000.00, 'hermes_kellywatch.jpg', NOW()),
('Chopard Happy Diamonds', 298000.00, 'chopard_happy.jpg', NOW()),
('Piaget Possession Ring', 167000.00, 'piaget_possession.jpg', NOW()),
('Omega Seamaster Watch', 156000.00, 'omega_seamaster.jpg', NOW());
