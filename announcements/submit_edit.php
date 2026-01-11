

<?php

include "../database/db.php";

if(isset($_POST["content_edit"]) && isset($_POST["title_edit"])) {

    $title = $_POST["title_edit"];
    $content = $_POST["content_edit"];
    $id = $_POST["id_edit"];

    $insert = "UPDATE announcements 
    SET title = '$title', content = '$content' 
    WHERE announcement_id = $id";

    

    if($conn->query($insert)) {
        header("Location: ../Dashboard/dashboard.php?id=announcements");
    }
    



}





?>