-- ============================================================
-- Course catalog practice (DAW 2) - database script
-- Run with: mysql -u root -p < courses.sql
-- ============================================================

DROP DATABASE IF EXISTS course_catalog;
CREATE DATABASE course_catalog
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE course_catalog;

-- ------------------------------------------------------------
-- Table
-- ------------------------------------------------------------
CREATE TABLE courses (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title       VARCHAR(120) NOT NULL,
  category    ENUM('web', 'networks', 'systems') NOT NULL,
  level       ENUM('beginner', 'intermediate', 'advanced') NOT NULL,
  featured    TINYINT(1) NOT NULL DEFAULT 0,
  price       DECIMAL(6,2) NOT NULL DEFAULT 0.00,
  url         VARCHAR(255) NOT NULL,
  description VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  INDEX idx_category (category)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Sample data (14 rows)
-- url values: external (http...), PDF (...pdf) and internal.
-- A few titles contain special characters (<, >, &, ') on
-- purpose, to practise htmlspecialchars() and prevent XSS.
-- ------------------------------------------------------------
INSERT INTO courses (title, category, level, featured, price, url, description) VALUES
('HTML5 & Semantic Markup',        'web',      'beginner',     1,  29.90, 'https://developer.mozilla.org/en-US/docs/Learn/HTML', 'Structure pages with header, nav, main, section and footer.'),
('CSS Selectors in Depth',         'web',      'intermediate', 1,  39.90, 'https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_selectors', 'Attribute selectors, :nth-child(), :not(), :is() and :has().'),
('Responsive Design with Media Queries', 'web', 'intermediate', 0,  34.90, 'materials/responsive-design.pdf', 'Adapt a layout to mobile, tablet and desktop widths.'),
('JavaScript DOM Essentials',      'web',      'beginner',     0,  44.90, 'https://javascript.info/document', 'querySelectorAll, classList, events and event delegation.'),
('PHP & MySQL with PDO',           'web',      'intermediate', 1,  59.90, 'courses/php-pdo.php', 'Prepared statements, escaping output and simple CRUD.'),
('Intro to <HTML5> Forms',         'web',      'beginner',     0,  19.90, 'materials/forms-guide.pdf', 'Inputs, validation attributes and accessible labels.'),
('Subnetting Made Simple',         'networks', 'beginner',     0,  24.90, 'materials/subnetting-cheatsheet.pdf', 'IPv4 addressing, masks and VLSM step by step.'),
('Cisco Packet Tracer Labs',       'networks', 'intermediate', 1,  49.90, 'https://www.netacad.com/', 'Build and troubleshoot small networks with routers and switches.'),
('Wireshark: Packet Analysis',     'networks', 'advanced',     0,  54.90, 'https://www.wireshark.org/docs/', 'Capture filters, display filters and protocol analysis.'),
('Network Security Basics',        'networks', 'intermediate', 0,  39.90, 'materials/network-security.pdf', 'Firewalls, ACLs and common attack types.'),
('Linux Command Line',             'systems',  'beginner',     0,  29.90, 'https://linuxjourney.com/', 'Files, permissions, processes and basic shell scripting.'),
('Docker & Containers',            'systems',  'intermediate', 0,  49.90, 'https://docs.docker.com/get-started/', 'Images, containers, volumes and docker-compose.'),
('Windows Server Administration',  'systems',  'advanced',     0,  64.90, 'materials/windows-server.pdf', 'Active Directory, GPO and file server roles.'),
('O''Reilly Style Git Workflow',   'systems',  'beginner',     0,  22.90, 'https://git-scm.com/book/en/v2', 'Branches, merges, pull requests and conflict resolution.');

-- ------------------------------------------------------------
-- Limited-privilege user for the web application
-- (good practice: the app must not connect as root)
-- Change the password before using it outside the classroom.
-- ------------------------------------------------------------
DROP USER IF EXISTS 'catalog_user'@'localhost';
CREATE USER 'catalog_user'@'localhost' IDENTIFIED BY 'catalog_pass_2026';
GRANT SELECT ON course_catalog.courses TO 'catalog_user'@'localhost';
FLUSH PRIVILEGES;

-- Quick check
SELECT category, COUNT(*) AS total, SUM(featured) AS featured_count
FROM courses
GROUP BY category;
