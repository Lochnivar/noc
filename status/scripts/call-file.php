<?php
echo "<center><h2>Calling Now</h2></center>";
system('/usr/bin/cp /var/www/html/status/callfiles/* /var/spool/asterisk/outgoing');


header( "refresh:2;url=../call-test.php" );

?>