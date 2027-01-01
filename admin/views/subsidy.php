<?php
declare(strict_types=1);

$sub = solar_get_subsidy_data();
$faqsList = solar_get_faqs(true);
$editFaqId = isset($_GET['edit_faq']) ? (int) $_GET['edit_faq'] : 0;
$faqCatFilter = trim((string) ($_GET['faq_cat'] ?? 'all'));
$editingFaq = null;
foreach ($faqsList as $f) {
    if ($f['id'] === $editFaqId) {
        $editingFaq = $f;
        break;
    }
}
if ($faqCatFilter !== 'all') {
    $faqsList = array_values(array_filter($faqsList, fn ($f) => ($f['category'] ?? '') === $faqCatFilter));
}
?>

<form method="POST" action="<?= e(solar_admin_tab_url('subsidy')) ?>" class="adm-form">
  <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
  <input type="hidden" name="action" value="save_subsidy">

  <div class="adm-card">
    <div class="adm-card__head">
      <div>
        <h2>PM Surya Ghar &amp; UP State Subsidy Slabs</h2>
        <p>Add or edit capacity tiers, Central CFA, UP state top-up, and total subsidy notes cleanly without manual separators.</p>
      </div>
    </div>

    <div class="adm-field">
      <label>Subsidy Table Rows (Capacity · Central CFA · UP Top-Up · Combined Benefit · Notes)</label>
      <div class="repeater-box" data-repeater>
        <div class="repeater-list" data-repeater-list>
          <?php foreach ($sub['tiers'] ?? [] as $tier): ?>
            <div class="repeater-row" data-repeater-row>
              <div class="repeater-row__fields repeater-row__fields--5">
                <input type="text" name="tier_capacity[]" value="<?= e($tier['capacity'] ?? '') ?>" placeholder="Capacity (e.g. 2 kW)" class="adm-input">
                <input type="text" name="tier_central[]" value="<?= e($tier['central_subsidy'] ?? '') ?>" placeholder="Central CFA (e.g. ₹60,000)" class="adm-input">
                <input type="text" name="tier_up[]" value="<?= e($tier['up_state_top_up'] ?? '') ?>" placeholder="UP Top-Up (e.g. ₹30,000)" class="adm-input">
                <input type="text" name="tier_combined[]" value="<?= e($tier['combined_potential'] ?? '') ?>" placeholder="Combined (e.g. ₹90,000)" class="adm-input">
                <input type="text" name="tier_notes[]" value="<?= e($tier['notes'] ?? '') ?>" placeholder="Eligibility / Policy Note" class="adm-input">
              </div>
              <button type="button" class="repeater-remove-btn" data-repeater-remove>Remove</button>
            </div>
          <?php endforeach; ?>
        </div>
        <template data-repeater-template>
          <div class="repeater-row" data-repeater-row>
            <div class="repeater-row__fields repeater-row__fields--5">
              <input type="text" name="tier_capacity[]" value="" placeholder="Capacity (e.g. 3 kW+)" class="adm-input">
              <input type="text" name="tier_central[]" value="" placeholder="Central CFA" class="adm-input">
              <input type="text" name="tier_up[]" value="" placeholder="UP State Top-Up" class="adm-input">
              <input type="text" name="tier_combined[]" value="" placeholder="Combined Benefit" class="adm-input">
              <input type="text" name="tier_notes[]" value="" placeholder="Policy Notes" class="adm-input">
            </div>
            <button type="button" class="repeater-remove-btn" data-repeater-remove>Remove</button>
          </div>
        </template>
        <div>
          <button type="button" class="adm-btn adm-btn--outline adm-btn--sm" data-repeater-add>+ Add Subsidy Tier Row</button>
        </div>
      </div>
    </div>

    <div class="adm-grid adm-grid--2 mt-4">
      <?= solar_admin_repeater_single(
          'eligibility',
          'Eligibility Conditions Checklist',
          $sub['eligibility'] ?? [],
          '+ Add Eligibility Condition',
          'e.g. Active residential domestic electricity meter'
      ) ?>
      <?= solar_admin_repeater_pair(
          'doc_title',
          'doc_detail',
          'Required Documents Checklist',
          $sub['documents'] ?? [],
          'title',
          'detail',
          'Document Name',
          'Required purpose / portal requirement...',
          '+ Add Document'
      ) ?>
    </div>

    <div class="adm-field mt-4">
      <label>Official Portal Application Steps (Step # · Step Heading · Description)</label>
      <div class="repeater-box" data-repeater>
        <div class="repeater-list" data-repeater-list>
          <?php foreach ($sub['steps'] ?? [] as $step): ?>
            <div class="repeater-row" data-repeater-row>
              <div class="repeater-row__fields repeater-row__fields--3">
                <input type="text" name="step_num[]" value="<?= e($step['step'] ?? '') ?>" placeholder="01" class="adm-input">
                <input type="text" name="step_title[]" value="<?= e($step['title'] ?? '') ?>" placeholder="Step Title" class="adm-input">
                <input type="text" name="step_desc[]" value="<?= e($step['description'] ?? '') ?>" placeholder="Step Description..." class="adm-input">
              </div>
              <button type="button" class="repeater-remove-btn" data-repeater-remove>Remove</button>
            </div>
          <?php endforeach; ?>
        </div>
        <template data-repeater-template>
          <div class="repeater-row" data-repeater-row>
            <div class="repeater-row__fields repeater-row__fields--3">
              <input type="text" name="step_num[]" value="" placeholder="Auto" class="adm-input">
              <input type="text" name="step_title[]" value="" placeholder="Step Title" class="adm-input">
              <input type="text" name="step_desc[]" value="" placeholder="Step Description..." class="adm-input">
            </div>
            <button type="button" class="repeater-remove-btn" data-repeater-remove>Remove</button>
          </div>
        </template>
        <div>
          <button type="button" class="adm-btn adm-btn--outline adm-btn--sm" data-repeater-add>+ Add Application Step</button>
        </div>
      </div>
    </div>

    <div class="adm-field mt-4">
      <label for="sub-disc">Subsidy Compliance Disclaimer</label>
      <textarea id="sub-disc" name="disclaimer" rows="2" class="adm-textarea"><?= e($sub['disclaimer'] ?? '') ?></textarea>
    </div>

    <div style="margin-top:1.25rem;">
      <button type="submit" class="adm-btn adm-btn--primary">Save Government Subsidy Section</button>
    </div>
  </div>
</form>

<div class="adm-card">
  <div class="adm-card__head">
    <div>
      <h2>Frequently Asked Questions (<?= count($faqsList) ?>)</h2>
      <p>Displayed in the interactive FAQ accordion across Homepage, Subsidy, Calculator, and Service pages.</p>
    </div>
    <form method="GET" action="<?= e(solar_url('/admin')) ?>">
      <input type="hidden" name="tab" value="subsidy">
      <select name="faq_cat" aria-label="Filter FAQs by category" class="adm-select" style="min-height:36px; font-size:0.82rem;" onchange="this.form.submit()">
        <option value="all" <?= $faqCatFilter === 'all' ? 'selected' : '' ?>>All FAQ Categories</option>
        <?php foreach (['General', 'Subsidy', 'Technical'] as $cat): ?>
          <option value="<?= e($cat) ?>" <?= $faqCatFilter === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>

  <form method="POST" action="<?= e(solar_admin_tab_url('subsidy')) ?>" class="sub-card adm-form" style="margin-bottom:1.5rem;">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="save_faq">
    <input type="hidden" name="faq_id" value="<?= (int) ($editingFaq['id'] ?? 0) ?>">

    <h3><?= $editingFaq ? 'Edit FAQ #' . (int) $editingFaq['id'] : '+ Add New FAQ' ?></h3>
    <div class="adm-grid adm-grid--3">
      <div class="adm-field">
        <label for="faq-cat">Category</label>
        <select id="faq-cat" name="category" class="adm-select">
          <?php foreach (['General', 'Subsidy', 'Technical'] as $cat): ?>
            <option value="<?= e($cat) ?>" <?= ($editingFaq['category'] ?? 'General') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="adm-field">
        <label for="faq-order">Sort Order</label>
        <input id="faq-order" name="sort_order" type="number" value="<?= (int) ($editingFaq['sort_order'] ?? (count($faqsList) + 1)) ?>" class="adm-input">
      </div>
      <div class="adm-field">
        <label for="faq-vis">Visibility</label>
        <select id="faq-vis" name="is_active" class="adm-select">
          <option value="1" <?= !isset($editingFaq) || !empty($editingFaq['is_active']) ? 'selected' : '' ?>>Active &amp; Visible</option>
          <option value="0" <?= isset($editingFaq) && empty($editingFaq['is_active']) ? 'selected' : '' ?>>Hidden</option>
        </select>
      </div>
    </div>
    <div class="adm-field">
      <label for="faq-q">Question *</label>
      <input id="faq-q" name="question" type="text" required value="<?= e($editingFaq['question'] ?? '') ?>" class="adm-input">
    </div>
    <div class="adm-field">
      <label for="faq-a">Answer *</label>
      <textarea id="faq-a" name="answer" rows="3" required class="adm-textarea"><?= e($editingFaq['answer'] ?? '') ?></textarea>
    </div>
    <div style="display:flex; gap:0.75rem;">
      <button type="submit" class="adm-btn adm-btn--solar"><?= $editingFaq ? 'Update FAQ' : 'Add FAQ' ?></button>
      <?php if ($editingFaq): ?>
        <a href="<?= e(solar_admin_tab_url('subsidy')) ?>" class="adm-btn adm-btn--outline">Cancel Edit</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-wrapper" tabindex="0" role="region" aria-label="FAQ List">
    <table class="adm-table">
      <thead>
        <tr>
          <th scope="col">Order</th>
          <th scope="col">Category</th>
          <th scope="col">Question &amp; Answer</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($faqsList as $f): ?>
          <tr>
            <th><?= (int) $f['sort_order'] ?></th>
            <td><span class="status-pill status-pill--contacted"><?= e($f['category']) ?></span></td>
            <td>
              <strong><?= e($f['question']) ?></strong><br>
              <span class="adm-hint"><?= e($f['answer']) ?></span>
            </td>
            <td>
              <div style="display:flex; gap:0.4rem;">
                <a href="<?= e(solar_admin_tab_url('subsidy', ['edit_faq' => $f['id']])) ?>" class="adm-btn adm-btn--navy adm-btn--sm">Edit</a>
                <form method="POST" action="<?= e(solar_admin_tab_url('subsidy')) ?>" onsubmit="return confirm('Delete this FAQ?');">
                  <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                  <input type="hidden" name="action" value="delete_faq">
                  <input type="hidden" name="faq_id" value="<?= (int) $f['id'] ?>">
                  <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
