<?php
require_once 'includes/auth.php';
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h2 class="mb-4"><i class="fas fa-question-circle me-2"></i>Frequently Asked Questions</h2>
            
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq1">
                            How do I download my purchased products?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            After successful payment, go to your <a href="orders.php">Orders page</a> and click the Download button next to the product. You can download your purchased products anytime from your account.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq2">
                            What payment methods do you accept?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            We accept credit/debit cards via Stripe, PayPal, and Razorpay (depending on admin configuration). All payments are secure and encrypted.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq3">
                            Can I get a refund?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, we offer a 7-day money-back guarantee for all digital products. If you're not satisfied, contact our support team within 7 days of purchase for a full refund.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq4">
                            How long do I have to download my files?
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            Downloads are available indefinitely for purchased products. You can access them anytime from your Orders page. No expiry or time limits.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq5">
                            How do I apply a coupon code?
                        </button>
                    </h2>
                    <div id="faq5" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            On the checkout page, enter your coupon code in the "Coupon Code" field and click Apply. The discount will be applied to your order total immediately.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq6">
                            Is my payment information secure?
                        </button>
                    </h2>
                    <div id="faq6" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            Absolutely. We use Stripe, PayPal, and Razorpay – all PCI-compliant payment gateways. Your credit card details are never stored on our servers.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#faq7">
                            How can I contact customer support?
                        </button>
                    </h2>
                    <div id="faq7" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                        <div class="accordion-body">
                            You can reach us via the <a href="contact.php">Contact Us</a> page. Our support team typically responds within 24 hours.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>