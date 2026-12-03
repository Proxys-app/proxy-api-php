<?php
$base = "https://proxys.app/api/public";
$apiToken = "SEU_TOKEN_DE_API";        // Meu painel -> APIs
$rotateToken = "SEU_TOKEN_DE_ROTACAO"; // Meu painel -> APIs

echo file_get_contents("$base/proxy-status/$apiToken"), PHP_EOL;
echo file_get_contents("$base/rotate/$rotateToken"), PHP_EOL;
echo file_get_contents("$base/current-ip/$apiToken"), PHP_EOL;
