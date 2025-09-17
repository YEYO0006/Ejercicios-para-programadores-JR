--contar cuantos empleados hay en cada puesto 
SELECT 
puesto,
COUNT(*) as numero_empleados
FROM 
empleados 
GROUP BY
puesto;