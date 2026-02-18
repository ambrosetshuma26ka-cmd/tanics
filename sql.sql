CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE service_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_service_name VARCHAR(255) DEFAULT NULL, -- Parent service name
    service_name VARCHAR(255) NOT NULL, -- Service name
    description TEXT, -- Description
    image VARCHAR(255) DEFAULT NULL, -- Main image
    additional_image1 VARCHAR(255) DEFAULT NULL, -- Additional image 1
    additional_image2 VARCHAR(255) DEFAULT NULL, -- Additional image 2
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    rating TINYINT NOT NULL, -- Rating out of 10
    review TEXT NOT NULL, -- Review text
    emojis VARCHAR(255), -- JSON or comma-separated string for emojis
    stickers VARCHAR(255), -- JSON or comma-separated string for stickers
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    author_name VARCHAR(255),
    author_email VARCHAR(255),
    author_picture VARCHAR(255),
    blog_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    meeting_type ENUM('Face-to-Face', 'Online') NOT NULL,
    meeting_location VARCHAR(255) DEFAULT NULL, -- Only for Face-to-Face
    zoom_link VARCHAR(255) DEFAULT NULL, -- Only for Online
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('Booked', 'Completed', 'Cancelled') DEFAULT 'Booked',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slot_date DATE NOT NULL,
    slot_time TIME NOT NULL,
    status ENUM('Available', 'Booked', 'Busy') DEFAULT 'Available'
);

CREATE TABLE admin_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    busy_date DATE NOT NULL,
    reason TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    surname VARCHAR(100),
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
	picture varchar(200)
);
CREATE TABLE reset_code (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    reset_code VARCHAR(6) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
