// index

function navCustomer(nav){
    if(nav === 'index'){
        $('#nav-index').addClass('active');
        $('#nav-address').removeClass('active');
        $('#customer-address').addClass('d-none');
        $('#customer-index').removeClass('d-none');
    

    }else{
        $('#nav-address').addClass('active');
        $('#nav-index').removeClass('active');
        $('#customer-index').addClass('d-none');
        $('#customer-address').removeClass('d-none');

    }
}
//create


//Buscar cep
function validate(e){ // validação do formulario cliente

    e.preventDefault(); // interrompe o envio do formulario
    
    const fields = ['name', 'cpf', 'cep', 'state', 'city', 'neighborhood', 'street', 'number'];
    let validacao = true
    $.each(fields, (i, f) => {
        $(`#erro-${f}`).text('')
        if($(`#${f}`).val() === ''){
            $(`#erro-${f}`).text(`Esse campo não pode ser vazio`)
           validacao = false;
        }
    });
    if(!validateCPF($('#cpf').val())){ // validação do cpf
        $('#erro-cpf').text(`CPF inválido`)
    }
    if(validacao){
      
        e.target.submit() // envia caso nenhum for vazio
    }
   
}
function validateCPF(cpf){ // logica de validação de cpf
  
    var Soma;
    var Resto;
    Soma = 0;
    if (cpf == "00000000000") return false;

    for (i=1; i<=9; i++) Soma = Soma + parseInt(cpf.substring(i-1, i)) * (11 - i);
    Resto = (Soma * 10) % 11;

    if ((Resto == 10) || (Resto == 11))  Resto = 0;
    if (Resto != parseInt(cpf.substring(9, 10)) ) return false;

    Soma = 0;
    for (i = 1; i <= 10; i++) Soma = Soma + parseInt(cpf.substring(i-1, i)) * (12 - i);
    Resto = (Soma * 10) % 11;

    if ((Resto == 10) || (Resto == 11))  Resto = 0;
    if (Resto != parseInt(cpf.substring(10, 11) ) ) return false;
    return true;

}
function getCep(e){ // recupera cep via ajax
    $('#erro-cep').text()
    $('#erro-number').text()
    
    const cep = e.target.value
    if(e.target.value.length < 8){
        $('#div-customer-location').addClass('d-none')
        $('#erro-cep').text('CEP inválido')
        return
    }
    $.ajax({      
        type: 'get',
        url: `https://viacep.com.br/ws/${cep}/json/`,
    }).done(function( data ) {
        console.log(data)
        $('#div-customer-location').removeClass('d-none')
        $('#state').val(data.uf)
        $('#city').val(data.localidade)
        $('#neighborhood').val(data.bairro)
        $('#street').val(data.logradouro)
        $('#number').focus()
  
    }).fail(function(e) {
        $('#erro-cep').text('Falha ao obter CEP')

  })

}
