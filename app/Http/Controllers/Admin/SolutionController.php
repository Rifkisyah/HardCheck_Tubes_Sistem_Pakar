<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DamageHypothesis;
use App\Models\Solution;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SolutionController extends Controller
{
    public function index(): View
    {
        return view('admin.solutions.index', [
            'solutions' => Solution::query()
                ->with('damageHypothesis.hardwareComponent')
                ->orderBy('damage_hypothesis_id')
                ->orderBy('id')
                ->get(),
            'damages' => DamageHypothesis::query()
                ->where('is_active', true)
                ->whereHas('hardwareComponent', fn ($query) => $query->where('is_active', true))
                ->with('hardwareComponent')
                ->orderBy('code')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedSolutionData($request);
        $damage = DamageHypothesis::query()->findOrFail($validated['damage_hypothesis_id']);

        if (! $damage->is_active || ! $damage->hardwareComponent?->is_active) {
            throw ValidationException::withMessages([
                'damage_hypothesis_id' => 'Pilih kerusakan pada komponen yang masih aktif.',
            ]);
        }

        Solution::query()->create($validated);

        return back()->with('status', 'Solusi berhasil ditambahkan. Solusi baru tetap tidak tampil ke user sebelum disetujui dan dinyatakan aman.');
    }

    public function update(Request $request, Solution $solution): RedirectResponse
    {
        $validated = $this->validatedSolutionData($request);

        if ($validated['is_active']) {
            $damage = DamageHypothesis::query()
                ->with('hardwareComponent')
                ->findOrFail($validated['damage_hypothesis_id']);

            if (! $damage->is_active || ! $damage->hardwareComponent?->is_active) {
                throw ValidationException::withMessages([
                    'damage_hypothesis_id' => 'Solusi hanya dapat ditampilkan untuk kerusakan pada komponen yang aktif.',
                ]);
            }
        }

        $solution->update($validated);

        return back()->with('status', 'Solusi berhasil diperbarui.');
    }

    public function destroy(Solution $solution): RedirectResponse
    {
        $solution->delete();

        return back()->with('status', 'Solusi berhasil dihapus. Snapshot solusi yang sudah tersimpan pada hasil lama tetap tersedia.');
    }

    /**
     * @return array{
     *     damage_hypothesis_id: int,
     *     title: string,
     *     instructions: string,
     *     safety_level: string,
     *     review_status: string,
     *     is_active: bool
     * }
     */
    private function validatedSolutionData(Request $request): array
    {
        $validated = $request->validate([
            'damage_hypothesis_id' => ['required', 'integer', Rule::exists('damage_hypotheses', 'id')],
            'title' => ['required', 'string', 'max:160'],
            'instructions' => ['required', 'string', 'max:10000'],
            'review_notes' => ['nullable', 'string', 'max:3000'],
            'safety_level' => ['required', Rule::in(['review_required', 'safe'])],
            'review_status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'is_active' => ['required', 'boolean'],
            'technical_reviewed' => ['sometimes', 'accepted'],
        ]);

        $isApprovedAndSafe = $validated['review_status'] === 'approved'
            && $validated['safety_level'] === 'safe';

        if ($isApprovedAndSafe && ! ($validated['technical_reviewed'] ?? false)) {
            throw ValidationException::withMessages([
                'technical_reviewed' => 'Konfirmasi bahwa panduan sudah ditinjau teknisi sebelum menyetujuinya.',
            ]);
        }

        if ($validated['is_active'] && ! $isApprovedAndSafe) {
            throw ValidationException::withMessages([
                'is_active' => 'Solusi hanya dapat diaktifkan setelah ditinjau, disetujui, dan dinyatakan aman.',
            ]);
        }

        unset($validated['technical_reviewed']);
        $validated['damage_hypothesis_id'] = (int) $validated['damage_hypothesis_id'];
        $validated['is_active'] = (bool) $validated['is_active'];

        return $validated;
    }
}
