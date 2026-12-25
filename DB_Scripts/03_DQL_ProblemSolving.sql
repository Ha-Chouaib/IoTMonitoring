--[1]-Afficher tous les équipements installés dans un lieu donné. (Laboratoire)
 SELECT * FROM Devices WHERE LocationId = (SELECT LocationId FROM Locations WHERE Name = 'Laboratoire');

--[2]-Afficher tous les capteurs associés à un équipement spécifique. Device(Security Monitoring System)
SELECT * FROM Sensors WHERE DeviceId = 3;

--[3]-Afficher tous les équipements appartenant à un groupe donné. (Group 1)
SELECT D.DeviceId,D.Name,D.SerialNumber,S.Name AS Status,Locations.Name As Location FROM Devices AS D Inner JOIN DeviceGroupLinks
AS L ON D.DeviceId = L.DeviceId Inner Join DevicesGroups As G ON L.GroupId = G.GroupId Inner Join DeviceStates As S ON D.StateId = S.StateId Inner Join Locations ON D.LocationId = Locations.LocationId WHERE G.GroupId = 1;

--[4]-Identifier les équipements appartenant à plusieurs groupes.
SELECT D.DeviceId,D.Name ,count(D.DeviceId) As Count FROM Devices As D  INNER JOIN DeviceGroupLinks AS L ON D.DeviceId = L.DeviceId  GROUP BY D.DeviceId HAVING Count > 1;

--[5]-Calculer la moyenne des mesures enregistrées pour chaque capteur.
SELECT S.SensorId,S.Name, AVG(M.Value) FROM Sensors As S INNER JOIN Measurements As M  ON S.SensorId = M.SensorId GROUP BY S.SensorId;

--[6]-Identifier le capteur ayant enregistré la valeur de mesure la plus élevée.
SELECT S.SensorId, S.Name, MAX(M.Value) AS maxVal FROM Sensors AS S INNER JOIN Measurements As M  ON S.SensorId = M.SensorId group
 by S.SensorId ORDER BY MaxVal Desc LIMIT 1 ;

--[7]-Compter le nombre d'équipements installés dans chaque lieu
 SELECT Loc.LocationId, Loc.Name ,COUNT(D.DeviceId) As Devices FROM Locations As Loc INNER JOIN Devices AS D ON Loc.LocationId = D.LocationId Group By D.LocationId;

--[8]-Afficher la dernière mesure enregistrée par chaque capteur
 SELECT S.SensorId, S.Name, MIN(M.CreatedAt) AS LatestMeasure FROM Sensors AS S INNER JOIN Measurements As M  ON S.SensorId = M.SensorId group by S.SensorId ;

--[9]-Identifier les lieux contenant le plus grand nombre d'équipements
SELECT Loc.LocationId, Loc.Name ,COUNT(D.DeviceId) As Devices FROM Locations As Loc INNER JOIN Devices AS D ON Loc.LocationId = D. LocationId Group By D.LocationId ORDER BY Devices DESC LIMIT 3;

--[10]-Afficher le nombre total de mesures générées par chaque équipement.
SELECT D.DeviceId,D.Name, COUNT(M.MeasureId) As TotalValue FROM Devices As D Inner JOIN Sensors As S ON D.DeviceId = S.DeviceId INNER JOIN Measurements As M  ON S.SensorId = M.SensorId GROUP BY D.DeviceId;

