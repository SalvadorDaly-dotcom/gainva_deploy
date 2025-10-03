<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\Karness;

class KarnessList extends Component
{
    public $inventario = '';
    public $karness;
    protected $listeners = ['inventarioCambiado' => 'updatedInventario'];

    public function mount()
    {
        if (!$this->inventario) {
            $this->inventario = 'Principal'; // O el valor por defecto deseado
        }
        $this->loadKarness();
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'inventario') {
            $this->loadKarness();
        }
    }

    public function updatedInventario($valor)
    {    // \Log::info('Inventario seleccionado desde Updated: ' . $this->inventario);
            
        if ($valor === 'inventario') {
            $this->loadKarness();
        }
    }

    public function loadKarness()
    {
        $query = Karness::query();

        // Definir la relación a cargar y la condición del filtro
        $filtroAlmacen = null;
        if ($this->inventario === 'Principal') {
            $filtroAlmacen = 'almacenPrincipal';
        } elseif ($this->inventario === 'Secundario') {
            $filtroAlmacen = 'almacenSegundo';
        }

        // Aplicar filtros si es necesario
        if ($filtroAlmacen) {
            $query->whereHas('insumos', fn($q) => $q->where($filtroAlmacen, 'Y'))
                  ->with(['insumos' => fn($q) => $q->where($filtroAlmacen, 'Y')]);
        } else {
            // Para 'Total' o cualquier otro caso, solo cargar la relación sin filtrar
            $query->with('insumos');
        }

        $this->karness = $query->orderBy('idKarness')->get();
    }

    public function render()
    {
        $inventario = $this->inventario;
        return view('livewire.components.karness-list');
    }

    public function hydrate()
    {
        $this->loadKarness();
    }
}
