<?php
class Robot{
    public int $x;
    public int $y;
    public array $board;

    function __construct(int $x, int $y, array $board) {
        $this->x = $x;
        $this->y = $y;
        $this->board = $board;
    }
    /**
     * Moves the bot $x steps in x- and $y steps in y-direction, if able
     */
    function move($x, $y) {
        if (!empty($this->board[$this->x + $x][$this->y + $y]) && $this->board[$this->x + $x][$this->y + $y] !== '#') {
            $this->x += $x;
            $this->y += $y;  
            return true; 
        }
        return false;
    }
    /**
     * Moves the bot to the specified coordinates, if able
     */
    function moveTo($x, $y){
        if (!empty($this->board[$x][$y]) && $this->board[$x][$y] !== '#') {
            $this->x = $x;
            $this->y = $y;  
            return true; 
        }
        return false;
    }
    function isSave(){
        return ($this->board[$this->x][$this->y] === 'S');
    }
    function distanceToS(){
        if ($this->isSave) {
            return 0;
        }
        else {
            return $this->board[$this->x][$this->y];
        }
    }
    function getPosition(){
        return [$this->x, $this->y];
    }
    function __toString():string{
        return "x: $this->x, y: $this->y";
    }
}