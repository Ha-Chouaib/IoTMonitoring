
--DeviceStates
INSERT INTO DeviceStates ( Name, Description)
VALUES
('En ligne', 'Equipment is operational and connected'),
('Hors ligne', 'Equipment is disconnected'),
('En maintenance', 'Equipment is under maintenance');

-- Locations
INSERT INTO Locations (Name, Address, Description)
VALUES
('Usine principale', 'Zone industrielle, Agadir', 'Main production facility'),
('Entrepôt', 'Quartier industriel, Agadir', 'Storage and logistics facility'),
('Laboratoire', 'Campus universitaire, Agadir', 'Research and testing laboratory'),
('Bureaux administratifs', 'Centre-ville, Agadir', 'Administrative offices'),
('Salle informatique', 'Bâtiment technique, Agadir', 'IT infrastructure room');

-- Goups
INSERT INTO DevicesGroups( Name, Description)
VALUES
('Surveillance de température', 'Monitoring temperature across facilities'),
('Surveillance de sécurité', 'Security and movement monitoring'),
('Surveillance énergétique', 'Monitoring energy consumption and electrical parameters'),
('Laboratoires', 'Equipment installed in laboratories');

-- Sensor Types
INSERT INTO SensorTypes ( Name, Unit)
VALUES
('Temperature', '°C'),
('Humidity', '%'),
('Motion', 'Boolean'),
('Pressure', 'Pa'),
('Light', 'Lux');

-- Devices
INSERT INTO Devices (Name, SerialNumber, StateId, LocationId)
VALUES
( 'Industrial Temperature Controller', 'IOT-2026-001', 1, 1),
( 'Warehouse Monitoring Unit', 'IOT-2026-002', 1, 2),
( 'Security Monitoring System', 'IOT-2026-003', 1, 4),
( 'Laboratory Environment Monitor', 'IOT-2026-004', 1, 3),
( 'Energy Monitoring Controller', 'IOT-2026-005', 3, 1),
( 'Server Room Monitor', 'IOT-2026-006', 2, 5),
( 'Office Environment Sensor Hub', 'IOT-2026-007', 1, 4);

--Device Group Links
INSERT INTO DeviceGroupLinks ( DeviceId, GroupId)
VALUES
( 1, 1),
( 1, 3),
( 2, 1),
( 2, 4),
( 3, 2),
( 4, 1),
( 4, 4),
( 5, 3),
( 6, 1);

-- Sensors
INSERT INTO Sensors (Name, DeviceId, TypeId)
VALUES
( 'Factory Temperature Sensor', 1, 1),
( 'Factory Humidity Sensor', 1, 2),
( 'Factory Pressure Sensor', 1, 4),
( 'Warehouse Temperature Sensor', 2, 1),
( 'Warehouse Humidity Sensor', 2, 2),
( 'Main Entrance Motion Sensor', 3, 3),
( 'Office Entrance Light Sensor', 3, 5),
( 'Laboratory Temperature Sensor', 4, 1),
( 'Laboratory Humidity Sensor', 4, 2),
( 'Laboratory Light Sensor', 4, 5),
( 'Electrical Pressure Sensor', 5, 4),
( 'Server Room Temperature Sensor', 6, 1),
( 'Server Room Humidity Sensor', 6, 2),
( 'Office Temperature Sensor', 7, 1),
( 'Office Motion Sensor', 7, 3);

-- Measurements
INSERT INTO Measurements (value, CreatedAt, SensorId)
VALUES
( 26.5, '2026-12-13 10:00:00', 1),
( 26.1, '2026-12-12 10:30:04', 1),
( 27.2, '2026-12-13 10:05:00', 1),
( 28.1, '2026-12-13 10:10:00', 1),
( 27.8, '2026-12-13 10:15:00', 1),
( 65.0, '2026-12-13 10:00:00', 2),
( 66.5, '2026-12-13 10:05:00', 2),
( 64.8, '2026-12-13 10:10:00', 2),
( 101325, '2026-12-13 10:00:00', 3),
( 101400, '2026-12-13 10:05:00', 3),
( 4.5, '2026-12-13 10:00:00', 4),
( 4.8, '2026-12-13 10:05:00', 4),
( 5.1, '2026-12-13 10:10:00', 4),
( 45.0, '2026-12-13 10:00:00', 5),
( 46.2, '2026-12-13 10:05:00', 5),
( 1, '2026-12-13 10:00:00', 6),
( 0, '2026-12-13 10:05:00', 6),
( 1, '2026-12-13 10:10:00', 6),
( 350, '2026-12-13 10:00:00', 7),
( 420, '2026-12-13 10:05:00', 7),
( 23.5, '2026-12-13 10:00:00', 8),
( 23.8, '2026-12-13 10:05:00', 8),
( 55.0, '2026-12-13 10:00:00', 9),
( 54.5, '2026-12-13 10:05:00', 9),
( 650, '2026-12-13 10:00:00', 10),
( 700, '2026-12-13 10:05:00', 10),
( 101200, '2026-12-13 10:00:00', 11),
( 101350, '2026-12-13 10:05:00', 11),
( 22.0, '2026-12-13 10:00:00', 12),
( 24.5, '2026-12-13 10:05:00', 12),
( 40.0, '2026-12-13 10:00:00', 13),
( 25.0, '2026-12-13 10:00:00', 14),
( 25.5, '2026-12-13 10:05:00', 14),
( 0, '2026-12-13 10:00:00', 15),
( 1, '2026-12-13 10:05:00', 15);
