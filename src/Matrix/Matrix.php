<?php

namespace App\Matrix;

readonly class Matrix{
    public int $rows;
    public int $cols;

    public function __construct(public array $matrix){
        // check if the array is empty and check if the columns of array is empty or not
        if(empty($matrix) || empty($matrix[0])){
            throw new InvalidArgumentException("Expected arrays with values but given empty array.");
        }

        // Find the value of rows and col of matrix
        $this->rows = count($matrix);
        $this->cols = count($matrix[0]);

        // Check each rows must have the same number of columns
        foreach($matrix as $rows){
            if(count($rows) !== $this->cols){
                throw new InvalidArgumentException("All rows must have same number of columns.");
            }
        }
    }

    public function multiplication(Matrix $other): self{
        // check if the cols of array A is equal to rows of array B
        if($this->cols !== $other->rows){
            throw new InvalidArgumentException("Matrix of A column is must equal to Matrix of Row B");
        }

        $result = [];

        // Loop through the array and compute multiplication
        for($i = 0; $i < $this->rows; $i++){
            for($j = 0; $j < $other->cols; $j++){
                $sum = 0;
                for($k = 0; $k < $this->cols; $k++){
                    $sum += $this->matrix[$i][$k] * $other->matrix[$k][$j];
                }
                $result[$i][$j] = $sum;
            }
        }

        return new self($result);
    }

    // Shape is used to view the shape of the matrix
    public function Shape(): String{
        return  ("(" . $this->rows . "," . $this->cols . ")" );
    }

    // Add is used to perform matrix Addition
    public function Add(Matrix $other): self{
        // check if the both matrix has in same shape or dimension
        if($this->rows !== $other->rows || $this->cols !== $other->cols){
            throw new InvalidArgumentException("Expected: Both matrix has the exact same dimenesion or shape");
        }        

        $result = [];

        // loop through an matrix
        for($i = 0; $i < $this->rows; $i++){
            for($j = 0; $j < $other->cols; $j++){
                $result[$i][$j] = $this->matrix[$i][$j] + $other->matrix[$i][$j]; 
            }
        }
        return new self($result);
    }

    // Matrix Subtraction (3,3)(2,3)
    public function Sub(Matrix $other): self{
        if($this->rows !== $other->rows || $this->cols !== $other->cols){
            throw new InvalidArgumentException("Matrix should be in same Dimenesions.");
        }

        $result = [];

        for($i = 0; $i < $this->rows; $i++){
            for($j = 0; $j < $other->cols; $j++){
                $result[$i][$j] = $this->matrix[$i][$j] + $other->matrix[$i][$j];
            }
        }

        return new self($result);
    }

    // Matrix Transpose
    public function Transpose(array $x,array $y){}

    // Broadcasting
    public function Broadcast(){}
}
?>

<!-- 
Example: 
$a = new Matrix(
[
    [1,2],
    [3,4]
]);
$b = new Matrix(
[
    [5,6],
    [7,8]
]);
$res = $a->multiplication($b);
 -->