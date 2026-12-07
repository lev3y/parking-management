<?php

namespace App\Http\Controllers;

use App\Models\PricingRule;
use App\Models\PricingVersion;
use Illuminate\Http\Request;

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
}
