<?php
namespace App\Database\Migrations;

class CloudSessions extends \CodeIgniter\Database\Migration
{
    public function up()
    {
        $this->db->query('CREATE TABLE splitbill_sessions (
            id VARCHAR(128) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
            ip_address VARCHAR(45) NOT NULL,
            timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
            data BLOB NOT NULL,
            INDEX session_expiry (timestamp)
        ) ENGINE=InnoDB');
    }

    public function down()
    {
        $this->forge->dropTable('splitbill_sessions', true);
    }
}
