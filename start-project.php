<?php
/**
 * UNITY PEAK - Start a Project (Dynamic Project Intake & Technical Scoping System)
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 * Features: Dynamic Category & SEO Link Building Configurator (Curated Links, Guest Posts from $25, Visual Links)
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "Start Your UK IT Project | Request a 24-Hour Quote — Unity Peak";
$page_desc  = "Submit your IT, software engineering, cloud DevOps, or SEO outreach requirements to Unity Peak UK and receive a structured technical proposal and transparent milestone quote within 24 hours.";
$page_keywords = 'start an IT project UK, request software quote UK, hire software developers Swindon, curated links order, Unity Peak project scoping';
$canonical_url = 'https://unity-peak.com/start-project';
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'Start a Project', 'url' => 'https://unity-peak.com/start-project'],
];
$is_solid_header = false;

$errors = [];

// Universal parameter ingestion: supports service/slug, plan/tier, sites/domain, total/budget/price, currency
$raw_service  = trim($_GET['service'] ?? $_GET['service_slug'] ?? $_GET['slug'] ?? '');
$raw_plan     = trim($_GET['plan'] ?? $_GET['tier'] ?? $_GET['package'] ?? '');
$raw_sites    = trim($_GET['sites'] ?? $_GET['site'] ?? $_GET['domain'] ?? $_GET['domains'] ?? '');
$raw_budget   = trim($_GET['total'] ?? $_GET['budget'] ?? $_GET['price'] ?? $_GET['amount'] ?? '');
$raw_currency = strtoupper(trim($_GET['currency'] ?? ''));
$success_ref  = trim($_GET['success'] ?? '');

// Slug Aliasing & Normalization for all 14 services
$slug_aliases = [
    'guest-posting'                  => 'curated-links-guest-posts-seo',
    'guest-posts'                    => 'curated-links-guest-posts-seo',
    'curated-links'                  => 'curated-links-guest-posts-seo',
    'seo-outreach'                   => 'curated-links-guest-posts-seo',
    'article-publishing'             => 'curated-links-guest-posts-seo',
    'seo'                            => 'curated-links-guest-posts-seo',
    'logo-brand-identity-design'     => 'logo-and-brand-identity-design',
    'logo-design'                    => 'logo-and-brand-identity-design',
    'data-science-analytics'         => 'data-science-and-analytics',
    'custom-software-development'    => 'web-application-development',
    'software-development'           => 'web-application-development',
    'web-development'                => 'website-development',
    'web-design'                     => 'website-development',
    'mobile-apps'                    => 'mobile-application-development',
    'mobile-app-development'         => 'mobile-application-development',
    'cloud-devops'                   => 'cloud-infrastructure-devops',
    'devops'                         => 'cloud-infrastructure-devops',
    'dedicated-teams'                => 'dedicated-engineering-teams',
    'engineering-teams'              => 'dedicated-engineering-teams',
];
$lower_svc = strtolower($raw_service);
$preselected_service = $slug_aliases[$lower_svc] ?? $raw_service;

// If plan or sites is provided without service, map to SEO outreach
if ((in_array(strtolower($raw_plan), ['guest-post', 'guest-posts', 'curated', 'visual']) || !empty($raw_sites)) && empty($preselected_service)) {
    $preselected_service = 'curated-links-guest-posts-seo';
}

// Clean numeric total
$preselected_total = 0;
if (!empty($raw_budget)) {
    $clean_num = preg_replace('/[^0-9.]/', '', $raw_budget);
    if (is_numeric($clean_num) && (float)$clean_num > 0) {
        $preselected_total = (float)$clean_num;
    }
}

// Smart Currency Detection: USD for publisher guest posts or when $ is explicitly used, EUR for €, GBP for UK squads default
$preselected_currency = $raw_currency;
if (empty($preselected_currency) || !in_array($preselected_currency, ['GBP', 'USD', 'EUR'], true)) {
    if (strpos($raw_budget, '$') !== false || !empty($raw_sites) || $preselected_service === 'curated-links-guest-posts-seo') {
        $preselected_currency = 'USD';
    } elseif (strpos($raw_budget, '€') !== false) {
        $preselected_currency = 'EUR';
    } else {
        $preselected_currency = 'GBP';
    }
}
$curr_symbol = ($preselected_currency === 'USD') ? '$' : (($preselected_currency === 'EUR') ? '€' : '£');

$preselected_sites = $raw_sites;
$preselected_plan  = $raw_plan;

// Service Friendly Names
$service_friendly_names = [
    'website-development'             => 'Website Development',
    'web-application-development'     => 'Web Application Development',
    'mobile-application-development'  => 'Mobile Application Development',
    'cloud-infrastructure-devops'     => 'Cloud Infrastructure & DevOps',
    'dedicated-engineering-teams'     => 'Dedicated Engineering Teams',
    'architecture-design'             => 'Architecture Design',
    'interior-design'                 => 'Interior Design',
    'curated-links-guest-posts-seo'   => 'Curated Links, Guest Posts & SEO Outreach',
    'ai-automation-engines'           => 'AI & Automation Engines',
    'logo-and-brand-identity-design'  => 'Logo & Brand Identity Design',
    'graphic-design'                  => 'Graphic Design',
    'ecommerce-development'           => 'E-commerce Development',
    'ecommerce-account-management'    => 'E-commerce Account Management',
    'data-science-and-analytics'      => 'Data Science & Analytics',
];

// Default Project Titles per Service
$default_titles = [
    'website-development'             => 'Bespoke Website Design & Web Platform',
    'web-application-development'     => 'Custom Software Application & Enterprise SaaS',
    'mobile-application-development'  => 'Cross-Platform Mobile App (iOS & Android)',
    'graphic-design'                  => 'Corporate Graphic Design & Marketing Collateral Suite',
    'logo-and-brand-identity-design'  => 'Comprehensive Brand Identity & Vector Logo Suite',
    'ecommerce-development'           => 'High-Conversion E-Commerce Storefront',
    'ecommerce-account-management'    => 'Multi-Marketplace & Amazon FBA Management',
    'data-science-and-analytics'      => 'Enterprise Power BI Dashboards & Data Pipelines',
    'architecture-design'             => 'Architectural Drafting & 3D Exterior Renderings',
    'interior-design'                 => 'Interior Spatial Planning & Photorealistic 3D Renders',
    'curated-links-guest-posts-seo'   => !empty($preselected_sites) ? ('Publisher Guest Posts: ' . (strlen($preselected_sites) > 35 ? substr($preselected_sites, 0, 32) . '...' : $preselected_sites)) : 'Authority Link Building & Guest Post Campaign',
    'cloud-infrastructure-devops'     => 'Cloud Infrastructure, Kubernetes & CI/CD DevOps',
    'ai-automation-engines'           => 'Custom AI Copilot & Automated Intelligence Engine',
    'dedicated-engineering-teams'     => 'Dedicated Engineering Squad Deployment',
];

// Computed defaults for form fields
$form_service       = $_POST['service'] ?? $preselected_service;
$form_title         = $_POST['title'] ?? ($default_titles[$form_service] ?? '');
$form_budget_amount = $_POST['budget_amount'] ?? ($preselected_total > 0 ? ($curr_symbol . number_format((float)$preselected_total)) : '');
$form_currency      = $_POST['currency'] ?? $preselected_currency;
$form_budget_type   = $_POST['budget_type'] ?? ($preselected_total > 0 ? 'fixed' : 'fixed');

// Suggested Description if arriving with preselected options
$form_description = $_POST['description'] ?? '';
if (empty($form_description)) {
    if (!empty($preselected_sites)) {
        $form_description = "Selected Publisher Website(s): " . $preselected_sites . "\nTarget Budget: " . $curr_symbol . $preselected_total . " " . $preselected_currency . "\n\nTarget URLs:\n- https://yourwebsite.com/target-page\n\nAnchor Texts:\n- primary keyword\n- brand name\n\nAdditional notes or requirements: Please publish with do-follow links and standard editorial guidelines.";
    } elseif (!empty($preselected_plan) && !empty($form_service)) {
        $svc_title = $service_friendly_names[$form_service] ?? 'Digital Engineering';
        $form_description = "Project Inquiry for " . $svc_title . " (" . ucfirst($preselected_plan) . " tier).\n\nKey Requirements & Goals:\n- Modern high-performance architecture\n- Transparent sprint milestones\n- Desired launch timeline: 4 - 8 weeks";
    }
}

// Load active services for dropdown via MySQLi primary or PDO fallback
global $database;
$available_services = ($database && is_object($database) && !empty($database->connection)) ? $database->getActiveServices() : [];
if (empty($available_services)) {
    try {
        $db = get_db();
        $stmt_services = $db->query("SELECT id, title, slug, category FROM services WHERE is_active = 1 ORDER BY display_order ASC");
        $available_services = $stmt_services->fetchAll();
    } catch (Throwable $e) {
        $available_services = [];
    }
}

// Handle Form Submission
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!verify_csrf()) {
        $errors['csrf'] = "Security validation failed. Please refresh the page and try again.";
    }

    $client_name       = trim($_POST['client_name'] ?? '');
    $client_email      = filter_var(trim($_POST['client_email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $client_phone      = trim($_POST['client_phone'] ?? '');
    $client_whatsapp   = trim($_POST['client_whatsapp'] ?? '');
    $company_name      = trim($_POST['company_name'] ?? '');
    $country           = trim($_POST['country'] ?? '');
    $preferred_contact = trim($_POST['preferred_contact'] ?? 'email');
    $project_title     = trim($_POST['title'] ?? '');
    $service_slug      = trim($_POST['service'] ?? '');
    $description       = trim($_POST['description'] ?? '');
    $objectives        = trim($_POST['objectives'] ?? '');
    $scope_features    = trim($_POST['scope_features'] ?? '');
    $timeline          = trim($_POST['timeline'] ?? '');
    $budget_type       = trim($_POST['budget_type'] ?? 'fixed');
    $budget_amount     = trim($_POST['budget_amount'] ?? '');
    $currency          = trim($_POST['currency'] ?? 'GBP');
    $budget_flexible   = isset($_POST['budget_flexible']) ? 1 : 0;
    $additional_notes  = trim($_POST['additional_notes'] ?? '');
    $privacy_accepted  = isset($_POST['privacy_accepted']);

    // SEO Link Building specific inputs
    $seo_link_type      = trim($_POST['seo_link_type'] ?? '');
    $seo_da_tier        = trim($_POST['seo_da_tier'] ?? '');
    $seo_quantity       = (int)($_POST['seo_quantity'] ?? 0);
    $seo_target_urls    = trim($_POST['seo_target_urls'] ?? '');
    $seo_anchors        = trim($_POST['seo_anchors'] ?? '');
    $seo_niche          = trim($_POST['seo_niche'] ?? '');
    $seo_selected_sites = trim($_POST['seo_selected_sites'] ?? '');

    // Collect dynamic specifications for whichever service was chosen
    $specs = [];

    if ($service_slug === 'website-development') {
        $site_type  = trim($_POST['web_site_type'] ?? '');
        $page_count = trim($_POST['web_page_count'] ?? '');
        $tech_stack = isset($_POST['web_tech_stack']) ? (array)$_POST['web_tech_stack'] : [];
        $features   = isset($_POST['web_features']) ? (array)$_POST['web_features'] : [];
        if ($site_type)  $specs[] = "Website Type: " . $site_type;
        if ($page_count) $specs[] = "Estimated Page Count: " . $page_count;
        if (!empty($tech_stack)) $specs[] = "Preferred Tech Stack: " . implode(', ', $tech_stack);
        if (!empty($features))   $specs[] = "Essential Features: " . implode(', ', $features);
    } elseif ($service_slug === 'web-application-development') {
        $app_type     = trim($_POST['app_type'] ?? '');
        $backend_pref = trim($_POST['app_backend'] ?? '');
        $db_pref      = trim($_POST['app_db'] ?? '');
        $scale_req    = trim($_POST['app_scale'] ?? '');
        $integrations = isset($_POST['app_integrations']) ? (array)$_POST['app_integrations'] : [];
        if ($app_type)     $specs[] = "Application Type: " . $app_type;
        if ($backend_pref) $specs[] = "Preferred Backend: " . $backend_pref;
        if ($db_pref)      $specs[] = "Database Preference: " . $db_pref;
        if ($scale_req)    $specs[] = "Concurrency / Scale: " . $scale_req;
        if (!empty($integrations)) $specs[] = "Key Integrations: " . implode(', ', $integrations);
    } elseif ($service_slug === 'mobile-application-development') {
        $mob_platform = trim($_POST['mob_platform'] ?? '');
        $mob_features = isset($_POST['mob_features']) ? (array)$_POST['mob_features'] : [];
        $mob_store    = trim($_POST['mob_store_submission'] ?? '');
        if ($mob_platform) $specs[] = "Target Platforms: " . $mob_platform;
        if (!empty($mob_features)) $specs[] = "Mobile Capabilities: " . implode(', ', $mob_features);
        if ($mob_store)    $specs[] = "App Store Submission: " . $mob_store;
    } elseif ($service_slug === 'cloud-infrastructure-devops') {
        $cloud_provider = trim($_POST['cloud_provider'] ?? '');
        $cloud_scope    = isset($_POST['cloud_scope']) ? (array)$_POST['cloud_scope'] : [];
        if ($cloud_provider) $specs[] = "Cloud Provider: " . $cloud_provider;
        if (!empty($cloud_scope)) $specs[] = "DevOps Focus: " . implode(', ', $cloud_scope);
    } elseif ($service_slug === 'dedicated-engineering-teams') {
        $squad_size     = trim($_POST['squad_size'] ?? '');
        $squad_roles    = isset($_POST['squad_roles']) ? (array)$_POST['squad_roles'] : [];
        $squad_duration = trim($_POST['squad_duration'] ?? '');
        if ($squad_size)     $specs[] = "Squad Size: " . $squad_size;
        if (!empty($squad_roles)) $specs[] = "Roles Needed: " . implode(', ', $squad_roles);
        if ($squad_duration) $specs[] = "Engagement Duration: " . $squad_duration;
    } elseif ($service_slug === 'curated-links-guest-posts-seo' || !empty($seo_link_type)) {
        if (!empty($seo_selected_sites)) {
            $specs[] = "Selected Publisher Websites: " . $seo_selected_sites;
        }

        $tier_prices = [
            'DA10-20' => 25,
            'DA20-30' => 45,
            'DA30-40' => 75,
            'DA40-50' => 120,
            'DA50+'   => 195,
        ];
        $unit_price = $tier_prices[$seo_da_tier] ?? 25;
        $qty = ($seo_quantity > 0) ? $seo_quantity : 5;
        $calc_total = $unit_price * $qty;

        if (empty($budget_amount)) {
            $budget_amount = '$' . $calc_total;
            $currency = 'USD';
        }

        $specs[] = "Link Placement Type: " . ($seo_link_type ?: 'Guest Posts');
        if (empty($seo_selected_sites)) {
            $specs[] = "Target DA Tier: " . ($seo_da_tier ?: 'DA 10-20 ($25/post)');
            $specs[] = "Placement Quantity: " . $qty . " placements";
        }
        $specs[] = "Target Niche: " . ($seo_niche ?: 'General Business & Technology');
        $specs[] = "Estimated Budget: " . $budget_amount . " " . $currency;

        if (!empty($seo_target_urls) || !empty($seo_anchors)) {
            $link_details = "Target URLs:\n" . $seo_target_urls . "\n\nAnchor Texts:\n" . $seo_anchors;
            $scope_features = trim($link_details . "\n\n" . $scope_features);
        }

        if (empty($project_title)) {
            if (!empty($seo_selected_sites)) {
                $project_title = "Publisher Guest Posts: " . (strlen($seo_selected_sites) > 35 ? substr($seo_selected_sites, 0, 32) . '...' : $seo_selected_sites);
            } else {
                $project_title = "SEO Link Campaign: " . ($seo_link_type ?: 'Guest Posts') . " (" . ($seo_quantity ?: 5) . " placements)";
            }
        }
    } elseif ($service_slug === 'ai-automation-engines') {
        $ai_solutions = isset($_POST['ai_solution_type']) ? (array)$_POST['ai_solution_type'] : [];
        $ai_model     = trim($_POST['ai_model_pref'] ?? '');
        $ai_privacy   = trim($_POST['ai_data_privacy'] ?? '');
        if (!empty($ai_solutions)) $specs[] = "AI Scope: " . implode(', ', $ai_solutions);
        if ($ai_model)   $specs[] = "Preferred AI Model: " . $ai_model;
        if ($ai_privacy) $specs[] = "Data Privacy Requirements: " . $ai_privacy;
    } elseif ($service_slug === 'logo-and-brand-identity-design') {
        $brand_items = isset($_POST['brand_deliverables']) ? (array)$_POST['brand_deliverables'] : [];
        $brand_tone  = trim($_POST['brand_tone'] ?? '');
        if (!empty($brand_items)) $specs[] = "Brand Deliverables: " . implode(', ', $brand_items);
        if ($brand_tone)  $specs[] = "Brand Aesthetic / Tone: " . $brand_tone;
    } elseif ($service_slug === 'graphic-design') {
        $graphic_items   = isset($_POST['graphic_items']) ? (array)$_POST['graphic_items'] : [];
        $graphic_formats = trim($_POST['graphic_formats'] ?? '');
        if (!empty($graphic_items)) $specs[] = "Design Collateral: " . implode(', ', $graphic_items);
        if ($graphic_formats) $specs[] = "Required Formats: " . $graphic_formats;
    } elseif ($service_slug === 'ecommerce-development') {
        $ecom_platform = trim($_POST['ecom_platform'] ?? '');
        $ecom_catalog  = trim($_POST['ecom_catalog_size'] ?? '');
        $ecom_features = isset($_POST['ecom_features']) ? (array)$_POST['ecom_features'] : [];
        if ($ecom_platform) $specs[] = "E-Commerce Platform: " . $ecom_platform;
        if ($ecom_catalog)  $specs[] = "Catalog Size: " . $ecom_catalog;
        if (!empty($ecom_features)) $specs[] = "Store Features: " . implode(', ', $ecom_features);
    } elseif ($service_slug === 'ecommerce-account-management') {
        $ecom_channels = isset($_POST['ecom_mgmt_channels']) ? (array)$_POST['ecom_mgmt_channels'] : [];
        $ecom_services = isset($_POST['ecom_mgmt_services']) ? (array)$_POST['ecom_mgmt_services'] : [];
        if (!empty($ecom_channels)) $specs[] = "Marketplace Channels: " . implode(', ', $ecom_channels);
        if (!empty($ecom_services)) $specs[] = "Management Scope: " . implode(', ', $ecom_services);
    } elseif ($service_slug === 'data-science-and-analytics') {
        $data_items   = isset($_POST['data_deliverables']) ? (array)$_POST['data_deliverables'] : [];
        $data_sources = trim($_POST['data_sources'] ?? '');
        if (!empty($data_items)) $specs[] = "Analytics Deliverables: " . implode(', ', $data_items);
        if ($data_sources) $specs[] = "Primary Data Sources: " . $data_sources;
    } elseif ($service_slug === 'architecture-design') {
        $arch_type  = trim($_POST['arch_type'] ?? '');
        $arch_items = isset($_POST['arch_deliverables']) ? (array)$_POST['arch_deliverables'] : [];
        $arch_sqft  = trim($_POST['arch_sqft'] ?? '');
        if ($arch_type)  $specs[] = "Building Type: " . $arch_type;
        if ($arch_sqft)  $specs[] = "Approximate Area: " . $arch_sqft . " sq ft";
        if (!empty($arch_items)) $specs[] = "Architectural Scope: " . implode(', ', $arch_items);
    } elseif ($service_slug === 'interior-design') {
        $int_type  = trim($_POST['interior_type'] ?? '');
        $int_items = isset($_POST['interior_deliverables']) ? (array)$_POST['interior_deliverables'] : [];
        $int_sqft  = trim($_POST['interior_sqft'] ?? '');
        if ($int_type)  $specs[] = "Interior Space: " . $int_type;
        if ($int_sqft)  $specs[] = "Approximate Area: " . $int_sqft . " sq ft";
        if (!empty($int_items)) $specs[] = "Interior Deliverables: " . implode(', ', $int_items);
    }

    if (!empty($specs)) {
        $objectives = trim(implode("\n", $specs) . "\n\n" . $objectives);
    }

    // Validations
    if (empty($client_name)) {
        $errors['client_name'] = "Full name is required.";
    }
    if (!$client_email) {
        $errors['client_email'] = "A valid email address is required.";
    }
    if (empty($project_title)) {
        $errors['title'] = "Project title or brief summary is required.";
    }
    if (empty($description)) {
        $errors['description'] = "Please provide details about your project requirements or outreach goals.";
    }
    if (!$privacy_accepted) {
        $errors['privacy'] = "You must agree to the privacy policy to submit your project.";
    }

    // Validate selected service
    $selected_service_id = null;
    $selected_service_name = null;
    if (!empty($service_slug)) {
        foreach ($available_services as $s) {
            if ($s['slug'] === $service_slug || (string)$s['id'] === $service_slug) {
                $selected_service_id = $s['id'];
                $selected_service_name = $s['title'];
                break;
            }
        }
    }
    if (empty($selected_service_name)) {
        $errors['service'] = "Please select a valid service from the list.";
    }

    // Process file upload if provided
    $uploaded_attachment = null;
    if (empty($errors) && isset($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_res = safe_upload($_FILES['attachment'], 'attachments', ['pdf', 'doc', 'docx', 'txt', 'zip', 'rar', 'png', 'jpg', 'jpeg'], 15728640); // 15MB limit
        if ($upload_res['success']) {
            $uploaded_attachment = $upload_res;
        } else {
            $errors['attachment'] = $upload_res['error'];
        }
    }

    // Insert project into MySQL if no errors
    if (empty($errors)) {
        try {
            $ref_no = generate_project_ref();
            $proj_data = [
                'reference_no'       => $ref_no,
                'client_name'        => $client_name,
                'client_email'       => $client_email,
                'client_phone'       => $client_phone,
                'client_whatsapp'    => $client_whatsapp,
                'company_name'       => $company_name,
                'country'            => $country,
                'preferred_contact'  => $preferred_contact,
                'title'              => $project_title,
                'service_id'         => $selected_service_id,
                'service_name'       => $selected_service_name,
                'description'        => $description,
                'objectives'         => $objectives,
                'scope_features'     => $scope_features,
                'timeline'           => $timeline,
                'budget_type'        => $budget_type,
                'budget_amount'      => $budget_amount,
                'currency'           => $currency,
                'budget_flexible'    => $budget_flexible,
                'additional_notes'   => $additional_notes,
                'status'             => 'Pending Review'
            ];

            $new_project_id = 0;
            if ($database && is_object($database) && !empty($database->connection)) {
                $new_project_id = $database->addProject($proj_data);
            }

            if (!$new_project_id) {
                $db = get_db();
                $sql = "INSERT INTO projects (
                    reference_no, client_name, client_email, client_phone, client_whatsapp,
                    company_name, country, preferred_contact, title, service_id, service_name,
                    description, objectives, scope_features, timeline, budget_type, budget_amount,
                    currency, budget_flexible, additional_notes, status
                ) VALUES (
                    ?, ?, ?, ?, ?,
                    ?, ?, ?, ?, ?, ?,
                    ?, ?, ?, ?, ?, ?,
                    ?, ?, ?, 'Pending Review'
                )";
                $stmt_proj = $db->prepare($sql);
                $stmt_proj->execute([
                    $ref_no, $client_name, $client_email, $client_phone, $client_whatsapp,
                    $company_name, $country, $preferred_contact, $project_title, $selected_service_id, $selected_service_name,
                    $description, $objectives, $scope_features, $timeline, $budget_type, $budget_amount,
                    $currency, $budget_flexible, $additional_notes
                ]);
                $new_project_id = (int)$db->lastInsertId();
            }

            if ($new_project_id) {
                if ($uploaded_attachment) {
                    if ($database && is_object($database) && !empty($database->connection)) {
                        $database->addProjectAttachment(
                            $new_project_id,
                            $uploaded_attachment['original_name'],
                            $uploaded_attachment['relative_path'],
                            $uploaded_attachment['size'],
                            $uploaded_attachment['mime']
                        );
                    } else {
                        $db = get_db();
                        $stmt_att = $db->prepare("INSERT INTO project_attachments (project_id, original_name, file_path, file_size, mime_type) VALUES (?, ?, ?, ?, ?)");
                        $stmt_att->execute([
                            $new_project_id,
                            $uploaded_attachment['original_name'],
                            $uploaded_attachment['relative_path'],
                            $uploaded_attachment['size'],
                            $uploaded_attachment['mime']
                        ]);
                    }
                }

                if ($database && is_object($database) && !empty($database->connection)) {
                    $database->addProjectStatusHistory(
                        $new_project_id,
                        null,
                        'Pending Review',
                        'Client',
                        'Project brief submitted online'
                    );
                } else {
                    $db = get_db();
                    $stmt_hist = $db->prepare("INSERT INTO project_status_history (project_id, previous_status, new_status, changed_by, comment) VALUES (?, NULL, 'Pending Review', 'Client', 'Project brief submitted online')");
                    $stmt_hist->execute([$new_project_id]);
                }

                // Post-Redirect-Get to prevent duplicate submissions
                header("Location: start-project?success=" . urlencode($ref_no));
                exit;
            } else {
                $errors['db'] = "Failed to record your project inquiry. Please try again or reach out directly on WhatsApp.";
            }

        } catch (Throwable $e) {
            error_log("Project submission failed: " . $e->getMessage());
            $errors['db'] = "An error occurred while saving your project inquiry: " . $e->getMessage();
        }
    }
}

$wa_url = "https://wa.me/447399049848?text=" . urlencode("Hello Unity Peak, I would like to discuss a project. Please let me know how we can get started.");

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-16 pt-32 text-white lg:pb-24 lg:pt-40 text-center">
  <div class="grid-bg absolute inset-0"></div>
  
  <!-- Subtle Ambient Glow -->
  <div class="absolute left-1/2 top-1/3 -translate-x-1/2 -translate-y-1/2 h-80 w-[600px] rounded-full bg-blue-600/15 blur-[120px] pointer-events-none"></div>

  <div class="relative mx-auto max-w-[1280px] px-5 lg:px-8 z-10">
    <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300 backdrop-blur-md">
      <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
      <span>Project Intake &amp; Technical Scoping</span>
    </div>

    <h1 class="mt-6 font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white max-w-4xl mx-auto">
      Let's Build Something<br>
      <span class="italic font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#38bdf8] via-[#67e8f9] to-[#818cf8] drop-shadow-[0_0_35px_rgba(56,189,248,0.45)]" style="-webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block;">Extraordinary</span>
    </h1>

    <p class="mx-auto mt-5 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
      Provide your project goals, required deliverables, and timeline. Our UK engineering leads will review your brief and supply a comprehensive technical roadmap within 24 hours.
    </p>
  </div>
</section>

<!-- Intake Form Section -->
<section class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1000px] px-5 lg:px-8">

    <?php if (!empty($success_ref)): ?>
      <!-- Success Confirmation Box (Dark Luxury Theme) -->
      <div class="rounded-3xl border border-emerald-500/30 bg-[#0B1428] p-8 shadow-2xl text-center md:p-14 backdrop-blur-xl">
        <div class="mx-auto grid h-20 w-20 place-items-center rounded-2xl bg-emerald-500/20 text-emerald-400 mb-6 border border-emerald-500/30">
          <svg class="h-10 w-10 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <span class="text-xs font-mono font-bold uppercase tracking-[.2em] text-emerald-400">Brief Received &amp; Logged</span>
        <h2 class="mt-3 font-display text-3xl sm:text-4xl font-extrabold text-white">Project Successfully Submitted!</h2>
        <p class="mt-4 text-base text-slate-300 max-w-xl mx-auto leading-relaxed">
          Thank you for trusting Unity Peak. Your project inquiry has been logged into our management system under reference number:
        </p>

        <div class="my-6 inline-block rounded-2xl bg-white/5 px-8 py-4 border border-white/10 backdrop-blur-md">
          <span class="block text-[11px] uppercase tracking-wider text-slate-400 font-bold">Project Reference Number</span>
          <span class="font-mono text-2xl sm:text-3xl font-extrabold text-sky-400 tracking-wider"><?= e($success_ref) ?></span>
        </div>

        <div class="mt-6 max-w-lg mx-auto rounded-2xl bg-[#060A14] p-6 text-left border border-white/10 text-xs sm:text-sm text-slate-300 space-y-3">
          <h4 class="font-display font-bold text-white text-sm">Next Steps:</h4>
          <p class="flex items-start gap-2">
            <span class="text-sky-400 font-bold">1.</span>
            <span>Our UK technical lead in Swindon will review your specifications and any uploaded assets.</span>
          </p>
          <p class="flex items-start gap-2">
            <span class="text-sky-400 font-bold">2.</span>
            <span>We will assemble a transparent proposal outlining architecture, sprint milestones, and exact costs.</span>
          </p>
          <p class="flex items-start gap-2">
            <span class="text-sky-400 font-bold">3.</span>
            <span>You will receive an email response within 24 hours. Quote this reference on WhatsApp for expedited review.</span>
          </p>
        </div>

        <div class="mt-9 flex flex-wrap justify-center gap-4">
          <a href="https://wa.me/447399049848?text=<?= urlencode("Hello Unity Peak, I just submitted project reference: " . $success_ref) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-[#25D366] px-7 py-3.5 font-semibold text-sm text-white shadow-lg transition hover:bg-[#20ba59]">
            <svg class="h-5 w-5 fill-white" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/></svg>
            <span>Follow up on WhatsApp</span>
          </a>
          <a href="./" class="btn-peak-secondary inline-flex items-center gap-2 rounded-full px-7 py-3.5 font-semibold text-sm border border-white/20 bg-white/5 hover:bg-white/10 transition">
            Back to Homepage
          </a>
        </div>
      </div>

    <?php else: ?>
      <!-- Intake Form Container -->
      <div class="rounded-3xl border border-white/10 bg-[#0B1120] p-7 sm:p-12 shadow-2xl backdrop-blur-xl">
        
        <?php if (!empty($errors)): ?>
          <div class="mb-8 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-5 text-sm text-rose-300">
            <p class="font-bold flex items-center gap-2">
              <svg class="h-4 w-4 shrink-0 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
              <span>Please correct the following before submitting:</span>
            </p>
            <ul class="mt-2 list-disc list-inside space-y-1 text-xs">
              <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="start-project" method="post" enctype="multipart/form-data" class="space-y-8" id="projectForm">
          <?= csrf_field() ?>

          <?php if (!empty($preselected_service) || !empty($preselected_total) || !empty($preselected_sites) || !empty($preselected_plan)): ?>
            <!-- Preloaded Scope & Budget Summary Banner -->
            <div class="rounded-2xl border border-sky-500/30 bg-gradient-to-r from-sky-500/10 via-blue-500/10 to-indigo-500/10 p-5 md:p-6 backdrop-blur-xl shadow-lg shadow-sky-950/40">
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-start sm:items-center gap-3.5">
                  <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-sky-500/20 text-sky-400 border border-sky-500/30">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                  </div>
                  <div>
                    <div class="flex items-center gap-2">
                      <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                      <span class="text-[11px] font-bold uppercase tracking-wider text-sky-300">Pre-Configured Scope Active</span>
                    </div>
                    <h4 class="font-display font-bold text-base md:text-lg text-white mt-0.5">
                      <?= e($service_friendly_names[$form_service] ?? 'Custom Project Scope') ?>
                    </h4>
                    <?php if (!empty($preselected_sites)): ?>
                      <div class="text-xs text-slate-300 mt-1 flex flex-wrap items-center gap-1.5">
                        <span class="text-slate-400">Selected Publications:</span>
                        <?php foreach (explode(',', $preselected_sites) as $st): if(trim($st)): ?>
                          <span class="inline-flex items-center gap-1 rounded bg-white/10 px-2.5 py-0.5 font-mono text-[11px] text-sky-200 border border-white/15">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span><?= e(trim($st)) ?>
                          </span>
                        <?php endif; endforeach; ?>
                      </div>
                    <?php elseif (!empty($preselected_plan)): ?>
                      <p class="text-xs text-slate-300 mt-0.5">Selected Package: <span class="text-sky-300 font-semibold"><?= e(ucfirst($preselected_plan)) ?></span></p>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="flex sm:flex-col items-center sm:items-end justify-between border-t border-white/10 pt-3 sm:border-0 sm:pt-0">
                  <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Target Budget</span>
                  <div class="font-display text-xl sm:text-2xl font-extrabold text-sky-400">
                    <?= !empty($preselected_total) ? ($curr_symbol . number_format((float)$preselected_total) . ' ' . $preselected_currency) : 'Milestone Scoping' ?>
                  </div>
                  <span class="text-[10px] text-slate-400">Auto-filled in form &bull; Fully editable</span>
                </div>
              </div>
            </div>
          <?php endif; ?>

          <!-- Visual Step Progression Header -->
          <div class="mb-8 p-4 rounded-2xl bg-white/[0.03] border border-white/10 hidden sm:block">
            <div class="grid grid-cols-4 gap-2 text-center text-xs">
              <div class="flex flex-col items-center gap-1.5 p-2.5 rounded-xl bg-blue-500/10 border border-blue-500/30 text-sky-300 font-bold">
                <span class="h-6 w-6 rounded-full bg-blue-500/30 grid place-items-center text-xs font-mono">1</span>
                <span>1. Contact Info</span>
              </div>
              <div class="flex flex-col items-center gap-1.5 p-2.5 rounded-xl bg-white/5 border border-white/10 text-slate-300 font-semibold">
                <span class="h-6 w-6 rounded-full bg-white/10 grid place-items-center text-xs font-mono">2</span>
                <span>2. Choose Service</span>
              </div>
              <div class="flex flex-col items-center gap-1.5 p-2.5 rounded-xl bg-white/5 border border-white/10 text-slate-300 font-semibold">
                <span class="h-6 w-6 rounded-full bg-white/10 grid place-items-center text-xs font-mono">3</span>
                <span>3. Tailor Specs</span>
              </div>
              <div class="flex flex-col items-center gap-1.5 p-2.5 rounded-xl bg-white/5 border border-white/10 text-slate-300 font-semibold">
                <span class="h-6 w-6 rounded-full bg-white/10 grid place-items-center text-xs font-mono">4</span>
                <span>4. Budget &amp; Submit</span>
              </div>
            </div>
          </div>

          <!-- Section 1: Client Information -->
          <div>
            <h3 class="font-display text-xl font-bold text-white flex items-center gap-2.5">
              <span class="grid h-7 w-7 place-items-center rounded-lg bg-electric text-white text-xs font-bold">1</span>
              <span>Client &amp; Contact Details</span>
            </h3>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Full Name <span class="text-sky-400">*</span></label>
                <input type="text" name="client_name" required value="<?= e($_POST['client_name'] ?? '') ?>" placeholder="e.g. James Wilson" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
              </div>

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Email Address <span class="text-sky-400">*</span></label>
                <input type="email" name="client_email" required value="<?= e($_POST['client_email'] ?? '') ?>" placeholder="james@company.co.uk" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
              </div>

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Phone Number</label>
                <input type="text" name="client_phone" value="<?= e($_POST['client_phone'] ?? '') ?>" placeholder="+44 7399 049848" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
              </div>

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">WhatsApp Number (Optional)</label>
                <input type="text" name="client_whatsapp" value="<?= e($_POST['client_whatsapp'] ?? '') ?>" placeholder="+44 7399 049848" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
              </div>

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Company / Organisation</label>
                <input type="text" name="company_name" value="<?= e($_POST['company_name'] ?? '') ?>" placeholder="e.g. Horizon Global Ltd" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
              </div>

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Country</label>
                <input type="text" name="country" value="<?= e($_POST['country'] ?? '') ?>" placeholder="e.g. United Kingdom, United States, Pakistan" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
              </div>

              <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Preferred Communication Channel</label>
                <div class="flex flex-wrap gap-5 text-sm text-slate-300">
                  <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="preferred_contact" value="email" checked class="text-electric focus:ring-electric"> Email
                  </label>
                  <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="preferred_contact" value="whatsapp" <?= (isset($_POST['preferred_contact']) && $_POST['preferred_contact'] === 'whatsapp') ? 'checked' : '' ?> class="text-electric focus:ring-electric"> WhatsApp
                  </label>
                  <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="preferred_contact" value="call" <?= (isset($_POST['preferred_contact']) && $_POST['preferred_contact'] === 'call') ? 'checked' : '' ?> class="text-electric focus:ring-electric"> Phone Call / Video Conference
                  </label>
                </div>
              </div>
            </div>
          </div>

          <hr class="border-white/10">

          <!-- Section 2: Service Selection & Dynamic Configurator -->
          <div>
            <h3 class="font-display text-xl font-bold text-white flex items-center gap-2.5">
              <span class="grid h-7 w-7 place-items-center rounded-lg bg-electric text-white text-xs font-bold">2</span>
              <span>Primary Capability &amp; Scope</span>
            </h3>

            <div class="mt-5 space-y-5">
              <div>
                <div class="flex items-center justify-between mb-2">
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300">Primary Service Needed <span class="text-sky-400">*</span></label>
                  <span class="text-[11px] text-slate-400">Click a chip or choose from dropdown</span>
                </div>
                <!-- Quick Capability Chips -->
                <div class="mb-3 flex flex-wrap gap-2 text-xs" id="quickServiceChips">
                  <?php 
                  $quick_chips = [
                    'website-development' => ['Websites', 'code'],
                    'web-application-development' => ['Web Apps & SaaS', 'terminal'],
                    'mobile-application-development' => ['Mobile Apps', 'smartphone'],
                    'curated-links-guest-posts-seo' => ['SEO & Guest Posts', 'link'],
                    'cloud-infrastructure-devops' => ['Cloud & DevOps', 'cloud'],
                    'ai-automation-engines' => ['AI & Automation', 'smart_toy'],
                    'dedicated-engineering-teams' => ['Dedicated Squads', 'group'],
                    'ecommerce-development' => ['E-commerce', 'shopping_cart'],
                    'logo-and-brand-identity-design' => ['Brand & Logo', 'brush'],
                    'data-science-and-analytics' => ['Data & Power BI', 'monitoring'],
                  ];
                  foreach ($quick_chips as $qSlug => $qData): 
                    $isActive = ($form_service === $qSlug);
                  ?>
                    <button type="button" class="quick-chip-btn inline-flex items-center gap-1.5 rounded-xl border px-3 py-1.5 text-xs font-semibold transition <?= $isActive ? 'border-sky-400 bg-sky-500/20 text-white shadow-sm' : 'border-white/10 bg-white/5 text-slate-300 hover:border-white/20 hover:bg-white/10' ?>" data-slug="<?= e($qSlug) ?>">
                      <span class="material-symbols-outlined text-sm"><?= $qData[1] ?></span>
                      <span><?= $qData[0] ?></span>
                    </button>
                  <?php endforeach; ?>
                </div>

                <select name="service" id="serviceSelect" required class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-sm text-white focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
                  <option value="">-- Select a Service --</option>
                  <?php foreach ($available_services as $s): 
                    $isSelected = ($form_service === $s['slug']);
                  ?>
                    <option value="<?= e($s['slug']) ?>" <?= $isSelected ? 'selected' : '' ?>>
                      <?= e($s['title']) ?> (<?= e($s['category'] ?? 'Agency') ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- DYNAMIC PANELS FOR ALL 14 SERVICES (Pre-rendered for selected service) -->

              <!-- 1. Website Development -->
              <div id="panel-website-development" class="service-config-panel rounded-2xl border border-blue-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'website-development') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-sky-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                    <h4 class="font-display font-bold text-base text-white">Website Design &amp; Engineering Scoping</h4>
                  </div>
                  <span class="rounded-full bg-blue-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-sky-300 border border-blue-500/30">Web Engineering</span>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Website Type</label>
                    <select name="web_site_type" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-sky-400 focus:outline-none transition">
                      <option value="Corporate Business Website">Corporate Business Website</option>
                      <option value="SaaS Marketing & Conversion Platform">SaaS Marketing &amp; Conversion Platform</option>
                      <option value="Client Portal / Directory">Client Portal / Directory</option>
                      <option value="Bespoke Content Platform / Blog">Bespoke Content Platform / Blog</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Estimated Page Count</label>
                    <select name="web_page_count" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-sky-400 focus:outline-none transition">
                      <option value="1 - 5 Pages (Launch Pad)">1 - 5 Pages (Launch Pad)</option>
                      <option value="6 - 15 Pages (Growth Business)">6 - 15 Pages (Growth Business)</option>
                      <option value="16 - 30 Pages (Corporate Platform)">16 - 30 Pages (Corporate Platform)</option>
                      <option value="30+ Pages (Enterprise System)">30+ Pages (Enterprise System)</option>
                    </select>
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Preferred Tech Stack (Select all that apply)</label>
                  <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2.5 rounded-lg bg-white/5 border border-white/10 cursor-pointer hover:border-sky-400/50">
                      <input type="checkbox" name="web_tech_stack[]" value="PHP / Laravel" checked class="text-electric"> PHP / Laravel
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-lg bg-white/5 border border-white/10 cursor-pointer hover:border-sky-400/50">
                      <input type="checkbox" name="web_tech_stack[]" value="Next.js / React" class="text-electric"> Next.js / React
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-lg bg-white/5 border border-white/10 cursor-pointer hover:border-sky-400/50">
                      <input type="checkbox" name="web_tech_stack[]" value="Tailwind CSS" checked class="text-electric"> Tailwind CSS
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-lg bg-white/5 border border-white/10 cursor-pointer hover:border-sky-400/50">
                      <input type="checkbox" name="web_tech_stack[]" value="Headless / Custom CMS" class="text-electric"> Custom CMS
                    </label>
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Essential Features</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="web_features[]" value="CMS Admin Dashboard" checked class="text-electric"> CMS Admin</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="web_features[]" value="SEO Schema & Metadata" checked class="text-electric"> SEO Schema &amp; Tags</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="web_features[]" value="User Authentication" class="text-electric"> User Sign In</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="web_features[]" value="Stripe Payment Gateway" class="text-electric"> Payment Gateway</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="web_features[]" value="Multi-Language Support" class="text-electric"> Multi-Language</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="web_features[]" value="Sub-second Performance / CDN" checked class="text-electric"> Global CDN &amp; Speed</label>
                  </div>
                </div>
              </div>

              <!-- 2. Web Application Development -->
              <div id="panel-web-application-development" class="service-config-panel rounded-2xl border border-indigo-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'web-application-development') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-indigo-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <h4 class="font-display font-bold text-base text-white">Custom Software &amp; SaaS Architecture Options</h4>
                  </div>
                  <span class="rounded-full bg-indigo-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-indigo-300 border border-indigo-500/30">Bespoke Software</span>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Application Type</label>
                    <select name="app_type" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-indigo-400 focus:outline-none transition">
                      <option value="SaaS Multi-Tenant Platform">SaaS Multi-Tenant Platform</option>
                      <option value="Enterprise ERP / CRM System">Enterprise ERP / CRM System</option>
                      <option value="Client Portal & Self-Service">Client Portal &amp; Self-Service</option>
                      <option value="High-Throughput REST / GraphQL API">High-Throughput REST / GraphQL API</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Target Concurrency / Users</label>
                    <select name="app_scale" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-indigo-400 focus:outline-none transition">
                      <option value="Startup MVP (< 5k users)">Startup MVP (&lt; 5k active users)</option>
                      <option value="Mid-Market Scaling (5k - 50k users)">Mid-Market Scaling (5k - 50k users)</option>
                      <option value="Enterprise High-Availability (50k+ users)">Enterprise High-Availability (50k+ users)</option>
                    </select>
                  </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Preferred Backend</label>
                    <input type="text" name="app_backend" placeholder="e.g. Node.js, PHP/Laravel, Python, Go" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:border-indigo-400 focus:outline-none transition">
                  </div>
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Database Preference</label>
                    <input type="text" name="app_db" placeholder="e.g. PostgreSQL, MySQL, Redis, MongoDB" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:border-indigo-400 focus:outline-none transition">
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Key Modules &amp; Integrations</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="app_integrations[]" value="Role-Based Access Control (RBAC)" checked class="text-electric"> Role-Based Access</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="app_integrations[]" value="Third-party REST API Integration" checked class="text-electric"> REST APIs</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="app_integrations[]" value="Real-time WebSockets" class="text-electric"> Real-time WebSockets</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="app_integrations[]" value="Automated Email / SMS Notifications" checked class="text-electric"> Automated Alerts</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="app_integrations[]" value="Audit Logging & Compliance" class="text-electric"> Audit Trails &amp; Logs</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="app_integrations[]" value="Docker Container Deployment" checked class="text-electric"> Docker Deploy Ready</label>
                  </div>
                </div>
              </div>

              <!-- 3. Mobile Application Development -->
              <div id="panel-mobile-application-development" class="service-config-panel rounded-2xl border border-emerald-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'mobile-application-development') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-emerald-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <h4 class="font-display font-bold text-base text-white">Mobile Application Platform &amp; Features</h4>
                  </div>
                  <span class="rounded-full bg-emerald-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-300 border border-emerald-500/30">iOS &amp; Android</span>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Target Mobile Platform</label>
                    <select name="mob_platform" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-emerald-400 focus:outline-none transition">
                      <option value="Both iOS & Android (Google Flutter - Recommended)">Both iOS &amp; Android (Google Flutter)</option>
                      <option value="Both iOS & Android (React Native)">Both iOS &amp; Android (React Native)</option>
                      <option value="Native iOS (Swift)">Native iOS (Swift only)</option>
                      <option value="Native Android (Kotlin)">Native Android (Kotlin only)</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">App Store Compliance &amp; Publishing</label>
                    <select name="mob_store_submission" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-emerald-400 focus:outline-none transition">
                      <option value="Yes - Unity Peak manages Apple & Google publishing">Yes &mdash; Unity Peak handles store submission</option>
                      <option value="Internal deployment / Enterprise MDM">Internal deployment / Enterprise MDM</option>
                      <option value="Client will deploy to own store accounts">Client will deploy to own store accounts</option>
                    </select>
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Required App Capabilities (Select all that apply)</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="mob_features[]" value="Biometric FaceID / Fingerprint" checked class="text-electric"> Biometric Auth</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="mob_features[]" value="Push Notifications (FCM / APNs)" checked class="text-electric"> Push Notifications</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="mob_features[]" value="Offline-First Caching & SQLite" checked class="text-electric"> Offline Caching</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="mob_features[]" value="In-App Purchases & Subscriptions" class="text-electric"> In-App Purchases</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="mob_features[]" value="GPS & Real-Time Geolocation" class="text-electric"> GPS &amp; Maps</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="mob_features[]" value="Real-time Chat & WebSockets" class="text-electric"> In-App Live Chat</label>
                  </div>
                </div>
              </div>

              <!-- 4. Graphic Design -->
              <div id="panel-graphic-design" class="service-config-panel rounded-2xl border border-orange-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'graphic-design') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-orange-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <h4 class="font-display font-bold text-base text-white">Graphic Design &amp; Collateral Options</h4>
                  </div>
                  <span class="rounded-full bg-orange-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-orange-300 border border-orange-500/30">Creative Design</span>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Design Deliverables Needed (Select all that apply)</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="graphic_items[]" value="Investor Pitch Deck & Presentations" checked class="text-electric"> Pitch Decks</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="graphic_items[]" value="Social Media Campaign Graphics" checked class="text-electric"> Social Media Kits</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="graphic_items[]" value="Print-Ready Brochures & Whitepapers" class="text-electric"> Print Brochures</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="graphic_items[]" value="Custom Vector Illustrations" class="text-electric"> Vector Illustrations</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="graphic_items[]" value="Digital Ads & Conversion Banners" checked class="text-electric"> Digital Ad Banners</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="graphic_items[]" value="Infographics & Technical Diagrams" class="text-electric"> Infographics</label>
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Preferred File Formats</label>
                  <input type="text" name="graphic_formats" placeholder="e.g. Figma, Adobe Illustrator (AI), Photoshop (PSD), Print-ready PDF" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:border-orange-400 focus:outline-none transition">
                </div>
              </div>

              <!-- 5. Logo & Brand Identity Design -->
              <div id="panel-logo-and-brand-identity-design" class="service-config-panel rounded-2xl border border-pink-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'logo-and-brand-identity-design') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-pink-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4 4 4 0 014-4c.73 0 1.4.2 2 .54V6a2 2 0 012-2h4a2 2 0 012 2v2.54A4 4 0 0121 17a4 4 0 01-4 4 4 4 0 01-4-4c0-.73.2-1.4.54-2H11.46c.34.6.54 1.27.54 2a4 4 0 01-4 4z"/></svg>
                    <h4 class="font-display font-bold text-base text-white">Brand Identity &amp; Logo System Scope</h4>
                  </div>
                  <span class="rounded-full bg-pink-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-pink-300 border border-pink-500/30">Brand Engineering</span>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Brand Package Deliverables (Select all that apply)</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="brand_deliverables[]" value="Primary & Secondary Logo Suite" checked class="text-electric"> Vector Logo Suite</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="brand_deliverables[]" value="Brand Style Guidelines Manual" checked class="text-electric"> Brand Style Guide</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="brand_deliverables[]" value="Typography & Color Palette Tokens" checked class="text-electric"> Typography &amp; Palette</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="brand_deliverables[]" value="Business Stationery & Letterheads" class="text-electric"> Stationery Design</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="brand_deliverables[]" value="Social Media Brand Avatar & Banners" checked class="text-electric"> Social Brand Kit</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="brand_deliverables[]" value="100% Full IP Transfer & Master Vectors" checked class="text-electric"> Master Vector Assets</label>
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Desired Brand Tone / Aesthetic</label>
                  <select name="brand_tone" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-pink-400 focus:outline-none transition">
                    <option value="Modern, Minimalist & Tech-Forward">Modern, Minimalist &amp; Tech-Forward</option>
                    <option value="Luxury, Elegant & Prestigious">Luxury, Elegant &amp; Prestigious</option>
                    <option value="Bold, Vibrant & High-Impact">Bold, Vibrant &amp; High-Impact</option>
                    <option value="Corporate, Secure & Institutional">Corporate, Secure &amp; Institutional</option>
                  </select>
                </div>
              </div>

              <!-- 6. E-commerce Development -->
              <div id="panel-ecommerce-development" class="service-config-panel rounded-2xl border border-emerald-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'ecommerce-development') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-emerald-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <h4 class="font-display font-bold text-base text-white">E-Commerce Platform &amp; Checkout Architecture</h4>
                  </div>
                  <span class="rounded-full bg-emerald-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-300 border border-emerald-500/30">Online Commerce</span>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Target Platform</label>
                    <select name="ecom_platform" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-emerald-400 focus:outline-none transition">
                      <option value="Shopify / Shopify Plus">Shopify / Shopify Plus</option>
                      <option value="WooCommerce (WordPress)">WooCommerce (WordPress)</option>
                      <option value="Bespoke Headless Custom Store">Bespoke Headless Custom Store</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Catalog Size</label>
                    <select name="ecom_catalog_size" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-emerald-400 focus:outline-none transition">
                      <option value="Under 100 Products">Under 100 Products</option>
                      <option value="100 - 1,000 Products">100 - 1,000 Products</option>
                      <option value="1,000 - 10,000+ Products">1,000 - 10,000+ Products</option>
                    </select>
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Store Features</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_features[]" value="Multi-Currency & International Shipping" checked class="text-electric"> Multi-Currency</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_features[]" value="Stripe / Apple Pay / PayPal" checked class="text-electric"> Instant Gateways</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_features[]" value="Automated Abandoned Cart Flows" checked class="text-electric"> Cart Recovery</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_features[]" value="ERP / Multi-Warehouse Inventory Sync" class="text-electric"> Inventory Sync</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_features[]" value="Custom Product Builder" class="text-electric"> Product Builder</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_features[]" value="Subscription Recurring Billing" class="text-electric"> Subscriptions</label>
                  </div>
                </div>
              </div>

              <!-- 7. E-commerce Account Management -->
              <div id="panel-ecommerce-account-management" class="service-config-panel rounded-2xl border border-teal-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'ecommerce-account-management') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-teal-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    <h4 class="font-display font-bold text-base text-white">E-Commerce Marketplace &amp; Account Operations</h4>
                  </div>
                  <span class="rounded-full bg-teal-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-teal-300 border border-teal-500/30">Growth Management</span>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Marketplace Channels (Select all that apply)</label>
                  <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2.5 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_mgmt_channels[]" value="Amazon Seller Central & FBA" checked class="text-electric"> Amazon FBA</label>
                    <label class="flex items-center gap-2 p-2.5 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_mgmt_channels[]" value="TikTok Shop" checked class="text-electric"> TikTok Shop</label>
                    <label class="flex items-center gap-2 p-2.5 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_mgmt_channels[]" value="eBay Store" class="text-electric"> eBay</label>
                    <label class="flex items-center gap-2 p-2.5 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_mgmt_channels[]" value="Shopify Direct Sales" checked class="text-electric"> Shopify Store</label>
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Management Scope Needed</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_mgmt_services[]" value="Listing Optimization & A+ Content" checked class="text-electric"> A+ Content &amp; SEO</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_mgmt_services[]" value="PPC Sponsored Ads & Bid Management" checked class="text-electric"> PPC Optimization</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_mgmt_services[]" value="Inventory Forecasting & Restock Planning" checked class="text-electric"> Inventory Forecasts</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_mgmt_services[]" value="Customer Support & Feedback Governance" class="text-electric"> Review Governance</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_mgmt_services[]" value="Competitor Pricing & Buy Box Tracking" class="text-electric"> Buy Box Tracking</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ecom_mgmt_services[]" value="Brand Storefront Design" checked class="text-electric"> Storefront Design</label>
                  </div>
                </div>
              </div>

              <!-- 8. Data Science & Analytics -->
              <div id="panel-data-science-and-analytics" class="service-config-panel rounded-2xl border border-blue-600/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'data-science-and-analytics') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-blue-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <h4 class="font-display font-bold text-base text-white">Data Science, ETL &amp; BI Analytics Scope</h4>
                  </div>
                  <span class="rounded-full bg-blue-600/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-blue-300 border border-blue-600/30">Analytics &amp; BI</span>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Analytics Deliverables (Select all that apply)</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="data_deliverables[]" value="Executive Power BI Dashboards" checked class="text-electric"> Power BI Dashboards</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="data_deliverables[]" value="Automated Python Data Pipelines & ETL" checked class="text-electric"> Python ETL Pipelines</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="data_deliverables[]" value="Customer Churn & LTV Predictive Models" class="text-electric"> Predictive Models</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="data_deliverables[]" value="SQL Data Warehousing & Schema Design" checked class="text-electric"> Data Warehousing</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="data_deliverables[]" value="Automated Executive KPI Reporting" class="text-electric"> Automated Reports</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="data_deliverables[]" value="Real-time Financial Telemetry" class="text-electric"> Financial Telemetry</label>
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Primary Data Sources</label>
                  <input type="text" name="data_sources" placeholder="e.g. PostgreSQL, MySQL, HubSpot CRM, Stripe, Google Analytics, Excel" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:border-blue-400 focus:outline-none transition">
                </div>
              </div>

              <!-- 9. Architecture Design -->
              <div id="panel-architecture-design" class="service-config-panel rounded-2xl border border-amber-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'architecture-design') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-amber-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <h4 class="font-display font-bold text-base text-white">Architectural Drafting, BIM &amp; 3D Visualization</h4>
                  </div>
                  <span class="rounded-full bg-amber-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-300 border border-amber-500/30">Architecture</span>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Building Classification</label>
                    <select name="arch_type" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-amber-400 focus:outline-none transition">
                      <option value="Residential Villa / Private Home">Residential Villa / Private Home</option>
                      <option value="Commercial Office / Retail Space">Commercial Office / Retail Space</option>
                      <option value="Multi-Unit Residential Development">Multi-Unit Residential Development</option>
                      <option value="Industrial / Mixed-Use Facility">Industrial / Mixed-Use Facility</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Approximate Area (Sq Ft)</label>
                    <input type="text" name="arch_sqft" placeholder="e.g. 3,500 sq ft" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white placeholder-slate-500 focus:border-amber-400 focus:outline-none transition">
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Architectural Deliverables</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="arch_deliverables[]" value="AutoCAD 2D Permit Floor Plans" checked class="text-electric"> 2D Permit Plans</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="arch_deliverables[]" value="3D BIM Modeling (Revit)" checked class="text-electric"> 3D BIM Modeling</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="arch_deliverables[]" value="Photorealistic Exterior 3D Renders" checked class="text-electric"> Exterior 3D Renders</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="arch_deliverables[]" value="Structural & MEP Coordination" class="text-electric"> MEP Coordination</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="arch_deliverables[]" value="Elevations & Section Details" checked class="text-electric"> Sections &amp; Elevations</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="arch_deliverables[]" value="Landscape Integration" class="text-electric"> Landscape Plans</label>
                  </div>
                </div>
              </div>

              <!-- 10. Interior Design -->
              <div id="panel-interior-design" class="service-config-panel rounded-2xl border border-rose-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'interior-design') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-rose-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <h4 class="font-display font-bold text-base text-white">Interior Spatial Planning &amp; Photorealistic Visualizations</h4>
                  </div>
                  <span class="rounded-full bg-rose-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-rose-300 border border-rose-500/30">Interior 3D</span>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Space Category</label>
                    <select name="interior_type" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-rose-400 focus:outline-none transition">
                      <option value="Luxury Residential Interior">Luxury Residential Interior</option>
                      <option value="Corporate Office & Headquarters">Corporate Office &amp; Headquarters</option>
                      <option value="Hospitality, Hotel & Restaurant">Hospitality, Hotel &amp; Restaurant</option>
                      <option value="Retail Boutique & Showroom">Retail Boutique &amp; Showroom</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Approximate Interior Area (Sq Ft)</label>
                    <input type="text" name="interior_sqft" placeholder="e.g. 2,000 sq ft" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white placeholder-slate-500 focus:border-rose-400 focus:outline-none transition">
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Interior Deliverables</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="interior_deliverables[]" value="Photorealistic 3ds Max / V-Ray Renders" checked class="text-electric"> 3D Realistic Renders</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="interior_deliverables[]" value="Lighting & Reflected Ceiling Plans" checked class="text-electric"> Lighting &amp; Ceiling Plans</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="interior_deliverables[]" value="Material & Finish Specifications" checked class="text-electric"> Material &amp; Finishes</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="interior_deliverables[]" value="Custom Furniture Joinery Details" class="text-electric"> Furniture Layouts</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="interior_deliverables[]" value="360-Degree Interactive VR Walkthroughs" class="text-electric"> 360 VR Walkthroughs</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="interior_deliverables[]" value="Color Scheme & Moodboards" checked class="text-electric"> Design Moodboards</label>
                  </div>
                </div>
              </div>

              <!-- 11. Curated Links, Guest Posts & SEO Outreach -->
              <div id="panel-curated-links-guest-posts-seo" class="service-config-panel rounded-2xl border border-blue-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'curated-links-guest-posts-seo') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-sky-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    <h4 class="font-display font-bold text-base text-white">Verified Publisher Link Building &amp; Guest Post Options</h4>
                  </div>
                  <span class="rounded-full bg-blue-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-sky-300 border border-blue-500/30">
                    Real Web Outreach
                  </span>
                </div>

                <?php if (!empty($preselected_sites)): ?>
                  <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4">
                    <div class="flex items-center justify-between">
                      <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">Selected Publications Preloaded</span>
                      </div>
                      <?php if (!empty($preselected_total)): ?>
                        <span class="font-display font-bold text-sm text-white">$<?= e($preselected_total) ?> USD</span>
                      <?php endif; ?>
                    </div>
                    <div class="mt-2.5 flex flex-wrap gap-1.5">
                      <?php foreach (explode(',', $preselected_sites) as $st): if(trim($st)): ?>
                        <span class="inline-flex items-center gap-1 rounded-md bg-white/10 px-2.5 py-1 font-mono text-xs text-sky-300 border border-white/10">
                          <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                          <span><?= e(trim($st)) ?></span>
                        </span>
                      <?php endif; endforeach; ?>
                    </div>
                    <input type="hidden" name="seo_selected_sites" value="<?= e($preselected_sites) ?>">
                  </div>
                <?php else: ?>
                  <input type="hidden" name="seo_selected_sites" id="seoSelectedSitesInput" value="">
                <?php endif; ?>

                <!-- Sub-type selector -->
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Link Placement Type</label>
                  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="flex flex-col p-3 rounded-xl border border-white/10 bg-white/5 cursor-pointer hover:border-blue-500/50 transition">
                      <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold text-white">Curated Links</span>
                        <input type="radio" name="seo_link_type" value="Curated Links" <?= ($preselected_plan === 'curated') ? 'checked' : '' ?> class="text-electric">
                      </div>
                      <span class="text-[11px] text-slate-400">Existing indexed articles with ranking</span>
                    </label>

                    <label class="flex flex-col p-3 rounded-xl border-2 border-electric bg-blue-500/10 cursor-pointer hover:border-blue-400 transition">
                      <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold text-white">Guest Posts</span>
                        <input type="radio" name="seo_link_type" value="Guest Posts" <?= ($preselected_plan === 'guest-post' || empty($preselected_plan)) ? 'checked' : '' ?> class="text-electric">
                      </div>
                      <span class="text-[11px] text-slate-300">750+ word original articles from $25/post</span>
                    </label>

                    <label class="flex flex-col p-3 rounded-xl border border-white/10 bg-white/5 cursor-pointer hover:border-blue-500/50 transition">
                      <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold text-white">Visual Links</span>
                        <input type="radio" name="seo_link_type" value="Visual Links" <?= ($preselected_plan === 'visual') ? 'checked' : '' ?> class="text-electric">
                      </div>
                      <span class="text-[11px] text-slate-400">Contextual image links with alt-text</span>
                    </label>
                  </div>
                </div>

                <!-- DA Tier and Quantity -->
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Target Domain Authority (DA Tier)</label>
                    <select name="seo_da_tier" id="seoDaTier" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-sm text-white focus:border-sky-400 focus:outline-none transition">
                      <option value="DA10-20" data-price="25">DA 10 - 20 ($25 / post)</option>
                      <option value="DA20-30" data-price="45">DA 20 - 30 ($45 / post)</option>
                      <option value="DA30-40" data-price="75">DA 30 - 40 ($75 / post)</option>
                      <option value="DA40-50" data-price="120">DA 40 - 50 ($120 / post)</option>
                      <option value="DA50+" data-price="195">DA 50+ High Authority ($195 / post)</option>
                    </select>
                  </div>

                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Number of Placements</label>
                    <input type="number" name="seo_quantity" id="seoQty" min="1" max="500" value="5" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-sm text-white focus:border-sky-400 focus:outline-none transition">
                  </div>
                </div>

                <!-- Live Estimator Badge -->
                <div class="rounded-xl bg-white/5 p-4 border border-white/10 flex items-center justify-between">
                  <div>
                    <span class="text-xs text-slate-400 block">Estimated Campaign Investment:</span>
                    <div class="font-display text-lg font-bold text-sky-400" id="seoEstimateDisplay">$125 USD (approx £98 GBP)</div>
                  </div>
                  <span class="text-[11px] font-mono text-emerald-400">Includes Content &amp; Outreach</span>
                </div>

                <!-- Target URLs and Anchors -->
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Target Website URL(s) to Link To</label>
                    <textarea name="seo_target_urls" rows="2" placeholder="https://example.com/page-1&#10;https://example.com/page-2" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none transition"></textarea>
                  </div>

                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Desired Anchor Text(s)</label>
                    <textarea name="seo_anchors" rows="2" placeholder="bespoke web engineering, cloud devops agency" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none transition"></textarea>
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Industry / Target Niche</label>
                  <input type="text" name="seo_niche" placeholder="e.g. Technology, SaaS, Finance, E-commerce, Real Estate" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none transition">
                </div>
              </div>

              <!-- 12. Cloud Infrastructure & DevOps -->
              <div id="panel-cloud-infrastructure-devops" class="service-config-panel rounded-2xl border border-cyan-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'cloud-infrastructure-devops') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-cyan-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                    <h4 class="font-display font-bold text-base text-white">Cloud Infrastructure &amp; CI/CD Architecture</h4>
                  </div>
                  <span class="rounded-full bg-cyan-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-cyan-300 border border-cyan-500/30">DevOps &amp; Cloud</span>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Primary Cloud Platform</label>
                    <select name="cloud_provider" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-cyan-400 focus:outline-none transition">
                      <option value="Amazon Web Services (AWS)">Amazon Web Services (AWS)</option>
                      <option value="Google Cloud Platform (GCP)">Google Cloud Platform (GCP)</option>
                      <option value="Microsoft Azure">Microsoft Azure</option>
                      <option value="Bare-Metal / Hetzner / DigitalOcean">Bare-Metal / Hetzner / DigitalOcean</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Uptime &amp; SLA Requirement</label>
                    <select class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-cyan-400 focus:outline-none transition">
                      <option value="99.95% High Availability Production">99.95% High Availability Production</option>
                      <option value="Standard Business Hours SLA">Standard Business Hours SLA</option>
                      <option value="Non-Production / Staging Cloud">Non-Production / Staging Cloud</option>
                    </select>
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">DevOps Scope (Select all that apply)</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="cloud_scope[]" value="Kubernetes (K8s) Cluster Setup & Helm" checked class="text-electric"> Kubernetes (K8s)</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="cloud_scope[]" value="Automated CI/CD Pipelines (GitHub Actions)" checked class="text-electric"> Automated CI/CD</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="cloud_scope[]" value="Terraform Infrastructure as Code (IaC)" checked class="text-electric"> Terraform IaC</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="cloud_scope[]" value="Prometheus & Grafana 24/7 Telemetry" checked class="text-electric"> 24/7 Monitoring</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="cloud_scope[]" value="Zero-Downtime Rolling Deployments" checked class="text-electric"> Zero-Downtime Rolls</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="cloud_scope[]" value="Cloud Cost Optimization Audit" class="text-electric"> Cloud Cost Audit</label>
                  </div>
                </div>
              </div>

              <!-- 13. AI & Automation Engines -->
              <div id="panel-ai-automation-engines" class="service-config-panel rounded-2xl border border-purple-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'ai-automation-engines') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-purple-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <h4 class="font-display font-bold text-base text-white">AI &amp; Automation Engine Architecture</h4>
                  </div>
                  <span class="rounded-full bg-purple-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-purple-300 border border-purple-500/30">AI Systems</span>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">AI Solutions Required (Select all that apply)</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ai_solution_type[]" value="Custom LLM Copilot & AI Agent" checked class="text-electric"> LLM Copilot / Agent</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ai_solution_type[]" value="Intelligent Document Ingestion & OCR" checked class="text-electric"> Document OCR</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ai_solution_type[]" value="Semantic Search & Vector Database" checked class="text-electric"> Vector Search</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ai_solution_type[]" value="Automated Process Workflow Engine" checked class="text-electric"> Workflow Automation</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ai_solution_type[]" value="Fine-Tuned Custom Model" class="text-electric"> Model Fine-Tuning</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="ai_solution_type[]" value="Voice & Speech Processing" class="text-electric"> Voice &amp; Speech</label>
                  </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Preferred AI Foundation</label>
                    <select name="ai_model_pref" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-purple-400 focus:outline-none transition">
                      <option value="OpenAI (GPT-4o / Assistants API)">OpenAI (GPT-4o / Assistants)</option>
                      <option value="Anthropic Claude 3.5 Sonnet">Anthropic Claude 3.5 Sonnet</option>
                      <option value="Self-Hosted Open Source (Llama 3 / Mistral)">Self-Hosted Private (Llama 3 / Mistral)</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Data Privacy Requirement</label>
                    <select name="ai_data_privacy" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-purple-400 focus:outline-none transition">
                      <option value="Strict Private VPC (Zero Training on Client Data)">Strict Private VPC (Zero Training)</option>
                      <option value="Standard Commercial API Data Protection">Standard Commercial API SLA</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- 14. Dedicated Engineering Teams -->
              <div id="panel-dedicated-engineering-teams" class="service-config-panel rounded-2xl border border-sky-500/30 bg-[#0E172F] p-6 space-y-5 transition duration-300" style="display: <?= ($form_service === 'dedicated-engineering-teams') ? 'block' : 'none' ?>;">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                  <div class="flex items-center gap-2 text-sky-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <h4 class="font-display font-bold text-base text-white">Dedicated Engineering Squad Onboarding</h4>
                  </div>
                  <span class="rounded-full bg-sky-500/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-sky-300 border border-sky-500/30">Managed Squads</span>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Squad Size</label>
                    <select name="squad_size" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-sky-400 focus:outline-none transition">
                      <option value="1 - 2 Senior Engineers">1 - 2 Senior Engineers</option>
                      <option value="3 - 5 Full Dedicated Squad (Devs + QA + Tech Lead)" selected>3 - 5 Full Squad (Devs + QA + Tech Lead)</option>
                      <option value="6+ Enterprise Engineering Unit">6+ Enterprise Engineering Unit</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Planned Engagement Duration</label>
                    <select name="squad_duration" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-xs text-white focus:border-sky-400 focus:outline-none transition">
                      <option value="3 Months Initial Sprint">3 Months Initial Sprint</option>
                      <option value="6 Months Dedicated Retainer" selected>6 Months Dedicated Retainer</option>
                      <option value="12+ Months Long-Term Partnership">12+ Months Long-Term Partnership</option>
                    </select>
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Disciplines Needed in Squad (Select all that apply)</label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs text-slate-300">
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="squad_roles[]" value="Senior Full-Stack PHP / Laravel" checked class="text-electric"> Full-Stack PHP / Laravel</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="squad_roles[]" value="React / Next.js Frontend Specialist" checked class="text-electric"> React / Next.js</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="squad_roles[]" value="Flutter Mobile App Engineer" class="text-electric"> Flutter Mobile</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="squad_roles[]" value="Cloud / DevOps SRE Engineer" checked class="text-electric"> Cloud / DevOps</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="squad_roles[]" value="QA Automation & Security Engineer" checked class="text-electric"> QA Automation</label>
                    <label class="flex items-center gap-2 p-2 rounded-lg bg-white/5 border border-white/10 cursor-pointer"><input type="checkbox" name="squad_roles[]" value="UI/UX Product Designer" class="text-electric"> UI/UX Designer</label>
                  </div>
                </div>
              </div>

              <!-- General Project Fields -->
              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Project Title / Brief Summary <span class="text-sky-400">*</span></label>
                <input type="text" name="title" id="projectTitleInput" required value="<?= e($form_title) ?>" placeholder="e.g. Bespoke Web Platform &amp; Customer Dashboard" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
              </div>

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Project Description &amp; Requirements <span class="text-sky-400">*</span></label>
                <textarea name="description" rows="5" required placeholder="Describe what you want to build, user workflows, target audience, and key problems to solve..." class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition"><?= e($form_description) ?></textarea>
              </div>

              <div class="grid gap-5 sm:grid-cols-2">
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Key Objectives</label>
                  <textarea name="objectives" rows="3" placeholder="e.g. Modernise technical stack, automate client onboarding, increase speed..." class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none transition"><?= e($_POST['objectives'] ?? '') ?></textarea>
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Required Features / Integrations</label>
                  <textarea name="scope_features" rows="3" placeholder="e.g. Stripe checkout, admin portal, REST APIs, multi-currency support..." class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none transition"><?= e($_POST['scope_features'] ?? '') ?></textarea>
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Expected Timeline / Target Launch</label>
                <input type="text" name="timeline" value="<?= e($_POST['timeline'] ?? '') ?>" placeholder="e.g. 4 to 6 weeks, or by end of Q2" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none transition">
              </div>
            </div>
          </div>

          <hr class="border-white/10">

          <!-- Section 3: Budget & Documents -->
          <div>
            <h3 class="font-display text-xl font-bold text-white flex items-center gap-2.5">
              <span class="grid h-7 w-7 place-items-center rounded-lg bg-electric text-white text-xs font-bold">3</span>
              <span>Budget &amp; Documentation</span>
            </h3>

            <div class="mt-5 space-y-5">
              <div class="grid gap-5 sm:grid-cols-3">
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Budget Model</label>
                  <select name="budget_type" id="budgetType" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-sm text-white focus:border-sky-400 focus:outline-none transition">
                    <option value="fixed" <?= ($form_budget_type === 'fixed') ? 'selected' : '' ?>>Fixed Budget</option>
                    <option value="range" <?= ($form_budget_type === 'range') ? 'selected' : '' ?>>Budget Range</option>
                    <option value="flexible" <?= ($form_budget_type === 'flexible') ? 'selected' : '' ?>>Flexible / Technical Guidance</option>
                    <option value="not_sure" <?= ($form_budget_type === 'not_sure') ? 'selected' : '' ?>>Not sure yet</option>
                  </select>
                </div>

                <div id="budgetAmountWrap">
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Estimated Amount / Range</label>
                  <input type="text" name="budget_amount" id="budgetAmountInput" value="<?= e($form_budget_amount) ?>" placeholder="e.g. £2,000 or $3,500" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none transition">
                </div>

                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Currency</label>
                  <select name="currency" id="currencySelect" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-sm text-white focus:border-sky-400 focus:outline-none transition">
                    <option value="GBP" <?= ($form_currency === 'GBP') ? 'selected' : '' ?>>GBP (£)</option>
                    <option value="USD" <?= ($form_currency === 'USD') ? 'selected' : '' ?>>USD ($)</option>
                    <option value="EUR" <?= ($form_currency === 'EUR') ? 'selected' : '' ?>>EUR (€)</option>
                  </select>
                </div>
              </div>

              <div>
                <label class="flex items-center gap-2.5 text-sm text-slate-300 cursor-pointer">
                  <input type="checkbox" name="budget_flexible" value="1" <?= isset($_POST['budget_flexible']) ? 'checked' : '' ?> class="rounded text-electric focus:ring-electric">
                  <span>Our budget is flexible based on technical recommendations and scope.</span>
                </label>
              </div>

              <!-- File Upload Attachment -->
              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                  Attach Requirements Document or Assets (Optional)
                </label>
                <div class="rounded-2xl border-2 border-dashed border-white/15 p-6 text-center hover:border-sky-400 transition bg-white/[0.02]">
                  <svg class="h-10 w-10 text-slate-400 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                  <p class="mt-2 text-sm text-white font-semibold">Upload PDF, DOCX, TXT, ZIP, or Image files</p>
                  <p class="mt-1 text-xs text-slate-400">Maximum file size: 15MB. Encrypted and confidentially stored.</p>
                  <input type="file" name="attachment" class="mt-4 block w-full text-xs text-slate-400 file:mr-4 file:rounded-xl file:border-0 file:bg-blue-500/20 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-sky-300 hover:file:bg-blue-500/30 transition">
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Additional Notes / Special Instructions</label>
                <textarea name="additional_notes" rows="2" placeholder="Any specific requirements regarding NDA, milestones, or external integrations..." class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none transition"><?= e($_POST['additional_notes'] ?? '') ?></textarea>
              </div>

              <!-- Privacy Policy Acceptance -->
              <div class="rounded-xl bg-white/5 p-4 border border-white/10">
                <label class="flex items-start gap-2.5 text-xs text-slate-300 cursor-pointer">
                  <input type="checkbox" name="privacy_accepted" value="1" required class="mt-0.5 rounded text-electric focus:ring-electric">
                  <span>I agree to the <a href="privacy-policy" target="_blank" class="text-sky-400 font-semibold underline">Privacy Policy</a> and authorize Unity Peak to contact me regarding this project proposal.</span>
                </label>
              </div>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="pt-4">
            <button type="submit" class="btn-peak-primary w-full rounded-xl py-4 text-center font-bold text-base shadow-xl flex items-center justify-center gap-2">
              <span>Submit Project Inquiry</span>
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
            <p class="mt-3 text-center text-xs text-slate-400">No obligation. All intellectual property, files, and briefs remain strictly protected by UK legal standards.</p>
          </div>
        </form>
      </div>
    <?php endif; ?>

  </div>
</section>

<!-- Dynamic Form Interactivity Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const serviceSelect = document.getElementById('serviceSelect');
  const allPanels = document.querySelectorAll('.service-config-panel');
  const seoDaTier = document.getElementById('seoDaTier');
  const seoQty = document.getElementById('seoQty');
  const seoEstimateDisplay = document.getElementById('seoEstimateDisplay');
  const budgetAmountInput = document.getElementById('budgetAmountInput');
  const currencySelect = document.getElementById('currencySelect');
  const projectTitleInput = document.getElementById('projectTitleInput');
  const budgetType = document.getElementById('budgetType');
  const budgetAmountWrap = document.getElementById('budgetAmountWrap');

  const preselectedTotal = <?= !empty($preselected_total) ? (float)$preselected_total : 0 ?>;
  const preselectedCurrency = <?= json_encode($preselected_currency) ?>;
  const preselectedSites = <?= !empty($preselected_sites) ? json_encode($preselected_sites) : "''" ?>;
  const currencySymbol = (preselectedCurrency === 'USD') ? '$' : ((preselectedCurrency === 'EUR') ? '€' : '£');

  const defaultTitles = {
    'website-development': 'Bespoke Website Design & Web Platform',
    'web-application-development': 'Custom Software Application & Enterprise SaaS',
    'mobile-application-development': 'Cross-Platform Mobile App (iOS & Android)',
    'graphic-design': 'Corporate Graphic Design & Marketing Collateral Suite',
    'logo-and-brand-identity-design': 'Comprehensive Brand Identity & Vector Logo Suite',
    'ecommerce-development': 'High-Conversion E-Commerce Storefront',
    'ecommerce-account-management': 'Multi-Marketplace & Amazon FBA Management',
    'data-science-and-analytics': 'Enterprise Power BI Dashboards & Data Pipelines',
    'architecture-design': 'Architectural Drafting & 3D Exterior Renderings',
    'interior-design': 'Interior Spatial Planning & Photorealistic 3D Renders',
    'curated-links-guest-posts-seo': preselectedSites ? ('Publisher Guest Posts: ' + (preselectedSites.length > 35 ? preselectedSites.substring(0, 32) + '...' : preselectedSites)) : 'Authority Link Building & Guest Post Campaign',
    'cloud-infrastructure-devops': 'Cloud Infrastructure, Kubernetes & CI/CD DevOps',
    'ai-automation-engines': 'Custom AI Copilot & Automated Intelligence Engine',
    'dedicated-engineering-teams': 'Dedicated Engineering Squad Deployment'
  };

  // Synchronize currency select and budget amount on initial load across ALL services
  if (currencySelect && preselectedCurrency) {
    currencySelect.value = preselectedCurrency;
  }
  if (budgetAmountInput && preselectedTotal > 0 && (!budgetAmountInput.value || budgetAmountInput.dataset.autofilled === '1')) {
    budgetAmountInput.value = `${currencySymbol}${preselectedTotal.toLocaleString()}`;
    budgetAmountInput.dataset.autofilled = '1';
  }
  if (budgetType && preselectedTotal > 0) {
    budgetType.value = 'fixed';
  }

  function calculateSeoEstimate(forceRecalc = false) {
    if (!seoDaTier || !seoQty) return;

    if (preselectedTotal > 0 && !forceRecalc) {
      const totalGbp = Math.round(preselectedTotal * 0.78);
      if (seoEstimateDisplay) {
        seoEstimateDisplay.textContent = `$${preselectedTotal} USD (approx £${totalGbp} GBP) [Preloaded Selection]`;
      }
      if (budgetAmountInput && (!budgetAmountInput.value || budgetAmountInput.dataset.autofilled === '1')) {
        budgetAmountInput.value = `$${preselectedTotal}`;
        budgetAmountInput.dataset.autofilled = '1';
      }
      return;
    }

    const selectedOption = seoDaTier.options[seoDaTier.selectedIndex];
    const unitPrice = parseFloat(selectedOption ? selectedOption.dataset.price || 25 : 25);
    const qty = parseInt(seoQty.value || 1, 10);
    const totalUsd = unitPrice * qty;
    const totalGbp = Math.round(totalUsd * 0.78);

    if (seoEstimateDisplay) {
      seoEstimateDisplay.textContent = `$${totalUsd} USD (approx £${totalGbp} GBP)`;
    }

    // Auto-fill budget if empty or matching prior calc
    if (budgetAmountInput && (!budgetAmountInput.value || budgetAmountInput.dataset.autofilled === '1')) {
      if (currencySelect && currencySelect.value === 'USD') {
        budgetAmountInput.value = `$${totalUsd}`;
      } else {
        budgetAmountInput.value = `£${totalGbp}`;
      }
      budgetAmountInput.dataset.autofilled = '1';
    }
  }

  const quickChips = document.querySelectorAll('.quick-chip-btn');
  function updateChipStyles(activeSlug) {
    quickChips.forEach(b => {
      const on = (b.dataset.slug === activeSlug);
      b.className = 'quick-chip-btn inline-flex items-center gap-1.5 rounded-xl border px-3 py-1.5 text-xs font-semibold transition ' + (on ? 'border-sky-400 bg-sky-500/20 text-white shadow-sm' : 'border-white/10 bg-white/5 text-slate-300 hover:border-white/20 hover:bg-white/10');
    });
  }

  quickChips.forEach(btn => {
    btn.addEventListener('click', () => {
      const slug = btn.dataset.slug;
      if (serviceSelect) {
        serviceSelect.value = slug;
        checkServiceState();
        updateChipStyles(slug);
      }
    });
  });

  function checkServiceState() {
    if (!serviceSelect) return;
    const val = serviceSelect.value;
    updateChipStyles(val);

    // Hide all dynamic panels first
    allPanels.forEach(panel => {
      panel.style.display = 'none';
    });

    // Reveal the panel corresponding to the chosen service
    if (val) {
      const activePanel = document.getElementById('panel-' + val);
      if (activePanel) {
        activePanel.style.display = 'block';
      }

      // If SEO, calculate price estimate
      if (val === 'curated-links-guest-posts-seo') {
        calculateSeoEstimate();
      }

      // Pre-fill suggested project title if user hasn't typed one
      if (projectTitleInput && (!projectTitleInput.value || projectTitleInput.dataset.suggested === '1')) {
        if (defaultTitles[val]) {
          projectTitleInput.value = defaultTitles[val];
          projectTitleInput.dataset.suggested = '1';
        }
      }
    }
  }

  if (serviceSelect) {
    serviceSelect.addEventListener('change', checkServiceState);
    checkServiceState();
  }

  if (seoDaTier) {
    seoDaTier.addEventListener('change', () => calculateSeoEstimate(true));
  }

  if (seoQty) {
    seoQty.addEventListener('input', () => calculateSeoEstimate(true));
  }

  // Budget model toggle
  if (budgetType && budgetAmountWrap) {
    budgetType.addEventListener('change', () => {
      if (budgetType.value === 'flexible' || budgetType.value === 'not_sure') {
        budgetAmountWrap.style.opacity = '0.4';
      } else {
        budgetAmountWrap.style.opacity = '1';
      }
    });
  }

  // Currency select change updates symbol in auto-filled budget
  if (currencySelect && budgetAmountInput) {
    currencySelect.addEventListener('change', () => {
      const sym = (currencySelect.value === 'USD') ? '$' : ((currencySelect.value === 'EUR') ? '€' : '£');
      if (budgetAmountInput.dataset.autofilled === '1') {
        const rawNum = budgetAmountInput.value.replace(/[^0-9.]/g, '');
        if (rawNum) {
          budgetAmountInput.value = sym + rawNum;
        }
      }
    });
  }
});
</script>

<?php include __DIR__ . '/include/footer.php'; ?>
