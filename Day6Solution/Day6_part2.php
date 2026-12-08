<?php
class NodeGrid {
    public $nodes = array();
    public GridNode $top_left;
    function __construct(){}
    function addNode(GridNode $node){
        $this->nodes[$node->ID] = $node;
        if (in_array($node->ID, [1,2,3])) {
            switch ($node->ID) {
                case 1:
                    $node->setXY(coord1[0], coord1[1]);
                    break;
                case 2:
                    $node->setXY(coord2[0], coord2[1]);
                    break;
                case 3:
                    $node->setXY(coord3[0], coord3[1]);
                    break;
            }
        }
    }
    function connectNodes($nodeID, $connections){
        $node = $this->nodes[$nodeID];
        $connect = array();
        foreach ($connections as $id){
            $connect[] = $this->nodes[$id];
        }
        $node->connect($connect);
    }
    function setTopLeft(int $id){
        if (!empty($top_left)) {
            return $top_left;
        }
        $this->top_left = $this->nodes[$id];
        $this->top_left->setAsTopLeft();
        return $this->top_left;
    }
    function structureGrid(){
        if (empty($this->top_left)) {
            return false;
        }
        $node = $this->top_left->right_node;
        while (!empty($node)) {
            $node->connectAllBelow(null, false);
            $node = $node->right_node;
        }
    }
    function findMiddle(){
        $node = $this->top_left;
        $rcount = 0;
        while (!empty($node)) {
            $rcount++;
            $node = $node->right_node;
        }
        $node = $this->top_left;
        $dcount = 0;
        while (!empty($node)) {
            $dcount++;
            $node = $node->down_node;
        }
        $node = $this->top_left;
        for ($i=1; $i < $rcount/2; $i++) { 
            $node = $node->right_node;
        }
        for ($j=1; $j < $dcount/2; $j++) { 
            $node = $node->down_node;
        }
    }
    function traverseGrid(int $xsteps, int $ysteps, int $start, string $xdirection, string $ydirection):GridNode|null{
        if (empty($this->nodes[$start])) {
            echo "Bad starting ID $start\n";
            return null;
        }
        $node = $this->nodes[$start];
        for ($i=0; $i < $xsteps; $i++) { 
            $node = $node->move($xdirection);
            if (empty($node)) {
                echo "Ran out of nodes after $i steps $xdirection\n";
                return null;
            }
        }
        for ($i=0; $i < $ysteps; $i++) { 
            $node = $node->move($ydirection);
            if (empty($node)) {
                echo "Ran out of nodes after $i steps $ydirection\n";
                return null;
            }
        }
        return $node;
    }
    function fillCoordinates(string $xdir, string $ydir){
        $start_node = $this->nodes[1];
        $next_node = $start_node->move($xdir);
        $node = $start_node;
        while (!empty($next_node)) {
            $next_node->setXY($node->x-1, $node->y);
            $node = $next_node;
            $next_node = $next_node->move($xdir);
            if (empty($next_node)) {
                echo "Move $ydir\n";
                if (($node = $start_node->move($ydir)) !== null){
                    $node->setXY($start_node->x, $start_node->y+1);
                    $start_node = $node;
                    $next_node = $node->move($xdir);
                }
            }
        }
    }
}

class GridNode {
    public array $unknown_connections;
    public int $connections;
    public int $ID;
    public int $x;
    public int $y;
    public GridNode|null $left_node = null;
    public GridNode|null $up_node = null;
    public GridNode|null $right_node = null;
    public GridNode|null $down_node = null;

    function __construct(int $id){
        $this->ID = $id;
    }
    function setXY(int $x, int $y){
        $this->x = $x;
        $this->y = $y;
        if ($this->ID === 2026) {
            echo "Node 2026 has coordinates x: $x, y: $y\n";
            exit;
        }
    }
    function connect($connections){
        $this->unknown_connections = $connections;
        $this->connections = count($connections);
    }
    function countUnknownConnections(){
        return count($this->unknown_connections);
    }
    function setAsTopLeft(){
        $this->down_node = array_pop($this->unknown_connections);
        $this->right_node = array_pop($this->unknown_connections);
        $this->right_node->setLeftNode($this);
        echo "Top left node is $this->ID with " . $this->right_node->ID . " on the right and " . $this->down_node->ID . " below\n";
        $this->down_node->connectAllBelow($this, false);
    }
    function connectAllBelow(GridNode|null $up_node, bool $right_edge){
        $this->up_node = $up_node;
        $this->unknown_connections = array_diff($this->unknown_connections, [$up_node]);
        if(($this->countUnknownConnections() === 2) || ($right_edge && $this->countUnknownConnections() === 1)) {
            foreach ($this->unknown_connections as $node){
                if ((!$right_edge && $node->countUnknownConnections() <= 3) || ($right_edge && $node->countUnknownConnections() <= 2)) {
                    if (empty($this->down_node) || !empty($node->left_node)){
                        $this->down_node = $node;
                    }
                }
            }
            $this->unknown_connections = array_diff($this->unknown_connections, [$this->down_node]);
        } elseif (($this->connections === 2 && $this->up_node === null)) {
            // This is the top right node
            $right_edge = true;
            $this->down_node = array_pop($this->unknown_connections);
        }
        if ($this->countUnknownConnections() === 1) {
            $this->right_node = array_pop($this->unknown_connections);
            $this->right_node->setLeftNode($this);
        }
        if (!empty($this->down_node)) {
            $this->down_node->connectAllBelow($this, $right_edge);
        }
    }
    function setLeftNode(GridNode $left_node){
        $this->left_node = $left_node;
        $this->unknown_connections = array_diff($this->unknown_connections, [$left_node]);
    }
    function move(string $direction){
        switch ($direction) {
            case 'up':
                return $this->up_node;
                break;
            case 'right':
                return $this->right_node;
                break;
            case 'down':
                return $this->down_node;
                break;
            case 'left':
                return $this->left_node;
                break;
            }
    }
    public function __toString(){return (string) $this->ID;}
}
$file = fopen(__DIR__ . '/Day6input.txt', 'r');

$connections = array();
// Define the cooridnates of the first 3 lights
define('coord1', array(47,30));
define('coord2', array(29,59));
define('coord3', array(56,35));

$grid = new NodeGrid();
while (($line = fgets($file)) !== false) {
    $line = explode('-', trim($line));
    $node = (int) $line[0];
    foreach (explode(',', $line[1]) as $node2){
        if (empty($connections[$node])) {
            $connections[$node] = array($node2);
            $grid_node = new GridNode($node);
            $grid->addNode($grid_node);
        }
        else {
            array_push($connections[$node], $node2);
        }
        if (empty($connections[$node2])) {
            $connections[$node2] = array($node);
            $grid_node = new GridNode($node2);
            $grid->addNode($grid_node);
        }
        else {
            array_push($connections[$node2], $node);
        }
    }
}
$top_left = 0;
foreach ($connections as $node => $connect) {
    $grid->connectNodes($node, $connect);
    if (count($connect) === 2 && $top_left === 0) {
        $top_left = $node;
    }
}
$grid->setTopLeft($top_left);
$grid->structureGrid();
/* $directions = array('up', 'down', 'left', 'right');
foreach ($directions as $xdirection) {
    foreach ($directions as $ydirection){
        $node = $grid->traverseGrid((coord3[0]-coord1[0]),(coord3[1]-coord1[1]) , 1, $xdirection, $ydirection);
        if (!empty($node) && $node->ID === 3) {
            echo "X-Direction: $xdirection\n"; //X-Direction: right
            echo "Y-Direction: $ydirection\n"; //Y-Direction: up
        }
    }
} */
$xdir = 'left';
$ydir = 'up';
$grid->fillCoordinates($xdir, $ydir);