<table class="table table-bordered">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Chandan Lab Id</th>
      <th scope="col">Name</th>
      <th scope="col">State</th>
      <th scope="col">City</th>
      <th scope="col">Address</th>
      <th scope="col">Active</th>
      <th scope="col" width='300px'>CRM Branch</th>
    </tr>
  </thead>
  <tbody>
    <?php 
        if($list){
            foreach($list as $key => $value){ 
                ?>
                <tr>
                    <td><?= ($key + 1) ?></td>
                    <td><?= $value->ClientId ?></td>
                    <td><?= $value->ClientName ?></td>
                    <td><?= $value->StateName ?></td>
                    <td><?= $value->CityName ?></td>
                    <td><?= $value->Address ?></td>
                    <td><?= $value->isActive ?></td>
                    <td>
                        <div class="d-flex">
                            <input type='hidden' value='<?= $value->ClientId ?>' name='clientId' />
                            <select class='chandanBranchWithJs'>
                                <option value=''>--Select--</option>
                                <?php 
                                    if($branch){
                                        foreach($branch as $branchValue){
                                            $selected = ($branchValue['id'] == $value->branch_id)?'selected': '';
                                            echo "<option {$selected} value='{$branchValue['id']}'>{$branchValue['name']}</option>";
                                        }
                                    }
                                ?>
                            </select>
                            <div class='alert-success ml-2 cursor-pointer mapedLabWithBranch'>
                                <i class="fa fa-check fa-lg p-2" aria-hidden="true"></i>
                            </div>
                        </div>
                    </td>
                </tr>    
    <?php   }
        }
    ?>
  </tbody>
</table>
<?php section('script') ?>
    <script>
        $('.chandanBranchWithJs').select2();

        $(document).on('click', '.mapedLabWithBranch', function (e) {
            e.preventDefault();
            let td    = $(this).closest('td');
            let client_id = td.find('input[name=clientId]').val();
            let branch_id = td.find('.chandanBranchWithJs').val();
            if (!branch_id) {
                Swal.fire('Branch missing. Please select the branch.');
                return;
            }
            Swal.fire({
                title: "Do you want to save the changes?",
                showCancelButton: true,
                confirmButtonText: "Save",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `<?= base_url('diagnosticServices/mapChandanWithBranch') ?>`,
                        type: 'POST',
                        data: {
                            client_id: client_id,
                            branch_id: branch_id
                        },
                        beforeSend: function () {
                            $('.mapedLabWithBranch').prop('disabled', true);
                        },
                        success: function (res) {
                            Swal.fire("Branch Mapped Successfully");
                        },
                        complete: function () {
                            $('.mapedLabWithBranch').prop('disabled', false);
                        }
                    });
                }
            });
        });
    </script>
<?php end_section() ?>