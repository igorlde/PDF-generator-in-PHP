<?php 
namespace services;

use model\Pdf;

interface Controller_functions{
    public function insert(Pdf $pdf): bool;
    public function delete_by_id(int $id):void;
    public function update(Pdf $pdf): bool;
    public function show(int $id):array;
    public function show_all() : array;
}