<?php
class Persona {
    public $nombre;
    public $edad;
    public $ciudad;

    function __construct($nombre, $edad, $ciudad) {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->ciudad = $ciudad;
    }

    function verPersona() {
        return "$this->nombre, $this->edad años, $this->ciudad";
    }
}

class Estudiante extends Persona {
    public $carrera;
    public $semestre;

    function __construct($nombre, $edad, $ciudad, $carrera, $semestre) {
        parent::__construct($nombre, $edad, $ciudad);
        $this->carrera = $carrera;
        $this->semestre = $semestre;
    }

    function verEstudiante() {
        return $this->verPersona() . ", $this->carrera, $this->semestre semestre";
    }

    function semestresRestantes() {
        $total = 10;
        $restan = $total - $this->semestre;
        if ($restan < 0) $restan = 0;
        return $restan;
    }
}
?>