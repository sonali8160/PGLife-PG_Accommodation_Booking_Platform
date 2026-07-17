-- PGLife database rebuilt to match the uploaded PHP project
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS pglife;
CREATE DATABASE pglife CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE pglife;

CREATE TABLE cities (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  password CHAR(40) NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  gender ENUM('male','female','other') NOT NULL DEFAULT 'other',
  college_name VARCHAR(200) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE properties (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  city_id INT UNSIGNED NOT NULL,
  name VARCHAR(200) NOT NULL,
  address VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  gender ENUM('male','female','unisex') NOT NULL DEFAULT 'unisex',
  rent INT UNSIGNED NOT NULL,
  rating_clean DECIMAL(2,1) NOT NULL DEFAULT 0.0,
  rating_food DECIMAL(2,1) NOT NULL DEFAULT 0.0,
  rating_safety DECIMAL(2,1) NOT NULL DEFAULT 0.0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_properties_city FOREIGN KEY (city_id) REFERENCES cities(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE amenities (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  type ENUM('Building','Common Area','Bedroom','Washroom') NOT NULL,
  icon VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE properties_amenities (
  property_id INT UNSIGNED NOT NULL,
  amenity_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (property_id, amenity_id),
  CONSTRAINT fk_pa_property FOREIGN KEY (property_id) REFERENCES properties(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_pa_amenity FOREIGN KEY (amenity_id) REFERENCES amenities(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE interested_users_properties (
  user_id INT UNSIGNED NOT NULL,
  property_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, property_id),
  CONSTRAINT fk_iup_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_iup_property FOREIGN KEY (property_id) REFERENCES properties(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE testimonials (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  property_id INT UNSIGNED NOT NULL,
  user_name VARCHAR(150) NOT NULL,
  content TEXT NOT NULL,
  CONSTRAINT fk_testimonial_property FOREIGN KEY (property_id) REFERENCES properties(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO cities (id, name) VALUES
(1,'Delhi'),(2,'Mumbai'),(3,'Bengaluru'),(4,'Hyderabad'),(5,'Pune');

-- Demo login: demo@pglife.com / password
INSERT INTO users (id,email,password,full_name,phone,gender,college_name) VALUES
(1,'demo@pglife.com',SHA1('password'),'Demo Student','9876543210','female','Modern College of Engineering'),
(2,'rahul@example.com',SHA1('password'),'Rahul Sharma','9876500001','male','Delhi University'),
(3,'priya@example.com',SHA1('password'),'Priya Patil','9876500002','female','Mumbai University');

INSERT INTO properties
(id,city_id,name,address,description,gender,rent,rating_clean,rating_food,rating_safety) VALUES
(1,1,'Saxena Paying Guest','Hauz Khas, New Delhi','A comfortable student PG with furnished rooms, regular housekeeping, Wi-Fi and easy access to colleges and public transport.','unisex',9000,4.3,4.0,4.5),
(2,1,'Navrang Girls Hostel','Lajpat Nagar, New Delhi','Secure and well-maintained accommodation for female students with meals, CCTV and common study areas.','female',10500,4.5,4.2,4.8),
(3,1,'Capital Boys PG','Mukherjee Nagar, Delhi','Affordable boys PG near coaching centres with Wi-Fi, power backup and laundry facilities.','male',7500,3.9,3.8,4.1),
(4,2,'Sea View Student Residence','Andheri West, Mumbai','Modern shared accommodation near metro stations with furnished rooms and daily housekeeping.','unisex',14000,4.4,4.1,4.4),
(5,2,'Sunshine Girls PG','Powai, Mumbai','Female-only PG with healthy meals, security, Wi-Fi and air-conditioned common spaces.','female',15500,4.6,4.3,4.7),
(6,2,'Metro Boys Hostel','Dadar, Mumbai','Budget-friendly male accommodation close to railway and bus connections.','male',11000,4.0,3.7,4.2),
(7,3,'Green Nest Coliving','Koramangala, Bengaluru','Student-friendly coliving space with fast Wi-Fi, community areas and regular cleaning.','unisex',12500,4.5,4.0,4.5),
(8,3,'Tech Park Women Hostel','Marathahalli, Bengaluru','Safe female hostel near IT parks and colleges with meals and transport access.','female',11500,4.4,4.1,4.8),
(9,3,'Campus Boys PG','BTM Layout, Bengaluru','Fully furnished rooms with Wi-Fi, laundry and nearby food options.','male',9500,4.1,3.9,4.3),
(10,4,'Pearl Residency','Gachibowli, Hyderabad','Comfortable unisex PG with spacious rooms, dining service and round-the-clock security.','unisex',11000,4.3,4.2,4.6),
(11,4,'Lotus Girls Hostel','Madhapur, Hyderabad','Well-connected female accommodation with CCTV, housekeeping and nutritious meals.','female',10500,4.5,4.4,4.7),
(12,4,'Deccan Boys PG','Ameerpet, Hyderabad','Affordable male PG with public transport access, Wi-Fi and power backup.','male',8000,3.9,3.8,4.1),
(13,5,'Pune Student Living','Shivajinagar, Pune','Central Pune student PG with furnished rooms and easy college connectivity.','unisex',10000,4.4,4.1,4.5);

INSERT INTO amenities (id,name,type,icon) VALUES
(1,'Air Conditioning','Bedroom','ac'),
(2,'Bed with Mattress','Bedroom','bed'),
(3,'CCTV Security','Building','cctv'),
(4,'Dining Area','Common Area','dining'),
(5,'Fire Extinguisher','Building','fireext'),
(6,'Geyser','Washroom','geyser'),
(7,'Lift','Building','lift'),
(8,'Parking','Building','parking'),
(9,'Power Backup','Building','powerbackup'),
(10,'RO Water','Common Area','rowater'),
(11,'Television','Common Area','tv'),
(12,'Washing Machine','Common Area','washingmachine'),
(13,'Wi-Fi','Common Area','wifi');

INSERT INTO properties_amenities (property_id, amenity_id)
SELECT p.id, a.id FROM properties p CROSS JOIN amenities a
WHERE a.id IN (2,3,4,5,6,9,10,12,13);

INSERT INTO properties_amenities (property_id, amenity_id) VALUES
(1,1),(1,7),(1,8),(2,1),(2,7),(4,1),(4,7),(4,8),(5,1),(5,7),
(7,1),(7,7),(7,8),(8,1),(10,1),(10,7),(10,8),(11,1),(11,7),(13,7),(13,8);

INSERT INTO interested_users_properties (user_id,property_id) VALUES
(1,1),(1,4),(1,7),(2,1),(2,3),(2,10),(3,2),(3,5),(3,8);

INSERT INTO testimonials (property_id,user_name,content) VALUES
(1,'Aarav Mehta','The rooms are clean, the location is convenient and the staff is helpful.'),
(1,'Sneha Joshi','A comfortable place for students with reliable Wi-Fi and good security.'),
(2,'Riya Kapoor','I felt safe here and the food and housekeeping were consistently good.'),
(4,'Aditya Rao','Great location near the metro and the common areas are well maintained.'),
(5,'Neha Kulkarni','The management is responsive and the facilities are suitable for students.'),
(7,'Karan Singh','Good coliving atmosphere, fast internet and easy access to nearby colleges.'),
(8,'Pooja Nair','Safe accommodation with friendly staff and useful facilities.'),
(10,'Ishita Verma','Spacious rooms and a convenient location for students and interns.');

SET FOREIGN_KEY_CHECKS = 1;
