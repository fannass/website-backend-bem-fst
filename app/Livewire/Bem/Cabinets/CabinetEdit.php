<?php

namespace App\Livewire\Bem\Cabinets;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Cabinet;
use App\Models\Period;
use App\Models\Division;
use App\Models\Member;
use App\Traits\LivewireAlertPlus;

class CabinetEdit extends Component
{
    use WithFileUploads, LivewireAlertPlus;

    public $cabinetId;
    public $period_id;
    public $name;
    public $tagline;
    public $logo;
    public $existing_logo;
    public $vision;
    public $mission;
    public $description;

    // For managing divisions and members
    public $divisions = [];
    public $newDivisionName = '';

    protected $rules = [
        'period_id' => 'required|exists:periods,id',
        'name' => 'required|min:3',
    ];

    public function addDivision()
    {
        if (!empty($this->newDivisionName)) {
            Division::create([
                'cabinet_id' => $this->cabinetId,
                'name' => $this->newDivisionName,
            ]);
            $this->newDivisionName = '';
            $this->alert('success', 'Divisi berhasil ditambahkan!');
            $this->mount($this->cabinetId);
        }
    }

    public function removeDivision($divisionId)
    {
        $division = Division::find($divisionId);
        if ($division && $division->cabinet_id == $this->cabinetId) {
            $division->delete();
            $this->alert('success', 'Divisi berhasil dihapus!');
            $this->mount($this->cabinetId);
        }
    }

    public function mount($id)
    {
        $cabinet = Cabinet::with('divisions.members')->findOrFail($id);
        $this->cabinetId = $cabinet->id;
        $this->period_id = $cabinet->period_id;
        $this->name = $cabinet->name;
        $this->tagline = $cabinet->tagline;
        $this->existing_logo = $cabinet->logo;
        $this->vision = $cabinet->vision;
        $this->mission = $cabinet->mission;
        $this->description = $cabinet->description;
        $this->divisions = $cabinet->divisions->toArray();
    }

    public function update()
    {
        $this->validate();

        $cabinet = Cabinet::findOrFail($this->cabinetId);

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

        $cabinet->update($data);

        $this->alert('success', 'Kabinet berhasil diupdate!');
        return redirect()->route('cabinets.index');
    }

    public function render()
    {
        $periods = Period::orderBy('year_start', 'desc')->get();
        return view('livewire.bem.cabinets.cabinet-edit', compact('periods'));
    }
}
