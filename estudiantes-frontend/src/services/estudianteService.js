// maneja peticiones 

// Servidor BackEnd
const URL = 'http://127.0.0.1:5000';

// Servicio 1: Peticion para consultar todo
export const obtenerEstudiantes = async ()=> {
    const respuesta = await fetch(`${URL}/consultatodo`);

    // En caso de no tener respuesta positiva
    if(!respuesta.ok){
        throw new Error('No hubo respuesta de la consulta');
    }
    return await respuesta.json();
}

export const agregarEstudiante =  async(nombre,carrera) => {
    const formData = new FormData();
    formData.append('txtNombre',nombre);
    formData.append('txtCarrera',carrera);
    const respuesta = await fetch(`${URL}/guardarAlumno`,
        {method:'POST',body:formData}
    );
    if(!respuesta.ok){
        throw new Error('No se contesto el insert');
    }
    return await respuesta.json();
} 

export const eliminarEstudiante = async(id) => {
    const respuesta = await fetch(`${URL}/eliminarAlumno/${id}`,{method:'PUT'});
    if(!respuesta.ok){
        throw new Error('No se contesto el delete');
    }
    return await respuesta.json();
}
export const consultarUnEstudiante = async() => {

}