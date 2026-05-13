# ALTER TABLE customers DROP COLUMN phone;
# ALTER TABLE customers ADD COLUMN rating FLOAT UNSIGNED NOT NULL DEFAULT 0;
# ALTER TABLE customers MODIFY COLUMN rating INT
# ALTER TABLE customers ADD INDEX
# ALTER DATABASE nt_04_db;
# INSERT INTO customers
#     (name, phone)
# VALUES
#     ('John', '003'),
#     ('Denys', '004')
# UPDATE customers SET phone = '005' WHERE id = 3; # update 1 row
# DELETE FROM customers WHERE id IN (3, 4, 5);

# Queries:
# SELECT * (all columns) | column1, SUM(column2)
# FROM table
# [JOIN table2 ON table.fk = table2.pk]
# [WHERE (rating > 4.3 AND id < 100) OR another_conditions]
# [
#   GROUP BY column1
#   [HAVING condition] # WHERE for GROUP BY
# ]
# [ORDER BY column ASC|DESC] # sort ASC - 0-9 (by default) | DESC 9-0
# [LIMIT] # per page 10
# [OFFSET] # 20


# [id][sum]
# [4] [100]
# [3] [250]


# SELECT d.name, d.phone, c.model, c.price, ap.name
# FROM drivers d
# LEFT JOIN cars c ON d.car_id = c.id
# LEFT JOIN autopark ap ON c.autopark_id = ap.id

# SELECT ap.name, COUNT(c.id) as cars_count, MIN(c.price) as min_price, MAX(c.price) as max_price, AVG(c.price) as avg_price
# FROM autopark ap
# LEFT JOIN cars c ON ap.id = c.autopark_id
# GROUP BY ap.name
# HAVING avg_price > 200 AND cars_count > 3
# ORDER BY min_price

# SELECT o.start, o.destination, o.total, ct.name as customer_name, ct.phone as c_phone, d.name as d_name, d.phone as d_phone, c.model, c.type
# FROM orders o
# LEFT JOIN customers ct on o.customer_id = ct.id
# LEFT JOIN drivers d on o.driver_id = d.id
# LEFT JOIN cars c on d.car_id = c.id
# WHERE o.id = 5
