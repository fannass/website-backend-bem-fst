<?php

namespace App\Livewire\Bem\Periods;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Period;
use App\Traits\LivewireAlertPlus;

class PeriodList extends Component
{
    use WithPagination, LivewireAlertPlus;

    public $name, $year_start, $year_end, $description;
    public $editMode = false;
    public $editId;

    protected $rules = [
        'name' => 'required',
        'year_start' => 'required|integer',
        'year_end' => 'required|integer',
    ];

    public function render()
    {
        $periods = Period::latest('year_start')->paginate(10);
        return view('livewire.bem.periods.period-list', compact('periods'));
    }

    public function save()
    {
        $this->validate();

        Period::create([
            'name' => $this->name,
            'year_start' => $this->year_start,
            'year_end' => $this->year_end,
            'description' => $this->description,
            'is_active' => false,
        ]);

        $this->reset(['name', 'year_start', 'year_end', 'description']);
        $this->alert('success', 'Periode berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $period = Period::findOrFail($id);
        $this->editMode = true;
        $this->editId = $id;
        $this->name = $period->name;
        $this->year_start = $period->year_start;
        $this->year_end = $period->year_end;
        $this->description = $period->description;
    }

    public function update()
    {
        $this->validate();

        $period = Period::findOrFail($this->editId);
        $period->update([
            'name' => $this->name,
            'year_start' => $this->year_start,
            'year_end' => $this->year_end,
            'description' => $this->description,
        ]);

        $this->reset(['name', 'year_start', 'year_end', 'description', 'editMode', 'editId']);
        $this->alert('success', 'Periode berhasil diupdate!');
    }

    public function setActive($id)
    {
        Period::query()->update(['is_active' => false]);
        Period::findOrFail($id)->update(['is_active' => true]);
        $this->alert('success', 'Periode aktif berhasil diubah!');
    }

    public function toggleActive($id)
    {
        $period = Period::findOrFail($id);
        if ($period->is_active) {
            $period->update(['is_active' => false]);
            $this->alert('success', 'Periode berhasil dinonaktifkan!');
        } else {
            Period::query()->update(['is_active' => false]);
            $period->update(['is_active' => true]);
            $this->alert('success', 'Periode berhasil diaktifkan!');
        }
    }

    public function delete($id)
    {
        $period = Period::find($id);
        if ($period && !$period->is_active) {
            $period->delete();
            $this->alert('success', 'Periode berhasil dihapus!');
        } else {
            $this->alert('error', 'Periode aktif tidak bisa dihapus!');
        }
    }

    public function resetForm()
    {
        $this->reset(['name', 'year_start', 'year_end', 'description', 'editMode', 'editId']);
    }
}
