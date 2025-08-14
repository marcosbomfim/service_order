function validate(e){

    e.preventDefault();
    const fields = ['product_description', 'status_id'];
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
