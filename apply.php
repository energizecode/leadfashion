<?php
session_start();
$page_title = 'Apply - Lead Fashion Model Application';
include 'includes/header.php';
?>

<main class="container">
    <div class="apply-form-container">
        <h2>Model Application Form</h2>
        <form method="POST" action="submit_application.php" enctype="multipart/form-data" class="form-group">
            <input type="hidden" name="submission_token" value="<?php echo session_id() . time(); ?>">
            
            <fieldset>
                <legend>Personal Information</legend>
                <div class="form-row">
                    <div class="form-col">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required>
                    </div>
                    <div class="form-col">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" id="dob" name="dob" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-col">
                        <label for="nationality">Nationality *</label>
                        <input type="text" id="nationality" name="nationality" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city" required>
                    </div>
                    <div class="form-col">
                        <label for="country">Country *</label>
                        <input type="text" id="country" name="country" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    <div class="form-col">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Physical Measurements</legend>
                <div class="form-row">
                    <div class="form-col">
                        <label for="height">Height (cm) *</label>
                        <input type="number" id="height" name="height" required>
                    </div>
                    <div class="form-col">
                        <label for="weight">Weight (kg) *</label>
                        <input type="number" id="weight" name="weight" step="0.1" required>
                    </div>
                    <div class="form-col">
                        <label for="shoe_size">Shoe Size *</label>
                        <input type="text" id="shoe_size" name="shoe_size" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label for="chest">Chest (cm)</label>
                        <input type="number" id="chest" name="chest">
                    </div>
                    <div class="form-col">
                        <label for="waist">Waist (cm)</label>
                        <input type="number" id="waist" name="waist">
                    </div>
                    <div class="form-col">
                        <label for="hips">Hips (cm)</label>
                        <input type="number" id="hips" name="hips">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label for="skin_tone">Skin Tone *</label>
                        <select id="skin_tone" name="skin_tone" required>
                            <option value="">Select Skin Tone</option>
                            <option value="Very Fair">Very Fair</option>
                            <option value="Fair">Fair</option>
                            <option value="Medium">Medium</option>
                            <option value="Olive">Olive</option>
                            <option value="Tan">Tan</option>
                            <option value="Dark">Dark</option>
                            <option value="Very Dark">Very Dark</option>
                        </select>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Model Category</legend>
                <div class="form-row">
                    <div class="form-col">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Fashion">Fashion</option>
                            <option value="Runway">Runway</option>
                            <option value="Commercial">Commercial</option>
                            <option value="Fitness">Fitness</option>
                            <option value="Editorial">Editorial</option>
                        </select>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Experience</legend>
                <div class="form-row">
                    <div class="form-col">
                        <label for="experience">Modeling Experience *</label>
                        <select id="experience" name="experience" required>
                            <option value="">Select</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="form-col">
                        <label for="previous_agency">Previous Agency</label>
                        <input type="text" id="previous_agency" name="previous_agency">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label for="instagram_link">Instagram / Portfolio Link</label>
                        <input type="url" id="instagram_link" name="instagram_link">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col full">
                        <label for="bio">Short Bio / Reason for Applying</label>
                        <textarea id="bio" name="bio" rows="4"></textarea>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Upload Photos</legend>
                <div class="form-row">
                    <div class="form-col">
                        <label for="headshot">Headshot (JPG/PNG) *</label>
                        <input type="file" id="headshot" name="headshot" accept="image/*" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label for="full_body">Full Body Photo (JPG/PNG) *</label>
                        <input type="file" id="full_body" name="full_body" accept="image/*" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label for="side_pose">Side Pose Photo (JPG/PNG)</label>
                        <input type="file" id="side_pose" name="side_pose" accept="image/*">
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Terms & Conditions</legend>
                <div class="form-row">
                    <div class="form-col full">
                        <label for="terms">
                            <input type="checkbox" id="terms" name="terms" required>
                            I agree to the terms and conditions and consent to the processing of my personal data.
                        </label>
                    </div>
                </div>
            </fieldset>

            <button type="submit" class="btn btn-primary">Submit Application</button>
        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
