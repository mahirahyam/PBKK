<?php
namespace App\Database\Migrations;

class Categories extends \CodeIgniter\Database\Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE expense_categories
            ADD icon VARCHAR(16) NOT NULL DEFAULT 'Tag',
            ADD color CHAR(7) NOT NULL DEFAULT '#5542cf'");
        $this->db->query("INSERT INTO expense_categories (group_id,name)
            SELECT g.id,'Umum' FROM expense_groups g
            WHERE NOT EXISTS (SELECT 1 FROM expense_categories c WHERE c.group_id=g.id)");
    }

    public function down()
    {
        $this->db->query('ALTER TABLE expense_categories DROP COLUMN icon, DROP COLUMN color');
    }
}
