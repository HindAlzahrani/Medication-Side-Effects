<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePatientInfoTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'urn' => [
                'type'          => 'VARCHAR',
                'constraint'    => '7',
            ],
            'mobile_no' => [
                'type'          => 'VARCHAR',
                'constraint'    => '10'
            ],
            'created_at timestamp default current_timestamp'
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('patient_info');
    }

    public function down()
    {
        $this->forge->dropTable('patient_info');
    }
}
