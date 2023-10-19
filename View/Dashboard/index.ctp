
<?php if($currentUser['Role']['code'] == 'dtr-recorder'){ ?>

  <?php echo $this->element('daily-time-record') ?>

<?php }else if($currentUser['Role']['code'] == 'employee'){ ?>

  <script type="text/javascript">
  	
  	window.location = '#/news-and-events'; 

  </script>

<?php }else{ ?>

  <?php echo $this->element('dashboard') ?>

<?php } ?>
