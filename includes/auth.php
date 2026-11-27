<?php
// Password helpers shared by the shop and admin logins.

// Hash a password for storage. bcrypt hashes are 60 characters, which fits customer_pwd (varchar 100).
function hash_customer_password(string $password): string
{
    return password_hash($password, PASSWORD_BCRYPT);
}

// Check $password against the stored value for a customer.
// Accounts created before passwords were hashed still hold plain text: those are compared
// in constant time and, on a match, replaced with a hash so the plain text is gone after one login.
function verify_customer_password(mysqli $conn, int $customerId, string $password, string $stored): bool
{
    if (password_get_info($stored)['algo'] !== null) {
        if (!password_verify($password, $stored)) {
            return false;
        }
        if (password_needs_rehash($stored, PASSWORD_BCRYPT)) {
            store_customer_password($conn, $customerId, $password);
        }
        return true;
    }

    if (!hash_equals($stored, $password)) {
        return false;
    }
    store_customer_password($conn, $customerId, $password);
    return true;
}

function store_customer_password(mysqli $conn, int $customerId, string $password): void
{
    $hash = hash_customer_password($password);
    $stmt = $conn->prepare("UPDATE customer SET customer_pwd = ? WHERE customer_id = ?");
    $stmt->bind_param('si', $hash, $customerId);
    $stmt->execute();
    $stmt->close();
}
