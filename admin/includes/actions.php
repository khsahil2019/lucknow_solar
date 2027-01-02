<?php
declare(strict_types=1);

/**
 * Handles all authenticated POST mutations from the SOLAR LUCKNOW PHP Admin Panel.
 */
function solar_clean_string_list(mixed $raw): array
{
    if (!is_array($raw)) {
        return [];
    }
    $out = [];
    foreach ($raw as $item) {
        $val = trim((string) $item);
        if ($val !== '') {
            $out[] = $val;
        }
    }
    return $out;
}

function solar_normalize_wa_digits(string $raw): string
{
    $digits = preg_replace('/\D/', '', $raw) ?? '';
    if (strlen($digits) === 10) {
        return '91' . $digits;
    }
    if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
        return '91' . substr($digits, 1);
    }
    return $digits;
}

function solar_normalize_tel_href(string $displayPhone): string
{
    $clean = preg_replace('/[^0-9+]/', '', $displayPhone) ?? '';
    if ($clean === '') {
        return '';
    }
    $digitsOnly = preg_replace('/\D/', '', $clean) ?? '';
    if (!str_starts_with($clean, '+')) {
        if (strlen($digitsOnly) === 10) {
            $clean = '+91' . $digitsOnly;
        } elseif (strlen($digitsOnly) === 11 && str_starts_with($digitsOnly, '0')) {
            $clean = '+91' . substr($digitsOnly, 1);
        } else {
            $clean = '+' . $digitsOnly;
        }
    }
    return 'tel:' . $clean;
}

function solar_admin_handle_post(array $admin): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return;
    }

    solar_verify_csrf($_POST['csrf_token'] ?? null);
    $action = (string) ($_POST['action'] ?? '');

    $redirect = function (string $tab, string $msg, string $type = 'success', array $extra = []) {
        solar_admin_flash_set($type, $msg);
        if ($type === 'success' && !isset($extra['saved'])) {
            $extra['saved'] = 1;
        }
        header('Location: ' . solar_admin_tab_url($tab, $extra));
        exit;
    };

    try {
        switch ($action) {
            case 'add_enquiry_manual':
                $fullName = trim((string) ($_POST['full_name'] ?? ''));
                $mobileDigits = preg_replace('/\D/', '', (string) ($_POST['mobile_number'] ?? '')) ?? '';
                if (strlen($mobileDigits) === 11 && str_starts_with($mobileDigits, '0')) {
                    $mobileDigits = substr($mobileDigits, 1);
                } elseif (strlen($mobileDigits) === 12 && str_starts_with($mobileDigits, '91')) {
                    $mobileDigits = substr($mobileDigits, 2);
                }
                if ($fullName === '' || !preg_match('/^[6-9]\d{9}$/', $mobileDigits)) {
                    $redirect('enquiries', 'Enter customer full name and a valid 10-digit Indian mobile number.', 'error');
                }

                $email = trim((string) ($_POST['email'] ?? ''));
                if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $redirect('enquiries', 'Please enter a valid email address or leave email blank.', 'error');
                }

                $propertyType = trim((string) ($_POST['property_type'] ?? 'Residential'));
                if (!in_array($propertyType, SOLAR_PROPERTY_TYPES, true)) {
                    $propertyType = 'Residential';
                }

                $serviceRequired = trim((string) ($_POST['service_required'] ?? ''));
                $allowedServices = solar_get_allowed_services();
                if ($serviceRequired === '' || !in_array($serviceRequired, $allowedServices, true)) {
                    $serviceRequired = $allowedServices[0] ?? 'Residential Rooftop Solar';
                }

                $inserted = solar_insert_enquiry([
                    'fullName' => $fullName,
                    'mobileNumber' => $mobileDigits,
                    'email' => $email,
                    'cityOrPincode' => trim((string) ($_POST['city_or_pincode'] ?? 'Lucknow')),
                    'propertyType' => $propertyType,
                    'monthlyBill' => trim((string) ($_POST['monthly_bill'] ?? 'Not specified')),
                    'serviceRequired' => $serviceRequired,
                    'message' => trim((string) ($_POST['message'] ?? '')),
                    'sourcePage' => trim((string) ($_POST['source_page'] ?? 'Phone / Walk-in Entry')),
                ]);

                $initialStatus = trim((string) ($_POST['status'] ?? 'new'));
                if (!array_key_exists($initialStatus, SOLAR_ENQUIRY_STATUSES)) {
                    $initialStatus = 'new';
                }
                $initialNotes = trim((string) ($_POST['admin_notes'] ?? ''));
                if ($initialStatus !== 'new' || $initialNotes !== '') {
                    solar_update_enquiry($inserted['id'], $initialStatus, $initialNotes);
                }

                $redirect('enquiries', 'Lead logged successfully (' . $inserted['referenceCode'] . ').');

            case 'update_enquiry':
                $id = (int) ($_POST['enquiry_id'] ?? 0);
                $status = (string) ($_POST['status'] ?? 'new');
                if (!array_key_exists($status, SOLAR_ENQUIRY_STATUSES)) {
                    $status = 'new';
                }
                $notes = trim((string) ($_POST['admin_notes'] ?? ''));
                solar_update_enquiry($id, $status, $notes);
                $redirect('enquiries', 'Enquiry status and internal notes updated.');

            case 'delete_enquiry':
                $id = (int) ($_POST['enquiry_id'] ?? 0);
                solar_delete_enquiry($id);
                $redirect('enquiries', 'Enquiry deleted permanently.');

            case 'save_brand_seo':
                $existing = solar_get_live_config();
                $phoneDisplay = trim((string) ($_POST['phone_display'] ?? ''));
                $autoSyncPhone = !empty($_POST['auto_sync_phone']);
                $phoneHref = trim((string) ($_POST['phone_href'] ?? ''));
                if ($autoSyncPhone || ($phoneHref === '' && $phoneDisplay !== '')) {
                    $computedHref = solar_normalize_tel_href($phoneDisplay);
                    if ($computedHref !== '') {
                        $phoneHref = $computedHref;
                    }
                }

                $waSameAsMobile = !empty($_POST['whatsapp_same_as_mobile']);
                $waRaw = $waSameAsMobile ? $phoneDisplay : (string) ($_POST['whatsapp_number'] ?? '');
                $waNumber = solar_normalize_wa_digits($waRaw);
                if ($waNumber === '' && !empty($existing['contact']['whatsapp_number'])) {
                    $waNumber = (string) $existing['contact']['whatsapp_number'];
                }

                $city = trim((string) ($_POST['city'] ?? 'Lucknow')) ?: 'Lucknow';
                $state = trim((string) ($_POST['state'] ?? 'Uttar Pradesh')) ?: 'Uttar Pradesh';
                $addr1 = trim((string) ($_POST['address_line1'] ?? ''));
                $addr2 = trim((string) ($_POST['address_line2'] ?? ''));
                $postal = trim((string) ($_POST['postal_code'] ?? ''));

                $fullAddr = implode(', ', array_filter([$addr1, $addr2, $city, $state, $postal], fn ($v) => $v !== ''));
                $autoSyncMaps = !empty($_POST['auto_sync_maps']);
                $mapsQueryUrl = trim((string) ($_POST['maps_query_url'] ?? ''));
                $mapsEmbedUrl = trim((string) ($_POST['maps_embed_url'] ?? ''));
                if ($fullAddr !== '' && ($autoSyncMaps || $mapsQueryUrl === '')) {
                    $encoded = rawurlencode($fullAddr);
                    $mapsQueryUrl = 'https://www.google.com/maps/search/?api=1&query=' . $encoded;
                    if ($autoSyncMaps || $mapsEmbedUrl === '') {
                        $mapsEmbedUrl = 'https://www.google.com/maps?q=' . $encoded . '&output=embed';
                    }
                }

                // Merge service area checkboxes + custom repeater (with legacy textarea fallback)
                if (isset($_POST['service_areas_checks']) || isset($_POST['service_areas_custom'])) {
                    $checkedAreas = solar_clean_string_list($_POST['service_areas_checks'] ?? []);
                    $customAreas = solar_clean_string_list($_POST['service_areas_custom'] ?? []);
                    $serviceAreas = array_values(array_unique(array_merge($checkedAreas, $customAreas)));
                } else {
                    $serviceAreas = solar_parse_lines((string) ($_POST['service_areas'] ?? ''));
                }

                $socials = [];
                $platforms = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube'];
                foreach ($platforms as $plat => $label) {
                    $href = trim((string) ($_POST['social_' . $plat] ?? ''));
                    if ($href !== '') {
                        $socials[] = ['label' => $label, 'href' => $href, 'platform' => $plat];
                    }
                }

                $brandPayload = [
                    'brand_name' => trim((string) ($_POST['brand_name'] ?? 'LUCKNOW SOLAR')) ?: 'LUCKNOW SOLAR',
                    'brand_stylized' => trim((string) ($_POST['brand_stylized'] ?? 'LucknowSolar')) ?: 'LucknowSolar',
                    'tagline' => trim((string) ($_POST['tagline'] ?? '')),
                    'domain' => rtrim(trim((string) ($_POST['domain'] ?? 'https://lucknowsolar.in')), '/'),
                    'city' => $city,
                    'state' => $state,
                    'country' => 'India',
                    'discom' => trim((string) ($_POST['discom'] ?? '')),
                    'service_areas' => $serviceAreas,
                    'contact' => [
                        'phone_display' => $phoneDisplay,
                        'phone_href' => $phoneHref,
                        'whatsapp_number' => $waNumber,
                        'whatsapp_prefill' => trim((string) ($_POST['whatsapp_prefill'] ?? '')),
                        'email' => trim((string) ($_POST['email'] ?? '')),
                        'address_line1' => $addr1,
                        'address_line2' => $addr2,
                        'postal_code' => $postal,
                        'lat' => $existing['contact']['lat'] ?? 26.8634,
                        'lng' => $existing['contact']['lng'] ?? 81.0082,
                        'maps_query_url' => $mapsQueryUrl,
                        'maps_embed_url' => $mapsEmbedUrl,
                        'is_placeholder_contact' => !empty($_POST['is_placeholder_contact']),
                    ],
                    'hours' => [
                        'weekdays' => trim((string) ($_POST['hours_weekdays'] ?? '')),
                        'saturday' => trim((string) ($_POST['hours_saturday'] ?? '')),
                        'sunday' => trim((string) ($_POST['hours_sunday'] ?? '')),
                    ],
                    'socials' => $socials,
                ];
                solar_save_setting('brand_contact', $brandPayload);

                solar_save_setting('seo_defaults', [
                    'home_title' => trim((string) ($_POST['seo_home_title'] ?? '')),
                    'home_description' => trim((string) ($_POST['seo_home_description'] ?? '')),
                    'keywords' => trim((string) ($_POST['seo_keywords'] ?? '')),
                ]);

                $redirect('brand', 'Brand identity, mobile/WhatsApp, email, office address, maps & SEO settings saved live.');

            case 'save_homepage_about':
                $heroImg = trim((string) ($_POST['hero_image'] ?? 'images/hero-solar-home.jpg'));
                if (!empty($_FILES['hero_image_upload'])) {
                    $up = solar_handle_image_upload($_FILES['hero_image_upload'], 'hero');
                    if (!empty($up['error'])) {
                        $redirect('homepage', $up['error'], 'error');
                    }
                    if (!empty($up['ok'])) {
                        $heroImg = $up['path'];
                    }
                }
                solar_save_setting('hero_content', [
                    'badge' => trim((string) ($_POST['hero_badge'] ?? '')),
                    'heading_before' => trim((string) ($_POST['hero_heading_before'] ?? '')),
                    'heading_highlight' => trim((string) ($_POST['hero_heading_highlight'] ?? '')),
                    'heading_after' => trim((string) ($_POST['hero_heading_after'] ?? '')),
                    'subtitle' => trim((string) ($_POST['hero_subtitle'] ?? '')),
                    'primary_cta' => trim((string) ($_POST['hero_primary_cta'] ?? '')),
                    'secondary_cta' => trim((string) ($_POST['hero_secondary_cta'] ?? '')),
                    'trust_indicator' => trim((string) ($_POST['hero_trust_indicator'] ?? '')),
                    'image' => $heroImg,
                    'image_alt' => trim((string) ($_POST['hero_image_alt'] ?? '')),
                ]);

                $metrics = [];
                for ($i = 0; $i < 4; $i++) {
                    $metrics[] = [
                        'id' => 'metric_' . ($i + 1),
                        'value' => max(0, (int) ($_POST['stat_value_' . $i] ?? 0)),
                        'prefix' => (string) ($_POST['stat_prefix_' . $i] ?? ''),
                        'suffix' => (string) ($_POST['stat_suffix_' . $i] ?? ''),
                        'label' => trim((string) ($_POST['stat_label_' . $i] ?? '')),
                        'helper_text' => trim((string) ($_POST['stat_helper_' . $i] ?? '')),
                        'is_placeholder' => !empty($_POST['stat_placeholder_' . $i]),
                    ];
                }
                solar_save_setting('trust_metrics', $metrics);

                $why = [];
                for ($i = 0; $i < 8; $i++) {
                    $why[] = [
                        'icon' => trim((string) ($_POST['why_icon_' . $i] ?? 'shield-check')),
                        'title' => trim((string) ($_POST['why_title_' . $i] ?? '')),
                        'description' => trim((string) ($_POST['why_desc_' . $i] ?? '')),
                    ];
                }
                solar_save_setting('why_choose', $why);

                $steps = [];
                for ($i = 0; $i < 5; $i++) {
                    $steps[] = [
                        'num' => sprintf('%02d', $i + 1),
                        'icon' => trim((string) ($_POST['step_icon_' . $i] ?? 'wrench')),
                        'title' => trim((string) ($_POST['step_title_' . $i] ?? '')),
                        'description' => trim((string) ($_POST['step_desc_' . $i] ?? '')),
                    ];
                }
                solar_save_setting('how_it_works', $steps);

                $teamImg = trim((string) ($_POST['about_team_image'] ?? 'images/about-team-engineers.jpg'));
                if (!empty($_FILES['about_team_image_upload'])) {
                    $up = solar_handle_image_upload($_FILES['about_team_image_upload'], 'team');
                    if (!empty($up['error'])) {
                        $redirect('homepage', $up['error'], 'error');
                    }
                    if (!empty($up['ok'])) {
                        $teamImg = $up['path'];
                    }
                }

                $qualityPoints = is_array($_POST['about_quality_points'] ?? null)
                    ? solar_clean_string_list($_POST['about_quality_points'])
                    : solar_parse_lines((string) ($_POST['about_quality_points'] ?? ''));

                $approachPoints = is_array($_POST['about_approach_points'] ?? null)
                    ? solar_clean_string_list($_POST['about_approach_points'])
                    : solar_parse_lines((string) ($_POST['about_approach_points'] ?? ''));

                solar_save_setting('about_content', [
                    'hero_badge' => trim((string) ($_POST['about_hero_badge'] ?? '')),
                    'hero_title' => trim((string) ($_POST['about_hero_title'] ?? '')),
                    'hero_subtitle' => trim((string) ($_POST['about_hero_subtitle'] ?? '')),
                    'intro_eyebrow' => trim((string) ($_POST['about_intro_eyebrow'] ?? '')),
                    'intro_heading' => trim((string) ($_POST['about_intro_heading'] ?? '')),
                    'intro_p1' => trim((string) ($_POST['about_intro_p1'] ?? '')),
                    'intro_p2' => trim((string) ($_POST['about_intro_p2'] ?? '')),
                    'team_image' => $teamImg,
                    'team_image_alt' => trim((string) ($_POST['about_team_image_alt'] ?? '')),
                    'mission_title' => trim((string) ($_POST['about_mission_title'] ?? 'Our Mission')),
                    'mission_text' => trim((string) ($_POST['about_mission_text'] ?? '')),
                    'vision_title' => trim((string) ($_POST['about_vision_title'] ?? 'Our Vision')),
                    'vision_text' => trim((string) ($_POST['about_vision_text'] ?? '')),
                    'quality_points' => $qualityPoints,
                    'approach_points' => $approachPoints,
                ]);

                $redirect('homepage', 'Homepage hero, trust stats, Why Choose, How It Works & About Us saved.');

            case 'save_calculator':
                solar_save_setting('pricing_guidelines', [
                    'disclaimer' => trim((string) ($_POST['calc_disclaimer'] ?? '')),
                    'residential_per_kw' => [
                        'min' => max(10000, (int) ($_POST['res_min'] ?? 55000)),
                        'max' => max(10000, (int) ($_POST['res_max'] ?? 68000)),
                    ],
                    'commercial_per_kw' => [
                        'min' => max(10000, (int) ($_POST['com_min'] ?? 48000)),
                        'max' => max(10000, (int) ($_POST['com_max'] ?? 58000)),
                    ],
                    'industrial_per_kw' => [
                        'min' => max(10000, (int) ($_POST['ind_min'] ?? 42000)),
                        'max' => max(10000, (int) ($_POST['ind_max'] ?? 52000)),
                    ],
                    'avg_daily_units_per_kw_lucknow' => max(1.0, (float) ($_POST['daily_yield'] ?? 4.1)),
                    'avg_tariff_by_property' => [
                        'residential' => max(1.0, (float) ($_POST['tariff_res'] ?? 7.2)),
                        'commercial' => max(1.0, (float) ($_POST['tariff_com'] ?? 9.2)),
                        'industrial' => max(1.0, (float) ($_POST['tariff_ind'] ?? 8.5)),
                    ],
                ]);
                $redirect('calculator', 'Solar Calculator pricing benchmarks and tariff factors updated.');

            case 'save_solution':
                $id = (int) ($_POST['solution_id'] ?? 0);
                $title = trim((string) ($_POST['title'] ?? ''));
                $slug = solar_slugify(trim((string) ($_POST['slug'] ?? '')) ?: $title);

                $img = trim((string) ($_POST['image'] ?? 'images/residential-solar.jpg'));
                if (!empty($_FILES['image_upload'])) {
                    $up = solar_handle_image_upload($_FILES['image_upload'], 'solution-' . $slug);
                    if (!empty($up['error'])) {
                        $redirect('solutions', $up['error'], 'error', $id > 0 ? ['edit' => $id] : ['new' => 1]);
                    }
                    if (!empty($up['ok'])) {
                        $img = $up['path'];
                    }
                }

                $benefits = [];
                if (is_array($_POST['benefit_title'] ?? null)) {
                    $bTitles = $_POST['benefit_title'];
                    $bDetails = is_array($_POST['benefit_detail'] ?? null) ? $_POST['benefit_detail'] : [];
                    foreach ($bTitles as $idx => $btRaw) {
                        $bt = trim((string) $btRaw);
                        $bd = trim((string) ($bDetails[$idx] ?? ''));
                        if ($bt !== '' || $bd !== '') {
                            $benefits[] = ['title' => $bt !== '' ? $bt : $bd, 'detail' => $bt !== '' ? $bd : ''];
                        }
                    }
                } else {
                    foreach (solar_parse_lines((string) ($_POST['key_benefits_lines'] ?? '')) as $line) {
                        $parts = array_map('trim', explode('|', $line, 2));
                        $benefits[] = ['title' => $parts[0] ?? $line, 'detail' => $parts[1] ?? ''];
                    }
                }

                $specs = [];
                if (is_array($_POST['spec_label'] ?? null)) {
                    $sLabels = $_POST['spec_label'];
                    $sValues = is_array($_POST['spec_value'] ?? null) ? $_POST['spec_value'] : [];
                    foreach ($sLabels as $idx => $slRaw) {
                        $sl = trim((string) $slRaw);
                        $sv = trim((string) ($sValues[$idx] ?? ''));
                        if ($sl !== '' || $sv !== '') {
                            $specs[] = ['label' => $sl !== '' ? $sl : $sv, 'value' => $sl !== '' ? $sv : ''];
                        }
                    }
                } else {
                    foreach (solar_parse_lines((string) ($_POST['specs_lines'] ?? '')) as $line) {
                        $parts = array_map('trim', explode('|', $line, 2));
                        $specs[] = ['label' => $parts[0] ?? $line, 'value' => $parts[1] ?? ''];
                    }
                }

                $idealFor = is_array($_POST['ideal_for'] ?? null)
                    ? solar_clean_string_list($_POST['ideal_for'])
                    : solar_parse_lines((string) ($_POST['ideal_for_lines'] ?? ''));

                $processSteps = is_array($_POST['process_steps'] ?? null)
                    ? solar_clean_string_list($_POST['process_steps'])
                    : solar_parse_lines((string) ($_POST['process_steps_lines'] ?? ''));

                $dedicatedRoute = trim((string) ($_POST['dedicated_route'] ?? '')) ?: ('/solutions/' . $slug);

                solar_upsert_solution($id > 0 ? $id : null, [
                    'slug' => $slug,
                    'title' => $title,
                    'short_title' => trim((string) ($_POST['short_title'] ?? '')) ?: $title,
                    'category' => trim((string) ($_POST['category'] ?? 'Sector')),
                    'badge' => trim((string) ($_POST['badge'] ?? '')),
                    'tagline' => trim((string) ($_POST['tagline'] ?? '')),
                    'summary' => trim((string) ($_POST['summary'] ?? '')),
                    'image' => $img,
                    'image_alt' => trim((string) ($_POST['image_alt'] ?? $title)),
                    'ideal_for' => $idealFor,
                    'capacity_range' => trim((string) ($_POST['capacity_range'] ?? '')),
                    'key_benefits' => $benefits,
                    'specs' => $specs,
                    'process_steps' => $processSteps,
                    'dedicated_route' => $dedicatedRoute,
                    'seo_title' => trim((string) ($_POST['seo_title'] ?? $title)),
                    'seo_description' => trim((string) ($_POST['seo_description'] ?? '')),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                    'is_active' => !empty($_POST['is_active']),
                ]);
                $redirect('solutions', 'Solar solution saved and synced to the live website.');

            case 'delete_solution':
                solar_delete_solution((int) ($_POST['solution_id'] ?? 0));
                $redirect('solutions', 'Solar solution deleted.');

            case 'save_project':
                $id = (int) ($_POST['project_id'] ?? 0);
                $title = trim((string) ($_POST['title'] ?? ''));
                $slug = solar_slugify(trim((string) ($_POST['slug'] ?? '')) ?: $title);

                $img = trim((string) ($_POST['image'] ?? 'images/hero-solar-home.jpg'));
                if (!empty($_FILES['image_upload'])) {
                    $up = solar_handle_image_upload($_FILES['image_upload'], 'project-' . $slug);
                    if (!empty($up['error'])) {
                        $redirect('projects', $up['error'], 'error', $id > 0 ? ['edit' => $id] : ['new' => 1]);
                    }
                    if (!empty($up['ok'])) {
                        $img = $up['path'];
                    }
                }

                $highlights = is_array($_POST['highlights'] ?? null)
                    ? solar_clean_string_list($_POST['highlights'])
                    : solar_parse_lines((string) ($_POST['highlights_lines'] ?? ''));

                $locationStr = trim((string) ($_POST['location'] ?? ''));
                $postalCode = trim((string) ($_POST['postal_code'] ?? ''));
                if ($postalCode === '' && preg_match('/\b([1-8]\d{5})\b/', $locationStr, $pinMatch)) {
                    $postalCode = $pinMatch[1];
                }
                $latRaw = trim((string) ($_POST['latitude'] ?? ''));
                $lngRaw = trim((string) ($_POST['longitude'] ?? ''));
                $latVal = is_numeric($latRaw) ? (float) $latRaw : null;
                $lngVal = is_numeric($lngRaw) ? (float) $lngRaw : null;

                solar_upsert_project($id > 0 ? $id : null, [
                    'slug' => $slug,
                    'title' => $title,
                    'category' => trim((string) ($_POST['category'] ?? 'Residential')),
                    'location' => $locationStr,
                    'zone_name' => trim((string) ($_POST['zone_name'] ?? 'Lucknow')),
                    'postal_code' => $postalCode,
                    'latitude' => $latVal,
                    'longitude' => $lngVal,
                    'installed_date' => trim((string) ($_POST['installed_date'] ?? '')),
                    'capacity_label' => trim((string) ($_POST['capacity_label'] ?? '')),
                    'system_type' => trim((string) ($_POST['system_type'] ?? '')),
                    'highlights' => $highlights,
                    'summary' => trim((string) ($_POST['summary'] ?? '')),
                    'image' => $img,
                    'image_alt' => trim((string) ($_POST['image_alt'] ?? $title)),
                    'is_placeholder' => !empty($_POST['is_placeholder']),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                    'is_active' => !empty($_POST['is_active']),
                ]);
                $redirect('projects', 'Project gallery item saved.');

            case 'delete_project':
                solar_delete_project((int) ($_POST['project_id'] ?? 0));
                $redirect('projects', 'Project deleted.');

            case 'save_testimonial':
                $id = (int) ($_POST['testimonial_id'] ?? 0);
                $name = trim((string) ($_POST['name'] ?? ''));

                $avatar = trim((string) ($_POST['avatar'] ?? 'images/sample-customer-1.jpg'));
                if (!empty($_FILES['avatar_upload'])) {
                    $up = solar_handle_image_upload($_FILES['avatar_upload'], 'customer');
                    if (!empty($up['error'])) {
                        $redirect('testimonials', $up['error'], 'error', $id > 0 ? ['edit' => $id] : ['new' => 1]);
                    }
                    if (!empty($up['ok'])) {
                        $avatar = $up['path'];
                    }
                }

                solar_upsert_testimonial($id > 0 ? $id : null, [
                    'name' => $name,
                    'role_or_locality' => trim((string) ($_POST['role_or_locality'] ?? '')),
                    'system_badge' => trim((string) ($_POST['system_badge'] ?? '')),
                    'rating' => (int) ($_POST['rating'] ?? 5),
                    'quote' => trim((string) ($_POST['quote'] ?? '')),
                    'avatar' => $avatar,
                    'avatar_alt' => trim((string) ($_POST['avatar_alt'] ?? $name)),
                    'is_placeholder' => !empty($_POST['is_placeholder']),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                    'is_active' => !empty($_POST['is_active']),
                ]);
                $redirect('testimonials', 'Customer testimonial saved.');

            case 'delete_testimonial':
                solar_delete_testimonial((int) ($_POST['testimonial_id'] ?? 0));
                $redirect('testimonials', 'Testimonial deleted.');

            case 'save_subsidy':
                $tiers = [];
                if (is_array($_POST['tier_capacity'] ?? null)) {
                    $caps = $_POST['tier_capacity'];
                    $cens = is_array($_POST['tier_central'] ?? null) ? $_POST['tier_central'] : [];
                    $ups = is_array($_POST['tier_up'] ?? null) ? $_POST['tier_up'] : [];
                    $combs = is_array($_POST['tier_combined'] ?? null) ? $_POST['tier_combined'] : [];
                    $notesArr = is_array($_POST['tier_notes'] ?? null) ? $_POST['tier_notes'] : [];
                    foreach ($caps as $idx => $capRaw) {
                        $cap = trim((string) $capRaw);
                        $cen = trim((string) ($cens[$idx] ?? ''));
                        $upVal = trim((string) ($ups[$idx] ?? ''));
                        $comb = trim((string) ($combs[$idx] ?? ''));
                        $note = trim((string) ($notesArr[$idx] ?? ''));
                        if ($cap !== '' || $cen !== '' || $comb !== '') {
                            $tiers[] = [
                                'capacity' => $cap,
                                'central_subsidy' => $cen,
                                'up_state_top_up' => $upVal,
                                'combined_potential' => $comb,
                                'notes' => $note,
                            ];
                        }
                    }
                } else {
                    foreach (solar_parse_lines((string) ($_POST['tiers_lines'] ?? '')) as $line) {
                        $parts = array_map('trim', explode('|', $line));
                        $tiers[] = [
                            'capacity' => $parts[0] ?? '',
                            'central_subsidy' => $parts[1] ?? '',
                            'up_state_top_up' => $parts[2] ?? '',
                            'combined_potential' => $parts[3] ?? '',
                            'notes' => $parts[4] ?? '',
                        ];
                    }
                }

                $docs = [];
                if (is_array($_POST['doc_title'] ?? null)) {
                    $dTitles = $_POST['doc_title'];
                    $dDetails = is_array($_POST['doc_detail'] ?? null) ? $_POST['doc_detail'] : [];
                    foreach ($dTitles as $idx => $dtRaw) {
                        $dt = trim((string) $dtRaw);
                        $dd = trim((string) ($dDetails[$idx] ?? ''));
                        if ($dt !== '' || $dd !== '') {
                            $docs[] = ['title' => $dt, 'detail' => $dd];
                        }
                    }
                } else {
                    foreach (solar_parse_lines((string) ($_POST['documents_lines'] ?? '')) as $line) {
                        $parts = array_map('trim', explode('|', $line, 2));
                        $docs[] = ['title' => $parts[0] ?? '', 'detail' => $parts[1] ?? ''];
                    }
                }

                $steps = [];
                if (is_array($_POST['step_title'] ?? null)) {
                    $sNums = is_array($_POST['step_num'] ?? null) ? $_POST['step_num'] : [];
                    $sTitles = $_POST['step_title'];
                    $sDescs = is_array($_POST['step_desc'] ?? null) ? $_POST['step_desc'] : [];
                    foreach ($sTitles as $idx => $stRaw) {
                        $st = trim((string) $stRaw);
                        $sd = trim((string) ($sDescs[$idx] ?? ''));
                        $sn = trim((string) ($sNums[$idx] ?? ''));
                        if ($st !== '' || $sd !== '') {
                            $steps[] = [
                                'step' => $sn !== '' ? $sn : sprintf('%02d', count($steps) + 1),
                                'title' => $st,
                                'description' => $sd,
                            ];
                        }
                    }
                } else {
                    foreach (solar_parse_lines((string) ($_POST['steps_lines'] ?? '')) as $idx => $line) {
                        $parts = array_map('trim', explode('|', $line, 3));
                        if (count($parts) === 2) {
                            $steps[] = ['step' => sprintf('%02d', $idx + 1), 'title' => $parts[0], 'description' => $parts[1]];
                        } else {
                            $steps[] = ['step' => $parts[0] ?? sprintf('%02d', $idx + 1), 'title' => $parts[1] ?? '', 'description' => $parts[2] ?? ''];
                        }
                    }
                }

                $eligibility = is_array($_POST['eligibility'] ?? null)
                    ? solar_clean_string_list($_POST['eligibility'])
                    : solar_parse_lines((string) ($_POST['eligibility_lines'] ?? ''));

                solar_save_setting('subsidy_content', [
                    'tiers' => $tiers,
                    'eligibility' => $eligibility,
                    'documents' => $docs,
                    'steps' => $steps,
                    'disclaimer' => trim((string) ($_POST['disclaimer'] ?? '')),
                ]);
                $redirect('subsidy', 'Government subsidy schemes and documentation guidelines saved.');

            case 'save_faq':
                $id = (int) ($_POST['faq_id'] ?? 0);
                solar_upsert_faq($id > 0 ? $id : null, [
                    'category' => trim((string) ($_POST['category'] ?? 'General')),
                    'question' => trim((string) ($_POST['question'] ?? '')),
                    'answer' => trim((string) ($_POST['answer'] ?? '')),
                    'sort_order' => (int) ($_POST['sort_order'] ?? 0),
                    'is_active' => !empty($_POST['is_active']),
                ]);
                $redirect('subsidy', 'FAQ entry saved.');

            case 'delete_faq':
                solar_delete_faq((int) ($_POST['faq_id'] ?? 0));
                $redirect('subsidy', 'FAQ deleted.');

            case 'save_blog':
                $id = (int) ($_POST['blog_id'] ?? 0);
                $title = trim((string) ($_POST['title'] ?? ''));
                $slug = solar_slugify(trim((string) ($_POST['slug'] ?? '')) ?: $title);

                $img = trim((string) ($_POST['image'] ?? 'images/hero-solar-home.jpg'));
                if (!empty($_FILES['image_upload'])) {
                    $up = solar_handle_image_upload($_FILES['image_upload'], 'blog-' . $slug);
                    if (!empty($up['error'])) {
                        $redirect('blog', $up['error'], 'error', $id > 0 ? ['edit' => $id] : ['new' => 1]);
                    }
                    if (!empty($up['ok'])) {
                        $img = $up['path'];
                    }
                }

                $sections = [];
                if (is_array($_POST['sec_heading'] ?? null)) {
                    $headings = $_POST['sec_heading'];
                    $parasArr = is_array($_POST['sec_paragraphs'] ?? null) ? $_POST['sec_paragraphs'] : [];
                    $bulletsArr = is_array($_POST['sec_bullets'] ?? null) ? $_POST['sec_bullets'] : [];
                    foreach ($headings as $idx => $hRaw) {
                        $heading = trim((string) $hRaw);
                        $paragraphs = solar_parse_lines((string) ($parasArr[$idx] ?? ''));
                        $bullets = solar_parse_lines((string) ($bulletsArr[$idx] ?? ''));
                        if ($heading === '' && empty($paragraphs) && empty($bullets)) {
                            continue;
                        }
                        $item = [
                            'heading' => $heading !== '' ? $heading : 'Overview',
                            'paragraphs' => $paragraphs,
                        ];
                        if (!empty($bullets)) {
                            $item['bullets'] = $bullets;
                        }
                        $sections[] = $item;
                    }
                } else {
                    $bodyText = (string) ($_POST['sections_markdown'] ?? '');
                    $current = ['heading' => 'Overview', 'paragraphs' => [], 'bullets' => []];
                    $hasSection = false;
                    foreach (preg_split('/\r\n|\r|\n/', $bodyText) ?: [] as $rawLine) {
                        $line = trim($rawLine);
                        if ($line === '') {
                            continue;
                        }
                        if (str_starts_with($line, '## ')) {
                            if ($hasSection || !empty($current['paragraphs']) || !empty($current['bullets'])) {
                                if (empty($current['bullets'])) {
                                    unset($current['bullets']);
                                }
                                $sections[] = $current;
                            }
                            $current = ['heading' => trim(substr($line, 3)), 'paragraphs' => [], 'bullets' => []];
                            $hasSection = true;
                        } elseif (str_starts_with($line, '- ')) {
                            $current['bullets'][] = trim(substr($line, 2));
                            $hasSection = true;
                        } else {
                            $current['paragraphs'][] = $line;
                            $hasSection = true;
                        }
                    }
                    if ($hasSection) {
                        if (empty($current['bullets'])) {
                            unset($current['bullets']);
                        }
                        $sections[] = $current;
                    }
                }

                solar_upsert_blog_post($id > 0 ? $id : null, [
                    'slug' => $slug,
                    'title' => $title,
                    'category' => trim((string) ($_POST['category'] ?? 'Solar Guide')),
                    'read_time' => trim((string) ($_POST['read_time'] ?? '4 min read')),
                    'published_label' => trim((string) ($_POST['published_label'] ?? 'Lucknow Solar Guide')),
                    'excerpt' => trim((string) ($_POST['excerpt'] ?? '')),
                    'image' => $img,
                    'image_alt' => trim((string) ($_POST['image_alt'] ?? $title)),
                    'author' => trim((string) ($_POST['author'] ?? 'LUCKNOW SOLAR Engineering Desk')),
                    'seo_description' => trim((string) ($_POST['seo_description'] ?? '')),
                    'sections' => $sections,
                    'is_published' => !empty($_POST['is_published']),
                ]);
                $redirect('blog', 'Blog article saved.');

            case 'delete_blog':
                solar_delete_blog_post((int) ($_POST['blog_id'] ?? 0));
                $redirect('blog', 'Blog article deleted.');

            case 'save_legal':
                $privacyUsage = is_array($_POST['privacy_usage'] ?? null)
                    ? solar_clean_string_list($_POST['privacy_usage'])
                    : solar_parse_lines((string) ($_POST['privacy_usage_lines'] ?? ''));

                solar_save_setting('legal_content', [
                    'privacy_updated' => trim((string) ($_POST['privacy_updated'] ?? '')),
                    'privacy_collected' => trim((string) ($_POST['privacy_collected'] ?? '')),
                    'privacy_usage' => $privacyUsage,
                    'privacy_protection' => trim((string) ($_POST['privacy_protection'] ?? '')),
                    'terms_updated' => trim((string) ($_POST['terms_updated'] ?? '')),
                    'terms_calculator' => trim((string) ($_POST['terms_calculator'] ?? '')),
                    'terms_subsidy' => trim((string) ($_POST['terms_subsidy'] ?? '')),
                    'terms_placeholders' => trim((string) ($_POST['terms_placeholders'] ?? '')),
                    'terms_proposals' => trim((string) ($_POST['terms_proposals'] ?? '')),
                ]);
                $redirect('legal', 'Privacy Policy and Terms & Conditions saved.');

            case 'upload_media':
                $up = solar_handle_image_upload($_FILES['media_file'] ?? [], 'library');
                if (!empty($up['none'])) {
                    $redirect('media', 'Please select an image file to upload.', 'error');
                }
                if (!empty($up['error'])) {
                    $redirect('media', $up['error'], 'error');
                }
                $redirect('media', 'Image uploaded to assets/' . $up['path']);

            case 'delete_media':
                $relPath = (string) ($_POST['media_path'] ?? '');
                if (!preg_match('#^uploads/[a-zA-Z0-9._-]+$#', $relPath)) {
                    $redirect('media', 'Only custom uploaded files inside uploads/ can be deleted.', 'error');
                }
                $full = dirname(__DIR__, 2) . '/assets/' . $relPath;
                if (is_file($full)) {
                    unlink($full);
                }
                $redirect('media', 'Uploaded image removed.');

            case 'update_admin_account':
                $res = solar_update_admin_credentials(
                    (int) $admin['id'],
                    (string) ($_POST['username'] ?? ''),
                    (string) ($_POST['display_name'] ?? ''),
                    (string) ($_POST['current_password'] ?? ''),
                    (string) ($_POST['new_password'] ?? '')
                );
                if (empty($res['ok'])) {
                    $redirect('security', $res['error'] ?? 'Could not update credentials.', 'error');
                }
                $redirect('security', 'Admin account and security settings updated.');

            default:
                $redirect('overview', 'Unknown admin action requested.', 'error');
        }
    } catch (Throwable $e) {
        error_log('SOLAR ADMIN ERROR: ' . $e->getMessage());
        $redirect('overview', 'Save failed: ' . $e->getMessage(), 'error');
    }
}
