import Estudiante from './components/Estudiante';
import './App.css';
import {useState, useEffect} from 'react';
import {obtenerEstudiantes,agregarEstudiante, eliminarEstudiante} from './services/estudianteService';

export default function App() {
  const[estudiantes,setEstudiantes]= useState([]);
  const [nombre,setNombre]=useState('');
  const[carrera,setCarrera]=useState('');

  const cargarEstudiantes = async ()=> {
    try{
      const datos = await obtenerEstudiantes();
      setEstudiantes(datos);
    }catch (error){
      console.error(error)
    }
  }
  // useEffect = cargar los datos desde el principio
  useEffect(() => {cargarEstudiantes()},[]);

  // Manejador del envio al formulario
  const handlerAgregar = async(e) => {
    // marcar el formulario por js 
    e.preventDefault();
    // validar si hay espacion vacios
    if(!nombre.trim()|| !carrera.trim()){
      alert('Escribe nombre y carrera');
      // se retorna hasta que no se cumpla
      return;
    }
    try {
      await agregarEstudiante(nombre,carrera);
      setNombre('');
      setCarrera('');
      cargarEstudiantes();
    }catch (error){
      console.error(error);
    }
  }
  const handleEliminar = async(estudiante) => {
    const confirmar = window.confirm(`¿Estás seguro de que quieres borrar: ${estudiante.nombre}`);
    // se regresa si la respuesta es no
    if(!confirmar){
      return;
    }
    try{
      await eliminarEstudiante(estudiante.id);
      cargarEstudiantes();
    }catch(error){
      console.error(error);
    }
    
  }
  return (
    <main className="contenedor">
      <h1>Listado de estudiantes</h1>

      <form onSubmit={handlerAgregar}>
       {/* useState de value  */}
        <input type="text" placeholder="Escribe nombre" value={nombre} onChange={(e)=>setNombre(e.target.value)} />
        <input type="text" placeholder="Escribe carrera" value={carrera} onChange={(e)=>setCarrera(e.target.value)}/>
        <button type="submit">Agregar</button>
      </form>

      <h2>Estudiantes registrados</h2>
      <ul>
        {estudiantes.map((estudiante) => (
          <Estudiante 
          key={estudiante.id} 
          estudiante={estudiante}
          onEliminar={handleEliminar}
          />
        ))}
      </ul>
      <p>Total de estudiantes: {estudiantes.length}</p>
    </main>
  );
}