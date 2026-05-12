<?php

if($decoded->role != 'admin'){

    http_response_code(403);

    die(json_encode([
        "message" => "Akses khusus admin"
    ]));
}
?>