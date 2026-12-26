CREATE DATABASE IF NOT EXISTS velox CHARACTER SET utf8mb4;
USE velox;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer'
);

CREATE TABLE cars (
  id INT AUTO_INCREMENT PRIMARY KEY,
  brand VARCHAR(50) NOT NULL,
  model VARCHAR(50) NOT NULL,
  year SMALLINT NOT NULL,
  type ENUM('Sedan','SUV','Sports','Luxury') NOT NULL,
  transmission ENUM('Automatic','Manual') NOT NULL DEFAULT 'Automatic',
  seats TINYINT NOT NULL DEFAULT 5,
  fuel VARCHAR(20) NOT NULL DEFAULT 'Petrol',
  price_per_day DECIMAL(8,2) NOT NULL,
  image VARCHAR(255),
  available TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  car_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  status ENUM('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
);

INSERT INTO cars (brand, model, year, type, price_per_day, image) VALUES
('Mercedes','C-Class',2024,'Sedan',80,'images/c1.jpg'),
('BMW','X5',2024,'SUV',120,'images/c2.jpg'),
('Toyota','RAV4',2023,'SUV',90,'images/c3.jpg'),
('Audi','A6',2023,'Sedan',100,'images/c4.jpg'),
('Chevrolet','Camaro',2022,'Sports',110,'images/c5.jpg'),
('Tesla','Model 3',2024,'Luxury',130,'images/c6.jpg');

UPDATE cars SET fuel = 'Electric' WHERE brand = 'Tesla';
