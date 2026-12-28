<?php

function logger(string $level, array $data) {
    $data['date'] = date('Y-m-d H:i:s');

    $log_message = json_encode($data);

    log_message($level, $log_message);
}