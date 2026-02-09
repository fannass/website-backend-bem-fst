<?php

namespace App\Livewire\Bem\Cabinets;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Cabinet;
use App\Traits\LivewireAlertPlus;

class CabinetList extends Component
{
    use WithPagination, LivewireAlertPlus;

    public $per_page = 10;
    public $query = '';

    public function render()
    {
        $cabinets = Cabinet::with('period')
            ->when($this->query, function($q) {
                $q->where('name', 'LIKE', '%' . $this->query . '%');
            })
            ->latest()
            ->paginate($this->per_page);

        return view('livewire.bem.cabinets.cabinet-list', [
            'cabinets' => $cabinets
        ]);
    }

    public function delete($id)
    {
        $cabinet = Cabinet::find($id);
        if ($cabinet) {
            $cabinet->delete();
            $this->alert('success', 'Kabinet berhasil dihapus!');
        }
    }
}
