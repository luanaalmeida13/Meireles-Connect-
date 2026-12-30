<?php
require_once __DIR__ . '/../includes/session.php';

terminarSessao();

header('Location: ../index.php');
exit;