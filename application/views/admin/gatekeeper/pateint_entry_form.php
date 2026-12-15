<style>
   #results img{
      width:191px;
      height:148px;
      margin-top: 26px;
   }
</style>
<h5 class="font-20 mb-1">Patient Entry</h5>
<!--Form to save data-->
<form action ="<?= base_url().'admin/patiententry/store' ?>" id="gateKeeperForm" class="fcorn-register container" method="POST" enctype="multipart/form-data"  >
<div class="card">
<div class="card-body">
   <div class="form-group">
      <div class="row">
         <div class="col-md-6"> 
            <label for="name" class="control-label">Name <span class="text-danger">*</span></label> 
            <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : ''); ?>" class="form-control" oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '').replace(/^[ ]+/, '');"  maxlength="90" required> 
            
         </div>
         <div class="col-md-6"> 
            <label for="age" class="control-label">Age</label>       
            <input type="text" name="age" value="<?php echo ($this->input->post('age') ? $this->input->post('age') : ''); ?>" class="form-control"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="2"/> 
            <span class="error_input" id="age_error"></span>
         </div>
         <div class="col-md-12">
            <div class="row">
            <div class="col-md-6">
               <?php
                  $branchId=$this->session->userdata('login_branch');
                   if($branchId==0){ $colClass='col-md-12'; }else{ $colClass='col-md-12'; }  			
                   if($branchId==0){
                ?>
               <div class="<?php echo $colClass; ?>">
                  <label for="Branch" class="control-label">Branch <span class="text-danger">*</span></label> 
                    <?php 
                       $this->CI =& get_instance(); 
                       $this->CI->load->database();  
                       $this->CI->load->model('Branch_model'); 
                       $dataArr = $this->CI->Branch_model->get_all_branch(); 
                    ?> 
                  <select name="branch_id"  id="branch_id"  class="form-control" required>
                     <option value="">--Select--</option>
                     <?php 
                        for($i=0;$i<count($dataArr);$i++) 
                        {  
                     ?> 
                     <option value="<?=$dataArr[$i]['id']?>" <?php if($this->input->post('branch_id')==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
                    <?php 
                        } 
                    ?> 
                  </select>
               </div>
               <?php }else{ ?>
               <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
               <?php } ?>
               </div>
               <div class="col-md-6 "> 
                     <label for="attendent_name" class="control-label">Attendant name's</label> 			
                     <textarea  name="attendent_name" id="attendent_name" class="form-control" required>  </textarea>
               </div>
            </div>
         </div>
      </div>
   </div>

   <div class="form-group">
      <div class="row">
         <div class="col-md-6">
            <label for="gender" class="control-label">Gender <span class="text-danger">*</span></label> 			
            <select name="gender"  id="gender"  class="form-control" required>
               <option value="">--Select--</option>
               <option value="Male">Male</option>
               <option value="Female">Female</option>
               <option value="other">other</option>
            </select>
         </div>
        <!-- oninput="this.value=this.value.replace(/[^0-9]/g,'');" -->
         <div class="col-md-6"> 
		   <label for="contact_no" class="control-label">Contact Number <span class="text-danger">*</span></label> 
		   <input type="text" name="contact_no" value="<?php echo ($this->input->post('contact_no') ? $this->input->post('contact_no') : ''); ?>" class="form-control" id="gate_contact_number"  oninput="
    this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '').slice(0, 10);" maxlength="10" required> 
		   <span class="error_input" id="phone_error"></span>
		 </div>
        
      </div>
   </div>
   <div class="form-group">
      <div class="row">
         <div class="col-md-6"> 
           <label for="typep" class="control-label" >Visitor Type<span class="text-danger">*</span></label>
           <select name="type" id="typep" class="form-control" required>
               <option value="">---select option---</option>
               <option value="visitor">Visitor</option>
               <option value="patient">(IPD/Day care) Patient</option>
               <option value="vendor">Vendor</option>
               <option value="temprory_staff">Temporary Staff</option>
               <option value="opd_patient">OPD Patient</option>
           </select>       
         </div>
        
        <div class="col-md-6 "> 
           <div class="d-none custom-vik">
               <label for="queries" class="control-label">Whom To Meet</label> 			
            <textarea  name="queries" id="queries" class="form-control">  </textarea>
           </div>
                  
        
        </div>
        <div class="col-md-6 "> 
           <div class="d-none custom-company">
               <label for="company" class="control-label">Company</label> 			
            <textarea  name="company" id="company" class="form-control">  </textarea>
           </div>
         </div>
      </div>
   </div>
   <div class="form-group">
      <div class="row">
         <div class="col-md-6"> 
            <label for="purpose" class="control-label">Purpose  <span class="text-danger">*</span></label> 			
            <input type="text" name="purpose" value="<?php echo ($this->input->post('purpose') ? $this->input->post('purpose') : ''); ?>" class="form-control" id="address" required>        
         </div>
         <input type="hidden" name="gatekeeper_name" value="<?php echo $this->session->userdata('name'); ?>" class="form-control">
         <div class="col-md-6"> 
            <label for="attendent" class="control-label">No of Attendant  </label> 			
            <select name="no_of_attendent" class="form-control">
               <option value="">----select----</option>
               <?php  for( $i=1;$i<=10;$i++){ ?>
                   <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
               <?php } ?>
            </select>        
         </div>
      </div>
   </div>
   
    <div class="form-group">
      <div class="row">
         <div class="col-md-6"> 
           <label for="state" class="control-label">State</label>
            <?php
               $stateArr = $this->CI->Registration_model->get_all_india_states();
               ?>
               <select name="patient_state"  id="patient_state"  class="form-control">
            <option value="">--Select--</option>
            <?php
             for($i=0;$i<count($stateArr);$i++)
             {
            ?>
             <option value="<?=$stateArr[$i]['name']?>" data-id="<?=$stateArr[$i]['id']?>"><?=$stateArr[$i]['name']?></option>
            <?php
             }
            ?>
           </select>
            </div>
         <div class="col-md-6"> 
            <label for="address" class="control-label">Address</label>          
                 <textarea  name="patient_address" id="attendent_name" class="form-control" maxlength="200">  </textarea>   
         </div>
      </div>
   </div>
    <div class="form-group">
      <div class="row">
         <div class="col-md-6"> 
            <label for="vehicle_number" class="control-label">Vehicle Number</label> 			
            <input type="text" name="vehicle_number" value="<?php echo ($this->input->post('vehicle_number') ? $this->input->post('vehicle_number') : ''); ?>" class="form-control" id="vehicle_number" maxlength="50">        
         </div>
      </div>
   </div>
    <div class="form-group">
      <div class="row">
      <?php 
            $uaFull = strtolower($_SERVER['HTTP_USER_AGENT']);
            
            
            $uaStart = substr($uaFull, 0, 4);
            
            $uaPhone = [
                    '(android|bb\d+|meego).+mobile',
                    'avantgo',
                    'bada\/',
                    'blackberry',
                    'blazer',
                    'compal',
                    'elaine',
                    'fennec',
                    'hiptop',
                    'iemobile',
                    'ip(hone|od)',
                    'iris',
                    'kindle',
                    'lge ',
                    'maemo',
                    'midp',
                    'mmp',
                    'mobile.+firefox',
                    'netfront',
                    'opera m(ob|in)i',
                    'palm( os)?',
                    'phone',
                    'p(ixi|re)\/',
                    'plucker',
                    'pocket',
                    'psp',
                    'series(4|6)0',
                    'symbian',
                    'treo',
                    'up\.(browser|link)',
                    'vodafone',
                    'wap',
                    'windows ce',
                    'xda',
                    'xiino'
                ];
                
                $uaMobile = [
                    '1207', 
                    '6310', 
                    '6590', 
                    '3gso', 
                    '4thp', 
                    '50[1-6]i', 
                    '770s', 
                    '802s', 
                    'a wa', 
                    'abac|ac(er|oo|s\-)', 
                    'ai(ko|rn)', 
                    'al(av|ca|co)', 
                    'amoi', 
                    'an(ex|ny|yw)', 
                    'aptu', 
                    'ar(ch|go)', 
                    'as(te|us)', 
                    'attw', 
                    'au(di|\-m|r |s )', 
                    'avan', 
                    'be(ck|ll|nq)', 
                    'bi(lb|rd)', 
                    'bl(ac|az)', 
                    'br(e|v)w', 
                    'bumb', 
                    'bw\-(n|u)', 
                    'c55\/', 
                    'capi', 
                    'ccwa', 
                    'cdm\-', 
                    'cell', 
                    'chtm', 
                    'cldc', 
                    'cmd\-', 
                    'co(mp|nd)', 
                    'craw', 
                    'da(it|ll|ng)', 
                    'dbte', 
                    'dc\-s', 
                    'devi', 
                    'dica', 
                    'dmob', 
                    'do(c|p)o', 
                    'ds(12|\-d)', 
                    'el(49|ai)', 
                    'em(l2|ul)', 
                    'er(ic|k0)', 
                    'esl8', 
                    'ez([4-7]0|os|wa|ze)', 
                    'fetc', 
                    'fly(\-|_)', 
                    'g1 u', 
                    'g560', 
                    'gene', 
                    'gf\-5', 
                    'g\-mo', 
                    'go(\.w|od)', 
                    'gr(ad|un)', 
                    'haie', 
                    'hcit', 
                    'hd\-(m|p|t)', 
                    'hei\-', 
                    'hi(pt|ta)', 
                    'hp( i|ip)', 
                    'hs\-c', 
                    'ht(c(\-| |_|a|g|p|s|t)|tp)', 
                    'hu(aw|tc)', 
                    'i\-(20|go|ma)', 
                    'i230', 
                    'iac( |\-|\/)', 
                    'ibro', 
                    'idea', 
                    'ig01', 
                    'ikom', 
                    'im1k', 
                    'inno', 
                    'ipaq', 
                    'iris', 
                    'ja(t|v)a', 
                    'jbro', 
                    'jemu', 
                    'jigs', 
                    'kddi', 
                    'keji', 
                    'kgt( |\/)', 
                    'klon', 
                    'kpt ', 
                    'kwc\-', 
                    'kyo(c|k)', 
                    'le(no|xi)', 
                    'lg( g|\/(k|l|u)|50|54|\-[a-w])', 
                    'libw', 
                    'lynx', 
                    'm1\-w', 
                    'm3ga', 
                    'm50\/', 
                    'ma(te|ui|xo)', 
                    'mc(01|21|ca)', 
                    'm\-cr', 
                    'me(rc|ri)', 
                    'mi(o8|oa|ts)', 
                    'mmef', 
                    'mo(01|02|bi|de|do|t(\-| |o|v)|zz)', 
                    'mt(50|p1|v )', 
                    'mwbp', 
                    'mywa', 
                    'n10[0-2]', 
                    'n20[2-3]', 
                    'n30(0|2)', 
                    'n50(0|2|5)', 
                    'n7(0(0|1)|10)', 
                    'ne((c|m)\-|on|tf|wf|wg|wt)', 
                    'nok(6|i)', 
                    'nzph', 
                    'o2im', 
                    'op(ti|wv)', 
                    'oran', 
                    'owg1', 
                    'p800', 
                    'pan(a|d|t)', 
                    'pdxg', 
                    'pg(13|\-([1-8]|c))', 
                    'phil', 
                    'pire', 
                    'pl(ay|uc)', 
                    'pn\-2', 
                    'po(ck|rt|se)', 
                    'prox', 
                    'psio', 
                    'pt\-g', 
                    'qa\-a', 
                    'qc(07|12|21|32|60|\-[2-7]|i\-)', 
                    'qtek', 
                    'r380', 
                    'r600', 
                    'raks', 
                    'rim9', 
                    'ro(ve|zo)', 
                    's55\/', 
                    'sa(ge|ma|mm|ms|ny|va)', 
                    'sc(01|h\-|oo|p\-)', 
                    'sdk\/', 
                    'se(c(\-|0|1)|47|mc|nd|ri)', 
                    'sgh\-', 
                    'shar', 
                    'sie(\-|m)', 
                    'sk\-0', 
                    'sl(45|id)', 
                    'sm(al|ar|b3|it|t5)', 
                    'so(ft|ny)', 
                    'sp(01|h\-|v\-|v )', 
                    'sy(01|mb)', 
                    't2(18|50)', 
                    't6(00|10|18)', 
                    'ta(gt|lk)', 
                    'tcl\-', 
                    'tdg\-', 
                    'tel(i|m)', 
                    'tim\-', 
                    't\-mo', 
                    'to(pl|sh)', 
                    'ts(70|m\-|m3|m5)', 
                    'tx\-9', 
                    'up(\.b|g1|si)', 
                    'utst', 
                    'v400', 
                    'v750', 
                    'veri', 
                    'vi(rg|te)', 
                    'vk(40|5[0-3]|\-v)', 
                    'vm40', 
                    'voda', 
                    'vulc', 
                    'vx(52|53|60|61|70|80|81|83|85|98)', 
                    'w3c(\-| )', 
                    'webc', 
                    'whit', 
                    'wi(g |nc|nw)', 
                    'wmlb', 
                    'wonu', 
                    'x700', 
                    'yas\-', 
                    'your', 
                    'zeto', 
                    'zte\-'
                ];
                
                $isPhone = preg_match('/' . implode($uaPhone, '|') . '/i', $uaFull);
                $isMobile = preg_match('/' . implode($uaMobile, '|') . '/i', $uaStart);
                
                if($isPhone || $isMobile) {
          ?>
         <div class="col-md-12"> 
            <label for="address" class="control-label">click photo: <span class="small">(max size 2mb each file)</span></label> 			
            <input type='file' id="imgInp" name="images"  class="form-control" />
         </div>
         <?php } else { ?>
         <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
         <div class="col-md-4">
            <div id="my_camera" ></div>
            <br/>
            <input type=button value="Take Photo"class="form-control" style="background-color:#f2d69d;" onClick="take_snapshot()">
            <input type="hidden" name="images" class="image-tag form-control">
         </div>
         <div class="col-md-4">
               <div id="results" ></div>
            </div>  
         </div>
        <?php } ?>
        
      </div>
   </div>

</div>
<div class="form-group">
   <div class="col-sm-offset-4 col-sm-8">
      <input type="submit" name="submit" class="btn btn-success" style="color:white!important;" value="submit">
   </div>
</div>
</form>

<!--JQuery-->
 
 
<script language="JavaScript">
    Webcam.set({
        width: 200,
        height: 200,
        image_format: 'jpeg',
        jpeg_quality: 90
    });
  
    Webcam.attach( '#my_camera' );
  
    function take_snapshot() {
        Webcam.snap( function(data_uri) {
            $(".image-tag").val(data_uri);
            document.getElementById('results').innerHTML = '<img src="'+data_uri+'"/>';
        } );
    }
</script>
<script>
   $('#patient_state').select2();
   $( ".datepicker" ).datepicker({
   dateFormat: "yy-mm-dd", 
   changeYear: true,
   changeMonth: true,
   minDate: 0,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   });
   $( ".reg_datepicker" ).datepicker({
   dateFormat: "yy-mm-dd", 
   changeYear: true,
   changeMonth: true,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(registration_date, inst) 
    { 
     var appt_date=$(".datepicker").val();
     if(new Date(appt_date) < new Date(registration_date))
   	{ 
          alert("Registration Date must be less or equal then appontment date"); 
       $(".reg_datepicker").val('');
      }
      }
   });
   
   $('#regSubmit').click(function() {
       var contact_number=$('#register_contact_number').val();
     if(contact_number.length!=10){
      alert('Please enter 10 digit mobile number');
      $('#register_contact_number').focus();
      return false;
      
     }
   });
   
   $('.select_search').select2();
   
   $('#typep').change(function(){
      var persontype = $(this).val();
      if(persontype == 'visitor'){
          $(".custom-vik").removeClass("d-none");
      }else{
         $(".custom-vik").addClass("d-none");
      }
      if(persontype == 'vendor'){
          $(".custom-company").removeClass("d-none");
      }else{
         $(".custom-company").addClass("d-none");
      }
   })
</script>
<script>
  (function(){
    const $phone = $('#gate_contact_number');
    const $error = $('#phone_error');
    const $form  = $('#gateKeeperForm');

    // real-time feedback
    $phone.on('input', function() {
      const len = this.value.length;
      if (len === 10) {
        $phone.css('border', '1px solid #28a745');
        $error.text('');
      } else {
        $phone.css('border', '1px solid red');
        $error.text('Phone number must be exactly 10 digits');
      }
    });

    // block form submit if invalid
    $form.on('submit', function(e) {
      if ($phone.val().length !== 10) {
        e.preventDefault();
        $phone.focus();
        $error.text('Please enter a valid 10-digit phone number before submitting.');
      }
    });
  })();
</script>