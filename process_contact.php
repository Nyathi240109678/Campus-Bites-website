
<?php

session_start();

$language = $_POST["language"] ?? $_SESSION["language"] ?? "en";

if (!in_array($language, ["en", "af"], true)) {
    $language = "en";
}

$_SESSION["language"] = $language;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (
        empty($name) ||
        empty($email) ||
        empty($subject) ||
        empty($message)
    ) {
        header("Location: contact.php?error=1");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.php?error=2");
        exit();
    }

    header("Location: contact.php?success=1");
    exit();

}

header("Location: contact.php");
exit();

?>