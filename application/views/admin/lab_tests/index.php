<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Lab Tests'); ?></h5>

<!-- Action -->
<div><?php if ($userGroup == 1) { ?>
    <div class="float_left padding_10">
        <a href="<?php echo site_url('admin/lab_tests/save'); ?>" class="btn btn-success">Add Test</a>
    </div>
  <?php } ?>
    <?php echo form_open_multipart('admin/lab_tests/search/', array("class"=>"form-horizontal")); ?>
    <?php
      $branchId = $this->session->userdata('login_branch'); 
      if ($branchId == 0) {
    ?>
    <div class="float_right padding_10">
        <?php
           $this->CI->load->model('Branch_model');
           $dataArrBranch = $this->CI->Branch_model->get_all_branch();
        ?>
       <?php /* <select name="branch_id" id="search_branch_id" class="form-control select_search"> 
            <option value="">--Select Branch--</option> 
            <?php foreach($dataArrBranch as $b): ?> 
                <option value="<?= $b['id'] ?>" 
                    <?php if ($this->input->post('branch_id') == $b['id']) echo "selected"; ?>>
                    <?= $b['name'] ?>
                </option> 
            <?php endforeach; ?>
        </select> */?>
    </div>
    <?php } else { ?>
        <input type="hidden" name="branch_id" id="search_branch_id" value="<?php echo $branchId; ?>">
    <?php } ?>
    <?php echo form_close(); ?>   
</div>
<!-- End of Action -->

<div style="clear:both;"></div>    

<!-- Data display of Lab Tests -->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
        <!-- <th>Branch</th> -->
		<th>#</th>
        <th>Test Name</th>
        <th>Description</th>
        <th>Fee</th>
        <th>Status</th>
        <th>Created At</th>
        <th>Actions</th>
    </tr>
</thead>
<tbody>     
    <?php 
	$sr = 1;
	foreach($tests as $t): ?>
    <tr>
        <!-- <td>
            <?php
              // $this->CI->load->model('Branch_model');
              // $dataArr = $this->CI->Branch_model->get_branch($t->branch_id ?? 0);
              // echo $dataArr ? $dataArr['name'] : 'N/A';
            ?>
        </td> -->
		<td><?php echo $sr; ?></td>
        <td><?php echo $t->test_name; ?></td>
        <td><?php echo $t->test_description; ?></td>
        <td>₹ <?php echo number_format($t->test_fee,2); ?></td>
        <td><?php echo ucfirst($t->status ?? 'active'); ?></td>
        <td><?php echo date("d-m-Y h:i A", strtotime($t->created_at)); ?></td>
        <td><?php if ($userGroup == 1) { ?>
            <a href="<?php echo site_url('admin/lab_tests/save/'.$t->id); ?>" class="action-icon"> 
                <i class="zmdi zmdi-edit"></i>
            </a>
            <?php } ?>
        </td>
    </tr>
    <?php 
	$sr++;
	endforeach;
	?>
</tbody> 
</table>
<!-- End of Data display of Lab Tests --> 

<script>
$('.select_search').select2();

$('#search_branch_id').on('select2:select', function (e) {
    this.form.submit();
});
</script>
