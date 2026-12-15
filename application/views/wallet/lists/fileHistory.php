
<style>
    div:where(.swal2-container) button:where(.swal2-styled) {
        margin: .3125em;
        padding: .500em 1.1em !important;
        transition: box-shadow .1s;
        box-shadow: 0 0 0 3px rgba(0, 0, 0, 0);
        font-weight: 500;
    }

    .swal2-popup .swal2-styled.swal2-confirm {
        background-color: #4d5cf2 !important;
        font-size: 14px;
        color: white !important;
    }
    div:where(.swal2-container) button:where(.swal2-styled).swal2-cancel {
        border: 0;
        border-radius: .25em;
        background: initial;
        background-color: #6e7881;
        color: #fff !important;
        font-size: 14px;
    }
</style>

<div class="card">
    <div class="card-body">
        <h5>Patient Documents</h5>
        <table id="patient-wallent-package" class="table activate-select dt-responsive ">
            <thead>
                <tr>
                    <th>#</th>
                    <th>uhid</th>
                    <th>File</th>
                    <th>Uploded</th>
                    <th>SmitFit Response</th>
                    <!-- <th>Action</th> -->
                </tr>
            </thead>
            <tbody>
                <?php 
                    if( $fileHistory ){

                        foreach($fileHistory as $key => $value){ 
                            ?>
                            <tr>
                                <td><?= "#{$value->id}" ?></td>
                                <td><?= "{$value->uhid}"; ?></td>
                                <td><?= "<a href='".base_url($value->file)."' target='_blank' >View</a>" ?></td>
                                <td><?= date('d-m-Y', strtotime($value->created_at)) ?></td>
                                <td><?= (strlen($value->bodyResponse) > 60 )?'Success': 'Failed' ?></td>
                                <!-- <td><a recordid='' href="javascript:;" class="action-icon deleteRecord"><i class="fa fa-trash" aria-hidden="true"></i></a></td> -->
                            </tr>
                <?php   }
                    }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    $(document).on('click', '.deleteRecord', function(){
        var id = $(this).attr('recordid');
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if(result.isConfirmed) {
            $.ajax({
                url: "<?= base_url('wallet/destoryPatientHistoryReport') ?>",
                method: 'GET',
                data: {id: id},
                error:(error) => console.log(error),
                success: (result) => {
                    location.reload();
                }
            })   
            }
        });
    })
    
</script>