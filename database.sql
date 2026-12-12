SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

-- Re-importing this file resets the portfolio to the content below.
DROP TABLE IF EXISTS gallery;
DROP TABLE IF EXISTS hobbies;
DROP TABLE IF EXISTS certifications;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS experience;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS personal_info;
DROP TABLE IF EXISTS users;

CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(80) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE personal_info (id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(150) NOT NULL, headline VARCHAR(200) DEFAULT '', short_bio TEXT, about_me TEXT, email VARCHAR(190) NOT NULL, phone VARCHAR(40) DEFAULT '', address VARCHAR(255) DEFAULT '', location VARCHAR(150) DEFAULT '', photo VARCHAR(255) DEFAULT NULL, resume VARCHAR(255) DEFAULT NULL, ref_name VARCHAR(150) DEFAULT '', ref_position VARCHAR(200) DEFAULT '', ref_phone VARCHAR(40) DEFAULT '', ref_email VARCHAR(190) DEFAULT '') ENGINE=InnoDB;
CREATE TABLE services (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150) NOT NULL, description TEXT) ENGINE=InnoDB;
CREATE TABLE skills (id INT AUTO_INCREMENT PRIMARY KEY, skill_name VARCHAR(100) NOT NULL, category VARCHAR(80) DEFAULT '', proficiency TINYINT UNSIGNED NOT NULL DEFAULT 50, CHECK (proficiency BETWEEN 1 AND 100)) ENGINE=InnoDB;
CREATE TABLE projects (id INT AUTO_INCREMENT PRIMARY KEY, project_name VARCHAR(150) NOT NULL, description TEXT, technologies VARCHAR(300) DEFAULT '', project_url VARCHAR(500) DEFAULT NULL, project_file VARCHAR(255) DEFAULT NULL, project_file_name VARCHAR(255) DEFAULT NULL) ENGINE=InnoDB;
CREATE TABLE experience (id INT AUTO_INCREMENT PRIMARY KEY, entry_type VARCHAR(40) DEFAULT 'Experience', position VARCHAR(150) NOT NULL, organization VARCHAR(150) NOT NULL, start_date DATE NOT NULL, end_date DATE NULL, description TEXT) ENGINE=InnoDB;
CREATE TABLE certifications (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(200) NOT NULL, issuer VARCHAR(200) DEFAULT '', issued_date DATE NULL, description TEXT, image VARCHAR(255) DEFAULT NULL) ENGINE=InnoDB;
CREATE TABLE hobbies (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(120) NOT NULL, description TEXT, icon VARCHAR(16) DEFAULT '') ENGINE=InnoDB;
CREATE TABLE gallery (id INT AUTO_INCREMENT PRIMARY KEY, caption VARCHAR(200) DEFAULT '', image VARCHAR(255) NOT NULL, sort_order INT NOT NULL DEFAULT 0) ENGINE=InnoDB;

INSERT INTO users (username, password) VALUES ('admin', '$2y$12$BLExK8af/1f9TRLo/r2h7.58OKr/bu63WHax8efRJPVrpYiYcrrKi');

INSERT INTO personal_info(full_name,headline,short_bio,about_me,email,phone,address,location,ref_name,ref_position,ref_phone,ref_email) VALUES
('Princis Diana Tercero','BSIT Student | Computer Systems Servicing NC II',
 'Hands-on BSIT student who enjoys network cabling, WiFi setup, and troubleshooting connection problems.',
 'Hi! I’m Princis Diana Tercero, a hands-on BSIT student at Camarines Sur Polytechnic Colleges who enjoys network cabling, WiFi setup, and troubleshooting connection problems. I am trained in computer system servicing, including hardware assembly, OS installation and basic networking, and I am always willing to learn new technologies, improve my technical skills, and contribute to a professional team.\nBeyond the screen, I’m a warm and cheerful person who finds joy in the little things: a good K-Drama after a long day, a dance session to unwind, and quality time with the people I love. These keep me balanced, motivated, and inspired to keep growing — in school, in my craft, and in life.',
 'princisdianatercero@gmail.com','09815385053','Zone 2, Dolorosa, Nabua, Camarines Sur','Nabua, Camarines Sur, Philippines',
 'Jennelyn L. Tercero','Teacher, Tandaay High School','09815385046','jennylyntercero@gmail.com');

INSERT INTO services(title,description) VALUES
('Network Cabling & WiFi Setup','Cabling, WiFi setup and basic network configuration for homes and small offices.'),
('Computer Hardware Assembly','Assembling and upgrading desktop computers from individual components.'),
('Operating System Installation','Installing and configuring operating systems and everyday software.'),
('Troubleshooting & Repair','Diagnosing and fixing connection, hardware and system problems.');

INSERT INTO skills(skill_name,category,proficiency) VALUES
('Network Cabling','Technical',80),('Basic Networking','Technical',75),('Basic Microsoft Excel','Technical',70),
('HTML & CSS','Web Development',80),('PHP','Web Development',65),('MySQL','Web Development',65),
('Communication','Soft Skills',80),('Teamwork','Soft Skills',85),('Time Management','Soft Skills',80);

INSERT INTO projects(project_name,description,technologies) VALUES
('CSPC Cafeteria Pre-Order System','A web-based cafeteria pre-ordering prototype designed to make menu browsing and order pickup more organized.','PHP, MySQL, HTML, CSS'),
('Myel’s Catering Reservation System','A website concept for managing catering packages, reservations, and customer inquiries.','Node.js, Express, EJS, SQLite');

INSERT INTO experience(entry_type,position,organization,start_date,end_date,description) VALUES
('Education','Bachelor of Science in Information Technology (BSIT)','Camarines Sur Polytechnic Colleges','2024-06-01',NULL,'Currently studying information technology and building practical software development skills.'),
('Education','Secondary Education','Tandaay High School, Tandaay, Nabua, Camarines Sur','2022-06-01','2024-05-31','TVL – Computer Systems Servicing. With High Honors, Grade 12 (SY 2023–2024).'),
('Education','Primary Education','Dolorosa Elementary School, Dolorosa, Nabua, Camarines Sur','2016-06-01','2017-03-31',''),
('Experience','Work Immersion – Computer Systems Servicing','Municipal Disaster Risk Reduction Management Office, Nabua','2024-02-12','2024-02-23','Completed 80 hours of work immersion (TVL – Computer Systems Servicing).'),
('Experience','Student / Academic Project Experience','Camarines Sur Polytechnic Colleges','2024-06-01',NULL,'Completed hands-on training in computer hardware assembly, operating system installation, and network cabling\nEarned TESDA NC II Certification in Computer System'),
('Training','Computer Systems Servicing NC II (CSS NC II)','TESDA','2024-01-01','2024-12-31','TESDA NC II Training – 2024\nPassed Competency Assessment');

INSERT INTO certifications(title,issuer,issued_date,description,image) VALUES
('Certificate of Recognition – With High Honors','Tandaay High School','2024-05-29','Exemplary performance in academics, Grade 12 TVL – Computer Systems Servicing, School Year 2023–2024.','high-honors-2024.jpg'),
('Emergency First Aid Training (EFAT) & Basic Life Support (BLS)','Municipal Disaster Risk Reduction Management Office, Nabua','2024-02-23','Certificate of Participation for the one-day training-seminar on EFAT and BLS.','efat-bls-2024.jpg'),
('80-Hour Work Immersion – TVL Computer Systems Servicing','Municipal Disaster Risk Reduction Management Office, Nabua','2024-02-23','Certificate of Appreciation for completing 80 hours of work immersion (February 12–23, 2024).','work-immersion-2024.jpg'),
('Search for Best Muse – 2023 Inter-Color Basketball Tournament','Barangay Dolorosa, Nabua (SK)','2023-09-09','Certificate of Participation, Opening Ceremony of the 2023 Inter-Color Basketball Tournament.','best-muse-2023.jpg');

INSERT INTO hobbies(title,description,icon) VALUES
('Watching K-Drama','After a long day of studying and coding, nothing relaxes me more than a good K-Drama. I love the storytelling, the emotions, and the lessons about love, family and never giving up.','🎬'),
('Dancing','Dancing is how I unwind and express myself. It keeps me active, builds my confidence, and reminds me to enjoy every moment.','💃'),
('Spending Time with My Loved Ones','Family dinners, pool days, and laughs with my friends mean the world to me. They are my biggest source of happiness and motivation.','💖');

INSERT INTO gallery(caption,image,sort_order) VALUES
('Fresh air and green vibes','g1.jpg',1),('Proud in Filipiniana','g2.jpg',2),('Squad by the lake','g3.jpg',3),
('Family pool day','g4.jpg',4),('Peace sign and good vibes','g5.jpg',5),('Cafe time with cheesy fries','g6.jpg',6),
('Sunny walk with friends','g7.jpg',7),('Dinner with loved ones','g8.jpg',8),('Outfit check with the girls','g9.jpg',9);
