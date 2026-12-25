-- Create Database
CREATE DATABASE IF NOT EXISTS IoTManagment;

--go inside my db
USE IoTManagment;

--Create Locations Table
CREATE TABLE Locations(LocationId INT PRIMARY KEY
AUTO_INCREMENT,Name NVARCHAR(60) UNIQUE NOT NULL, Address NVARCHAR(100) not
null);

--create Device States Table
 CREATE TABLE DeviceStates(StateId INT PRIMARY KEY AUTO_INCREMENT,Name NVARCHAR(20) NOT NULL, Description NVARCHAR(100));

--Devices Table
 CREATE TABLE Devices(DeviceId INT PRIMARY KEY AUTO_INCREMENT, Name NVARCHAR(30) NOT NULL, SerialNumber NVARCHAR(50) NOT NULL,StateId INT , LocationId INT , CONSTRAINT fk_Devices_DeviceStates FOREIGN KEY
 (StateId) REFERENCES DeviceStates(StateId), CONSTRAINT fk_Devices_Locations
 FOREIGN KEY (LocationId) REFERENCES Locations(LocationId));

 --Sensor Types
 CREATE TABLE SensorTypes(TypeId INT PRIMARY KEY AUTO_INCREMENT, Name NVARCHAR(30) UNIQUE NOT NULL, Unit NVARCHAR(5) UNIQUE NOT
 NULL);

 -- Sensors Table
CREATE TABLE Sensors (SensorId INT PRIMARY KEY AUTO_INCREMENT,Name NVARCHAR(30) NOT NULL,TypeId INT NOT NULL ,DeviceId INT NOT NULL,CONSTRAINT fk_Sensors_SensorTypes FOREIGN KEY (TypeId) REFERENCES SensorTypes(TypeId),CONSTRAINT fk_Sensors_Devices FOREIGN KEY (DeviceId) REFERENCES Devices(DeviceId));

-- Measurments Table
CREATE TABLE Measurements(MeasureId INT PRIMARY KEY AUTO_INCREMENT, Value FLOAT NOT NULL, CreatedAt DATETIME NOT NULL,SensorId INT NOT NULL, CONSTRAINT fk_Measurements_Sensors FOREIGN KEY (SensorId) REFERENCES Sensors(SensorId));

--Groups Table
CREATE TABLE DevicesGroups (GroupId INT PRIMARY KEY AUTO_INCREMENT, Name NVARCHAR(30) NOT NULL, Description NVARCHAR(100));

--Group device Links Table
CREATE TABLE DeviceGoupLinks(LinkId INT PRIMARY KEY AUTO_INCREMENT, DeviceId INT NOT NULL, GroupId INT NOT NULL, CONSTRAINT fk_Links_Devices FOREIGN KEY (DeviceId) REFERENCES Devices(DeviceId),CONSTRAINT fk_Links_DevicesGroups FOREIGN KEY (GroupId) REFERENCES DevicesGroups(GroupId));


