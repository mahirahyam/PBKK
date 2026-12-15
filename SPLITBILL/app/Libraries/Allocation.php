<?php
namespace App\Libraries;
use DomainException;

final class Allocation
{
    public static function calculate(int $total,array $ids,array $data): array
    {
        $ids=array_unique($ids);
        sort($ids,SORT_NUMERIC);
        $mode=$data['mode']??'equal';
        $parts=Split::amounts($total,$ids);
        if ($mode==='equal') return [$parts,[]];
        if (!in_array($mode,['custom','percent','item'],true)) throw new DomainException('Metode tidak dikenal.');
        $values=[];
        $left=$total;
        foreach ($ids as $id) {
            $v=filter_var($data['value'][$id]??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>$mode==='percent'?100:$total]]);
            if (!$v) throw new DomainException('Isi bagian tiap peserta dengan bilangan bulat positif.');
            $item=$mode==='item'?trim($data['item'][$id]??''):'';
            if ($mode==='item' && (!$item || mb_strlen($item)>80)) throw new DomainException('Isi pesanan tiap peserta.');
            $values[$id]=compact('v','item');
            $parts[$id]=$mode==='percent'?intdiv($total*$v,100):$v;
            $left-=$parts[$id];
        }
        if ($mode==='percent') {
            if (array_sum(array_column($values,'v'))!==100) throw new DomainException('Total harus 100%.');
            foreach ($ids as $id) if ($left-->0) ++$parts[$id];
        }
        if (min($parts)<1 || array_sum($parts)!==$total) throw new DomainException('Total bagian harus sama dengan nominal dan minimal Rp1 per peserta.');
        return [$parts,$values];
    }
}