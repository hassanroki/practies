<?php

namespace App\Http\Controllers;

use App\Models\CustomUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomAuthController extends Controller
{
    //
    public function login()
    {
        return view('custom_auth.login');
    }
    public function loginSubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $user = CustomUser::where('email', $request->email)
            ->where('password', $request->password)
            ->where('is_active', true)
            ->first();
        if (!$user) {
            return redirect()->back()->with('error', 'Invalid email or password');
        }

        session(['custom_user_id' => $user->id]);

        return redirect()->route('custom_auth.dashboard');
    }
    public function dashboard(Request $request)
    {
        // Filter project_id from request
        $filterProjectId = $request->project_id;

        // All projects for filter dropdown
        $projects = DB::table('projects')->get();

        // If project selected → filter; else show all
        $projectQuery = DB::table('projects');
        if ($filterProjectId) {
            $projectQuery->where('id', $filterProjectId);
        }
        $projectsToShow = $projectQuery->get();

        $report = [];

        foreach ($projectsToShow as $project) {

            // Project Works
            $works = DB::table('project_works')
                ->where('project_id', $project->id)
                ->get();

            // Payments
            $payments = DB::table('work_payments')
                ->whereIn('work_id', $works->pluck('id'))
                ->get()
                ->groupBy('work_id');

            // Costs
            $costs = DB::table('project_costs')
                ->where('project_id', $project->id)
                ->get();

            // Totals
            $totalWork = $works->sum('t_price');
            $totalRetion = $works->sum('retion');
            $totalOtherDeduction = $works->sum('other_deduction');
            $totalDueBallance = $works->sum('due_balance');

            $totalPayment = 0;
            foreach ($payments as $workPayments) {
                $totalPayment += $workPayments->sum('amount');
            }

            $totalCost = $costs->sum('t_price');
            $profitOrLoss = $totalWork - $totalCost;

            $report[] = [
                'project' => $project,
                'works' => $works,
                'payments' => $payments,
                'costs' => $costs,
                'total_work' => $totalWork,
                'totalRetion' => $totalRetion,
                'totalOtherDeduction' => $totalOtherDeduction,
                'totalPayment' => $totalPayment,
                'totalDueBallance' => $totalDueBallance,
                'total_cost' => $totalCost,
                'profit_or_loss' => $profitOrLoss,
            ];
        }

        return view('custom_auth.dashboard', compact('report', 'projects', 'filterProjectId'));
    }
}
