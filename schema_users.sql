-- User Accounts System Schema
USE ithub_marocain;

-- Public Users Table
CREATE TABLE IF NOT EXISTS users_public (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- User Favorites Table
CREATE TABLE IF NOT EXISTS user_favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users_public(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (user_id, event_id)
);

-- Link registrations to users (optional enhancement)
ALTER TABLE registrations ADD COLUMN user_id INT NULL AFTER id;
ALTER TABLE registrations ADD FOREIGN KEY (user_id) REFERENCES users_public(id) ON DELETE SET NULL;
