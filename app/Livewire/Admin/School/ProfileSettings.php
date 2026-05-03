<?php

namespace App\Livewire\Admin\School;

use App\Models\School;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('School Profile · TMERC')]
class ProfileSettings extends Component
{
    use WithFileUploads;

    public ?School $school = null;

    #[Validate('required|string|max:160')]
    public string $name = '';

    #[Validate('nullable|string|max:40')]
    public ?string $short_name = null;

    #[Validate('nullable|string|max:200')]
    public ?string $motto = null;

    #[Validate('nullable|string|max:500')]
    public ?string $address = null;

    #[Validate('nullable|string|max:40|regex:/^[\d\s\+\-]+$/')]
    public ?string $phone = null;

    #[Validate('nullable|email|max:160')]
    public ?string $email = null;

    #[Validate('required|in:adamawa,centre,east,far-north,littoral,north,north-west,south,south-west,west')]
    public string $region = '';

    #[Validate('nullable|string|max:120')]
    public ?string $principal_name = null;

    #[Validate('required|integer|min:1|max:19')]
    public int $pass_mark = 10;

    #[Validate(['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'])]
    public $logo = null;

    public function mount(): void
    {
        $this->school = School::first();

        if ($this->school) {
            $this->name           = $this->school->name;
            $this->short_name     = $this->school->short_name;
            $this->motto          = $this->school->motto;
            $this->address        = $this->school->address;
            $this->phone          = $this->school->phone;
            $this->email          = $this->school->email;
            $this->region         = $this->school->region;
            $this->principal_name = $this->school->principal_name;
            $this->pass_mark      = $this->school->pass_mark;
        }
    }

    public function save(): void
    {
        $data = $this->validate();

        // Logo handling — replace old file on update
        $logoPath = $this->school?->logo_path;
        if ($this->logo) {
            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $this->logo->store('school-logos', 'public');
        }
        unset($data['logo']);
        $data['logo_path'] = $logoPath;

        if ($this->school) {
            $this->school->update($data);
        } else {
            $this->school = School::create($data + ['max_mark' => 20]);
            // Seed grade bands for the new school
            (new \Database\Seeders\GradeBandsSeeder())->seedForSchool($this->school);
        }

        $this->logo = null;
        $this->dispatch('toast', type: 'success', message: 'School profile saved.');
    }

    public function render()
    {
        return view('livewire.admin.school.profile-settings', [
            'regions' => School::REGIONS,
        ]);
    }
}
