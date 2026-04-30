/* ************************************** Usado para testes de upload em conjunto com a API
*/

document.querySelector('#form').addEventListener('submit', async function(event) {
   event.preventDefault();
   console.log('subimitando');

   const file = this.file.value;
   console.log(file);
   const formData = new FormData(this);
   console.log(formData.get('file'));
  
   try {
   // const { data } = await axios.post('https://localhost/sites/gere-api/getimg', formData);
    const { data } = await axios.post('https://geremkt.synap.com.br/api/uploading', formData);
    if (data.retorno['status']) 
        {
            alert('sucesso');
        }
   } catch (error) {
    console.log(error)
   }

  // console.log(formData.get('firstname'));
//   console.log(formData.get('finalname'));
});

