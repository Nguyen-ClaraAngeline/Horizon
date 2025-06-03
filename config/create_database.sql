DROP DATABASE IF EXISTS horizon;
CREATE DATABASE horizon DEFAULT CHARACTER SET = 'utf8mb4';

USE horizon;

CREATE TABLE companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    siret VARCHAR(14) NOT NULL,
    email_company VARCHAR(255) NOT NULL,
    password_company VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS users(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE country (
  country_id INT NOT NULL AUTO_INCREMENT,
  country_iso_code VARCHAR(10) DEFAULT NULL,
  country_name VARCHAR(200) NOT NULL,
  CONSTRAINT pk_country PRIMARY KEY (country_id)
);

CREATE TABLE city (
    city_id INT PRIMARY KEY,
    city_name VARCHAR(255) NOT NULL,
    country_id INT NOT NULL,
    FOREIGN KEY (country_id) REFERENCES country(country_id)
);


CREATE TABLE flight_company (
    flight_company_id INT PRIMARY KEY,
    flight_company_name VARCHAR(255) NOT NULL
);

CREATE TABLE timezone (
    timezone_id INT PRIMARY KEY AUTO_INCREMENT,
    iata_code VARCHAR(3) NOT NULL UNIQUE,
    timezone_name VARCHAR(50) NOT NULL -- 'Europe/Paris', 'America/New_York'
);

CREATE TABLE airport (
    airport_id INT AUTO_INCREMENT PRIMARY KEY,
    airport_name VARCHAR(255) NOT NULL,
    iata_code CHAR(3) NOT NULL UNIQUE, 
    city_id INT NOT NULL,

    FOREIGN KEY (city_id) REFERENCES city(city_id)
);

-- CREATE TABLE flight (
--     flight_id INT PRIMARY KEY,
--     flight_number VARCHAR(6) UNIQUE NOT NULL,
--     flight_depart_time DATETIME NOT NULL,
--     flight_arrive_time DATETIME NOT NULL,
--     airport_depart_id INT NOT NULL,
--     airport_arrive_id INT NOT NULL,
--     flight_company_id INT NOT NULL,
--     flight_availability BOOLEAN NOT NULL,
--     flight_capacity INT,
--     flight_price INT,

--     FOREIGN KEY (airport_depart_id) REFERENCES airport(airport_id),
--     FOREIGN KEY (airport_arrive_id) REFERENCES airport(airport_id),
--     FOREIGN KEY (flight_company_id) REFERENCES flight_company(flight_company_id)
-- );

-- VOLS POUR CIRCUIT
CREATE TABLE flight (
    flight_id INT AUTO_INCREMENT PRIMARY KEY,
    flight_number VARCHAR(6) UNIQUE NOT NULL,
    flight_depart_time DATETIME NOT NULL,
    flight_arrive_time DATETIME NOT NULL,
    airport_depart_id INT NOT NULL,
    airport_arrive_id INT NOT NULL,
    flight_company_id INT NOT NULL,
    flight_availability BOOLEAN NOT NULL,
    flight_capacity INT,
    flight_price INT NOT NULL,
    city_depart_id INT NOT NULL,
    city_arrive_id INT NOT NULL,
    
    FOREIGN KEY (city_depart_id) REFERENCES city(city_id),
    FOREIGN KEY (city_arrive_id) REFERENCES city(city_id),
    FOREIGN KEY (airport_depart_id) REFERENCES airport(airport_id),
    FOREIGN KEY (airport_arrive_id) REFERENCES airport(airport_id)
);


CREATE TABLE hotel (
    hotel_id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_name VARCHAR(255) NOT NULL,
    hotel_availability BOOLEAN NOT NULL,
    hotel_type VARCHAR(255) NOT NULL,
    hotel_capacity INT NOT NULL,
    hotel_rating VARCHAR(255),
    hotel_description VARCHAR(500),
    hotel_price INT NOT NULL,
    city_id INT NOT NULL,

    FOREIGN KEY (city_id) REFERENCES city(city_id)
);

CREATE TABLE room (
   room_id INT AUTO_INCREMENT PRIMARY KEY,
   hotel_id INT NOT NULL,
   total_room INT NOT NULL,  
   room_occupancy INT DEFAULT NULL, 
   room_name VARCHAR(50) NOT NULL, 
   room_description VARCHAR(500),
   room_price INT NOT NULL,
   FOREIGN KEY (hotel_id) REFERENCES hotel(hotel_id)
);

CREATE TABLE booking (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE flightbook (
    flightbook_id INT AUTO_INCREMENT PRIMARY KEY,
    flight_id INT NOT NULL,
    passenger_nbr INT DEFAULT 1,
    FOREIGN KEY (flight_id) REFERENCES flight(flight_id) ON DELETE CASCADE
);

CREATE TABLE roombook (
    roombook_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    room_id INT NOT NULL,
    guests INT DEFAULT 1,
    totalNights INT NOT NULL,
    totalPrice INT NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE NOT NULL,
    FOREIGN KEY (booking_id) REFERENCES booking(booking_id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES room(room_id) ON DELETE CASCADE
);


-- flight : passager prix (dates dp/ar)
CREATE TABLE booking_flightbook (
    booking_id INT,
    flightbook_id INT,
    PRIMARY KEY (booking_id, flightbook_id),
    FOREIGN KEY (booking_id) REFERENCES booking(booking_id) ON DELETE CASCADE,
    FOREIGN KEY (flightbook_id) REFERENCES flightbook(flightbook_id) ON DELETE CASCADE
);

-- room : guests prix (total nights)
CREATE TABLE booking_roombook (
    booking_id INT,
    roombook_id INT,
    PRIMARY KEY (booking_id, roombook_id),
    FOREIGN KEY (booking_id) REFERENCES booking(booking_id) ON DELETE CASCADE,
    FOREIGN KEY (roombook_id) REFERENCES roombook(roombook_id) ON DELETE CASCADE
);

CREATE TABLE theme (
    theme_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    theme_name VARCHAR(255) NOT NULL
);

CREATE TABLE activity (
    activity_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    activity_name VARCHAR(255) NOT NULL,
    city_id INT NOT NULL,
    description TEXT,
    capacity INT DEFAULT NULL,
    start_time TIME DEFAULT NULL,
    end_time TIME DEFAULT NULL,
    is_reservable BOOLEAN NOT NULL,
    price INT DEFAULT NULL,
    theme_id INT NOT NULL,
    availability BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (city_id) REFERENCES city(city_id),
    FOREIGN KEY (theme_id) REFERENCES theme(theme_id)
);

CREATE TABLE activity_theme (
    activity_id INT NOT NULL,
    theme_id INT NOT NULL,
    PRIMARY KEY (activity_id, theme_id),
    FOREIGN KEY (activity_id) REFERENCES activity(activity_id),
    FOREIGN KEY (theme_id) REFERENCES theme(theme_id)
);

INSERT INTO booking (user_id)
VALUES (1);