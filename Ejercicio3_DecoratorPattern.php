<?php

// Componente base
interface PersonajeJuego {
    public function getDescripcion(): string;
    public function getPoder(): int;
}

// Personajes concretos
class Guerrero implements PersonajeJuego {
    public function getDescripcion(): string {
        return "Guerrero";
    }
    
    public function getPoder(): int {
        return 50;
    }
}

class Mago implements PersonajeJuego {
    public function getDescripcion(): string {
        return "Mago";
    }
    
    public function getPoder(): int {
        return 40;
    }
}

// Decorador base
abstract class ArmaDecorator implements PersonajeJuego {
    protected $personaje;
    
    public function __construct(PersonajeJuego $personaje) {
        $this->personaje = $personaje;
    }
    
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion();
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder();
    }
}

// Decoradores de armas concretas
class Espada extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Espada";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 25;
    }
}

class Arco extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Arco";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 20;
    }
}

class Escudo extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Escudo";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 15;
    }
}

class Baculo extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Báculo Mágico";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 30;
    }
}

class Daga extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Daga";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 18;
    }
}

// Función helper para mostrar personaje
function mostrarPersonaje(PersonajeJuego $personaje): void {
    echo "Personaje: " . $personaje->getDescripcion() . "\n";
    echo "Poder total: " . $personaje->getPoder() . "\n";
    echo str_repeat("-", 50) . "\n";
}

// Demostración del patrón
echo "=== PATRÓN DECORATOR - ARMAS PARA PERSONAJES ===\n\n";

// Guerrero básico
echo "1. GUERRERO BÁSICO:\n";
$guerrero = new Guerrero();
mostrarPersonaje($guerrero);

// Guerrero con espada
echo "\n2. GUERRERO CON ESPADA:\n";
$guerreroConEspada = new Espada($guerrero);
mostrarPersonaje($guerreroConEspada);

// Guerrero con espada y escudo
echo "\n3. GUERRERO CON ESPADA Y ESCUDO:\n";
$guerreroCompleto = new Escudo(new Espada($guerrero));
mostrarPersonaje($guerreroCompleto);

// Mago básico
echo "\n4. MAGO BÁSICO:\n";
$mago = new Mago();
mostrarPersonaje($mago);

// Mago con báculo
echo "\n5. MAGO CON BÁCULO:\n";
$magoConBaculo = new Baculo($mago);
mostrarPersonaje($magoConBaculo);

// Mago con múltiples armas
echo "\n6. MAGO CON BÁCULO, DAGA Y ESCUDO:\n";
$magoPoderoso = new Escudo(new Daga(new Baculo($mago)));
mostrarPersonaje($magoPoderoso);

echo "\n¡Las armas se han añadido exitosamente a los personajes!\n";

?>