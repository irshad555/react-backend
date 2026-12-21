@extends('admin.layouts.app', ['pagetitle' => 'Profile'])

@section('title', 'Profile')

@section('content')
<!-- Start Container Fluid -->
<div class="container-fluid">

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body p-4">
                    <ul class="nav nav-tabs nav-justified">
                        <li class="nav-item">
                            <a href="#homeTabsJustified" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                <span class="d-block d-sm-none"><i class="bx bx-home"></i></span>
                                <span class="d-none d-sm-block">Profile Image</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#profileTabsJustified" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                <span class="d-block d-sm-none"><i class="bx bx-user"></i></span>
                                <span class="d-none d-sm-block">Change Password</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#messagesTabsJustified" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                <span class="d-block d-sm-none"><i class="bx bx-envelope"></i></span>
                                <span class="d-none d-sm-block">Personal Information</span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content pt-2 text-muted">
                        <div class="tab-pane show active" id="homeTabsJustified">
                            <div class="col-lg-6">
                                <!-- <h4 class="mb-3 fw-semibold fs-16">Profile Updation</h4> -->
                                <form id="profileForm" class="row g-3" enctype="multipart/form-data">
                                    @csrf
                                    <div class="text-center col-lg-8">
                                        <div class="profile-pic-wrapper d-inline-block">
                                            <img src="{{ $user->image ? asset('storage/'.$user->image) : asset('admin-assets/images/users/dummy-avatar.jpg') }}"
                                                id="profileImage" class="profile-pic" alt="Profile">

                                            <label for="imageUpload" class="upload-button">✏️</label>
                                            <input id="imageUpload" name="image" type="file" accept="image/*">
                                        </div>

                                        <span class="text-label d-block mt-2">{{ $user->name ?? '' }}</span>

                                        <div class="mt-3">
                                            <button class="btn btn-primary" type="submit">Update Profile</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane" id="profileTabsJustified">
                            <div class="row">
                                <div class="col-lg-6">
                                    <form id="changePassword">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="old_password" class="form-label">Old password</label>
                                            <input id="old_password" name="old_password" type="password" class="form-control" placeholder="Enter Old password">
                                            <span class='old_password-validation error-validation' style="color:red;"></span>
                                        </div>
                                        <div class="mb-3">
                                            <label for="new_password" class="form-label">New Password</label>
                                            <input id="new_password" name="new_password" type="password" class="form-control" placeholder="New Password">
                                            <span class='new_password-validation error-validation' style="color:red;"></span>
                                        </div>
                                        <div class="mb-3">
                                            <label for="confirm_password" class="form-label">Confirm Password</label>
                                            <input id="confirm_password" name="confirm_password" type="password" class="form-control" placeholder="Confirm Password">
                                            <span class='confirm_password-validation error-validation' style="color:red;"></span>
                                        </div>
                                        <div class="mt-3">
                                            <button type="submit" class="btn btn-primary">Reset</button>
                                        </div>
                                    </form>
                                </div> <!-- end col -->
                            </div>
                        </div>
                        <div class="tab-pane" id="messagesTabsJustified">
                            <div class="card p-4">
                                <h4 class="mb-4 fw-semibold fs-16">Personal Information</h4>
                                <form id="profileSubmit">
                                    @csrf
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item d-flex align-items-center">
                                            <span style="width: 120px;">Full Name :</span>
                                            <input type="text" id="name" name="name" class="form-control border-0 p-0 text-muted" value="{{ $user->name ?? '' }}">
                                            <span class="name-validation error-validation" style="color: red;"></span>
                                        </div>
                                        <div class="list-group-item d-flex align-items-center">
                                            <span style="width: 120px;">Email :</span>
                                            <input type="email" id="email" name="email" class="form-control border-0 p-0 text-muted" value="{{ $user->email ?? '' }}">
                                            <span class="email-validation error-validation" style="color: red;"></span>
                                        </div>
                                        <div class="list-group-item d-flex align-items-center">
                                            <span style="width: 120px;">Username :</span>
                                            <input type="text" id="username" name="username" class="form-control border-0 p-0 text-muted" value="{{ $user->username ?? '' }}">
                                            <span class="username-validation error-validation" style="color: red;"></span>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- End Container Fluid -->
@endsection

@push('styles')

<style>
    .profile-pic-wrapper {
        position: relative;
        width: 150px;
        height: 150px;
    }

    .profile-pic {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ddd;
    }

    .upload-button {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: white;
        border: 1px solid #ccc;
        border-radius: 50%;
        padding: 5px;
        cursor: pointer;
    }

    .upload-button:hover {
        background: #f0f0f0;
    }

    input[type="file"] {
        display: none;
    }

    .text-label {
        font-size: 14px;
        color: #1a237e;
    }

    .btn-personal-style {
        margin-top: 29px;
    }
</style>

@endpush

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const imageUpload = document.getElementById("imageUpload");
    const profileImage = document.getElementById("profileImage");

    imageUpload.addEventListener("change", function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                profileImage.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<script>
    $(document).on('submit', '#profileForm', function(e) {
        e.preventDefault();

        let formData = new FormData(this);
        formData.append('_method', 'PUT');

        $.ajax({
            url: "{{ route('admin.profile-update.image') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                Swal.fire({
                    title: 'Updating...',
                    text: 'Please wait while we update your profile.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });
            },
            success: function(response) {
                Swal.close();

                if (response.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    if (response.image_url) {
                        $('#profileImage').attr('src', response.image_url + '?' + new Date().getTime());
                    }
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'No Changes',
                        text: response.message
                    });
                }
            },
            error: function(xhr) {
                Swal.close();

                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = xhr.responseJSON.errors;
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        html: Object.values(errors).join("<br>")
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong!'
                    });
                }
            }
        });
    });
    // $(document).on('submit', '#profileForm', function(e) {
    //     e.preventDefault();

    //     let formData = new FormData(this);

    //     // If no file selected, skip appending image
    //     let fileInput = $('#imageUpload')[0].files[0];
    //     if (!fileInput) {
    //         Swal.fire({
    //             icon: 'info',
    //             title: 'No File Selected',
    //             text: 'Please choose an image before updating.'
    //         });
    //         return;
    //     }

    //     formData.append('_method', 'PUT');

    //     $.ajax({
    //         url: "{{ route('admin.profile-update.image') }}",
    //         type: "POST",
    //         data: formData,
    //         contentType: false,
    //         processData: false,
    //         beforeSend: function() {
    //                 Swal.fire({
    //                     title: 'Updating...',
    //                     text: 'Please wait while we update your profile.',
    //                     allowOutsideClick: false,
    //                     didOpen: () => {
    //                         Swal.showLoading()
    //                     }
    //                 });  
    //             },
    //             success: function(response) {
    //                 Swal.close();

    //                 if (response.status) {
    //                     Swal.fire({
    //                         icon: 'success',
    //                         title: 'Updated!',
    //                         text: response.message,
    //                         timer: 2000,
    //                         showConfirmButton: false
    //                     });

    //                     if (response.image_url) {
    //                         $('#profileImage').attr('src', response.image_url + '?' + new Date().getTime());
    //                     }
    //                 } else {
    //                     Swal.fire({
    //                         icon: 'info',
    //                         title: 'No Changes',
    //                         text: response.message
    //                     });
    //                 }
    //             },
    //             error: function(xhr) {
    //                 Swal.close();

    //                 if (xhr.responseJSON && xhr.responseJSON.errors) {
    //                     let errors = xhr.responseJSON.errors;
    //                     Swal.fire({
    //                         icon: 'error',
    //                         title: 'Validation Error',
    //                         html: Object.values(errors).join("<br>")
    //                     });
    //                 } else {
    //                     Swal.fire({
    //                         icon: 'error',
    //                         title: 'Oops...',
    //                         text: 'Something went wrong!'
    //                     });
    //                 }
    //             }
    //     });
    // });


    $(document).on('submit', '#profileSubmit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);
        formData.append('_method', 'PUT');

        $.ajax({
            url: "{{ route('admin.profile-update') }}", // Change to your route
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                Swal.fire({
                    title: 'Updating...',
                    text: 'Please wait while we update your profile.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response) {
                Swal.close();

                if (response.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // Optionally update form values if needed
                    $('#name').val(response.user.name);
                    $('#email').val(response.user.email);
                    $('#username').val(response.user.username);
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'No Changes',
                        text: response.message
                    });
                }
            },
            error: function(xhr) {
                Swal.close();

                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = xhr.responseJSON.errors;

                    // Clear previous error messages
                    $('.error-validation').text('');

                    // Show errors next to each input
                    if (errors.name) $('.name-validation').text(errors.name[0]);
                    if (errors.email) $('.email-validation').text(errors.email[0]);
                    if (errors.username) $('.username-validation').text(errors.username[0]);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong!'
                    });
                }
            }
        });
    });


    $(document).ready(function() {
        $("#changePassword").on("submit", function(e) {
            e.preventDefault();

            // clear old error messages
            $(".error-validation").text("");

            $.ajax({
                url: "{{ route('admin.change-password') }}", // ✅ matches your route
                type: "POST", // still POST
                data: $(this).serialize() + "&_method=PUT", // ✅ send PUT override
                success: function(response) {
                    if (response.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 2000
                        });
                        $("#changePassword")[0].reset(); // reset form
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: response.message,
                        });
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            $("." + key + "-validation").text(value[0]);
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Something went wrong. Please try again later.',
                        });
                    }
                }
            });
        });
    });
</script>


@endpush