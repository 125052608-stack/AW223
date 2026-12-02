from app import mysql 
import MySQLdb.cursors
def selectAll():
    # para enviar json completo
    cursor = mysql.connection.cursor(MySQLdb.cursors.DictCursor)
    #execute: ejecutar la consulta
    cursor.execute("SELECT * from tb_alumnos WHERE state=1")
    #fechall: obtener los valores
    consulta = cursor.fetchall()
    #close: cerrar consulta
    cursor.close()
    return consulta

#funcion insertar
def insertEstudiante(nombre, carrera):
    cursor= mysql.connection.cursor()
    # se usa %s por ser screen
    cursor.execute("INSERT INTO tb_alumnos(nombre,carrera) VALUES (%s,%s)",(nombre,carrera))
    mysql.connection.commit()
    #close: cerrar consulta
    cursor.close()        

# funcion eliminar (softdelete)
def softDeleteEstudiante(id):
    cursor= mysql.connection.cursor()
    cursor.execute("UPDATE tb_alumnos SET state =0 WHERE id=%s",(id,))
    mysql.connection.commit()
    #close: cerrar consulta
    cursor.close()           

# funcion actualizar
def actualizarEstudiante(nombre,carrera,id):
    cursor= mysql.connection.cursor()
    cursor.execute("UPDATE tb_alumnos SET nombre=%s, carrera=%s WHERE id=%s",(nombre,carrera,id))
    mysql.connection.commit()
    #close: cerrar consulta
    cursor.close()           

# funcion consultar po id
def consultarUnEstudiante(id):
    cursor= mysql.connection.cursor()
    cursor.execute("SELECT * FROM tb_alumnos WHERE id=%s and state=1",(id))
    consulta = cursor.fetchall()
    #close: cerrar consulta
    cursor.close()
    return consulta
