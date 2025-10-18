<?php include 'includes/header.php'; ?>

<section id="main-content">
    <div class="container">
        <h2>Pricing Plans</h2>
        <!--
            DEVELOPER NOTE:
            This pricing page is a template. The "Select Plan" buttons currently redirect to the contact page
            to initiate a manual inquiry. For a production website, you will need to integrate a
            payment gateway like Stripe or PayPal. This will involve:
            1. Signing up for a merchant account with the payment provider.
            2. Using their API to create payment sessions.
            3. Replacing the `<a>` tags below with forms or JavaScript calls that initiate the payment process.
            4. Creating a backend script to handle payment success and failure callbacks.
        -->
        <p class="text-center">To select a plan, please click the button below. You will be redirected to our contact page to finalize the details. We will integrate a full payment gateway soon.</p>
        <div class="pricing-grid">
            <div class="pricing-plan">
                <h3>Basic</h3>
                <p class="price">$199</p>
                <ul>
                    <li>Logo Design</li>
                    <li>2 Revisions</li>
                    <li>Source Files</li>
                </ul>
                <a href="contact.php?subject=Basic Plan Inquiry" class="btn">Select Plan</a>
            </div>
            <div class="pricing-plan">
                <h3>Professional</h3>
                <p class="price">$499</p>
                <ul>
                    <li>Logo Design & Branding</li>
                    <li>5 Revisions</li>
                    <li>Source Files & Style Guide</li>
                </ul>
                <a href="contact.php?subject=Professional Plan Inquiry" class="btn">Select Plan</a>
            </div>
            <div class="pricing-plan">
                <h3>Premium</h3>
                <p class="price">$999</p>
                <ul>
                    <li>Logo, Branding & Web Design</li>
                    <li>Unlimited Revisions</li>
                    <li>Full Ownership & Support</li>
                </ul>
                <a href="contact.php?subject=Premium Plan Inquiry" class="btn">Select Plan</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
