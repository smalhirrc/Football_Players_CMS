document.addEventListener("DOMContentLoaded", load);

function load(){
    document.getElementById("submit").addEventListener("click", validate);

    document.getElementById("reset").addEventListener("click", resetAll);
}

function clearErrors(){
    let errors = document.getElementsByClassName("error_field");

    for(let i = 0; i < errors.length; i++){
        errors[i].style.display = "none";
    }
}

function resetAll(){
    clearErrors();

    remove_image_function();

   let inputs = document.getElementsByTagName("input");

   for(let j = 0; j < inputs.length; j++){
        inputs[j].value = "";
   }
}

function validate(e){
    clearErrors();

    checks = [player_name_valid(), 
        player_age_valid(), 
        player_height_valid(), 
        player_weight_valid(),
        player_profile_description_valid(),
        player_role_valid() 
    ];

    if(checks.includes(false)){
        e.preventDefault();
    }
}

// PLAYER NAME
function player_name_valid(){
    let player_name_input = document.getElementById("player_name");

    if(player_name_input.value.trim() === "" ||
        player_name_input.value.trim() === null
    ){
        document.getElementById("player_name_error").style.display = "block";

        return false;
    }
    else{
        document.getElementById("player_name_error").style.display = "none";

        let regexp = /^[a-zA-Z\s]+$/;

        if(!regexp.test(player_name_input.value.trim())){
            document.getElementById("player_name_invalid_error").style.display = "block";

            return false;
        }
        else{
            document.getElementById("player_name_invalid_error").style.display = "none";
        }
    }

    return true;
}

// PLAYER AGE
function player_age_valid(){
    let player_age_input = document.getElementById("player_age");

    if(player_age_input.value.trim() === "" ||
        player_age_input.value.trim() === null
    ){
        document.getElementById("player_age_error").style.display = "block";

        return false;
    }
    else{
        document.getElementById("player_age_error").style.display = "none";

        let regexp = /^[0-9]+$/;

        if(!regexp.test(player_age_input.value.trim())){
            document.getElementById("player_age_invalid_error").style.display = "block";

            return false;
        }
        else{
            document.getElementById("player_age_invalid_error").style.display = "none";
        
            if(player_age_input.value.trim() < 5 || player_age_input.value.trim() > 100){
                document.getElementById("player_age_range_error").style.display = "block";

                return false;
            }
            else{
                document.getElementById("player_age_range_error").style.display = "none";
            }
        }
    }

    return true;
}

// PLAYER HEIGHT
function player_height_valid(){
    let player_height_input = document.getElementById("player_height");

    if(player_height_input.value.trim() === "" ||
        player_height_input.value.trim() === null
    ){
        document.getElementById("player_height_error").style.display = "block";

        return false;
    }
    else{
        document.getElementById("player_height_error").style.display = "none";

        let regexp = /^[0-9]+(\.[0-9]+)?$/;
        
        if(!regexp.test(player_height_input.value.trim())){
            document.getElementById("player_height_invalid_error").style.display = "block";
        
            return false;
        }
        else{
            document.getElementById("player_height_invalid_error").style.display = "none";
        
            if(player_height_input.value.trim() < 50 || player_height_input.value.trim() > 250){
                document.getElementById("player_height_range_error").style.display = "block";

                return false;
            }
            else{
                document.getElementById("player_height_range_error").style.display = "none";
            }
        }
    }

    return true;
}

// PLAYER WEIGHT
function player_weight_valid(){
    let player_weight_input = document.getElementById("player_weight");

    if(player_weight_input.value.trim() === "" ||
        player_weight_input.value.trim() === null
    ){
        document.getElementById("player_weight_error").style.display = "block";

        return false;
    }
    else{
        document.getElementById("player_weight_error").style.display = "none";

        let regexp = /^[0-9]+(\.[0-9]+)?$/;

        if(!regexp.test(player_weight_input.value.trim())){
            document.getElementById("player_weight_invalid_error").style.display = "block";

            return false;
        }
        else{
            document.getElementById("player_weight_invalid_error").style.display = "none";

            if(player_weight_input.value.trim() < 1 || player_weight_input.value.trim() > 250){
                document.getElementById("player_weight_range_error").style.display = "block";
                
                return false;
            }
            else{
                document.getElementById("player_weight_range_error").style.display = "none";
            }
        }
    }

    return true;
}

// PLAYER DESCRIPTION
function player_profile_description_valid(){
    let player_profile_description_input = document.getElementById("player_profile_description");

    if(player_profile_description_input.value.trim() === "" || 
        player_profile_description_input.value.trim() === null
    ){
        document.getElementById("player_profile_description_error").style.display = "block";

        return false;
    }
    else{
        document.getElementById("player_profile_description_error").style.display = "none";

        let regexp = /^[a-zA-Z '"_-]+$/;

        if(!regexp.test(player_profile_description_input.value.trim())){
            document.getElementById("player_profile_description_invalid_error").style.display = "block";

            return false;
        }
        else{
            document.getElementById("player_profile_description_invalid_error").style.display = "none";
        }
    }

    return true;
}

// PLAYER ROLE
function player_role_valid(){
    let player_role_input = document.getElementById("player_role");

    if(player_role_input.value.trim() === "" ||
        player_role_input.value.trim() === null
    ){
        document.getElementById("player_role_error").style.display = "block";

        return false;
    }
    else{
        document.getElementById("player_role_error").style.display = "none";
    }

    return true;
}

// PLAYER IMAGE
function player_image_valid(){

}

// IMAGE TO BE UPLOADED - PREVIEW
function preview(input){
    file = input.files[0];

    render = URL.createObjectURL(file);

    document.querySelector("#new_image_preview img").src = render;
}

// REMOVE - IMAGE TO BE UPLOADED
function remove_image_function(){
    document.getElementById("player_image").value = "";

    document.querySelector("#new_image_preview img").src = "#";
}