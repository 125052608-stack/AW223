const parametroInsertar = new URLSearchParams(window.location.search);
const estadoInsertar = parametroInsertar.get('insertarphp');

if(estadoInsertar === 'exito'){
    alert('Exito, se pudo registrar')
}else if(estadoInsertar === 'fallo'){
    alert('Falla, no se pudo registrar')
}
if(estadoInsertar != null){
    window.history.replaceState({},document.title,window.location.pathname);
}