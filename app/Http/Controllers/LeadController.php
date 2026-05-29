<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Customer;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::where('user_id', auth()->id())->with('customer');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leads = $query->latest()->paginate(10)->withQueryString();

        return view('leads.index', compact('leads'));
    }

    public function create()
    {
        $customers = Customer::where('user_id', auth()->id())->get();
        return view('leads.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'source' => 'required|in:website,referral,social_media,cold_call,other',
            'status' => 'required|in:new,contacted,negotiation,converted,lost',
            'expected_value' => 'nullable|numeric|min:0',
            'customer_id' => 'nullable|exists:customers,id',
            'actual_value' => 'nullable|numeric|min:0',
        ]);

        $validated['user_id'] = auth()->id();

        if ($validated['status'] === 'converted' && empty($validated['closed_at'])) {
            $validated['closed_at'] = now();
        }

        Lead::create($validated);

        return redirect()->route('leads.index')
            ->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead)
    {
        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead)
    {
        $customers = Customer::where('user_id', auth()->id())->get();
        return view('leads.edit', compact('lead', 'customers'));
    }

    public function update(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'source' => 'required|in:website,referral,social_media,cold_call,other',
            'status' => 'required|in:new,contacted,negotiation,converted,lost',
            'expected_value' => 'nullable|numeric|min:0',
            'customer_id' => 'nullable|exists:customers,id',
            'actual_value' => 'nullable|numeric|min:0',

        ]);

        if ($validated['status'] === 'converted' && empty($validated['closed_at'])) {
            $validated['closed_at'] = now();
        }

        $lead->update($validated);

        return redirect()->route('leads.index')
            ->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('leads.index')
            ->with('success', 'Lead deleted successfully.');
    }

    public function convert(Lead $lead)
    {
        if ($lead->status === 'converted') {
            return back()->with('error', 'Lead already converted.');
        }

        $customer = Customer::create([
            'name' => $lead->name,
            'user_id' => auth()->id(),
        ]);

        $lead->update([
            'status' => 'converted',
            'customer_id' => $customer->id,
            'closed_at' => now(),
        ]);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Lead converted to customer successfully.');
    }

}