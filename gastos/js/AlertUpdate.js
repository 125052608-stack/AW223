const parametroAct = new URLSearchParams(window.location.search);
const estadoAct = parametroAct.get('cambiophp');

if(estadoAct === 'exito'){
    alert('Exito, se pudo cambiar')
}else if(estadoAct === 'fallo'){
    alert('Falla, no se pudo cambiar')
}
if(estadoAct != null){
    window.history.replaceState({},document.title,window.location.pathname);
}