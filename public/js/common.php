<script>
function onlyNumberWithPoint(input, maxDigits = 1) {
  let v = input.value.replace(/[^0-9.]/g, '');
  let c = (v.match(/\./g) || []).length;
  let maxDigitsHasDot = maxDigits.toString().includes('.');
  if (c > 1 || (!maxDigitsHasDot && v == maxDigits && c > 1) || Number(v) > maxDigits) {
    input.value = '';
    return false;
  }
  if (v.trim().charAt(0) === '.') {
    v = '0' + v;
  }
  input.value = v;
}

function appendDatePick(params = {}){
    let dateParams = {
      singleDatePicker: true,
      showDropdowns: true,
      autoApply: true,
      locale: {
          format: 'DD-MM-YYYY'
      }
    }
    if (params?.oldDate) {
      dateParams['minDate'] = moment(); 
    }
    if(params?.multiDate){
      dateParams['singleDatePicker'] = false; 
    }
    $('.globalDatePick').daterangepicker(dateParams);
}

function onlyNumber(event, maxNumber = 10){
  let val = event.value.replace(/[^0-9]/g, '');
  return event.value = event.value.replace(/[^0-9]/g, '').slice(0, maxNumber);
}

function formValidate(form, withNameAndValue = true){
    let spanErrorParam = { className: 'error text-danger', innerText: 'This field is required.', style: "font-size: 13px;"}
    var container;
    var nameNValue = {};
    if (form instanceof HTMLFormElement) {
      container = form;
    }else{
      container = form[0];
    }
    let inputs = container.querySelectorAll('input');
    let textarea = container.querySelectorAll('textarea');
    let select = container.querySelectorAll('select');
    let fileInputs = container.querySelectorAll('input[type="file"]');
    let error = false;
    let errorSpan = Object.assign(document.createElement('span'), );
    if(container.querySelectorAll('.error')){
        container.querySelectorAll('.error').forEach(function(el) {
          el.remove();
        })
    }
    inputs.forEach(function(value) {
        if (value.type !== 'file') {
            if (value.value.trim() == '' && value.hasAttribute('required')) {
                error = true;
                value.style.border = '.5px solid #f2838e';
                 let errorSpan = Object.assign(document.createElement('span'), spanErrorParam);
                 let styles = getComputedStyle(value.parentElement);
                 if(['flex'].includes(styles.getPropertyValue('display'))  ){
                    value.parentElement.parentElement.append(errorSpan);
                 }else{
                   value.parentElement.append(errorSpan);
                 }
                if(withNameAndValue){
                    delete nameNValue[value.name];
                }
            } else {
              if(withNameAndValue){
                nameNValue[value.name] = value.value.trim()
              }
              value.style.border = '.5px solid #dbdbdb';
            }
        }
    })

    if(textarea){
      textarea.forEach(function(value) {
          if (value.value.trim() == '' && value.hasAttribute('required')) {
              error = true;
              console.log('textarea');
              value.style.border = '.5px solid #f2838e';
               let errorSpan = Object.assign(document.createElement('span'), spanErrorParam);
              value.parentElement.append(errorSpan);
              if(withNameAndValue){
                    delete nameNValue[value.name];
              }
          } else {
              value.style.border = '.5px solid #dbdbdb';
              if(withNameAndValue){
                nameNValue[value.name] = value.value.trim()
              }
          }
      })
    }


    if(select){
      select.forEach(function(value) {
          if(value.value.trim() == '' && value.hasAttribute('required')) {
              error = true;
              console.log('select');
              if(value.classList.contains('select2-hidden-accessible')){
                value.nextElementSibling.style.border = '.5px solid #f2838e';
                 let errorSpan = Object.assign(document.createElement('span'), spanErrorParam);
                value.nextElementSibling.parentElement.append(errorSpan);
              }else{
                value.style.border = '.5px solid #f2838e';
                 let errorSpan = Object.assign(document.createElement('span'), spanErrorParam);
                value.parentElement.append(errorSpan);
              }
              if(withNameAndValue){
                    delete nameNValue[value.name];
              }
          } else {
              if(value.classList.contains('select2-hidden-accessible')){
                value.nextElementSibling.style.border =  '.5px solid #dbdbdb';
              }else{
                value.style.border = '.5px solid #dbdbdb';
              }
              if(withNameAndValue){
                nameNValue[value.name] = value.value.trim()
              }
          }
      })
    }

    if(fileInputs){
      fileInputs.forEach(function(fileInput) {
          if ( fileInput.files.length > 0 && fileInput.hasAttribute('required') ) {
              fileInput.parentElement.style.border = '.5px solid #dbdbdb';
              formData.append(fileInput.getAttribute('name'), fileInput.files[0]);
          } else {
              error = true;
              console.log('fileInputs');
              fileInput.parentElement.style.border = '.5px solid #f2838e';
          }
      });
    }

    if(withNameAndValue){
      if(error){
        return error;
      }else{
        return nameNValue;
      }
    }else{
      return error;
    }

    
}

function onlyAlphaAndNumber(el) {
    let v = el.value;
    v = v.replace(/[^a-zA-Z0-9 ]+/g, '');
    v = v.replace(/ {2,}/g, ' ');
    v = v.replace(/^ +| +$/g, ' ');
    el.value = v;
}

function onlyAlpha(el) {
    let v = el.value;
    v = v.replace(/[^a-zA-Z ]+/g, '');
    v = v.replace(/ {2,}/g, ' ');
    v = v.replace(/^ +| +$/g, ' ');
    el.value = v;
}

</script>