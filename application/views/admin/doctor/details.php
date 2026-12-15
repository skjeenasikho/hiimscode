<a  href="<?php echo site_url('admin/doctor/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Doctor'); ?></h5>
<!--Data display of doctor with id-->
<?php
	$c = $doctor;
?>
<table class="table table-striped table-bordered">
		<tr><td>Branch</td><td><?php
		   $this->CI =& get_instance();
		   $this->CI->load->database();
		   $this->CI->load->model('Branch_model');
		   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
		   echo $dataArr['name'];?>
		</td></tr>

        <tr><td>Profile Photo</td><td><?php
			if(is_file(APPPATH.'../public/'.$c['img_url'])&&file_exists(APPPATH.'../public/'.$c['img_url']))
			{
		 ?>
		  <img src="<?php echo base_url().'public/'.$c['img_url']?>" class="picture_50x50">
		  <?php
			}
			else
			{
		?>
		<img src="<?php echo base_url()?>public/uploads/no_image.jpg" class="picture_50x50">
		<?php
		}
		  ?>
		</td></tr>

		<tr><td>Name</td><td><?php echo $c['name']; ?></td></tr>

		<tr><td>Email</td><td><?php echo $c['email']; ?></td></tr>

		<tr><td>Address</td><td><?php echo $c['address']; ?></td></tr>

		<tr><td>City</td><td><?php echo $c['city']; ?></td></tr>

		<tr><td>Year of Experience</td><td><?php echo $c['experience']; ?></td></tr>

		<tr><td>Phone</td><td><?php echo $c['phone']; ?></td></tr>

		<tr><td>Alt Phone</td><td><?php echo $c['alt_phone']; ?></td></tr>
		
		<tr><td>NABH</td><td><?php echo ucfirst($c['nabh']); ?></td></tr>

		<tr><td>Department</td>
		  <td><?php
		   $this->CI->load->model('Department_model');
		   $deptDataArr = $this->CI->Department_model->get_department($c['department']);
		   echo $deptDataArr['name'];?>
		   </td>
		</tr>
		<tr>
			<td>Education</td>
          <td>
			<table >
				<tr>
					<td >Qualification:</td>
					<td >College:</td>
                    <td >Completion Years:</td>
				</tr>
				<?php
                $doctorinfo=unserialize($doctor['education']);
                foreach($doctorinfo as $drinfo){
                  ?>
				<tr>
				<td><?php echo ($this->input->post('value1') ? $this->input->post('value1') : $drinfo['value1']); ?></td>
                <td><?php echo ($this->input->post('value2') ? $this->input->post('value2') : $drinfo['value2']); ?></td>
                 <td><?php echo ($this->input->post('value3') ? $this->input->post('value3') : $drinfo['value3']); ?></td>
				</tr>
				<?php } ?>
			</table>
		  </td>

		</tr>
		<!-- ................................ -->
		<tr>
			<td>Specialization</td>
          <td>
			<table >

			<?php
                 $doctorinfo1=unserialize($doctor['specialization']);
                foreach($doctorinfo1 as $drinfo1){
                  ?>
				<tr>
				<td><?php echo ($this->input->post('value1') ? $this->input->post('value1') : $drinfo1['value1']); ?></td>
                </tr>
				<?php } ?>
			</table>
		  </td>

		</tr>
		<!-- .......................... -->

		<tr>
			<td>Registration</td>
          <td>
			<table >
				<tr>
					<td >Council Registration Number:</td>
					<td >Council Name:</td>
                    <td >Year:</td>
				</tr>
				<?php
                 $doctorinfo2=unserialize($doctor['registeration']);
                foreach($doctorinfo2 as $drinfo2){
                  ?>
				<tr>
				<td><?php echo ($this->input->post('value1') ? $this->input->post('value1') : $drinfo2['value1']); ?></td>
                <td><?php echo ($this->input->post('value2') ? $this->input->post('value2') : $drinfo2['value2']); ?></td>
                 <td><?php echo ($this->input->post('value3') ? $this->input->post('value3') : $drinfo2['value3']); ?></td>
				</tr>
				<?php } ?>
			</table>
		  </td>

		</tr>

		<!-- ........................ -->
            <tr><td>Document</td>
<td>
			    <?php echo ($this->input->post('attachment') ? $this->input->post('attachment') : ''); ?>
			<?php if($doctor['attachment']){
			         $attachment=unserialize($doctor['attachment']);
				       foreach($attachment as $key => $docAttachment){
						 $extension = pathinfo($docAttachment, PATHINFO_EXTENSION);
						 if($extension=='pdf'){
						 echo '<a href="'.base_url().'public/'.$docAttachment.'" target="_blank" class="picture_50x50 m-1"><i class="fa fa-file-pdf-o" style="font-size:34px; color:red"></i></a>';
						 }else{
				         echo '<a href="'.base_url().'public/'.$docAttachment.'" target="_blank" class="picture_50x50 m-1"><img src="'.base_url().'public/'.$docAttachment.'" class="picture_50x50 m-1 img_patient_document" id="documentModal_'. $key.'"></a>';
						 }
					 }
			      }
			    ?>
				</td></tr>
<!-- ............................................................ -->

<tr><td>Doctor Type</td>
			<td>
				<?php
				$getDocType = $c['manager_id'];
				if($getDocType == '0') {
						$setDocType = "Manager";
				} else if($getDocType != '0') {
						$setDocType = "Team";
				}
				echo ucfirst($setDocType); ?>
			</td>
		</tr>

		<?php
			if($getDocType != '0') { ?>
				<tr><td>Team Manager</td>
					<td>
						<?php
						$this->CI->load->model('Doctor_model');
						$getTeamManager = $this->CI->Doctor_model->get_team_manager($getDocType);
						echo $getTeamManager[0]['name'];
						?>
					</td>
				</tr>
		<?php
			}
		?>
		<tr><td>Bank Name</td><td><?php echo ucfirst($c['bank_name']); ?></td></tr>
		<tr><td>Account Number</td><td><?php echo $c['account_number']; ?></td></tr>
		<tr><td>IFSC Code</td><td><?php echo $c['ifsc_code']; ?></td></tr>
					
		<tr><td>Status</td><td><?php echo ucfirst($c['status']); ?></td></tr>

		<tr><td>Created At</td><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td></tr>

      </table>
         <!--End of Data display of doctor with id//-->
