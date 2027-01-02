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
    <p class="kpi-box__label">Geo-Mapped Sites</p>
    <p class="kpi-box__val"><?= count($allProjects) ?></p>
  </div>
  <div class="kpi-box">
    <p class="kpi-box__label">Solar Services</p>
    <p class="kpi-box__val"><?= count($allSolutions) ?></p>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card__head">
    <div>
      <h2>Easy Quick Actions — <?= e($config['brand_name']) ?> (<?= e($config['domain']) ?>)</h2>
      <p>Click any essential task below. Every editor shows a live preview beside it so you see exact changes on your website.</p>
    </div>
    <a href="<?= e(solar_url('/')) ?>" target="_blank" rel="noopener noreferrer" class="adm-btn adm-btn--solar adm-btn--sm">Open Live Website ↗</a>
  </div>

  <div class="adm-grid adm-grid--3">
    <a href="<?= e(solar_admin_tab_url('brand')) ?>" class="sub-card">
      <h3>1. Phone, WhatsApp, Email &amp; Address</h3>
      <p class="adm-hint">Currently: <?= e($config['contact']['phone_display']) ?> · <?= e($config['contact']['email']) ?></p>
    </a>
    <a href="<?= e(solar_admin_tab_url('homepage')) ?>" class="sub-card">
      <h3>2. Homepage Photo, Heading &amp; Stats</h3>
      <p class="adm-hint">Change hero headline, CTA buttons, cover photo, or counter numbers with instant preview.</p>
    </a>
    <a href="<?= e(solar_admin_tab_url('projects', ['new' => 1])) ?>" class="sub-card">
      <h3>3. Add New Field Photo + Location</h3>
      <p class="adm-hint">Upload geotagged solar site photos with locality, PIN code &amp; GPS map coordinates.</p>
    </a>
    <a href="<?= e(solar_admin_tab_url('enquiries')) ?>" class="sub-card">
      <h3>4. Customer Leads &amp; WhatsApp CRM</h3>
      <p class="adm-hint">Reply on WhatsApp, log walk-in/phone leads, update status, or download CSV.</p>
    </a>
    <a href="<?= e(solar_admin_tab_url('calculator')) ?>" class="sub-card">
      <h3>5. Calculator Pricing Rates</h3>
      <p class="adm-hint">One-click market preset dropdowns or custom ₹/kW and UPPCL/MVVNL tariff adjustments.</p>
    </a>
    <a href="<?= e(solar_admin_tab_url('subsidy')) ?>" class="sub-card">
      <h3>6. Subsidy Table &amp; FAQs</h3>
      <p class="adm-hint">Update PM Surya Ghar slabs, required documents, and FAQ questions.</p>
    </a>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card__head">
    <div>
      <h2>Latest Customer Leads</h2>
      <p>Most recent 5 enquiries from website consultation forms</p>
    </div>
    <a href="<?= e(solar_admin_tab_url('enquiries')) ?>" class="adm-btn adm-btn--primary adm-btn--sm">Open Full CRM →</a>
  </div>

  <?php if (empty($recentEnquiries)): ?>
    <p class="adm-hint">No customer enquiries recorded yet. Submissions from Contact, Calculator, or Consultation popups appear here immediately.</p>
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
