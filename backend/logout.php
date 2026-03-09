<?php
session_start();
session_destroy();
header("Location: login.php"); // O podrías redirigir al home: ../index.php
exit;