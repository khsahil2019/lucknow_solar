<?php
declare(strict_types=1);

$statusFilter = trim((string) ($_GET['status'] ?? 'all'));
$propertyFilter = trim((string) ($_GET['property'] ?? 'all'));
$serviceFilter = trim((string) ($_GET['service'] ?? 'all'));
$searchQuery = trim((string) ($_GET['q'] ?? ''));

$allowedServices = solar_get_allowed_services();
$filtered = solar_list_enquiries(500, $statusFilter, $searchQuery, $propertyFilter, $serviceFilter);
$exportUrl = solar_url('/admin/export-enquiries.php') . '?' . http_build_query([
    'status' => $statusFilter,
    'property' => $propertyFilter,
    'service' => $serviceFilter,
    'q' => $searchQuery,
]);
?>

<div class="adm-card">
  <div class="adm-card__head">
    <div>
      <h2>Customer Enquiries &amp; Lead Tracker (<?= count($filtered) ?>)</h2>
      <p>Filter by status, property type, or solar service; call/WhatsApp directly; or log phone &amp; walk-in leads.</p>
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
      <button type="button" class="adm-btn adm-btn--primary adm-btn--sm" data-open-add-lead>+ Log Phone / Walk-in Lead</button>
      <a href="<?= e($exportUrl) ?>" class="adm-btn adm-btn--solar adm-btn--sm">Export CSV ↓</a>
    </div>
  </div>

  <form method="GET" action="<?= e(solar_url('/admin')) ?>" class="adm-grid adm-grid--filter" style="margin-bottom:1.25rem; align-items:end;">
    <input type="hidden" name="tab" value="enquiries">
    <div class="adm-field">
      <label for="lead-search">Search Name, Mobile, Email, PIN or Ref</label>
      <input id="lead-search" name="q" type="search" value="<?= e($searchQuery) ?>" placeholder="e.g. Gomti Nagar or SL-2027..." class="adm-input">
    </div>
    <div class="adm-field">
      <label for="lead-status">Lead Status</label>
      <select id="lead-status" name="status" class="adm-select">
        <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>All Statuses</option>
        <?php foreach (SOLAR_ENQUIRY_STATUSES as $key => $label): ?>
          <option value="<?= e($key) ?>" <?= $statusFilter === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="adm-field">
      <label for="lead-property">Property Type</label>
      <select id="lead-property" name="property" class="adm-select">
        <option value="all" <?= $propertyFilter === 'all' ? 'selected' : '' ?>>All Property Types</option>
        <?php foreach (SOLAR_PROPERTY_TYPES as $ptype): ?>
          <option value="<?= e($ptype) ?>" <?= $propertyFilter === $ptype ? 'selected' : '' ?>><?= e($ptype) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="adm-field">
      <label for="lead-service">Solar Service</label>
      <select id="lead-service" name="service" class="adm-select">
        <option value="all" <?= $serviceFilter === 'all' ? 'selected' : '' ?>>All Services</option>
        <?php foreach ($allowedServices as $srv): ?>
          <option value="<?= e($srv) ?>" <?= $serviceFilter === $srv ? 'selected' : '' ?>><?= e($srv) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display:flex; gap:0.5rem;">
      <button type="submit" class="adm-btn adm-btn--navy">Apply Filters</button>
      <a href="<?= e(solar_admin_tab_url('enquiries')) ?>" class="adm-btn adm-btn--outline">Reset</a>
    </div>
  </form>

  <?php if (empty($filtered)): ?>
    <p class="adm-hint">No enquiries matched your filter criteria.</p>
  <?php else: ?>
    <div class="table-wrapper" tabindex="0" role="region" aria-label="Customer Enquiries Table">
      <table class="adm-table">
        <thead>
          <tr>
            <th scope="col">Reference &amp; Date</th>
            <th scope="col">Customer Details</th>
            <th scope="col">Requirement &amp; Message</th>
            <th scope="col">Status &amp; Internal Notes</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($filtered as $row):
            $waLead = 'https://wa.me/91' . rawurlencode($row['mobileNumber']) . '?text=' . rawurlencode("Hello {$row['fullName']}, following up from LUCKNOW SOLAR regarding your enquiry {$row['referenceCode']} ({$row['serviceRequired']}).");
            ?>
            <tr>
              <th>
                <code><?= e($row['referenceCode']) ?></code><br>
                <span class="adm-hint"><?= e($row['createdAt']) ?></span><br>
                <span class="adm-hint">From: <?= e($row['sourcePage']) ?></span>
              </th>
              <td>
                <strong><?= e($row['fullName']) ?></strong><br>
                <a href="tel:+91<?= e($row['mobileNumber']) ?>" style="font-weight:700; color:var(--adm-green-800);">+91 <?= e($row['mobileNumber']) ?></a><br>
                <?php if (!empty($row['email'])): ?>
                  <a href="mailto:<?= e($row['email']) ?>" class="adm-hint"><?= e($row['email']) ?></a><br>
                <?php else: ?>
                  <span class="adm-hint">No email provided</span><br>
                <?php endif; ?>
                <span class="adm-hint"><?= e($row['cityOrPincode']) ?></span>
              </td>
              <td style="min-width:14rem;">
                <strong><?= e($row['serviceRequired']) ?></strong><br>
                <span class="adm-hint"><?= e($row['propertyType']) ?> · Bill: <?= e($row['monthlyBill']) ?></span>
                <?php if ($row['message'] !== ''): ?>
                  <p style="margin-top:0.4rem; font-size:0.78rem; color:var(--adm-text); background:#f8fafc; padding:0.45rem 0.6rem; border-radius:0.5rem;">
                    <?= e($row['message']) ?>
                  </p>
                <?php endif; ?>
              </td>
              <td style="min-width:16rem;">
                <form method="POST" action="<?= e(solar_admin_tab_url('enquiries')) ?>" class="adm-form" style="gap:0.5rem;">
                  <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                  <input type="hidden" name="action" value="update_enquiry">
                  <input type="hidden" name="enquiry_id" value="<?= (int) $row['id'] ?>">
                  <select name="status" aria-label="Status for <?= e($row['referenceCode']) ?>" class="adm-select" style="min-height:36px; font-size:0.8rem;">
                    <?php foreach (SOLAR_ENQUIRY_STATUSES as $stKey => $stLabel): ?>
                      <option value="<?= e($stKey) ?>" <?= $row['status'] === $stKey ? 'selected' : '' ?>><?= e($stLabel) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <textarea name="admin_notes" rows="2" placeholder="Add follow-up notes..." class="adm-textarea" style="min-height:54px; font-size:0.8rem;"><?= e($row['adminNotes'] ?? '') ?></textarea>
                  <button type="submit" class="adm-btn adm-btn--primary adm-btn--sm">Save Update</button>
                </form>
              </td>
              <td>
                <div style="display:grid; gap:0.4rem;">
                  <a href="<?= e($waLead) ?>" target="_blank" rel="noopener noreferrer" class="adm-btn adm-btn--outline adm-btn--sm">WhatsApp</a>
                  <form method="POST" action="<?= e(solar_admin_tab_url('enquiries')) ?>" onsubmit="return confirm('Delete enquiry <?= e($row['referenceCode']) ?> permanently?');">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="delete_enquiry">
                    <input type="hidden" name="enquiry_id" value="<?= (int) $row['id'] ?>">
                    <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm" style="width:100%;">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<dialog id="admin-add-lead-dialog" class="adm-dialog" closedby="any" aria-labelledby="add-lead-title">
  <div class="adm-dialog__head">
    <h2 id="add-lead-title">Log Phone / Walk-in Solar Lead</h2>
    <button type="button" class="icon-close-btn icon-close-btn--dark" aria-label="Close modal" data-close-add-lead>
      <?= solar_icon('x', 'icon-md') ?>
    </button>
  </div>
  <div class="adm-dialog__body">
    <form method="POST" action="<?= e(solar_admin_tab_url('enquiries')) ?>" class="adm-form">
      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
      <input type="hidden" name="action" value="add_enquiry_manual">

      <div class="adm-grid adm-grid--2">
        <div class="adm-field">
          <label for="ml-name">Customer Full Name *</label>
          <input id="ml-name" name="full_name" type="text" required placeholder="e.g. Rajesh Verma" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="ml-mobile">10-Digit Mobile Number *</label>
          <input id="ml-mobile" name="mobile_number" type="tel" required placeholder="e.g. 9839012345" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="ml-email">Email Address (Optional)</label>
          <input id="ml-email" name="email" type="email" placeholder="customer@example.com" class="adm-input">
        </div>
        <div class="adm-field">
          <label for="ml-city">Lucknow Area / PIN Code</label>
          <input id="ml-city" name="city_or_pincode" type="text" list="admin-lucknow-areas" value="Lucknow" placeholder="e.g. Gomti Nagar / 226010" class="adm-input">
          <datalist id="admin-lucknow-areas">
            <?php foreach ($config['service_areas'] as $area): ?>
              <option value="<?= e($area) ?>"></option>
            <?php endforeach; ?>
          </datalist>
        </div>
      </div>

      <div class="adm-grid adm-grid--3">
        <div class="adm-field">
          <label for="ml-prop">Property Type</label>
          <select id="ml-prop" name="property_type" class="adm-select">
            <?php foreach (SOLAR_PROPERTY_TYPES as $ptype): ?>
              <option value="<?= e($ptype) ?>"><?= e($ptype) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="adm-field">
          <label for="ml-srv">Solar Service Required</label>
          <select id="ml-srv" name="service_required" class="adm-select">
            <?php foreach ($allowedServices as $srv): ?>
              <option value="<?= e($srv) ?>"><?= e($srv) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?= solar_admin_preset_dropdown('monthly_bill', 'Avg Monthly Bill', '₹3,000 – ₹6,000/mo', [
            'Under ₹2,000/mo',
            '₹2,000 – ₹3,000/mo',
            '₹3,000 – ₹6,000/mo',
            '₹6,000 – ₹12,000/mo',
            '₹12,000 – ₹30,000/mo',
            'Above ₹30,000/mo',
            'Not specified',
        ], 'e.g. ₹4,500/mo') ?>
      </div>

      <div class="adm-grid adm-grid--2">
        <div class="adm-field">
          <label for="ml-status">Initial Lead Status</label>
          <select id="ml-status" name="status" class="adm-select">
            <?php foreach (SOLAR_ENQUIRY_STATUSES as $stKey => $stLabel): ?>
              <option value="<?= e($stKey) ?>" <?= $stKey === 'contacted' ? 'selected' : '' ?>><?= e($stLabel) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="adm-field">
          <label for="ml-source">Lead Source Channel</label>
          <select id="ml-source" name="source_page" class="adm-select">
            <option value="Phone Call">Phone Call</option>
            <option value="WhatsApp Direct">WhatsApp Direct</option>
            <option value="Walk-in Office Visit">Walk-in Office Visit</option>
            <option value="Referral / Site Survey">Referral / Site Survey</option>
          </select>
        </div>
      </div>

      <div class="adm-grid adm-grid--2">
        <div class="adm-field">
          <label for="ml-msg">Customer Requirement Details</label>
          <textarea id="ml-msg" name="message" rows="2" placeholder="Roof size, sanctioned load, kW requirement..." class="adm-textarea"></textarea>
        </div>
        <div class="adm-field">
          <label for="ml-notes">Internal Follow-up Notes</label>
          <textarea id="ml-notes" name="admin_notes" rows="2" placeholder="Callback time or assigned engineer..." class="adm-textarea"></textarea>
        </div>
      </div>

      <div style="display:flex; gap:0.75rem; justify-content:flex-end;">
        <button type="button" class="adm-btn adm-btn--outline" data-close-add-lead>Cancel</button>
        <button type="submit" class="adm-btn adm-btn--primary">Save Customer Lead</button>
      </div>
    </form>
  </div>
</dialog>
