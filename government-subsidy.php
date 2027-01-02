<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
$config = solar_get_live_config();

solar_render_header([
    'title' => 'Solar Subsidy Assistance in Lucknow | PM Surya Ghar & UP Rooftop Scheme | ' . $config['brand_name'],
    'description' => 'Complete official guide to PM Surya Ghar: Muft Bijli Yojana and Uttar Pradesh UPNEDA residential rooftop solar subsidy, eligibility rules, required documents, and MVVNL application steps.',
    'canonical' => '/government-subsidy',
]);

$actionsHtml = '<button type="button" class="btn btn--solar" data-open-consultation data-service="PM Surya Ghar Subsidy Assistance" data-property="Residential" data-source="/government-subsidy" data-heading="Get Help With Your Solar Subsidy Application">Get Help With Your Solar Subsidy Application ' . solar_icon('arrow-right', 'icon-sm') . '</button>';

solar_render_page_hero([
    'badge' => 'Official Scheme Guide',
    'title' => 'PM Surya Ghar: Muft Bijli Yojana & Uttar Pradesh Solar Subsidy',
    'subtitle' => 'Understand current central and UP state rooftop solar subsidy eligibility, DCR module requirements, MVVNL net-metering steps, and required documents.',
    'image' => 'images/residential-solar.jpg',
    'image_alt' => 'Residential home rooftop with grid-connected DCR solar panels',
    'breadcrumbs' => [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Government Subsidy'],
    ],
    'actions_html' => $actionsHtml,
]);

solar_render_subsidy_section(false, '/government-subsidy');

$subsidyFaqs = array_values(array_filter(
    solar_get_faqs(),
    fn ($f) => $f['category'] === 'Subsidy' || $f['id'] === 'faq-installation-time'
));
?>

<div class="container section">
  <?php solar_render_faq_accordion($subsidyFaqs, 'Subsidy & Net Metering FAQs', false); ?>
</div>

<?php
solar_render_cta_banner($config, [
    'source_page' => '/government-subsidy',
    'default_service' => 'PM Surya Ghar Subsidy Assistance',
    'primary_label' => 'Get Help With Your Solar Subsidy Application',
    'title' => 'Need Clarity on Your MVVNL Consumer Eligibility?',
    'subtitle' => 'Share your electricity bill and Lucknow locality—our advisory desk will check sanctioned load alignment and explain the required DCR documentation.',
]);
solar_render_footer();
?>
