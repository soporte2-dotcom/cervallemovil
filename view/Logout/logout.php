<?php
    require_once("../../config/conexionserver.php");
    session_destroy();
    header("Location: ../../index.php");
    exit();
    
?>

<script>
      function eliminarCookies() {
        document.cookie.split(";").forEach(function(c) {
          document.cookie = c.replace(/^ +/, "").replace(/=.*/, "=;expires=" + new Date().toUTCString() + ";path=/");
        });
      }
      $('#clear').click(function() {
        eliminarCookies();
      })
</script>