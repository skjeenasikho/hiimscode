<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_notifications_table extends CI_Migration {

    public function up()
    {
        $this->dbforge->add_field([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            'role_id' => [
                'type' => 'TEXT',
                'null' => FALSE
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => FALSE
            ],
            'message' => [
                'type' => 'TEXT',
                'null' => FALSE
            ],
            'start_date' => [
                'type' => 'DATE',
                'null' => TRUE
            ],
            'end_date' => [
                'type' => 'DATE',
                'null' => TRUE
            ],
            'status' => [
                'type' => 'ENUM("active","inactive")',
                'default' => 'inactive'
            ],
            // Leave timestamps for now
            'created_at' => [
                'type' => 'DATETIME',
                'null' => TRUE
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => TRUE
            ],
        ]);

       $this->dbforge->add_key('id', TRUE);
       $this->dbforge->create_table('notifications');

        // Set default for created_at via ALTER TABLE
       $this->db->query("ALTER TABLE `notifications` MODIFY `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;");
       $this->db->query("ALTER TABLE `notifications` MODIFY `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;");
    }

    public function down()
    {
        $this->dbforge->drop_table('notifications');
    }
}
