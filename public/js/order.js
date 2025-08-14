
//lógica para manipular o modal e recuperar os dados

function getCustomers(){

    $('#div-add-customer').removeClass('d-none');
    $('#div-add-product').addClass('d-none');
    $('#modal-label').text('Adicionar cliente')

}
function getProducts(){
    $('#div-add-product').removeClass('d-none');
    $('#div-add-customer').addClass('d-none');
    $('#modal-label').text('Adicionar produto')
}
function getValueCustomer(id_tr){
    console.log(id_tr)
    const name = $(`#tr_custom-${id_tr}`).children()[0].textContent
    const cpf = $(`#tr_custom-${id_tr}`).children()[1].textContent
    $('#name').val(name)
    $('#customer_cpf').val(cpf)
     $('#btn-close').click()
}
function getValueProduct(id_tr){
    console.log(id_tr)
    const id = $(`#tr_prod-${id_tr}`).children()[0].textContent
    const name = $(`#tr_prod-${id_tr}`).children()[1].textContent
    $('#product_id').val(id)
    $('#product_description').val(name)
    $('#btn-close').click()

}
function validate(e){ // validação do formulario order

    e.preventDefault();
    
    const fields = ['customer_cpf', 'product_id'];
    let validacao = true
    $.each(fields, (i, f) => {
        $(`#erro-${f}`).text('')
        if($(`#${f}`).val() === ''){
            $(`#erro-${f}`).text(`Esse campo não pode ser vazio`)
           validacao = false;
        }
    });
    if(validacao){
      
        e.target.submit()
    }
   
}