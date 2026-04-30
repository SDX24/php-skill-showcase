<?php

$public_key = <<<KEY
-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAi+rXIM7rcG8GDSkbrD+3
PV3U/YPGWI76xJo31UcycSvT3HAH2fcctZUN3dm0uKyKi94nbb22bnMC7Qagm8nf
TM0Qieqb6VAlTq/gg5l6MldPDVrftIURu3N9812XV6QMpyUnissN0cbmSdJIcnkh
AXxyFkGSuRboS1ZopF+05MFr4+1Dp2qAZpUJ3EFXYN4DEdlEBSB103XidmBSgmQn
6fUx7AUnRbOjJGsQAVlkxVMgoUM16SMTzQghOcrXzUYBu10RdVzW+xaKsFBC77ph
68LLUF1mIZG1XZTMsXf5mTyAPFTsrAwDiOplAj1zEoPyrfvT6z9NTIk1MNKWnEf1
KwIDAQAB
-----END PUBLIC KEY-----
KEY;

/*
    Database Setup
*/
$pdo = null;
try {
    $pdo = new PDO('sqlite:data.db');
    $pdo->beginTransaction();
    $create_user_table = "create table if not exists users (
        id integer auto_increment primary key,
        email varchar(255) unique,
        password varchar(255)
    )";
    $create_value_table = "create table if not exists store (
        id integer auto_increment primary key,
        key varchar(255),
        value varchar(255),
        userid integer
    )";
    $pdo->exec($create_user_table);
    $pdo->exec($create_value_table);
    $pdo->commit();
}
catch (PDOException $e) {
    $pdo->rollback();
    echo $e->getMessage();
}

// Helper functions to handle the length-prefixed message format
function readMessage($socket) {
    $lengthData = socket_read($socket, 8);
    if ($lengthData === false || $lengthData === '') {
        return false;
    }
    $length = (int)$lengthData;
    return socket_read($socket, $length);
}

function writeMessage($socket, $message) {
    $length = str_pad(strlen($message), 8, '0', STR_PAD_LEFT);
    socket_write($socket, $length . $message);
}

# Step 1: create a socket, bind to it, start listening, and then echo a message
$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
socket_bind($socket, '0.0.0.0', 12345);
socket_listen($socket);
echo "Server is listening on port 12345...\n";

# Step 2: accept connection and echo a message
$client = socket_accept($socket);
echo "Client connected!\n";




# Step 3: read 8 bytes to get length of message, then read and decrypt the encoded email address, and finally echo the received (decrypted) value
$encodedEmail = readMessage($client);
$decoded = base64_decode($encodedEmail);
openssl_public_decrypt($decoded, $email, $public_key);
echo "Received email: $email\n";




# Step 4: read password
$encodedPassword = readMessage($client);
$decodedPassword = base64_decode($encodedPassword);
openssl_public_decrypt($decodedPassword, $passwordHash, $public_key);
echo "Received password.\n";




# Step 5: authenticate or create user
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    // User exists - check their password
    if (!password_verify($passwordHash, $user['password'])) {
        writeMessage($client, "Authentication failed.");
        socket_close($client);
        socket_close($socket);
        exit;
    }
    $userId = $user['id'];
    writeMessage($client, "Welcome back, $email!");
} else {
    // New user - save them to the database
    $storedHash = password_hash($passwordHash, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->execute([$email, $storedHash]);
    $userId = $pdo->lastInsertId();
    writeMessage($client, "Account created. Welcome, $email!");
}




# Step 6: Read and respond to incoming messages
while (true) {
    $message = readMessage($client);

    if ($message === false || $message === '') {
        break;
    }

    // Split the message into parts: command, key, (optional) value
    $parts = explode(' ', trim($message), 3);
    $command = strtoupper($parts[0]);

    if ($command === 'SET' && count($parts) === 3) {
        $key = $parts[1];
        $value = $parts[2];
        $stmt = $pdo->prepare("INSERT OR REPLACE INTO store (key, value, userid) VALUES (?, ?, ?)");
        $success = $stmt->execute([$key, $value, $userId]);
        writeMessage($client, $success ? "OK" : "Error: could not set value.");

    } else if ($command === 'GET' && count($parts) === 2) {
        $key = $parts[1];
        $stmt = $pdo->prepare("SELECT value FROM store WHERE key = ? AND userid = ?");
        $stmt->execute([$key, $userId]);
        $row = $stmt->fetch();
        writeMessage($client, $row ? $row['value'] : "Key not found.");

    } else if ($command === 'DEL' && count($parts) === 2) {
        $key = $parts[1];
        $stmt = $pdo->prepare("DELETE FROM store WHERE key = ? AND userid = ?");
        $success = $stmt->execute([$key, $userId]);
        writeMessage($client, $success ? "Deleted." : "Error: could not delete.");

    } else {
        writeMessage($client, "Unknown command. Use GET <key>, SET <key> <value>, or DEL <key>.");
    }
}




# Step 7: after the while loop has concluded, call socket_close on the client variable, and call socket_close on the socket variable
socket_close($client);
socket_close($socket);
echo "Client disconnected. Server shut down.\n";




?>