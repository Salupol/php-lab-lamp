<?php
echo "<h1>Інформація про систему</h1>";

echo "<p><strong>Server software:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p><strong>IP клієнта:</strong> " . $_SERVER['REMOTE_ADDR'] . "</p>";
echo "<p><strong>Браузер (User-Agent):</strong> " . $_SERVER['HTTP_USER_AGENT'] . "</p>";

echo "<h2>phpinfo()</h2>";
phpinfo();
