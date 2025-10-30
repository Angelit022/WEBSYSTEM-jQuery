<footer style="
  background-color: white;
  color: #333;
  text-align: center;
  padding: 15px 0;
  font-size: 14px;
  margin-top: 50px;
">
  <p style="margin: 0;">
    © <?php echo date('Y'); ?> BSU-Lipa E-Clinic Scheduler | All Rights Reserved.
  </p>
</footer>

<script src="bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
<script>
  $(function(){
    if (window.location.pathname.includes('index.php')) {
      var user = '<?php echo isset($_SESSION['authUser']) ? htmlspecialchars($_SESSION['authUser']) : ''; ?>';
      if (user) {
        var $banner = $('#welcomeBanner');
        $banner.hide().text('Welcome, ' + user + '!').fadeIn(200);
        setTimeout(function(){
          $banner.fadeOut(600);
        }, 5000);
      }
    }
  });
</script>
</body>
</html>
