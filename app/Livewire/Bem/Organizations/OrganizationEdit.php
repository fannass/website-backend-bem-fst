<?php

namespace App\Livewire\Bem\Organizations;

use App\Models\Organization;
use App\Traits\LivewireAlertPlus;
use Livewire\Component;
use Livewire\WithFileUploads;

class OrganizationEdit extends Component
{
    use LivewireAlertPlus, WithFileUploads;

    public $organization;
    public $name;
    public $description;
    public $address;
    public $email;
    public $phone;
    public $logo;
    public $existing_logo;
    
    // Social Media
    public $instagram;
    public $facebook;
    public $twitter;
    public $youtube;

    public function mount()
    {
        // Get or create organization (should be only one)
        $this->organization = Organization::first();
        
        if ($this->organization) {
            $this->name = $this->organization->name;
            $this->description = $this->organization->description;
            $this->address = $this->organization->address;
            $this->email = $this->organization->email;
            $this->phone = $this->organization->phone;
            $this->existing_logo = $this->organization->logo;
            
            $social = $this->organization->social_media ?? [];
            $this->instagram = $social['instagram'] ?? '';
            $this->facebook = $social['facebook'] ?? '';
            $this->twitter = $social['twitter'] ?? '';
            $this->youtube = $social['youtube'] ?? '';
        }
    }

    public function update()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'logo' => 'nullable|image|max:2048',
            'instagram' => 'nullable|url',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'youtube' => 'nullable|url',
        ]);

        if ($this->logo) {
            $validated['logo'] = $this->logo->store('organizations', 'public');
        }

        $validated['social_media'] = [
            'instagram' => $this->instagram,
            'facebook' => $this->facebook,
            'twitter' => $this->twitter,
            'youtube' => $this->youtube,
        ];

        if ($this->organization) {
            $this->organization->update($validated);
            $this->alert('success', __('Identitas BEM berhasil diperbarui!'));
        } else {
            Organization::create($validated);
            $this->alert('success', __('Identitas BEM berhasil dibuat!'));
        }

        $this->mount();
    }

    public function render()
    {
        return view('livewire.bem.organizations.organization-edit');
    }
}
