@extends('layouts.patient')

@section('title', __('patient.profile.edit_profile'))

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ __('patient.profile.edit_profile') }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('patient.profile.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> {{ __('patient.common.back') }}
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Profile Picture Upload -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ __('patient.profile.upload_photo') }}</h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    @if(auth()->user()->profile_picture)
                        <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                             alt="Current Profile Picture" 
                             class="rounded-circle img-fluid"
                             style="width: 150px; height: 150px; object-fit: cover;"
                             id="currentPhoto">
                    @else
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                             style="width: 150px; height: 150px; font-size: 3rem;"
                             id="currentPhoto">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                
                <form action="{{ route('patient.profile.upload-photo') }}" method="POST" enctype="multipart/form-data" id="photoForm">
                    @csrf
                    <div class="mb-3">
                        <input type="file" 
                               id="profilePicture" 
                               name="profile_picture" 
                               class="form-control"
                               accept="image/*"
                               onchange="previewPhoto(event)">
                        <div class="form-text">
                            {{ __('patient.forms.required') }}: JPEG, PNG, JPG (Max 2MB)
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-upload me-1"></i> {{ __('patient.profile.upload_photo') }}
                    </button>
                </form>
                
                @if(auth()->user()->profile_picture)
                    <form action="{{ route('patient.profile.remove-photo') }}" method="POST" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-trash me-1"></i> {{ __('patient.profile.remove_photo') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Edit Form -->
    <div class="col-lg-8">
        <form method="POST" action="{{ route('patient.profile.update') }}">
            @csrf
            @method('PUT')
            
            <!-- Personal Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>{{ __('patient.profile.personal_info') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">
                                {{ __('patient.profile.full_name') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', auth()->user()->name) }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                {{ __('patient.profile.email') }} <span class="text-danger">*</span>
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', auth()->user()->email) }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="phone" class="form-label">
                                {{ __('patient.profile.phone') }} <span class="text-danger">*</span>
                            </label>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', auth()->user()->phone) }}" 
                                   required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="date_of_birth" class="form-label">
                                {{ __('patient.profile.date_of_birth') }}
                            </label>
                            <input type="date" 
                                   id="date_of_birth" 
                                   name="date_of_birth" 
                                   class="form-control @error('date_of_birth') is-invalid @enderror" 
                                   value="{{ old('date_of_birth', auth()->user()->date_of_birth?->format('Y-m-d')) }}">
                            @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="gender" class="form-label">
                                {{ __('patient.profile.gender') }}
                            </label>
                            <select id="gender" 
                                    name="gender" 
                                    class="form-select @error('gender') is-invalid @enderror">
                                <option value="">{{ __('patient.forms.select') }}</option>
                                <option value="male" {{ old('gender', auth()->user()->gender) === 'male' ? 'selected' : '' }}>
                                    {{ __('patient.gender.male') }}
                                </option>
                                <option value="female" {{ old('gender', auth()->user()->gender) === 'female' ? 'selected' : '' }}>
                                    {{ __('patient.gender.female') }}
                                </option>
                                <option value="other" {{ old('gender', auth()->user()->gender) === 'other' ? 'selected' : '' }}>
                                    {{ __('patient.gender.other') }}
                                </option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label for="address" class="form-label">
                                {{ __('patient.profile.address') }}
                            </label>
                            <textarea id="address" 
                                      name="address" 
                                      class="form-control @error('address') is-invalid @enderror" 
                                      rows="2">{{ old('address', auth()->user()->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Medical Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-heartbeat me-2"></i>{{ __('patient.profile.medical_info') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="blood_type" class="form-label">
                                {{ __('patient.profile.blood_type') }}
                            </label>
                            <select id="blood_type" 
                                    name="blood_type" 
                                    class="form-select @error('blood_type') is-invalid @enderror">
                                <option value="">{{ __('patient.forms.select') }}</option>
                                <option value="A+" {{ old('blood_type', auth()->user()->blood_type) === 'A+' ? 'selected' : '' }}>A+</option>
                                <option value="A-" {{ old('blood_type', auth()->user()->blood_type) === 'A-' ? 'selected' : '' }}>A-</option>
                                <option value="B+" {{ old('blood_type', auth()->user()->blood_type) === 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B-" {{ old('blood_type', auth()->user()->blood_type) === 'B-' ? 'selected' : '' }}>B-</option>
                                <option value="AB+" {{ old('blood_type', auth()->user()->blood_type) === 'AB+' ? 'selected' : '' }}>AB+</option>
                                <option value="AB-" {{ old('blood_type', auth()->user()->blood_type) === 'AB-' ? 'selected' : '' }}>AB-</option>
                                <option value="O+" {{ old('blood_type', auth()->user()->blood_type) === 'O+' ? 'selected' : '' }}>O+</option>
                                <option value="O-" {{ old('blood_type', auth()->user()->blood_type) === 'O-' ? 'selected' : '' }}>O-</option>
                            </select>
                            @error('blood_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="emergency_contact" class="form-label">
                                {{ __('patient.profile.emergency_contact') }}
                            </label>
                            <input type="tel" 
                                   id="emergency_contact" 
                                   name="emergency_contact" 
                                   class="form-control @error('emergency_contact') is-invalid @enderror" 
                                   value="{{ old('emergency_contact', auth()->user()->emergency_contact) }}"
                                   placeholder="{{ __('patient.forms.optional') }}">
                            @error('emergency_contact')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label for="allergies" class="form-label">
                                {{ __('patient.profile.allergies') }}
                            </label>
                            <textarea id="allergies" 
                                      name="allergies" 
                                      class="form-control @error('allergies') is-invalid @enderror" 
                                      rows="2"
                                      placeholder="{{ __('patient.forms.optional') }}">{{ old('allergies', auth()->user()->allergies) }}</textarea>
                            @error('allergies')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label for="medications" class="form-label">
                                {{ __('patient.profile.medications') }}
                            </label>
                            <textarea id="medications" 
                                      name="medications" 
                                      class="form-control @error('medications') is-invalid @enderror" 
                                      rows="2"
                                      placeholder="{{ __('patient.forms.optional') }}">{{ old('medications', auth()->user()->medications) }}</textarea>
                            @error('medications')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('patient.profile.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> {{ __('patient.forms.cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> {{ __('patient.profile.save_changes') }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function previewPhoto(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('currentPhoto');
    
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="rounded-circle img-fluid" style="width: 150px; height: 150px; object-fit: cover;">`;
        };
        reader.readAsDataURL(file);
    }
}

// Auto-submit photo form when file is selected
document.getElementById('profilePicture')?.addEventListener('change', function(e) {
    if (e.target.files.length > 0) {
        // You can auto-submit or let user click the upload button
        console.log('Photo selected for upload');
    }
});
</script>
@endpush
