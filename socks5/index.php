<?php

function requestWithRetry(string $url, int $tries = 2): string {
    $lastError = "";
    for ($attempt = 0; $attempt < $tries; $attempt++) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_PROXY, "SEU_HOST:12345");
        curl_setopt($ch, CURLOPT_PROXYTYPE, CURLPROXY_SOCKS5_HOSTNAME);
        curl_setopt($ch, CURLOPT_PROXYUSERPWD, "SEU_USUARIO:SUA_SENHA");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        $lastError = curl_error($ch);
        curl_close($ch);

        if ($response !== false) {
            return $response;
        }
        // O IP do Proxy Móvel roda automaticamente a cada ~5 min (até 10s
        // de interrupção durante a troca) — uma nova tentativa evita erro
        // só por causa disso.
        if ($attempt < $tries - 1) {
            sleep(2);
        }
    }
    throw new Exception("Falha ao conectar através do proxy: " . $lastError);
}

echo requestWithRetry("https://api.ipify.org?format=json");
