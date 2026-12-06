-- Geospatial Intelligence & Location-Based Service (LBS) Migration
-- Jalankan SQL ini pada database cofi_cafe_db untuk mengaktifkan pencatatan Check-in & Spatial Activity Logs.

CREATE TABLE IF NOT EXISTS `spatial_activity_logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `cafe_id` int(11) DEFAULT NULL,
  `activity_type` enum('checkin','route_request','radius_search') NOT NULL DEFAULT 'checkin',
  `user_lat` decimal(17,15) NOT NULL,
  `user_lng` decimal(18,15) NOT NULL,
  `distance_km` decimal(8,3) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`log_id`),
  KEY `idx_spatial_cafe` (`cafe_id`),
  KEY `idx_spatial_user` (`user_id`),
  KEY `idx_spatial_type` (`activity_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tambahan index spasial/koordinat pada tabel cafes untuk mempercepat query LBS
ALTER TABLE `cafes`
  ADD INDEX IF NOT EXISTS `idx_cafes_coords` (`latitude`, `longitude`);
