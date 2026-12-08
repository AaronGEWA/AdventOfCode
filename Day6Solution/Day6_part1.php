<?php
class NodeGrid {
    public $nodes = array();
    public GridNode $top_left;
    function __construct(){}
    function addNode(GridNode $node){
        $this->nodes[$node->ID] = $node;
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
        echo "Counted $rcount nodes horizontally\n";
        $node = $this->top_left;
        $dcount = 0;
        while (!empty($node)) {
            $dcount++;
            $node = $node->down_node;
        }
        echo "Counted $dcount nodes vertically\n";
        $node = $this->top_left;
        for ($i=1; $i < $rcount/2; $i++) { 
            $node = $node->right_node;
        }
        for ($j=1; $j < $dcount/2; $j++) { 
            $node = $node->down_node;
        }
        echo "Center Node: $node\n";
    }
}

class GridNode {
    public array $unknown_connections;
    public int $connections;
    public int $ID;
    public GridNode|null $left_node = null;
    public GridNode|null $up_node = null;
    public GridNode|null $right_node = null;
    public GridNode|null $down_node = null;

    function __construct(int $id){
        $this->ID = $id;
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
            echo "Node $this on the right edge connected down to $this->down_node\n";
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
    public function __toString(){return (string) $this->ID;}
}
$file = fopen(__DIR__ . '/Day6example.txt', 'r');

$connections = array();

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
$grid->findMiddle();
