<?php
declare(strict_types=1);

require_once __DIR__ . '/cms.php';

const SOLAR_PROPERTY_TYPES = ['Residential', 'Commercial', 'Industrial'];

const SOLAR_ENQUIRY_STATUSES = [
    'new' => 'New Lead',
    'contacted' => 'Contacted',
    'site_visit_scheduled' => 'Site Visit Scheduled',
    'quoted' => 'Proposal Sent',
    'converted' => 'Converted',
    'archived' => 'Archived',
];

function solar_default_services_list(): array
{
    return [
        'Residential Rooftop Solar',
        'Commercial Solar Systems',
        'Industrial Solar Solutions',
        'On-Grid Solar Systems',
        'Off-Grid Solar Systems',
        'Hybrid Solar Systems',
        'Solar Panel Installation',
        'Solar Maintenance and Cleaning',
        'Solar Inverter and Battery Solutions',
        'PM Surya Ghar Subsidy Assistance',
    ];
}

function solar_get_allowed_services(): array
{
    $services = [];
    foreach (solar_get_solutions() as $sol) {
        $services[] = $sol['title'];
    }
    if (!in_array('PM Surya Ghar Subsidy Assistance', $services, true)) {
        $services[] = 'PM Surya Ghar Subsidy Assistance';
    }
    return !empty($services) ? $services : solar_default_services_list();
}

function solar_default_hero_content(): array
{
    return [
        'badge' => 'SOLAR LUCKNOW · Power Your Future with the Sun.',
        'heading_before' => 'Switch to Solar.',
        'heading_highlight' => 'Save More.',
        'heading_after' => 'Live Smarter.',
        'subtitle' => 'Affordable and reliable solar energy solutions for homes and businesses in Lucknow.',
        'primary_cta' => 'Get Free Solar Consultation',
        'secondary_cta' => 'Calculate Your Solar Savings',
        'trust_indicator' => 'Clean Energy | Lower Electricity Bills | Sustainable Future',
        'image' => 'images/hero-solar-home.jpg',
        'image_alt' => 'Modern contemporary Lucknow residence powered by rooftop solar panels at sunset',
    ];
}

function solar_default_about_content(): array
{
    return [
        'hero_badge' => 'About SOLAR LUCKNOW',
        'hero_title' => 'Powering Lucknow Homes & Businesses with Honest Solar Engineering',
        'hero_subtitle' => 'We believe adopting rooftop solar in Uttar Pradesh should feel clear, transparent, and engineered for 25+ years—never rushed by opaque quotes.',
        'intro_eyebrow' => 'Who We Are',
        'intro_heading' => 'Built in Lucknow, Engineered for Uttar Pradesh’s Climate',
        'intro_p1' => 'SOLAR LUCKNOW (SolarLucknow) is a dedicated solar energy company focused on designing and installing high-efficiency residential, commercial, and industrial solar PV systems across Lucknow and neighboring districts.',
        'intro_p2' => 'Summers in central Uttar Pradesh bring high rooftop temperatures and dust, followed by intense monsoon winds. Every system we design accounts for real local site conditions—right down to hot-dip galvanized structural wind bracing, waterproof terrace anchoring, dual AC/DC surge protection, and MVVNL net-metering compliance.',
        'team_image' => 'images/about-team-engineers.jpg',
        'team_image_alt' => 'SOLAR LUCKNOW engineering team inspecting a solar rooftop plant',
        'mission_title' => 'Our Mission',
        'mission_text' => 'To make clean, affordable, and structurally dependable solar energy simple to adopt for every homeowner, school, clinic, and factory in Lucknow—backed by honest system sizing and clear pricing.',
        'vision_title' => 'Our Vision',
        'vision_text' => 'To establish SOLAR LUCKNOW as Uttar Pradesh’s most trusted rooftop solar partner—known for clean craftsmanship, transparent guidance, and systems that consistently perform decade after decade.',
        'quality_points' => [
            'Genuine Tier-grade modules (with DCR documentation for subsidy sites)',
            'UV-protected DC cabling, crimped MC4 connectors, and 3-pit chemical earthing',
            'Non-leaking base anchor waterproofing or standing-seam shed clamps',
        ],
        'approach_points' => [
            'Conservative, realistic generation and payback projections—never inflated',
            'Clear milestone updates from feasibility to MVVNL net-meter activation',
            'Ongoing preventive cleaning & monitoring check-ins after commissioning',
        ],
    ];
}

function solar_default_legal_content(): array
{
    return [
        'privacy_updated' => 'December 2026',
        'privacy_collected' => 'When you submit a consultation, solar calculator follow-up, or contact enquiry on SOLAR LUCKNOW, we collect only the details you enter—such as your full name, mobile number, email address, city or PIN code, property category, monthly electricity bill range, requested service, and optional site notes.',
        'privacy_usage' => [
            'Preparing preliminary rooftop solar capacity and cost proposals.',
            'Coordinating site inspections in Lucknow and nearby districts.',
            'Providing documentation guidance for MVVNL net metering and PM Surya Ghar.',
        ],
        'privacy_protection' => 'We do not sell, rent, or trade your personal phone number or email address to unrelated third-party lead aggregators. Stored enquiry records are retained solely to respond to your request and maintain service continuity.',
        'terms_updated' => 'December 2026',
        'terms_calculator' => 'All numbers shown by the Solar Savings Calculator—including suggested kW size, cost ranges, monthly savings, annual savings, and payback periods—are non-binding planning estimates. Actual project cost and electrical output depend on physical roof inspection, shading analysis, structural mounting height, brand selection, sanctioned load, and local DISCOM electricity tariffs.',
        'terms_subsidy' => 'Subsidy tables and workflows describe public policy structures (such as PM Surya Ghar: Muft Bijli Yojana and applicable UPNEDA state norms). Subsidy eligibility, portal approval, inspection, and Direct Benefit Transfer (DBT) disbursement are determined exclusively by government agencies (MNRE/UPNEDA/DISCOMs). SOLAR LUCKNOW does not guarantee subsidy approval or payout timelines.',
        'terms_placeholders' => 'Marked sample project gallery entries, editable trust indicators, and sample testimonials serve strictly as layout and conceptual showcases until replaced with verified project records.',
        'terms_proposals' => 'Only a written, signed project quotation following a physical Lucknow site assessment constitutes a binding commercial offer. Equipment warranties remain subject to respective OEM manufacturer warranty terms.',
    ];
}

function solar_default_solutions(): array
{
    return [
        [
            'slug' => 'residential-rooftop-solar',
            'title' => 'Residential Rooftop Solar',
            'short_title' => 'Residential Solar',
            'category' => 'Sector',
            'badge' => 'Subsidy Eligible',
            'tagline' => 'Turn your Lucknow terrace into a reliable 25-year clean-energy asset.',
            'summary' => 'Tailored rooftop solar systems (1 kW – 15 kW) for independent homes, bungalows, and villas across Lucknow with MVVNL net-metering support and PM Surya Ghar documentation guidance.',
            'image' => 'images/residential-solar.jpg',
            'image_alt' => 'Modern residential home rooftop equipped with monocrystalline solar panels',
            'ideal_for' => [
                'Independent homes in Gomti Nagar, Indira Nagar, Aliganj & Jankipuram',
                'Villas & duplex residences with 100–1,200 sq. ft. shadow-free terrace',
                'Families seeking lower monthly MVVNL electricity bills',
            ],
            'capacity_range' => '1 kW to 15 kW+',
            'key_benefits' => [
                [
                    'title' => 'PM Surya Ghar & UP Top-Up Guidance',
                    'detail' => 'Structured assistance for residential DCR module compliance, feasibility application, and portal paperwork via pmsuryaghar.gov.in.',
                ],
                [
                    'title' => 'Elevated Gazebo & Terrace-Friendly Structures',
                    'detail' => 'Hot-dip galvanized / anodized mounting options designed so you keep usable shaded terrace space underneath.',
                ],
                [
                    'title' => 'High-Efficiency Mono-PERC / TOPCon Modules',
                    'detail' => 'Engineered for Uttar Pradesh high-ambient summer temperatures with strong low-light yield.',
                ],
            ],
            'specs' => [
                ['label' => 'Typical System Sizes', 'value' => '2 kW, 3 kW, 5 kW, 8 kW, 10 kW'],
                ['label' => 'Roof Space Needed', 'value' => '~85–100 sq. ft. per kW (shadow-free)'],
                ['label' => 'Grid Interface', 'value' => 'Bi-directional Net Metering (MVVNL)'],
                ['label' => 'Indicative Payback', 'value' => 'Approx. 3 to 4.5 years (site & tariff dependent)'],
            ],
            'process_steps' => [
                'Roof shadow survey & sanctioned load review',
                'Custom 3D shading layout & itemized quote',
                'Portal feasibility & structural installation',
                'MVVNL net meter inspection & system commissioning',
            ],
            'dedicated_route' => '/residential-solar',
            'seo_title' => 'Residential Solar Panels in Lucknow | Rooftop Solar for Homes | SOLAR LUCKNOW',
            'seo_description' => 'Install reliable residential rooftop solar in Lucknow with SOLAR LUCKNOW. Explore 2 kW–10 kW home solar systems, net metering, and PM Surya Ghar subsidy guidance.',
        ],
        [
            'slug' => 'commercial-solar-systems',
            'title' => 'Commercial Solar Systems',
            'short_title' => 'Commercial Solar',
            'category' => 'Sector',
            'badge' => 'High Daytime ROI',
            'tagline' => 'Protect business margins against rising daytime commercial power tariffs.',
            'summary' => 'High-yield commercial rooftop solar arrays (10 kW – 250 kW) engineered for offices, schools, hospitals, hotels, showrooms, and retail plazas in Lucknow.',
            'image' => 'images/commercial-solar.jpg',
            'image_alt' => 'Commercial office building rooftop fitted with geometric solar photovoltaic array',
            'ideal_for' => [
                'Hospitals, clinics & diagnostic centres running daytime HVAC loads',
                'Schools, colleges & coaching campuses across Lucknow',
                'Corporate offices, banquet halls, hotels & showrooms',
            ],
            'capacity_range' => '10 kW to 250 kW+',
            'key_benefits' => [
                [
                    'title' => 'Daytime Load Synchronization',
                    'detail' => 'Commercial tariff hours overlap directly with peak solar generation, delivering fast capital payback.',
                ],
                [
                    'title' => 'Tax & Depreciation Advantage',
                    'detail' => 'Eligible commercial entities can consult their chartered accountant regarding accelerated depreciation benefits.',
                ],
                [
                    'title' => 'Zero-Disruption Weekend Commissioning',
                    'detail' => 'Clean electrical integration with DG sync / zero-export controllers where net-metering limits apply.',
                ],
            ],
            'specs' => [
                ['label' => 'Typical Capacity', 'value' => '10 kW – 250 kW'],
                ['label' => 'Inverter Architecture', 'value' => '3-Phase Multi-MPPT String Inverters'],
                ['label' => 'Monitoring', 'value' => 'Real-time cloud telemetry & string diagnostics'],
                ['label' => 'Compliance', 'value' => 'CEIG / DISCOM safety & earthing standards'],
            ],
            'process_steps' => [
                '12-month electricity bill & load profile audit',
                'Structural wind-load & earthing engineering design',
                'Scheduled low-disruption installation',
                'DISCOM synchronization & preventive AMC handover',
            ],
            'dedicated_route' => '/commercial-solar',
            'seo_title' => 'Commercial Solar Installation in Lucknow | Business Rooftop Solar | SOLAR LUCKNOW',
            'seo_description' => 'Reduce commercial electricity costs in Lucknow. SOLAR LUCKNOW designs and installs 10 kW–250 kW commercial solar systems for offices, schools, hospitals, and hotels.',
        ],
        [
            'slug' => 'industrial-solar-solutions',
            'title' => 'Industrial Solar Solutions',
            'short_title' => 'Industrial Solar',
            'category' => 'Sector',
            'badge' => 'Megawatt Scale',
            'tagline' => 'Scalable captive solar power for factories, cold storages, and warehouses.',
            'summary' => 'Turnkey industrial solar plants (50 kW – 1 MW+) on tin-shed PEB roofs and open industrial land in Amausi, Nadarganj, Chinhat, Kursi Road, and Barabanki.',
            'image' => 'images/industrial-solar.jpg',
            'image_alt' => 'Large industrial manufacturing facility roof covered in parallel solar arrays',
            'ideal_for' => [
                'Manufacturing units, rolling mills & food processing plants',
                'Cold storages, warehousing & logistics parks',
                'Dairy, agro-processing & packaging facilities',
            ],
            'capacity_range' => '50 kW to 1 MW+',
            'key_benefits' => [
                [
                    'title' => 'Non-Penetrating Tin-Shed Clamps',
                    'detail' => 'Standing-seam / trapezoidal aluminum rails engineered to protect industrial roofing sheets against leaks.',
                ],
                [
                    'title' => 'DG Synchronization & Power Factor Care',
                    'detail' => 'Integrated reverse-power protection relays and DG-PV controllers for uninterrupted plant operations.',
                ],
                [
                    'title' => 'Stringent Industrial Safety',
                    'detail' => 'Dedicated AC/DC lightning arrestors, chemical earthing pits, walkway grates, and safety lifelines.',
                ],
            ],
            'specs' => [
                ['label' => 'Plant Scale', 'value' => '50 kW – 1,000 kWp+'],
                ['label' => 'Roof Types', 'value' => 'PEB Metal Shed, RCC, or Ground-Mounted'],
                ['label' => 'Protection', 'value' => 'SPD Type I+II, LA, DC Isolators & Walkways'],
                ['label' => 'O&M Support', 'value' => 'Scheduled thermography & module wash cycles'],
            ],
            'process_steps' => [
                'PEB purlin structural feasibility & transformer study',
                'Detailed engineering & CEIG / DISCOM approvals',
                'Turnkey EPC installation with safety walk-paths',
                'Commissioning, relay testing & annual performance SLA',
            ],
            'dedicated_route' => '/industrial-solar',
            'seo_title' => 'Industrial Solar Solutions in Lucknow | Factory & Warehouse Solar EPC | SOLAR LUCKNOW',
            'seo_description' => 'Captive rooftop & ground-mounted industrial solar EPC in Lucknow, Amausi & Chinhat. Non-penetrating shed mounting, DG sync, and turnkey safety compliance.',
        ],
        [
            'slug' => 'on-grid-solar-systems',
            'title' => 'On-Grid Solar Systems',
            'short_title' => 'On-Grid Solar',
            'category' => 'System Type',
            'badge' => 'Highest ROI',
            'tagline' => 'Grid-tied solar with bi-directional net metering for maximum bill savings.',
            'summary' => 'Battery-free grid-connected solar systems that power daytime appliances directly and export surplus units to the MVVNL grid via net metering.',
            'image' => 'images/solar-farm-aerial.jpg',
            'image_alt' => 'Clean grid-connected solar photovoltaic panel array operating in bright daylight',
            'ideal_for' => [
                'Urban Lucknow neighborhoods with reliable grid supply',
                'Homeowners claiming PM Surya Ghar residential subsidy',
                'Lowest upfront cost and fastest financial payback',
            ],
            'capacity_range' => '1 kW to 500 kW+',
            'key_benefits' => [
                [
                    'title' => 'No Battery Replacement Cost',
                    'detail' => 'Uses the utility grid as a virtual bank via net metering, keeping CAPEX low and reliability high.',
                ],
                [
                    'title' => 'Export Surplus Daytime Units',
                    'detail' => 'Excess daytime generation is credited against evening and night electricity consumption.',
                ],
                [
                    'title' => 'Eligible for Government Subsidy',
                    'detail' => 'Residential on-grid installations with DCR panels qualify under PM Surya Ghar guidelines.',
                ],
            ],
            'specs' => [
                ['label' => 'Grid Backup', 'value' => 'Syncs with MVVNL grid (anti-islanding safety)'],
                ['label' => 'Metering', 'value' => 'Bi-directional Net Meter'],
                ['label' => 'Maintenance', 'value' => 'Minimal — periodic water cleaning only'],
                ['label' => 'Inverter Type', 'value' => 'Single / Three-Phase On-Grid String Inverter'],
            ],
            'process_steps' => [
                'Bill & sanctioned load verification',
                'On-grid array & inverter sizing',
                'Safe AC/DC installation with dual earthing',
                'Net meter testing & live app monitoring setup',
            ],
            'dedicated_route' => '/solutions/on-grid-solar-systems',
            'seo_title' => 'On-Grid Solar Systems in Lucknow | Net Metering Solar | SOLAR LUCKNOW',
            'seo_description' => 'Install grid-tied on-grid solar systems in Lucknow with net metering. Maximum electricity bill savings and PM Surya Ghar subsidy eligibility for homes.',
        ],
        [
            'slug' => 'off-grid-solar-systems',
            'title' => 'Off-Grid Solar Systems',
            'short_title' => 'Off-Grid Solar',
            'category' => 'System Type',
            'badge' => '100% Energy Independent',
            'tagline' => 'Reliable autonomous solar power with battery storage for outage-prone zones.',
            'summary' => 'Self-sufficient solar + battery systems designed for farmhouses, outer Lucknow corridors, rural clinics, and sites facing frequent voltage drops or power cuts.',
            'image' => 'images/hybrid-battery-inverter.jpg',
            'image_alt' => 'Modern solar inverter and battery storage system mounted cleanly on a utility wall',
            'ideal_for' => [
                'Farmhouses, outskirts & developing Lucknow colonies',
                'Clinics, telecom points & critical loads needing backup',
                'Properties without stable daytime utility grid supply',
            ],
            'capacity_range' => '1 kW to 30 kW',
            'key_benefits' => [
                [
                    'title' => '24/7 Backup Independence',
                    'detail' => 'Stores solar power in deep-cycle tubular or LiFePO4 batteries to keep lights, fans, pumps, and refrigerators running during outages.',
                ],
                [
                    'title' => 'Smart MPPT Charge Control',
                    'detail' => 'Extracts up to 30% higher solar harvest than legacy PWM charge controllers.',
                ],
                [
                    'title' => 'Expandable Battery Banks',
                    'detail' => 'Configurable autonomy hours matched to your critical evening load profile.',
                ],
            ],
            'specs' => [
                ['label' => 'Battery Options', 'value' => 'LiFePO4 Lithium or C10 Solar Tubular'],
                ['label' => 'Grid Dependency', 'value' => 'Works independently even during grid blackouts'],
                ['label' => 'Controller', 'value' => 'High-efficiency MPPT PCU'],
                ['label' => 'Protection', 'value' => 'Overcharge, deep-discharge & surge protection'],
            ],
            'process_steps' => [
                'Critical backup load audit (watts & backup hours)',
                'Battery bank & MPPT PCU capacity engineering',
                'Clean weather-protected battery rack installation',
                'Load changeover testing & handover training',
            ],
            'dedicated_route' => '/solutions/off-grid-solar-systems',
            'seo_title' => 'Off-Grid Solar Systems in Lucknow | Battery Backup Solar | SOLAR LUCKNOW',
            'seo_description' => 'Independent off-grid solar systems with lithium or tubular battery backup in Lucknow and surrounding UP areas. Ideal for power cuts and farmhouses.',
        ],
        [
            'slug' => 'hybrid-solar-systems',
            'title' => 'Hybrid Solar Systems',
            'short_title' => 'Hybrid Solar',
            'category' => 'System Type',
            'badge' => 'Best of Both Worlds',
            'tagline' => 'Net-metered bill savings plus instant battery backup during grid cuts.',
            'summary' => 'Intelligent hybrid inverters combine grid export benefits with lithium/tubular battery backup so your home or clinic stays powered even when the neighborhood grid goes down.',
            'image' => 'images/hybrid-battery-inverter.jpg',
            'image_alt' => 'Sleek wall-mounted hybrid solar inverter and lithium battery backup system',
            'ideal_for' => [
                'Homeowners wanting both electricity savings & seamless outage backup',
                'Work-from-home professionals, clinics & boutique offices',
                'Homes replacing noisy fuel generators or legacy inverters',
            ],
            'capacity_range' => '3 kW to 50 kW',
            'key_benefits' => [
                [
                    'title' => 'Zero-Downtime Switchover',
                    'detail' => 'Millisecond transfer keeps Wi-Fi routers, computers, medical equipment, and air conditioners running seamlessly.',
                ],
                [
                    'title' => 'Programmable Priority Modes',
                    'detail' => 'Choose solar-first self-consumption, battery reserve protection, or grid-export optimization.',
                ],
                [
                    'title' => 'Clean Lithium Storage Ready',
                    'detail' => 'Compact wall-mounted LiFePO4 battery compatibility with zero acid fumes or water top-ups.',
                ],
            ],
            'specs' => [
                ['label' => 'Transfer Time', 'value' => '< 10–20 ms UPS-grade switchover'],
                ['label' => 'Storage Compatibility', 'value' => 'High/Low-voltage LiFePO4 & Lead-Acid'],
                ['label' => 'Grid Interaction', 'value' => 'Bi-directional export + zero-export modes'],
                ['label' => 'App Telemetry', 'value' => 'Solar, Grid, Battery & Load live flows'],
            ],
            'process_steps' => [
                'Split critical vs. heavy load circuit mapping',
                'Hybrid inverter & battery sizing',
                'Dedicated DB changeover & earthing installation',
                'App pairing & outage simulation check',
            ],
            'dedicated_route' => '/solutions/hybrid-solar-systems',
            'seo_title' => 'Hybrid Solar Systems in Lucknow | Solar + Battery + Net Metering | SOLAR LUCKNOW',
            'seo_description' => 'Smart hybrid solar systems in Lucknow combining net-metered savings with silent lithium battery backup during power outages.',
        ],
        [
            'slug' => 'solar-panel-installation',
            'title' => 'Solar Panel Installation',
            'short_title' => 'Panel Installation',
            'category' => 'Lifecycle Service',
            'badge' => 'Engineered Build',
            'tagline' => 'Precision structural & electrical execution built for 25+ years of weather.',
            'summary' => 'End-to-end solar EPC engineering using wind-rated galvanized structures, UV-stabilized DC cabling, proper MC4 crimping, chemical earthing, and lightning arrestors.',
            'image' => 'images/about-team-engineers.jpg',
            'image_alt' => 'Solar engineering team inspecting rooftop photovoltaic mounting and wiring',
            'ideal_for' => [
                'New installations requiring waterproof terrace mounting',
                'Architects & builders integrating solar into new Lucknow homes',
                'Property owners seeking clean concealed conduit aesthetics',
            ],
            'capacity_range' => '1 kW to 1 MW+',
            'key_benefits' => [
                [
                    'title' => 'Leak-Proof Anchor & Chemical Sealing',
                    'detail' => 'Precision RCC drilling with epoxy waterproofing or non-penetrating ballasted / tin-shed clamps.',
                ],
                [
                    'title' => '3-Pit Earthing & Surge Defense',
                    'detail' => 'Separate DC, AC, and Lightning Arrestor earthing pits plus Type-II SPDs for monsoon safety.',
                ],
                [
                    'title' => 'Neat Architectural Conduit Routing',
                    'detail' => 'UV-grade XLPO solar cables routed neatly in galvanized/PVC conduits without loose terrace wiring.',
                ],
            ],
            'specs' => [
                ['label' => 'Structure Material', 'value' => 'Hot-Dip Galvanized (HDG) / Anodized Aluminum'],
                ['label' => 'Wind Resistance', 'value' => 'Engineered up to 150 km/h local gusts'],
                ['label' => 'Tilt & Orientation', 'value' => 'Optimized ~24°–26° South for Lucknow'],
                ['label' => 'Safety Gear', 'value' => 'ACDB, DCDB, MCCB & Fire-safe isolators'],
            ],
            'process_steps' => [
                'Laser roof measurement & structural load check',
                'Base plate waterproofing & torque-checked racking',
                'DC stringing, ACDB/DCDB termination & earthing',
                'Polarity, insulation & IV-curve verification',
            ],
            'dedicated_route' => '/solutions/solar-panel-installation',
            'seo_title' => 'Solar Panel Installation in Lucknow | Certified Engineering Execution | SOLAR LUCKNOW',
            'seo_description' => 'Professional solar panel installation in Lucknow with waterproof mounting, dual earthing, surge protection, and clean architectural conduit routing.',
        ],
        [
            'slug' => 'solar-maintenance-and-cleaning',
            'title' => 'Solar Maintenance and Cleaning',
            'short_title' => 'Maintenance & Cleaning',
            'category' => 'Lifecycle Service',
            'badge' => 'Yield Protection',
            'tagline' => 'Keep dust, bird droppings, and loose connections from stealing up to 25% yield.',
            'summary' => 'Scheduled AMC packages, soft-bristle deionized/filtered panel washing, thermal hotspot inspection, inverter health checks, and torque audits for Lucknow solar plants.',
            'image' => 'images/solar-maintenance.jpg',
            'image_alt' => 'Uniformed solar technician cleaning rooftop solar modules with specialized soft brush',
            'ideal_for' => [
                'Existing rooftop plants experiencing generation drop due to Lucknow dust',
                'Commercial & industrial sites needing quarterly thermal audits',
                'Homeowners wanting hassle-free scheduled cleaning & inverter checks',
            ],
            'capacity_range' => 'All Rooftop & Ground Plants',
            'key_benefits' => [
                [
                    'title' => 'Scratch-Free Soft Microfiber Washing',
                    'detail' => 'Low-TDS water and non-abrasive solar brushes protect anti-reflective glass coatings.',
                ],
                [
                    'title' => 'Thermal & Electrical Diagnostics',
                    'detail' => 'Identifies hot spots, loose MC4 connectors, corroded earthing, or string underperformance early.',
                ],
                [
                    'title' => 'Generation Benchmarking Report',
                    'detail' => 'Before-and-after kWh telemetry review after every scheduled visit.',
                ],
            ],
            'specs' => [
                ['label' => 'Visit Cadence', 'value' => 'Monthly, Bi-monthly, or Quarterly AMC'],
                ['label' => 'Inspection Points', 'value' => 'Modules, MC4s, ACDB/DCDB, Earthing, Inverter'],
                ['label' => 'Safety', 'value' => 'Harnessed technicians & morning cool-glass washes'],
                ['label' => 'Coverage', 'value' => 'Available even for systems installed by other vendors'],
            ],
            'process_steps' => [
                'Baseline generation & inverter error log check',
                'Early-morning cool-surface soft module cleaning',
                'DC voltage, earthing resistance & torque check',
                'Digital health report shared via WhatsApp/Email',
            ],
            'dedicated_route' => '/solutions/solar-maintenance-and-cleaning',
            'seo_title' => 'Solar Panel Cleaning & Maintenance AMC in Lucknow | SOLAR LUCKNOW',
            'seo_description' => 'Boost solar power output in Lucknow with professional solar panel cleaning, thermal inspection, and preventive AMC maintenance by SOLAR LUCKNOW.',
        ],
        [
            'slug' => 'solar-inverter-and-battery-solutions',
            'title' => 'Solar Inverter and Battery Solutions',
            'short_title' => 'Inverters & Batteries',
            'category' => 'Lifecycle Service',
            'badge' => 'Smart Storage',
            'tagline' => 'High-efficiency MPPT inverters and long-life LiFePO4 batteries built for Indian heat.',
            'summary' => 'Supply, sizing, and retrofit upgrades for on-grid string inverters, hybrid inverters, microinverters, and lithium iron phosphate (LiFePO4) energy storage.',
            'image' => 'images/solar-install-team.jpg',
            'image_alt' => 'Solar engineers preparing high-efficiency photovoltaic installation and inverter connections',
            'ideal_for' => [
                'Upgrading older lead-acid inverters to high-efficiency lithium hybrid systems',
                'Shaded multi-orientation roofs needing dual-MPPT or microinverters',
                'Backup-critical homes, offices, and IT rooms',
            ],
            'capacity_range' => '1 kVA to 100 kVA+',
            'key_benefits' => [
                [
                    'title' => 'LiFePO4 Thermal Stability',
                    'detail' => 'Long cycle life, fast charging, zero maintenance, and compact wall-mounted footprints.',
                ],
                [
                    'title' => 'High-Efficiency String & Microinverters',
                    'detail' => 'Over 97.5% conversion efficiency with Wi-Fi / 4G mobile monitoring.',
                ],
                [
                    'title' => 'Authorized Service & Warranty Support',
                    'detail' => 'Proper DC surge sizing and ventilation placement so warranties remain valid.',
                ],
            ],
            'specs' => [
                ['label' => 'Inverter Topologies', 'value' => 'On-Grid, Hybrid, Off-Grid MPPT, Microinverter'],
                ['label' => 'Battery Chemistry', 'value' => 'LiFePO4 Lithium & Heavy-Duty Solar Tubular'],
                ['label' => 'Ingress Rating', 'value' => 'IP65 outdoor-rated options available'],
                ['label' => 'Connectivity', 'value' => 'Wi-Fi / Ethernet mobile monitoring app'],
            ],
            'process_steps' => [
                'Backup wattage & surge load assessment',
                'Battery Ah/kWh and inverter kVA matching',
                'Ventilated wall mounting & DC breaker protection',
                'BMS pairing & backup runtime verification',
            ],
            'dedicated_route' => '/solutions/solar-inverter-and-battery-solutions',
            'seo_title' => 'Solar Inverter & Lithium Battery Solutions in Lucknow | SOLAR LUCKNOW',
            'seo_description' => 'Upgrade to high-efficiency on-grid, hybrid solar inverters and LiFePO4 batteries in Lucknow. Expert sizing, installation, and monitoring setup.',
        ],
    ];
}

function solar_default_projects(): array
{
    return [
        [
            'slug' => 'proj-gomti-nagar-5kw',
            'title' => '5 kW Elevated Terrace Residential Array',
            'category' => 'Residential',
            'location' => 'Gomti Nagar, Lucknow (Sample Location)',
            'capacity_label' => '5 kW On-Grid',
            'system_type' => 'Elevated Gazebo Structure + Net Metering',
            'highlights' => [
                'Walkable shaded rooftop preserved beneath panels',
                'MVVNL bi-directional net-metering architecture',
                'Designed for PM Surya Ghar DCR compliance',
            ],
            'summary' => 'Sample architectural layout demonstrating a 5 kW raised rooftop array suited for independent Lucknow duplex homes with terrace seating.',
            'image' => 'images/hero-solar-home.jpg',
            'image_alt' => 'Sample showcase of a modern home with rooftop solar panels at golden hour',
            'is_placeholder' => true,
        ],
        [
            'slug' => 'proj-indira-nagar-3kw',
            'title' => '3 kW Hybrid Home Solar + Lithium Backup',
            'category' => 'Residential',
            'location' => 'Indira Nagar, Lucknow (Sample Location)',
            'capacity_label' => '3 kW Hybrid',
            'system_type' => 'Hybrid Inverter + LiFePO4 Wall Battery',
            'highlights' => [
                'Seamless UPS switchover during grid outages',
                'Daytime solar export + night battery reserve',
                'Compact utility-room battery placement',
            ],
            'summary' => 'Sample residential configuration pairing 3 kW rooftop generation with compact lithium storage for uninterrupted home office and family comfort.',
            'image' => 'images/residential-solar.jpg',
            'image_alt' => 'Sample showcase of residential rooftop solar panel installation',
            'is_placeholder' => true,
        ],
        [
            'slug' => 'proj-hazratganj-35kw',
            'title' => '35 kW Healthcare & Office Rooftop Plant',
            'category' => 'Commercial',
            'location' => 'Mahanagar / Hazratganj Corridor, Lucknow (Sample)',
            'capacity_label' => '35 kW Commercial',
            'system_type' => '3-Phase Multi-MPPT String Inverter',
            'highlights' => [
                'Offsets peak daytime air-conditioning & diagnostic loads',
                'Non-intrusive weekend electrical tie-in',
                'Cloud string-level performance monitoring',
            ],
            'summary' => 'Sample commercial rooftop blueprint showcasing high daytime self-consumption for urban clinics, offices, and educational campuses.',
            'image' => 'images/commercial-solar.jpg',
            'image_alt' => 'Sample showcase of a commercial building with rooftop solar arrays',
            'is_placeholder' => true,
        ],
        [
            'slug' => 'proj-shaheed-path-60kw',
            'title' => '60 kW Educational Campus Solar Canopy',
            'category' => 'Commercial',
            'location' => 'Shaheed Path / Sushant Golf City, Lucknow (Sample)',
            'capacity_label' => '60 kW On-Grid',
            'system_type' => 'Ballasted & Anchored RCC Array',
            'highlights' => [
                'Reduces thermal heat gain on top-floor classrooms',
                'Dual lightning arrestor & Type I+II surge array',
                'Scheduled quarterly preventive wash & audit',
            ],
            'summary' => 'Sample institutional solar deployment illustrating multi-row shading geometry and top-floor thermal insulation benefits.',
            'image' => 'images/solar-farm-aerial.jpg',
            'image_alt' => 'Sample showcase of clean multi-row solar photovoltaic array',
            'is_placeholder' => true,
        ],
        [
            'slug' => 'proj-amausi-150kw',
            'title' => '150 kW Industrial Tin-Shed Captive Plant',
            'category' => 'Industrial',
            'location' => 'Amausi Industrial Area, Lucknow (Sample)',
            'capacity_label' => '150 kW Industrial',
            'system_type' => 'Non-Penetrating PEB Rail + DG Sync',
            'highlights' => [
                'Zero roof-sheet puncture mounting clamps',
                'DG-PV reverse power relay synchronization',
                'Dedicated roof walkways & safety lifelines',
            ],
            'summary' => 'Sample industrial solar engineering concept tailored for manufacturing units and cold storages around Amausi and Chinhat.',
            'image' => 'images/industrial-solar.jpg',
            'image_alt' => 'Sample showcase of a large industrial warehouse roof covered in solar panels',
            'is_placeholder' => true,
        ],
        [
            'slug' => 'proj-chinhat-100kw',
            'title' => '100 kW Logistics & Cold-Chain Solar EPC',
            'category' => 'Industrial',
            'location' => 'Chinhat / Barabanki Road, Lucknow (Sample)',
            'capacity_label' => '100 kW Industrial',
            'system_type' => 'High-Yield Bifacial / Mono-PERC Array',
            'highlights' => [
                'Matched to continuous daytime refrigeration load',
                'CEIG-ready electrical schematic & chemical earthing',
                'Remote yield & string fault alerts',
            ],
            'summary' => 'Sample warehouse solar installation model engineered for continuous daytime cold-storage compressors and logistics hubs.',
            'image' => 'images/solar-maintenance.jpg',
            'image_alt' => 'Sample showcase of solar maintenance inspection on large panel array',
            'is_placeholder' => true,
        ],
    ];
}

function solar_default_subsidy_data(): array
{
    return [
        'tiers' => [
            [
                'capacity' => '1 kW Residential On-Grid',
                'central_subsidy' => '₹30,000',
                'up_state_top_up' => '₹15,000',
                'combined_potential' => 'Up to ₹45,000',
                'notes' => 'Suitable for small homes (~100–130 units/month).',
            ],
            [
                'capacity' => '2 kW Residential On-Grid',
                'central_subsidy' => '₹60,000',
                'up_state_top_up' => '₹30,000',
                'combined_potential' => 'Up to ₹90,000',
                'notes' => 'Ideal for 2–3 BHK homes (~200–260 units/month).',
            ],
            [
                'capacity' => '3 kW & Above Residential On-Grid',
                'central_subsidy' => '₹78,000 (Capped)',
                'up_state_top_up' => '₹30,000 (Max Cap)',
                'combined_potential' => 'Up to ₹1,08,000',
                'notes' => 'Central & UP subsidies cap at 3 kW; larger homes still receive the capped amount.',
            ],
            [
                'capacity' => 'GHS / RWA Common Facilities',
                'central_subsidy' => '₹18,000 / kW',
                'up_state_top_up' => 'As per UPNEDA norms',
                'combined_potential' => 'Up to 500 kW capacity',
                'notes' => 'Calculated at max 3 kW per flat inclusive of individual rooftop plants.',
            ],
        ],
        'eligibility' => [
            'Applicant must be an individual residential homeowner (commercial, industrial, and institutional meters are excluded from residential DBT subsidy).',
            'Active residential electricity connection in the applicant\'s name with the local DISCOM (such as MVVNL in Lucknow).',
            'Shadow-free, structurally sound rooftop owned by the applicant (or with valid legal ownership documentation).',
            'Installation must use DCR (Domestic Content Requirement — Made-in-India cell & module) solar panels.',
            'System must be grid-connected (on-grid/net-metered) and executed through a vendor registered on the official PM Surya Ghar portal.',
            'No previous residential solar rooftop subsidy availed against the same electricity consumer connection.',
        ],
        'documents' => [
            ['title' => 'Latest Residential Electricity Bill', 'detail' => 'Showing MVVNL consumer account number, sanctioned load, and consumer name.'],
            ['title' => 'Aadhaar Card & Aadhaar-Linked Mobile', 'detail' => 'Required for applicant verification and OTP login on pmsuryaghar.gov.in.'],
            ['title' => 'Bank Passbook / Cancelled Cheque', 'detail' => 'Active bank account in the applicant\'s name for Direct Benefit Transfer (DBT).'],
            ['title' => 'Roof / Property Ownership Proof', 'detail' => 'House registry, municipal house tax receipt, or allotment letter.'],
            ['title' => 'Passport-Size Photograph', 'detail' => 'Clear recent photograph of the electricity connection holder.'],
        ],
        'steps' => [
            ['step' => '01', 'title' => 'Register on National Portal', 'description' => 'Visit pmsuryaghar.gov.in, select Uttar Pradesh and your DISCOM (MVVNL for Lucknow), and link your consumer account number.'],
            ['step' => '02', 'title' => 'Submit Rooftop Solar Application', 'description' => 'Apply for residential rooftop solar capacity matched to your sanctioned load and roof space.'],
            ['step' => '03', 'title' => 'DISCOM Technical Feasibility', 'description' => 'MVVNL reviews grid feasibility and approves the proposed kW capacity on the portal.'],
            ['step' => '04', 'title' => 'Install DCR System via Empanelled Vendor', 'description' => 'Complete installation using compliant DCR panels, serial-number verification, and safety earthing.'],
            ['step' => '05', 'title' => 'Net Meter & Inspection', 'description' => 'Submit installation details and apply for net metering; DISCOM officials inspect and issue the commissioning certificate.'],
            ['step' => '06', 'title' => 'DBT Subsidy Disbursement', 'description' => 'Submit bank account details on the portal after commissioning; central and applicable UP state DBT disbursements are processed directly by authorities.'],
        ],
        'disclaimer' => 'Government subsidies are subject to prevailing MNRE, UPNEDA, and DISCOM (MVVNL) scheme guidelines, portal norms, DCR module verification, and budget availability. SOLAR LUCKNOW provides documentation and technical assistance but does not guarantee subsidy approval or DBT payout timelines.',
    ];
}

function solar_default_testimonials(): array
{
    return [
        [
            'name' => 'Sample Homeowner Review — Gomti Nagar',
            'role_or_locality' => 'Residential Rooftop Showcase (Placeholder)',
            'system_badge' => '5 kW On-Grid Concept',
            'rating' => 5,
            'quote' => 'Sample review placeholder: Clean elevated terrace framing left our roof usable for evenings, while the engineering team guided every step from site shadow check to MVVNL net-meter paperwork.',
            'avatar' => 'images/sample-customer-1.jpg',
            'avatar_alt' => 'Sample placeholder portrait representing a residential solar customer',
            'is_placeholder' => true,
        ],
        [
            'name' => 'Sample Business Review — Mahanagar',
            'role_or_locality' => 'Commercial Office Showcase (Placeholder)',
            'system_badge' => '25 kW Commercial Concept',
            'rating' => 5,
            'quote' => 'Sample review placeholder: Daytime AC bills dropped noticeably once our rooftop array synchronized cleanly without interrupting weekday office hours.',
            'avatar' => 'images/sample-customer-2.jpg',
            'avatar_alt' => 'Sample placeholder portrait representing a commercial solar client',
            'is_placeholder' => true,
        ],
        [
            'name' => 'Sample Villa Review — Indira Nagar',
            'role_or_locality' => 'Hybrid Battery Showcase (Placeholder)',
            'system_badge' => '4 kW Hybrid Concept',
            'rating' => 5,
            'quote' => 'Sample review placeholder: Silent switchover during summer outages and a clear monitoring app made switching to solar straightforward for our whole family.',
            'avatar' => 'images/sample-customer-3.jpg',
            'avatar_alt' => 'Sample placeholder portrait representing a residential family customer',
            'is_placeholder' => true,
        ],
    ];
}

function solar_default_faqs(): array
{
    return [
        [
            'category' => 'Technical',
            'question' => 'How much shadow-free terrace space is needed for rooftop solar in Lucknow?',
            'answer' => 'Plan roughly 85 to 100 sq. ft. of shadow-free rooftop area per 1 kW of high-efficiency monocrystalline solar panels. For example, a 3 kW home system typically fits within ~260–300 sq. ft. Elevated structures allow you to keep usable terrace space underneath.',
        ],
        [
            'category' => 'Subsidy',
            'question' => 'How much residential subsidy is available under PM Surya Ghar in Uttar Pradesh?',
            'answer' => 'Under current PM Surya Ghar: Muft Bijli Yojana norms, Central Financial Assistance is ₹30,000 for 1 kW, ₹60,000 for 2 kW, and capped at ₹78,000 for 3 kW and above. Uttar Pradesh also offers a state top-up of ₹15,000/kW up to ₹30,000 (subject to active UPNEDA policy and budget), taking total potential residential benefit up to ₹1,08,000 for 3 kW+ grid-connected DCR systems. Final approval and DBT disbursement are governed solely by MNRE/UPNEDA/DISCOM verification.',
        ],
        [
            'category' => 'Subsidy',
            'question' => 'Are commercial or industrial buildings eligible for PM Surya Ghar subsidy?',
            'answer' => 'No. PM Surya Ghar: Muft Bijli Yojana DBT subsidy applies strictly to residential household meters (and specified RWA/GHS common facilities). Commercial and industrial users still achieve strong returns via daytime tariff offsets and eligible tax/depreciation provisions—consult your CA for tax treatment.',
        ],
        [
            'category' => 'Technical',
            'question' => 'Does an on-grid solar system work during a power cut?',
            'answer' => 'For anti-islanding safety of utility linemen, standard on-grid inverters shut down during grid blackouts. If you want uninterrupted power during outages, choose a Hybrid solar system with lithium/tubular battery storage or an Off-grid system.',
        ],
        [
            'category' => 'Subsidy',
            'question' => 'What are DCR solar panels and why are they mandatory for subsidy?',
            'answer' => 'DCR stands for Domestic Content Requirement—meaning both the solar cells and modules are manufactured in India. Under PM Surya Ghar rules, only installations using verified DCR modules installed through an empanelled vendor qualify for government subsidy.',
        ],
        [
            'category' => 'General',
            'question' => 'How much maintenance does a rooftop solar plant require in Lucknow?',
            'answer' => 'Solar plants have no moving parts and require minimal upkeep. Because Lucknow experiences dry summer dust, rinsing panels early morning with clean water and a soft brush every 2–3 weeks helps sustain peak energy generation. Annual electrical and earthing checks are also recommended.',
        ],
        [
            'category' => 'General',
            'question' => 'How long does installation and MVVNL net metering take?',
            'answer' => 'Physical rooftop mounting and electrical wiring for a typical 2 kW–10 kW home system usually takes 2 to 4 days once structural materials arrive. Portal feasibility and MVVNL net-meter inspection timelines depend on DISCOM processing schedules, generally spanning a few weeks.',
        ],
    ];
}

function solar_default_blog_posts(): array
{
    return [
        [
            'slug' => 'how-much-does-3kw-5kw-solar-cost-in-lucknow',
            'title' => 'Solar System Cost in Lucknow: Planning a 3 kW or 5 kW Rooftop Setup',
            'category' => 'Pricing & Sizing',
            'read_time' => '5 min read',
            'published_label' => 'Lucknow Solar Guide',
            'excerpt' => 'Understand what drives residential rooftop solar pricing in Lucknow—from DCR panels and elevated structures to MVVNL net metering and potential subsidies.',
            'image' => 'images/hero-solar-home.jpg',
            'image_alt' => 'Modern residential home with rooftop solar installation in Lucknow',
            'author' => 'SOLAR LUCKNOW Engineering Desk',
            'seo_description' => 'Complete guide to 3 kW and 5 kW rooftop solar system price factors, structure choices, and net metering in Lucknow, Uttar Pradesh.',
            'sections' => [
                [
                    'heading' => 'What Determines Your Rooftop Solar Investment?',
                    'paragraphs' => [
                        'Two 3 kW solar plants in Lucknow can differ in price for very practical engineering reasons. Roof geometry, whether you prefer a standard low-rise frame or a 7–8 ft elevated walkable gazebo structure, cable run length to your main distribution board, and panel technology (Mono-PERC vs. N-Type TOPCon DCR modules) all affect total project cost.',
                        'Across residential properties in Lucknow, indicative turnkey benchmarks generally range between ₹55,000 and ₹68,000 per kW before any applicable government subsidy, depending on equipment tier and mounting height.',
                    ],
                ],
                [
                    'heading' => '3 kW vs. 5 kW: Choosing the Right Size for Lucknow Summers',
                    'paragraphs' => [
                        'A 3 kW solar system generates roughly 12–13 units on an average sunny Lucknow day (~360–380 units/month), making it well suited for 2–3 BHK homes running one inverter AC alongside standard appliances.',
                        'Homes running two or more air conditioners, an EV charger, or heavy summer loads often benefit from 5 kW (~600 units/month), reducing peak summer MVVNL slabs.',
                    ],
                    'bullets' => [
                        'Verify your sanctioned load on your MVVNL electricity bill before sizing.',
                        'Keep 85–100 sq. ft. per kW completely free of water-tank or parapet shadows.',
                        'Consider future EV charging or extra AC units when choosing inverter capacity.',
                    ],
                ],
                [
                    'heading' => 'How Subsidy Affects Residential Out-of-Pocket Cost',
                    'paragraphs' => [
                        'Under PM Surya Ghar: Muft Bijli Yojana, eligible residential grid-connected installations using DCR panels can receive up to ₹78,000 in Central Financial Assistance (capped at 3 kW+), alongside Uttar Pradesh state top-up provisions (up to ₹30,000 subject to active UPNEDA terms).',
                        'Always confirm current portal status, vendor empanelment, and serial-number DCR certificates before placing an order.',
                    ],
                ],
            ],
        ],
        [
            'slug' => 'pm-surya-ghar-mvvnl-net-metering-lucknow-checklist',
            'title' => 'PM Surya Ghar & MVVNL Net Metering in Lucknow: Step-by-Step Checklist',
            'category' => 'Subsidy & Policy',
            'read_time' => '6 min read',
            'published_label' => 'Policy Walkthrough',
            'excerpt' => 'Avoid delays in feasibility approval and DBT subsidy credit by preparing your MVVNL bill, Aadhaar details, and DCR compliance checklist upfront.',
            'image' => 'images/residential-solar.jpg',
            'image_alt' => 'Residential rooftop solar array eligible for grid-connected net metering',
            'author' => 'SOLAR LUCKNOW Advisory Team',
            'seo_description' => 'Step-by-step checklist for PM Surya Ghar rooftop solar subsidy and MVVNL net metering in Lucknow.',
            'sections' => [
                [
                    'heading' => 'Ensure Name & Sanctioned Load Match First',
                    'paragraphs' => [
                        'The most common source of delay during MVVNL feasibility verification is a mismatch between the name on the electricity bill, Aadhaar card, and bank passbook—or requesting a plant larger than your sanctioned load allows.',
                        'If your sanctioned load is lower than your planned kW capacity, submitting a load enhancement request first saves weeks during inspection.',
                    ],
                ],
                [
                    'heading' => 'Why DCR Compliance Matters',
                    'paragraphs' => [
                        'Only solar modules manufactured with Domestic Content Requirement (both cells and modules made in India) qualify for residential subsidy under PM Surya Ghar. Imported modules—even high-wattage ones—are ineligible for DBT subsidy claims.',
                    ],
                    'bullets' => [
                        'Check module barcodes and DCR declaration before installation.',
                        'Upload geo-tagged installation photos clearly showing inverter and earthing.',
                        'Keep cancelled cheque / bank passbook ready under the same applicant name.',
                    ],
                ],
            ],
        ],
        [
            'slug' => 'on-grid-vs-hybrid-solar-for-lucknow-homes',
            'title' => 'On-Grid vs. Hybrid Solar in Lucknow: Which System Fits Your Neighborhood?',
            'category' => 'System Selection',
            'read_time' => '4 min read',
            'published_label' => 'Technology Guide',
            'excerpt' => 'Compare payback speed, outage backup behavior, and battery upkeep between on-grid and hybrid rooftop solar systems in Lucknow.',
            'image' => 'images/hybrid-battery-inverter.jpg',
            'image_alt' => 'Hybrid solar inverter and lithium battery wall unit',
            'author' => 'SOLAR LUCKNOW Engineering Desk',
            'seo_description' => 'Compare on-grid and hybrid solar systems for Lucknow homes—costs, battery backup, power-cut performance, and subsidy notes.',
            'sections' => [
                [
                    'heading' => 'When On-Grid Solar Makes the Most Sense',
                    'paragraphs' => [
                        'If your area in Gomti Nagar, Indira Nagar, Hazratganj, or Aliganj already enjoys reliable grid uptime and you have a basic home inverter for occasional outages, an on-grid system gives you the lowest upfront cost and fastest payback.',
                    ],
                ],
                [
                    'heading' => 'When Hybrid Solar with LiFePO4 Storage Shines',
                    'paragraphs' => [
                        'Remember that standard on-grid inverters shut down automatically during a grid blackout due to anti-islanding safety rules—even on a sunny afternoon. In developing sectors or homes requiring uninterrupted power for medical devices, work-from-home setups, or silent AC backup, a hybrid solar inverter paired with a LiFePO4 battery keeps your critical circuits live 24/7.',
                    ],
                ],
            ],
        ],
        [
            'slug' => 'monsoon-and-summer-dust-solar-panel-care-lucknow',
            'title' => 'Protecting Solar Yield in Lucknow Heat, Dust, and Monsoon Winds',
            'category' => 'Maintenance Tips',
            'read_time' => '4 min read',
            'published_label' => 'Care & Maintenance',
            'excerpt' => 'Simple, safe solar maintenance habits—from early-morning soft washing to monsoon surge checks—that protect output year-round.',
            'image' => 'images/solar-maintenance.jpg',
            'image_alt' => 'Solar technician safely cleaning rooftop solar modules',
            'author' => 'SOLAR LUCKNOW O&M Team',
            'seo_description' => 'Practical solar panel cleaning and monsoon safety tips for Lucknow rooftop solar owners.',
            'sections' => [
                [
                    'heading' => 'Never Wash Hot Panels at Midday',
                    'paragraphs' => [
                        'In May and June, rooftop solar glass in Lucknow can exceed 60°C by noon. Spraying cold tap water onto scorching panels creates thermal shock that can cause micro-cracks in cells. Always clean early morning (before 8:30 AM) or after sunset.',
                    ],
                    'bullets' => [
                        'Use soft nylon/microfiber solar brushes—never abrasive scrubbers or harsh detergents.',
                        'Check once every 15–20 days during dry dusty summer months.',
                        'Inspect inverter app alerts before monsoon storms for earthing & SPD status.',
                    ],
                ],
            ],
        ],
    ];
}

function solar_default_why_choose(): array
{
    return [
        ['icon' => 'hard-hat', 'title' => 'Experienced Installation Professionals', 'description' => 'Trained solar mounting and electrical crews following clean conduit routing, proper crimping, and rooftop safety practices.'],
        ['icon' => 'shield-check', 'title' => 'Quality Solar Panels & Equipment', 'description' => 'Tier-grade Mono-PERC and TOPCon panels (including DCR-compliant modules), trusted inverters, and Type-II AC/DC surge protection.'],
        ['icon' => 'compass', 'title' => 'Customized Solar Solutions', 'description' => 'Every home, clinic, school, and factory roof in Lucknow receives shadow-mapped array placement and tailored elevated or flush structures.'],
        ['icon' => 'badge-rupee', 'title' => 'Transparent Pricing', 'description' => 'Itemized proposals separating panel, inverter, mounting structure, balance-of-system, and applicable subsidy considerations with zero hidden fees.'],
        ['icon' => 'wrench', 'title' => 'End-to-End Installation Support', 'description' => 'Guided coordination from roof feasibility and structural assembly through MVVNL net-metering documentation and portal uploads.'],
        ['icon' => 'headset', 'title' => 'Dedicated After-Sales Service', 'description' => 'Responsive local Lucknow support for inverter monitoring alerts, warranty assistance, and scheduled preventive cleaning plans.'],
        ['icon' => 'piggy-bank', 'title' => 'Meaningful Energy Savings', 'description' => 'Right-sized systems engineered around your actual daytime and seasonal tariff slabs to maximize long-term electricity bill reduction.'],
        ['icon' => 'leaf', 'title' => 'Environment-Friendly Technology', 'description' => 'Clean, silent rooftop power generation that reduces diesel generator reliance and lowers carbon emissions across Uttar Pradesh.'],
    ];
}

function solar_default_how_it_works(): array
{
    return [
        ['num' => '01', 'icon' => 'message-square', 'title' => 'Contact Us', 'description' => 'Share your monthly electricity bill, property type, and Lucknow locality via phone, WhatsApp, or our online form.'],
        ['num' => '02', 'icon' => 'clipboard-check', 'title' => 'Free Consultation', 'description' => 'Discuss system types (On-Grid, Hybrid, or Off-Grid), backup preferences, and applicable PM Surya Ghar eligibility.'],
        ['num' => '03', 'icon' => 'map-pinned', 'title' => 'Site Inspection', 'description' => 'An engineer visits your roof to measure shadow-free area, structural stability, earthing spots, and cable routing.'],
        ['num' => '04', 'icon' => 'file-spreadsheet', 'title' => 'Customized Solar Proposal', 'description' => 'Receive a transparent kW recommendation, component specification, payback estimate, and itemized quote.'],
        ['num' => '05', 'icon' => 'wrench', 'title' => 'Installation and Support', 'description' => 'Precision mounting, net-metering coordination, commissioning, app setup, and ongoing cleaning & maintenance support.'],
    ];
}

// Live CMS-backed public getters
function solar_get_solutions(bool $includeInactive = false): array
{
    return solar_get_live_solutions($includeInactive);
}

function solar_find_solution(string $slug): ?array
{
    return solar_find_live_solution($slug);
}

function solar_get_projects(bool $includeInactive = false): array
{
    return solar_get_live_projects($includeInactive);
}

function solar_get_subsidy_data(): array
{
    return solar_get_live_subsidy_data();
}

function solar_get_testimonials(bool $includeInactive = false): array
{
    return solar_get_live_testimonials($includeInactive);
}

function solar_get_faqs(bool $includeInactive = false): array
{
    return solar_get_live_faqs($includeInactive);
}

function solar_get_blog_posts(bool $includeDrafts = false): array
{
    return solar_get_live_blog_posts($includeDrafts);
}

function solar_find_blog_post(string $slug): ?array
{
    return solar_find_live_blog_post($slug);
}

function solar_get_why_choose(): array
{
    return solar_get_live_why_choose();
}

function solar_get_how_it_works(): array
{
    return solar_get_live_how_it_works();
}
