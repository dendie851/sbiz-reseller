<?php include 'indexRead.php' ?>

<?php ob_start(); ?>
    <!--alert jika tidak berhasil login-->
    <?php if(isset($_GET['msg'])) : ?>
     <div class="alert custom-alert-2 alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
     	<?php echo message::getMsg($_GET['msg']) ?>
      <button class="btn btn-close btn-close-white position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
	<?php endif; ?>
	
	<form action="signin.php" method="post">
    <div class="form-group">
      <input class="form-control" type="text" placeholder="Username" name="username">
    </div>
    <div class="form-group position-relative">
      <input class="form-control" id="psw-input" type="password" placeholder="Enter Password" name="password">
      <div class="position-absolute" id="password-visibility"><i class="bi bi-eye"></i><i class="bi bi-eye-slash"></i></div>
    </div>
    <button class="btn btn-primary w-100" type="submit">Sign In</button>
  </form>	
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/login.php' ?>
