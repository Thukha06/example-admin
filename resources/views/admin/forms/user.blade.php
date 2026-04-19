<!-- form start -->
<form action="{{ $mode == 'edit' ? route('users.update', $user->id) : route('register.store') }}" method="post"
    enctype="multipart/form-data">
    @csrf
    @if ($mode == 'edit')
        @method('PUT')
    @endif

    <div class="card-body">
        <div class="form-group">
            <div class="row">
                <div class="col-4">
                    <label for="name">Username</label>
                    <span class="badge bg-danger">Required</span>
                    <input type="text" name="name" class="form-control" id="name"
                        value="{{ old('name', $user->name ?? '') }}" placeholder="Enter username">
                </div>
                <div class="col-8">
                    <label for="email">Email address</label>
                    <span class="badge bg-danger">Required</span>
                    <input type="email" name="email" class="form-control" id="email"
                        value="{{ old('email', $user->email ?? '') }}" placeholder="Enter email">
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <div class="col-6">
                    <label for="password">Password</label>
                    <span class="badge bg-danger">Required</span>
                    <input type="password" name="password" class="form-control" id="password" placeholder="Password">
                </div>
                <div class="col-6">
                    <label for="password_confirmation">Confirm Password</label>
                    <span class="badge bg-danger">Required</span>
                    <input type="password" name="password_confirmation" class="form-control" id="password_confirmation"
                        placeholder="Password">
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <div class="col-6">
                    <label for="profile_image">Profile Image</label>

                    <div class="custom-file">
                        <input type="file" name="pfimage" class="custom-file-input" id="profile_image">
                        <label class="custom-file-label" for="profile_image">Choose file</label>
                    </div>
                </div>
                <div class="col-6">
                    <label>Date of Birth:</label>
                    <div class="input-group date" id="date_of_birth" data-target-input="nearest">
                        <input type="text" name="date_of_birth"
                            value="{{ old('date_of_birth', $user->profile?->date_of_birth ?? null) ?? date('Y-m-d') }}"
                            class="form-control datetimepicker-input" data-target="#date_of_birth" />
                        <div class="input-group-append" data-target="#date_of_birth" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6">
                <!-- checkbox -->
                <div class="form-group">
                    <label>Role</label>

                    @foreach ($roles as $role)
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" name="role[]" type="checkbox"
                                id="checkbox_{{ $role->name }}" value="{{ $role->id }}"
                                {{ in_array($role->id, old('role', isset($user) ? $user->roles->pluck('id')->toArray() : [])) ? 'checked' : '' }}>
                            <label for="checkbox_{{ $role->name }}"
                                class="custom-control-label">{{ ucfirst($role->name) }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-sm-6">
                <!-- radio -->
                <div class="form-group">
                    <label>Gender</label>
                    <span class="badge bg-danger">Required</span>
                    <div class="custom-control custom-radio">
                        <input class="custom-control-input" name="gender" type="radio" id="radio_btn_male"
                            value="Male" {{ old('gender', $user->profile?->gender ?? '') == 'Male' ? 'checked' : '' }}>
                        <label for="radio_btn_male" class="custom-control-label">
                            Male
                        </label>
                    </div>
                    <div class="custom-control custom-radio">
                        <input class="custom-control-input" name="gender" type="radio" id="radio_btn_female"
                            value="Female" {{ old('gender', $user->profile?->gender ?? '') == 'Female' ? 'checked' : '' }}>
                        <label for="radio_btn_female" class="custom-control-label">
                            Female
                        </label>
                    </div>
                    <div class="custom-control custom-radio">
                        <input class="custom-control-input" name="gender" type="radio" id="radio_btn_other"
                            value="Other" {{ old('gender', $user->profile?->gender ?? '') == 'Other' ? 'checked' : '' }}>
                        <label for="radio_btn_other" class="custom-control-label">
                            Other
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Department</label>
                    <span class="badge bg-danger">Required</span>
                    <select class="form-control select2" name="department" style="width: 100%;">
                        <option value="Civil"
                            {{ old('department', $user->profile?->department ?? '') == 'Civil' ? 'selected' : '' }}
                            selected="selected">
                            Civil
                        </option>
                        <option value="Mechanical"
                            {{ old('department', $user->profile?->department ?? '') == 'Mechanical' ? 'selected' : '' }}>
                            Mechanical
                        </option>
                        <option value="Electrical Power"
                            {{ old('department', $user->profile?->department ?? '') == 'Electrical Power' ? 'selected' : '' }}>
                            Electrical Power
                        </option>
                        <option value="Electronic"
                            {{ old('department', $user->profile?->department ?? '') == 'Electronic' ? 'selected' : '' }}>
                            Electronic
                        </option>
                        <option value="IT & Data Science"
                            {{ old('department', $user->profile?->department ?? '') == 'IT & Data Science' ? 'selected' : '' }}>
                            IT & Data Science
                        </option>
                        <option value="Chemical"
                            {{ old('department', $user->profile?->department ?? '') == 'Chemical' ? 'selected' : '' }}>
                            Chemical
                        </option>
                        <option value="Petroleoum"
                            {{ old('department', $user->profile?->department ?? '') == 'Petroleoum' ? 'selected' : '' }}>
                            Petroleoum
                        </option>
                    </select>
                </div>
                <!-- /.form-group -->
            </div>
            <!-- /.col -->
            <div class="col-md-6">
                <div class="form-group">
                    <label>Subjects</label>
                    <select class="select2" name="subject[]" multiple="multiple" data-placeholder="Select a Subject"
                        style="width: 100%;">

                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                {{ in_array($subject->id, old('subject', isset($user) ? $user->subjects->pluck('id')->toArray() : [])) ? 'selected' : '' }}>
                                {{ $subject->code }}
                            </option>
                        @endforeach

                    </select>
                </div>
                <!-- /.form-group -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->

        <div class="row">
            <div class="col-12">
                <!-- textarea -->
                <div class="form-group">
                    <label>Biography</label>
                    <textarea name="bio" class="form-control" rows="3" placeholder="Enter ...">{{ old('bio', $user->profile?->bio ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="form-group">
                    <label>Status: </label>
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" name="status" value="1"
                        {{ old('status', $user->profile->status ?? false) ? 'checked' : '' }} data-bootstrap-switch>
                </div>
            </div>
        </div>
    </div>
    <!-- /.card-body -->

    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
