<h5 class="font-20 mt-15 mb-1">Reset Your Password</h5>
<!--Form to save data-->
<?php echo form_open_multipart('doctor/profile/reset_password_process/',array("class"=>"form-horizontal")); ?>
<input type="hidden" name="userId" value="<?php echo $user['id'] ?>">
<div class="card">
<div class="card-body"> 
<div class="form-group"> 
          <div class="col-md-8"> 
           <label for="Username" class="control-label"><b>Username/Email:</b> <?php echo $user['email'] ?></label> 
          </div> 
     </div>
<div class="form-group"> 
          <label for="Password" class="col-md-4 control-label">Password <small><b> (Example: Jeena@12345)</b></small></label> 
          <div class="col-md-8"> 
		   <input type="password" name="password" class="form-control" id="password" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[^A-Za-z0-9]).{8,}$" placeholder="Password must be at least 8 characters long, include uppercase, lowercase, and a special character" autocomplete="off" required> 
          <span class="small text-primary" id="passwordError"></span><i class="zmdi zmdi-eye" id="togglePassword"></i>
          </div> 
           </div>
<div class="form-group"> 
          <label for="Password" class="col-md-4 control-label">Confirm Password</label> 
          <div class="col-md-8"> 
		   <input type="password" name="confirm_password" class="form-control" id="confirm_password" autocomplete="off" required> 
		    <span class="small text-primary" id="confirmPasswordError"></span>
          </div> 
           </div>

   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success" id="submitConfirm" onclick="return confirm('Are you sure you want to Reset Your Password?')">Submit</button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
<style>
i#togglePassword {
    position: absolute;
    right: 3%;
    top: 15%;
    font-size: 18px;
	cursor: pointer;
}
</style>
<!--JQuery-->
<script>
     $("#password").on('keyup', function() {
		var password = $("#password").val();
		if(password == ''){
            $("#passwordError").html('Password is required');
            $("#new_password").focus();
            return false;
        }else{
            $("#passwordError").html('');
        }
		if(password.length < 8 || password.length > 16){
		 $("#passwordError").html("Password length should be min 8 and max 16").css("color", "red");
	    }else{
		$("#passwordError").html("");
		 return true;
    	 }
    	 
        var passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}$/;
        if(!passwordPattern.test(password)){
            $("#passwordError").html('Password must be at least 8 characters long and include uppercase, lowercase, and a special character');
            $("#new_password").focus();
            return false;
        } 
      });
      
    $("#confirm_password").on('keyup', function() {
          var password = $("#password").val();
          var confirmPassword = $("#confirm_password").val().trim();
        // Match password and confirm password
        if(password !== confirmPassword){ 
            $("#confirmPasswordError").html('Password and confirm password do not match');
            $("#confirm_password").focus();
             e.preventDefault();
            return false;
        }else{
		 $("#confirmPasswordError").html('<span style="color:green;">Password matched</span>');
		  return true;
    	 }  
       }); 
       
       
    $("#submitConfirm").click(function(e) {
       var password = $("#password").val();
        var confirmPassword = $("#confirm_password").val().trim();
        // Match password and confirm password
        if(password != confirmPassword){ 
            $("#confirmPasswordError").html('Password and confirm password do not match');
            $("#confirm_password").focus();
            e.preventDefault();
            return false;
        }else{
		 $("#confirmPasswordError").html("");
		  return true;
    	 } 
        });
        
      const togglePassword = document.querySelector('#togglePassword');
     const password = document.querySelector('#password');
     togglePassword.addEventListener('click', function (e) {
    // toggle the type attribute
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    // toggle the eye slash icon
    this.classList.toggle('fa-eye-slash');
   }); 
</script>      
      