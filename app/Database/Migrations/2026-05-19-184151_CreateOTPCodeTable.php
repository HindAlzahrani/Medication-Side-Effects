<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOTPCodeTable extends Migration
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
            'otp_code' => [
                'type'          => 'VARCHAR',
                'constraint'    => '6',
            ],
            'created_at timestamp default current_timestamp'
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('otp_sent');
    }

    public function down()
    {
        $this->forge->dropTable('otp_sent');
    }
}
