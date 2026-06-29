<?php

require_once "BookNode.php";

class BookLinkedList
{
    private $head = null;

    // Menambahkan node di akhir linked list
    public function insert($data)
    {
        $newNode = new BookNode($data);

        if ($this->head == null) {
            $this->head = $newNode;
            return;
        }

        $current = $this->head;

        while ($current->next != null) {
            $current = $current->next;
        }

        $current->next = $newNode;
    }

    // Mengembalikan head
    public function getHead()
    {
        return $this->head;
    }

    // Menghitung jumlah node
    public function count()
    {
        $jumlah = 0;

        $current = $this->head;

        while ($current != null) {
            $jumlah++;
            $current = $current->next;
        }

        return $jumlah;
    }
}