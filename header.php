<header class="header" id="header">
    <div class="mobile">
        <div class="admision-bar">
            <a href="" data-bs-toggle="modal" data-bs-target="#admissionModal" >ADMISSIONS OPEN FOR 2025-2026 &nbsp;&nbsp;  <span>Apply Now</span> </a>
        </div>
    </div>
    <div class="desktop">
        <div class="top-text-bar">
            <p class="mb-0 text-center ">Affiliated to Rajiv Gandhi University of Health Sciences, Bangalore, recognized by Government of Karnataka, and Drug Control Board Karnataka, approved by A.I.C.T.E and Pharmacy Council of India,New Delhi.</p>
        </div>
    </div>
    <nav class="navbar navbar-expand-md bsb-navbar bsb-navbar-hover bsb-navbar-caret">
        <div class="container">
            <a class="navbar-brand" href="./">
                <!-- <h5>Sri Raghavendra <br> College of Pharmacy </h5>
                <p class="mb-0">Pharmacy Council Of India</p>  -->
                <img src="Assets/Images/logo.webp" alt="" class="img-fluid">
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-list"
                    viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                        d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z" />
                </svg>
            </button>
            
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">
                        <img src="Assets/Images/logo.webp" alt="" class="img-fluid w-50 ">
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="desktop">
                    <div class="nav-top">
                        <a class="me-3 nav-contact " href="#"> <i class="fa-brands fa-facebook"></i> </a>
                        <a class="me-3 nav-contact " href="#"> <i class="fa-brands fa-instagram"></i> </a>
                        <a class="me-3 nav-contact " href="tel:9880319213"> Helpdesk: </i> +91 98803 19213 </a>
                         

                        <button class="admission-btn" data-bs-toggle="modal" data-bs-target="#admissionModal">
                            <span class="text-default">Admissions</span>
                            <span class="text-hover">Admission open for 2025-2026</span>
                            <i class="fa-solid fa-arrow-right icon"></i>
                          </button>


                    </div>
                </div>
                <div class="offcanvas-body" id="menuWrapper">
                    <ul class="navbar-nav justify-content-end flex-grow-1">

                        <li class="nav-item dropdown ">
                            <a class="nav-link dropdown-toggle <?php if($page=='whoWeAre'){echo 'active';}?> " href="#!"
                                id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Who
                                We Are</a>
                            <ul class="dropdown-menu border-0 shadow  bsb-zoomIn  twist "
                                aria-labelledby="accountDropdown">
                                <li><a class="dropdown-item" href="About-SRCP?scroll=About-college">About Us</a></li>
                                <li><a class="dropdown-item" href="About-SRCP?scroll=vision-mission">Vision &
                                        Mission</a></li>
                                <li><a class="dropdown-item" href="About-SRCP?scroll=principle-message">Principle
                                        Message</a></li>
                                <li><a class="dropdown-item"
                                        href="About-SRCP?scroll=affiliation_recognition">Affiliation & Recognition</a>
                                </li>
                                <!-- <li><a class="dropdown-item" href="About-SRCP?scroll=diana-group">Diana Group</a></li> -->
                                <li><a class="dropdown-item" href="About-SRCP?scroll=anti-ragging-policy">Anti Ragging
                                        Policy</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown ">
                            <a class="nav-link dropdown-toggle <?php if($page=='Pharmacy'){echo 'active';}?> " href="#!"
                                id="servicesDropdown" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">Courses</a>
                            <ul class="dropdown-menu border-0 shadow bsb-zoomIn  twist "
                                aria-labelledby="servicesDropdown">
                                <li><a class="dropdown-item" href="D_Pharmacy_Of_SRCP">Diploma in Pharmacy</a></li>
                                <li><a class="dropdown-item" href="B_Pharmacy_Of_SRCP">Bachelor of Pharmacy</a></li>

                            </ul>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link <?php if($page=='keyBenfits'){echo 'active';}?> "
                                href="Key_Benfits_Of_SRCP">Key Benfits</a>
                        </li>
                        <li class="nav-item  ">
                            <a class="nav-link <?php if($page=='whyBengaluru'){echo 'active';}?> "
                                href="Why_Bengaluru">Why Bengaluru</a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link <?php if($page=='placementCell'){echo 'active';}?>"
                                href="Placement_Cell_Of_SRCP">Placement Cell</a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link <?php if($page=='contact'){echo 'active';}?>"
                                href="Contact_Of_SRCP">Contact Us</a>
                        </li>
                    </ul>
                    <div class="mobile mt-5 ">
                        <div class="nav-top">
                            <a class="me-3 nav-contact ms-3 bg-transparent " href="tel:9475641470"> Helpdesk: </i> +91
                                9475 64 1470 </a>
                            <!-- <a class=" nav-contact " href="mailto:admission.srcp@gmail.com  "   > <i class="fa-solid fa-envelope-circle-check"></i> admission.srcp@gmail.com </a> -->
                             
                            <p class="ms-3 " > <strong>Our Campus:</strong> <br class="mobile" >  <strong>Sri Raghavendra College Of Pharmacy,</strong> <br class="mobile" > 33/1, Byrathi, <br class="mobile" > Hennur Bagalur Main Road, <br class="mobile" > Bengaluru - 560077 </p>
                            <h5 class=" ms-3 mb-0" >Follow Us:</h5>
                            <div class="d-flex align-items-center g-3 ms-3 ">
                                <a class="me-3 nav-contact " href="#"> <i class="fa-brands fa-facebook"></i> </a>
                                <a class="me-3 nav-contact " href="#"> <i class="fa-brands fa-instagram"></i> </a>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </nav>
</header>





<!-- Modal -->
<div class="modal fade" id="admissionModal" tabindex="-1" aria-labelledby="admissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="admissionModalLabel">Admission Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- <div class="form-title text-center mb-3">Admission Enquiry Form</div> -->

                <form action="Admisions.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <div class="input-group">
                            <span class="input-group-text">+91</span>
                            <input type="tel" name="phone" class="form-control" placeholder="10-digit phone number"
                                pattern="[0-9]{10}" maxlength="10" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Your address here"
                            required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pincode</label>
                            <input type="text" name="pincode" class="form-control" placeholder="6-digit pincode"
                                required pattern="[0-9]{6}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">State</label>
                            <select name="state" id="state" class="form-select" required>
                                <option value="">-- Select State --</option>
                                <option value="Andhra Pradesh">Andhra Pradesh</option>
                                <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                <option value="Assam">Assam</option>
                                <option value="Bihar">Bihar</option>
                                <option value="Chhattisgarh">Chhattisgarh</option>
                                <option value="Goa">Goa</option>
                                <option value="Gujarat">Gujarat</option>
                                <option value="Haryana">Haryana</option>
                                <option value="Himachal Pradesh">Himachal Pradesh</option>
                                <option value="Jharkhand">Jharkhand</option>
                                <option value="Karnataka">Karnataka</option>
                                <option value="Kerala">Kerala</option>
                                <option value="Madhya Pradesh">Madhya Pradesh</option>
                                <option value="Maharashtra">Maharashtra</option>
                                <option value="Manipur">Manipur</option>
                                <option value="Meghalaya">Meghalaya</option>
                                <option value="Mizoram">Mizoram</option>
                                <option value="Nagaland">Nagaland</option>
                                <option value="Odisha">Odisha</option>
                                <option value="Punjab">Punjab</option>
                                <option value="Rajasthan">Rajasthan</option>
                                <option value="Sikkim">Sikkim</option>
                                <option value="Tamil Nadu">Tamil Nadu</option>
                                <option value="Telangana">Telangana</option>
                                <option value="Tripura">Tripura</option>
                                <option value="Uttar Pradesh">Uttar Pradesh</option>
                                <option value="Uttarakhand">Uttarakhand</option>
                                <option value="West Bengal">West Bengal</option>
                                <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                <option value="Chandigarh">Chandigarh</option>
                                <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and
                                    Daman and Diu</option>
                                <option value="Delhi">Delhi</option>
                                <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                <option value="Ladakh">Ladakh</option>
                                <option value="Lakshadweep">Lakshadweep</option>
                                <option value="Puducherry">Puducherry</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Course</label>
                        <select name="course" class="form-select" required>
                            <option value="">-- Select Course --</option>
                            <option value="B.Pharmacy">B.Pharmacy</option>
                            <option value="D.Pharmacy">D.Pharmacy</option>
                        </select>
                    </div>

                    <div class="mb-3 form-check">
                        <input class="form-check-input" type="checkbox" name="terms" required>
                        <label class="form-check-label">By submitting this form, I confirm that the information provided
                            is accurate</label>
                    </div>

                    <!-- Google reCAPTCHA -->
                    <div class="mb-4">
                        <div class="g-recaptcha" data-sitekey="6LfozzArAAAAAHg1RF0XJOXya3rZJZ3rf_LZnYJ6"></div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success border-0 " style="background-color: var(--orange-color);" >Submit</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>