<?php
// =====================
// TRACE IP-CHANGER
// =====================

// Cores
$red    = "\033[31m";
$green  = "\033[32m";
$cyan   = "\033[36m";
$reset  = "\033[0m";

// Banner
echo $red . "  ██████╗ ██████═╗ █████═╗██████═╗\n";
echo "╚══██╔══╝██╔══██╗██╔══██╗██╔════╝██╔════╝\n";
echo "   ██║   ██████╔╝███████║██║     █████╗  \n";
echo "   ██║   ██╔═══╝ ██╔══██║██║     ██╔══╝  \n";
echo "   ██║   ██║     ██║  ██║╚██████╗███████╗\n";
echo "   ╚═╝   ╚═╝     ╚═╝  ╚═╝ ╚═════╝╚══════╝\n";
echo $cyan . "╔══════════════════════════════════════╗\n";
echo "║     ＴＲΛＣΞ   ＩＰ－ＣＨΛＮＧΞＲ      ║\n";
echo "╚══════════════════════════════════════╝\n" . $reset;

// Função para obter IP atual
function getIP($proxy = null) {
    $url = "https://api.ipify.org";
    if ($proxy) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_PROXY, $proxy);
        $result = curl_exec($ch);
        curl_close($ch);
        return trim($result);
    } else {
        return trim(file_get_contents($url));
    }
}

// Função para verificar se é root
function isRoot() {
    if (stripos(PHP_OS, "WIN") === 0) {
        return false;
    }
    return function_exists('posix_geteuid') && posix_geteuid() === 0;
}

// Função para trocar IP
function trocarIP($modo_root, $proxies) {
    global $green, $cyan, $reset;

    if ($modo_root) {
        echo $cyan . "[*] Modo root detectado. Tentando trocar IP real via VPN...\n" . $reset;
        system("protonvpn-cli c --fast"); // Exemplo com ProtonVPN
        sleep(5);
        $ip_novo = getIP();
        echo $green . "[✔] Novo IP real: $ip_novo\n" . $reset;
    } else {
        echo $cyan . "[*] Sem root. Usando troca de IP via proxy...\n" . $reset;
        $proxy = $proxies[array_rand($proxies)];
        $ip_fake = getIP($proxy);
        echo $green . "[✔] Proxy usado: $proxy\n";
        echo "[✔] IP aparente: $ip_fake\n" . $reset;
    }
}

// =====================
// Execução
// =====================
$ip_atual = getIP();
echo $green . "[✔] IP atual: $ip_atual\n" . $reset;

// Pergunta tempo e número de trocas
echo $cyan . "Digite o intervalo de troca (em segundos): " . $reset;
$tempo = intval(trim(fgets(STDIN)));

echo $cyan . "Digite o número de trocas (0 para infinito): " . $reset;
$vezes = intval(trim(fgets(STDIN)));

// Lista de proxies HTTP
$proxies = [
    "103.174.236.52:8080",
    "45.181.123.97:999",
    "181.129.14.163:999"
];

$modo_root = isRoot();

// Loop de trocas
$contador = 0;
while (true) {
    $contador++;
    echo $cyan . "\n[→] Trocando IP ($contador)\n" . $reset;
    trocarIP($modo_root, $proxies);

    if ($vezes > 0 && $contador >= $vezes) {
        break;
    }

    if ($tempo > 0) {
        sleep($tempo);
    }
}

echo $cyan . "[*] TRACE IP-CHANGER finalizado!\n" . $reset;
?>
