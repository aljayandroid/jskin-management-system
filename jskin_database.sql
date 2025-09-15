CREATE DATABASE jskin;
USE jskin;


CREATE TABLE users (
  userID INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(100) DEFAULT NULL,
  email VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (userID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE admin (
  adminID INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(100) DEFAULT NULL,
  email VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (adminID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE dermatologist (
  dermatologistID INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(100) NOT NULL,
  contact_number VARCHAR(20) DEFAULT NULL,
  email VARCHAR(100) DEFAULT NULL,
  specialization VARCHAR(255) DEFAULT NULL,
  availability_status ENUM('available','busy','offline') DEFAULT 'available',
  created_at TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (dermatologistID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE forms (
  formID INT(11) NOT NULL AUTO_INCREMENT,
  userID INT(11) DEFAULT NULL,
  name VARCHAR(255) DEFAULT NULL,
  age INT(11) DEFAULT NULL,
  dob DATE DEFAULT NULL,
  gender VARCHAR(10) DEFAULT NULL,
  address TEXT DEFAULT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  email VARCHAR(255) DEFAULT NULL,
  pregnant_lactating VARCHAR(50) DEFAULT NULL,
  diabetic_heart_problem VARCHAR(50) DEFAULT NULL,
  menstruating VARCHAR(50) DEFAULT NULL,
  allergies_asthma VARCHAR(255) DEFAULT NULL,
  medications TEXT DEFAULT NULL,
  other_illness TEXT DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (formID),
  FOREIGN KEY (userID) REFERENCES users(userID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE services (
  serviceID INT(11) NOT NULL AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  benefits TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  session VARCHAR(100) DEFAULT NULL,
  image VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (serviceID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE appointments (
  appointmentID INT(11) NOT NULL AUTO_INCREMENT,
  formID INT(11) DEFAULT NULL,
  userID INT(11) DEFAULT NULL,
  serviceID INT(11) DEFAULT NULL,
  appointment_date DATE NOT NULL,
  appointment_time TIME NOT NULL,
  status ENUM('pending','approved','rejected','completed','cancelled') DEFAULT 'pending',
  notes TEXT DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (appointmentID),
  FOREIGN KEY (formID) REFERENCES forms(formID) ON DELETE CASCADE,
  FOREIGN KEY (userID) REFERENCES users(userID) ON DELETE CASCADE,
  FOREIGN KEY (serviceID) REFERENCES services(serviceID) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE video_consultations (
  consultationID INT(11) NOT NULL AUTO_INCREMENT,
  userID INT(11) DEFAULT NULL,
  dermatologistID INT(11) DEFAULT NULL,
  request_message TEXT DEFAULT NULL,
  status ENUM('pending','accepted','rejected','completed') DEFAULT 'pending',
  scheduled_datetime DATETIME DEFAULT NULL,
  meeting_link VARCHAR(500) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (consultationID),
  FOREIGN KEY (userID) REFERENCES users(userID) ON DELETE CASCADE,
  FOREIGN KEY (dermatologistID) REFERENCES dermatologist(dermatologistID) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE chat_messages (
  messageID INT(11) NOT NULL AUTO_INCREMENT,
  consultationID INT(11) DEFAULT NULL,
  sender_type ENUM('patient','dermatologist') DEFAULT NULL,
  sender_id INT(11) DEFAULT NULL,
  message TEXT NOT NULL,
  sent_at TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (messageID),
  FOREIGN KEY (consultationID) REFERENCES video_consultations(consultationID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO admin (username, password, name, email)
VALUES ('admin', 'admin123', 'System Administrator', 'dr.mary@gmail.com');


INSERT INTO users (username, password, name, email)
VALUES 
('aljay', 'adminaljay02', 'aleron jay c llenas', 'aleron.llenas@gmail.com'),
('mawiis', 'baby', 'mariz', 'mariz.olano@gmail.com');


INSERT INTO dermatologist (username, password, name, contact_number, email, specialization)
VALUES
('drmary', 'doctor123', 'Dr. Mary', '+1234567890', 'dr.mary@gmail.com', 'General Dermatology'),
('drderma', 'doctor123', 'Dr. Derma', '+1234567891', 'dr.derma@gmail.com', 'Cosmetic Dermatology');

