<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_permission_date_to_users extends CI_Migration {

    public function up()
    {
        $fields = array(
            'permission_date' => array(
                'type' => 'DATE',
                'null' => TRUE,
                'after' => 'previous_entry_permission'  // Make sure 'previous_entry_permission' exists
            )
        );

        $this->dbforge->add_column('users', $fields);
    }

    public function down()
    {
        $this->dbforge->drop_column('users', 'permission_date');
    }
}
