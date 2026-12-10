-- ========================================================
-- SEEDER DATA BERSIH: THE EMERALD SOVEREIGN
-- Hanya berisi: Users (Admin & Resepsionis), Room Types, & Rooms (Kamar)
-- Semua data transaksi (bookings, payments, refunds, logs) dikosongkan.
-- ========================================================

SET FOREIGN_KEY_CHECKS = 0;

-- 1. DATA PENGGUNA (ADMIN & RESEPSIONIS)
TRUNCATE TABLE `users`;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', NULL, '$2y$12$Bhc5cgaOxZZXn6WRkQOL5.owrneDDsfEoc7uMcblokk3aaEGKPKT.', 'admin', NULL, NOW(), NOW()),
(2, 'Front Desk Receptionist', 'resepsionis', NULL, '$2y$12$koxVUnQNnZcfP1dgSsuB.upy8eRbGHKfk8mo720HxxTZYy2AoePLq', 'receptionist', NULL, NOW(), NOW());

-- 2. DATA TIPE KAMAR (ROOM TYPES)
TRUNCATE TABLE `room_types`;
INSERT INTO `room_types` (`id`, `name`, `description`, `base_price`, `capacity`, `image_url`, `created_at`, `updated_at`) VALUES
(1, 'The Canopy Suite', 'Suites mewah dengan pemandangan alam asri dan fasilitas eksklusif.', 1500000.00, 2, 'https://lh3.googleusercontent.com/aida-public/AB6AXuCuYVkqlw8kStVrq3lTcrNiq29Xo0e39RzpR8qnfivoMQ0KYq3KWkcMniaR5FvsKl_vwvJidF6w3cRtf0IE5G7R1TKf8EU12ke1Tcy49eUapE997vfIEHrYJ3yMVr-y6FborRYdZ0y-vbroKz-q3k-_bePhZKJvo8SKmNk_i6tSJEZqFV7QTMAPPnAcBF8Z93roHe181EuIS93BXv8MlQWafze52Kk1zTpyuWHVSLprND6MsgXtvkoF2YOklhUkeUfFfDj71mP5kq8', NOW(), NOW()),
(2, 'The Obsidian Den', 'Kamar modern berdesain elegan dengan kapasitas lebih luas.', 2250000.00, 4, 'https://images.tokopedia.net/blog-tokopedia-com/uploads/2020/11/10-Hotel-Terbaik-di-Bandung-dari-Segi-Fasilitas-Akses-dan-Pemandangan.jpg', NOW(), NOW()),
(3, 'The Obsidian New', 'Unit tipe terbaru dengan kenyamanan maksimal dan interior premium.', 1250000.00, 4, NULL, NOW(), NOW());

-- 3. DATA UNIT FISIK KAMAR (ROOMS)
-- Semua status diatur menjadi 'available' (siap disewa pelanggan baru)
TRUNCATE TABLE `rooms`;
INSERT INTO `rooms` (`id`, `room_type_id`, `room_number`, `status`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, '001-001', 'available', NULL, NOW(), NOW()),
(2, 2, '002-001', 'available', NULL, NOW(), NOW()),
(5, 3, '003-001', 'available', NULL, NOW(), NOW()),
(6, 1, '001-002', 'available', NULL, NOW(), NOW()),
(7, 1, '001-003', 'available', NULL, NOW(), NOW()),
(8, 1, '001-004', 'available', NULL, NOW(), NOW()),
(9, 1, '001-005', 'available', NULL, NOW(), NOW()),
(10, 2, '002-002', 'available', NULL, NOW(), NOW()),
(11, 2, '002-003', 'available', NULL, NOW(), NOW()),
(12, 3, '003-002', 'available', NULL, NOW(), NOW()),
(13, 3, '003-003', 'available', NULL, NOW(), NOW()),
(14, 3, '003-004', 'available', NULL, NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
