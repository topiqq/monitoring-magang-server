<?php

if($decoded->role != 'mahasiswa'){

    http_response_code(403);

    die(json_encode([
        "message" => "Akses khusus mahasiswa"
    ]));
}
?>