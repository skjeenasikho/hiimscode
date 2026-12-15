
<script>

$(document).ready(function() {

    
    $(document).on('change', '#covid_self_declaration_other', function(){
        if($(this).children('option:selected').val() == 'Yes') {
            $(this).siblings('input').removeClass('hide');
        }else{
            $(this).siblings('input').addClass('hide');
        }
    });

    $('input').keypress(function(e){
        if (e.which === 13) {
            e.preventDefault();
        }
    })

    $(".accordion_head").click(function () {
        if ($(this).next(".accordion_body").is(':visible')) {
            $(this).next(".accordion_body").slideUp(300);
            $(this).children(".plusminus").text('+');
        } else {
            $(this).next(".accordion_body").slideDown(300);
            $(this).children(".plusminus").text('-');
        }
    });

    $(document).on('click', '.addpanchkarma', function(){
        $('.clonetrpanchkarma').first().find('select#panchkarmaName').select2('destroy');
        let cloneHtml = $('.clonetrpanchkarma').first().clone(true);
        cloneHtml.find('input').val('');
        cloneHtml.find('select').val('');
        cloneHtml.append(`<td><a href='javascript:;' class='action-icon deleteCurrentAdd'><i class="fa fa-solid fa-trash fa-bounce " role="button" aria-hidden="true"></i></a></td>`)
        $("#addpanchkarma").append(cloneHtml);
        $('.clonetrpanchkarma').find('select.select2').select2();
    })


    $(document).on('click', '.addmedicine', function(){

        $('.clonetrmedicine').first().find('select#paid_medicine_id').select2('destroy');
        let cloneHtml = $('.clonetrmedicine').first().clone(true);
        cloneHtml.find('input').val('');
        cloneHtml.find('select').val('');
        cloneHtml.append(`<td><a href='javascript:;' class='action-icon deleteCurrentAdd'><i class="fa fa-solid fa-trash fa-bounce " role="button" aria-hidden="true"></i></a></td>`)
        $("#addmedicine").append(cloneHtml);
        $('.clonetrmedicine').find('select.select2').select2();

    })

    $(document).on('click','.deleteCurrentAdd', function(){
        $(this).closest('tr').remove();
    })

    $(document).on('change','.add-medicine-initial', function(){
        let qty = $(this).find('option:selected').attr('qty');
        $(this).closest('tr').find('.medicineQty').html('');
        let optionQtyHtml = '';
        if( qty > 0 ){
            for(let i = 1; i <= qty; i++){
                optionQtyHtml += `<option value='${i}'>${i}</option>`;
            }
        }
        $(this).closest('tr').find('.medicineQty').append(optionQtyHtml);
    });

    $(document).on('click', '.addMoreTr', function(){
        let trPath = $(this).siblings('table').children('tbody');

        trPath.children('tr').first().find('select.select2').select2('destroy');

        cloneTr = trPath.children('tr').first().clone(); 
        cloneTr.find('input').val('');
        cloneTr.find('textarea').val('');
        cloneTr.find('select').val('');
        cloneTr.append(`<td><a href='javascript:;' class='action-icon deleteCurrentAdd'><i class="fa fa-solid fa-trash fa-bounce " role="button" aria-hidden="true"></i></a></td>`)
        trPath.append(cloneTr)
        $('.select2').select2();

    })

    $(document).on('change', '.diagnosisSelection', function(){
        let currentOption = $(this).children('option:selected').val();
        $.ajax({
            url: `<?= base_url('admin/appointment/getSubDiagnosis') ?>`,
            method: 'GET',
            context: this,
            data: {id: currentOption},
            error: () => console.log(error),
            success: (result) => {
                $(this).parent().siblings('td').children('select').html(result);
            }
        })
    })

    $(document).ready(function(){
        $('.diagnosisSelection').each(function(){
            let id = $(this).children('option:selected').val();
            let childId = $(this).children('option:selected').attr('childId');
            $.ajax({
                url: `<?= base_url('admin/appointment/getSubDiagnosis') ?>`,
                method: 'GET',
                context: this,
                data: {id: id, childId: childId},
                error: () => console.log(error),
                success: (result) => {
                    $(this).parent().siblings('td').children('select').html(result);
                }
            })
            
        })
    })

    $('#panchkarmaName').on("select2:select", function(e) { 
        $(this).closest('tr').find('select[name="panchkarma[No_of_days][]"]').prop('required', false);
        if($(this).val()){
            $(this).closest('tr').find('select[name="panchkarma[No_of_days][]"]').prop('required', true);
        }
    });

    $(document).on('change', '.multicheck', function(){
        let checkDom = $(this).closest('.investigation-form-group').find('.investigation-form-group-child').children('label').children('input[type=checkbox]')
        checkDom.prop('checked', false);
        if( $(this).is(':checked') ){
        checkDom.prop('checked', true);
        }
        
    });

    $(document).on('click', '.parentAccordionHead', function(){
        $(this).siblings('.accordion_body').children('.accordion_body').toggle();
    })
    
    $(document).on('click', '.areYouSureToBack', function(e){
        e.preventDefault();
        let hrefUrl = $(this).attr('href');
        console

        Swal.fire({
            title: "Are You Sure!",
            text: "You want to go back?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Go Back",
            cancelButtonText: "No, Cancel!",
            reverseButtons: true,
            }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = hrefUrl;
            }
        });

    })

    $(document).on('click', '.arror-content.upArrow', function() {
        $('html, body').animate({
            scrollTop: 0
        }, 2000);
        return false;
    });

    $(document).on('click', '.arror-content.downArrow', function() {
        $('html, body').animate({
            scrollTop: $(document).height()
        }, 2000);
        return false;
    });


})

function isNumber(evt, lessThen = '') {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }
        if( lessThen !== '' && lessThen < evt.target.value  ){
            evt.target.value = '';
        }
        return true;
}

$(document).ready(function(){
    $('.select2').each(function(){
        $(this).select2();
    })
})

</script>