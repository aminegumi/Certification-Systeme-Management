<?php
// Fixed table and column names: never interpolate request-controlled identifiers.
function lookupAccount(mysqli $conn, string $role, string $email): ?array {
    $query = match ($role) {
        'admin' => 'SELECT id_admin, emailAdmin, firstnameAdmin, lastnameAdmin, passwordAdmin FROM admin WHERE emailAdmin = ? LIMIT 2',
        'student' => 'SELECT * FROM Student WHERE email = ? LIMIT 2',
        'teacher' => 'SELECT * FROM teacher WHERE email = ? LIMIT 2',
        default => throw new InvalidArgumentException('Unknown account role')
    };
    $stmt = $conn->prepare($query);
    try {
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows === 1 ? $result->fetch_assoc() : null;
    } finally {
        $stmt->close();
    }
}

function verifyAdminAccount(mysqli $conn, string $email, string $password): ?array {
    $row = lookupAccount($conn, 'admin', $email);
    if (!$row || !password_verify($password, $row['passwordAdmin'])) return null;
    unset($row['passwordAdmin']);
    return $row;
}
