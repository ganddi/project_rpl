<?php

namespace App\Helpers;

class SortHelper
{
    public static function quickSort($arr)
    {
        if(count($arr) < 2){
            return $arr;
        }

        $pivot = $arr[0];
        $left = [];
        $right = [];

        for($i = 1; $i < count($arr); $i++){
            if($arr[$i] <= $pivot){
                $left[] = $arr[$i];
            } else {
                $right[] = $arr[$i];
            }
        }

        return array_merge(self::quickSort($left), [$pivot], self::quickSort($right));
    }

    public static function quickSortDesc($arr)
    {
        $sorted = self::quickSort($arr);
        return array_reverse($sorted); // ubah dari ASC → DESC
    }
}
