<?php

namespace App\ErrorFunction;

class ErrorFunction{
    // TODO: BinaryCrossEntropy (Cost and Loss)
    public function BinaryCrossEntropy(array|float $y,array|float $y_hat){
        // Loss(y,y_hat) = -(y * log(y_hat) + (1 - y) * log(1 - y_hat))
    }

    public function Cost(){}
}