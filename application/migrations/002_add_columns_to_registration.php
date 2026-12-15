<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_columns_to_registration extends CI_Migration {

    public function up()
    {
        // Add columns to the registration table
        $fields = array(
            'fileCharges' => array(
                'type' => 'ENUM',
                'constraint' => array('yes', 'no'),
                'null' => TRUE,
                'default' => NULL,
                'after' => 'gst_number'
            ),
            'saleforce_registrationid' => array(
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => TRUE,
                'default' => NULL,
                'after' => 'fileCharges'
            ),
            'api_source' => array(
                'type' => 'ENUM',
                'constraint' => array('S2H', 'H2S'),
                'null' => TRUE,
                'default' => NULL,
                'after' => 'saleforce_registrationid'
            ),
            'saleforce_crone' => array(
                'type' => 'ENUM',
                'constraint' => array('yes', 'no'),
                'null' => TRUE,
                'default' => 'no',
                'after' => 'api_source'
            ),
        );

        $this->dbforge->add_column('registration', $fields);
    }

    public function down()
    {
        // Drop the columns from the registration table if the migration is rolled back
        $this->dbforge->drop_column('registration', 'fileCharges');
        $this->dbforge->drop_column('registration', 'saleforce_registrationid');
        $this->dbforge->drop_column('registration', 'api_source');
        $this->dbforge->drop_column('registration', 'saleforce_crone');
    }
}
