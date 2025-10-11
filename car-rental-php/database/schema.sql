-- MySQL schema for car rental
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cars (
  id INT AUTO_INCREMENT PRIMARY KEY,
  model VARCHAR(120) NOT NULL,
  rate_per_day DECIMAL(10,2) NOT NULL,
  seats TINYINT NOT NULL DEFAULT 4,
  transmission ENUM('AT','MT') NOT NULL DEFAULT 'AT',
  image_url VARCHAR(255) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(40) NOT NULL UNIQUE,
  car_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL,
  phone VARCHAR(60) NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  deposit_amount DECIMAL(10,2) NOT NULL,
  balance_amount DECIMAL(10,2) NOT NULL,
  status ENUM('pending','deposit_paid','paid','cancelled') NOT NULL DEFAULT 'pending',
  payment_method VARCHAR(40) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (car_id) REFERENCES cars(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_reference VARCHAR(40) NOT NULL,
  type ENUM('deposit','balance') NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  gateway VARCHAR(40) NOT NULL,
  transaction_id VARCHAR(80) NULL,
  status ENUM('paid','pending','failed') NOT NULL DEFAULT 'pending',
  proof_path VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_reference) REFERENCES bookings(reference)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO cars (model, rate_per_day, seats, transmission, image_url) VALUES
('Toyota Vios', 2000.00, 5, 'AT', '/assets/img/vios.jpg'),
('Mitsubishi Mirage', 1800.00, 5, 'AT', '/assets/img/mirage.jpg'),
('Toyota Innova', 3500.00, 7, 'AT', '/assets/img/innova.jpg');
