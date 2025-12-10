<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectWorkController extends Controller
{
    // Show form
    public function create()
    {
        // সব projects লোড করুন
        $projects = DB::table('projects')->get();

        // Blade এ পাঠানো
        return view('project_works.create', compact('projects'));
    }

    // Store data
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'description' => 'required|string|max:255',
            'qty' => 'required|numeric',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric',
            't_price' => 'required|numeric',
            'retion' => 'nullable|numeric',
            'other_deduction' => 'nullable|numeric',
            'due_balance' => 'nullable|numeric',
            'payment_amount' => 'nullable|array',
            'payment_amount.*' => 'nullable|numeric',
        ]);

        // Insert Project Work
        $work_id = DB::table('project_works')->insertGetId([
            'project_id' => $request->project_id,
            'description' => $request->description,
            'qty' => $request->qty,
            'unit' => $request->unit,
            'unit_price' => $request->unit_price,
            't_price' => $request->t_price,
            'retion' => $request->retion ?? 0,
            'other_deduction' => $request->other_deduction ?? 0,
            'due_balance' => $request->due_balance ?? 0,
            'remark' => $request->remark,
            'work_date' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert multiple payments
        if ($request->payment_amount) {
            foreach ($request->payment_amount as $amount) {
                if ($amount) {
                    DB::table('work_payments')->insert([
                        'work_id' => $work_id,
                        'amount' => $amount,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Work and payments saved successfully.');
    }

    // Edit work
    public function edit($id)
    {
        // Work
        $work = DB::table('project_works')->where('id', $id)->first();

        // All projects for dropdown
        $projects = DB::table('projects')->get();

        // Existing payments for this work
        $payments = DB::table('work_payments')
            ->where('work_id', $id)
            ->get();

        return view('project_works.edit', compact('work', 'projects', 'payments'));
    }


    // Update work
    public function update(Request $request, $id)
    {
        // Validation
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'description' => 'required|string|max:255',
            'qty' => 'required|numeric',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric',
            't_price' => 'required|numeric',
            'retion' => 'nullable|numeric',
            'other_deduction' => 'nullable|numeric',
            'due_balance' => 'nullable|numeric',
            'payment_amount' => 'nullable|array',
            'payment_amount.*' => 'nullable|numeric',
        ]);

        // Update work
        DB::table('project_works')->where('id', $id)->update([
            'project_id' => $request->project_id,
            'description' => $request->description,
            'qty' => $request->qty,
            'unit' => $request->unit,
            'unit_price' => $request->unit_price,
            't_price' => $request->t_price,
            'retion' => $request->retion ?? 0,
            'other_deduction' => $request->other_deduction ?? 0,
            'due_balance' => $request->due_balance ?? 0,
            'remark' => $request->remark,
            'updated_at' => now(),
        ]);

        // Existing payments delete & insert new ones
        DB::table('work_payments')->where('work_id', $id)->delete();
        if ($request->payment_amount) {
            foreach ($request->payment_amount as $amount) {
                if ($amount) {
                    DB::table('work_payments')->insert([
                        'work_id' => $id,
                        'amount' => $amount,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        return redirect()->route('project_works.create')->with('success', 'Work updated successfully.');
    }


    // Delete work
    public function destroy($id)
    {
        DB::table('project_works')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Work deleted successfully.');
    }
}
