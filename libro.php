<?php

class libro {

    public $nombre;
    public $numPaginas; 
    public $autor;
    public $editorial;
    public $añoLanzamiento;
    public $generoLibro;


public function libro($nombre,$numPaginas,$ISBN,$autor,$editorial,$añoLanzamiento,$generoLibro){

    $this->nombre = $nombre;
    $this->numPaginas = $numPaginas;
    $this->autor = $autor;
    $this->editorial = $editorial;
    $this->añoLanzamiento = $añoLanzamiento;
    $this->generoLibro = $generoLibro;

}


public function getNombre(){
return $this->nombre;
}

public function setNombre($nombre){
    $this->nombre = $nombre;
}

public function getNumPaginas(){
return $this->numPaginas;
}

public function setNumPaginas($numPaginas){
    $this->numPaginas = $numPaginas;
}

public function setISBN($ISBN){
    $this->ISBN = $ISBN;
}

public function getAutor(){
return $this->autor;
}

public function setAutor($autor){
    $this->autor = $autor;
}

public function getEditorial(){
return $this->editorial;
}

public function setEditorial($editorial){
    $this->editorial = $editorial;
}

public function getAñoLanzamiento(){
return $this->añoLanzamiento;
}

public function setAñoLanzamiento($añoLanzamiento){
    $this->añoLanzamiento = $añoLanzamiento;
}

public function getGeneroLibro(){
return $this->generoLibro;
}

public function setGeneroLibro($generoLibro){
    $this->generoLibro = $generoLibro;
}


public function __destruct(){

    echo "Conexión cerrada: {$this->nombre}<br>";
    echo "Conexión cerrada: {$this->numPaginas}<br>";
    echo "Conexión cerrada: {$this->autor}<br>";
    echo "Conexión cerrada: {$this->editorial}<br>";
    echo "Conexión cerrada: {$this->añoLanzamiento}<br>";
    echo "Conexión cerrada: {$this->generoLibro}<br>";

}



}

$libro1 = new libro("La sombra del viento","576","9788408172178","Carlos Ruiz Zafón","Planeta","2001","Misterio/Novela");
?>
