<?php
// 1. Session start karna zaroori hai taaki hum use access kar sakein
session_start();

// 2. Saare session variables ko khali (unset) kar do
$_SESSION = array();

// 3. Agar session cookie use ho rahi hai, toh use bhi expire kar do (Optional but Good Practice)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Finally, session ko destroy kar do
session_destroy();

// 5. User ko login page ya home page par redirect kar do
header("Location: dashboard");
exit;
?>