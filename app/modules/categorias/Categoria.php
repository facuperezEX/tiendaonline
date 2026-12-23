<?php

namespace app\modules\categorias;

class Categoria {
    private ?int $id;
    private string $titulo;
    private bool $is_active;

    // Instanciación de clase
    private function __construct(?int $id, string $titulo, bool $is_active)
    {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->is_active = $is_active;
    }

    public static function createCategoria(string $titulo, bool $is_active) {
        return new self(
            id: null,
            titulo: $titulo,
            is_active: $is_active
        );
    }

    public static function fromRow(int $id, string $titulo, bool $is_active) {
        return new self(
            id: $id,
            titulo: $titulo,
            is_active: $is_active
        );
    }
    
    // Acceso a atributos
    public function id() {
        return $this->id;
    }

    public function titulo() {
        return $this->titulo;
    }

    public function is_active() {
        return $this->is_active;
    }

    public function setearId(int $id) {
        $this->id = $id;
    }
}

