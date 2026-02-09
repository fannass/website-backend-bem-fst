<?php

namespace App\Livewire\Bem\Members;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Member;
use App\Models\Cabinet;
use App\Models\Division;
use App\Traits\LivewireAlertPlus;

class MemberList extends Component
{
    use WithPagination, LivewireAlertPlus;

    public $cabinet_id = '';
    public $division_id = '';
    public $query = '';

    public function mount()
    {
        // Auto-select active cabinet
        $activeCabinet = Cabinet::whereHas('period', function($q) {
            $q->where('is_active', true);
        })->first();
        
        if ($activeCabinet) {
            $this->cabinet_id = $activeCabinet->id;
        }
    }

    public function render()
    {
        // Get cabinets from active period
        $cabinets = Cabinet::whereHas('period', function($q) {
            $q->where('is_active', true);
        })->with('period')->get();

        // Get divisions from selected cabinet
        $divisions = [];
        if ($this->cabinet_id) {
            $divisions = Division::where('cabinet_id', $this->cabinet_id)->get();
        }

        // Get members
        $members = Member::with(['division.cabinet.period'])
            ->when($this->cabinet_id, function($q) {
                $q->whereHas('division', function($dq) {
                    $dq->where('cabinet_id', $this->cabinet_id);
                });
            })
            ->when($this->division_id, function($q) {
                $q->where('division_id', $this->division_id);
            })
            ->when($this->query, function($q) {
                $q->where(function($sq) {
                    $sq->where('name', 'LIKE', '%' . $this->query . '%')
                       ->orWhere('position', 'LIKE', '%' . $this->query . '%');
                });
            })
            ->latest()
            ->paginate(15);

        return view('livewire.bem.members.member-list', [
            'members' => $members,
            'cabinets' => $cabinets,
            'divisions' => $divisions
        ]);
    }

    public function updatedCabinetId()
    {
        $this->division_id = '';
        $this->resetPage();
    }

    public function delete($id)
    {
        $member = Member::find($id);
        if ($member) {
            $member->delete();
            $this->alert('success', 'Anggota berhasil dihapus!');
        }
    }
}
