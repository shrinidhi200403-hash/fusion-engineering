<link rel="stylesheet" href="assets/css/contact.css">

<!-- CONTACT BANNER -->

<section class="contact-banner">

    <div class="contact-banner-content">

        <span>CONNECT WITH US</span>

        <h1>Contact Us</h1>

        <p>
            Let's build precision.
            Let's build possibilities.
        </p>

        <div class="contact-breadcrumb">

            <a href="index.php?page=home">Home</a>

            <span>/</span>

            <span>Contact Us</span>

        </div>

    </div>

</section>


<!-- CONTACT DETAILS AND ENQUIRY -->

<section class="contact-section">

    <div class="contact-container">

        <div class="contact-heading">

            <span>WE ARE HERE TO HELP</span>

            <h2>Get in Touch</h2>

            <p>
                Connect with our team to discuss your
                manufacturing and fabrication requirements.
            </p>

        </div>

        <div class="contact-grid">

            <!-- COMPANY DETAILS -->

            <div class="contact-information">

                <h2>Contact Information</h2>

                <p>
                    Reach out to Fusion Engineering
                    for your industrial requirements.
                </p>

                <!-- ADDRESS -->

                <div class="contact-info-card">

                    <div class="contact-icon">

                        <svg viewBox="0 0 24 24"
                             width="26" height="26"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/>

                            <circle cx="12" cy="10" r="3"/>

                        </svg>

                    </div>

                    <div>

                        <h3>Our Location</h3>

                        <p>
                            124-A, Bharathy Street,<br>
                            Arunachalagounder Thottam,<br>
                            Chinnavedampatti,<br>
                            Coimbatore - 641049,<br>
                            Tamil Nadu, India.
                        </p>

                    </div>

                </div>


                <!-- PHONE -->

                <div class="contact-info-card">

                    <div class="contact-icon">

                        <svg viewBox="0 0 24 24"
                             width="26" height="26"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path d="M22 16.9v3a2 2 0 0 1-2.2 2A18 18 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 2l-1.3 1.3a14 14 0 0 0 6.3 6.3l1.3-1.3a2 2 0 0 1 2-.6l3 .5a2 2 0 0 1 1.7 2Z"/>

                        </svg>

                    </div>

                    <div>

                        <h3>Call Us</h3>

                        <a href="tel:+918189892000">
                            +91 81898 92000
                        </a>

                        <br>

                        <a href="tel:+919786892000">
                            +91 97868 92000
                        </a>

                    </div>

                </div>


                <!-- EMAIL -->

                <div class="contact-info-card">

                    <div class="contact-icon">

                        <svg viewBox="0 0 24 24"
                             width="26" height="26"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <rect x="2" y="4"
                                  width="20" height="16"
                                  rx="2"/>

                            <path d="m2 6 10 7L22 6"/>

                        </svg>

                    </div>

                    <div>

                        <h3>Email Us</h3>

                        <a href="mailto:sales@fusionengg.co.in">

                            sales@fusionengg.co.in

                        </a>

                    </div>

                </div>

            </div>


            <!-- ENQUIRY FORM -->

            <div class="enquiry-card">

                <h2>Send an Enquiry</h2>

                <p>
                    Tell us about your project requirements.
                </p>

                <form id="enquiryForm"
                      method="POST"
                      action="index.php?page=contact">

                    <input type="hidden"
                           name="form_type"
                           value="enquiry">

                    <div class="contact-form-row">

                        <div class="contact-form-group">

                            <label for="customerName">
                                Full Name *
                            </label>

                            <input type="text"
                                   id="customerName"
                                   name="name"
                                   placeholder="Enter your name"
                                   maxlength="100"
                                   required>

                        </div>

                        <div class="contact-form-group">

                            <label for="companyName">
                                Company Name
                            </label>

                            <input type="text"
                                   id="companyName"
                                   name="company_name"
                                   maxlength="150"
                                   placeholder="Enter company name">

                        </div>

                    </div>

                    <div class="contact-form-row">

                        <div class="contact-form-group">

                            <label for="customerEmail">
                                Email Address *
                            </label>

                            <input type="email"
                                   id="customerEmail"
                                   name="email"
                                   placeholder="Enter email address"
                                   maxlength="254"
                                   required>

                        </div>

                        <div class="contact-form-group">

                            <label for="customerPhone">
                                Phone Number *
                            </label>

                            <input type="tel"
                                   id="customerPhone"
                                   name="phone"
                                   placeholder="Enter phone number"
                                   maxlength="20"
                                   required>

                        </div>

                    </div>

                    <div class="contact-form-group">

                        <label for="service">
                            Required Service
                        </label>

                        <select id="service" name="service">

                            <option value="">
                                Select a service
                            </option>

                            <option value="Laser Cutting">
                                Laser Cutting
                            </option>

                            <option value="CNC Bending">
                                CNC Bending
                            </option>

                            <option value="Welding">
                                Welding
                            </option>

                            <option value="Sheet Rolling">
                                Sheet Rolling
                            </option>

                            <option value="Sheet Metal Fabrication">
                                Sheet Metal Fabrication
                            </option>

                            <option value="Other">
                                Other Requirements
                            </option>

                        </select>

                    </div>

                    <div class="contact-form-group">

                        <label for="enquiryMessage">
                            Your Message *
                        </label>

                        <textarea
                            id="enquiryMessage"
                            name="message"
                            rows="5"
                            maxlength="2000"
                            placeholder="Describe your requirements..."
                            required></textarea>

                    </div>

                    <button type="submit"
                            class="contact-submit"
                            disabled>

                        Submit Enquiry →

                    </button>

                    <div id="enquiryStatus"
                         class="form-status"
                         aria-live="polite">

                        Enquiry submission will be enabled
                        after database integration.

                    </div>

                </form>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     GOOGLE MAPS AND VOICE NAVIGATION
====================================== -->

<section class="location-section">

    <div class="contact-container">

        <div class="contact-heading">

            <span>VISIT OUR FACILITY</span>

            <h2>Find Our Location</h2>

            <p>
                Navigate to Fusion Engineering
                with location and voice assistance.
            </p>

        </div>

        <div class="location-card">

            <!-- GOOGLE MAP -->

            <div class="company-map">

                <iframe
                    src="https://maps.google.com/maps?q=124-A%20Bharathy%20Street%2C%20Chinnavedampatti%2C%20Coimbatore%20641049%2C%20India&t=&z=16&ie=UTF8&iwloc=&output=embed"
                    width="100%"
                    height="420"
                    style="border:0;"
                    loading="lazy"
                    allowfullscreen
                    title="Fusion Engineering Location"
                    referrerpolicy="no-referrer-when-downgrade">

                </iframe>

            </div>


            <!-- LOCATION DETAILS -->

            <div class="location-information">

                <div class="location-label">

                    <span class="location-dot"></span>

                    OUR LOCATION

                </div>

                <h2>Fusion Engineering</h2>

                <p>

                    124-A, Bharathy Street,<br>
                    Arunachalagounder Thottam,<br>
                    Chinnavedampatti,<br>
                    Coimbatore - 641049.

                </p>

                <div class="location-actions">

                    <!-- GET DIRECTIONS -->

                    <a
                        href="https://www.google.com/maps/dir/?api=1&destination=124-A%20Bharathy%20Street%2C%20Chinnavedampatti%2C%20Coimbatore%20641049%2C%20India&travelmode=driving&dir_action=navigate"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="direction-button"
                        id="getDirections">

                        <svg viewBox="0 0 24 24"
                             width="22" height="22"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <path d="m22 2-7 20-4-9-9-4 20-7Z"/>

                        </svg>

                        Get Directions

                    </a>


                    <!-- VOICE GUIDANCE BUTTON -->

                    <button type="button"
                            id="voiceGuidance"
                            class="voice-guide-button">

                        <svg viewBox="0 0 24 24"
                             width="22" height="22"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <path d="M11 5 6 9H2v6h4l5 4V5Z"/>

                            <path d="M15 9a4 4 0 0 1 0 6"/>

                            <path d="M18 5a9 9 0 0 1 0 14"/>

                        </svg>

                        Voice Guidance

                    </button>

                </div>


                <!-- VOICE LANGUAGE -->

                <div class="voice-language">

                    <label for="navigationLanguage">

                        Voice Language

                    </label>

                    <select id="navigationLanguage">

                        <option value="en-IN">
                            English
                        </option>

                        <option value="ta-IN">
                            Tamil
                        </option>

                    </select>

                </div>


                <!-- VOICE ANIMATION -->

                <div class="navigation-voice-wave"
                     id="navigationVoiceWave"
                     aria-hidden="true">

                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>

                </div>

                <p id="navigationStatus"
                   class="navigation-status"
                   aria-live="polite">

                    Click Voice Guidance to hear
                    our location details.

                </p>

                <button type="button"
                        id="stopNavigationVoice"
                        class="stop-voice-button"
                        hidden>

                    Stop Voice

                </button>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     CUSTOMER REVIEWS
====================================== -->

<section class="review-section">

    <div class="contact-container">

        <div class="contact-heading">

            <span>YOUR EXPERIENCE MATTERS</span>

            <h2>Customer Reviews</h2>

            <p>

                Share your experience and help us
                improve our services.

            </p>

        </div>

        <div class="review-grid">

            <!-- REVIEW FORM -->

            <div class="review-form-card">

                <h2>Write a Review</h2>

                <form id="reviewForm"
                      method="POST"
                      action="index.php?page=contact">

                    <input type="hidden"
                           name="form_type"
                           value="review">

                    <!-- STAR RATING -->

                    <div class="rating-group">

                        <p>Rate your experience *</p>

                        <div class="star-rating"
                             id="starRating"
                             role="group"
                             aria-label="Star rating">

                            <button type="button"
                                    data-rating="1"
                                    aria-label="1 star"
                                    aria-pressed="false">

                                &#9733;

                            </button>

                            <button type="button"
                                    data-rating="2"
                                    aria-label="2 stars"
                                    aria-pressed="false">

                                &#9733;

                            </button>

                            <button type="button"
                                    data-rating="3"
                                    aria-label="3 stars"
                                    aria-pressed="false">

                                &#9733;

                            </button>

                            <button type="button"
                                    data-rating="4"
                                    aria-label="4 stars"
                                    aria-pressed="false">

                                &#9733;

                            </button>

                            <button type="button"
                                    data-rating="5"
                                    aria-label="5 stars"
                                    aria-pressed="false">

                                &#9733;

                            </button>

                        </div>

                        <input type="hidden"
                               name="rating"
                               id="ratingValue"
                               value="0">

                        <p id="ratingText"
                           aria-live="polite">

                            Select your rating

                        </p>

                    </div>


                    <div class="contact-form-group">

                        <label for="reviewName">

                            Your Name *

                        </label>

                        <input type="text"
                               id="reviewName"
                               name="review_name"
                               maxlength="100"
                               placeholder="Enter your name"
                               required>

                    </div>


                    <div class="contact-form-group">

                        <label for="reviewCompany">

                            Company Name

                        </label>

                        <input type="text"
                               id="reviewCompany"
                               name="review_company"
                               maxlength="150"
                               placeholder="Enter company name">

                    </div>


                    <div class="contact-form-group">

                        <label for="reviewMessage">

                            Your Review *

                        </label>

                        <textarea
                            id="reviewMessage"
                            name="review_message"
                            rows="5"
                            maxlength="1500"
                            placeholder="Share your experience..."
                            required></textarea>

                    </div>


                    <button type="submit"
                            class="contact-submit"
                            disabled>

                        Submit Review →

                    </button>

                    <div id="reviewStatus"
                         class="form-status"
                         aria-live="polite">

                        Review submission will be enabled
                        after database integration.

                    </div>

                </form>

            </div>


            <!-- CUSTOMER FEEDBACK DISPLAY -->

            <div class="customer-feedback-card">

                <h2>Customer Feedback</h2>

                <p>

                    Experiences shared by our customers.

                </p>

                <div id="customerReviews"
                     class="customer-reviews">

                    <div class="empty-reviews">

                        <svg viewBox="0 0 24 24"
                             width="65" height="65"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.2">

                            <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>

                        </svg>

                        <h3>Customer Experiences</h3>

                        <p>

                            Approved customer reviews
                            will appear here.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- CONTACT JAVASCRIPT -->

<script src="assets/js/contact.js" defer></script>