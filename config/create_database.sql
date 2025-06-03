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
    flight_company_id INT AUTO_INCREMENT PRIMARY KEY,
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
    city_id INT NOT NULL,
    iata_code CHAR(3) NOT NULL UNIQUE, 
    FOREIGN KEY (city_id) REFERENCES city(city_id)
);


CREATE TABLE flight (
    flight_id INT PRIMARY KEY,
    flight_number VARCHAR(6) UNIQUE NOT NULL,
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

drop table booking;
CREATE TABLE booking (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    booking_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('confirmed', 'pending') DEFAULT 'confirmed'
);

--delete cascade is a big nono, but for now it is ok
--Ajoute flightbooking table : info --> connecters à flight_id

CREATE TABLE flightbook (
    flightbook_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    flight_id INT NOT NULL,
    aeroport_depart_id INT NOT NULL,
    aeroport_arrive_id INT NOT NULL,
    FOREIGN KEY (booking_id) REFERENCES booking(booking_id) ON DELETE CASCADE,
    FOREIGN KEY (flight_id) REFERENCES flight(flight_id)
);

CREATE TABLE roombook (
    roombook_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    room_id INT NOT NULL,
    checkin_date DATE NOT NULL,
    checkout_date DATE NOT NULL,
    guests INT NOT NULL,
    FOREIGN KEY (booking_id) REFERENCES booking(booking_id),
    FOREIGN KEY (room_id) REFERENCES room(room_id)
);

CREATE TABLE booking_cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    room_id INT NOT NULL,
    checkin_date DATE NOT NULL,
    checkout_date DATE NOT NULL,
    guests INT NOT NULL,
    date_added DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES room(room_id)
);

CREATE TABLE activity_type (
    activity_type_id INT PRIMARY KEY AUTO_INCREMENT,
    type_name VARCHAR(50) NOT NULL  -- 'Free', 'Tour', 'Attraction'
);

CREATE TABLE theme (
    theme_id INT PRIMARY KEY,
    theme_name VARCHAR(255) NOT NULL
);