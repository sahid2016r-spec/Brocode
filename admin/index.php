<?php
// The owner dashboard shares the real POS accounts and business database.
header('Cache-Control: no-store');
header('Location: /POS/owner.php', true, 302);
exit;
