<?php

namespace App\Livewire\Bem\Members;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Member;
use App\Models\Cabinet;
use App\Models\Division;
use App\Traits\LivewireAlertPlus;

class MemberCreate extends Component
{
    use WithFileUploads, LivewireAlertPlus;

    public $cabinet_id = '';
    public $division_id;
    public $name;
    public $prodi;
    public $position;
    public $email;
    public $phone;
    public $photo;
    public $bio;

    protected $rules = [
        'division_id' => 'required|exists:divisions,id',
        'name' => 'required|min:3',
        'prodi' => 'required|in:Teknologi Informasi,Bioteknologi,Arsitektur',
        'position' => 'required|string',
        'email' => 'nullable|email',
        'phone' => 'nullable|string',
        'photo' => 'nullable|image|max:2560',
        'bio' => 'nullable|string',
    ];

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

    public function save()
    {
        $this->validate();

        $data = [
            'division_id' => $this->division_id,
            'name' => $this->name,
            'prodi' => $this->prodi,
            'position' => $this->position,
            'email' => $this->email,
            'phone' => $this->phone,
            'bio' => $this->bio,
        ];

        if ($this->photo) {
            $data['photo'] = $this->photo->store('members', 'public');
        }

        Member::create($data);

        $this->alert('success', 'Anggota berhasil ditambahkan!');
        return redirect()->route('members.index');
    }

    public function render()
    {
        // Get active cabinets
        $cabinets = Cabinet::whereHas('period', function($q) {
            $q->where('is_active', true);
        })->with('period')->get();

        // Get divisions from selected cabinet
        $divisions = [];
        if ($this->cabinet_id) {
            $divisions = Division::where('cabinet_id', $this->cabinet_id)->get();
        }

        return view('livewire.bem.members.member-create', [
            'cabinets' => $cabinets,
            'divisions' => $divisions
        ]);
    }

    public function updatedCabinetId()
    {
        $this->division_id = '';
    }
}
