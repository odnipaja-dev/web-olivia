<?php

const TELEGRAM_BOT_TOKEN = '8979591961:AAHxgzhDWhuQV_Y2bDJQvdbrUzO9nzxdccU';
const TELEGRAM_CHAT_ID = '8678020183';

function kirimNotifikasiTelegram($pesan)
{
    if (TELEGRAM_BOT_TOKEN === '' || TELEGRAM_CHAT_ID === '') {
        return false;
    }

    $url = 'https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/sendMessage';

    $data = [
        'chat_id' => TELEGRAM_CHAT_ID,
        'text' => $pesan,
        'parse_mode' => 'HTML'
    ];

    $options = [
        'http' => [
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data),
            'timeout' => 8
        ]
    ];

    return @file_get_contents(
        $url,
        false,
        stream_context_create($options)
    ) !== false;
}