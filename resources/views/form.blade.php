@include('layouts.header')
<div class="container">
    <form action="{{ url('/') }}/registration" method="POST">
        @csrf
        <x-input name="name" label="Enter Name" type="text" />
        <x-input name="email" label="Enter Email" type="email" />
        <x-input name="password" label="Enter Password" type="password" />
        <x-input name="confirm_password" label="Confirm Password" type="password" />
        <x-input name="country" label="Country" type="text" />
        <x-input name="state" label="State" type="text" />

        <div class="form-floating">
            <textarea name="address" class="form-control" id="floatingTextarea"></textarea>
            <label for="floatingTextarea">Address</label>
        </div>
        <div class="form-check-inline">
            <div class="mb-3">
                <input class="form-check-input" type="radio" name="gender" id="gender" value="M">
                <label class="form-check-label" for="">
                    Male
                </label>

                <input class="form-check-input" type="radio" name="gender" id="gender" value="F">
                <label class="form-check-label" for="">
                    Female
                </label>
            </div>
        </div>
        <x-input name="dob" label="DOB" type="date" />


        <!-- <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" class="form-control" id="name" value="{{ old('name') }}">
            <span class="text-danger">
                @error('name')
                    {{ $message }}
                @enderror
            </span>
            
        </div> -->
        <!-- <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}">
            <span class="text-danger">
                @error('email')
                    {{ $message }}
                @enderror
            </span>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="password" value="{{ old('password') }}">
            <span class="text-danger">
                @error('password')
                    {{ $message }}
                @enderror
            </span>
        </div>
        <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" name="confirm_password" id="confirm_password" value="{{ old('confirm_password') }}">
            <span class="text-danger">
                @error('confirm_password')
                    {{ $message }}
                @enderror
            </span>
        </div> -->
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@include('layouts.footer')