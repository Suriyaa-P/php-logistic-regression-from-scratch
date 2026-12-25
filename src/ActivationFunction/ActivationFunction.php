<?php

namespace App\ActivationFunction; 
use App\Utility\Utility;

class ActivationFunction{
    // Initialize a Utility instance
    public function __construct(private Utility $utility = new Utility()){ }

    // Sigmoid Function used for Prediction
    public function sigmoid(float|array $z){
        // TODO: clip for array
        if(is_float($z) or is_int($z)){
            $z = $this->utility->clip($z);
            return (float)1 / (1 + exp(-$z));
        }
    }
}

?>