@extends(auth()->user()->role === 'admin' ? 'layouts.main' : 'layouts.master')

@section('title', 'Edit Profile')
@section('content')
    <section
        class="bg-glassLight dark:bg-glassDark backdrop-blur-2xl
           border border-white/30 dark:border-white/15
           rounded-[2.5rem] p-14
           shadow-neuLight dark:shadow-neuDark
           transition-all duration-500">

        <!-- ===== INTRO / LOGO ===== -->
        <div class="text-center mb-10">

            <div class="flex justify-center mb-6">
                <div
                    class="p-6 rounded-full shadow-lg
                bg-gradient-to-br
                   from-[#0f172a]
                   via-[#334155]
                   to-[#64748b]
                   text-white
                   backdrop-blur-md">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-10 h-10">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 11-7.5 0
                                                                                                                             3.75 3.75 0 017.5 0z
                                                                                                                             M4.5 20.25a7.5 7.5 0 0115 0" />
                    </svg>
                </div>
            </div>

            <h2 class="text-4xl font-extrabold tracking-tight mb-2">
                Edit Your Profile
            </h2>

            <p class="text-gray-700 dark:text-gray-400 max-w-md mx-auto">
                Keep your personal information up to date to ensure a smooth and secure experience.
            </p>

        </div>

        <!-- ===== SUCCESS MESSAGE ===== -->
        @if (session('message'))
            <div class="mb-6 text-green-600 text-center font-medium">
                {{ session('message') }}
            </div>
        @endif

        <!-- ===== FORM ===== -->
        <form method="POST" action="{{ route('update.profile.submit') }}" class="max-w-3xl mx-auto space-y-6">
            @csrf
            @method('PUT')

            <!-- Row 1: Name & Email -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="text-sm font-medium">Name</label>

                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                        class="w-full p-3 rounded-xl grey-glass
               @error('name')
                   border border-red-500/60
                   bg-red-500/5
                   dark:border-red-400/70
                    dark:bg-red-900/20
               @enderror">

                    @error('name')
                        <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01M12 5a7 7 0 100 14 7 7 0 000-14z" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                <div>
                    <label class="text-sm">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                        class="w-full p-3 rounded-xl grey-glass
                        @error('email')
                   border border-red-500/60
                   bg-red-500/5
               @enderror">

                    @error('email')
                        <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01M12 5a7 7 0 100 14 7 7 0 000-14z" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Row 2: Password & Phone -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="text-sm">Password</label>
                    <input type="password" name="password" placeholder="Leave blank to keep current"
                        class="w-full p-3 rounded-xl grey-glass
                        @error('password')
                   border border-red-500/60
                   bg-red-500/5
               @enderror">

                    @error('password')
                        <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01M12 5a7 7 0 100 14 7 7 0 000-14z" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm">Phone Number</label>
                    <input type="number" name="phone_no" value="{{ old('phone_no', $user->phone_no) }}"
                        class="w-full p-3 rounded-xl grey-glass
                        @error('phone_no')
                   border border-red-500/60
                   bg-red-500/5
               @enderror">

                    @error('phone_no')
                        <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01M12 5a7 7 0 100 14 7 7 0 000-14z" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Row 3: Join Date (single field, full width) -->
            <div>
                <label class="text-sm">Join Date</label>
                <input type="date" name="join_date" value="{{ old('join_date', $user->join_date) }}"
                    class="w-full p-3 rounded-xl grey-glass
                    @error('join_date')
                   border border-red-500/60
                   bg-red-500/5
               @enderror">

                @error('join_date')
                    <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01M12 5a7 7 0 100 14 7 7 0 000-14z" />
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Row 4: Department & Designation -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Department -->
                <select id="department" name="department_id"
                    class="w-full p-3 rounded-xl grey-glass
                    {{ auth()->user()->role === 'admin' ? 'opacity-60 cursor-not-allowed' : '' }}"
                    {{ auth()->user()->role === 'admin' ? 'disabled' : '' }}>

                    <option value="">Select Department</option>

                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}"
                            {{ $user->department_id == $department->id ? 'selected' : '' }}>
                            {{ $department->depart_name }}
                        </option>
                    @endforeach
                </select>



                <!-- Designation -->
                <select id="designation" name="designation_id"
                    class="w-full p-3 rounded-xl grey-glass
                    {{ auth()->user()->role === 'admin' ? 'opacity-60 cursor-not-allowed' : '' }}"
                    {{ auth()->user()->role === 'admin' ? 'disabled' : '' }}>

                    <option value="">Select Designation</option>
                </select>



                <script>
                    document.addEventListener('DOMContentLoaded', function() {

                        const departmentSelect = document.getElementById('department');
                        const designationSelect = document.getElementById('designation');

                        const selectedDepartmentId = "{{ $user->department_id }}";
                        const selectedDesignationId = "{{ $user->designation_id }}";

                        function loadDesignations(departmentId, selectedDesignation = null) {

                            designationSelect.innerHTML = '<option value="">Loading...</option>';

                            if (!departmentId) {
                                designationSelect.innerHTML = '<option value="">Select Designation</option>';
                                return;
                            }

                            fetch(`/departments/${departmentId}/designations`)
                                .then(response => response.json())
                                .then(data => {
                                    designationSelect.innerHTML = '<option value="">Select Designation</option>';

                                    data.forEach(designation => {
                                        const option = document.createElement('option');
                                        option.value = designation.id;
                                        option.textContent = designation.title;

                                        if (designation.id == selectedDesignation) {
                                            option.selected = true;
                                        }

                                        designationSelect.appendChild(option);
                                    });
                                })
                                .catch(error => console.error(error));
                        }

                        // 🔹 Load on page load (EDIT MODE)
                        if (selectedDepartmentId) {
                            loadDesignations(selectedDepartmentId, selectedDesignationId);
                        }

                        // 🔹 Load on department change
                        departmentSelect.addEventListener('change', function() {
                            loadDesignations(this.value, null);
                        });

                    });
                </script>



            </div>


            <!-- Action -->
            <div class="flex justify-center pt-4">
                <button type="submit"
                    class="px-8 py-3 rounded-full
                   bg-black text-white
                   dark:bg-white dark:text-black
                   font-medium hover:scale-105 transition">
                    Update Profile
                </button>
            </div>
        </form>


    </section>
@endsection
