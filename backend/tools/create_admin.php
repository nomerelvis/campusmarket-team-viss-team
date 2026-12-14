<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This tool can only be run from the command line.\n");
}

require_once __DIR__ . '/../includes/users.php';

$readLine = static function (string $prompt): string {
    fwrite(STDOUT, $prompt);
    $line = fgets(STDIN);

    return $line === false ? '' : trim($line);
};

$readPassword = static function (): string {
    if (PHP_OS_FAMILY === 'Windows') {
        if (!function_exists('shell_exec')) {
            fwrite(STDERR, "A hidden password prompt requires shell_exec and PowerShell.\n");
            exit(1);
        }

        $command = 'powershell.exe -NoProfile -Command "$secure = Read-Host -Prompt AdminPassword -AsSecureString; '
            . '$ptr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure); '
            . 'try { [Runtime.InteropServices.Marshal]::PtrToStringBSTR($ptr) } '
            . 'finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($ptr) }"';
        $password = shell_exec($command);
        if (!is_string($password)) {
            fwrite(STDERR, "Could not read the password securely with PowerShell.\n");
            exit(1);
        }

        return rtrim($password, "\r\n");
    }

    fwrite(STDOUT, 'Admin password (hidden): ');
    if (!function_exists('shell_exec')) {
        fwrite(STDERR, "\nA hidden password prompt requires shell_exec.\n");
        exit(1);
    }
    $terminalState = shell_exec('stty -g 2>/dev/null');
    if (!is_string($terminalState) || trim($terminalState) === '') {
        $line = fgets(STDIN);
        return $line === false ? '' : rtrim($line, "\r\n");
    }

    shell_exec('stty -echo');
    try {
        $line = fgets(STDIN);
    } finally {
        shell_exec('stty ' . escapeshellarg(trim($terminalState)));
        fwrite(STDOUT, PHP_EOL);
    }

    return $line === false ? '' : rtrim($line, "\r\n");
};

$name = $readLine('Admin name: ');
$email = strtolower($readLine('Admin email: '));
$password = $readPassword();

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    fwrite(STDERR, "Name, valid email, and a password of at least 8 characters are required.\n");
    exit(1);
}

$user = [
    'id' => bin2hex(random_bytes(16)),
    'name' => $name,
    'email' => $email,
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    'role' => 'admin',
];
unset($password);

if (!addUser($user)) {
    fwrite(STDERR, "Could not create admin: the email may already exist or user storage failed.\n");
    exit(1);
}

fwrite(STDOUT, "Admin account created.\n");
