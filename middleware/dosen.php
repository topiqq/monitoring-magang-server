<?php

if($decoded->role != 'dosen'){

    http_response_code(403);

    die(json_encode([
        "message" => "Akses khusus dosen"
    ]));
}
?>