<?php

namespace App\ActivationFunction; 
use App\Utility\Utility;

class ActivationFunction{
    // Initialize a Utility instance
    public function __construct(private Utility $utility = new Utility()){ }

    // Sigmoid Function used for Prediction
    public function sigmoid(float|array $z): float|array {
        if(is_float($z) or is_int($z)){
            $z = $this->utility->clip($z);
            return (float)1 / (1 + exp(-$z));
        }else{
            return $this->sigmoid_array($z);
        }
    }

    // sigmoid_array is used to compute sigmoid over arrays
    public function sigmoid_array(array $x): array {
        $res = [];
        foreach($x as $key=>$value){
            if(is_array($value)){
                $res[] = sigmoid_array($value);
            }else{
                $clip = $this->utility->clip($value);
                $res[] = (float)(1 / (1 + exp(-$clip)));
            }
        }

        return $res;
    }
}

?>