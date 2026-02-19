<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function home(){
        return view('employee.home');
    }

    public function showCreate(){
        return view('employee.create');
    }

    public function create(Request $request){
        $request->validate([
            'start_date'=>'required|date',
            'end_date'=>'required|date',
            'leave_type'=>'required|in:sick,casual,earned',
            'reason'=>'required|string|max:255',
        ]);

        $start = Carbon::parse($request->start_date);
        $end   = Carbon::parse($request->end_date);

        $totalDays = 0;

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            if (!$date->isWeekend()) {
                $totalDays++;
            }
        }

        if ($totalDays === 0) {
            return back()->withErrors([
                'start_date' => 'Selected dates contain only weekends',
            ]);
        }

        Leave::create([
            'user_id'=>auth()->id(),
            'start_date'=>$request->start_date,
            'end_date'=>$request->end_date,
            'total_days'=>$totalDays,
            'leave_type'=>$request->leave_type,
            'reason'=>$request->reason,
            'status'=>'pending'
        ]);

        return redirect()->route('employee.show.leave.index');
    }

    public function index(Request $request){
        $query=auth()->user()->leaves()->orderBy('start_date','desc');
        
        if($request->filled('year')){
            $query->whereYear('start_date', $request->year);
        }

        if($request->filled('month')){
            $query->whereMonth('start_date', $request->month);
        }

        if($request->filled('day')){
            $query->whereDay('start_date', $request->day);
        }


        if($request->filled('status')){
            $query->where('status',$request->status);
        }

        $baseQuery=auth()->user()->leaves();

        if($request->filled('year')){
            $baseQuery->whereYear('start_date', $request->year);
        }

        if($request->filled('month')){
            $baseQuery->whereMonth('start_date', $request->month);
        }

        if($request->filled('day')){
            $baseQuery->whereDay('start_date', $request->day);
        }

        $count=$baseQuery->count();

        $approvedLeavesCount=(clone $baseQuery)
            ->where('status','approved')->count();

        $rejectedLeavesCount=(clone $baseQuery)
            ->where('status','rejected')->count();

        $pendingLeavesCount=(clone $baseQuery)
            ->where('status','pending')->count();

        $leaves=$query->get()->groupBy(function ($leave){
            return Carbon::parse($leave->start_date)->format('Y-m-d');
        });

        return view('employee.index', [
            'leaves'=>$leaves,
            'count'=>$count,
            'approvedLeavesCount'=>$approvedLeavesCount,
            'rejectedLeavesCount'=>$rejectedLeavesCount,
            'pendingLeavesCount'=>$pendingLeavesCount,
            'year'=>$request->year,
            'month'=>$request->month,
            'day'=>$request->day,
            'status'=>$request->status,
        ]);
    }

    public function show(Leave $leave){
        $this->authorizedLeaves($leave);
        
        $leave->load('user');
        return view('employee.show', compact('leave'));
    }

    public function showUpdate(Leave $leave){
        $this->authorizedLeaves($leave);

        if($leave->status!=='pending'){
            return redirect()->back()->with('error', 'Only pending leaves can be edited.');
        }
        // $leave->load('user');
        return view('employee.edit',compact('leave'));
    }

    public function update(Request $request, Leave $leave){
        $this->authorizedLeaves($leave);

        if($leave->status!=='pending'){
            return redirect()->back()->with('error', 'Only pending leaves can be edited.');
        }

        $request->validate([
            'start_date'=>'required|date',
            'end_date'=>'required|date',
            'leave_type'=>'required|in:sick,casual,earned',
            'reason'=>'required|string|max:255',
        ]);

        $start = Carbon::parse($request->start_date);
        $end   = Carbon::parse($request->end_date);

        // ✅ Recalculate total days (exclude weekends, include start & end)
        $totalDays = 0;

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            if (!$date->isWeekend()) {
                $totalDays++;
            }
        }

        if ($totalDays === 0) {
            return back()->withErrors([
                'start_date' => 'Selected dates contain only weekends.',
            ]);
        }

         $leave->update([
            'start_date' => $start,
            'end_date'   => $end,
            'total_days' => $totalDays, // 🔥 IMPORTANT
            'leave_type' => $request->leave_type,
            'reason'     => $request->reason,
        ]);

        return redirect()->route('employee.show.leave.index');
    }

    public function destroy(Leave $leave){
        $this->authorizedLeaves($leave);

        if($leave->status!=='pending'){
            return redirect()->back()->with('error', 'Only pending leaves can be edited.');
        }

        $leave->delete();

        return redirect()->route('employee.show.leave.index');
    }

    public function authorizedLeaves(Leave $leave){
        if($leave->user_id!==auth()->id()){
            abort(403);
        }
    }
}
