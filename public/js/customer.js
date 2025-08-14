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
function validate(e){

    e.preventDefault();
    
    const fields = ['name', 'cpf', 'cep', 'state', 'city', 'neighborhood', 'street', 'number'];
    let validacao = true
    $.each(fields, (i, f) => {
        $(`#erro-${f}`).text('')
        if($(`#${f}`).val() === ''){
            $(`#erro-${f}`).text(`Esse campo não pode ser vazio`)
           validacao = false;
        }
    });
    if(!validateCPF($('#cpf').val())){
        $('#erro-cpf').text(`CPF inválido`)
    }
    if(validacao){
      
        e.target.submit()
    }
   
}
function validateCPF(cpf){
  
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
function getCep(e){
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
        console.log(e)
  })

}
/*{
    "cep": "17522-660",
    "logradouro": "Rua Yukio Fuziy",
    "complemento": "",
    "unidade": "",
    "bairro": "Núcleo Habitacional Nova Marília",
    "localidade": "Marília",
    "uf": "SP",
    "estado": "São Paulo",
    "regiao": "Sudeste",
    "ibge": "3529005",
    "gia": "4388",
    "ddd": "14",
    "siafi": "6681"
}*/