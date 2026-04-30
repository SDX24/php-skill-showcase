<?php

$private_key = getenv('LAB6_PRIVATE_KEY');
if ($private_key === false || trim($private_key) === '') {
    fwrite(STDERR, "Missing LAB6_PRIVATE_KEY environment variable.\n");
    exit(1);
}

# Step 0: create and connect to socket

// Helper functions to handle the length-prefixed message format
function writeMessage($socket, $message) {
    $length = str_pad(strlen($message), 8, '0', STR_PAD_LEFT);
    socket_write($socket, $length . $message);
}

function readMessage($socket) {
    $lengthData = socket_read($socket, 8);
    if ($lengthData === false || $lengthData === '') {
        return false;
    }
    $length = (int)$lengthData;
    return socket_read($socket, $length);
}

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
socket_connect($socket, '127.0.0.1', 12345);
echo "Connected to server.\n";




# Step 1: send encrypted email address
$email = trim(readline("Enter your email: "));
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address.\n";
    socket_close($socket);
    exit;
}

openssl_private_encrypt($email, $encryptedEmail, $private_key);
$encodedEmail = base64_encode($encryptedEmail);
writeMessage($socket, $encodedEmail);




# Step 2: send encrypted hashed password
$password = trim(readline("Enter your password: "));
$passwordHash = hash('sha256', $password);

openssl_private_encrypt($passwordHash, $encryptedPassword, $private_key);
$encodedPassword = base64_encode($encryptedPassword);
writeMessage($socket, $encodedPassword);

// Print the server's response (login or registration message)
echo readMessage($socket) . "\n";




# Step 3: read/write messages
echo "Commands: GET <key>, SET <key> <value>, DEL <key>, or type 'quit' to exit\n";

while (true) {
    $input = trim(readline("> "));

    if (strtolower($input) === 'quit' || $input === '') {
        break;
    }

    writeMessage($socket, $input);

    $response = readMessage($socket);
    echo $response . "\n";
}




# Step 4: close the socket
socket_close($socket);
echo "Disconnected.\n";


?>
