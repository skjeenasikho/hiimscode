<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading highlighted_tab" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#allMedicine" aria-expanded="true" aria-controls="collapseOne">
                        <i class="more-less fa fa-plus"></i>
                         Medicine History
                    </a>
                </h4>
            </div>
            <div id="allMedicine" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Medicine</th><th>Quantity</th><th>Date</th></tr>
						<?php
			             $patientMedHistory = $this->CI->Medicine_model->getPatientMedicine($appointment['uhid']);
			             if(!empty($patientMedHistory)){
						    foreach($patientMedHistory as $value){ ?>
                                <tr>
                                   <td><?= $value->medicine_name ?></td>
                                   <td><?= $value->total_quantity ?></td>
                                   <td><?= date('Y-m-d h:i A', strtotime($value->created_at)); ?></td>
                                </tr>
						 <?php }  
						  } 
						 ?>
				      </table>
				   </div>
				 </div>
                </div>
            </div>
        </div>
	</div>
</div>	