-- ========================================================
-- SETUP STRUKTUR TABEL & DATA MASTER BERSIH UNTUK TIDB CLOUD
-- Sumber struktur: booking_hotel (2).sql
-- Data yang diisi: users, room_types, rooms (available), migrations
-- Data transaksi (bookings, payments, refunds, dll) dikosongkan.
-- ========================================================

USE test;

SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- 1. Hapus tabel lama jika ada agar struktur 100% sesuai
-- --------------------------------------------------------
DROP TABLE IF EXISTS `stay_records`;
DROP TABLE IF EXISTS `reschedules`;
DROP TABLE IF EXISTS `refunds`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `notification_logs`;
DROP TABLE IF EXISTS `invoices`;
DROP TABLE IF EXISTS `cancellations`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `rooms`;
DROP TABLE IF EXISTS `room_types`;
DROP TABLE IF EXISTS `guests`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;

-- --------------------------------------------------------
-- 2. Buat Struktur Tabel
-- --------------------------------------------------------

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `room_types` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `base_price` decimal(12,2) NOT NULL,
  `capacity` int NOT NULL,
  `image_url` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `rooms` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `room_type_id` bigint UNSIGNED NOT NULL,
  `room_number` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'available',
  `description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rooms_room_number_unique` (`room_number`),
  KEY `rooms_room_type_id_foreign` (`room_type_id`),
  CONSTRAINT `rooms_room_type_id_foreign` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `guests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `guests_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bookings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(255) NOT NULL,
  `room_id` bigint UNSIGNED NOT NULL,
  `guest_id` bigint UNSIGNED DEFAULT NULL,
  `guest_name` varchar(255) NOT NULL,
  `guest_email` varchar(255) NOT NULL,
  `guest_phone` varchar(255) DEFAULT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending_payment',
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_booking_code_unique` (`booking_code`),
  KEY `bookings_guest_id_foreign` (`guest_id`),
  KEY `bookings_booking_status_index` (`status`),
  KEY `bookings_check_in_check_out_index` (`check_in`,`check_out`),
  KEY `bookings_room_id_foreign` (`room_id`),
  CONSTRAINT `bookings_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `guests` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bookings_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` bigint UNSIGNED NOT NULL,
  `order_id` varchar(255) NOT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `gross_amount` decimal(12,2) DEFAULT NULL,
  `gateway_status` varchar(255) DEFAULT NULL,
  `internal_status` varchar(255) NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `payload_response` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_order_id_unique` (`order_id`),
  KEY `payments_booking_id_foreign` (`booking_id`),
  CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cancellations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` bigint UNSIGNED NOT NULL,
  `requested_by` varchar(255) NOT NULL,
  `reason` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `decided_by` bigint UNSIGNED DEFAULT NULL,
  `decision_reason` text,
  `requested_at` timestamp NOT NULL,
  `decided_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cancellations_decided_by_foreign` (`decided_by`),
  KEY `cancellations_booking_id_status_index` (`booking_id`,`status`),
  CONSTRAINT `cancellations_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `cancellations_decided_by_foreign` FOREIGN KEY (`decided_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `refunds` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_id` bigint UNSIGNED NOT NULL,
  `cancellation_id` bigint UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `refund_method` varchar(255) NOT NULL DEFAULT 'bank_transfer',
  `bank_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `account_holder_name` varchar(255) DEFAULT NULL,
  `user_notes` text,
  `gateway_refund_id` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'submitted',
  `processed_by` bigint UNSIGNED DEFAULT NULL,
  `rejection_reason` text,
  `requested_at` timestamp NOT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `response_payload` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `refunds_cancellation_id_foreign` (`cancellation_id`),
  KEY `refunds_processed_by_foreign` (`processed_by`),
  KEY `refunds_payment_id_status_index` (`payment_id`,`status`),
  CONSTRAINT `refunds_cancellation_id_foreign` FOREIGN KEY (`cancellation_id`) REFERENCES `cancellations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `refunds_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `refunds_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reschedules` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` bigint UNSIGNED NOT NULL,
  `old_check_in` date NOT NULL,
  `old_check_out` date NOT NULL,
  `new_check_in` date NOT NULL,
  `new_check_out` date NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'submitted',
  `decision_reason` text,
  `requested_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reschedules_booking_id_status_index` (`booking_id`,`status`),
  CONSTRAINT `reschedules_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `invoices` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` bigint UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `total_cost` decimal(12,2) NOT NULL,
  `issued_at` timestamp NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  KEY `invoices_booking_id_document_type_index` (`booking_id`,`document_type`),
  CONSTRAINT `invoices_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `stay_records` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` bigint UNSIGNED NOT NULL,
  `check_in_admin_id` bigint UNSIGNED DEFAULT NULL,
  `check_out_admin_id` bigint UNSIGNED DEFAULT NULL,
  `check_in_time` timestamp NULL DEFAULT NULL,
  `check_out_time` timestamp NULL DEFAULT NULL,
  `stay_status` varchar(255) NOT NULL DEFAULT 'expected',
  `notes` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stay_records_booking_id_foreign` (`booking_id`),
  KEY `stay_records_check_in_admin_id_foreign` (`check_in_admin_id`),
  KEY `stay_records_check_out_admin_id_foreign` (`check_out_admin_id`),
  CONSTRAINT `stay_records_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stay_records_check_in_admin_id_foreign` FOREIGN KEY (`check_in_admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stay_records_check_out_admin_id_foreign` FOREIGN KEY (`check_out_admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notification_logs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` bigint UNSIGNED NOT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `delivery_status` varchar(255) NOT NULL DEFAULT 'pending',
  `sent_at` timestamp NULL DEFAULT NULL,
  `error_message` text,
  `retry_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notification_logs_booking_id_type_index` (`booking_id`,`type`),
  KEY `notification_logs_delivery_status_index` (`delivery_status`),
  CONSTRAINT `notification_logs_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 3. Isi Data Master (Users, Room Types, Rooms, Migrations)
-- --------------------------------------------------------

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', NULL, '$2y$12$Bhc5cgaOxZZXn6WRkQOL5.owrneDDsfEoc7uMcblokk3aaEGKPKT.', 'admin', NULL, NOW(), NOW()),
(2, 'Front Desk Receptionist', 'resepsionis', NULL, '$2y$12$koxVUnQNnZcfP1dgSsuB.upy8eRbGHKfk8mo720HxxTZYy2AoePLq', 'receptionist', NULL, NOW(), NOW());

INSERT INTO `room_types` (`id`, `name`, `description`, `base_price`, `capacity`, `image_url`, `created_at`, `updated_at`) VALUES
(1, 'The Canopy Suite', NULL, 1500000.00, 2, 'https://lh3.googleusercontent.com/aida-public/AB6AXuCuYVkqlw8kStVrq3lTcrNiq29Xo0e39RzpR8qnfivoMQ0KYq3KWkcMniaR5FvsKl_vwvJidF6w3cRtf0IE5G7R1TKf8EU12ke1Tcy49eUapE997vfIEHrYJ3yMVr-y6FborRYdZ0y-vbroKz-q3k-_bePhZKJvo8SKmNk_i6tSJEZqFV7QTMAPPnAcBF8Z93roHe181EuIS93BXv8MlQWafze52Kk1zTpyuWHVSLprND6MsgXtvkoF2YOklhUkeUfFfDj71mP5kq8', NOW(), NOW()),
(2, 'The Obsidian Den', NULL, 2250000.00, 4, 'https://images.tokopedia.net/blog-tokopedia-com/uploads/2020/11/10-Hotel-Terbaik-di-Bandung-dari-Segi-Fasilitas-Akses-dan-Pemandangan.jpg', NOW(), NOW()),
(3, 'The Obsidian New', NULL, 1250000.00, 4, NULL, NOW(), NOW());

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

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_26_082916_create_rooms_table', 1),
(5, '2026_04_26_082917_create_bookings_table', 1),
(6, '2026_04_26_082918_create_payments_table', 1),
(7, '2026_04_27_070000_add_expires_at_to_bookings_table', 1),
(8, '2026_05_04_000000_increase_price_column_size', 2),
(9, '2026_05_05_000000_remove_special_request_column', 2),
(10, '2026_05_05_000001_remove_timestamps_from_rooms_table', 2),
(11, '2026_11_11_204401_add_midtrans_fields_to_bookings_and_payments_table', 3),
(12, '2026_11_12_020000_create_room_types_table', 4),
(13, '2026_11_12_020001_restructure_rooms_table', 5),
(14, '2026_11_12_020002_create_guests_table', 5),
(15, '2026_11_12_020003_restructure_bookings_table', 5),
(16, '2026_11_12_020004_restructure_payments_table', 5),
(17, '2026_11_12_020005_create_cancellations_table', 5),
(18, '2026_11_12_020006_create_reschedules_table', 5),
(19, '2026_11_12_020007_create_refunds_table', 5),
(20, '2026_11_12_020008_create_invoices_table', 5),
(21, '2026_11_12_020009_create_stay_records_table', 5),
(22, '2026_11_12_020010_create_notification_logs_table', 5),
(23, '2026_11_12_215850_add_disbursement_fields_to_refunds_table', 6),
(24, '2026_11_26_193800_drop_decided_columns_from_reschedules_table', 7),
(25, '2026_11_26_195000_drop_price_difference_from_reschedules_table', 8),
(26, '2026_11_26_200500_drop_transfer_proof_and_admin_notes_from_refunds_table', 9),
(27, '2026_11_26_212000_update_cancellations_status_to_pending_and_success', 10);

SET FOREIGN_KEY_CHECKS = 1;
