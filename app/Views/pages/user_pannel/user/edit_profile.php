<?= $this->extend('all_template/layout') ?>
<?= $this->section('main_content') ?>
<div class="card panel_card p-3" style="min-height: calc(100vh - 81px);">
    <div class="d-flex align-items-center mb-4">
        <h4 class="text-primary mt-4 fw-bold" style="padding-left: 20px;">Edit Profile</h4>
    </div>
    <!-- Form  -->
    <form action="<?php echo base_url('user/save-edit-profile') ?>" method="post">
        <div class="row">
            <!-- Username -->
            <div class="col-md-6 mb-4">
                <label class="form-label passenger_form_label color_primary mb-1">Username<span class="required_show">*</span></label>
                <input type="text" class="form-control passenger_form_input" required value="<?= $userrecord['username'] ?>" placeholder="Atif" name="first_name">
            </div>

            <!-- Gender -->
            <div class="col-md-6 mb-4">
                <label class="form-label passenger_form_label color_primary mb-1">Gender<span class="required_show">*</span></label>
                <select class="form-select passenger_form_select_input passenger_form_input" required name="gender">
                    <option disabled selected>Sele your Gender</option>
                    <option value='male' <?= (!empty($userrecord) && isset($userrecord['gender']) && $userrecord['gender'] == 'male') ? 'selected' : ''  ?>>Male</option>
                    <option value="female" <?= (!empty($userrecord) && isset($userrecord['gender']) && $userrecord['gender'] == 'female') ? 'selected' : ''  ?>>Female</option>
                </select>
            </div>

            <!-- Date of birth -->
            <div class="col-md-6 mb-4">
                <label class="form-label passenger_form_label color_primary mb-1">Date of birth</label>
                <input type="date" class="form-control passenger_form_input" placeholder="Enter your dob" name="date_of_birth"
                    value="<?= !empty($userrecord) && isset($userrecord['dateofbirth']) ? $userrecord['dateofbirth'] : '' ?>">
            </div>

            <!-- Email -->
            <div class="col-md-6 mb-4">
                <label class="form-label passenger_form_label color_primary mb-1">Email<span class="required_show">*</span></label>
                <input type="text" class="form-control passenger_form_input" readonly required placeholder="atifkhan@gmail.com" name="email" value="<?= $userrecord['email'] ?>">
            </div>

            <!-- Phone Number -->
            <div class="col-md-6 mb-4">
                <label class="form-label passenger_form_label color_primary mb-1">Phone Number<span class="required_show">*</span></label>
                <input type="text" class="form-control passenger_form_input" required placeholder="Enter your Phone Number"
                    min='0' id="numberInput" pattern="[0-9]+" name="phone_no"
                    title="Please enter numbers only"
                    value="<?= !empty($userrecord) && isset($userrecord['phone_no']) ? $userrecord['phone_no'] : '' ?>">

                <?php
                /********Start Show Name Validation Error*********/
                if (!empty($fieldErrors['phone_no'])) : ?>
                    <p class="text-danger">
                        <?= $fieldErrors['phone_no']; ?>
                    </P>
                <?php
                endif
                /********End Name Validation Error*********/
                ?>
            </div>

            <!-- Country -->
            <div class="col-md-6 mb-4">
                <label class="form-label passenger_form_label color_primary mb-1">Country</label>
                <select class="form-select passenger_form_select_input passenger_form_input" name="country_id" id="countrySelect">
                    <option value="">Select country</option>
                    <?php foreach (get_countries_list() as $country) : ?>
                        <option value="<?= $country['id']; ?>"><?= esc($country['country_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Address -->
            <div class="col-md-12 mb-4">
                <label class="form-label passenger_form_label color_primary mb-1">Address</label>
                <textarea class="form-control passenger_form_input h-auto" name="address" rows="4" placeholder="House#123">
                    <?= !empty($userrecord) && isset($userrecord['address']) ? $userrecord['address'] : '' ?>
                </textarea>
            </div>

            <!-- Profile Image -->
            <div class="col-md-12 mb-4">
                <label class="form-label passenger_form_label color_primary mb-1">
                    Profile Image
                </label>
                <div action="upload" id="profile-pic" class="dropzone dropzone_main needsclick dz-clickable">
                    <div class="dz-message needsclick">
                        <span class="text">
                            <?php
                            if (!empty($userrecord['profile_pic'])) {
                                $image = base_url('uploads/profile/images/' . $userrecord['profile_pic']);
                                $style = 'width:150px; height:150px;';
                            } else {
                                $image = base_url('assets/img/svg/panel_svg/upload_icon.svg');
                                $style = '';
                            }
                            ?>
                            <img style="<?= $style ?>" src="<?= $image ?>" alt="">
                            <span class="text_light">Drag and drop Cover image, or <span class="text_orange">Browse</span></span>
                        </span>
                    </div>
                </div>
                <input type="hidden" id="profile-image" value="" name="profile_img">
                <input type="hidden" name="is_service" id="is_service_input" value="false">
            </div>
            
            <!-- Save Button  -->
            <div class="col-md-12 mb-4 text-end">
                <button type="submit" class="btn btn-primary px-4">Save</button>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
<?= $this->section('extraScript') ?>
<script src="<?= base_url('assets/js/custom_libs/images_upload.js') ?>"></script>
<script src="https://rawgit.com/enyo/dropzone/master/dist/dropzone.js"></script>
<script>
    $(document).ready(function() {

        // Form submission validation
        $('form').on('submit', function(event) {
            var countrySelect = $('#countrySelect').val();
            if (countrySelect === "") {
                alert('Please select a country.');
                event.preventDefault(); // Prevent form submission
            }
        });

        // Input validation for phone number
        var numberInput = document.getElementById('phone_no');
        numberInput.addEventListener('input', function(event) {
            // Get the input value
            var inputValue = event.target.value;

            // Remove all non-numeric characters except '+'
            inputValue = inputValue.replace(/[^0-9+]/g, '');

            // Update the input value
            event.target.value = inputValue;
        });

        // jQuery validation
        $('form').validate({
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            rules: {
                username: {
                    required: true,
                },
                fathername: {
                    required: true,
                },
                email: {
                    required: true,
                    email: true
                },
                phone_no: {
                    required: true,
                    minlength: 9
                },
                whatsapp: {
                    required: true
                },
                skype: {
                    required: false
                },
                address: {
                    required: true
                },
                classes_per_week: {
                    required: true
                },
                contact_time: {
                    required: true
                },
                teacher_gender: {
                    required: true
                },
                country: {
                    required: true
                },
                state: {
                    required: true
                },
                language: {
                    required: true
                },
                courses: {
                    required: true
                },
                referred: {
                    required: true
                },
                agree_terms: {
                    required: true
                }
            },
            messages: {
                username: {
                    required: "Student Name is required",
                },
                fathername: {
                    required: "Guardian/Parent Name is required",
                },
                email: {
                    required: "Email is required",
                    email: "Please enter a valid email address"
                },
                phone_no: {
                    required: "Phone number is required",
                    minlength: "Mobile Number must be at least 9 characters long"
                },
                whatsapp: {
                    required: "Whatsapp number is required"
                },
                skype: {
                    required: "Skype ID is optional"
                },
                address: {
                    required: "Address is required"
                },
                classes_per_week: {
                    required: "Classes per week is required"
                },
                contact_time: {
                    required: "Best contact time is required"
                },
                teacher_gender: {
                    required: "Please select a gender for the teacher",
                },
                country: {
                    required: "Country selection is required",
                },
                state: {
                    required: "State/Province is required",
                },
                language: {
                    required: "Language selection is required",
                },
                courses: {
                    required: "Please select a course",
                },
                referred: {
                    required: "Please specify how you were referred",
                },
                agree_terms: {
                    required: "You must agree to the terms and conditions"
                }
            },
            submitHandler: function(form) {
                form.submit();
            }
        });

        // File uploader initialization
        initializeFileUploader(
            '#profile-pic',
            '<?php echo base_url('admin/upload-resized-images') ?>',
            '<?= base_url() ?>',
            1,
            '#profile-image',
            'image/jpeg,image/png,image/jpg', {
                'directory': 'uploads/profile/images/',
                'dir_folder': 'images',
                'dimensionsWithPath': JSON.stringify([{
                    thumbnail_path: 'thumbnail40-40',
                    width: '40',
                    height: '40'
                }])
            }
        );
    });
</script>
<?= $this->endSection() ?>