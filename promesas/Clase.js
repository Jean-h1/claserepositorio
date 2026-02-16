
    const Promise = new Promise((resolve, reject) => {
      setTimeout(() => {
        reject(new Error("Failure"));
      }, 2000);
    });
 async function main() {
    try {
        const response = await Promise
        console.log(response);
    } catch (error) {
      console.error(new(error));
        
    }

    
 }
 main(); 

 

