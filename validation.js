/*---phone_nb validation---*/
/* global jpg */

function numbervalidation() {
    var inp_data = document.getElementById('Num').value;
    var error_element = document.getElementById('numError');
    var pattern = /^[0-9_]+$/;
    if (inp_data.length > 10 || inp_data.length < 1) {
        error_element.innerHTML = "Pleace Enter Your Mobile Number";
        error_element.style.color = 'yellow';
        return false;
    }
    if (!inp_data.match(pattern)) {
        error_element.innerHTML = "Invalid Mobile Number";
        error_element.style.color = 'yellow';
        return false;
    }
    error_element.innerHTML = "";
    return true;
}

/*---phone_nb validation---*/
function Wnumbervalidation() {
    var inp_data = document.getElementById('WNum').value;
    var error_element = document.getElementById('WnumError');
    var pattern = /^[0-9_]+$/;
    if (inp_data.length > 10 || inp_data.length < 1) {
        error_element.innerHTML = "Pleace Enter Your Whatsapp Number";
        error_element.style.color = 'yellow';
        return false;
    }
    if (!inp_data.match(pattern)) {
        error_element.innerHTML = "Invalid Whatsapp Number";
        error_element.style.color = 'yellow';
        return false;
    }
    error_element.innerHTML = "";
    return true;
}

/*---name validation---*/
function namevalidation() {
    var inp_data = document.getElementById('Name').value;
    var error_element = document.getElementById('nameError');
    var pattern =/^[A-Z][A-Za-z\s]+$/;
    if (inp_data.length > 100 || inp_data.length < 1) {
        error_element.innerHTML = "pleace Enter Your Name";
        error_element.style.color = 'yellow';
        return false;
    }
    if (!inp_data.match(pattern)) {
        error_element.innerHTML = "Please Enter Valide Data eg:John Wick";
        error_element.style.color = 'yellow';
        return false;
    }
    error_element.innerHTML = "";
    return true;
}

/*---address validation---*/
function addressvalidation() {
    var inp_data = document.getElementById('Address').value;
    var error_element = document.getElementById('addError');
    var pattern =  /^[a-z A-Z 0-9,/._]+$/;
    if (inp_data.length > 100 || inp_data.length < 1) {
        error_element.innerHTML = "Pleace Enter your Address";
        error_element.style.color = 'yellow';
        return false;
    }
    if (!inp_data.match(pattern)) {
        error_element.innerHTML = "Invalid Address eg-Gothem";
        error_element.style.color = 'yellow';
        return false;
    }
    error_element.innerHTML = "";
    return true;
}

/*---email validation---*/
function emailvalidation() {
    var inp_data = document.getElementById('Email').value;
    var error_element = document.getElementById('emailError');
    var pattern = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
    if (inp_data.length > 100 || inp_data.length < 1) {
        error_element.innerHTML = "pleace Enter Your Email";
        error_element.style.color = 'yellow';
        return false;
    }
    if (!inp_data.match(pattern)) {
        error_element.innerHTML = "Please Enter Valide Data eg-example@exmpl";
        error_element.style.color = 'Yellow';
        return false;
    }
    error_element.innerHTML = "";
    return true;
}

/*---password validation---*/
function passwordvalidation() {
    var inp_data = document.getElementById('password').value;
    var error_element = document.getElementById('passwordError');
    var pattern = /^[0-9a-z._]+$/;
    if (inp_data.length > 15 || inp_data.length < 1) {
        error_element.innerHTML = "Pleace Enter Your Password";
        error_element.style.color = 'yellow';
        return false;
    }
    if (!inp_data.match(pattern)) {
        error_element.innerHTML = "password must have characters between 1 - 8 length";
        error_element.style.color = 'yellow';
        return false;
    }
    error_element.innerHTML = "";
    return true;
}
/*---C_password validation---*/
function c_passwordvalidation() {
    var inp_data = document.getElementById('c_password').value;
    var error_element = document.getElementById('c_passwordError');
    var pattern = /^[0-9a-z._]+$/;
    if (inp_data.length > 15 || inp_data.length < 1) {
        error_element.innerHTML = "Pleace Enter Your Confrom_Password";
        error_element.style.color = 'yellow';
        return false;
    }
    if (!inp_data.match(pattern)) {
        error_element.innerHTML = "password must have characters between 1 - 8 length";
        error_element.style.color = 'yellow';
        return false;
    }
    error_element.innerHTML = "";
    return true;
}
/*---item validation---*/
function item_namevalidation() {
    var inp_data = document.getElementById('Item_name').value;
    var error_element = document.getElementById('Item_nameError');
    var pattern = /^[a-z A-Z._]+$/;
    if (inp_data.length > 100 || inp_data.length < 1) {
        error_element.innerHTML = "Pleace Enter Your Item_Name";
        error_element.style.color = 'yellow';
        return false;
    }
    if (!inp_data.match(pattern)) {
        error_element.innerHTML = "Invalid Item_Name";
        error_element.style.color = 'yellow';
        return false;
    }
    error_element.innerHTML = "";
    return true;
}

/*---Bank_name validation---*/
function bank_namevalidation() {
    var inp_data = document.getElementById('Bank_name').value;
    var error_element = document.getElementById('Bank_nameError');
    var pattern = /^[a-z A-Z._]+$/;
    if (inp_data.length > 100 || inp_data.length < 1) {
        error_element.innerHTML = "Pleace Enter Your Bank_Name";
        error_element.style.color = 'yellow';
        return false;
    }
    if (!inp_data.match(pattern)) {
        error_element.innerHTML = "Invalid Bank_Name";
        error_element.style.color = 'yellow';
        return false;
    }
    error_element.innerHTML = "";
    return true;
}
function image_filevalidation() {
    var inp_data = document.getElementById('file').value;
    var error_element = document.getElementById('file_typeError');
    var pattern = /(\.jpg|\.png|\.jpeg)$/i;
    if (inp_data.length > 100 || inp_data.length < 1) {
        error_element.innerHTML = "Pleace Enter Your payment_slip";
        error_element.style.color = 'yellow';
        return false;
    }
    if (!inp_data.match(pattern)) {
        error_element.innerHTML = "Invalid file_type";
        error_element.style.color = 'yellow';
        return false;
    }
    error_element.innerHTML = "";
    return true;
}

/*function Document_Filevalidation() {
    var inp_data = document.getElementById('document_file').value;
    var error_element = document.getElementById('document_file_typeError');
    var pattern = /(\.pdf|\.docx|\.txt)$/i;
    if (inp_data.length > 100 || inp_data.length < 1) {
        error_element.innerHTML = "Pleace Enter Your Document - File";
        error_element.style.color = 'yellow';
        return false;
    }
    if (!inp_data.match(pattern)) {
        error_element.innerHTML = "Invalid file_type";
        error_element.style.color = 'yellow';
        return false;
    }
    error_element.innerHTML = "";
    return true;
}


/*return validate*/
function validate() {
    return namevalidation() && numbervalidation() && addressvalidation()&& emailvalidation() && password() 
            && Comfirmpassword() && Wnumbervalidation() && item_namevalidation() && bank_namevalidation() && image_filevalidation();  
}
