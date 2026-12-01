<?php
$file = 'log/' . PATH_LOG;
if (is_file($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    echo '<ol>';
    foreach ($lines as $line) {
        list($dt, $page, $ref) = explode('|', $line, 3);
        $dt = date('d-m-Y H:i:s', (int)$dt);
        $page = htmlspecialchars($page, ENT_QUOTES, 'UTF-8');
        $ref = htmlspecialchars($ref, ENT_QUOTES, 'UTF-8');
        echo "<li>$dt<br>$page -&gt; $ref</li>";
    }
    echo '</ol>';
}
