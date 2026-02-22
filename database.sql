-- Database Schema for BayanBites

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    image VARCHAR(255)
);

-- Restaurants table
CREATE TABLE IF NOT EXISTS restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    address TEXT,
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Food Items table
CREATE TABLE IF NOT EXISTS food_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
    delivery_address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order Items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    food_item_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (food_item_id) REFERENCES food_items(id) ON DELETE CASCADE
);

-- Sample Data
INSERT INTO users (name, email, password, role, address, phone) VALUES
('Admin User', 'admin@bayanbites.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Admin Office, Manila', '09123456789'),
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '123 Street, Makati', '09876543210');

INSERT INTO categories (name, image) VALUES
('Fast Food', 'https://images.unsplash.com/photo-1561758033-d89a9ad46330?w=100'),
('Filipino Classics', 'https://images.unsplash.com/photo-1523905335934-3ed94691f1bc?w=100'),
('Desserts', 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=100'),
('Grill', 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=100');

INSERT INTO restaurants (name, description, address, category_id, image) VALUES
('Jollibee', 'Home of the famous Chickenjoy!', 'Multiple Branches, Manila', 1, 'https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?w=500'),
('Mang Inasal', 'Hahanap-hanapin ang sarap ng BBQ!', 'Quezon City', 4, 'https://images.unsplash.com/photo-1544025162-d76694265947?w=500'),
('Max\'s Restaurant', 'The House That Fried Chicken Built.', 'Makati City', 2, 'https://images.unsplash.com/photo-1626700051175-656a433b1145?w=500');

INSERT INTO food_items (restaurant_id, name, description, price, image) VALUES
(1, 'Chickenjoy Bucket', '6-pc Crispylicious Chickenjoy Bucket.', 450.00, 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=200'),
(1, 'Jolly Spaghetti', 'Sweet-style spaghetti with ham and cheese.', 60.00, 'https://images.unsplash.com/photo-1516100882582-76c97882e92c?w=200'),
(2, 'Chicken Inasal PM1', 'Charcoal-grilled chicken with rice.', 150.00, 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=200'),
(3, 'Whole Fried Chicken', 'Regular whole fried chicken.', 550.00, 'https://images.unsplash.com/photo-1567622624559-73b4fe69e0b2?w=200');
