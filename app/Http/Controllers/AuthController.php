<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Designation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister(){
        return view('auth.register');
    }

    public function register(Request $request){
        // 1. Validation
        $request->validate([
            'name'=>'required|string',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6|max:14',
        ]);

        // 2. Create User
        $user=User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password),
            'role'=>'employee',
            'join_date'=>Carbon::now()->toDateString(),
        ]);

        // 3. Auto Login
        Auth::login($user);

        return redirect()->route('employee.home');
    }

    public function showLogin(){
        return view('auth.login');
    }

    public function login(Request $request){
        // 1. Validation
        $credencials=$request->validate([
            'email'=>'required|email',
            'password'=>'required|min:6|max:14'
        ]);

        // 2. Attempt Login
        if(Auth::attempt($credencials)){
            $request->session()->regenerate();

            if(auth()->user()->role==='employee'){
                return redirect()->route('employee.home');
            }

            if(auth()->user()->role==='admin'){
                return redirect()->route('admin.home');
            }
        }

        return back()->withErrors([
            'email' => 'Invalid login credentials.',
        ]);
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }

    public function showUpdateProfile(){
        $user=Auth::user();
        $departments=Department::all();
        $designations=Designation::all();
        return view('auth.profile-edit', compact('user', 'departments', 'designations'));
    }

    public function update(Request $request){
        $user=Auth::user();

        $rules=[
            'name'=>'required|string',
            'email'=>'required|email|unique:users,email,' . $user->id,
            'password'=>'nullable|min:6|max:14',
            'phone_no'=>'nullable|string|max:10',
        ];

        if($user->role==='employee'){
            $rules['department_id']='nullable|exists:departments,id';
            $rules['designation_id']='nullable|exists:designations,id';
        }

        $request->validate($rules);


        $data=[
            'name'=>$request->name,
            'email'=>$request->email,
            'phone_no'=>$request->phone_no,
            'department_id'=>$request->department_id,
            'designation_id'=>$request->designation_id,
        ];

        if($user->role==='employee'){
            $data['department_id']=$request->department_id;
            $data['designation_id']=$request->designation_id;
        }

        if($request->filled('password')){
            $data['password']=bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('show.update.profile')->with('message', 'Profile updated successfully');
    }

    public function getDesignations($departmentId)
    {
        return response()->json(
            Designation::where('department_id', $departmentId)->get()
        );
    }
}
