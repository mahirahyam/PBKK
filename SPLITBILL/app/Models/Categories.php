<?php
namespace App\Models;

use DomainException;

trait Categories
{
    public const ICONS = ['Tag','🍜','🛒','🚌','🏠','📚','🎮','💡','🌐','🎟️','☕'];

    public static function seedCategories($db, int $group): void
    {
        foreach (['Makanan'=>'🍜','Belanja'=>'🛒','Transportasi'=>'🚌','Utilitas'=>'💡','Umum'=>'Tag'] as $name=>$icon) {
            $db->table('expense_categories')->insert(compact('name','icon') + ['group_id'=>$group]);
        }
    }

    public function categories(string $search): array
    {
        $query=$this->db->table('expense_categories c')
            ->select('c.*, COUNT(e.id) AS uses_count, COALESCE(SUM(e.amount),0) AS total')
            ->join('expenses e','e.category_id=c.id AND e.group_id=c.group_id','left')
            ->where('c.group_id',$this->group);
        if ($search!=='') $query->like('c.name',$search);
        return array_column($query->groupBy('c.id,c.name,c.group_id,c.icon,c.color')
            ->orderBy('c.name')->get()->getResultArray(),null,'id');
    }

    private function changeCategory(string $action, int $id, array $data): void
    {
        $this->allow($this->admin);
        $row=$this->scoped('expense_categories')->where('id',$id)->get()->getRowArray();
        if ($action!=='categoryCreate') $this->allow((bool)$row);
        if ($action==='categoryDelete') {
            if ($this->scoped('expenses')->where('category_id',$id)->countAllResults()) {
                throw new DomainException('Kategori masih dipakai transaksi dan tidak dapat dihapus.');
            }
            $this->scoped('expense_categories')->where('id',$id)->delete();
            $this->logEvent('menghapus kategori '.$row['name']);
            return;
        }
        $name=preg_replace('/\s+/u',' ',trim($data['name']??''));
        $icon=$data['icon']??'Tag';
        $color=$data['color']??'#5542cf';
        if (trim($name)==='' || mb_strlen($name)>80) throw new DomainException('Nama kategori wajib diisi, maksimal 80 karakter.');
        if (!in_array($icon,self::ICONS,true) || !preg_match('/^#[0-9a-f]{6}$/iD',$color)) throw new DomainException('Ikon atau warna tidak valid.');
        $create=$action==='categoryCreate';
        $same=$this->scoped('expense_categories')->where('name',$name);
        if (!$create) $same->where('id !=',$id);
        if ($same->countAllResults()) throw new DomainException('Nama kategori sudah digunakan di grup ini.');
        $values=compact('name','icon','color');
        if ($create) $this->db->table('expense_categories')->insert($values+['group_id'=>$this->group]);
        else $this->scoped('expense_categories')->where('id',$id)->update($values);
        $this->logEvent(($create?'menambah kategori ':'mengubah kategori '.$row['name'].' menjadi ').$name);
    }
}
