<?php

namespace App\Livewire\Bem\Members;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Member;
use App\Models\Cabinet;
use App\Models\Division;
use App\Traits\LivewireAlertPlus;
use Illuminate\Support\Facades\Storage;

class MemberEdit extends Component
{
    use WithFileUploads, LivewireAlertPlus;

    public $memberId;
    public $cabinet_id = '';
    public $division_id;
    public $name;
    public $prodi;
    public $position;
    public $email;
    public $phone;
    public $photo;
    public $existing_photo;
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

    public function mount($id)
    {
        $member = Member::with('division.cabinet')->findOrFail($id);
        
        $this->memberId = $member->id;
        $this->division_id = $member->division_id;
        $this->cabinet_id = $member->division->cabinet_id;
        $this->name = $member->name;
        $this->prodi = $member->prodi;
        $this->position = $member->position;
        $this->email = $member->email;
        $this->phone = $member->phone;
        $this->existing_photo = $member->photo;
        $this->bio = $member->bio;
    }

    public function update()
    {
        try {
            $this->validate();

            $member = Member::findOrFail($this->memberId);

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
                \Log::info('Attempting to store photo', ['photo' => $this->photo]);
                
                // Delete old photo if exists
                if ($this->existing_photo) {
                    Storage::disk('public')->delete($this->existing_photo);
                    \Log::info('Old photo deleted', ['photo' => $this->existing_photo]);
                }
                
                // Store new photo
                $photoPath = $this->photo->store('members', 'public');
                $data['photo'] = $photoPath;
                
                \Log::info('Photo stored successfully', ['path' => $photoPath]);
            }

            $member->update($data);

            $this->alert('success', 'Anggota berhasil diupdate!');
            return redirect()->route('members.index');
        } catch (\Exception $e) {
            \Log::error('Error updating member', ['error' => $e->getMessage()]);
            $this->alert('error', 'Error: ' . $e->getMessage());
        }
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

        // Debug photo info
        if ($this->photo) {
            \Log::info('Photo uploaded', [
                'name' => $this->photo->getClientOriginalName(),
                'size' => $this->photo->getSize(),
                'mime' => $this->photo->getMimeType(),
            ]);
        }

        return view('livewire.bem.members.member-edit', [
            'cabinets' => $cabinets,
            'divisions' => $divisions
        ]);
    }

    public function updatedCabinetId()
    {
        $this->division_id = '';
    }
}
