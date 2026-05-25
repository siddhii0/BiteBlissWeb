DROP DATABASE IF EXISTS bitebliss;

CREATE DATABASE bitebliss
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE bitebliss;


CREATE TABLE users (

u_id INT AUTO_INCREMENT PRIMARY KEY,

full_name VARCHAR(100) NOT NULL,

username VARCHAR(50)
UNIQUE NOT NULL,

email VARCHAR(100)
UNIQUE NOT NULL,

password VARCHAR(255)
NOT NULL,

phone VARCHAR(15),

address TEXT,

created_at TIMESTAMP
DEFAULT CURRENT_TIMESTAMP

);



CREATE TABLE admins (

a_id INT AUTO_INCREMENT
PRIMARY KEY,

username VARCHAR(50)
UNIQUE NOT NULL,

password VARCHAR(255)
NOT NULL

);



CREATE TABLE res_category(

c_id INT AUTO_INCREMENT
PRIMARY KEY,

c_name VARCHAR(50)
NOT NULL,

icon VARCHAR(20)

);



CREATE TABLE restaurant(

rs_id INT AUTO_INCREMENT
PRIMARY KEY,

title VARCHAR(100)
NOT NULL,

address VARCHAR(255),

image VARCHAR(255),

c_id INT,

is_open TINYINT(1)
DEFAULT 1,

avg_rating DECIMAL(2,1)
DEFAULT 0,

delivery_time VARCHAR(30),

min_order INT DEFAULT 0,

FOREIGN KEY(c_id)
REFERENCES
res_category(c_id)

);



CREATE TABLE dishes(

d_id INT AUTO_INCREMENT
PRIMARY KEY,

rs_id INT NOT NULL,

title VARCHAR(100)
NOT NULL,

description TEXT,

price DECIMAL(8,2)
NOT NULL,

img VARCHAR(255),

is_veg TINYINT(1)
DEFAULT 1,

is_available TINYINT(1)
DEFAULT 1,

FOREIGN KEY(rs_id)
REFERENCES
restaurant(rs_id)
ON DELETE CASCADE

);



CREATE TABLE orders(

o_id INT AUTO_INCREMENT
PRIMARY KEY,

u_id INT NOT NULL,

total_amount DECIMAL(10,2),

delivery_address TEXT,

payment_method
ENUM(
'cod',
'upi',
'card'
)
DEFAULT 'cod',

status
ENUM(

'placed',
'confirmed',
'preparing',
'out_for_delivery',
'delivered',
'cancelled'

)

DEFAULT 'placed',

created_at TIMESTAMP
DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP
DEFAULT CURRENT_TIMESTAMP
ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY(u_id)
REFERENCES users(u_id)

);



CREATE TABLE order_items(

oi_id INT AUTO_INCREMENT
PRIMARY KEY,

o_id INT NOT NULL,

d_id INT NOT NULL,

title VARCHAR(100),

quantity INT NOT NULL,

price DECIMAL(8,2),

FOREIGN KEY(o_id)
REFERENCES orders(o_id)
ON DELETE CASCADE,

FOREIGN KEY(d_id)
REFERENCES dishes(d_id)

);



INSERT INTO admins(

username,
password

)

VALUES(

'admin',

'$2y$10$6fNtv1g4MS0m0rFCxv1mbeUqzM8KbD6F1TVSLej7mK8jgfj5MzzrS'

);

/*
admin123
*/



INSERT INTO res_category
(c_name,icon)

VALUES

('North Indian','🍛'),

('Fast Food','🍔'),

('Pizza','🍕'),

('Desserts','🍰'),

('Chinese','🥡'),

('South Indian','🥘');



INSERT INTO restaurant(

title,
address,
image,
c_id,
avg_rating,
delivery_time,
min_order

)

VALUES

(
'Spice Kingdom',
'Mumbai',
'rest1.jpg',
1,
4.6,
'30 mins',
150
),

(
'Burger Spot',
'Andheri Mumbai',
'rest2.jpg',
2,
4.2,
'25 mins',
99
),

(
'Pizza Hub',
'Bandra',
'rest3.jpg',
3,
4.8,
'40 mins',
199
),

(
'Dragon Bowl',
'Powai',
'rest4.jpg',
5,
4.4,
'35 mins',
120
);



INSERT INTO dishes(

rs_id,
title,
description,
price,
img,
is_veg

)

VALUES

(
1,
'Paneer Butter Masala',
'Creamy tomato gravy with paneer',
280,
'paneer.jpg',
1
),

(
1,
'Veg Biryani',
'Long grain rice with spices',
220,
'biryani.jpg',
1
),

(
2,
'Chicken Burger',
'Loaded burger with cheese',
180,
'burger.jpg',
0
),

(
2,
'French Fries',
'Crispy salted fries',
120,
'fries.jpg',
1
),

(
3,
'Margherita Pizza',
'Classic cheese pizza',
320,
'pizza.jpg',
1
),

(
3,
'Farmhouse Pizza',
'Loaded veggie pizza',
420,
'farmhouse.jpg',
1
),

(
4,
'Veg Hakka Noodles',
'Street style noodles',
210,
'noodles.jpg',
1
),

(
4,
'Chicken Manchurian',
'Spicy chicken gravy',
290,
'manchurian.jpg',
0
);