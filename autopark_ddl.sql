# autopark - id | name
# cars - id | type | model | price | autopark_id (FK)
# drivers - id | name | phone | car_id (FK)
# customers - id | name | phone
# orders - id | driver_id | customer_id | start | destination | total

CREATE TABLE IF NOT EXISTS autopark (
    id SMALLINT UNSIGNED PRIMARY KEY AUTO_INCREMENT, # -127 -> 127 UNSIGNED 0 -> 255
    name VARCHAR(150) UNIQUE NOT NULL # VARCHAR 255
);

CREATE TABLE IF NOT EXISTS cars (
    id MEDIUMINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    autopark_id SMALLINT UNSIGNED NULL, # FK
    type ENUM('econom', 'standard', 'comfort', 'business') NOT NULL DEFAULT 'econom',
    model VARCHAR(255) NOT NULL,
    price FLOAT UNSIGNED NOT NULL DEFAULT 1,

    FOREIGN KEY `fk_autopark_id` (autopark_id)
        REFERENCES autopark(id)
        ON DELETE SET NULL
);

# drivers - id | name | phone | car_id (FK)
CREATE TABLE IF NOT EXISTS drivers (
   id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
   car_id MEDIUMINT UNSIGNED NULL,
   name VARCHAR(35) NOT NULL,
   phone VARCHAR(15) UNIQUE NOT NULL,

   FOREIGN KEY `fk_car_id` (car_id)
       REFERENCES cars(id)
       ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS customers (
     id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
     name VARCHAR(35) NOT NULL,
     phone VARCHAR(15) UNIQUE NOT NULL
);

# orders - id | driver_id | customer_id | start | destination | total
CREATE TABLE IF NOT EXISTS orders (
      id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
      driver_id INT UNSIGNED NULL,
      customer_id BIGINT UNSIGNED NULL,
      start VARCHAR(255) NOT NULL,
      destination VARCHAR(255) NOT NULL,
      total FLOAT UNSIGNED NOT NULL,

      FOREIGN KEY `fk_driver_id`(driver_id) REFERENCES drivers(id)
          ON DELETE SET NULL,
      FOREIGN KEY `fk_customer_id`(customer_id) REFERENCES customers(id)
          ON DELETE SET NULL
);

/**
  CHAR (0-255)(5) [][][][][] -> hi -> [h][i][_][_][_] -> length: 5
  country_code -> UA, US, DE, SP, PL [X][X]
  VARCHAR (0-255)(5) [][][][][] -> hi -> [h][i][][][] +1-2b (value length) -> length: 2
  name
  email
  surname
  gender
 */
