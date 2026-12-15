<!-- Modal DELETE CONFIRM START -->
<div id="passwordExpireModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<div class="modal-header flex-column">
				<div class="icon-box">
					<i class="material-icons"><i class="fa fa-times" aria-hidden="true"></i></i>
				</div>
				<?php if($passwordExpire){ ?>
				<h4 class="modal-title w-100"> <p>Your password expired on <?php echo $passwordExpire; ?>. Please reset your password to continue.</p></h4>	
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <?php }else{ ?>
                <h4 class="modal-title w-100"> <p>Your password has expired. Please reset your password to continue.</p></h4>	
                <?php } ?>
    		</div>
			<div class="modal-body">
				<p id="modal_text"></p>
			</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<a id="modal_shift" href="<?php echo base_url().$type; ?>/profile/reset_password"><button type="button" class="btn btn-danger">Reset Now</button></a>
			</div>
		</div>
	</div>
</div> 
<!-- Modal END -->