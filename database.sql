DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS wishlist;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS properties;
DROP TABLE IF EXISTS cities;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE cities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    image VARCHAR(255)
);

CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    city_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    address TEXT NOT NULL,
    rent INT NOT NULL,
    gender VARCHAR(20),
    food_available VARCHAR(10),
    wifi VARCHAR(10),
    furnished VARCHAR(10),
    rating DECIMAL(2,1) DEFAULT 4.0,
    image VARCHAR(255),
    description TEXT,
    status VARCHAR(20) DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (city_id) REFERENCES cities(id)
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    property_id INT NOT NULL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(30) DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (property_id) REFERENCES properties(id)
);

CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    property_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (property_id) REFERENCES properties(id)
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    property_id INT NOT NULL,
    rating INT NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (property_id) REFERENCES properties(id)
);


INSERT INTO admins (username, password)
VALUES ('admin', 'admin123');

INSERT INTO cities (name, image) VALUES
('Pune', 'pune.jpg'),
('Mumbai', 'mumbai.jpg'),
('Delhi', 'delhi.jpg'),
('Bangalore', 'bangalore.jpg');

INSERT INTO properties 
(city_id, name, address, rent, gender, food_available, wifi, furnished, rating, image, description)
VALUES
(1, 'Green View PG', 'Shivajinagar, Pune', 8000, 'Female', 'Yes', 'Yes', 'Yes', 4.5, 'pg1.jpg', 'Safe and affordable PG near college and bus stop.'),
(1, 'Comfort Stay PG', 'Kothrud, Pune', 7500, 'Unisex', 'Yes', 'Yes', 'Yes', 4.3, 'pg2.jpg', 'Fully furnished PG with food, WiFi and study-friendly environment.'),
(1, 'Royal Girls PG', 'Viman Nagar, Pune', 9500, 'Female', 'Yes', 'Yes', 'Yes', 4.6, 'pg4.jpg', 'Premium girls PG with security and modern facilities.'),
(2, 'City Life PG', 'Andheri, Mumbai', 12000, 'Male', 'Yes', 'Yes', 'Yes', 4.2, 'pg3.jpg', 'Fully furnished PG with food and laundry service.'),
(3, 'Metro Stay PG', 'Laxmi Nagar, Delhi', 9000, 'Unisex', 'No', 'Yes', 'Yes', 4.1, 'pg5.jpg', 'Budget-friendly PG near metro station.'),
(4, 'Tech Park PG', 'Electronic City, Bangalore', 11000, 'Male', 'Yes', 'Yes', 'Yes', 4.4, 'pg6.jpg', 'Best PG for students and IT professionals.');