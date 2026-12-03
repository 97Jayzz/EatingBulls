<?php

class Ingrediente{

    protected $id;
    protected $nombre;
    protected $precio_extra;

    public function __construct($id = null, $nombre = null, $precio_extra = null){
        if($id !== null){ $this->id = $id; }
        if($nombre !== null){ $this->nombre = $nombre; }
        if($precio_extra !== null){ $this->precio_extra = $precio_extra; }
    }

    public function getId(){ return $this->id; }
    public function getNombre(){ return $this->nombre; }
    public function getPrecioExtra(){ return $this->precio_extra; }
}
?>