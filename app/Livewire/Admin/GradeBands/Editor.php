<?php

namespace App\Livewire\Admin\GradeBands;

use App\Models\GradeBand;
use App\Traits\RequiresSchool;
use Database\Seeders\GradeBandsSeeder;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Grade Bands · TMERC')]
class Editor extends Component
{
    use RequiresSchool;

    /** Per-band state, keyed by row position. */
    public array $bands = [];

    public function mount(): void
    {
        $this->loadBands();
    }

    private function loadBands(): void
    {
        $this->bands = $this->school->gradeBands()
            ->orderBy('display_order')
            ->get()
            ->map(fn (GradeBand $b) => [
                'id'            => $b->id,
                'min_score'     => (float) $b->min_score,
                'max_score'     => (float) $b->max_score,
                'letter'        => $b->letter,
                'mention'       => $b->mention,
                'is_pass'       => (bool) $b->is_pass,
                'display_order' => $b->display_order,
            ])
            ->toArray();
    }

    public function addBand(): void
    {
        $maxOrder = collect($this->bands)->max('display_order') ?? 0;
        $this->bands[] = [
            'id'            => null,
            'min_score'     => 0.00,
            'max_score'     => 0.00,
            'letter'        => '',
            'mention'       => '',
            'is_pass'       => false,
            'display_order' => $maxOrder + 1,
        ];
    }

    public function removeBand(int $idx): void
    {
        unset($this->bands[$idx]);
        $this->bands = array_values($this->bands);
    }

    public function save(): void
    {
        $this->validate([
            'bands.*.min_score'     => ['required', 'numeric', 'between:0,20'],
            'bands.*.max_score'     => ['required', 'numeric', 'between:0,20'],
            'bands.*.letter'        => ['required', 'string', 'max:4'],
            'bands.*.mention'       => ['required', 'string', 'max:40'],
            'bands.*.is_pass'       => ['boolean'],
            'bands.*.display_order' => ['required', 'integer', 'between:1,99'],
        ]);

        // Cross-band validation per Group E.10
        $sorted = collect($this->bands)->sortBy('min_score')->values();
        foreach ($sorted as $i => $band) {
            if ($band['min_score'] > $band['max_score']) {
                $this->addError("bands.{$i}.min_score", 'Min must be ≤ max.');
                return;
            }
            // Check overlap with previous
            if ($i > 0) {
                $prev = $sorted[$i - 1];
                if ($band['min_score'] <= $prev['max_score']) {
                    $this->addError("bands.{$i}.min_score",
                        "Overlaps with previous band ({$prev['letter']}).");
                    return;
                }
            }
        }

        // Check 0-20 coverage
        $first = $sorted->first();
        $last  = $sorted->last();
        if ((float) $first['min_score'] > 0.0) {
            $this->addError('bands.0.min_score', 'Bands must cover from 0.00 (currently start: '.$first['min_score'].').');
            return;
        }
        if ((float) $last['max_score'] < 20.0) {
            $this->addError('bands.'.($sorted->count()-1).'.max_score', 'Bands must cover up to 20.00 (currently end: '.$last['max_score'].').');
            return;
        }

        DB::transaction(function () {
            $keptIds = [];
            foreach ($this->bands as $b) {
                $payload = [
                    'school_id'     => $this->school->id,
                    'min_score'     => $b['min_score'],
                    'max_score'     => $b['max_score'],
                    'letter'        => $b['letter'],
                    'mention'       => $b['mention'],
                    'is_pass'       => (bool) $b['is_pass'],
                    'display_order' => $b['display_order'],
                ];
                if ($b['id']) {
                    GradeBand::find($b['id'])?->update($payload);
                    $keptIds[] = $b['id'];
                } else {
                    $created = GradeBand::create($payload);
                    $keptIds[] = $created->id;
                }
            }

            // Delete any bands removed in the UI
            GradeBand::where('school_id', $this->school->id)
                ->whereNotIn('id', $keptIds)
                ->delete();
        });

        $this->loadBands();
        $this->dispatch('toast', type: 'success', message: 'Grade bands updated.');
    }

    public function resetToStandard(): void
    {
        DB::transaction(function () {
            $this->school->gradeBands()->delete();
            (new GradeBandsSeeder())->seedForSchool($this->school);
        });

        $this->loadBands();
        $this->dispatch('toast', type: 'success', message: 'Reset to Cameroon 7-band standard.');
    }

    public function render()
    {
        return view('livewire.admin.grade-bands.editor');
    }
}
