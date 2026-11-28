<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php if(!empty($SeoDetails['seotitle'])){ echo $SeoDetails['seotitle']." | ".FIRM_NAME; }else { echo "Contact Us | ".FIRM_NAME; } ?></title>
    <meta name="description" content="<?php echo $SeoDetails['seodescription'] ?? 'Contact Venus Products for Ayurvedic product inquiries, third party manufacturing, or support.';?>">
    <meta name="keywords" content="<?php echo $SeoDetails['seokeywords'] ?? 'contact venus products, ayurvedic manufacturer contact, junagadh ayurvedic office';?>">
    <meta name="author" content="<?php echo FIRM_NAME; ?>">
    <meta property="og:title" content="<?php echo ($SeoDetails['seotitle'] ?? 'Contact Us')." | ".FIRM_NAME;?>" />
    <meta property="og:description" content="<?php echo $SeoDetails['seodescription'] ?? 'Get in touch with Venus Products';?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="<?php echo base_url(); ?>assest/frontend/css/font-awesome.min.css" rel="stylesheet">
    <?php $this->load->view('common/common_css.php');?>
</head>

<body>
    <header class="header">        
        <?php $this->load->view('common/header.php');?>
    </header>

    <main>
        <!-- Hero Section Start -->
        <section class="vp-contact-hero text-center" data-reveal="fade-down">
            <div class="container position-relative" style="z-index: 2;">
                <div class="vp-hero-pill-tag">
                    <i class="fa fa-headphones"></i> We'd Love to Hear From You
                </div>
                <h1>Contact Our Ayurvedic Support Team</h1>
                <p>Have questions about our Ayurvedic remedies, third-party manufacturing, or bulk orders? Reach out to us and we will respond promptly.</p>
                <ul class="breadcrumb-page-list justify-content-center">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item active">Contact Us</li>
                </ul>
            </div>
        </section>
        <!-- Hero Section End -->

        <!-- Top 3 Info Cards Grid Start -->
        <section class="py-5 bg-light" data-reveal="fade-up">
            <div class="container">
                <div class="row g-4">
                    <!-- Office Location -->
                    <div class="col-lg-4 col-md-6" data-reveal="fade-up" data-reveal-delay="100">
                        <div class="vp-contact-info-card">
                            <div class="vp-contact-icon-circle">
                                <i class="fa fa-map-marker"></i>
                            </div>
                            <div class="vp-contact-info-content">
                                <h4>Our Registered Office</h4>
                                <p><?php echo FIRM_NAME ; ?><br><?php echo FIRM_ADDRESS ; ?></p>
                                <a href="https://maps.google.com/?q=Venus+Products+Junagadh" target="_blank" rel="noopener">Get Directions <i class="fa fa-external-link ms-1"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Call Us -->
                    <div class="col-lg-4 col-md-6" data-reveal="fade-up" data-reveal-delay="200">
                        <div class="vp-contact-info-card">
                            <div class="vp-contact-icon-circle">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div class="vp-contact-info-content">
                                <h4>Call & Support Helpline</h4>
                                <p>Mon - Sat: 9:00 AM - 7:00 PM<br><strong class="text-dark"><?php echo FIRM_MOBILE ; ?></strong></p>
                                <a href="tel:<?php echo FIRM_MOBILE ; ?>">Call Now <i class="fa fa-phone ms-1"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Email Us -->
                    <div class="col-lg-4 col-md-6" data-reveal="fade-up" data-reveal-delay="300">
                        <div class="vp-contact-info-card">
                            <div class="vp-contact-icon-circle">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div class="vp-contact-info-content">
                                <h4>Send Email Inquiry</h4>
                                <p>For inquiries, support & contract mfg:<br><strong class="text-dark"><?php echo FIRM_EMAIL ; ?></strong></p>
                                <a href="mailto:<?php echo FIRM_EMAIL ; ?>">Send Email <i class="fa fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Top 3 Info Cards Grid End -->

        <!-- Contact Form & Map Section Start -->
        <section class="py-5" data-reveal="fade-up">
            <div class="container">
                <div class="row g-5">
                    <!-- Left: Modern Inquiry Form -->
                    <div class="col-lg-7" data-reveal="fade-right">
                        <div class="vp-contact-form-card">
                            <h3>Send Us a Message</h3>
                            <p>Fill out the form below and our team will get back to you within 24 hours.</p>

                            <form action="<?php echo base_url('contact'); ?>" method="post" id="vp-contact-form">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="vp-form-group">
                                            <label for="c_name">Full Name <span class="text-danger">*</span></label>
                                            <input type="text" id="c_name" name="c_name" class="vp-form-input" placeholder="e.g. Rahul Sharma" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="vp-form-group">
                                            <label for="c_phone">Mobile Number <span class="text-danger">*</span></label>
                                            <input type="tel" id="c_phone" name="c_phone" class="vp-form-input" placeholder="e.g. +91 98765 43210" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="vp-form-group">
                                            <label for="c_email">Email Address</label>
                                            <input type="email" id="c_email" name="c_email" class="vp-form-input" placeholder="name@domain.com">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="vp-form-group">
                                            <label for="c_subject">Inquiry Type <span class="text-danger">*</span></label>
                                            <select id="c_subject" name="c_subject" class="vp-form-select" required>
                                                <option value="General Inquiry">General Product Inquiry</option>
                                                <option value="Third Party Manufacturing">Third Party / Private Label Mfg</option>
                                                <option value="Bulk Order">Bulk Purchase Order</option>
                                                <option value="Distributor Enquiry">Distributor / Franchise Inquiry</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="vp-form-group">
                                            <label for="c_message">Message Details <span class="text-danger">*</span></label>
                                            <textarea id="c_message" name="c_message" rows="4" class="vp-form-textarea" placeholder="Tell us how we can assist you..." required></textarea>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="vp-form-submit-btn">
                                            <span>Send Inquiry Message</span> <i class="fa fa-paper-plane"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Right: Google Map Container -->
                    <div class="col-lg-5" data-reveal="fade-left">
                        <div class="vp-map-wrap">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3710.6311073230336!2d70.4682150757634!3d21.56127498022472!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3958024ee8613189%3A0x43151da0f9b8802f!2sVenus%20Products!5e0!3m2!1sen!2sin!4v1684130179929!5m2!1sen!2sin" width="100%" height="100%" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Contact Form & Map Section End -->

        <!-- FAQ Section Start -->
        <section class="py-5 bg-light" data-reveal="fade-up">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark" style="font-family:'Playfair Display', serif;">Frequently Asked Questions</h2>
                    <p class="text-muted" style="font-size:14px;">Quick answers to common inquiries</p>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="accordion custom-vp-accordion" id="vpContactFaq">
                            <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                                <h2 class="accordion-header" id="faqHeadOne">
                                    <button class="accordion-button fw-bold text-dark bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseOne">
                                        <i class="fa fa-question-circle text-success me-2"></i> Do you provide Third-Party / Contract Manufacturing?
                                    </button>
                                </h2>
                                <div id="faqCollapseOne" class="accordion-collapse collapse show" data-bs-parent="#vpContactFaq">
                                    <div class="accordion-body text-secondary" style="font-size:14px; line-height:1.6;">
                                        Yes, Venus Products is a licensed GMP-certified Ayurvedic manufacturer offering contract manufacturing, private labeling, custom formulations, and automated packaging.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                                <h2 class="accordion-header" id="faqHeadTwo">
                                    <button class="accordion-button collapsed fw-bold text-dark bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseTwo">
                                        <i class="fa fa-question-circle text-success me-2"></i> What is the order processing & shipping timeline?
                                    </button>
                                </h2>
                                <div id="faqCollapseTwo" class="accordion-collapse collapse" data-bs-parent="#vpContactFaq">
                                    <div class="accordion-body text-secondary" style="font-size:14px; line-height:1.6;">
                                        Retail orders are dispatched within 24 hours with express delivery across India (3-5 business days). Contract manufacturing lead times vary based on batch volume.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item border rounded-3 overflow-hidden shadow-sm">
                                <h2 class="accordion-header" id="faqHeadThree">
                                    <button class="accordion-button collapsed fw-bold text-dark bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseThree">
                                        <i class="fa fa-question-circle text-success me-2"></i> Are all products 100% Ayurvedic & FDA Approved?
                                    </button>
                                </h2>
                                <div id="faqCollapseThree" class="accordion-collapse collapse" data-bs-parent="#vpContactFaq">
                                    <div class="accordion-body text-secondary" style="font-size:14px; line-height:1.6;">
                                        Yes! All Venus Products formulations are 100% Herbal, Swadeshi, FDA approved, and manufactured adhering to rigid GMP quality standards.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- FAQ Section End -->

        <!-- Newsletter & Features -->
        <?php $this->load->view('common/newsletter.php');?>
        <?php $this->load->view('common/features.php');?>
    </main>
    <?php $this->load->view('common/footer.php');?>
    <?php $this->load->view('common/cart.php');?>
    <?php $this->load->view('common/quick_view_modal.php');?>
    <?php $this->load->view('common/login_modal.php');?>
    <?php $this->load->view('common/footer_js.php');?>
</body>
</html>