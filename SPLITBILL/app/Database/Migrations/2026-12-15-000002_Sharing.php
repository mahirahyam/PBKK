<?php
namespace App\Database\Migrations;

class Sharing extends \CodeIgniter\Database\Migration
{
    public function up()
    {
        foreach ([
            "ALTER TABLE users ADD last_group INT, ADD avatar MEDIUMTEXT",
            "ALTER TABLE expense_groups ADD archived TINYINT DEFAULT 0, ADD icon VARCHAR(20) DEFAULT 'Grup', ADD color VARCHAR(7) DEFAULT '#5542cf'",
            "ALTER TABLE group_members ADD active TINYINT DEFAULT 1, ADD seen INT DEFAULT 0",
            "ALTER TABLE expenses ADD mode VARCHAR(12) DEFAULT 'equal', ADD breakdown TEXT",
            "CREATE TABLE activity(id INT AUTO_INCREMENT PRIMARY KEY, group_id INT, actor INT, message VARCHAR(500), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(group_id,id))",
            "CREATE TABLE payments(id INT AUTO_INCREMENT PRIMARY KEY,group_id INT,sender INT,receiver INT,amount BIGINT,method VARCHAR(30), paid DATE,note VARCHAR(240),proof MEDIUMTEXT,status VARCHAR(20),reason VARCHAR(240), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(group_id,id))",
            "ALTER TABLE expense_shares ADD payment_id INT, ADD INDEX(payment_id)",
            "INSERT INTO payments(id,group_id,sender,receiver,amount,method,paid,status)
             SELECT l.id,e.group_id,s.member_id,e.paid_by,s.amount,'Manual',DATE(l.submitted_at),l.status FROM settlements l JOIN expense_shares s ON s.id=l.share_id JOIN expenses e ON e.id=s.expense_id",
            "UPDATE expense_shares s JOIN settlements l ON l.share_id=s.id SET s.payment_id=l.id",
        ] as $sql) $this->db->query($sql);
    }
    public function down()
    {
        throw new \RuntimeException('Pulihkan cadangan untuk kembali ke skema lama tanpa kehilangan pembayaran.');
    }
}