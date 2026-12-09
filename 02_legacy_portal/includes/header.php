<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Unified GIGW 3.0 Institutional Header & Accessibility Bar
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'ICAR – National Mission on High Yielding Seeds | Government of India';
$pageDescription = $pageDescription ?? 'Official portal of the ICAR National Mission on High Yielding Seeds under Ministry of Agriculture and Farmers Welfare, Government of India. Database of notified crop varieties, breeder seed allocation, and farmer advisory.';
$activeNav = $activeNav ?? 'home';
$breadcrumbs = $breadcrumbs ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="keywords" content="ICAR, National Mission on High Yielding Seeds, high yielding varieties, certified seeds, breeder seeds, DARE, agriculture India, climate resilient crops, biofortification">
  <meta name="author" content="Indian Council of Agricultural Research (ICAR), New Delhi">
  
  <!-- Open Graph Meta -->
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= e($_SERVER['REQUEST_URI'] ?? '/') ?>">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/accessibility.css">
  <link rel="stylesheet" href="assets/css/print.css" media="print">
  <?php if (!empty($extraCss)): ?>
    <?= $extraCss ?>
  <?php endif; ?>
</head>
<body>

  <!-- Skip to Main Content Link (GIGW 3.0 Mandatory Requirement) -->
  <a href="#main-content" class="skip-link" data-i18n="skipToMain">Skip to Main Content (मुख्य विषयवस्तु पर जाएं)</a>

  <!-- TOP GOVERNMENT IDENTITY & ACCESSIBILITY TOOLBAR -->
  <header class="gov-identity-bar" role="region" aria-label="Government of India Identity and Accessibility Controls">
    <div class="gov-bar-container">
      <div class="gov-identity-left">
        <div class="national-flag-icon" aria-hidden="true"></div>
        <span class="gov-india-title" data-i18n="govIndia">GOVERNMENT OF INDIA</span>
        <span aria-hidden="true" style="color: #64748b;">|</span>
        <span class="gov-dept-name" data-i18n="ministryTitle">MINISTRY OF AGRICULTURE &amp; FARMERS WELFARE</span>
      </div>
      <div class="gov-accessibility-tools">
        <!-- Text Size Controls -->
        <div class="tool-group" role="group" aria-label="Text Size Adjustment">
          <button id="btn-font-decrease" class="tool-btn" aria-label="Decrease text font size">A-</button>
          <button id="btn-font-reset" class="tool-btn" aria-label="Reset text font size to normal">A</button>
          <button id="btn-font-increase" class="tool-btn" aria-label="Increase text font size">A+</button>
        </div>

        <!-- Color Contrast Theme Switchers -->
        <div class="tool-group" role="group" aria-label="Color Contrast Modes">
          <button id="btn-theme-normal" class="tool-btn" aria-label="Standard visual theme" title="Standard Theme">Normal</button>
          <button id="btn-theme-high-contrast" class="tool-btn" aria-label="High contrast theme (Yellow on Black)" title="High Contrast">High Contrast</button>
          <button id="btn-theme-dark" class="tool-btn" aria-label="Dark mode theme" title="Dark Mode">Dark</button>
        </div>

        <!-- Dyslexia Font Toggle -->
        <button id="btn-dyslexic-toggle" class="tool-btn" aria-label="Toggle dyslexia-friendly typography" title="Dyslexia Font">Dyslexia Font</button>

        <!-- Screen Reader Speech Helper -->
        <button id="btn-speech-toggle" class="tool-btn" aria-label="Screen reader text-to-speech audio helper" aria-pressed="false" title="Audio Narrator">
          <span aria-hidden="true">🔊</span> Voice Helper
        </button>

        <!-- Language Switcher (English / हिन्दी) -->
        <button id="btn-language-toggle" class="tool-btn btn-lang" onclick="window.I18N.toggleLanguage()" aria-label="Switch language between English and Hindi">
          हिन्दी
        </button>

        <!-- Official Admin Login -->
        <?php if (!empty($_SESSION['admin_user'])): ?>
          <a href="admin-portal/index.php" class="tool-btn" style="background: #002244; color: #ffd700; border: 1px solid #ffd700; text-decoration: none; font-weight: bold;" title="Authorized Official CMS Console">
            ⚙️ CMS Console (<?= e($_SESSION['admin_user']['role']) ?>)
          </a>
        <?php else: ?>
          <a href="admin-portal/login.php" class="tool-btn" style="background: #002244; color: #ffd700; border: 1px solid #ffd700; text-decoration: none; font-weight: bold;" title="Authorized Official CMS Login">
            🔐 Official Login
          </a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- MAIN INSTITUTIONAL HEADER -->
  <div class="main-header" role="banner">
    <div class="header-container">
      <a href="index.php" class="brand-wrapper" aria-label="ICAR National Mission on High Yielding Seeds - Home">
        <img src="assets/icons/emblem.svg" alt="State Emblem of India" class="brand-emblem-svg" width="46" height="58">
        <img src="assets/icons/icar-logo.png" alt="Indian Council of Agricultural Research (ICAR) Logo" class="brand-logo-img" width="46" height="58">
        <img src="assets/icons/iari-logo.png" alt="ICAR - Indian Agricultural Research Institute (IARI) Logo" class="brand-logo-img" width="58" height="58">
        <div class="brand-titles">
          <span class="brand-apex" data-i18n="icarTitle">Indian Council of Agricultural Research (ICAR)</span>
          <h1 class="brand-portal-title" data-i18n="portalTitle">National Mission on High Yielding Seeds</h1>
          <span class="brand-tagline" data-i18n="portalSubtitle">Empowering Indian Agriculture through Certified High-Yielding, Climate-Resilient and Biofortified Crop Varieties</span>
        </div>
      </a>

      <div class="header-actions">
        <button id="btn-site-search-open" class="btn-header-search" aria-label="Open portal search dialog">
          <span aria-hidden="true">🔍</span> Search Portal (खोजें)
        </button>
        <button id="btn-nav-toggle" class="btn-hamburger" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="main-nav-menu">
          ☰
        </button>
      </div>
    </div>
  </div>

  <!-- MAIN NAVIGATION BAR -->
  <nav class="main-navigation" role="navigation" aria-label="Primary Navigation">
    <div class="nav-container">
      <ul id="main-nav-menu" class="nav-menu" role="menubar">
        <li class="nav-item <?= $activeNav === 'home' ? 'active' : '' ?>" role="none">
          <a href="index.php" class="nav-link" role="menuitem" data-i18n="navHome">Home</a>
        </li>
        <li class="nav-item <?= $activeNav === 'about' ? 'active' : '' ?>" role="none">
          <a href="about.php" class="nav-link" role="menuitem" data-i18n="navAbout">About Mission</a>
        </li>
        <li class="nav-item <?= $activeNav === 'varieties' ? 'active' : '' ?>" role="none">
          <a href="varieties.php" class="nav-link" role="menuitem" data-i18n="navVarieties">Variety Database</a>
        </li>
        <li class="nav-item <?= $activeNav === 'research' ? 'active' : '' ?>" role="none">
          <a href="research.php" class="nav-link" role="menuitem" data-i18n="navResearch">Research &amp; Innovation</a>
        </li>
        <li class="nav-item <?= $activeNav === 'documents' ? 'active' : '' ?>" role="none">
          <a href="documents.php" class="nav-link" role="menuitem" data-i18n="navDocuments">Documents &amp; Circulars</a>
        </li>
        <li class="nav-item <?= $activeNav === 'dashboard' ? 'active' : '' ?>" role="none">
          <a href="dashboard.php" class="nav-link" role="menuitem" data-i18n="navDashboard">Statistics Dashboard</a>
        </li>
        <li class="nav-item <?= $activeNav === 'grievance' ? 'active' : '' ?>" role="none">
          <a href="grievance.php" class="nav-link" role="menuitem" data-i18n="navGrievance">Citizen Grievance</a>
        </li>
        <li class="nav-item <?= $activeNav === 'admin' ? 'active' : '' ?>" role="none">
          <a href="admin-portal/login.php" class="nav-link" role="menuitem" data-i18n="navAdmin">Admin CMS Portal</a>
        </li>
      </ul>
    </div>
  </nav>

  <!-- BREADCRUMB (IF PRESENT) -->
  <?php if (!empty($breadcrumbs)): ?>
  <div class="breadcrumb-bar" role="navigation" aria-label="Breadcrumb">
    <div class="breadcrumb-container">
      <ol class="breadcrumb-list">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <?php foreach ($breadcrumbs as $name => $link): ?>
          <?php if ($link): ?>
            <li class="breadcrumb-item"><a href="<?= e($link) ?>"><?= e($name) ?></a></li>
          <?php else: ?>
            <li class="breadcrumb-item active" aria-current="page"><?= e($name) ?></li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
  <?php endif; ?>
