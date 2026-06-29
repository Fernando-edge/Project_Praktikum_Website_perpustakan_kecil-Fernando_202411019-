<?php

require_once 'StackNode.php';

class BookStack
{
    private $top = null;

    public function push($data)
    {
        $node = new StackNode($data);

        $node->next = $this->top;

        $this->top = $node;
    }

    public function getTop()
    {
        return $this->top;
    }
}