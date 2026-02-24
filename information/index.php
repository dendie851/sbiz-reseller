<?php ob_start(); ?>
	<?php include 'indexRead.php' ?>
	<style>
	ul {
	  color: black;
	}

	ul {
	  color: black;
	}

	p {
		color: black;
	}

	</style>

    <div class="pt-3"></div>
    <div class="container">
        <div class="card mb-3">
	        <div class="card-body">
				<div class="titlepage"><h1>Informasi</h1></div>
	            <div class="row">                            
					<div class="" style="background-color: white; border: 2px gray dotted; color: black; font-size: 12px; padding: 8px">
					    <?php echo $data['description'] ?>
					</div>
			 	</div>
			</div>
		</div>	 	
	</div>	  		
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>
