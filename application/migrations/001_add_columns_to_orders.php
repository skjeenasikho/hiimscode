<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_columns_to_orders extends CI_Migration {

    public function up()
    {
        $this->dbforge->add_column('orders', [
            'api_source' => [
                'type' => "ENUM('S2H','H2S')",
                'null' => TRUE,
                'default' => NULL,
                'after' => 'razarpay_receipt',
            ],
        ]);

        $this->dbforge->add_column('orders', [
            'sf_order_id' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => TRUE,
                'after' => 'api_source',
            ],
        ]);

        $this->dbforge->add_column('orders', [
            'saleforce_crone' => [
                'type' => "ENUM('yes','no')",
                'default' => 'no',
                'null' => FALSE,
                'after' => 'sf_order_id',
            ]
        ]);
    }

    public function down()
    {
        $this->dbforge->drop_column('orders', 'api_source');
        $this->dbforge->drop_column('orders', 'sf_order_id');
        $this->dbforge->drop_column('orders', 'saleforce_crone');
    }
}

