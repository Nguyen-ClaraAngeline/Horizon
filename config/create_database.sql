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
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(50) NOT NULL,
    nom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE country (
  country_id INT NOT NULL AUTO_INCREMENT,
  country_iso_code VARCHAR(10) DEFAULT NULL,
  country_name VARCHAR(200) DEFAULT NULL,
  CONSTRAINT pk_country PRIMARY KEY (country_id)
);

CREATE TABLE city (
    city_id INT PRIMARY KEY,
    city_name VARCHAR(255) NOT NULL,
    country_id INT NOT NULL,
    FOREIGN KEY (country_id) REFERENCES country(country_id)
);

-- change name hotel_category -> hotel_rating
-- hotel_price -> not sure if need to delete 
-- hotel_capacity -> verify with rooms -> make sure can host enough guests
CREATE TABLE hotel (
    hotel_id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_name VARCHAR(255) NOT NULL,
    hotel_availability BOOLEAN NOT NULL,
    hotel_type VARCHAR(255) NOT NULL,
    hotel_capacity INT,
    hotel_rating VARCHAR(255),
    hotel_description VARCHAR(500),
    hotel_price INT NOT NULL,
    city_id INT NOT NULL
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
    total_guests INT NOT NULL,
    checkin_date DATE NOT NULL,
    checkout_date DATE NOT NULL,
    total_amount INT NOT NULL
);


CREATE TABLE roombook(
    roombook_id INT AUTO_INCREMENT PRIMARY KEY,
    room_id INT NOT NULL, 
    booking_id INT NOT NULL, 
    FOREIGN KEY (room_id) REFERENCES room(room_id),
    FOREIGN KEY (booking_id) REFERENCES booking(booking_id)
);

CREATE TABLE flight_company (
    flight_company_id INT PRIMARY KEY,
    flight_company_name VARCHAR(255) NOT NULL
);

CREATE TABLE timezone (
    timezone_id INT PRIMARY KEY AUTO_INCREMENT,
    timezone_name VARCHAR(50) NOT NULL UNIQUE -- 'Europe/Paris', 'America/New_York'
);


CREATE TABLE airport (
    airport_id INT AUTO_INCREMENT PRIMARY KEY,
    airport_name VARCHAR(255) NOT NULL,
    city_id INT NOT NULL,
    iata_code CHAR(3) NOT NULL UNIQUE, 
    timezone_id INT NOT NULL,
    FOREIGN KEY (timezone_id) REFERENCES timezone(timezone_id),
    FOREIGN KEY (city_id) REFERENCES city(city_id)
);
CREATE TABLE flight (
    flight_id INT PRIMARY KEY,
    flight_depart_time DATETIME NOT NULL,
    flight_arrive_time DATETIME NOT NULL,
    airport_depart_id INT NOT NULL,
    airport_arrive_id INT NOT NULL,
    flight_company_id INT NOT NULL,
    flight_availability BOOLEAN NOT NULL,
    flight_capacity INT,
    flight_price INT,

    FOREIGN KEY (airport_depart_id) REFERENCES airport(airport_id),
    FOREIGN KEY (airport_arrive_id) REFERENCES airport(airport_id),
    FOREIGN KEY (flight_company_id) REFERENCES flight_company(flight_company_id)
);


-- create TABLE flight_booking (
--     booking_id INT AUTO_INCREMENT PRIMARY KEY,
--     flight_id INT NOT NULL,
--     -- passenger_name VARCHAR(255) NOT NULL,
--     -- passenger_email VARCHAR(255),
--     guests_count INT NOT NULL DEFAULT 1, -- includes the main passenger
--     booking_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

--     FOREIGN KEY (flight_id) REFERENCES flight(flight_id)
-- )

CREATE TABLE activity_type (
    activity_type_id INT PRIMARY KEY AUTO_INCREMENT,
    type_name VARCHAR(50) NOT NULL  -- 'Free', 'Tour', 'Attraction'
);

CREATE TABLE activity (
    activity_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    activity_name VARCHAR(255) NOT NULL,
    city_id INT NOT NULL,
    description TEXT,
    capacity INT DEFAULT NULL,
    start_time TIME DEFAULT NULL,
    end_time TIME DEFAULT NULL,
    open_days VARCHAR(50) DEFAULT NULL,  -- e.g. 'Mon,Tue,Wed,Thu,Fri'
    is_reservable BOOLEAN NOT NULL,
    price INT DEFAULT NULL,
    activity_type_id INT NOT NULL,
    availability BOOLEAN NOT NULL DEFAULT TRUE,

    FOREIGN KEY (city_id) REFERENCES city(city_id),
    FOREIGN KEY (activity_type_id) REFERENCES activity_type(activity_type_id)
);

CREATE TABLE theme (
    theme_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    theme_name VARCHAR(255) NOT NULL
);

CREATE TABLE activity_theme (
    activity_id INT NOT NULL,
    theme_id INT NOT NULL,

    PRIMARY KEY (activity_id, theme_id),
    FOREIGN KEY (activity_id) REFERENCES activity(activity_id),
    FOREIGN KEY (theme_id) REFERENCES theme(theme_id)
);