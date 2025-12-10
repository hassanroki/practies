<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectCostController extends Controller
{
    // Create Page
    public function create()
    {
        $projects = DB::table('projects')->get();
        return view('project_costs.create', compact('projects'));
    }

    // Store New Cost
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'description' => 'required|string|max:255',
            'qty' => 'required|numeric',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric',
            't_price' => 'required|numeric',
            'remark' => 'nullable|string',
        ]);

        DB::table('project_costs')->insert([
            'project_id' => $request->project_id,
            'description' => $request->description,
            'qty' => $request->qty,
            'unit' => $request->unit,
            'unit_price' => $request->unit_price,
            't_price' => $request->t_price,
            'remark' => $request->remark,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('custom.dashboard')->with('success', 'Project cost saved successfully.');
    }

    // Edit Cost
    public function edit($id)
    {
        $projects = DB::table('projects')->get();
        $cost = DB::table('project_costs')->where('id', $id)->first();

        return view('project_costs.edit', compact('projects', 'cost'));
    }

    // Update Cost
    public function update(Request $request, $id)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'description' => 'required|string|max:255',
            'qty' => 'required|numeric',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric',
            't_price' => 'required|numeric',
            'remark' => 'nullable|string',
        ]);

        DB::table('project_costs')->where('id', $id)->update([
            'project_id' => $request->project_id,
            'description' => $request->description,
            'qty' => $request->qty,
            'unit' => $request->unit,
            'unit_price' => $request->unit_price,
            't_price' => $request->t_price,
            'remark' => $request->remark,
            'updated_at' => now(),
        ]);

        return redirect()->route('custom_auth.dashboard')->with('success', 'Project cost updated successfully.');
    }

    // Delete Cost
    public function destroy($id)
    {
        DB::table('project_costs')->where('id', $id)->delete();

        return redirect()->route('custom_auth.dashboard')->with('success', 'Project cost deleted successfully.');
    }
}
