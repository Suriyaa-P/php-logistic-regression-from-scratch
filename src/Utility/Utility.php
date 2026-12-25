<?php

namespace App\Utility;

class Utility{
    // Clip is used to clip out the scalar values to specific range
    public function clip(float $value,float $min = -500 , float $max = 500){
        if($value < $min){
            return $min;
        }else if($value > $max){
            return $max;
        }else{
            return $value;
        }
    }
}

?>