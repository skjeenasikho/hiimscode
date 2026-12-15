<div class="dashboard-container">
    <div class="patient-badge" style='  display: inline-block;
  background-color: #e5e7eb;
  padding: 6px 14px;
  border-radius: 20px;
  font-size: 13px;
  color: #374151;
  margin-bottom: 20px;'>
      <span><?= ($name->patient)?  "<strong>Patient: </strong>{$name->patient}": ''?>
            (<?= $_GET['uid'] ?>)</span>
    </div>
    <div class="patientDetails" style="display: block ruby;">
      <div class="p-fieldset">
        <fieldset class='m-0 p-0' style="border-radius: 0; border-bottom: 0;">
            <div class="p-fieldset-content">
                <nav class="nav nav-pills nav-justified walletTabs">
                  <a class="nav-link cursor-pointer <?= (!isset($_GET['aria-page']) || $_GET['aria-page'] == 'wallet'  )? 'active': '' ?>" aria-page="wallet" >Wallet</a>
                  <a class="nav-link cursor-pointer <?= ($_GET['aria-page'] == 'swdeshi-health-card'  )? 'active': '' ?>" aria-page="swdeshi-health-card"  >Swadeshi Health Card</a>
                </nav>
            </div>
          </fieldset>
      </div>
    </div>
    <?php 

      if($_GET['aria-page'] == 'swdeshi-health-card' ){
          $this->load->view('arogya/arogyaPoints');   
      }else{
        $this->load->view('wallet/lists/package');

        if(isset($release) && $release ){
          $this->load->view('wallet/lists/releaseAmount');
        }

        if(isset($refundList) && $refundList ){
          $this->load->view('wallet/lists/refund');
        }
        
        if( $installment ){
          $this->load->view('wallet/lists/installment',['installment' => $installment ] );
        } 
        $this->load->view('wallet/lists/medicineHistory' );  
      }  
    ?>
</div>


<script>
    $(document).on('click','.editRefundStatus', function(){
        let refundid = $(this).attr('refundid');
        $.ajax({
            url:`<?= base_url('wallet/refundSingleDetails') ?>`,
            method:'GET',
            data: {id: refundid, account:'yes'},
            error:(error) => console.log( error ),
            success: (result) => {

                $('#exampleModalCenter').find('.modal-body').html(result);
                $('#exampleModalCenter').modal('show');
            }
        })
    })

    $(document).on('click', '.walletTabs a', function(){
      let url = new URL(window.location.href);
      let active = $(this).attr('aria-page');
      let params  = url.searchParams;
      if(active != params.get('aria-page') ){
        params.delete('aria-page');
        params.set('aria-page', active)
        window.location.href = url.href;
      }

    })

</script>

