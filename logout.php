<?php
// Session shuru karte hain taake use destroy kar saken
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session ki saari details clear kar dein
session_unset();
session_destroy();

// User ko wapis Home page par bhej dein
header("Location: index.php");
exit();
?>