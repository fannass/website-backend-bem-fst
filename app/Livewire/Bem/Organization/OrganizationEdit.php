<?php

namespace App\Livewire\Bem\Organization;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Organization;
use App\Traits\LivewireAlertPlus;

class OrganizationEdit extends Component
{
    use WithFileUploads, LivewireAlertPlus;

    public $organizationId;
    public $name;
    public $logo;
    public $existing_logo;
    public $description;
    public $address;
    public $email;
    public $phone;
    public $instagram;
    public $facebook;
    public $twitter;
    public $youtube;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'nullable|email',
        'phone' => 'nullable',
    ];

    public function mount()
    {
        $org = Organization::first();
        if ($org) {
            $this->organizationId = $org->id;
            $this->name = $org->name;
            $this->existing_logo = $org->logo;
            $this->description = $org->description;
            $this->address = $org->address;
            $this->email = $org->email;
            $this->phone = $org->phone;
            
            $social = $org->social_media ?? [];
            $this->instagram = $social['instagram'] ?? '';
            $this->facebook = $social['facebook'] ?? '';
            $this->twitter = $social['twitter'] ?? '';
            $this->youtube = $social['youtube'] ?? '';
        }
    }

    public function update()
    {
        $this->validate();

        $org = Organization::firstOrCreate(['id' => $this->organizationId]);

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'address' => $this->address,
            'email' => $this->email,
            'phone' => $this->phone,
            'social_media' => [
                'instagram' => $this->instagram,
                'facebook' => $this->facebook,
                'twitter' => $this->twitter,
                'youtube' => $this->youtube,
            ],
        ];

        if ($this->logo) {
            $data['logo'] = $this->logo->store('organization', 'public');
        }

        $org->update($data);

        $this->alert('success', 'Identitas organisasi berhasil diupdate!');
    }

    public function render()
    {
        return view('livewire.bem.organization.organization-edit');
    }
}
