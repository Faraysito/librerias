INSERT INTO librerias (id, nombre, direccion, created_at, updated_at) VALUES
(1, 'Librería Centro', 'Calle Ejemplo 120, Santiago', NOW(), NOW()),
(2, 'Librería Norte', 'Avenida Ejemplo 450, Antofagasta', NOW(), NOW()),
(3, 'Librería Sur', 'Pasaje Ejemplo 78, Valdivia', NOW(), NOW());

INSERT INTO libros (titulo, autor, precio, id_libreria, created_at, updated_at) VALUES
('Martín Rivas', 'Alberto Blest Gana', 8990, 1, DATE_SUB(NOW(), INTERVAL 60 DAY), NOW()),
('Don Quijote de la Mancha', 'Miguel de Cervantes', 15990, 1, DATE_SUB(NOW(), INTERVAL 45 DAY), NOW()),
('Frankenstein', 'Mary Shelley', 9990, 1, DATE_SUB(NOW(), INTERVAL 10 DAY), NOW()),
('Drácula', 'Bram Stoker', 10990, 2, DATE_SUB(NOW(), INTERVAL 30 DAY), NOW()),
('Moby Dick', 'Herman Melville', 12990, 2, DATE_SUB(NOW(), INTERVAL 5 DAY), NOW()),
('Orgullo y prejuicio', 'Jane Austen', 9490, 3, DATE_SUB(NOW(), INTERVAL 20 DAY), NOW()),
('Crimen y castigo', 'Fiódor Dostoyevski', 13990, 3, NOW(), NOW()),
('Veinte mil leguas de viaje submarino', 'Julio Verne', 11990, 3, NOW(), NOW());