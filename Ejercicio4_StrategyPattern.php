<?php

// Interfaz Strategy
interface EstrategiaSalida {
    public function mostrarMensaje(string $mensaje): void;
}

// Estrategia: Salida por consola
class SalidaConsola implements EstrategiaSalida {
    public function mostrarMensaje(string $mensaje): void {
        echo "=== SALIDA POR CONSOLA ===\n";
        echo $mensaje . "\n";
        echo str_repeat("=", 50) . "\n\n";
    }
}

// Estrategia: Salida en formato JSON
class SalidaJSON implements EstrategiaSalida {
    public function mostrarMensaje(string $mensaje): void {
        $datos = [
            'tipo' => 'JSON',
            'timestamp' => date('Y-m-d H:i:s'),
            'mensaje' => $mensaje
        ];
        
        echo "=== SALIDA EN FORMATO JSON ===\n";
        echo json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
        echo str_repeat("=", 50) . "\n\n";
    }
}

// Estrategia: Salida a archivo TXT
class SalidaTXT implements EstrategiaSalida {
    private $nombreArchivo;
    
    public function __construct(string $nombreArchivo = 'salida.txt') {
        $this->nombreArchivo = $nombreArchivo;
    }
    
    public function mostrarMensaje(string $mensaje): void {
        $contenido = "=== SALIDA A ARCHIVO TXT ===\n";
        $contenido .= "Fecha: " . date('Y-m-d H:i:s') . "\n";
        $contenido .= "Mensaje: " . $mensaje . "\n";
        $contenido .= str_repeat("=", 50) . "\n";
        
        file_put_contents($this->nombreArchivo, $contenido);
        
        echo "=== SALIDA A ARCHIVO TXT ===\n";
        echo "Mensaje guardado en el archivo: " . $this->nombreArchivo . "\n";
        echo "Contenido del archivo:\n";
        echo $contenido;
        echo str_repeat("=", 50) . "\n\n";
    }
}

// Contexto que usa las estrategias
class SistemaMensajes {
    private $estrategia;
    
    public function setEstrategia(EstrategiaSalida $estrategia): void {
        $this->estrategia = $estrategia;
    }
    
    public function enviarMensaje(string $mensaje): void {
        if ($this->estrategia === null) {
            throw new Exception("No se ha establecido una estrategia de salida");
        }
        
        $this->estrategia->mostrarMensaje($mensaje);
    }
}

// Demostración del patrón
echo "=== PATRÓN STRATEGY - SISTEMA DE MENSAJES ===\n\n";

$sistema = new SistemaMensajes();
$mensaje = "Este es un mensaje de prueba del sistema";

// 1. Usando estrategia de consola
echo "1. Mostrando mensaje por CONSOLA:\n";
$sistema->setEstrategia(new SalidaConsola());
$sistema->enviarMensaje($mensaje);

// 2. Usando estrategia JSON
echo "2. Mostrando mensaje en formato JSON:\n";
$sistema->setEstrategia(new SalidaJSON());
$sistema->enviarMensaje($mensaje);

// 3. Usando estrategia de archivo TXT
echo "3. Guardando mensaje en archivo TXT:\n";
$sistema->setEstrategia(new SalidaTXT('mensaje_salida.txt'));
$sistema->enviarMensaje($mensaje);

echo "¡El sistema ha mostrado el mensaje en todos los formatos!\n";

?>