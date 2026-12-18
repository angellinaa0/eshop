CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;
DROP PROCEDURE IF EXISTS spAddItemToCatalog; DROP PROCEDURE IF EXISTS spGetCatalog; DROP PROCEDURE IF EXISTS spGetItemsForBasket;
DROP PROCEDURE IF EXISTS spSaveOrder; DROP PROCEDURE IF EXISTS spSaveOrderedItems; DROP PROCEDURE IF EXISTS spGetOrders;
DROP PROCEDURE IF EXISTS spGetOrderedItems; DROP PROCEDURE IF EXISTS spSaveAdmin; DROP PROCEDURE IF EXISTS spGetAdmin;
CREATE TABLE IF NOT EXISTS catalog (id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(255) NOT NULL,author VARCHAR(255) NOT NULL,price DECIMAL(10,2) NOT NULL,pubyear SMALLINT NOT NULL);
CREATE TABLE IF NOT EXISTS orders (id INT AUTO_INCREMENT PRIMARY KEY,order_id VARCHAR(64) NOT NULL UNIQUE,customer VARCHAR(255) NOT NULL,email VARCHAR(255) NOT NULL,phone VARCHAR(50) NOT NULL,address TEXT NOT NULL,created TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS ordered_items (id INT AUTO_INCREMENT PRIMARY KEY,order_id VARCHAR(64) NOT NULL,item_id INT NOT NULL,quantity INT NOT NULL,FOREIGN KEY(order_id) REFERENCES orders(order_id) ON DELETE CASCADE,FOREIGN KEY(item_id) REFERENCES catalog(id));
CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY,login VARCHAR(100) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,email VARCHAR(255) NOT NULL,created TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT IGNORE INTO admins(login,password,email) VALUES('admin','$2y$12$4OBKNc.rKfUXDAG2Yr6D2uY0Z6xoBprpiJc70Lk1GkLUFw0ujp.Vm','admin@example.com');
DELIMITER $$
CREATE PROCEDURE spAddItemToCatalog(IN p_title VARCHAR(255),IN p_author VARCHAR(255),IN p_price DECIMAL(10,2),IN p_pubyear SMALLINT) BEGIN INSERT INTO catalog(title,author,price,pubyear) VALUES(p_title,p_author,p_price,p_pubyear); END$$
CREATE PROCEDURE spGetCatalog() BEGIN SELECT * FROM catalog ORDER BY id DESC; END$$
CREATE PROCEDURE spGetItemsForBasket(IN p_items JSON) BEGIN SELECT c.*, CAST(JSON_UNQUOTE(JSON_EXTRACT(p_items, CONCAT('$.\"', c.id, '\"'))) AS UNSIGNED) AS quantity FROM catalog c WHERE JSON_CONTAINS_PATH(p_items,'one',CONCAT('$.\"',c.id,'\"'));  END$$
CREATE PROCEDURE spSaveOrder(IN p_order_id VARCHAR(64),IN p_customer VARCHAR(255),IN p_email VARCHAR(255),IN p_phone VARCHAR(50),IN p_address TEXT) BEGIN INSERT INTO orders(order_id,customer,email,phone,address) VALUES(p_order_id,p_customer,p_email,p_phone,p_address); END$$
CREATE PROCEDURE spSaveOrderedItems(IN p_order_id VARCHAR(64),IN p_item_id INT,IN p_quantity INT) BEGIN INSERT INTO ordered_items(order_id,item_id,quantity) VALUES(p_order_id,p_item_id,p_quantity); END$$
CREATE PROCEDURE spGetOrders() BEGIN SELECT * FROM orders ORDER BY created DESC; END$$
CREATE PROCEDURE spGetOrderedItems(IN p_order_id VARCHAR(64)) BEGIN SELECT c.*,oi.quantity FROM ordered_items oi JOIN catalog c ON c.id=oi.item_id WHERE oi.order_id=p_order_id; END$$
CREATE PROCEDURE spSaveAdmin(IN p_login VARCHAR(100),IN p_password VARCHAR(255),IN p_email VARCHAR(255)) BEGIN INSERT INTO admins(login,password,email) VALUES(p_login,p_password,p_email); END$$
CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(100)) BEGIN SELECT * FROM admins WHERE login=p_login LIMIT 1; END$$
DELIMITER ;
