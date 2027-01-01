<?php
declare(strict_types=1);

$allSolutions = solar_get_solutions(true);
$allProjects = solar_get_projects(true);
$allTestimonials = solar_get_testimonials(true);
$allFaqs = solar_get_faqs(true);
$allBlog = solar_get_blog_posts(true);
$recentEnquiries = array_slice($allEnquiries, 0, 5);
?>

<div class="kpi-grid">
  <div class="kpi-box kpi-box--highlight">
    <p class="kpi-box__label">New Customer Leads</p>
    <p class="kpi-box__val"><?= $newLeadsCount ?></p>
  </div>
  <div class="kpi-box">
    <p class="kpi-box__label">Total Enquiries</p>
    <p class="kpi-box__val"><?= count($allEnquiries) ?></p>
  </div>
  <div class="kpi-box">
    <p class="kpi-box__label">Solar Solutions</p>
    <p class="kpi-box__val"><?= count($allSolutions) ?></p>
  </div>
  <div class="kpi-box">
    <p class="kpi-box__label">Gallery Projects</p>
    <p class="kpi-box__val"><?= count($allProjects) ?></p>
  </div>
  <div class="kpi-box">
    <p class="kpi-box__label">Testimonials &amp; FAQs</p>
    <p class="kpi-box__val"><?= count($allTestimonials) ?> / <?= count($allFaqs) ?></p>
  </div>
  <div class="kpi-box">
    <p class="kpi-box__label">Blog Articles</p>
    <p class="kpi-box__val"><?= count($allBlog) ?></p>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card__head">
    <div>
      <h2>Everything You Can Update Here</h2>
      <p>Every change writes directly to the <?= e(strtoupper(solar_db_driver())) ?> database and goes live across the public website immediately.</p>
    </div>
  </div>

  <div class="adm-grid adm-grid--3">
    <a href="<?= e(solar_admin_tab_url('enquiries')) ?>" class="sub-card">
      <h3>1. Manage Customer Leads</h3>
      <p class="adm-hint">Track enquiries, update call/site-visit statuses, write notes, and export CSV reports.</p>
    </a>
    <a href="<?= e(solar_admin_tab_url('brand')) ?>" class="sub-card">
      <h3>2. Phone, WhatsApp, Address &amp; Map</h3>
      <p class="adm-hint">Replace placeholder phone numbers, office address, operating hours, socials &amp; SEO meta tags.</p>
    </a>
    <a href="<?= e(solar_admin_tab_url('homepage')) ?>" class="sub-card">
      <h3>3. Hero, Stats &amp; About Us</h3>
      <p class="adm-hint">Upload new Hero/Team photos, edit verified stats counters, Why Choose, and 5-Step flow.</p>
    </a>
    <a href="<?= e(solar_admin_tab_url('calculator')) ?>" class="sub-card">
      <h3>4. Solar Calculator Pricing</h3>
      <p class="adm-hint">Adjust residential, commercial &amp; industrial ₹/kW pricing bands and electricity tariffs.</p>
    </a>
    <a href="<?= e(solar_admin_tab_url('solutions')) ?>" class="sub-card">
      <h3>5. Solutions, Projects &amp; Reviews</h3>
      <p class="adm-hint">Add/edit service pages, upload real Lucknow project photos, and publish verified client reviews.</p>
    </a>
    <a href="<?= e(solar_admin_tab_url('subsidy')) ?>" class="sub-card">
      <h3>6. Subsidy, FAQs, Blog &amp; Legal</h3>
      <p class="adm-hint">Keep PM Surya Ghar/UPNEDA subsidy rows, FAQs, blog guides, and policy pages current.</p>
    </a>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card__head">
    <div>
      <h2>Latest Enquiries</h2>
      <p>Most recent 5 leads submitted via website forms</p>
    </div>
    <a href="<?= e(solar_admin_tab_url('enquiries')) ?>" class="adm-btn adm-btn--primary adm-btn--sm">Open Full CRM →</a>
  </div>

  <?php if (empty($recentEnquiries)): ?>
    <p class="adm-hint">No customer enquiries recorded yet. Submissions from the Contact form, Homepage form, or Free Consultation modal will appear here automatically.</p>
  <?php else: ?>
    <div class="table-wrapper" tabindex="0" role="region" aria-label="Recent Enquiries">
      <table class="adm-table">
        <thead>
          <tr>
            <th scope="col">Ref</th>
            <th scope="col">Customer</th>
            <th scope="col">Service &amp; Bill</th>
            <th scope="col">Status</th>
            <th scope="col">Submitted</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentEnquiries as $row): ?>
            <tr>
              <th><code><?= e($row['referenceCode']) ?></code></th>
              <td>
                <strong><?= e($row['fullName']) ?></strong><br>
                <span class="adm-hint"><?= e($row['mobileNumber']) ?> · <?= e($row['cityOrPincode']) ?></span>
              </td>
              <td>
                <?= e($row['serviceRequired']) ?><br>
                <span class="adm-hint"><?= e($row['propertyType']) ?> · <?= e($row['monthlyBill']) ?></span>
              </td>
              <td>
                <span class="status-pill status-pill--<?= e($row['status']) ?>">
                  <?= e(SOLAR_ENQUIRY_STATUSES[$row['status']] ?? $row['status']) ?>
                </span>
              </td>
              <td class="adm-hint"><?= e($row['createdAt']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
