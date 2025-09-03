<h1>Clases</h1>

<?php
class Carro{
    public $marca;
    public $modelo;
    
    public function __construct($marca, $modelo){
        $this->marca=$marca;
        $this->modelo=$modelo;
    }

    public function informacion(){
    return "Marca: ".$this->marca."<br>"." Modelo: ".$this->modelo;
    }
}

$carro=new Carro("Toyota","corrola");
echo $carro->informacion();
?>