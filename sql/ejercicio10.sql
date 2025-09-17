--crear una subconsulta que muestre el empleado con el salario mas alto 
SELECT nombre
FROM empleados
WHERE salario = (SELECT MAX(salario) FROM empleados);