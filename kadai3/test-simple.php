<?php
echo "SERVER WORKING!";
echo "Time: " . date('Y-m-d H:i:s');
echo "PHP: " . phpversion();
echo "CURL: " . (function_exists('curl_version') ? 'YES' : 'NO');
