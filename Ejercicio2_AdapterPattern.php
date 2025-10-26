<?php

// Archivos de Windows 7 (Sistema antiguo)
class ArchivoWord7 {
    private $contenido;
    
    public function __construct(string $contenido) {
        $this->contenido = $contenido;
    }
    
    public function leerWord7(): string {
        return "Formato Word 7: " . $this->contenido;
    }
}

class ArchivoExcel7 {
    private $datos;
    
    public function __construct(string $datos) {
        $this->datos = $datos;
    }
    
    public function leerExcel7(): string {
        return "Formato Excel 7: " . $this->datos;
    }
}

class ArchivoPowerPoint7 {
    private $presentacion;
    
    public function __construct(string $presentacion) {
        $this->presentacion = $presentacion;
    }
    
    public function leerPowerPoint7(): string {
        return "Formato PowerPoint 7: " . $this->presentacion;
    }
}

// Interfaz que espera Windows 10
interface ArchivoWindows10 {
    public function abrirEnWindows10(): string;
}

// Adaptadores para cada tipo de archivo
class AdaptadorWord implements ArchivoWindows10 {
    private $archivoWord7;
    
    public function __construct(ArchivoWord7 $archivo) {
        $this->archivoWord7 = $archivo;
    }
    
    public function abrirEnWindows10(): string {
        $contenidoOriginal = $this->archivoWord7->leerWord7();
        return "[Windows 10] Adaptando y abriendo: " . $contenidoOriginal;
    }
}

class AdaptadorExcel implements ArchivoWindows10 {
    private $archivoExcel7;
    
    public function __construct(ArchivoExcel7 $archivo) {
        $this->archivoExcel7 = $archivo;
    }
    
    public function abrirEnWindows10(): string {
        $contenidoOriginal = $this->archivoExcel7->leerExcel7();
        return "[Windows 10] Adaptando y abriendo: " . $contenidoOriginal;
    }
}

class AdaptadorPowerPoint implements ArchivoWindows10 {
    private $archivoPowerPoint7;
    
    public function __construct(ArchivoPowerPoint7 $archivo) {
        $this->archivoPowerPoint7 = $archivo;
    }
    
    public function abrirEnWindows10(): string {
        $contenidoOriginal = $this->archivoPowerPoint7->leerPowerPoint7();
        return "[Windows 10] Adaptando y abriendo: " . $contenidoOriginal;
    }
}

// Sistema Windows 10
class Windows10 {
    public function procesarArchivo(ArchivoWindows10 $archivo): void {
        echo $archivo->abrirEnWindows10() . "\n";
    }
}

// Demostración del patrón
echo "=== PATRÓN ADAPTER - COMPATIBILIDAD DE ARCHIVOS ===\n\n";

$windows10 = new Windows10();

// Crear archivos de Windows 7
$word7 = new ArchivoWord7("Documento importante.docx");
$excel7 = new ArchivoExcel7("Hoja de cálculo con datos.xlsx");
$powerpoint7 = new ArchivoPowerPoint7("Presentación de ventas.pptx");

echo "Abriendo archivos de Windows 7 en Windows 10:\n\n";

// Usar adaptadores para abrir los archivos en Windows 10
$windows10->procesarArchivo(new AdaptadorWord($word7));
$windows10->procesarArchivo(new AdaptadorExcel($excel7));
$windows10->procesarArchivo(new AdaptadorPowerPoint($powerpoint7));

echo "\n¡Todos los archivos se abrieron correctamente con compatibilidad!\n";

?>