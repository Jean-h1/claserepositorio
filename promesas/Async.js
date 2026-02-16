  
  function buscarUsuario(nombre){
   return new Promise((resolve, reject) => {
        setTimeout(() => {
          const baseDedatos = [Anna,pedro,jose]; 

          if (exito) {
            resolve("Datos descargados correctamente");
          } else {
            reject("Error al descargar los datos");
          }
        }, 2000);
      })}

      async function  main() {
        try {
            const mensaje = await buscarUsuario("anna");
            console.log ("Inisiando busqueda")
            console.log (mensaje);
            
        } catch (error) {
            console.log("Fallo", error);
            
        }
        
      }