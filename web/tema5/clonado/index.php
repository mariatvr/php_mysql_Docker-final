<?php


class A{
    public function __construct(private int $valorA, private B $objectB){}
    
    public function __clone(){
        $this->objectB= clone ($this->objectB);
	}
    public function setvalorA(int $nuevo){
        $this->valorA=$nuevo;  
    }
    public function setobjectB(B $objectB){
        $this->objectB=$objectB;
	}
    public function getobjectB(){
        return $this->objectB;
	}
}


class B
{
    private C $objectC;
    private int $valorB;


    public function __construct(int $valorB, C $objectC){
        $this->objectC= $objectC;
        $this->valorB= $valorB;
    }
    public function getobjectC(){
        return $this->objectC;
    }


    public function __clone(){
        $this->objectC= clone ($this->objectC); 
	}
}


class C{
    public function __construct(private int $valorC, private D $objectD){}


    public function getobjectD(){
        return $this->objectD;  
	}
    public function __clone(){
        $this->objectD= clone ($this->objectD); 
	}


    public function setvalorC(int $nuevo){
        $this->valorC=$nuevo;  
	}
}


class D
{
    public function __construct(private int $valorD){}


    public function __clone(){
      //  $this->$objectE= clone ($this->ObjectE); No es necesario su 	//definicion
    }
    public function setvalorD($nuevo){
        $this->valorD=$nuevo;   
	}
}


$objD=new D(1);
$objC= new C(2,$objD);
$objB= new B(3,$objC);
$objA= new A(4,$objB);


//CLONAMOS
$objClon=clone ($objA);


//Manipulo dos datos del Objeto Clon
// si consigo cambiarlos sin manipular el origianl
//  es que el clon se ha realizado de manera correcta
$objClon->getobjectB()->getobjectC()->setvalorC(66);
$objClon->getobjectB()->getobjectC()->getobjectD()->setvalorD(33);


echo "<pre>";
echo "/**********Mostramos Original<BR>********/";
var_dump ($objA);
echo "/**********Mostramos Clon Manipulado*******/<BR>";
var_dump ($objClon);
echo "<pre>";


?>
