<?php

require_once 'QueueNode.php';

class BookQueue
{
    private $front = null;
    private $rear = null;

    public function enqueue($data)
    {
        $newNode = new QueueNode($data);

        if ($this->rear == null) {
            $this->front = $newNode;
            $this->rear = $newNode;
            return;
        }

        $this->rear->next = $newNode;
        $this->rear = $newNode;
    }

    public function getFront()
    {
        return $this->front;
    }

    public function isFront($id)
    {
        if ($this->front == null) {
            return false;
        }

        return $this->front->data['id_peminjaman'] == $id;
    }
}