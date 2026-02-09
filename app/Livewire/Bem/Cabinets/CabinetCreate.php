<?php

namespace App\Livewire\Bem\Cabinets;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Cabinet;
use App\Models\Period;
use App\Models\Division;
use App\Traits\LivewireAlertPlus;

class CabinetCreate extends Component
{
    use WithFileUploads, LivewireAlertPlus;

    public $period_id;
    public $name;
    public $tagline;
    public $logo;
    public $vision;
    public $mission;
    public $description;
    
    // Divisions
    public $divisions = [];
    public $newDivisionName = '';

    protected $rules = [
        'period_id' => 'required|exists:periods,id',
        'name' => 'required|min:3',
        'vision' => 'nullable',
        'mission' => 'nullable',
    ];

    public function addDivision()
    {
        if (!empty($this->newDivisionName)) {
            $this->divisions[] = ['name' => $this->newDivisionName];
            $this->newDivisionName = '';
        }
    }

    public function removeDivision($index)
    {
        unset($this->divisions[$index]);
        $this->divisions = array_values($this->divisions);
    }

    public function save()
    {
        $this->validate();

        $data = [
            'period_id' => $this->period_id,
            'name' => $this->name,
            'tagline' => $this->tagline,
            'vision' => $this->vision,
            'mission' => $this->mission,
            'description' => $this->description,
        ];

        if ($this->logo) {
            $data['logo'] = $this->logo->store('cabinets', 'public');
        }

        $cabinet = Cabinet::create($data);

        // Create divisions
        foreach ($this->divisions as $division) {
            Division::create([
                'cabinet_id' => $cabinet->id,
                'name' => $division['name'],
            ]);
        }

        $this->alert('success', 'Kabinet berhasil dibuat!');
        return redirect()->route('cabinets.index');
    }

    public function render()
    {
        $periods = Period::orderBy('year_start', 'desc')->get();
        return view('livewire.bem.cabinets.cabinet-create', compact('periods'));
    }
}
