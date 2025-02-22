CREATE TABLE IF NOT EXISTS address (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    lastname VARCHAR(50) NOT NULL,
    firstname VARCHAR(50) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(100) NOT NULL
);

INSERT INTO address (lastname, firstname, phone, email) VALUES 
('Johnson', 'Roberto', '123-456-7890', 'robertoj@someaddress.com'),
('Doe', 'Jane', '010-110-1101', 'janed@someotheraddress.org');
