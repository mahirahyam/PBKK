<?php
namespace App\Libraries;

final class Split
{
    public static function amounts(int $total, array $ids): array
    {
        $ids = array_unique($ids);
        sort($ids, SORT_NUMERIC);
        $n = count($ids);
        if (!$n || $total < $n) {
            throw new \DomainException('Pilih anggota dan sisihkan minimal Rp1 per orang.');
        }
        $parts = [];
        foreach ($ids as $i => $id) {
            $parts[$id] = intdiv($total, $n) + (int) ($i < $total % $n);
        }
        return $parts;
    }
}