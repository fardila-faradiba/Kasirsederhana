<?php
session_start();
session_destroy();
echo "
    <scripct>
        document.location = 'login.php';
    </script>
   ";
?>