<?php

namespace App\Utility;

class Utility{
    // clip is used to clip out the scalar values to specific range ecause exp(n) will causes exp overflow
    public function clip(float $value,float $min = -500 , float $max = 500): float{
        if($value < $min){
            return $min;
        }else if($value > $max){
            return $max;
        }else{
            return $value;
        }
    }

    // array_log is used to compute log in each element of a array
    public function array_log(array $x): array{
        $log_result = [];
        foreach($x as $key=>$value){
            if(is_array($value)){
                $log_result[$key] = array_log($value);
            }else{
                // TODO: Handle log(0) = -INF
                $log_result[$key] = log($value);
            }
        }
        return $log_result;
    }

    public function log_clip(int|float $x){
        //TODO: Handle log(0) using eps
    }

    public function shape(array $value){
        // TODO: Shape of the array
    }
}

?>