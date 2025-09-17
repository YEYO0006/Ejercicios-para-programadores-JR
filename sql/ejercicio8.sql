--obtener el salario maximo, minimo y prmedio de los empleados
ALTER Table empleados 
ADD COLUMN salario DOUBLE;

UPDATE empleados SET salario = 3500 WHERE id = 1;

UPDATE empleados SET salario = 4500 WHERE id = 2;
UPDATE empleados SET salario = 3900 WHERE id = 3;
UPDATE empleados SET salario = 2500 WHERE id = 4;
UPDATE empleados SET salario = 2300 WHERE id = 5; 

SELECT MAX(salario) as sueldo_max
FROM empleados;
SELECT MIN(salario) as sueldo_min
FROM empleados;
SELECT AVG(salario)
FROM empleados;