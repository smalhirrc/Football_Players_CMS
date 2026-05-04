<?php

session_start();

if ( 
    !isset($_SESSION['logged_in']) || 
    $_SESSION['logged_in'] !== true
) {
    header('Location: log_in_required.php');
    exit();
}

require("mutual_content.php");
require "connect.php";

// VALIDATE SANITIZED INPUTS
// PLAYER NAME
$player_name_input = !empty(trim($_POST['player_name'])) ? $_POST['player_name'] : "";

$sanitized_player_name_input = filter_var($player_name_input, FILTER_SANITIZE_SPECIAL_CHARS);

$validated_player_name_input = filter_var($sanitized_player_name_input, FILTER_VALIDATE_REGEXP, ["options" => ["regexp" => "/^[a-zA-Z ]+$/"]]);

// PLAYER_AGE
$player_age_input = !empty(trim($_POST['player_age'])) ? $_POST['player_age'] : "";

$sanitized_player_age_input = filter_var($player_age_input, FILTER_SANITIZE_NUMBER_INT);

$validated_player_age_input = filter_var($sanitized_player_age_input, FILTER_VALIDATE_INT);

// PLAYER HEIGHT
$player_height_input = !empty(trim($_POST['player_height'])) ? $_POST['player_height'] : "";

$sanitized_player_height_input = filter_var($player_height_input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

$validated_player_height_input = filter_var($sanitized_player_height_input, FILTER_VALIDATE_FLOAT);

// PLAYER WEIGHT
$player_weight_input = !empty(trim($_POST['player_weight'])) ? $_POST['player_weight'] : "";

$sanitized_player_weight_input = filter_var($player_weight_input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

$validated_player_weight_input = filter_var($sanitized_player_weight_input, FILTER_VALIDATE_FLOAT);

// PLAYER PROFILE_DESCRIPTION
$player_profile_description_input = !empty(trim($_POST['player_profile_description'])) ? $_POST['player_profile_description'] : "";

$sanitized_player_profile_description_input = filter_var($player_profile_description_input, FILTER_SANITIZE_SPECIAL_CHARS);

$validated_player_profile_description_input = filter_var($sanitized_player_profile_description, FILTER_VALIDATE_REGEXP, ["options" => ["regexp" => "/^[a-zA-Z ]+$/"]]);

// PLAYER ROLE
$player_role_input = !empty(trim($_POST['player_role'])) ? $_POST['player_role'] : "";

$sanitized_player_role_input = filter_var($player_role_input, FILTER_SANITIZE_SPECIAL_CHARS);

$validated_player_role_input = filter_var($sanitized_player_role_input, FILTER_VALIDATE_REGEXP, ["options" => ["regexp" => '/^[a-zA-Z ]+$/']]);

// PLAYER IMAGE FILE UPLOAD CHECKING
$file_saving_path = __DIR__ . DIRECTORY_SEPARATOR . "images" . DIRECTORY_SEPARATOR . $_FILES['player_image']['name'];

if(!empty($_FILES['player_image']['name'])){
    //see if file is an image
    $file_mime_type = getimagesize($_FILES['player_image']['tmp_name'])['mime'];
    $file_extension = pathinfo($file_saving_path, PATHINFO_EXTENSION);

    $allowed_mime_type = ['image/jpeg'];
    $allowed_extension = ['jpeg', 'jpg'];

    if ( in_array($file_mime_type, $allowed_mime_type) &&
        in_array($file_extension, $allowed_extension)
    ) {
        
        if(move_uploaded_file($_FILES['player_image']['tmp_name'], $file_saving_path)){
            $image_uploaded_message = "Image uploaded successfully";
        }

        // THUMBNAIL 


        // MEDIUM

        else{
            $image_upload_error_message = "Error while uploading image";
        }
    }
    else{
        $invalid_image_message = "Image type invalid (choose only 'jpeg or jpg' file format)";
    }
}
$checks = [$validated_player_name_input, 
    $validated_player_age_input, 
    $validated_player_weight_input, 
    $validated_player_height_input, 
    $validated_player_profile_description_input];

if($_SERVER['REQUEST_METHOD'] === 'POST' && !in_array(false, $checks)){   
// QUERY, PREPARE - TO INSERT PLAYER

}
else if($_SERVER['REQUEST_METHOD'] === 'POST' && in_array(false, $checks)){
    $player_name_input_error = $validated_player_name_input === false ? "* Valid player name is required" : "";

    $player_age_input_error = $validated_player_age_input === false ? "* Valid player age is required" : "";

    $player_height_input_error = $validated_player_height_input === false ? "* Valid player height is required" : "";

    $player_weight_input_error = $validated_player_weight_input === false ? "* Valid player weight is required" : "";

    $player_profile_description_input_error = $validated_player_profile_description_input === false ? "* Valid player profile description is required" : "";

    $player_role_input_error = $validated_player_role_input === false ? "* Please select player role" : "";
}

$error_checks = [$player_name_input_error, 
    $player_age_input_error,
    $player_height_input_error,
    $player_weight_input_error,
    $player_profile_description_input_error,
    $player_role_input_error
];

$errors = [];

foreach($error_checks as $check){
    if(trim($check) !== ""){
        $errors[] = $check;
    }
}

// SELECT FOR DROPDOWN OPTIONS AND VALUES
$player_categories_select_query = "SELECT category_name FROM Player_Categories";

$statement_player_categories_select_query = $db->prepare($player_categories_select_query);

$statement_player_categories_select_query->execute();

$player_category_rows = $statement_player_categories_select_query->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Player</title>
    <link rel="stylesheet" href="add_data_styles.css">
</head>
<body>

    <?php if(count($errors) !== 0): ?>
        <div id="php_errors_container">
            <?php foreach($errors as $error): ?>
                <p class="php_errors"><?=$error?></p>
            <?php endforeach ?>
        </div>
    <?php endif ?>

    <div id="data_form_container">
        <h1>Add Player</h1>
        <form id="player_data_form" method="post" action="" enctype="multipart/form-data">
            <fieldset>
                <legend>Player's Information</legend>
                <ul>
                    <li>
                        <label for="player_name">Player Name: </label>
                        <input type="text" id="player_name" name="player_name" value=""/>
                        <span id="player_name_error" class="error_field">* Player name is required.</span>
                        <span id="player_name_invalid_error" class="error_field">* Player name is invalid</span>
                    </li>
                    <li>
                        <label for="player_age">Player Age: </label>
                        <input type="number" id="player_age" name="player_age" min="1" max="100" value=""/>
                        <span id="player_age_error" class="error_field">* Player age is required.</span>
                        <span id="player_age_invalid_error" class="error_field">* Player age is invalid</span>
                        <span id="player_age_range_error" class="error_field">* Please enter player age between ( 5 - 100 )years</span>
                    </li>
                    <li>
                        <label for="player_height">Player Height (cm): </label>
                        <input type="number" id="player_height" name="player_height" step="any" min="100" max="250" value=""/>
                        <span id="player_height_error" class="error_field">* Player height is required.</span>
                        <span id="player_height_invalid_error" class="error_field">* Player height is invalid</span>
                        <span id="player_height_range_error" class="error_field">* Please enter player height range between (50 - 250)centimetres</span>
                    </li>
                    <li>
                        <label for="player_weight">Player Weight (kg): </label>
                        <input type="number" id="player_weight" name="player_weight" step="any" min="40" max="170" value=""/>
                        <span id="player_weight_error" class="error_field">* Player weight is required.</span>
                        <span id="player_weight_invalid_error" class="error_field">* Player weight is invalid</span>
                        <span id="player_weight_range_error" class="error_field">* Please enter player weight between ( 1 - 250 )kg</span>
                    </li>
                    <li>
                        <label for="player_profile_description">Player Description: </label>
                        <input type="text" id="player_profile_description" name="player_profile_description" value=""/>
                        <span id="player_profile_description_error" class="error_field">* Player's profile description is required.</span>
                        <span id="player_profile_description_invalid_error" class="error_field">* Player's profile description is invalid</span>
                    </li>
                    <li>
                        <label for="player_role">Player Role: </label>
                        <select id="player_role" name="player_role">
                            <option value=""></option>
                            <?php foreach($player_category_rows as $category): ?>
                                <option value="<?=$category['category_name']?>"><?=$category['category_name']?></option>
                            <?php endforeach ?>
                        </select>
                        <span id="player_role_error" class="error_field">* Please select player role</span>
                        <span>Role not found?<a href="add_role.php"> add role</a></span>
                    </li>
                    <li>
                        <p id="upload_instruction">Upload Player Image (optional):</p>
                        <p id="new_image_preview">
                            <img src="#" alt="image">
                        </p>
                    </li>
                    <li id="add_image_input">
                        <label for="player_image" class="add_image_label">Choose image</label>
                        <button type="button" id="remove_image" onclick="remove_image_function()">Remove Image</button>
                        <input type="file" name="player_image" id="player_image" onchange="preview(this)">
                    </li>
                </ul>
            </fieldset>
            <button type="submit" id="submit" name="submit">Add Player</button>
            <button type="reset" id="reset" name="reset">Reset</button>
        </form>
    </div>

    <script src="add_data.js"></script>

</body>
</html>