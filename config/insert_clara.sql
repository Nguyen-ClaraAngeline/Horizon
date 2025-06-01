-- Outbound: AUH → DXB
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) 
VALUES (2001, '2025-07-01 08:30:00', '2025-07-01 09:20:00', 1, 2, 11, true, 180, 350);

-- Return: DXB → AUH
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) 
VALUES (2002, '2025-07-05 17:00:00', '2025-07-05 17:50:00', 2, 1, 11, true, 180, 350);

-- Flight 1: AUH → DXB (Morning Flight)
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) 
VALUES (3001, '2025-07-10 08:00:00', '2025-07-10 08:50:00', 1, 2, 11, TRUE, 180, 300);

-- Flight 2: DXB → AUH (Evening Flight)
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) 
VALUES (3002, '2025-07-15 19:00:00', '2025-07-15 19:50:00', 2, 1, 11, TRUE, 180, 320);

-- Flight 3: CDG → JFK (Transatlantic Flight)
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) 
VALUES (3003, '2025-08-01 10:00:00', '2025-08-01 13:00:00', 3, 4, 12, TRUE, 250, 850);

-- Flight 4: JFK → CDG (Return Flight)
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) 
VALUES (3004, '2025-08-10 16:00:00', '2025-08-11 05:30:00', 4, 3, 12, TRUE, 250, 870);

-- Flight 5: LHR → NRT (Long-haul Flight)
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, airport_depart_id, airport_arrive_id, flight_company_id, flight_availability, flight_capacity, flight_price) 
VALUES (3005, '2025-09-01 12:00:00', '2025-09-02 09:00:00', 5, 6, 13, TRUE, 300, 1200);


--hotel 
INSERT INTO hotel (hotel_name, hotel_availability, hotel_type, hotel_capacity, hotel_rating, hotel_description, hotel_price, city_id) VALUES
('Skyline Hotel', TRUE, 'Luxury', 20, '4-star', 'Modern hotel in New York', 300, 413),
('Oceanview Inn', TRUE, 'Boutique', 15, '3-star', 'Cozy hotel near the beach', 220, 415),
('Eiffel Comfort', TRUE, 'Business', 25, '5-star', 'Hotel with Eiffel Tower view', 350, 147),
('Tokyo Grand Stay', TRUE, 'Luxury', 30, '4-star', 'Comfort and tradition in Tokyo', 280, 226),
('Kyoto Zen Retreat', TRUE, 'Boutique', 10, '3-star', 'Peaceful stay in old Kyoto', 200, 472),
('Hotel Rome', TRUE, 'Hôtels', 20, '2 étoiles', 'Meilleur Hotel de Rome', 100, 213);


--timezone
INSERT INTO timezone (iata_code, timezone_name) VALUES 
('AUH', 'Asia/Dubai'),
('DXB', 'Asia/Dubai'),
('CDG', 'Europe/Paris'),
('ORY', 'Europe/Paris'),
('JFK', 'America/New_York'),
('LAX', 'America/Los_Angeles'),
('SFO', 'America/Los_Angeles'),
('LHR', 'Europe/London'),
('LGW', 'Europe/London'),
('NRT', 'Asia/Tokyo'),
('HND', 'Asia/Tokyo'),
('SIN', 'Asia/Singapore'),
('BKK', 'Asia/Bangkok'),
('FRA', 'Europe/Berlin'),
('MUC', 'Europe/Berlin'),
('AMS', 'Europe/Amsterdam'),
('MAD', 'Europe/Madrid'),
('IST', 'Europe/Istanbul'),
('GRU', 'America/Sao_Paulo'),
('CPT', 'Africa/Johannesburg');
