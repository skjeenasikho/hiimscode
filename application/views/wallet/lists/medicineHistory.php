<div class="card" style="border: 1px solid #d1d5db;
  margin: 20px 0;
  background: #fff; margin-bottom: 50px; ">
    <div class="card-body">
        <h6 class="m-0">Order History</h6>
        <div class="selected-body-order"></div>
        <?php 
            $headers = [
                ['name' => ''],
                ['name' => 'Order#'],
                ['name' => 'Sell Type'],
                ['name' => 'Wallet Id'],
                ['name' => 'Payment Status'],
                ['name' => 'Order₹'],
                ['name' => 'Pay₹'],
                ['name' => 'Discount'],
                ['name' => 'Outstanding Method'],
                ['name' => 'Outstanding₹'],
                ['name' => 'Transactions'],
                ['name' => 'Purchase Date'],
            ];
            echo renderDatatable(['headers' => $headers, 'id' => 'patient-wallet-medicine', 'class' => 'patient-wallet-medicine','skalton' => [6, 7] ]);
        ?>
    </div>
</div>