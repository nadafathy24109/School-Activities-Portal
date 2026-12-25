CREATE DATABASE IF NOT EXISTS school_activities_portal
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE school_activities_portal;

DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;


CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  description VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE posts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  excerpt VARCHAR(300) DEFAULT NULL,
  content TEXT NOT NULL,
  image VARCHAR(500) DEFAULT NULL,
  status ENUM('published','draft') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_posts_category FOREIGN KEY (category_id)
    REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_posts_status_created (status, created_at),
  INDEX idx_posts_category (category_id)
) ENGINE=InnoDB;

INSERT INTO categories (name, description) VALUES
('Sports & Fitness','Sports events, tournaments and active campus life.'),
('Arts & Creativity','Art, design, music and creative showcases.'),
('Science & Technology','Innovation, coding, experiments and technology.'),
('School News','Announcements and important school updates.');

INSERT INTO posts (category_id,title,excerpt,content,image,status) VALUES
(3,'Young Innovators Science Fair','A day to explore ideas, experiments and creative solutions.','The school science fair is a celebration of curiosity and creative thinking. Students can present experiments, prototypes and ideas that solve everyday problems. Visit the activity area, ask questions and support the young innovators.','', 'published'),
(1,'Annual Sports Day','Team spirit, friendly competition and an energetic day on campus.','Sports Day brings students together through teamwork, fair play and positive energy. Join your classmates, cheer for the teams and enjoy a day full of movement and school spirit.','', 'published'),
(2,'Creative Arts Exhibition','Discover student artwork, design projects and handmade creations.','The Creative Arts Exhibition gives students a chance to share their imagination. The display includes visual art, design work and creative projects developed during the school year.','', 'published'),
(4,'Welcome to CampusConnect','Your new place for school activities, stories and updates.','CampusConnect is the School Activities Portal. It helps students and visitors discover published school news, browse activity categories and read the full details of each post.','', 'published');

