create table addresses(
id BIGINT UNSIGNED primary key AUTO_INCREMENT not null,     
cep varchar(8) not null,
state varchar(2) not null,
city varchar(255) not null,
neighborhood varchar(255) not null,
street varchar(255) not null,
number int not null
);
create table customers (
cpf varchar(11) PRIMARY KEY not null,    
name varchar(255) not null,
address_id BIGINT UNSIGNED not null,
created_at timestamp DEFAULT CURRENT_TIMESTAMP
);
create table statusses(
id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT not null,
name_status varchar(255) not null,
desciption varchar(255) null    
);
create table products(
id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT not null,
product_description longText not null,
status_id BIGINT UNSIGNED not null
);
create table orders(
id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT not null,
created_at timestamp DEFAULT CURRENT_TIMESTAMP,
updated_at timestamp null,
customer_cpf varchar(11) not null,
product_id BIGINT UNSIGNED
);

ALTER TABLE customers
ADD CONSTRAINT fk_customers_adresses
FOREIGN KEY (address_id)
REFERENCES addresses(id);

ALTER TABLE products
ADD CONSTRAINT fk_products_statusses
FOREIGN KEY (status_id)
REFERENCES statusses(id);

ALTER TABLE orders
ADD CONSTRAINT fk_orders_customers
FOREIGN KEY (customer_cpf)
REFERENCES customers(cpf);

ALTER TABLE orders
ADD CONSTRAINT fk_orders_products
FOREIGN KEY (product_id)
REFERENCES products(id);

insert into statusses (name_status, desciption) values ('Disponível', 'Status referente a produtos ainda comercializados'), ('Indisponível', 'status referente a produtos fora de comércio');
