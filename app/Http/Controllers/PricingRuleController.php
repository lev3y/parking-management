<?php

namespace App\Http\Controllers;

use App\Models\PricingRule;
use App\Models\PricingVersion;
use App\Models\PricingVersionRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PricingRuleController extends Controller
{
    public function index()
    {
        $pricingRules = PricingRule::where('is_deleted', false)
            ->orderBy('category')
            ->paginate(10);

        $currentVersion = PricingVersion::where('is_current', true)
            ->firstOrFail();

        return view('pricing-rules.index', compact(
            'pricingRules',
            'currentVersion',
        ));
    }

    public function create(Request $request)
    {
        abort_unless(Auth::user()->role === 'Admin', 403);

        $request->merge([
            'category' => trim((string) $request->input('category')),
            'version_name' => trim((string) $request->input('version_name')),
        ]);

        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'first_two_hours_rate' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'subsequent_hour_rate' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'max_daily_rate' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'version_name' => ['required', 'string', 'max:100'],
        ]);

        $duplicatedActiveCategory = PricingRule::where('category', $validated['category'])
            ->where('is_deleted', false)
            ->exists();
        if ($duplicatedActiveCategory) {
            return back()
                ->withErrors([
                    'category'
                    => 'Category [' . $validated['category'] . '] already existed in active rules'
                ])
                ->withInput();
        }

        $duplicatedVersionName = PricingVersion::where('version_name', $validated['version_name'])
            ->exists();
        if ($duplicatedVersionName) {
            return back()
                ->withErrors([
                    'version_name'
                    => 'Version name [' . $validated['version_name'] . '] already existed in past version name'
                ])
                ->withInput();
        }

        DB::transaction(function () use ($validated) {
            // Handle the pricing rule
            $newPrcingRule = new PricingRule();
            $newPrcingRule->category = $validated['category'];
            $newPrcingRule->first_two_hours_rate = $validated['first_two_hours_rate'];
            $newPrcingRule->subsequent_hour_rate = $validated['subsequent_hour_rate'];
            $newPrcingRule->max_daily_rate = $validated['max_daily_rate'];
            $newPrcingRule->is_deleted = false;
            $newPrcingRule->created_by = Auth::id();

            $newPrcingRule->save();

            // Handle the snap shot
            $changeSummary = 'Added pricing rule: ' . $validated['category'];
            $this->createPricingSnapshot($validated, $changeSummary);
        });

        return redirect()
            ->route('pricing-rules.index')
            ->with('success', 'Added new pricing rule successfully');
    }

    public function update(Request $request, int $pricingRuleId)
    {
        abort_unless(Auth::user()->role === 'Admin', 403);

        $updatePricingRule = PricingRule::where('is_deleted', false)
            ->findOrFail($pricingRuleId);

        $request->merge([
            'category' => trim((string) $request->input('category')),
            'version_name' => trim((string) $request->input('version_name')),
        ]);

        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'first_two_hours_rate' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'subsequent_hour_rate' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'max_daily_rate' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'version_name' => ['required', 'string', 'max:100'],
            'change_summary' => ['required', 'string', 'max:255'],
        ]);

        $duplicatedActiveCategory = PricingRule::where('category', $validated['category'])
            ->where('is_deleted', false)
            ->where('id', '!=', $pricingRuleId)
            ->exists();
        if ($duplicatedActiveCategory) {
            return back()
                ->withErrors([
                    'category'
                    => 'Category [' . $validated['category'] . '] already existed in active rules'
                ])
                ->withInput();
        }

        $duplicatedVersionName = PricingVersion::where('version_name', $validated['version_name'])
            ->exists();
        if ($duplicatedVersionName) {
            return back()
                ->withErrors([
                    'version_name'
                    => 'Version name [' . $validated['version_name'] . '] already existed in past version name'
                ])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $updatePricingRule) {
            // Handle the pricing rule
            $updatePricingRule->category = $validated['category'];
            $updatePricingRule->first_two_hours_rate = $validated['first_two_hours_rate'];
            $updatePricingRule->subsequent_hour_rate = $validated['subsequent_hour_rate'];
            $updatePricingRule->max_daily_rate = $validated['max_daily_rate'];
            $updatePricingRule->updated_by = Auth::id();

            $updatePricingRule->save();

            // Handle the snap shot
            $changeSummary = 'Edit pricing rule: ' . $validated['change_summary'];
            $this->createPricingSnapshot($validated, $changeSummary);
        });

        return redirect()
            ->route('pricing-rules.index')
            ->with('success', 'Edit pricing rule successfully');
    }

    public function destroy(Request $request, int $pricingRuleId)
    {
        abort_unless(Auth::user()->role === 'Admin', 403);

        $deletePricingRule = PricingRule::where('is_deleted', false)
            ->findOrFail($pricingRuleId);

        $request->merge([
            'version_name' => trim((string) $request->input('version_name')),
        ]);

        $validated = $request->validate([
            'version_name' => ['required', 'string', 'max:100'],
        ]);

        $duplicatedVersionName = PricingVersion::where('version_name', $validated['version_name'])
            ->exists();
        if ($duplicatedVersionName) {
            return back()
                ->withErrors([
                    'version_name'
                    => 'Version name [' . $validated['version_name'] . '] already existed in past version name'
                ])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $deletePricingRule) {
            // delete the pricing rule
            $deletePricingRule->is_deleted = true;
            $deletePricingRule->deleted_by = Auth::id();
            $deletePricingRule->deleted_at = now();

            $deletePricingRule->save();

            // Handle the snap shot
            $changeSummary = 'Deleted pricing rule: ' . $deletePricingRule->category;
            $this->createPricingSnapshot($validated, $changeSummary);
        });

        return redirect()
            ->route('pricing-rules.index')
            ->with('success', 'Pricing rule deleted successfully');
    }

    private function createPricingSnapshot(array $validated, string $changeSummary): void
    {
        // Deactive the previous pricing version
        PricingVersion::where('is_current', true)
            ->update(['is_current' => false]);

        // Create new pricing version
        $newVersion = new PricingVersion();
        $newVersion->version_name = $validated['version_name'];
        $newVersion->change_summary = $changeSummary;
        $newVersion->is_current = true;
        $newVersion->created_by = Auth::id();

        $newVersion->save();

        // Copy active pricing rule to pricing version rule
        $activeRules = PricingRule::where('is_deleted', false)->get();

        foreach ($activeRules as $rule) {
            $versionRule = new PricingVersionRule();

            $versionRule->pricing_version_id = $newVersion->id;
            $versionRule->category = $rule->category;
            $versionRule->first_two_hours_rate = $rule->first_two_hours_rate;
            $versionRule->subsequent_hour_rate = $rule->subsequent_hour_rate;
            $versionRule->max_daily_rate = $rule->max_daily_rate;

            $versionRule->save();
        }
    }
}
