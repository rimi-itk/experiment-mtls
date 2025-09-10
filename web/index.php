<?php

header('content-type: application/json');

echo json_encode($_SERVER, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE), PHP_EOL;
