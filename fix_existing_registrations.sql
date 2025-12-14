-- Fix existing registrations to link them to users
-- Run this in phpMyAdmin to update existing registrations

USE ithub_marocain;

-- Update existing registrations to link them to the correct user based on email
UPDATE registrations r
JOIN users_public u ON r.email = u.email
SET r.user_id = u.id
WHERE r.user_id IS NULL;

-- Verify the update
SELECT r.id, r.full_name, r.email, r.user_id, u.full_name as user_name
FROM registrations r
LEFT JOIN users_public u ON r.user_id = u.id
ORDER BY r.registered_at DESC;
