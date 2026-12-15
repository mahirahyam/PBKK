<?php
namespace App\Database\Migrations;

class Splitbill extends \CodeIgniter\Database\Migration
{
    private const TABLES = [
        'users' => 'name VARCHAR(80), email VARCHAR(190) UNIQUE, password_hash VARCHAR(255)',
        'expense_groups' => 'name VARCHAR(80), invite_code VARCHAR(16) UNIQUE, created_by INT, FOREIGN KEY(created_by) REFERENCES users(id)',
        'group_members' => "group_id INT, user_id INT, role ENUM('admin','user') NOT NULL, UNIQUE(group_id,user_id), FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(group_id) REFERENCES expense_groups(id)",
        'expense_categories' => 'group_id INT, name VARCHAR(80), UNIQUE(group_id,name), FOREIGN KEY(group_id) REFERENCES expense_groups(id)',
        'expenses' => 'group_id INT, category_id INT, paid_by INT, created_by INT, title VARCHAR(80), amount BIGINT, expense_date DATE, FOREIGN KEY(group_id) REFERENCES expense_groups(id), FOREIGN KEY(category_id) REFERENCES expense_categories(id), FOREIGN KEY(paid_by) REFERENCES group_members(id), FOREIGN KEY(created_by) REFERENCES group_members(id)',
        'expense_shares' => 'expense_id INT, member_id INT, amount BIGINT, status VARCHAR(16), UNIQUE(expense_id,member_id), FOREIGN KEY(expense_id) REFERENCES expenses(id) ON DELETE CASCADE, FOREIGN KEY(member_id) REFERENCES group_members(id)',
        'settlements' => 'share_id INT UNIQUE, submitted_at DATETIME, verified_by INT, verified_at DATETIME, status VARCHAR(16), FOREIGN KEY(share_id) REFERENCES expense_shares(id), FOREIGN KEY(verified_by) REFERENCES group_members(id)',
    ];

    public function up()
    {
        $id = 'INT AUTO_INCREMENT PRIMARY KEY';
        foreach (self::TABLES as $table => $columns) {
            $this->db->query("CREATE TABLE $table (id $id, $columns)");
        }
    }

    public function down()
    {
        foreach (array_reverse(array_keys(self::TABLES)) as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}