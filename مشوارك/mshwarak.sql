-- Create Database
CREATE DATABASE mshwarak;
USE mshwarak;

-- Users Table
CREATE TABLE users AS
SELECT 
1 AS id,
'أحمد محمد علي' AS name,
'01012345678' AS phone,
'ahmed@example.com' AS email,
'123456' AS password,
CURRENT_TIMESTAMP AS created_at
UNION ALL
SELECT 2,'فاطمة محمود حسن','01023456789','fatma@example.com','123456',CURRENT_TIMESTAMP
UNION ALL
SELECT 3,'محمد علي سليم','01034567890','mohamed@example.com','123456',CURRENT_TIMESTAMP
UNION ALL
SELECT 4,'سارة يوسف إبراهيم','01045678901','sara@example.com','123456',CURRENT_TIMESTAMP
UNION ALL
SELECT 5,'خالد أحمد محمد','01056789012','khaled@example.com','123456',CURRENT_TIMESTAMP
;

-- Drivers Table
CREATE TABLE drivers AS
SELECT 
1 AS id,
'محمود أحمد حسن' AS name,
'01112345678' AS phone,
'mahmoud@example.com' AS email,
'12345678901234' AS national_id,
'DL001' AS license_number,
'القاهرة، المعادي' AS address,
'هيونداي' AS car_brand,
'إلنترا' AS car_model,
2023 AS car_year,
'أبيض' AS car_color,
'أ ب ج 1234' AS car_plate,
4 AS car_seats,
'5-10 سنوات' AS experience,
4.9 AS rating,
'active' AS status,
CURRENT_TIMESTAMP AS created_at
UNION ALL
SELECT 2,'أحمد علي محمد','01123456789','ahmeddriver@example.com','23456789012345','DL002','الجيزة، الدقي','تويوتا','كامري',2024,'أسود','ب ج د 5678',4,'10+ سنوات',4.8,'active',CURRENT_TIMESTAMP
UNION ALL
SELECT 3,'خالد حسن إبراهيم','01134567890','khaleddriver@example.com','34567890123456','DL003','الإسكندرية، سموحة','مرسيدس بنز','E-Class',2023,'فضي','ج د ه 9012',4,'3-5 سنوات',5.0,'active',CURRENT_TIMESTAMP
UNION ALL
SELECT 4,'علي محمد سليم','01145678901','alidriver@example.com','45678901234567','DL004','القاهرة، مصر الجديدة','شيفروليه','أفيو',2022,'أزرق','د ه و 3456',4,'1-3 سنوات',4.7,'active',CURRENT_TIMESTAMP
UNION ALL
SELECT 5,'يوسف إبراهيم','01156789012','youssefdriver@example.com','56789012345678','DL005','المنصورة','كيا','سيراتو',2023,'أحمر','ه و ي 7890',4,'5-10 سنوات',4.6,'active',CURRENT_TIMESTAMP
;

-- Trips Table
CREATE TABLE trips AS
SELECT 
1 AS id,
1 AS driver_id,
'ميدان التحرير، القاهرة' AS from_location,
'مطار القاهرة الدولي' AS to_location,
'2025-02-01' AS trip_date,
'08:00:00' AS trip_time,
150.00 AS price,
3 AS seats_available,
'available' AS status,
CURRENT_TIMESTAMP AS created_at
UNION ALL
SELECT 2,2,'ميدان التحرير، القاهرة','مطار القاهرة الدولي','2025-02-01','09:30:00',180.00,2,'available',CURRENT_TIMESTAMP
UNION ALL
SELECT 3,3,'القاهرة','الإسكندرية','2025-02-02','10:00:00',350.00,3,'available',CURRENT_TIMESTAMP
UNION ALL
SELECT 4,4,'الجيزة','الساحل الشمالي','2025-02-03','07:00:00',400.00,4,'available',CURRENT_TIMESTAMP
UNION ALL
SELECT 5,5,'المعادي','مدينة نصر','2025-02-01','18:00:00',80.00,2,'available',CURRENT_TIMESTAMP
;

-- Bookings Table
CREATE TABLE bookings AS
SELECT 
1 AS id,
1 AS trip_id,
1 AS user_id,
2 AS passengers,
'confirmed' AS status,
CURRENT_TIMESTAMP AS booking_date
UNION ALL
SELECT 2,2,2,1,'completed',CURRENT_TIMESTAMP
UNION ALL
SELECT 3,3,3,3,'confirmed',CURRENT_TIMESTAMP
UNION ALL
SELECT 4,4,4,2,'pending',CURRENT_TIMESTAMP
UNION ALL
SELECT 5,5,5,1,'confirmed',CURRENT_TIMESTAMP
;

-- Reviews Table
CREATE TABLE reviews AS
SELECT 
1 AS id,
1 AS trip_id,
1 AS user_id,
1 AS driver_id,
5 AS rating,
'تجربة رائعة جداً! السائق كان محترفاً جداً ووصل في الوقت المحدد.' AS comment,
CURRENT_TIMESTAMP AS review_date
UNION ALL
SELECT 2,2,2,2,5,'خدمة ممتازة! السيارة كانت نظيفة ومريحة.',CURRENT_TIMESTAMP
UNION ALL
SELECT 3,3,3,3,5,'أفضل منصة حجز مواصلات في مصر! أنصح الجميع.',CURRENT_TIMESTAMP
UNION ALL
SELECT 4,4,4,4,4,'خدمة جيدة جداً. السائق كان في الوقت المحدد.',CURRENT_TIMESTAMP
UNION ALL
SELECT 5,5,5,5,5,'ممتاز جداً! سائق محترف وعارف بالطريق.',CURRENT_TIMESTAMP
;
